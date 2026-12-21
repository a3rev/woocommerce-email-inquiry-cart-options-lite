=== Email Inquiry & Cart Options for WooCommerce ===
Contributors: a3rev, nguyencongtuan
Tags: WooCommerce, WooCommerce Email Inquiry, WooCommerce Catalog Visibility, WooCommerce add to cart, WooCommerce Brochure Page, WooCommerce product Emails
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 3.5.3
License: GPLv3
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Set Product Page Rules, Hide Add to Cart, Hide Price, Show Email Inquiry, Filter Rules by Roles for logged in users. 100% Mobile responsive Email Inquiry form!

== Description ==

Email Inquiry & Cart Options for WooCommerce allows you to fine tune the e-commerce accessibility on your WooCommerce site by setting 'Rules' that apply to all site visitors. Fine tune access to the e-commerce function for logged in users by assigning the Rules to WordPress user roles, including the WooCommerce Customer and Store manager Roles.

Add a space saving and impressive pop-up email inquiry form to your product offering. Pop-up Email Inquiry form is 100% mobile responsive and displays the form beautifully in any mobile in portrait or landscape.

= Catalog Visibility Rules =

* Rule: Hide 'Hide Product Prices'
	- Apply Rule to all not logged in users
	- Filter Rule by user role for logged in users.
* Rule: Hide 'Add to Cart'
	- Apply Rule to all not logged in users
	- Filter Rule by user role for logged in users.
* Rule: Show Email Inquiry Button
	- Apply Rule to all logged in users.
	- Filter Rule by user Role for logged in users.

=  Apply Rules to Roles =

Fine tune your entire Catalog visibility by
* 'Apply Rules to Roles' - Configure which user roles each Rule is to Apply too. Fine grained control over what your account holders can see and access once they are logged into your site.

= Email Product Inquiry Form =

Email Inquiry & Cart Options uses the WordPress email config and requires no external email plugin. Features

* Instantly adds a Product Email Inquiry button to every product page.
* Option to use hyperlinked text instead of a Button.
* Email Inquiry form is a pop up form. 
* Fully mobile responsive pop up form
* Set pop up styles from the plugins settings
* Set the receiver email address.
* Set a receiver cc email address
* Name field has option to turn ON or OFF *Required field
* Telephone Field has ON or OFF option to show. 
* Telephone Field IF showing has option for *Required field ON or OFF  
* Fully customizable Sent success message shows on a pop-up after inquiry is submitted.
* Use the WordPress text editor (WYSIWYG and HTML) to style the success message (see image under the Screenshots tab on this page).
* **NEW** Email Inquiry shortcodes. Works with New WC Single Product Page Bock Template and page builders like Elementor.

= Compatibility =

All the features of Email Inquiry & Cart Options for WooCommerce including Hide Price, Hide the Cart and Email Inquiry   work with these official WooCommerce plugins.

* WooCommerce Addons Plugin
* WooCommerce Product Bundles Plugin

= GDPR Compliant =

The plugins email contact form has options to turn on GDPR compliance features. They include:

* EU GDPR law complaint email form with option to turn it ON or OFF if not required
* Option to include Privacy Policy Statement with link to privacy Page.
* When on shows Terms and conditions acceptance checkbox on form with Dynamic text.

= Templating =

If you are a coder and wish to add your own style (that can�t be added from the plugins settings) the plugin supports template over rides. Copy any template file into your theme and apply custom CSS from there.

= Premium Upgrade & Support =

Please be aware that whilst we upgrade this plugin regularly time does not permit us to monitor the support forum and provide active support for the Email Inquiry and Cart Options for WooCommerce Free version. 

