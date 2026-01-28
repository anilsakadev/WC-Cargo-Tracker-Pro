# WC Cargo Tracker Pro

Erweiterte Sendungsverfolgung für WooCommerce mit SMS-Benachrichtigungen, Mehrsprachigkeit und Sicherheit auf Unternehmensebene.

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-blue.svg)](https://wordpress.org/)
[![WooCommerce](https://img.shields.io/badge/WooCommerce-8.0%2B-purple.svg)](https://woocommerce.com/)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4.svg)](https://php.net/)
[![Lizenz](https://img.shields.io/badge/Lizenz-GPLv2-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

**[English](README.md)** | **[Türkçe](README_TR.md)** | **[Español](README_ES.md)** | **[Polski](README_PL.md)** | **[Русский](README_RU.md)**

---

## Funktionen

### Sendungsverfolgung
- **14+ Vorkonfigurierte Versanddienstleister** - Yurtiçi, Aras, MNG, PTT, Sürat, UPS, DHL, FedEx und mehr
- **Benutzerdefinierte Versanddienstleister** - Fügen Sie unbegrenzt eigene Versandanbieter hinzu
- **Ein-Klick-Verfolgung** - Kunden können ihre Pakete direkt aus der Bestell-E-Mail verfolgen
- **Bestell-Meta-Box** - Einfache Eingabe der Sendungsnummer im WooCommerce-Bestellbildschirm
- **Automatische Statusänderung** - Bestellungen wechseln automatisch zu "Versendet" wenn Tracking-Info hinzugefügt wird

### SMS-Benachrichtigungen
- **3 SMS-Anbieter unterstützt**
  - **NetGSM** - Führender türkischer SMS-Gateway
  - **Twilio** - Globale SMS-Plattform
  - **Verimor** - Türkischer SMS-Anbieter
- **Echte API-Integration** - Produktionsbereit, keine Mock-Implementierungen
- **Mehrsprachige SMS-Vorlagen** - Separate Vorlagen für jede unterstützte Sprache
- **Testmodus** - SMS protokollieren ohne zu senden (kein Guthaben verbraucht)
- **Intelligente Spracherkennung** - Verwendet WPML/Polylang Bestellsprache oder Plugin-Einstellungen

### E-Mail-Integration
- **WooCommerce E-Mail-Hook** - Tracking-Info wird automatisch zu Bestell-E-Mails hinzugefügt
- **Schöne HTML-Vorlage** - Gestylte Tracking-Box mit Versanddienstleister-Info und Tracking-Button
- **Klartext-Unterstützung** - Volle Kompatibilität mit Klartext-E-Mails
- **E-Mail-Vorschau** - Vorschau der E-Mail-Vorlage im Admin-Panel
- **Anpassbar über Filter** - `wc_cargo_tracker_email_title` und `wc_cargo_tracker_email_button_text`

### Massenupload
- **CSV-Import** - Laden Sie Sendungsnummern für mehrere Bestellungen gleichzeitig hoch
- **Beispielvorlage** - Herunterladbare CSV-Vorlage für korrekte Formatierung
- **Validierung** - Strikte Validierung für Bestell-IDs, Anbieter-Keys und Sendungsnummern
- **Formel-Injection-Schutz** - CSV-Bereinigung gegen Tabellenkalkulations-Formel-Angriffe
- **Fehlerberichterstattung** - Detaillierte Fehlermeldungen für jede fehlgeschlagene Zeile

### Mehrsprachigkeit
- **6 Sprachen enthalten**
  - English (en_US)
  - Türkçe (tr_TR)
  - Deutsch (de_DE)
  - Español (es_ES)
  - Polski (pl_PL)
  - Русский (ru_RU)
- **WPML-kompatibel** - Erkennt Bestellsprache aus WPML-Metadaten
- **Polylang-kompatibel** - Funktioniert mit Polylang-Bestellungslocale
- **Sprachspezifische SMS-Vorlagen** - Unterschiedliche Nachrichtenvorlagen für jede Sprache

### Sicherheitsfunktionen
- **Verschlüsselte Zugangsdaten** - SMS-API-Zugangsdaten mit AES-256-CBC verschlüsselt
- **Ratenbegrenzung** - Verhindert SMS-Spam
  - Max. 3 SMS pro Telefon pro Stunde
  - Max. 5 SMS pro Bestellung pro Tag
  - Max. 100 SMS global pro Stunde
  - Mindestens 60 Sekunden zwischen SMS an dieselbe Nummer
- **SSRF-Schutz** - URL-Validierung für benutzerdefinierte Versanddienstleister-URLs
- **XSS-Prävention** - Nonce-Handling via `wp_localize_script`
- **CSRF-Schutz** - WordPress-Nonce-Verifizierung auf allen Formularen
- **Eingabebereinigung** - Alle Benutzereingaben ordnungsgemäß bereinigt und escaped

### Admin-Dashboard
- **Statistik-Widget** - Schnelle Statistiken im WordPress-Dashboard
- **Systemprotokolle** - Alle SMS-Versuche mit Status anzeigen (erfolgreich/fehlgeschlagen/ratenbegrenzt)
- **Protokoll-Statistiken** - Visuelle Karten mit Erfolgsraten
- **Automatische Protokollbereinigung** - Protokolle älter als 30 Tage werden automatisch gelöscht
- **Tab-Oberfläche** - Saubere Navigation zwischen Einstellungsbereichen

### Technische Funktionen
- **HPOS-kompatibel** - Volle Unterstützung für WooCommerce High-Performance Order Storage
- **PHP 8.1+ Strict Types** - Modernes PHP mit strikten Typdeklarationen
- **PSR-4 Autoloading** - Saubere Namespace-Struktur
- **WordPress-Coding-Standards** - Folgt WordPress-Entwicklungs-Best-Practices
- **Erweiterbare Architektur** - Provider-Factory-Pattern für einfache Erweiterung

---

## Anforderungen

- WordPress 6.0 oder höher
- WooCommerce 8.0 oder höher
- PHP 8.1 oder höher
- OpenSSL-Erweiterung (für Zugangsdaten-Verschlüsselung)

---

## Installation

1. Laden Sie die Plugin-ZIP-Datei herunter
2. Gehen Sie zu **WordPress Admin → Plugins → Installieren → Plugin hochladen**
3. Laden Sie die ZIP-Datei hoch und klicken Sie auf **Jetzt installieren**
4. Aktivieren Sie das Plugin
5. Navigieren Sie zu **Cargo Tracker Pro** im Admin-Menü

---

## Konfiguration

### SMS-Einstellungen

1. Gehen Sie zu **Cargo Tracker Pro → SMS-Einstellungen**
2. Wählen Sie Ihre Benachrichtigungssprache
3. Aktivieren Sie den SMS-Dienst
4. Wählen Sie Ihren SMS-Anbieter (NetGSM, Twilio oder Verimor)
5. Geben Sie Ihre API-Zugangsdaten ein:
   - **NetGSM**: Benutzername, Passwort, Absender-ID
   - **Twilio**: Account SID, Auth Token, Absendernummer
   - **Verimor**: Benutzername, Passwort, Absender-ID (max. 11 Zeichen)
6. Passen Sie SMS-Vorlagen für jede Sprache an
7. Speichern Sie die Einstellungen

### Benutzerdefinierten Versanddienstleister hinzufügen

1. Gehen Sie zu **Cargo Tracker Pro → Versanddienstleister**
2. Geben Sie den Anbieternamen ein
3. Geben Sie die Tracking-URL mit `{tracking_number}` Platzhalter ein
   - Beispiel: `https://versand.de/verfolgen?id={tracking_number}`
4. Klicken Sie auf **Hinzufügen**

### Massenupload

1. Gehen Sie zu **Cargo Tracker Pro → Massenupload**
2. Laden Sie die Beispiel-CSV-Vorlage herunter
3. Füllen Sie aus: `order_id, tracking_number, provider_key`
4. Hochladen und verarbeiten

---

## SMS-Vorlagen-Variablen

Verwenden Sie diese Platzhalter in Ihren SMS-Vorlagen:

| Variable | Beschreibung |
|----------|--------------|
| `{customer_name}` | Vollständiger Name des Kunden |
| `{order_id}` | WooCommerce-Bestell-ID |
| `{tracking_number}` | Sendungsnummer |
| `{tracking_url}` | Vollständige Tracking-URL |

---

## Änderungsprotokoll

### 1.0.0
- Erstveröffentlichung
- 14+ Versanddienstleister
- SMS-Integration (NetGSM, Twilio, Verimor)
- Mehrsprachigkeit (EN, TR, DE, ES, PL, RU)
- Massen-CSV-Upload
- E-Mail-Integration
- Sicherheitsfunktionen (Verschlüsselung, Ratenbegrenzung, SSRF/XSS-Schutz)
- HPOS-Kompatibilität

---

## Lizenz

Dieses Plugin ist unter der GPLv2 oder höher lizenziert.

---

## Autor

**Anıl Çağlar SAKA**

- Website: [anilsaka.dev](https://anilsaka.dev)

---

## Support

Für Fehlerberichte und Funktionsanfragen nutzen Sie bitte die GitHub-Issues-Seite.
