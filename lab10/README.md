# Projekt WWW — laboratoria 1–10

**Aktualna wersja projektu: v1.9**

## Opis projektu

Projekt przedstawia prostą stronę internetową sklepu RTV AGD. Zawiera stronę główną, podstrony dotyczące produktów i kontaktu, stronę z materiałami wideo oraz katalog produktów obsługiwany przez PHP.

W ramach laboratorium 1 przygotowano strukturę stron w semantycznym HTML oraz responsywny wygląd przy użyciu CSS.

W ramach laboratorium 2 dodano funkcje JavaScript: przełączanie motywu z zapamiętywaniem ustawienia, filtrowanie produktów, zegar oraz dynamiczną wycenę i walidację formularza kontaktowego.

W ramach laboratorium 3 wykorzystano bibliotekę jQuery 4.0.0 do tworzenia animacji elementów strony. Przygotowano trzy niezależne animacje, obsługę klawiatury, resetowanie animacji oraz uwzględnienie preferencji ograniczenia ruchu użytkownika. Dodatkowo skonfigurowano lokalny serwer Apache z obsługą PHP oraz komunikację AJAX.

W ramach laboratorium 4 przygotowano katalog produktów obsługiwany przez PHP. Dodano filtrowanie produktów metodą GET, formularz wyboru produktu metodą POST, walidację danych po stronie serwera oraz zapisywanie ostatniego wyboru w sesji.

W ramach laboratorium 5 przebudowano strukturę strony, wprowadzając wspólny szablon PHP. Główne elementy strony, takie jak nagłówek, menu, sekcja główna i stopka, znajdują się w pliku `index.php`. Dodano dynamiczne ładowanie podstron na podstawie parametru GET `idp`, dynamiczne menu oraz obsługę błędów HTTP 404 i 500. Przygotowano także podstronę z trzema filmami YouTube powiązanymi z produktami sklepu.

Laboratorium 6 rozwija projekt z laboratorium 5. Treści podstron zostały przeniesione do bazy danych MariaDB i są pobierane przez PHP za pomocą PDO. Utworzono tabelę `page_list`, przygotowano funkcję pobierającą opublikowane podstrony na podstawie aliasu oraz dynamiczne menu. Dodano również obsługę szkiców i odpowiedzi HTTP 404 oraz 500.

Laboratorium 7 rozwija system CMS przygotowany w laboratorium 6. Utworzono panel administracyjny umożliwiający zarządzanie podstronami. Dodano logowanie administratora, obsługę sesji, zabezpieczenie formularzy za pomocą tokenów CSRF oraz operacje dodawania, edycji i usuwania podstron. Wprowadzono osobną konfigurację połączenia administracyjnego z bazą danych, walidację danych i oczyszczanie treści HTML za pomocą biblioteki HTML Purifier. Zabezpieczono również stronę główną przed usunięciem i odpublikowaniem.

Laboratorium 8 rozwija CMS z laboratorium 7 o formularz kontaktowy obsługujący wysyłkę wiadomości e-mail oraz mechanizm resetowania hasła administratora. Wykorzystano bibliotekę PHPMailer i lokalny serwer SMTP Mailpit. Dodano tabelę `admin_accounts` przechowującą konta administratorów, hashe haseł i dane potrzebne do resetowania hasła. Wprowadzono ochronę CSRF, limity częstotliwości żądań, walidację danych, jednorazowe tokeny resetujące z ograniczonym czasem ważności oraz unieważnianie aktywnych sesji po zmianie hasła.

Laboratorium 9 rozwija projekt z laboratorium 8 poprzez porządkowanie i refaktoryzację istniejącego kodu. Zachowano dotychczasowe funkcjonalności strony, panelu CMS, formularza kontaktowego i resetowania hasła. Wydzielono walidację danych formularza kontaktowego do osobnej funkcji, uporządkowano odpowiedzialności funkcji, dodano dokumentację PHPDoc do kluczowych funkcji oraz sprawdzono zapytania SQL i wykorzystywane indeksy. Przygotowano również dokumentację przepływów żądań HTTP i testów.

Laboratorium 10 rozpoczyna etap budowy sklepu internetowego. Projekt został skopiowany z laboratorium 9 do osobnego katalogu `lab10`. Przygotowano oddzielną bazę danych `moja_strona_lab10`, skonfigurowano osobne konta użytkowników bazy danych oraz zaktualizowano konfigurację połączeń. Wersję projektu oznaczono jako `v1.9`. Dalsze funkcjonalności laboratorium 10 zostaną opisane po ich wykonaniu.

Aktualna wersja projektu to **v1.9**.

## Struktura projektu

