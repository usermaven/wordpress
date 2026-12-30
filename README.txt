=== Usermaven ===
Contributors: usermaven
Donate link: https://usermaven.com/
Tags: marketing attribution, multi-touch attribution, analytics, woocommerce analytics, utm tracking
Requires at least: 3.0.1
Tested up to: 7.2
Requires PHP: 5.6
Stable tag: 1.2.10
License: Massachusetts Institute of Technology (MIT) license
License URI: https://opensource.org/licenses/MIT

The marketing attribution plugin for WordPress. See which ads and campaigns drive sales and revenue, and grow your business with powerful analytics.

== Description ==

Usermaven is a multi-touch marketing attribution platform that helps B2B SaaS companies, agencies and online stores cut wasted ad spend and scale the campaigns that bring in revenue.

The plugin connects your WordPress site to Usermaven in minutes, with no code. Every visitor is tracked from the first ad click to signup, purchase or closed deal, so you can see the true ROAS of each ad, campaign and channel.

= Key features =

* **Multi-touch attribution:** Compare first touch, last touch, linear, U-shaped, time decay and custom models to see how every channel contributes to revenue.
* **Ad spend and ROAS:** Pull in spend from Google, Meta, LinkedIn and Microsoft Ads and see the return on every campaign, ad set and ad.
* **Conversion sync:** Send conversions back to Google and Meta so ad platforms optimize for real customers, not clicks.
* **No-code event tracking:** Page views, clicks and form submissions are captured automatically, with no developer time.
* **UTM and campaign tracking:** Every UTM-tagged visit is tied to the conversions and revenue it leads to.
* **Logged-in user identification:** Optionally link activity to known WordPress users and exclude roles such as Administrator from your data.
* **Accurate data:** A white-label tracking domain recovers data that ad blockers would otherwise hide.
* **Stats inside WordPress:** A dashboard widget shows key numbers in your WordPress admin.

= WooCommerce attribution =

Usermaven tracks every key WooCommerce event automatically, with zero configuration. Each order is tied to the ads, campaigns and channels that led to it, so you know which marketing drives sales.

* **Product views:** See which campaigns bring shoppers to each product.
* **Cart actions:** Track add-to-cart, remove-from-cart and cart updates.
* **Checkout steps:** Follow shoppers through each step of checkout and spot where they drop off.
* **Purchases:** Capture every order with full order details and value.
* **Product categories:** See which categories attract the most interest from each channel.
* **Revenue reports:** See store revenue and purchase patterns for every channel and campaign.

= Why Usermaven? =

Most analytics tools show traffic. Usermaven shows which marketing actually pays back. Teams compare eight attribution models side by side, connect ad spend from Google, Meta, LinkedIn and Microsoft Ads, and bring closed revenue in from HubSpot.

Attribution and analytics live in one platform, so the same data answers "which campaign brought this customer?" and "what did they do next?". Maven AI answers attribution questions in plain language.

* **Built for marketing teams:** Clear reports that a marketer can read without an analyst, plus scheduled reports by email or Slack.
* **Built for agencies:** Separate client workspaces and shareable dashboards.
* **Privacy first:** Designed for GDPR and CCPA compliance, with IP anonymization and an optional cookie-less tracking mode.
* **Secure by default:** Your data is protected by current security standards.

= Get the most from attribution =

Connect your ad accounts and HubSpot inside Usermaven to see ad spend, ROAS and closed revenue next to your WordPress data.

== Installation ==

= Automatic installation =

Automatic installation is the easiest option as WordPress handles the file transfers itself and you don't need to leave your web browser. To do an automatic install of Usermaven, log in to your WordPress dashboard, navigate to the Plugins menu and click "Add New".

In the search field type "Usermaven" and click Search Plugins. Once you have found the plugin you can view details about it such as the point release, rating and description. Most importantly of course, you can install it by simply clicking "Install Now".

= Manual installation =

