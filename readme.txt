=== WC Cargo Tracker Pro ===
Contributors: Anıl Çağlar SAKA
Tags: woocommerce, shipping, tracking, cargo, sms, shipment
Requires at least: 6.0
Tested up to: 6.9
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Advanced cargo tracking integration for WooCommerce with SMS notifications, multilingual support, and enterprise-grade security.

== Description ==

WC Cargo Tracker Pro is a modern, provider-based cargo tracking plugin developed for WooCommerce stores. It allows you to manage shipment tracking, send SMS notifications, and provide customers with one-click package tracking.

**Key Features:**

= Cargo Tracking =
* **14+ Pre-configured Carriers** - Yurtiçi, Aras, MNG, PTT, Sürat, UPS, DHL, FedEx and more
* **Custom Carrier Support** - Add unlimited custom shipping providers
* **One-Click Tracking** - Customers can track packages directly from order emails
* **Order Meta Box** - Easy tracking number entry in WooCommerce order edit screen
* **Automatic Status Change** - Orders automatically change to "Shipped" when tracking info is added

= SMS Notifications =
* **3 SMS Providers Supported**
  * NetGSM - Leading Turkish SMS gateway
  * Twilio - Global SMS platform
  * Verimor - Turkish SMS provider
* **Real API Integration** - Production-ready, not mock implementations
* **Multilingual SMS Templates** - Separate templates for each supported language
* **Test Mode** - Log SMS without sending (no credits consumed)
* **Smart Language Detection** - Uses WPML/Polylang order language or plugin settings

= Email Integration =
* **WooCommerce Email Hook** - Tracking info automatically added to order emails
* **Beautiful HTML Template** - Styled tracking box with carrier info and tracking button
* **Plain Text Support** - Full compatibility with plain text emails
* **Email Preview** - Preview email template from admin panel
* **Customizable via Filters** - `wc_cargo_tracker_email_title` and `wc_cargo_tracker_email_button_text`

= Bulk Upload =
* **CSV Import** - Upload tracking numbers for multiple orders at once
* **Sample Template** - Downloadable CSV template for correct formatting
* **Validation** - Strict validation for order IDs, provider keys, and tracking numbers
* **Formula Injection Protection** - CSV sanitization against spreadsheet formula attacks
* **Error Reporting** - Detailed error messages for each failed row

= Multilingual Support =
* **6 Languages Included**
  * English (en_US)
  * Turkish (tr_TR)
  * German (de_DE)
  * Spanish (es_ES)
  * Polish (pl_PL)
  * Russian (ru_RU)
* **WPML Compatible** - Detects order language from WPML metadata
* **Polylang Compatible** - Works with Polylang order locale
* **Language-Specific SMS Templates** - Different message templates for each language

= Security Features =
* **Encrypted Credentials** - SMS API credentials stored with AES-256-CBC encryption
* **Rate Limiting** - Prevents SMS spam
  * Max 3 SMS per phone per hour
  * Max 5 SMS per order per day
  * Max 100 SMS globally per hour
  * Minimum 60 seconds between SMS to same number
* **SSRF Protection** - URL validation for custom carrier tracking URLs
* **XSS Prevention** - Nonce handling via `wp_localize_script`
* **CSRF Protection** - WordPress nonce verification on all forms
* **Input Sanitization** - All user inputs properly sanitized and escaped

= Admin Dashboard =
* **Statistics Widget** - Quick stats on WordPress dashboard
* **System Logs** - View all SMS attempts with status (success/failed/rate-limited)
* **Log Statistics** - Visual cards showing success rates
* **Automatic Log Cleanup** - Logs older than 30 days are automatically deleted
* **Tabbed Interface** - Clean navigation between settings sections

= Technical Features =
* **HPOS Compatible** - Full support for WooCommerce High-Performance Order Storage
* **PHP 8.1+ Strict Types** - Modern PHP with strict type declarations
* **PSR-4 Autoloading** - Clean namespace structure
* **WordPress Coding Standards** - Follows WordPress development best practices
* **Extensible Architecture** - Provider factory pattern for easy extension

== Installation ==

1. Upload the plugin zip file via **WordPress Admin → Plugins → Add New → Upload Plugin**
2. Activate the plugin
3. Navigate to **Cargo Tracker Pro** in the admin menu
4. Configure your SMS provider settings (optional)
5. Add custom carriers if needed
6. Start adding tracking numbers to your orders!

== Frequently Asked Questions ==

= Which shipping carriers are supported? =
By default, 14+ carriers are included: Yurtiçi, Aras, MNG, PTT, Sürat, UPS, DHL, FedEx, TNT, Hepsijet, Trendyol Express, Sendeo, Scotty, and Kolay Gelsin. You can also add unlimited custom carriers from the settings panel.

= How do I add a custom carrier? =
Go to **Cargo Tracker Pro → Carriers**, enter the provider name and tracking URL with `{tracking_number}` placeholder (e.g., `https://carrier.com/track?id={tracking_number}`), then click Add.

= Where do tracking links open? =
Tracking links open in a new tab (target="_blank") for customers.

= How do SMS notifications work? =
Enable SMS in settings, choose your provider (NetGSM, Twilio, or Verimor), enter your API credentials, and customize your message templates. SMS will be sent automatically when tracking info is added to an order.

= Is this plugin HPOS compatible? =
Yes! WC Cargo Tracker Pro fully supports WooCommerce High-Performance Order Storage (HPOS).

= Can I use this with WPML or Polylang? =
Yes, the plugin is fully compatible with both WPML and Polylang. It automatically detects the order language and uses the appropriate SMS template.

= How secure is the credential storage? =
All SMS API credentials are encrypted using AES-256-CBC encryption before being stored in the database.

== Screenshots ==

1. Admin Panel - Order Edit Screen with Tracking Meta Box
2. Customer My Account Page - Track Package Button
3. Settings Panel - Carrier Management
4. Settings Panel - SMS Configuration
5. Bulk Upload - CSV Import Interface
6. System Logs - SMS Delivery Reports

== Changelog ==

= 1.0.0 =
* Initial release
* 14+ pre-configured carriers
* SMS integration (NetGSM, Twilio, Verimor)
* Multilingual support (EN, TR, DE, ES, PL, RU)
* Bulk CSV upload
* Email integration
* Security features (encryption, rate limiting, SSRF/XSS protection)
* HPOS compatibility
* Admin dashboard with statistics

== Upgrade Notice ==

= 1.0.0 =
Initial release of WC Cargo Tracker Pro.

== SMS Template Variables ==

Use these placeholders in your SMS templates:

* `{customer_name}` - Customer's full name
* `{order_id}` - WooCommerce order ID
* `{tracking_number}` - Shipment tracking number
* `{tracking_url}` - Full tracking URL

== Requirements ==

* WordPress 6.0 or higher
* WooCommerce 8.0 or higher
* PHP 8.1 or higher
* OpenSSL extension (for credential encryption)
