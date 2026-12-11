# Projekt WWW — laboratoria 1–9

**Aktualna wersja projektu: v1.8**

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

Aktualna wersja projektu to **v1.8**.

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

## Baza danych i zapytania SQL

Projekt wykorzystuje bazę danych MariaDB `moja_strona_lab9`.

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

Zapytanie wykorzystuje parametr przekazywany przez PDO. `LIMIT 1` ogranicza wynik do jednego rekordu. Unikalny indeks `alias` gwarantuje, że alias wskazuje najwyżej jedną podstronę.

Wynik EXPLAIN dla aliasu `glowna`:

| Parametr | Wynik |
|---|---|
| `type` | `const` |
| `possible_keys` | `alias` |
| `key` | `alias` |
| `rows` | `1` |

MariaDB wykorzystuje indeks `alias` i szacuje odczyt jednego rekordu. Potwierdza to prawidłowe wykorzystanie indeksu przy pobieraniu konkretnej podstrony.

**2. Pobieranie menu**

Zapytanie pobiera wszystkie opublikowane podstrony i sortuje je według identyfikatora:

```sql
SELECT alias, page_title
FROM page_list
WHERE status = 1
ORDER BY id;
```

Wynik zawiera wszystkie rekordy spełniające warunek `status = 1`. Menu jest generowane dynamicznie na podstawie danych z bazy.

**3. Zapisywanie, edycja i usuwanie podstron**

Operacje administracyjne wykorzystują zapytania przygotowane PDO. Dodawanie i edycja zapisują dane podstrony, natomiast usuwanie wskazuje rekord na podstawie jego identyfikatora.

Przykładowe zapytanie edycji:

```sql
UPDATE page_list
SET alias = :alias,
    page_title = :page_title,
    page_content = :page_content,
    status = :status
WHERE id = :id;
```

Przykładowe zapytanie usuwania:

```sql
DELETE FROM page_list
WHERE id = :id;
```

Klucz główny `id` jednoznacznie identyfikuje rekord. Zapytania przygotowane PDO oddzielają dane użytkownika od składni SQL. Przed usunięciem rekord jest sprawdzany, a strona główna o aliasie `glowna` nie może zostać usunięta.

## Przepływy żądań HTTP

### 1. Odczyt strony

- Metoda: GET.
- Adres: `index.php?idp=glowna` lub inny poprawny alias.
- Dane wejściowe: parametr GET `idp`.
- Walidacja: sprawdzenie typu parametru i formatu aliasu.
- Obsługa: funkcja `PokazPodstrone()` pobiera opublikowaną podstronę z tabeli `page_list`.
- Menu: pobierane są wszystkie opublikowane podstrony.
- Sukces: zwrócenie strony z kodem HTTP 200.
- Błąd: nieprawidłowy lub nieistniejący alias powoduje odpowiedź HTTP 404, a błąd bazy danych może spowodować HTTP 500.

### 2. Zapis CMS

- Metoda: POST.
- Adres: `admin/admin.php`.
- Dane wejściowe: akcja formularza, token CSRF, identyfikator podstrony w przypadku edycji lub usuwania oraz dane podstrony.
- Walidacja: sprawdzenie sesji administratora, tokenu CSRF, typów i zakresów danych, aliasu, tytułu, treści oraz statusu.
- Uprawnienia: operacja wymaga aktywnej sesji administratora.
- Obsługa: dane HTML są oczyszczane przez HTML Purifier, a zapytania do bazy wykonywane są przez PDO.
- Sukces: zapis lub usunięcie rekordu i przekierowanie HTTP 303.
- Błąd: nieprawidłowe dane, brak uprawnień, konflikt aliasu lub brak rekordu powodują odpowiednią odpowiedź HTTP i komunikat dla administratora.

### 3. Wysyłka formularza kontaktowego