Premium support and some nice advanced features are available with the [Email Inquiry Ultimate](https://a3rev.com/shop/woocommerce-email-inquiry-ultimate/) Premium version upgrade.

= Contribute =

If you�re interested in contributing to Email Inquiry & Cart Options for WooCommerce head over to the plugins [GitHub Repository](https://github.com/a3rev/woocommerce-email-inquiry-cart-options-lite) to find out how you can pitch in.

Want to add a new language translation? Great! You can contribute via [translate.wordpress.org.](https://translate.wordpress.org/projects/wp-plugins/woocommerce-email-inquiry-cart-options)

== Installation ==

= Minimum Requirements =

* PHP version 7.4 or greater is recommended
* MySQL version 5.6 or greater is recommended

= Automatic installation =

Automatic installation is the easiest option as WordPress handles the file transfers itself and you don't even need to leave your web browser. To do an automatic install of Email Inquiry & Cart Options for WooCommerce, log in to your WordPress admin panel, navigate to the Plugins menu and click Add New.

In the search field type "Email Inquiry & Cart Options for WooCommerce" and click Search Plugins. Once you have found our plugin you can install it by simply clicking Install Now. After clicking that link you will be asked if you are sure you want to install the plugin. Click yes and WordPress will automatically complete the installation.

= Manual installation =

The manual installation method involves downloading our plugin and uploading it to your web server via your favourite FTP application.

1. Download the plugin file to your computer and unzip it
2. Using an FTP program, or your hosting control panel, upload the unzipped plugin folder to your WordPress installations wp-content/plugins/ directory.
3. Activate the plugin from the Plugins menu within the WordPress admin.


== Screenshots ==

1. Transform your WooCommerce store into a brochure site with email inquiry pop up for front end users.
2. Set Rules that apply to all front end users and then select user Roles that the Rule is to apply to.
3. The on page Email pop-up form
4. The on page Email sent success message also shows in the pop up.
5. Use the WordPress text editor to fully customize your success message.

== Usage ==

1. Install and activate the plugin

2. Email & Cart Options

3. Set Product Page Rules and assign to Roles.

4. Click on the Email Inquiry tab and configure your email inquiry button and success message.

5. Have fun.

== Frequently Asked Questions ==

= When can I use this plugin? =

You can use this plugin only when you have installed the WooCommerce plugin.


== Changelog ==

= 3.5.3 - 2026/12/21 =
* Security - Hardening for the email inquiry form, the inquiry button shortcode, the Inquiry Button block and Hide Price
* Tweak - When Hide Add to Cart or Hide Price applies, the product can't be added to the cart
* Tweak - With Hide Price on, variable products show the Email Inquiry button without an Add to Cart button
* Tweak - With Hide Price on, prices are left out of the product data WooCommerce sends to blocks and search engines, and the price filters don't show
* Fix - Inquiry Button block text can contain a % sign

= 3.5.2 - 2026/12/10 =
* Fix - WordPress 7.2: the a3 menu icon in the admin sidebar now lines up with its label instead of sitting too high
* Tweak - The admin menu stylesheet now loads with the plugin version, so browsers fetch the updated file after each update
* Tweak - Tested for compatibility with WordPress 7.2
* Tweak - Tested for compatibility with WooCommerce 11.3

= 3.5.1 - 2026/07/02 =
* Security - Add nonce verification to the public email inquiry submit handler
* Security - Add capability checks and an option/session-key whitelist to the yellow message dismissal handlers
* Security - Add capability check to the shared admin AJAX event handler
* Security - Remove the cleartext SSL-verification bypass on outbound API requests
* Security - Validate the submitter email address before sending the inquiry copy
* Security - Escape output across the email inquiry templates

= 3.5.0 - 2026/03/31 =
* This maintenance release has bug fixes and compatibility with WordPress 7.0, WooCommerce 10.6
* Tweak - Tested for compatibility with WordPress 7.0
* Tweak - Tested for compatibility with WooCommerce 10.6
* Tweak - Update Blocks for compatibility with WordPress 7.0 Block Editor
* Tweak - Improved plugin initialization sequence for better reliability
* Fix - Resolved PHP warnings on image size registration when settings are not yet saved
* Fix - Resolved admin interface loading issue on taxonomy edit pages
* Framework - Updated LESS compiler for compatibility with PHP 8.2 onwards

= 3.4.3 - 2025/06/21 =
* This maintenance release has 1 bug fix
* Fix - Correct product variable is WC_Product class object type
* Credit - Thanks to raratiru for raising the translation issue on wordpress.org support forum

= 3.4.2 - 2025/06/12 =
* This maintenance release has 1 bug fix and compatibility with WordPress 6.8.1 and WooCommerce 9.9.3 
* Tweak - Tested for compatibility with WordPress 6.8.1
* Tweak - Tested for compatibility with WooCommerce 9.9.3
* Fix - Validate product variable is instance of WC_Product classic

= 3.4.1 - 2024/07/13 =
* This release has various tweaks for compatibility with WordPress 6.6 and WooCommerce 8.9.3.
* Tweak - Tested for compatibility with WordPress 6.6
* Tweak - Tested for compatibility with WooCommerce 8.9.3

= Earlier versions =

The full changelog, back to 1.0.0, is in [changelog.txt](https://plugins.svn.wordpress.org/woocommerce-email-inquiry-cart-options/trunk/changelog.txt).

== Upgrade Notice ==

= 3.5.3 =
This release includes security hardening. After this update, on the default settings signed-out visitors can't add products with a hidden price or Add to Cart button to the cart, and Product Collection blocks may show "Read more" in place of "Add to cart". Hidden prices are left out of the product data for blocks and search engines, so Search Console Product reports will change. Purge the page, REST and JS caches after updating.

= 3.5.2 =
This maintenance release fixes the position of the a3 menu icon in the admin sidebar on WordPress 7.2, and has compatibility with WordPress 7.2 and WooCommerce 11.3.

= 3.5.1 =
This release includes security hardening for the email inquiry AJAX handlers and admin settings.

= 3.5.0 =
This maintenance release has bug fixes and compatibility with WordPress 7.0, WooCommerce 10.6

= 3.4.3 =
This maintenance release has 1 bug fix

= 3.4.2 =
This maintenance release has 1 bug fix and compatibility with WordPress 6.8.1 and WooCommerce 9.9.3

= 3.4.1 =
This release has various tweaks for compatibility with WordPress 6.6 and WooCommerce 8.9.3

= 3.4.0 =
This feature release adds auto fill name and email on default form for logged in users.

= 3.3.2 =
This maintenance release has plugin framework updates for compatibility with PHP 8.1 onwards, plus backward compatibility to WooCommerce 6.0.

= 3.3.1 =
This maintenance release has a Code Tweak for compatibility with WordPress 6.4 and WooCommerce 8.2

= 3.3.0 =
This feature release adds a "Product Inquiry Button" Block for use in Gutenberg Templates. Also compatibility with WooCommerce 8.0.3 and WordPress 6.3

= 3.2.2 =
This maintenance release has 2 bug fixes for compatibility with WooCommerce 7.9 and WordPress 6.2.2 or higher.

= 3.2.1 =
This maintenance release fixes a small PHP bug that emerged from the 3.2.0 release.

= 3.2.0 =
* This feature release adds insert Email Inquiry by 2 new shortcodes. Works with New WC Single Product Page Bock Template and page builders like Elementor.

= 3.1.0 =
This release has compatibility with WordPress 6.2.0, WooCommerce 7.6.0 plus declared compatibility with WooCommerce HPOS.

= 3.0.0 =
This feature release removes the fontawesome lib and replaces icons with SVGs plus adds Default Topography option to font controls and has compatibility with WooCommerce 7.2

= 2.9.0 =
This feature release adds Default font from the theme to the font control.

= 2.8.2 =
This maintenance release has 1 bug fix and compatibility with WooCommerce 7.1

= 2.8.1 =
This maintenance release has a security vulnerability patch, plus compatibility with WordPress major version 6.1.0 and WooCommerce version 7.0

= 2.8.0 =
This release is for compatibility with WordPress major version 6.0 and WooCommerce version 6.5.1. It and includes various code tweaks and tweaks to harden security.

= 2.7.0 =
This release has a new Google Fonts API Validation feature plus compatibility with WordPress 5.9 and WooCommerce 6.1.1

= 2.6.3 =
This maintenance release has fixes for compatibility with PHP version 8.x

= 2.6.2 =
This maintenance release has a compatibility bug fix for WooCommerce version 5.9.0 compatibility

= 2.6.1 =
This maintenance release has a PHP fatal Error fix that has arisen out of yesterdays version 2.6.0 feature release.

= 2.6.0 =
This feature release adds compatibility with the WooCommerce Product Bundles plugin

= 2.5.1 =
This maintenance release completes full compatibility with the WooCommerce Products Add-on plugin.

= 2.5.0 =
This feature release adds full compatibility with WooCommerce Product Add-ons.

= 2.4.11 =
This maintenance release has code tweaks for compatibility with WordPress Major version 5.8, WooCommerce version 5.5.1 and some Security Hardening.

= 2.4.9 =
This maintenance release updates 23 deprecated jQuery functions for compatibility with the latest version of jQuery in WordPress 5.7

= 2.4.8 =
This maintenance release is for compatibility with WordPress 5.7 and WooCommerce 5.1

= 2.4.7 =
This maintenance release is for compatibility with WooCommerce major version 4.9.0

= 2.4.6 =
This is an important maintenance release that updates our scripts for compatibility with the latest version of jQuery released in WordPress 5.6

= 2.4.5 =
* This maintenance release is for compatibility with WooCommerce 4.8.0

= 2.4.4 =
This maintenance release has tweaks and a fix for compatibility with WordPress major version 5.6, WooCommerce 4.7.1 and PHP 7.4.8

= 2.4.3 =
This maintenance release is for compatibility with WordPress major version 5.5 and WooCommerce 4.3.1.

= 2.4.2 =
This maintenance release removes form modal popup h tags plus has compatibility with WooCommerce 4.1.0

= 2.4.1 =
This maintenance release is for compatibility with WordPress 5.4, WooCommerce 4.0.1, Travis CI build unit test for compliance with WordPress PHP coding standards and PHP tweaks for compatibility with PHP v 7.0 to 7.4

= 2.4.0 =
This feature release completes the full refactor (frontend and backend) of the plugins PHP to Composer plus compatibility with WordPress 5.3.2 and WooCommerce 3.8.1

= 2.3.0 =
This feature release has a lot including compatibility with WooCommerce 3.8.0, WordPress 5.3 whilst maintaining backward compatibility, PHP upgrade to Composer PHP Dependency Manger and a full security review and update

= 2.2.5 =
Maintenance upgrade to add support for Hide Add to Cart and show Read More on product cards added by WooCommerce Gutenberg block.

= 2.2.4 =
This is a maintenance upgrade to fix a potentially fatal error conflict with sites running PHP 7.3 plus compatibility with WordPress v 5.2.2 and WooCommerce 3.6.4

= 2.2.3 =
This maintenance update has tweaks for compatibility with WordPress 5.2.0 and WooCommerce 3.6.0 major new versions whilst maintaining backward compatibility

= 2.2.2 =
This maintenance upgrade fixes an issue with Variation Price and description display when add to cart is hidden plus compatibility with WooCommerce 3.5.7 and upcoming WordPress 5.2

= 2.2.1 =
This maintenance update is for compatibility with WordPress 5.0.2, WooCommerce 3.5.3 and PHP 7.3. It also includes performance updates to the plugin framework.

= 2.2.0 =
This feature upgrade gives options between show email inquiry on frontend as a Button or Hyperlink text with full style options plus compatibility with WordPress 4.9.7

= 2.1.0 =
This Feature Upgrade adds a new Product Page Rule, Hide Product Price plus full compatibility with WooCommerce Quotes and Orders major version 3.0.0, WooCommerce On Page Checkout and WooCommerce 3.4.3

= 2.0.1 =
Maintenance update fixes a bug with email inquiry showing under footer on some sites plus a tweak to the modal pop up in mobile and fix on framework setting options.

= 2.0.0 =
Major Upgrade. V2 is a massive step forward in the plugins development with 11 new features, new pop up tool, introduction of templating and multiple coding standard enhancements

= 1.4.8 =
Maintenance Update. Compatibility with WordPress 4.9.6 and WooCommerce 3.4.0 and the new GDPR compliance requirements for users in the EU

= 1.4.7 =
Maintenance Update. This version updates the Plugin Framework to v 2.0.2, adds full compatibility with a3rev Dashboard, WordPress v 4.9.4 and WooCoomerce v 3.3.1

= 1.4.6 =
Maintenance Upgrade. Tweaks for compatibility with WooCommerce 3.2.0 and WordPress 4.8.2

= 1.4.5 =
Maintenance Update. 2 code tweaks for compatibility with WordPress major version 4.8.0 and WooCommerce version 3.0.7

= 1.4.4 =
Major Maintenance Update. 5 Code tweaks for full compatibility with WooCommerce v 3.0.2 with backward compatibility to WC v 2.6.0 plus compatibility with WordPress v 4.7.3

= 1.4.3 =
Maintenance Update. 4 code tweaks and full compatibility with WooCommerce version 2.6.6

= 1.4.2 =
Maintenance Update. 1 email subject text bug fix plus a tweak add text domain for translations and full compatibility with WordPress v 4.6.1 and PHP 7.0

= 1.4.1 =
Maintenance Update. 1 bug fix when used with WooCommerce Subscription plugin. Full compatibility with WordPress version 4.6.0 and WooCommerce Version 2.6.4

= 1.4.0 =
Major Feature Upgrade. 14 new features plus 6 code tweaks. Find new admin menu under the WooCommerce menu. New Admin UI, Font Line Height, Auto reply sender, Google Fonts API and much more

= 1.3.4 =
Maintenance Update. Tweaks for full compatibility with WooCommerce version 2.6.1

= 1.3.3 =
Maintenance Update. 5 Tweaks and 1 bug fix for full compatibility with upcoming major WordPress version 4.5.0 and WooCommerce Version 2.5.5

= 1.3.2 =
Major Upgrade for full compatibility with WooCommerce v2.5 with backward compatibility to v2.1 - 7 major code Tweaks

= 1.3.1 =
Feature Upgrade. 1 new feature plus 5 code tweaks for full compatibity with WordPress 4.4 and WooCommerce 2.4.12

= 1.3.0 =
Maintenance Upgrade. 2 Tweak and 1 bug fixes for full compatibility with WooCommerce Version 2.4.6

= 1.2.9 =
Major Maintenance Upgrade. 5 Code Tweaks plus 1 bug fixes for full compatibility with WordPress v 4.3.0 and WooCommerce v 2.4.4

= 1.2.8 =
Important Maintenance Upgrade. 2 x major a3rev Plugin Framework Security Hardening Tweaks plus 1 https bug fix and full compatibility with WooCommerce 2.3.10 and WordPress 4.2.2

= 1.2.7 =
Maintenance Update. 1 Bug fix for full compatibility with PHP caching plugins and full compatibility with WordPress version 4.2.1

= 1.2.6 =
Important Security Patch! - please run this update now. Fixes XSS vulnerability declared and patched in WordPress Security update v 4.1.2

= 1.2.5 =
Maintenance upgrade. Code tweaks for full compatibility with WordPress 4.2.0 and WooCommerce 2.3.8

= 1.2.4 =
Upgrade now for full compatibility with WooCommerce Version 2.3.7 and WordPress version 4.1.1

= 1.2.3 =
Upgrade now for full compatibility with WooCommerce major version release 2.3.0 with backward compatibility to WooCommerce v 2.2.0

= 1.2.2 =
Upgrade now for full compatibility with WooCommerce 2.2.11 and WordPress 4.1. Includes 1 code tweak and a bug fix.

= 1.2.1 =
Upgrade now for 1 Sass bug fix and full compatibility with WooCommerce Version 2.2.2 and WordPress 4.0

= 1.2.0 =
Major version upgrade. Full front end and back end conversion to Sass and Tweaks for full compatibility with WooCommerce 2.2

= 1.1.0.4 =
Upgrade your plugin now for 1 framework code tweak, 1 bug fix and new Italian translation.

= 1.1.0.3 =
Upgrade now for 2 framework code tweaks that makes your plugin fully compatible with WooCommerce version 2.1.11

= 1.1.0.2 =
Update now for 1 new feature, 2 a3rev Plugin framework Tweaks and full compatibility with WooCommerce Version 2.1.9 and WordPress 3.9.1

= 1.1.0.1 =
Upgrade now for full compatibility with WooCommerce Version 2.1.7 and WordPress version 3.9 plus 2 framework tweaks.

= 1.1.0 =
Upgrade now for full compatibility with soon to be released WooCommerce Version 2.1 and just released WordPress version 3.8.1. Includes full backward compatibly with versions 2.0 to 2.0.20 plus 1 bug fix.

= 1.0.9.6 =
Update to latest version of the a3rev plugin Framework. Relatively minor admin panel cosmetic tweaks. Low priority.

= 1.0.9.5 =
Upgrade now to fix the plugins wp-admin display icon in all WordPress version prior to 3.8.0

= 1.0.9.4 =
Upgrade your plugin now for a3rev Plugin Framework compatibility with the new WordPress version 3.8.0 admin UI upgrade. Admin panel full mobile and tablet responsive display.

= 1.0.9.3 =
Update your plugin now for 2 Bug fixes. Hide Grouped products Quantity selectors when hide add to cart rule is ON.

= 1.0.9.2 =
Upgrade now for 4 admin panel UI tweaks plus Product Page Meta UI redesign.

= 1.0.9.1 =
Upgrade now for stricter default form text input field sanitization, improved default form success message pop-up display and Colorbox Pop-up content display tweak.

= 1.0.9 =
Major scheduled upgrade to the Default Contact Form, including 7 new features, and 1 bug fix.

= 1.0.8 =
Major plugin upgrade! All new intuitive app style admin interface featuring conditional logic and associated features and 1 known bug fix.

= 1.0.7 =
Update now for 100% compatibility with WordPress v3.6.0. Includes 2 bug fixes and 1 new Default Contact Form features - pop-up form text editor.

= 1.0.6 =
Update your plugin now for an important charset bug fix.

= 1.0.4 =
Upgrade now to add functionality from 4 new features.

= 1.0.3 =
Upgrade now for major admin User interface upgrade and various minor bug fixes.
