<?php
/**
 * Run on a disposable local WordPress installation with WooCommerce and
 * Usermaven order tracking enabled, an administrator and a separate customer:
 * WP_ENVIRONMENT_TYPE=local wp --user=admin eval-file tests/woocommerce-order-identity.php buyer
 * The argument is the customer login. All HTTP requests and emails are intercepted.
 */
if (!defined('WP_CLI') || !WP_CLI || wp_get_environment_type() !== 'local') {
    exit;
}

$owner = get_current_user_id();
$buyer = get_user_by('login', $args[0] ?? '');
if (!$buyer || !$owner || $owner === $buyer->ID || !current_user_can('manage_woocommerce')) {
    WP_CLI::error('Specify a shop manager and a different customer.');
}

$events = array();
add_filter('pre_wp_mail', '__return_true');
add_filter('pre_http_request', function ($pre, $request, $url) use (&$events) {
    if (strpos($url, '/api/v1/s2s/event') !== false) {
        $payload = json_decode($request['body'], true);
        $events[$payload['event_type']][] = $payload;
    }
    return array('body' => '{"status":"ok"}', 'response' => array('code' => 200, 'message' => 'OK'));
}, PHP_INT_MAX, 3);

$check = function ($ok, $message) {
    if (!$ok) {
        throw new RuntimeException($message);
    }
};

$key = get_option('usermaven_api_key');
$gateway = new WC_Gateway_BACS();
$fallback_ids = array();
foreach (array('registered', 'guest', 'webhook', 'legacy-guest', 'cookieless') as $case) {
    $registered = in_array($case, array('registered', 'webhook'), true);
    $customer_id = $registered ? $buyer->ID : 0;
    $email = $case . '@example.com';
    $events = array();
    wp_set_current_user($customer_id);
    unset($_COOKIE['__eventn_id_' . $key]);
    $_COOKIE['usermaven_id_' . $key] = 'shopper';
    if ($case === 'cookieless') {
        add_filter('pre_option_usermaven_cookie_less_tracking', '__return_true');
    }

    $order = new WC_Order();
    try {
        $order->set_customer_id($customer_id);
        $order->set_billing_email($email);
        $order->set_billing_first_name('Shopper');
        $order->set_total('35.00');
        $order->set_payment_method($gateway);
        $order->set_status('pending');
        if ($case === 'guest') {
            do_action('woocommerce_store_api_checkout_update_order_from_request', $order, new WP_REST_Request('POST'));
        } elseif ($case !== 'legacy-guest') {
            do_action('woocommerce_checkout_create_order', $order, array());
        }
        $id = $order->save();
        $gateway->process_payment($id);
        $order = wc_get_order($id);
        $check($order->has_status('on-hold'), "$case did not reach On Hold");

        wp_set_current_user($case === 'webhook' ? 0 : $owner);
        $_COOKIE['usermaven_id_' . $key] = 'staff';
        $_COOKIE['__eventn_id_' . $key] = 'staff-legacy';
        if ($case === 'webhook') {
            unset($_COOKIE['usermaven_id_' . $key], $_COOKIE['__eventn_id_' . $key]);
            $order->payment_complete();
        } else {
            if ($case !== 'guest') {
                $order->update_status('processing', '', true);
            }
            $order->update_status('completed', '', true);
        }

        foreach (array('order_submitted', 'order_on_hold', 'order_status_changed', 'order_completed') as $type) {
            $check(!empty($events[$type]), "$case missing $type");
        }
        if ($case === 'registered') {
            $check(!empty($events['order_in_processing']), 'Missing manual processing event');
        }
        $browser = $events['order_submitted'][0]['user']['anonymous_id'];
        if ($case === 'legacy-guest' || $case === 'cookieless') {
            $check(!$order->get_meta('_usermaven_checkout_identity'), "$case saved a browser cookie");
            $check(!in_array($browser, $fallback_ids, true), "$case reused another guest's ID");
            $fallback_ids[] = $browser;
            $check(strpos($browser, 'wc_order_') === 0, "$case needs an order-scoped fallback");
        } else {
            $check($browser === 'shopper', "$case lost checkout identity");
        }
        foreach ($events as $type => $payloads) {
            foreach ($payloads as $payload) {
                $user = $payload['user'];
                $check($user['id'] === ($registered ? (string) $customer_id : ''), "$case $type user ID");
                $check($user['email'] === $email && $user['first_name'] === 'Shopper', "$case $type billing details");
                $check($user['anonymous_id'] === $browser, "$case $type browser");
                $check(($user['custom']['role'] ?? '') === ($registered ? $buyer->roles[0] : ''), "$case $type role");
                $check($payload['event_attributes']['billing_email'] === $email, "$case $type order email");
            }
        }
        if ($case === 'guest') {
            $order->set_customer_id($buyer->ID);
            $order->set_billing_email('');
            $order->save();
            ob_start();
            do_action('woocommerce_thankyou', $id);
            ob_end_clean();
            $reassigned = $events['order_thankyou_page_viewed'][0]['user'];
            $check($reassigned['email'] === $buyer->user_email, 'Missing buyer profile fallback');
            $check($reassigned['anonymous_id'] === '', 'Reassigned order kept the previous browser');
        }
        WP_CLI::success($case);
    } finally {
        wp_set_current_user($owner);
        remove_filter('pre_option_usermaven_cookie_less_tracking', '__return_true');
        if ($order->get_id()) {
            $order->delete(true);
        }
    }
}