- Metoda: POST.
- Adres: `index.php?idp=kontakt`.
- Dane wejściowe: token CSRF, adres e-mail, temat i treść wiadomości.
- Walidacja: funkcja `WalidujDaneKontaktu()` sprawdza typ i obecność pól, format e-mail oraz długość tematu i treści.
- Ograniczenie częstotliwości: kolejna próba jest blokowana przez 30 sekund w ramach sesji.
- Obsługa: `ObsluzKontakt()` przygotowuje wiadomość i przekazuje ją do funkcji `WyslijWiadomosc()`.
- Wysyłka: PHPMailer korzysta z konfiguracji SMTP zapisanej w `cfg_mail.php`.
- Odbiorca i nadawca: adresy są pobierane z konfiguracji aplikacji. Adres klienta jest ustawiany jako Reply-To.
- Sukces: wiadomość zostaje wysłana, a użytkownik otrzymuje przekierowanie HTTP 303.
- Błąd: nieprawidłowe dane powodują HTTP 400, nieprawidłowy token CSRF HTTP 403, przekroczenie limitu HTTP 429, a problem z pocztą HTTP 503.

### 4. Ustawienie nowego hasła administratora

- Metoda: POST.
- Adres: `reset_hasla.php`.
- Dane wejściowe: token resetujący, token CSRF, nowe hasło i jego powtórzenie.
- Walidacja: sprawdzenie typu i formatu tokenu, zgodności haseł oraz wymaganej długości hasła.
- Weryfikacja tokenu: baza przechowuje skrót SHA-256 tokenu i datę jego wygaśnięcia.
- Obsługa: funkcja `ZmienHasloAdministratora()` przygotowuje nowy hash hasła i wykonuje pojedyncze zapytanie UPDATE.
- Aktualizacja: hasło zostaje zmienione, dane tokenu są usuwane, a `session_version` zostaje zwiększone.
- Sukces: wcześniejsze sesje administratora zostają unieważnione.
- Błąd: nieprawidłowy, wykorzystany lub wygasły token powoduje odrzucenie operacji. Błędy serwera są obsługiwane bez ujawniania szczegółów użytkownikowi.

Otworzenie linku resetującego metodą GET nie zużywa tokenu. Token jest wykorzystywany dopiero przy przesłaniu formularza metodą POST. Dzięki temu automatyczne skanery linków w wiadomościach e-mail nie powodują przypadkowego unieważnienia linku przed jego użyciem przez administratora.

## Wymagania

- Przeglądarka internetowa, np. Google Chrome.
- XAMPP z serwerem Apache i obsługą PHP.
- MariaDB lub MySQL.
- Rozszerzenia PHP `PDO` i `pdo_mysql`.
- Rozszerzenie PHP `mbstring`.
- Composer do instalowania zależności PHP.
- jQuery 4.0.0 dołączone lokalnie w projekcie.
- Mailpit do lokalnego testowania wysyłki wiadomości e-mail.

## Uruchomienie projektu

1. Zainstaluj i uruchom XAMPP Control Panel.
2. Uruchom serwer Apache oraz bazę danych MySQL.
3. Upewnij się, że katalog główny Apache wskazuje na folder `www`.
4. Utwórz bazę danych `moja_strona_lab9`.
5. Zaimportuj strukturę i dane tabeli `page_list` z plików `sql/schema.sql` i `sql/seed.sql`.
6. Wykonaj skrypt `sql/08_admin.sql`, aby utworzyć tabelę `admin_accounts`.
7. Utwórz użytkowników bazy danych z odpowiednimi uprawnieniami dla publicznego odczytu, panelu administracyjnego i uwierzytelniania administratorów.
8. W katalogu projektu `lab9` uruchom instalację zależności:

```powershell
composer install
```

9. Przygotuj lokalne pliki konfiguracyjne na podstawie dostępnych plików przykładowych:
   - `cfg.php` na podstawie `cfg.example.php`;
   - `admin/cfg_admin.php` na podstawie `admin/cfg_admin.example.php`;
   - `cfg_auth.php` z konfiguracją połączenia uwierzytelniającego;
   - `cfg_mail.php` z konfiguracją poczty SMTP.
10. Uzupełnij dane dostępowe i ustawienia zgodnie z lokalną konfiguracją MariaDB oraz Mailpit.
11. Upewnij się, że w tabeli `admin_accounts` znajduje się konto administratora z hashem hasła wygenerowanym za pomocą `password_hash()`.

### Uruchomienie Mailpit

Mailpit należy uruchomić w osobnym oknie PowerShell:

```powershell
mailpit --smtp 127.0.0.1:1025 --listen 127.0.0.1:8025
```

Panel skrzynki odbiorczej jest dostępny pod adresem:

`http://127.0.0.1:8025`

Wiadomości wysyłane przez projekt są przechwytywane lokalnie i nie są przekazywane na zewnętrzne skrzynki pocztowe.

### Adresy projektu

- `http://localhost/lab9/` — strona główna.
- `http://localhost/lab9/index.php?idp=produkt` — podstrona produktu.
- `http://localhost/lab9/index.php?idp=kontakt` — formularz kontaktowy.
- `http://localhost/lab9/index.php?idp=filmy` — podstrona z filmami.
- `http://localhost/lab9/lab4.php` — katalog produktów PHP.
- `http://localhost/lab9/status.php` — skrypt obsługujący zapytania AJAX.
- `http://localhost/lab9/admin/admin.php` — panel administracyjny CMS.
- `http://localhost/lab9/reset_hasla.php` — strona resetowania hasła administratora.

Aby zakończyć działanie serwerów, kliknij Stop przy Apache i MySQL w XAMPP Control Panel. Mailpit można zatrzymać za pomocą Ctrl+C w oknie PowerShell, w którym został uruchomiony.

**Uwaga:** Projekt jest skonfigurowany do pracy lokalnej. Apache korzysta bezpośrednio z folderu `www`, dzięki czemu zmiany zapisane w PyCharm są dostępne bez kopiowania plików do katalogu `htdocs`.

Do uruchomienia panelu administracyjnego wymagane jest wcześniejsze skonfigurowanie lokalnych połączeń z bazą danych oraz utworzenie konta administratora w tabeli `admin_accounts`.

## Schemat działania katalogu PHP

1. Rozpoczęcie sesji za pomocą `session_start()`.
2. Wczytanie danych produktów z pliku `includes/produkty.php` za pomocą `require_once`.
3. Odczytanie i sprawdzenie parametru GET odpowiedzialnego za filtrowanie kategorii.
4. Sprawdzenie, czy przesłano formularz metodą POST.
5. Weryfikacja danych formularza: produktu, ilości, poprawności identyfikatora i dostępności magazynowej.
6. W przypadku błędu wyświetlenie komunikatu i zwrócenie kodu HTTP 400.
7. W przypadku poprawnych danych zapisanie wyboru w sesji i przekierowanie do katalogu kodem HTTP 303.
8. Wyświetlenie produktów, formularzy oraz ostatniego zapisanego wyboru.

## Testy

Przeprowadzone testy opisano w pliku `TESTY.md`.

W ramach wcześniejszych laboratoriów sprawdzano strukturę HTML, responsywność, dostępność, JavaScript, jQuery, komunikację AJAX, katalog PHP, wspólny szablon, dynamiczne ładowanie podstron, osadzone filmy YouTube oraz panel administracyjny CMS.

W ramach laboratorium 9 ponownie sprawdzono najważniejsze funkcjonalności po refaktoryzacji:

- wyświetlanie strony głównej, menu i katalogu;
- poprawność wyświetlania polskich znaków;
- logowanie i wylogowanie administratora;
- wyświetlanie listy podstron w panelu;
- wysyłanie poprawnej wiadomości kontaktowej;
- walidację nieprawidłowego adresu e-mail po stronie serwera;
- odbieranie wiadomości w Mailpit;
- wysyłanie prośby o reset hasła i odbieranie wiadomości z linkiem;
- zachowanie danych w bazie podczas testów;
- kontrolę składni zmienianych plików PHP.

Test pełnej zmiany hasła nie został wykonany, ponieważ nie było potrzeby zmieniania aktualnego hasła administratora. Szczegółowe wyniki testów i ich statusy znajdują się w `TESTY.md`.

## Źródła grafik

Grafiki produktów wykorzystane w projekcie pochodzą ze stron produktowych RTV EURO AGD:

- Telewizor Samsung UE55U8092HU — https://www.euro.com.pl/telewizory-led-lcd-plazmowe/samsung-telewizor-ue55u8092hu.bhtml
- Słuchawki JLab GO Lux ANC — https://www.euro.com.pl/sluchawki/jlab-go-lux-anc-nauszne-bluetooth-5-4-grafitowy.bhtml
- Robot kuchenny MPM TRM-01 — https://www.euro.com.pl/roboty-wieloczynnosciowe/mpm-trm-01.bhtml
