=== WC Cargo Tracker Pro ===
Contributors: Anıl Çağlar SAKA
Tags: woocommerce, kargo, takip, shipping, tracking, sms
Requires at least: 6.0
Tested up to: 6.9
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

WooCommerce için gelişmiş kargo takip entegrasyonu - SMS bildirimleri, çoklu dil desteği ve kurumsal düzeyde güvenlik.

== Description ==

WC Cargo Tracker Pro, WooCommerce mağazaları için geliştirilmiş modern, sağlayıcı tabanlı bir kargo takip eklentisidir. Gönderi takibi yapmanıza, SMS bildirimleri göndermenize ve müşterilerinize tek tıkla paket takibi sunmanıza olanak tanır.

**Temel Özellikler:**

= Kargo Takibi =
* **14+ Ön Yapılandırılmış Kargo Firması** - Yurtiçi, Aras, MNG, PTT, Sürat, UPS, DHL, FedEx ve daha fazlası
* **Özel Kargo Firması Desteği** - Sınırsız özel kargo firması ekleyin
* **Tek Tıkla Takip** - Müşteriler sipariş e-postalarından doğrudan paketlerini takip edebilir
* **Sipariş Meta Kutusu** - WooCommerce sipariş düzenleme ekranında kolay takip numarası girişi
* **Otomatik Durum Değişikliği** - Takip bilgisi eklendiğinde siparişler otomatik olarak "Kargoya Verildi" durumuna geçer

= SMS Bildirimleri =
* **3 SMS Sağlayıcısı Desteği**
  * NetGSM - Türkiye'nin lider SMS gateway'i
  * Twilio - Global SMS platformu
  * Verimor - Türk SMS sağlayıcısı
* **Gerçek API Entegrasyonu** - Üretime hazır, test değil gerçek implementasyonlar
* **Çok Dilli SMS Şablonları** - Her desteklenen dil için ayrı şablonlar
* **Test Modu** - Göndermeden SMS'leri logla (kredi harcanmaz)
* **Akıllı Dil Algılama** - WPML/Polylang sipariş dilini veya eklenti ayarlarını kullanır

= E-posta Entegrasyonu =
* **WooCommerce E-posta Hook'u** - Takip bilgisi sipariş e-postalarına otomatik eklenir
* **Güzel HTML Şablonu** - Kargo firması bilgisi ve takip butonu ile stilize edilmiş takip kutusu
* **Düz Metin Desteği** - Düz metin e-postalarla tam uyumluluk
* **E-posta Önizleme** - Yönetici panelinden e-posta şablonunu önizleyin
* **Filtrelerle Özelleştirilebilir** - `wc_cargo_tracker_email_title` ve `wc_cargo_tracker_email_button_text`

= Toplu Yükleme =
* **CSV İçe Aktarma** - Birden fazla sipariş için takip numaralarını tek seferde yükleyin
* **Örnek Şablon** - Doğru format için indirilebilir CSV şablonu
* **Doğrulama** - Sipariş ID'leri, sağlayıcı anahtarları ve takip numaraları için sıkı doğrulama
* **Formül Enjeksiyon Koruması** - Elektronik tablo formül saldırılarına karşı CSV temizleme
* **Hata Raporlama** - Her başarısız satır için ayrıntılı hata mesajları

= Çoklu Dil Desteği =
* **6 Dil Dahil**
  * English (en_US)
  * Türkçe (tr_TR)
  * Deutsch (de_DE)
  * Español (es_ES)
  * Polski (pl_PL)
  * Русский (ru_RU)
* **WPML Uyumlu** - WPML meta verilerinden sipariş dilini algılar
* **Polylang Uyumlu** - Polylang sipariş locale'i ile çalışır
* **Dile Özel SMS Şablonları** - Her dil için farklı mesaj şablonları

= Güvenlik Özellikleri =
* **Şifrelenmiş Kimlik Bilgileri** - SMS API kimlik bilgileri AES-256-CBC şifrelemesiyle saklanır
* **Hız Sınırlama** - SMS spam'ını önler
  * Telefon başına saatte maksimum 3 SMS
  * Sipariş başına günde maksimum 5 SMS
  * Global olarak saatte maksimum 100 SMS
  * Aynı numaraya SMS'ler arasında minimum 60 saniye
* **SSRF Koruması** - Özel kargo firması takip URL'leri için URL doğrulaması
* **XSS Önleme** - `wp_localize_script` ile nonce işleme
* **CSRF Koruması** - Tüm formlarda WordPress nonce doğrulaması
* **Girdi Temizleme** - Tüm kullanıcı girdileri düzgün şekilde temizlenir ve escape edilir