The manual installation method involves downloading our plugin and uploading it to your server via your favorite FTP application. The WordPress codex contains [instructions on how to do this here](https://codex.wordpress.org/Managing_Plugins#Manual_Plugin_Installation).

== Upgrade Notice ==

Please make sure you make a backup of your database before updating any version to ensure that none of your data is lost.

== Frequently Asked Questions ==

= What does Usermaven do? =

Usermaven is a multi-touch marketing attribution platform. It shows which ads, campaigns and channels bring in customers and revenue, so you can cut wasted ad spend and scale what works.

= Do I need a Usermaven account? =

Yes. The plugin sends your site's data to your Usermaven workspace, where all reports live. Create an account at [usermaven.com](https://usermaven.com/), then paste your API key into the plugin settings.

= Which attribution models are included? =

First touch, last touch, linear, U-shaped, time decay and custom models, eight in total. You can compare them side by side on the same data.

= How is Usermaven different from Google Analytics? =

Usermaven puts ad spend, ROAS and closed revenue next to every channel, and lets you compare several attribution models. It is built for marketers who need to prove which campaigns pay back.

= Does it work with WooCommerce? =

Yes. Product views, cart actions, checkout steps and purchases are tracked automatically, and each order is tied to the marketing that drove it.

= Is Usermaven GDPR compliant? =

Usermaven is designed for GDPR and CCPA compliance. IP addresses are anonymized before processing, and an optional cookie-less mode is available in the plugin settings.

= Contact us =

For more information, visit the [Usermaven website](https://usermaven.com/). For any other question, [contact us](https://usermaven.com/contact).

== Screenshots ==

1. Compare attribution models side by side to see how each channel contributes to conversions and revenue.
2. See visitors, top channels and UTM traffic at a glance in one analytics dashboard.
3. Find where visitors drop off on the way to signup or purchase with conversion funnels.
4. Track signups, purchases and other key actions as events, with activity trends for each.
5. Send scheduled reports to your team and clients by email or Slack.

== Changelog ==

= 1.2.10 - December 30, 2026 =
* Fixed WooCommerce order tracking so manual payment updates use the customer’s billing email instead of the shop administrator’s email.

= 1.2.9 - December 9, 2026 =
* Updated plugin description, features and FAQ to reflect Usermaven's marketing attribution platform
* Updated plugin tags and short description
* Updated plugin banners and screenshots

= 1.2.8 - October 1, 2026 =
* Verified compatibility with WordPress 7.1

= 1.2.7 - January 14, 2026 =
* Added separate form tracking toggle for better control over form submission tracking
* Enhanced tracking options with dedicated form tracking configuration
* Improved settings page with clearer tracking options

= 1.2.6 - December 19, 2025 =
* Events now include IP address and browser information.
* Cookieless tracking mode now enables full privacy protection.
* IP address is anonymized for privacy before any processing.
* This update maintains compatibility with previous versions of the plugin.

= 1.2.2 - March 26, 2025 =
- Fixed CSRF vulnerability in settings form
- Added nonce verification to improve security in admin settings

= 1.2.1 - March 25, 2025 =
- Fixed shareable dashboard documentation link

= 1.2.0 - March 25, 2025 =
- Added user identification feature for logged-in WordPress users (optional in admin panel)
- Introduced option to exclude specific user roles (e.g., Administrator)
- Fixed WordPress values unpack in old PHP versions

= 1.1.8 - February 17, 2025 =
- Improved WooCommerce cart init null check for early exit
- Fixed issue with tracking pixel not loading correctly on some WordPress themes
- Improved error handling for invalid API keys in settings page

= 1.1.7 - February 13, 2025 =
- Fixed WooCommerce initiate checkout event
- Improved initiate checkout for custom checkout page and order status update
- Added WooCommerce tracking class and events API custom events
- Added WordPress dashboard widget to display Usermaven stats directly in admin area

= 1.1.6 - October 18, 2024 =
- Added customer role tracking
- Enhanced tracking pixel with custom domain white-labeling for ad blocker bypassing
- Updated readme.txt to reflect latest features and compatibility with WordPress
- Fixed minor bug with user role exclusion not applying correctly

= 1.1.5 - February 12, 2024 =
- Optimized Performance and Consistency for WordPress UI
- Improved performance of event tracking by optimizing JavaScript injection
- Added support for tracking frontend events (clicks, form submissions) with toggle in settings

= 1.1.4 - December 12, 2023 =
- Added new WordPress plugin features
- Updated compatibility to WordPress 6.4.2 in readme.txt
- Minor bug fixes and stability improvements based on testing with latest WordPress version

= 1.1.0 - March 16, 2023 =
- Updated tracking snippet and version
- Enhanced readme.txt with detailed features
- Added support for automatic WooCommerce event tracking (product views, cart actions, purchases)
- Introduced admin settings page for tracking options

= 1.0.1 - February 27, 2023 =
- Replaced WP URL validator with regex pattern
- Minor fixes for WordPress plugin standards compatibility
- Updated readme.txt with installation instructions and plugin description

= 1.0.0 - January 31, 2023 =
- Initial WordPress plugin release
- Initial release with basic tracking pixel functionality and core files (usermaven.php, readme.txt)
- Admin settings for API key configuration
- Implemented requested changes (February 6, 2023)