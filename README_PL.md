# WC Cargo Tracker Pro

Zaawansowana integracja śledzenia przesyłek dla WooCommerce z powiadomieniami SMS, obsługą wielojęzyczną i bezpieczeństwem na poziomie korporacyjnym.

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-blue.svg)](https://wordpress.org/)
[![WooCommerce](https://img.shields.io/badge/WooCommerce-8.0%2B-purple.svg)](https://woocommerce.com/)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4.svg)](https://php.net/)
[![Licencja](https://img.shields.io/badge/Licencja-GPLv2-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

**[English](README.md)** | **[Türkçe](README_TR.md)** | **[Deutsch](README_DE.md)** | **[Español](README_ES.md)** | **[Русский](README_RU.md)**

---

## Funkcje

### Śledzenie Przesyłek
- **14+ Wstępnie Skonfigurowanych Przewoźników** - Yurtiçi, Aras, MNG, PTT, Sürat, UPS, DHL, FedEx i więcej
- **Obsługa Niestandardowych Przewoźników** - Dodaj nieograniczoną liczbę własnych dostawców
- **Śledzenie Jednym Kliknięciem** - Klienci mogą śledzić paczki bezpośrednio z e-maili zamówień
- **Meta Box Zamówienia** - Łatwe wprowadzanie numeru śledzenia na ekranie edycji zamówienia
- **Automatyczna Zmiana Statusu** - Zamówienia automatycznie zmieniają status na "Wysłane" po dodaniu informacji o śledzeniu

### Powiadomienia SMS
- **3 Obsługiwanych Dostawców SMS**
  - **NetGSM** - Wiodąca turecka bramka SMS
  - **Twilio** - Globalna platforma SMS
  - **Verimor** - Turecki dostawca SMS
- **Prawdziwa Integracja API** - Gotowe do produkcji, nie implementacje testowe
- **Wielojęzyczne Szablony SMS** - Oddzielne szablony dla każdego obsługiwanego języka
- **Tryb Testowy** - Loguj SMS bez wysyłania (bez zużycia kredytów)
- **Inteligentne Wykrywanie Języka** - Używa języka zamówienia WPML/Polylang lub ustawień wtyczki

### Integracja E-mail
- **Hook E-mail WooCommerce** - Informacje o śledzeniu automatycznie dodawane do e-maili zamówień
- **Piękny Szablon HTML** - Stylizowane pole śledzenia z informacjami o przewoźniku i przyciskiem śledzenia
- **Obsługa Zwykłego Tekstu** - Pełna kompatybilność z e-mailami tekstowymi
- **Podgląd E-mail** - Podgląd szablonu e-mail z panelu administracyjnego
- **Możliwość Dostosowania przez Filtry** - `wc_cargo_tracker_email_title` i `wc_cargo_tracker_email_button_text`

### Masowe Przesyłanie
- **Import CSV** - Prześlij numery śledzenia dla wielu zamówień naraz
- **Przykładowy Szablon** - Szablon CSV do pobrania z prawidłowym formatem
- **Walidacja** - Ścisła walidacja ID zamówień, kluczy dostawców i numerów śledzenia
- **Ochrona przed Wstrzyknięciem Formuł** - Sanityzacja CSV przeciwko atakom formułami arkuszy kalkulacyjnych
- **Raportowanie Błędów** - Szczegółowe komunikaty o błędach dla każdego nieudanego wiersza

### Obsługa Wielojęzyczna
- **6 Języków w Zestawie**
  - English (en_US)
  - Türkçe (tr_TR)
  - Deutsch (de_DE)
  - Español (es_ES)
  - Polski (pl_PL)
  - Русский (ru_RU)
- **Kompatybilność z WPML** - Wykrywa język zamówienia z metadanych WPML
- **Kompatybilność z Polylang** - Działa z ustawieniami lokalnymi zamówienia Polylang
- **Szablony SMS dla Każdego Języka** - Różne szablony wiadomości dla każdego języka

### Funkcje Bezpieczeństwa
- **Zaszyfrowane Dane Uwierzytelniające** - Dane API SMS przechowywane z szyfrowaniem AES-256-CBC
- **Ograniczanie Szybkości** - Zapobiega spamowi SMS
  - Maks. 3 SMS na telefon na godzinę
  - Maks. 5 SMS na zamówienie dziennie
  - Maks. 100 SMS globalnie na godzinę
  - Minimum 60 sekund między SMS na ten sam numer
- **Ochrona SSRF** - Walidacja URL dla niestandardowych URL śledzenia przewoźników
- **Zapobieganie XSS** - Obsługa nonce przez `wp_localize_script`
- **Ochrona CSRF** - Weryfikacja nonce WordPress na wszystkich formularzach
- **Sanityzacja Danych Wejściowych** - Wszystkie dane użytkownika prawidłowo oczyszczone i zabezpieczone

### Panel Administracyjny
- **Widget Statystyk** - Szybkie statystyki na pulpicie WordPress
- **Logi Systemowe** - Wyświetl wszystkie próby SMS ze statusem (sukces/nieudane/ograniczone)
- **Statystyki Logów** - Wizualne karty pokazujące wskaźniki sukcesu
- **Automatyczne Czyszczenie Logów** - Logi starsze niż 30 dni są automatycznie usuwane
- **Interfejs z Kartami** - Czysta nawigacja między sekcjami ustawień

### Funkcje Techniczne
- **Kompatybilność z HPOS** - Pełna obsługa WooCommerce High-Performance Order Storage
- **PHP 8.1+ Strict Types** - Nowoczesny PHP ze ścisłymi deklaracjami typów
- **Autoloading PSR-4** - Czysta struktura namespace
- **Standardy Kodowania WordPress** - Zgodność z najlepszymi praktykami rozwoju WordPress
- **Rozszerzalna Architektura** - Wzorzec factory dostawców dla łatwego rozszerzania

---

## Wymagania

- WordPress 6.0 lub wyższy
- WooCommerce 8.0 lub wyższy
- PHP 8.1 lub wyższy
- Rozszerzenie OpenSSL (dla szyfrowania danych uwierzytelniających)

---

## Instalacja

1. Pobierz plik zip wtyczki
2. Przejdź do **WordPress Admin → Wtyczki → Dodaj Nową → Wyślij Wtyczkę**
3. Prześlij plik zip i kliknij **Zainstaluj Teraz**
4. Aktywuj wtyczkę
5. Przejdź do **Cargo Tracker Pro** w menu administracyjnym

---

## Konfiguracja

### Ustawienia SMS

1. Przejdź do **Cargo Tracker Pro → Ustawienia SMS**
2. Wybierz język powiadomień
3. Włącz Usługę SMS
4. Wybierz dostawcę SMS (NetGSM, Twilio lub Verimor)
5. Wprowadź swoje dane uwierzytelniające API:
   - **NetGSM**: Nazwa użytkownika, Hasło, ID Nadawcy
   - **Twilio**: Account SID, Auth Token, Numer Nadawcy
   - **Verimor**: Nazwa użytkownika, Hasło, ID Nadawcy (maks. 11 znaków)
6. Dostosuj szablony SMS dla każdego języka
7. Zapisz ustawienia

### Dodawanie Niestandardowych Przewoźników

1. Przejdź do **Cargo Tracker Pro → Przewoźnicy**
2. Wprowadź nazwę dostawcy
3. Wprowadź URL śledzenia z znacznikiem `{tracking_number}`
   - Przykład: `https://przewoznik.pl/sledz?id={tracking_number}`
4. Kliknij **Dodaj**

### Masowe Przesyłanie

1. Przejdź do **Cargo Tracker Pro → Masowe Przesyłanie**
2. Pobierz przykładowy szablon CSV
3. Wypełnij: `order_id, tracking_number, provider_key`
4. Prześlij i przetwórz

---

## Zmienne Szablonu SMS

Użyj tych znaczników w swoich szablonach SMS:

| Zmienna | Opis |
|---------|------|
| `{customer_name}` | Pełne imię i nazwisko klienta |
| `{order_id}` | ID zamówienia WooCommerce |
| `{tracking_number}` | Numer śledzenia przesyłki |
| `{tracking_url}` | Pełny URL śledzenia |

---

## Dziennik Zmian

### 1.0.0
- Pierwsze wydanie
- 14+ przewoźników
- Integracja SMS (NetGSM, Twilio, Verimor)
- Obsługa wielojęzyczna (EN, TR, DE, ES, PL, RU)
- Masowe przesyłanie CSV
- Integracja e-mail
- Funkcje bezpieczeństwa (szyfrowanie, ograniczanie szybkości, ochrona SSRF/XSS)
- Kompatybilność z HPOS

---

## Licencja

Ta wtyczka jest licencjonowana na GPLv2 lub nowszej.

---

## Autor

**Anıl Çağlar SAKA**

- Strona: [anilsaka.dev](https://anilsaka.dev)

---

## Wsparcie

W przypadku raportów o błędach i próśb o funkcje, użyj strony GitHub issues.