- `index.php` — główny plik strony zawierający wspólny szablon HTML, nagłówek, dynamiczne menu, sekcję główną i stopkę.
- `lab4.php` — niezależny katalog produktów obsługiwany przez PHP.
- `status.php` — skrypt PHP zwracający odpowiedź serwera dla komunikacji AJAX.
- `cfg.php` — lokalna konfiguracja publicznego połączenia z bazą danych za pomocą PDO.
- `cfg.example.php` — przykładowa konfiguracja publicznego połączenia z bazą danych bez rzeczywistych danych dostępowych.
- `cfg_auth.php` — lokalna konfiguracja połączenia PDO wykorzystywanego do uwierzytelniania administratorów.
- `cfg_mail.php` — lokalna konfiguracja serwera SMTP, nadawcy, odbiorcy i bazowego adresu aplikacji.
- `showpage.php` — funkcja pobierająca opublikowaną podstronę z bazy danych na podstawie aliasu.
- `contact.php` — obsługa formularza kontaktowego, walidacji danych, wysyłania wiadomości e-mail i operacji związanych z resetowaniem hasła.
- `reset_hasla.php` — obsługa strony resetowania hasła administratora.
- `sql/schema.sql` — definicja struktury bazy danych i tabeli `page_list`.
- `sql/seed.sql` — początkowe dane podstron.
- `sql/08_admin.sql` — skrypt tworzący tabelę `admin_accounts` na potrzeby uwierzytelniania administratorów i resetowania haseł.
- `admin/admin.php` — panel administracyjny CMS obsługujący logowanie, wylogowanie i zarządzanie podstronami.
- `admin/cfg_admin.php` — lokalna konfiguracja administracyjnego połączenia z bazą danych.
- `admin/cfg_admin.example.php` — przykładowa konfiguracja administracyjna bez rzeczywistych danych dostępowych.
- `admin/purifier.php` — konfiguracja HTML Purifier i dozwolonych elementów HTML.
- `includes/naglowek.php` — fragment nagłówka wykorzystywany przez katalog PHP.
- `includes/produkty.php` — dane produktów zapisane w tablicy PHP.
- `css/style.css` — arkusz stylów CSS odpowiedzialny za wygląd i układ responsywny.
- `js/main.js` — funkcje JavaScript obsługujące interakcje z laboratoriów 1 i 2.
- `js/lab3.js` — funkcje jQuery oraz komunikacja AJAX przygotowane w laboratorium 3.
- `vendor/` — lokalne biblioteki i zależności projektu instalowane przez Composer.
- `composer.json` — definicja zależności PHP instalowanych przez Composer.
- `composer.lock` — zapis wersji zależności.
- `img/` — grafiki wykorzystywane na stronach.
- `TESTY.md` — opis przeprowadzonych testów, oczekiwanych wyników i zaobserwowanych rezultatów.
- `README.md` — opis projektu, jego funkcjonalności i instrukcja uruchomienia.

Pliki zawierające lokalne dane dostępowe, takie jak `cfg.php`, `admin/cfg_admin.php`, `cfg_auth.php` i `cfg_mail.php`, nie powinny być publikowane w repozytorium. Do repozytorium należy dołączać przykładowe konfiguracje bez rzeczywistych haseł i danych dostępowych.

## Funkcjonalności

### Laboratoria 1–8

Dotychczasowe funkcjonalności projektu zostały zachowane. Obejmują:

- semantyczną strukturę HTML i responsywny wygląd;
- przełączanie motywu i filtrowanie produktów za pomocą JavaScript;
- zegar, dynamiczną wycenę i walidację formularza;
- animacje jQuery i komunikację AJAX;
- katalog produktów obsługiwany przez PHP;
- filtrowanie produktów metodą GET i wybór produktów metodą POST;
- zapisywanie ostatniego wyboru w sesji;
- wspólny szablon PHP i dynamiczne ładowanie podstron;
- przechowywanie treści w bazie MariaDB;
- dynamiczne menu i ukrywanie nieopublikowanych podstron;
- panel administracyjny CMS;
- logowanie, wylogowanie i zarządzanie podstronami;
- walidację danych, tokeny CSRF i oczyszczanie HTML przez HTML Purifier;
- formularz kontaktowy i wysyłanie wiadomości przez PHPMailer;
- lokalne przechwytywanie wiadomości przez Mailpit;
- resetowanie hasła administratora za pomocą jednorazowych tokenów.

### Laboratorium 9 — refaktoryzacja i porządkowanie kodu

Laboratorium 9 koncentruje się na poprawie organizacji kodu bez zmiany dotychczasowego sposobu działania strony.

**Standard kodowania**

- W zmienianych plikach PHP zastosowano formatowanie zgodne z przyjętymi zasadami PHP-FIG.
- Zastosowano wcięcia składające się z czterech spacji.
- Uporządkowano rozmieszczenie instrukcji i nawiasów klamrowych.
- Ograniczono powtarzanie odpowiedzialności w funkcjach.
- Zachowano dotychczasowe publiczne adresy plików i sposób korzystania ze strony.