= Yönetici Paneli =
* **İstatistik Widget'ı** - WordPress panosunda hızlı istatistikler
* **Sistem Logları** - Tüm SMS denemelerini durumla birlikte görüntüleyin (başarılı/başarısız/hız sınırlı)
* **Log İstatistikleri** - Başarı oranlarını gösteren görsel kartlar
* **Otomatik Log Temizleme** - 30 günden eski loglar otomatik olarak silinir
* **Sekmeli Arayüz** - Ayar bölümleri arasında temiz navigasyon

= Teknik Özellikler =
* **HPOS Uyumlu** - WooCommerce High-Performance Order Storage için tam destek
* **PHP 8.1+ Strict Types** - Katı tip tanımlamalı modern PHP
* **PSR-4 Autoloading** - Temiz namespace yapısı
* **WordPress Kodlama Standartları** - WordPress geliştirme en iyi uygulamalarını takip eder
* **Genişletilebilir Mimari** - Kolay genişletme için sağlayıcı fabrika deseni

== Installation ==

1. Eklenti zip dosyasını **WordPress Yönetici → Eklentiler → Yeni Ekle → Eklenti Yükle** ile yükleyin
2. Eklentiyi etkinleştirin
3. Yönetici menüsünde **Cargo Tracker Pro**'ya gidin
4. SMS sağlayıcı ayarlarınızı yapılandırın (isteğe bağlı)
5. Gerekirse özel kargo firmaları ekleyin
6. Siparişlerinize takip numarası eklemeye başlayın!

== Frequently Asked Questions ==

= Hangi kargo firmaları destekleniyor? =
Varsayılan olarak 14+ kargo firması dahildir: Yurtiçi, Aras, MNG, PTT, Sürat, UPS, DHL, FedEx, TNT, Hepsijet, Trendyol Express, Sendeo, Scotty ve Kolay Gelsin. Ayarlar panelinden sınırsız özel kargo firması da ekleyebilirsiniz.

= Nasıl özel kargo firması eklerim? =
**Cargo Tracker Pro → Kargo Firmaları**'na gidin, sağlayıcı adını ve `{tracking_number}` yer tutucusuyla takip URL'sini girin (örn: `https://kargo.com/takip?id={tracking_number}`), ardından Ekle'ye tıklayın.

= Takip linkleri nerede açılıyor? =
Takip linkleri müşteriler için yeni sekmede (target="_blank") açılır.

= SMS bildirimleri nasıl çalışıyor? =
Ayarlarda SMS'i etkinleştirin, sağlayıcınızı seçin (NetGSM, Twilio veya Verimor), API kimlik bilgilerinizi girin ve mesaj şablonlarınızı özelleştirin. Bir siparişe takip bilgisi eklendiğinde SMS otomatik olarak gönderilir.

= Bu eklenti HPOS uyumlu mu? =
Evet! WC Cargo Tracker Pro, WooCommerce High-Performance Order Storage (HPOS) ile tam uyumludur.

= WPML veya Polylang ile kullanabilir miyim? =
Evet, eklenti hem WPML hem de Polylang ile tam uyumludur. Sipariş dilini otomatik olarak algılar ve uygun SMS şablonunu kullanır.

= Kimlik bilgisi depolaması ne kadar güvenli? =
Tüm SMS API kimlik bilgileri veritabanında saklanmadan önce AES-256-CBC şifrelemesi kullanılarak şifrelenir.

== Screenshots ==

1. Yönetici Paneli - Takip Meta Kutusu ile Sipariş Düzenleme Ekranı
2. Müşteri Hesabım Sayfası - Kargom Nerede Butonu
3. Ayarlar Paneli - Kargo Firması Yönetimi
4. Ayarlar Paneli - SMS Yapılandırması
5. Toplu Yükleme - CSV İçe Aktarma Arayüzü
6. Sistem Logları - SMS Teslimat Raporları

== Changelog ==

= 1.0.0 =
* İlk sürüm
* 14+ ön yapılandırılmış kargo firması
* SMS entegrasyonu (NetGSM, Twilio, Verimor)
* Çoklu dil desteği (EN, TR, DE, ES, PL, RU)
* Toplu CSV yükleme
* E-posta entegrasyonu
* Güvenlik özellikleri (şifreleme, hız sınırlama, SSRF/XSS koruması)
* HPOS uyumluluğu
* İstatistikli yönetici paneli

== Upgrade Notice ==

= 1.0.0 =
WC Cargo Tracker Pro'nun ilk sürümü.

== SMS Şablon Değişkenleri ==

SMS şablonlarınızda şu yer tutucuları kullanın:

* `{customer_name}` - Müşterinin tam adı
* `{order_id}` - WooCommerce sipariş ID'si
* `{tracking_number}` - Gönderi takip numarası
* `{tracking_url}` - Tam takip URL'si

== Gereksinimler ==

* WordPress 6.0 veya üzeri
* WooCommerce 8.0 veya üzeri
* PHP 8.1 veya üzeri
* OpenSSL uzantısı (kimlik bilgisi şifrelemesi için)
