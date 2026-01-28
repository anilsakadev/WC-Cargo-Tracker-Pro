# WC Cargo Tracker Pro

WooCommerce için gelişmiş kargo takip entegrasyonu - SMS bildirimleri, çoklu dil desteği ve kurumsal düzeyde güvenlik.

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-blue.svg)](https://wordpress.org/)
[![WooCommerce](https://img.shields.io/badge/WooCommerce-8.0%2B-purple.svg)](https://woocommerce.com/)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4.svg)](https://php.net/)
[![Lisans](https://img.shields.io/badge/Lisans-GPLv2-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

**[English](README.md)** | **[Deutsch](README_DE.md)** | **[Español](README_ES.md)** | **[Polski](README_PL.md)** | **[Русский](README_RU.md)**

---

## Özellikler

### Kargo Takibi
- **14+ Hazır Kargo Firması** - Yurtiçi, Aras, MNG, PTT, Sürat, UPS, DHL, FedEx ve daha fazlası
- **Özel Kargo Firması Desteği** - Sınırsız sayıda özel kargo firması ekleyin
- **Tek Tıkla Takip** - Müşteriler kargolarını doğrudan e-postadan takip edebilir
- **Sipariş Meta Kutusu** - WooCommerce sipariş düzenleme ekranında kolay takip numarası girişi
- **Otomatik Durum Değişikliği** - Takip bilgisi eklendiğinde sipariş otomatik olarak "Kargoya Verildi" olur

### SMS Bildirimleri
- **3 SMS Sağlayıcı Desteği**
  - **NetGSM** - Türkiye'nin lider SMS altyapısı
  - **Twilio** - Global SMS platformu
  - **Verimor** - Türk SMS sağlayıcısı
- **Gerçek API Entegrasyonu** - Production-ready, mock değil
- **Çoklu Dil SMS Şablonları** - Her dil için ayrı şablon
- **Test Modu** - SMS göndermeden log tutun (kredi harcanmaz)
- **Akıllı Dil Algılama** - WPML/Polylang sipariş dilini veya eklenti ayarlarını kullanır

### E-posta Entegrasyonu
- **WooCommerce E-posta Hook** - Takip bilgisi otomatik olarak sipariş e-postalarına eklenir
- **Şık HTML Şablonu** - Kargo bilgisi ve takip butonu ile stilize edilmiş takip kutusu
- **Düz Metin Desteği** - Düz metin e-postalarla tam uyumluluk
- **E-posta Önizleme** - Admin panelinden e-posta şablonunu önizleyin
- **Filtrelerle Özelleştirilebilir** - `wc_cargo_tracker_email_title` ve `wc_cargo_tracker_email_button_text`

### Toplu Yükleme
- **CSV İçe Aktarma** - Birden fazla sipariş için takip numaralarını tek seferde yükleyin
- **Örnek Şablon** - Doğru format için indirilebilir CSV şablonu
- **Doğrulama** - Sipariş ID, kargo firması ve takip numaraları için sıkı doğrulama
- **Formül Enjeksiyon Koruması** - Elektronik tablo formül saldırılarına karşı CSV temizleme
- **Hata Raporlama** - Her başarısız satır için detaylı hata mesajları

### Çoklu Dil Desteği
- **6 Dil Dahil**
  - English (en_US)
  - Türkçe (tr_TR)
  - Deutsch (de_DE)
  - Español (es_ES)
  - Polski (pl_PL)
  - Русский (ru_RU)
- **WPML Uyumlu** - WPML meta verisinden sipariş dilini algılar
- **Polylang Uyumlu** - Polylang sipariş yerel ayarıyla çalışır
- **Dil Bazlı SMS Şablonları** - Her dil için farklı mesaj şablonları

### Güvenlik Özellikleri
- **Şifrelenmiş Kimlik Bilgileri** - SMS API kimlik bilgileri AES-256-CBC ile şifrelenir
- **Hız Sınırlama** - SMS spam'ını önler
  - Telefon başına saatte max 3 SMS
  - Sipariş başına günde max 5 SMS
  - Saatte global max 100 SMS
  - Aynı numaraya minimum 60 saniye aralık
- **SSRF Koruması** - Özel kargo takip URL'leri için doğrulama
- **XSS Önleme** - `wp_localize_script` ile nonce yönetimi
- **CSRF Koruması** - Tüm formlarda WordPress nonce doğrulaması
- **Girdi Temizleme** - Tüm kullanıcı girdileri düzgün şekilde temizlenir ve kaçış karakterleri uygulanır

### Yönetici Paneli
- **İstatistik Widget'ı** - WordPress panosunda hızlı istatistikler
- **Sistem Logları** - Tüm SMS denemelerini durumlarıyla görüntüleyin (başarılı/başarısız/hız sınırlı)
- **Log İstatistikleri** - Başarı oranlarını gösteren görsel kartlar
- **Otomatik Log Temizliği** - 30 günden eski loglar otomatik silinir
- **Sekmeli Arayüz** - Ayar bölümleri arasında temiz navigasyon

### Teknik Özellikler
- **HPOS Uyumlu** - WooCommerce Yüksek Performanslı Sipariş Depolama için tam destek
- **PHP 8.1+ Strict Types** - Katı tip bildirimleriyle modern PHP
- **PSR-4 Autoloading** - Temiz namespace yapısı
- **WordPress Kodlama Standartları** - WordPress geliştirme en iyi uygulamalarını takip eder
- **Genişletilebilir Mimari** - Kolay genişletme için provider factory deseni

---

## Gereksinimler

- WordPress 6.0 veya üzeri
- WooCommerce 8.0 veya üzeri
- PHP 8.1 veya üzeri
- OpenSSL uzantısı (kimlik bilgisi şifreleme için)

---

## Kurulum

1. Eklenti zip dosyasını indirin
2. **WordPress Yönetici → Eklentiler → Yeni Ekle → Eklenti Yükle** bölümüne gidin
3. Zip dosyasını yükleyin ve **Şimdi Yükle**'ye tıklayın
4. Eklentiyi etkinleştirin
5. Yönetici menüsünde **Cargo Tracker Pro**'ya gidin

---

## Yapılandırma

### SMS Ayarları

1. **Cargo Tracker Pro → SMS Ayarları**'na gidin
2. Bildirim dilinizi seçin
3. SMS Hizmetini etkinleştirin
4. SMS sağlayıcınızı seçin (NetGSM, Twilio veya Verimor)
5. API kimlik bilgilerinizi girin:
   - **NetGSM**: Kullanıcı Adı, Şifre, Gönderici Kimliği
   - **Twilio**: Account SID, Auth Token, Gönderen Numara
   - **Verimor**: Kullanıcı Adı, Şifre, Gönderici Kimliği (max 11 karakter)
6. Her dil için SMS şablonlarını özelleştirin
7. Ayarları kaydedin

### Özel Kargo Firması Ekleme

1. **Cargo Tracker Pro → Kargo Firmaları**'na gidin
2. Firma adını girin
3. `{tracking_number}` yer tutucusuyla takip URL'sini girin
   - Örnek: `https://kargo.com/takip?no={tracking_number}`
4. **Ekle**'ye tıklayın

### Toplu Yükleme

1. **Cargo Tracker Pro → Toplu Yükleme**'ye gidin
2. Örnek CSV şablonunu indirin
3. Doldurun: `order_id, tracking_number, provider_key`
4. Yükleyin ve işleyin

---

## Mevcut Filtreler

```php
// E-posta takip kutusu başlığını özelleştirin
add_filter('wc_cargo_tracker_email_title', function($title, $order) {
    return 'Özel Başlığınız';
}, 10, 2);

// E-posta buton metnini özelleştirin
add_filter('wc_cargo_tracker_email_button_text', function($text, $order) {
    return 'Şimdi Takip Et!';
}, 10, 2);

// SMS ayarlarını değiştirin
add_filter('wc_cargo_tracker_sms_settings', function($settings) {
    // Özel ayarlar ekleyin
    return $settings;
});
```

---

## SMS Şablon Değişkenleri

SMS şablonlarınızda bu yer tutucuları kullanın:

| Değişken | Açıklama |
|----------|----------|
| `{customer_name}` | Müşterinin tam adı |
| `{order_id}` | WooCommerce sipariş ID'si |
| `{tracking_number}` | Kargo takip numarası |
| `{tracking_url}` | Tam takip URL'si |

---

## Dosya Yapısı

```
wp-cargo-tracker-pro/
├── wc-cargo-tracker.php          # Ana eklenti dosyası
├── includes/
│   ├── Admin/
│   │   ├── AdminMenu.php         # Yönetici menüsü ve sekmeler
│   │   ├── BulkUpload.php        # CSV toplu yükleme
│   │   ├── DashboardWidget.php   # WP pano widget'ı
│   │   ├── EmailPreview.php      # E-posta şablonu önizleme
│   │   ├── LogManager.php        # Log yönetimi
│   │   ├── OrderMetaBox.php      # Sipariş düzenleme meta kutusu
│   │   ├── Settings.php          # Eklenti ayarları
│   │   └── Tabs/
│   │       ├── DashboardTab.php
│   │       ├── LogsTab.php
│   │       └── ProvidersTab.php
│   ├── Core/
│   │   └── OrderStatus.php       # Özel "Kargoya Verildi" durumu
│   ├── Emails/
│   │   └── EmailIntegrator.php   # E-posta takip bilgisi
│   ├── Frontend/
│   │   └── OrderDisplay.php      # Ön yüz sipariş görüntüleme
│   ├── Providers/
│   │   ├── ProviderInterface.php
│   │   ├── ProviderLibrary.php   # Dahili kargo firmaları
│   │   ├── CustomProvider.php
│   │   └── [Kargo Sınıfları]
│   ├── Security/
│   │   ├── Encryption.php        # AES-256 şifreleme
│   │   ├── CredentialsManager.php
│   │   └── RateLimiter.php       # SMS hız sınırlama
│   ├── SMS/
│   │   ├── SMSInterface.php
│   │   ├── SMSManager.php        # SMS orkestrasyon
│   │   └── Services/
│   │       ├── NetGSMServisi.php
│   │       ├── TwilioServisi.php
│   │       └── VerimorServisi.php
│   ├── Autoloader.php
│   └── ProviderFactory.php
└── uninstall.php
```

---

## Değişiklik Günlüğü

### 1.0.0
- İlk sürüm
- 14+ kargo firması
- SMS entegrasyonu (NetGSM, Twilio, Verimor)
- Çoklu dil desteği (EN, TR, DE, ES, PL, RU)
- Toplu CSV yükleme
- E-posta entegrasyonu
- Güvenlik özellikleri (şifreleme, hız sınırlama, SSRF/XSS koruması)
- HPOS uyumluluğu

---

## Lisans

Bu eklenti GPLv2 veya üzeri lisansı altında lisanslanmıştır.

---

## Geliştirici

**Anıl Çağlar SAKA**

- Web Sitesi: [anilsaka.dev](https://anilsaka.dev)

---

## Destek

Hata raporları ve özellik istekleri için lütfen GitHub issues sayfasını kullanın.
