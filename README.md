# WC Cargo Tracker Pro

Advanced cargo tracking integration for WooCommerce with SMS notifications, multi-language support, and enterprise-grade security.

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-blue.svg)](https://wordpress.org/)
[![WooCommerce](https://img.shields.io/badge/WooCommerce-8.0%2B-purple.svg)](https://woocommerce.com/)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4.svg)](https://php.net/)
[![License](https://img.shields.io/badge/License-GPLv2-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

**[Türkçe](README_TR.md)** | **[Deutsch](README_DE.md)** | **[Español](README_ES.md)** | **[Polski](README_PL.md)** | **[Русский](README_RU.md)**

---

## Features

### Cargo Tracking
- **14+ Pre-configured Carriers** - Yurtiçi, Aras, MNG, PTT, Sürat, UPS, DHL, FedEx, and more
- **Custom Carrier Support** - Add unlimited custom shipping providers with tracking URL templates
- **One-Click Tracking** - Customers can track their packages directly from order emails
- **Order Meta Box** - Easy tracking number entry in WooCommerce order edit screen
- **Automatic Status Change** - Orders automatically change to "Shipped" when tracking info is added

### SMS Notifications
- **3 SMS Providers Supported**
  - **NetGSM** - Turkey's leading SMS gateway
  - **Twilio** - Global SMS platform
  - **Verimor** - Turkish SMS provider
- **Real API Integration** - Production-ready, not mock implementations
- **Multi-language SMS Templates** - Separate templates for each supported language
- **Test Mode** - Log SMS without sending (no credits used)
- **Smart Language Detection** - Uses WPML/Polylang order language or falls back to plugin settings

### Email Integration
- **WooCommerce Email Hook** - Tracking info automatically added to order emails
- **Beautiful HTML Template** - Styled tracking box with carrier info and track button
- **Plain Text Support** - Full compatibility with plain text emails
- **Email Preview** - Preview email template from admin panel
- **Customizable via Filters** - `wc_cargo_tracker_email_title` and `wc_cargo_tracker_email_button_text`

### Bulk Upload
- **CSV Import** - Upload tracking numbers for multiple orders at once
- **Sample Template** - Downloadable CSV template for correct formatting
- **Validation** - Strict validation for order IDs, provider keys, and tracking numbers
- **Formula Injection Protection** - CSV sanitization against spreadsheet formula attacks
- **Error Reporting** - Detailed error messages for each failed row

### Multi-Language Support
- **6 Languages Included**
  - English (en_US)
  - Türkçe (tr_TR)
  - Deutsch (de_DE)
  - Español (es_ES)
  - Polski (pl_PL)
  - Русский (ru_RU)
- **WPML Compatible** - Detects order language from WPML metadata
- **Polylang Compatible** - Works with Polylang order locale
- **Per-Language SMS Templates** - Different message templates for each language

### Security Features
- **Encrypted Credentials** - SMS API credentials stored with AES-256-CBC encryption
- **Rate Limiting** - Prevents SMS spam
  - Max 3 SMS per phone per hour
  - Max 5 SMS per order per day
  - Max 100 SMS globally per hour
  - Minimum 60 seconds between SMS to same number
- **SSRF Protection** - URL validation for custom carrier tracking URLs
- **XSS Prevention** - Nonce handling via `wp_localize_script`
- **CSRF Protection** - WordPress nonce verification on all forms
- **Input Sanitization** - All user inputs properly sanitized and escaped

### Admin Dashboard
- **Statistics Widget** - Quick stats on WordPress dashboard
- **System Logs** - View all SMS attempts with status (success/failed/rate-limited)
- **Log Statistics** - Visual cards showing success rates
- **Auto Log Cleanup** - Logs older than 30 days automatically deleted
- **Tabbed Interface** - Clean navigation between settings sections

### Technical Features
- **HPOS Compatible** - Full support for WooCommerce High-Performance Order Storage
- **PHP 8.1+ Strict Types** - Modern PHP with strict type declarations
- **PSR-4 Autoloading** - Clean namespace structure
- **WordPress Coding Standards** - Follows WordPress development best practices
- **Extensible Architecture** - Provider factory pattern for easy extension

---

## Requirements

- WordPress 6.0 or higher
- WooCommerce 8.0 or higher
- PHP 8.1 or higher
- OpenSSL extension (for credential encryption)

---

## Installation

1. Download the plugin zip file
2. Go to **WordPress Admin → Plugins → Add New → Upload Plugin**
3. Upload the zip file and click **Install Now**
4. Activate the plugin
5. Navigate to **Cargo Tracker Pro** in the admin menu

---

## Configuration

### SMS Settings

1. Go to **Cargo Tracker Pro → SMS Settings**
2. Select your notification language
3. Enable SMS Service
4. Choose your SMS provider (NetGSM, Twilio, or Verimor)
5. Enter your API credentials:
   - **NetGSM**: Username, Password, Sender ID
   - **Twilio**: Account SID, Auth Token, From Number
   - **Verimor**: Username, Password, Sender ID (max 11 chars)
6. Customize SMS templates for each language
7. Save settings

### Adding Custom Carriers

1. Go to **Cargo Tracker Pro → Shipping Providers**
2. Enter provider name
3. Enter tracking URL with `{tracking_number}` placeholder
   - Example: `https://carrier.com/track?id={tracking_number}`
4. Click **Add**

### Bulk Upload

1. Go to **Cargo Tracker Pro → Bulk Upload**
2. Download the sample CSV template
3. Fill in: `order_id, tracking_number, provider_key`
4. Upload and process

---

## Available Filters

```php
// Customize email tracking box title
add_filter('wc_cargo_tracker_email_title', function($title, $order) {
    return 'Your Custom Title';
}, 10, 2);

// Customize email button text
add_filter('wc_cargo_tracker_email_button_text', function($text, $order) {
    return 'Track Now!';
}, 10, 2);

// Modify SMS settings
add_filter('wc_cargo_tracker_sms_settings', function($settings) {
    // Add custom settings
    return $settings;
});
```

---

## SMS Template Variables

Use these placeholders in your SMS templates:

| Variable | Description |
|----------|-------------|
| `{customer_name}` | Customer's full name |
| `{order_id}` | WooCommerce order ID |
| `{tracking_number}` | Shipment tracking number |
| `{tracking_url}` | Full tracking URL |

---

## File Structure

```
wp-cargo-tracker-pro/
├── wc-cargo-tracker.php          # Main plugin file
├── includes/
│   ├── Admin/
│   │   ├── AdminMenu.php         # Admin menu & tabs
│   │   ├── BulkUpload.php        # CSV bulk upload
│   │   ├── DashboardWidget.php   # WP dashboard widget
│   │   ├── EmailPreview.php      # Email template preview
│   │   ├── LogManager.php        # Log management
│   │   ├── OrderMetaBox.php      # Order edit meta box
│   │   ├── Settings.php          # Plugin settings
│   │   └── Tabs/
│   │       ├── DashboardTab.php
│   │       ├── LogsTab.php
│   │       └── ProvidersTab.php
│   ├── Core/
│   │   └── OrderStatus.php       # Custom "Shipped" status
│   ├── Emails/
│   │   └── EmailIntegrator.php   # Email tracking info
│   ├── Frontend/
│   │   └── OrderDisplay.php      # Frontend order display
│   ├── Providers/
│   │   ├── ProviderInterface.php
│   │   ├── ProviderLibrary.php   # Built-in carriers
│   │   ├── CustomProvider.php
│   │   └── [Carrier Classes]
│   ├── Security/
│   │   ├── Encryption.php        # AES-256 encryption
│   │   ├── CredentialsManager.php
│   │   └── RateLimiter.php       # SMS rate limiting
│   ├── SMS/
│   │   ├── SMSInterface.php
│   │   ├── SMSManager.php        # SMS orchestration
│   │   └── Services/
│   │       ├── NetGSMServisi.php
│   │       ├── TwilioServisi.php
│   │       └── VerimorServisi.php
│   ├── Autoloader.php
│   └── ProviderFactory.php
└── uninstall.php
```

---

## Changelog

### 1.0.0
- Initial release
- 14+ shipping providers
- SMS integration (NetGSM, Twilio, Verimor)
- Multi-language support (EN, TR, DE, ES, PL, RU)
- Bulk CSV upload
- Email integration
- Security features (encryption, rate limiting, SSRF/XSS protection)
- HPOS compatibility

---

## License

This plugin is licensed under the GPLv2 or later.

---

## Author

**Anıl Çağlar SAKA**

- Website: [anilsaka.dev](https://anilsaka.dev)

---

## Support

For bug reports and feature requests, please use the GitHub issues page.
# WC-Cargo-Tracker-Pro