**Walidacja formularza kontaktowego**

- Wydzielono funkcję `WalidujDaneKontaktu()`.
- Funkcja przyjmuje dane formularza i zwraca sprawdzone dane oraz listę błędów.
- Walidacja obejmuje obecność pól, ich typ, adres e-mail, długość tematu i długość wiadomości.
- Funkcja `ObsluzKontakt()` wykorzystuje wynik walidacji do wyświetlenia błędów lub dalszej obsługi wysyłki.
- Zachowano ochronę CSRF, ograniczenie częstotliwości wysyłania i obsługę błędów SMTP.
- Zachowano rozdzielenie adresu nadawcy skonfigurowanego w aplikacji od adresu klienta przekazywanego jako Reply-To.

**Dokumentacja funkcji**

- Dodano dokumentację PHPDoc do kluczowych funkcji.
- Opisano parametry wejściowe i zwracane wartości.
- Udokumentowano istotne skutki uboczne, takie jak wysyłanie wiadomości e-mail, aktualizacja bazy danych i przekierowania HTTP.
- Dokumentacja obejmuje między innymi funkcję wysyłania wiadomości, walidację formularza kontaktowego i operacje resetowania hasła.

**Panel administracyjny i sesje**

- Zachowano wspólną funkcję `AdminSesjaAktywna()` sprawdzającą zalogowanie administratora i zgodność wersji sesji z bazą danych.
- Sprawdzanie sesji jest wykorzystywane przed dostępem do chronionych funkcji panelu.
- Zachowano ochronę CSRF przed operacjami zmieniającymi dane.
- Zachowano ochronę strony głównej przed usunięciem i odpublikowaniem.
- Zachowano dotychczasowe uprawnienia użytkowników bazy danych.

### Laboratorium 10 — budowa sklepu internetowego, część 1

Laboratorium 10 rozwija projekt na podstawie kopii laboratorium 9. Prace są prowadzone w osobnym katalogu `lab10` i na oddzielnej bazie danych `moja_strona_lab10`.

Przygotowano osobne konta MariaDB dla publicznego odczytu podstron, uwierzytelniania administratora oraz operacji administracyjnych CMS.

Aktualny etap obejmuje przygotowanie projektu do dalszej rozbudowy. Szczegółowy opis funkcjonalności, struktury bazy danych i testów zostanie uzupełniony po zakończeniu implementacji laboratorium 10.

## Baza danych i zapytania SQL

Projekt wykorzystuje bazę danych MariaDB `moja_strona_lab10`.

Tabela `page_list` zawiera następujące kolumny:

| Kolumna | Typ | Przeznaczenie |
|---|---|---|
| `id` | `INT UNSIGNED` | Identyfikator podstrony, klucz główny i AUTO_INCREMENT |
| `alias` | `VARCHAR(20)` | Unikalny alias podstrony |
| `page_title` | `VARCHAR(255)` | Tytuł podstrony |
| `page_content` | `TEXT` | Treść podstrony |
| `status` | `TINYINT UNSIGNED` | Status publikacji, domyślnie 1 |

Tabela wykorzystuje dwa indeksy:

- `PRIMARY KEY` na kolumnie `id`.
- Unikalny indeks `alias` na kolumnie `alias`.

Indeks `alias` zapobiega tworzeniu podstron o powtarzających się aliasach i przyspiesza wyszukiwanie podstron.

### Najważniejsze zapytania SQL

**1. Odczyt podstrony na podstawie aliasu**

Zapytanie znajduje opublikowaną podstronę o określonym aliasie. Wykorzystywane jest w funkcji `PokazPodstrone()` w pliku `showpage.php`.

```sql
SELECT id, page_title, page_content
FROM page_list
WHERE alias = :alias AND status = 1
LIMIT 1;
```

**2. Pobieranie opublikowanych podstron**

Zapytanie pobiera listę wszystkich opublikowanych podstron i jest wykorzystywane przy wyświetlaniu dostępnych podstron serwisu.

```sql
SELECT id, page_title, alias
FROM page_list
WHERE status = 1
ORDER BY id;
```

**3. Aktualizacja podstrony**

Zapytanie umożliwia zmianę tytułu, treści i statusu podstrony w panelu administracyjnym.

```sql
UPDATE page_list
SET page_title = :page_title,
    page_content = :page_content,
    status = :status
WHERE id = :id;
```

**4. Usuwanie podstrony**

Zapytanie usuwa podstronę na podstawie jej identyfikatora.

```sql
DELETE FROM page_list
WHERE id = :id;
```

### Analiza wydajności zapytania

Dla zapytania wyszukującego podstronę po aliasie wykonano analizę za pomocą `EXPLAIN`.

```sql
EXPLAIN
SELECT id, page_title, page_content
FROM page_list
WHERE alias = 'glowna' AND status = 1
LIMIT 1;
```
