# Projekt WWW — laboratoria 1, 2, 3, 4, 5, 6, 7 i 8

**Aktualna wersja projektu: v1.7**

## Opis projektu

Projekt przedstawia prostą stronę internetową sklepu RTV AGD. Zawiera stronę główną, podstrony dotyczące produktu i kontaktu, stronę z materiałami wideo oraz katalog produktów obsługiwany przez PHP.

W ramach laboratorium 1 przygotowano strukturę stron w semantycznym HTML oraz responsywny wygląd przy użyciu CSS.

W ramach laboratorium 2 dodano funkcje JavaScript: przełączanie motywu z zapamiętywaniem ustawienia, filtrowanie produktów, zegar oraz dynamiczną wycenę i walidację formularza kontaktowego.

W ramach laboratorium 3 wykorzystano bibliotekę jQuery 4.0.0 do tworzenia animacji elementów strony. Przygotowano trzy niezależne animacje, obsługę klawiatury, resetowanie animacji oraz uwzględnienie preferencji ograniczenia ruchu użytkownika. Dodatkowo skonfigurowano lokalny serwer Apache z obsługą PHP oraz komunikację AJAX.

W ramach laboratorium 4 przygotowano katalog produktów obsługiwany przez PHP. Dodano filtrowanie produktów metodą GET, formularz wyboru produktu metodą POST, walidację danych po stronie serwera oraz zapisywanie ostatniego wyboru w sesji.

W ramach laboratorium 5 przebudowano strukturę strony, wprowadzając wspólny szablon PHP. Główne elementy strony, takie jak nagłówek, menu, sekcja główna i stopka, znajdują się w pliku `index.php`. Dodano dynamiczne ładowanie podstron na podstawie parametru GET `idp`, dynamiczne menu oraz obsługę błędów HTTP 404 i 500. Przygotowano także podstronę z trzema filmami YouTube powiązanymi z produktami sklepu.

Laboratorium 6 rozwija projekt z laboratorium 5. Treści podstron zostały przeniesione do bazy danych MariaDB i są pobierane przez PHP za pomocą PDO. Utworzono bazę danych `moja_strona` z tabelą `page_list`, przygotowano funkcję pobierającą opublikowane podstrony na podstawie aliasu oraz dynamiczne menu. Dodano również obsługę szkiców i odpowiedzi HTTP 404 oraz 500.

Laboratorium 7 rozwija system CMS przygotowany w laboratorium 6. Głównym celem było utworzenie funkcjonalnego panelu administracyjnego umożliwiającego zarządzanie podstronami. Dodano logowanie administratora, obsługę sesji, zabezpieczenie formularzy za pomocą tokenów CSRF oraz operacje dodawania, edycji i usuwania podstron. Wprowadzono osobną konfigurację połączenia administracyjnego z bazą danych, walidację danych i oczyszczanie treści HTML za pomocą biblioteki HTML Purifier. Zabezpieczono również stronę główną przed usunięciem i odpublikowaniem.

Laboratorium 8 rozwija CMS z laboratorium 7 o formularz kontaktowy obsługujący rzeczywistą wysyłkę wiadomości e-mail oraz mechanizm resetowania hasła administratora. Wykorzystano bibliotekę PHPMailer i lokalny serwer SMTP Mailpit. Dodano osobną tabelę `admin_accounts` przechowującą konta administratorów, hashe haseł i dane potrzebne do resetowania hasła. Wprowadzono ochronę CSRF, limity częstotliwości żądań, walidację danych, jednorazowe tokeny resetujące z ograniczonym czasem ważności oraz unieważnianie aktywnych sesji po zmianie hasła.

Aktualna wersja projektu to **v1.7**.

## Struktura projektu

- `index.php` — główny plik strony zawierający wspólny szablon HTML, nagłówek, dynamiczne menu, sekcję główną i stopkę.
- `lab4.php` — niezależny katalog produktów obsługiwany przez PHP.
- `status.php` — skrypt PHP zwracający odpowiedź serwera dla komunikacji AJAX.
- `cfg.php` — lokalna konfiguracja publicznego połączenia z bazą danych za pomocą PDO.
- `cfg.example.php` — przykładowa konfiguracja publicznego połączenia z bazą danych bez rzeczywistych danych dostępowych.
- `cfg_auth.php` — lokalna konfiguracja połączenia PDO wykorzystywanego do uwierzytelniania administratorów.
- `cfg_mail.php` — lokalna konfiguracja serwera SMTP, nadawcy, odbiorcy i bazowego adresu aplikacji.
- `showpage.php` — funkcja pobierająca opublikowaną podstronę z bazy danych na podstawie aliasu.
- `contact.php` — obsługa formularza kontaktowego, wysyłania wiadomości e-mail i operacji związanych z resetowaniem hasła.
- `reset_hasla.php` — obsługa strony resetowania hasła administratora.
- `sql/schema.sql` — definicja struktury bazy danych i tabeli `page_list`.
- `sql/seed.sql` — początkowe dane podstron.
- `sql/08_admin.sql` — skrypt tworzący tabelę `admin_accounts` na potrzeby uwierzytelniania administratorów i resetowania haseł.
- `admin/admin.php` — panel administracyjny CMS obsługujący logowanie, wylogowanie i zarządzanie podstronami.
- `admin/cfg_admin.php` — lokalna konfiguracja administracyjnego połączenia z bazą danych.
- `admin/purifier.php` — konfiguracja HTML Purifier i dozwolonych elementów HTML.
- `admin/cfg_admin.example.php` — przykładowa konfiguracja administracyjna bez rzeczywistych danych dostępowych.
- `includes/naglowek.php` — fragment nagłówka wykorzystywany przez katalog PHP.
- `includes/produkty.php` — dane produktów zapisane w tablicy PHP.
- `css/style.css` — arkusz stylów CSS odpowiedzialny za wygląd i układ responsywny.
- `js/main.js` — funkcje JavaScript obsługujące interakcje z laboratoriów 1 i 2.
- `js/lab3.js` — funkcje jQuery oraz komunikacja AJAX przygotowane w laboratorium 3.
- `vendor/` — lokalne biblioteki i zależności projektu instalowane przez Composer.
- `composer.json` — definicja zależności PHP instalowanych przez Composer.
- `composer.lock` — zapis wersji zainstalowanych zależności.
- `img/` — grafiki wykorzystywane na stronach.
- `TESTY.md` — opis przeprowadzonych testów, oczekiwanych wyników i zaobserwowanych rezultatów.
- `README.md` — opis projektu, jego funkcjonalności i instrukcja uruchomienia.

Pliki zawierające lokalne dane dostępowe, takie jak `cfg.php`, `admin/cfg_admin.php`, `cfg_auth.php` i `cfg_mail.php`, nie powinny być publikowane w repozytorium. Do repozytorium należy dołączać przykładowe konfiguracje bez rzeczywistych haseł i danych dostępowych.

## Funkcjonalności

### Laboratorium 1 — HTML i CSS

- Semantyczna struktura HTML i wspólna nawigacja między stronami.
- Responsywny układ dostosowany do różnych szerokości ekranu.
- Formularz kontaktowy z podstawową walidacją HTML.

### Laboratorium 2 — JavaScript

- Przełączanie jasnego i ciemnego motywu z zapamiętywaniem wyboru w `localStorage`.
- Filtrowanie produktów na podstawie wpisanej nazwy.
- Zegar z przyciskami Start i Stop.
- Dynamiczna wycena produktu zależna od wybranej liczby sztuk.
- Walidacja wiadomości i wyświetlanie podsumowania zapytania na stronie.

Formularz kontaktowy z laboratorium 2 służy do lokalnego podglądu zapytania. Wysyłanie wiadomości e-mail zostało dodane w laboratorium 8.

### Laboratorium 3 — jQuery

- Animacja A — przełączanie rozmiaru elementu między 160 × 90 px a 240 × 130 px.
- Animacja B — powiększanie elementu po najechaniu kursorem lub uzyskaniu fokusu klawiatury.
- Animacja C — stopniowe powiększanie elementu o 20 px szerokości i 10 px wysokości przy każdym zaakceptowanym kliknięciu.
- Ograniczenie Animacji C do pięciu powiększeń.
- Przycisk resetujący Animacje A i C.
- Zatrzymywanie trwających animacji przed rozpoczęciem kolejnych.
- Obsługa preferencji `prefers-reduced-motion`.

### Laboratorium 3 — PHP i AJAX

- Konfiguracja lokalnego serwera Apache z obsługą PHP za pomocą XAMPP.
- Skrypt `status.php` zwracający odpowiedź tekstową „PHP działa”.
- Wysyłanie zapytań AJAX metodą GET.
- Wyświetlanie odpowiedzi serwera bez przeładowania strony.
- Obsługa błędów połączenia, w tym błędu 404.
- Ustawienie limitu czasu oczekiwania na odpowiedź serwera (`timeout: 5000`).
- Weryfikacja komunikacji w narzędziach deweloperskich przeglądarki (Network).

### Laboratorium 4 — PHP, formularze i sesja

- Przechowywanie danych produktów w tablicy PHP w osobnym pliku `includes/produkty.php`.
- Dołączanie plików PHP za pomocą `include` i `require_once`.
- Wyświetlanie produktów przy użyciu pętli `while`.
- Określanie dostępności produktów na podstawie stanu magazynowego.
- Przypisywanie czytelnych nazw kategoriom za pomocą instrukcji `switch`.
- Generowanie listy dostępnych ilości od 1 do 5 przy użyciu pętli `for`.
- Filtrowanie katalogu produktów metodą GET.
- Wybór produktu i liczby sztuk za pomocą formularza przesyłanego metodą POST.
- Walidacja danych po stronie serwera.
- Zwracanie kodu HTTP 400 w przypadku nieprawidłowych danych formularza.
- Zapisywanie poprawnego wyboru produktu i liczby sztuk w sesji PHP.
- Przekierowanie po poprawnym przesłaniu formularza za pomocą kodu HTTP 303.
- Zabezpieczanie wyświetlanego tekstu za pomocą `htmlspecialchars()`.

### Laboratorium 5 — PHP, wspólny szablon i podstrony

- Wprowadzenie wspólnego szablonu PHP zawierającego nagłówek, menu, sekcję główną i stopkę.
- Oddzielenie treści podstron od wspólnego szablonu.
- Dołączanie zawartości za pomocą instrukcji `include`.
- Wykorzystanie stałej `__DIR__` do określania ścieżek do plików.
- Dynamiczne ładowanie podstron na podstawie parametru GET `idp`.
- Dynamiczne generowanie menu na podstawie mapy dostępnych podstron.
- Zmiana tytułu dokumentu HTML zależnie od wybranej podstrony.
- Wyróżnianie aktualnie wybranej pozycji menu za pomocą `aria-current`.
- Walidacja identyfikatorów podstron i obsługa nieprawidłowych parametrów.
- Zwracanie kodów HTTP 404 i 500 w odpowiednich sytuacjach.
- Zabezpieczanie wyświetlanych wartości za pomocą `htmlspecialchars()`.
- Dodanie podstrony z trzema filmami YouTube powiązanymi z produktami sklepu.
- Osadzanie filmów za pomocą elementów `iframe`.

### Laboratorium 6 — PHP, baza danych i podstawy CMS

Laboratorium 6 wprowadziło przechowywanie treści podstron w bazie danych MariaDB.

**Baza danych i konfiguracja PDO**

- Utworzenie bazy danych `moja_strona` z kodowaniem `utf8mb4`.
- Utworzenie tabeli `page_list` z kolumnami `id`, `alias`, `page_title`, `page_content` i `status`.
- Przygotowanie plików `sql/schema.sql` i `sql/seed.sql`.
- Przeniesienie treści podstron do bazy danych.
- Utworzenie użytkownika MySQL `moja_strona_user` z uprawnieniami wyłącznie do odczytu tabeli `page_list`.
- Przygotowanie konfiguracji PDO z kodowaniem UTF-8, trybem wyjątków i wyłączoną emulacją zapytań przygotowanych.
- Zabezpieczenie lokalnych danych dostępowych przez `.gitignore`.

**Pobieranie podstron i dynamiczny szablon**

- Przygotowanie funkcji `PokazPodstrone($pdo, $alias)` w pliku `showpage.php`.
- Pobieranie opublikowanych podstron na podstawie aliasu.
- Zastosowanie zapytań przygotowanych PDO (`prepare()` i `execute()`).
- Dynamiczne generowanie menu na podstawie opublikowanych rekordów.
- Ukrywanie nieopublikowanych podstron przed użytkownikami.
- Obsługa błędów HTTP 404 i 500.
- Rejestrowanie szczegółów błędów serwera w lokalnym logu.

### Laboratorium 7 — PHP, panel administracyjny CMS i bezpieczeństwo

Laboratorium 7 rozwija system CMS przygotowany w laboratorium 6. Jego głównym celem jest umożliwienie administratorowi samodzielnego zarządzania treścią strony bez bezpośredniej edycji rekordów w bazie danych.

**Konfiguracja administracyjna**

- Przygotowanie osobnego pliku `admin/cfg_admin.php` z konfiguracją połączenia administracyjnego PDO.
- Wykorzystanie osobnego użytkownika MySQL `moja_strona_admin` z uprawnieniami SELECT, INSERT, UPDATE i DELETE wyłącznie do tabeli `moja_strona.page_list`.
- Zachowanie publicznego użytkownika `moja_strona_user` z uprawnieniami wyłącznie do odczytu.
- Przechowywanie hasła administratora w postaci bezpiecznego hasha wygenerowanego za pomocą `password_hash()`.
- Wykluczenie lokalnych plików konfiguracyjnych z repozytorium Git.

**Panel administracyjny**

- Przygotowanie panelu administracyjnego w pliku `admin/admin.php`.
- Logowanie administratora z wykorzystaniem `password_verify()`.
- Obsługa sesji PHP i regeneracja identyfikatora sesji po zalogowaniu.
- Zabezpieczenie ciasteczka sesyjnego za pomocą ustawień HttpOnly, SameSite i Secure przy połączeniu HTTPS.
- Wylogowanie za pomocą formularza POST.
- Wyświetlanie listy podstron wraz z identyfikatorami, aliasami, tytułami i statusami.
- Dodawanie nowych podstron.
- Edycja istniejących podstron.
- Usuwanie podstron.
- Obsługa komunikatów po wykonaniu operacji.

**Walidacja i bezpieczeństwo**

- Zabezpieczenie wszystkich formularzy POST tokenami CSRF generowanymi za pomocą `random_bytes()`.
- Weryfikacja tokenów za pomocą `hash_equals()`.
- Walidacja identyfikatorów, aliasów, tytułów, treści i statusów podstron po stronie serwera.
- Wykorzystanie zapytań przygotowanych PDO do operacji na bazie danych.
- Oczyszczanie treści HTML za pomocą biblioteki HTML Purifier.
- Wykorzystanie rozszerzenia HTML5 dla HTML Purifier.
- Zdefiniowanie listy dozwolonych znaczników i atrybutów HTML.
- Ograniczenie dozwolonych adresów iframe do osadzonych materiałów YouTube.
- Usuwanie niebezpiecznych skryptów i atrybutów, takich jak `onclick`.
- Ochrona strony głównej o aliasie `glowna` przed usunięciem i odpublikowaniem.
- Obsługa błędów operacji, w tym nieprawidłowych danych, braku podstrony i powtórzonego aliasu.
- Przekierowanie po poprawnym wykonaniu operacji za pomocą kodu HTTP 303.

**Biblioteki i zależności**

- Wykorzystanie Composer do zarządzania zależnościami PHP.
- Instalacja `ezyang/htmlpurifier`.
- Instalacja `xemlock/htmlpurifier-html5`.
- Przechowywanie bibliotek Composer w katalogu `vendor/`.
- Wykluczenie zależności Composer z repozytorium Git i odtwarzanie ich za pomocą `composer install`.

### Laboratorium 8 — PHP, PHPMailer, formularz kontaktowy i reset hasła

Laboratorium 8 rozwija system CMS o obsługę wiadomości e-mail i odzyskiwanie dostępu do panelu administracyjnego.

**Konfiguracja bazy danych i kont administratorów**

- Przygotowanie osobnej bazy danych `moja_strona_lab8` na podstawie bazy z laboratorium 7.
- Zachowanie tabeli `page_list` i dotychczasowych funkcjonalności CMS.
- Utworzenie tabeli `admin_accounts` za pomocą skryptu `sql/08_admin.sql`.
- Przechowywanie kont administratorów w osobnej tabeli.
- Przechowywanie haseł wyłącznie w postaci hashy generowanych za pomocą `password_hash()`.
- Przygotowanie osobnej konfiguracji połączenia PDO w pliku `cfg_auth.php`.
- Ograniczenie uprawnień połączenia uwierzytelniającego do operacji SELECT i UPDATE na tabeli `admin_accounts`.
- Zachowanie oddzielnych połączeń dla publicznego odczytu treści, zarządzania podstronami oraz obsługi kont administratorów.

**PHPMailer i Mailpit**

- Instalacja biblioteki `phpmailer/phpmailer` za pomocą Composera.
- Wykorzystanie autoloadera `vendor/autoload.php`.
- Przygotowanie wspólnej funkcji wysyłającej wiadomości e-mail w `contact.php`.
- Konfiguracja lokalnego serwera SMTP w pliku `cfg_mail.php`.
- Wykorzystanie Mailpit do przechwytywania wiadomości podczas testowania.
- Wysyłanie wiadomości z wykorzystaniem kodowania UTF-8.
- Ustawienie adresu klienta w nagłówku Reply-To dopiero po poprawnej walidacji.

**Formularz kontaktowy**

- Zachowanie adresu podstrony kontaktowej `index.php?idp=kontakt`.
- Obsługa formularza kontaktowego przez funkcje z pliku `contact.php`.
- Walidacja adresu e-mail, tematu i treści wiadomości po stronie serwera.
- Odrzucanie nieprawidłowych danych oraz danych przesłanych w niewłaściwym formacie.
- Ograniczenie długości tematu do 3–120 znaków.
- Ograniczenie długości wiadomości do 10–2000 znaków.
- Zabezpieczenie formularza tokenem CSRF.
- Ograniczenie częstotliwości wysyłania wiadomości do jednej poprawnej próby na 30 sekund w ramach sesji.
- Przekierowanie HTTP 303 po poprawnym wysłaniu formularza.
- Obsługa błędów wysyłania wiadomości i zwracanie odpowiedzi HTTP 503 w przypadku niedostępności poczty.

**Logowanie i sesje administratora**

- Przeniesienie uwierzytelniania administratora do tabeli `admin_accounts`.
- Weryfikacja hasła za pomocą `password_verify()`.
- Regeneracja identyfikatora sesji po zalogowaniu.
- Przechowywanie identyfikatora konta i wersji sesji administratora.
- Weryfikacja `session_version` przed dostępem do chronionych funkcji panelu.
- Unieważnianie sesji po zmianie wersji sesji w bazie danych.
- Zachowanie dotychczasowych funkcji zarządzania podstronami CMS.

**Resetowanie hasła administratora**

- Przygotowanie formularza przypominania hasła.
- Generowanie losowego tokenu resetującego za pomocą `random_bytes()`.
- Wysyłanie linku resetującego przez PHPMailer.
- Przechowywanie w bazie danych wyłącznie skrótu SHA-256 tokenu.
- Ustawienie ważności tokenu na 15 minut.
- Unieważnianie poprzedniego tokenu po wygenerowaniu nowego.
- Zwracanie takiego samego ogólnego komunikatu dla istniejących i nieistniejących adresów e-mail.
- Weryfikacja tokenu podczas otwierania strony i przesyłania formularza.
- Ograniczenie częstotliwości wysyłania próśb o reset hasła do jednej próby na 30 sekund w ramach sesji.
- Zabezpieczenie formularzy resetowania hasła tokenami CSRF.
- Walidacja nowego hasła, w tym minimalnej długości 12 znaków i maksymalnej długości 72 bajtów.
- Atomowa aktualizacja hasła, usunięcie danych tokenu i zwiększenie `session_version`.
- Odrzucanie tokenów nieprawidłowych, wykorzystanych, zastąpionych lub wygasłych.
- Unieważnianie wcześniejszych sesji administratora po pomyślnej zmianie hasła.

## Wymagania

- Przeglądarka internetowa, np. Google Chrome.
- XAMPP z serwerem Apache i obsługą PHP.
- MariaDB lub MySQL.
- Rozszerzenia PHP `PDO` i `pdo_mysql`.
- Rozszerzenie PHP `mbstring`.
- Composer do instalowania zależności PHP.
- jQuery 4.0.0 dołączone lokalnie w katalogu `vendor/`.
- Mailpit do lokalnego testowania wysyłki wiadomości e-mail.

## Uruchomienie projektu

1. Zainstaluj i uruchom XAMPP Control Panel.
2. Uruchom serwer Apache oraz bazę danych MySQL przyciskami Start.
3. Upewnij się, że katalog główny Apache wskazuje na folder `www`.
4. Skonfiguruj lokalne połączenia z bazą danych w odpowiednich plikach konfiguracyjnych.
5. Przygotuj bazę danych `moja_strona_lab8`, odtwarzając strukturę i dane tabeli `page_list` z laboratorium 7.
6. Wykonaj skrypt `sql/08_admin.sql`, aby utworzyć tabelę `admin_accounts`.
7. Utwórz i skonfiguruj użytkowników bazy danych z odpowiednimi uprawnieniami.
8. W katalogu projektu `lab8` uruchom instalację zależności Composer:

```powershell
composer install
```

9. Przygotuj lokalne pliki konfiguracyjne na podstawie dostępnych plików przykładowych. Uzupełnij dane dostępowe do bazy danych oraz konfigurację poczty SMTP.
10. Upewnij się, że w tabeli `admin_accounts` znajduje się konto administratora z hashem hasła wygenerowanym za pomocą `password_hash()`.

### Uruchomienie Mailpit

Mailpit należy uruchomić w osobnym oknie PowerShell:

```powershell
mailpit --smtp 127.0.0.1:1025 --listen 127.0.0.1:8025
```

Panel skrzynki odbiorczej jest dostępny pod adresem:

`http://127.0.0.1:8025`

Wiadomości wysyłane przez projekt są przechwytywane lokalnie i nie są przekazywane na zewnętrzne skrzynki pocztowe.

### Adresy projektu

Otwórz przeglądarkę i przejdź pod adres odpowiedniego laboratorium:

- `http://localhost/lab3/` — laboratorium 3.
- `http://localhost/lab4/` — laboratorium 4.
- `http://localhost/lab5/` — projekt z laboratorium 5.
- `http://localhost/lab6/` — projekt z laboratorium 6.
- `http://localhost/lab7/` — projekt z laboratorium 7.
- `http://localhost/lab8/` — aktualny projekt z laboratorium 8.
- `http://localhost/lab8/index.php?idp=produkt` — podstrona produktu.
- `http://localhost/lab8/index.php?idp=kontakt` — formularz kontaktowy.
- `http://localhost/lab8/index.php?idp=filmy` — podstrona z filmami.
- `http://localhost/lab8/lab4.php` — katalog produktów PHP.
- `http://localhost/lab8/status.php` — skrypt obsługujący zapytania AJAX.
- `http://localhost/lab8/admin/admin.php` — panel administracyjny CMS.
- `http://localhost/lab8/reset_hasla.php` — strona resetowania hasła administratora.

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

## Dane, formularze i sesja

Dane produktów znajdują się w pliku `includes/produkty.php`. Dzięki temu można oddzielić dane od kodu odpowiedzialnego za wyświetlanie katalogu.

Formularz filtrowania korzysta z metody GET. Wybrana kategoria jest przekazywana w adresie strony i nie zmienia zapisanego wyboru użytkownika.

Formularz wyboru produktu korzysta z metody POST. Dane są sprawdzane po stronie serwera przed zapisaniem ich w sesji. Sesja jest aktualizowana wyłącznie wtedy, gdy wszystkie dane są poprawne.

Limit liczby sztuk jest sprawdzany po stronie PHP. Zmiana limitu wymaga dostosowania zarówno walidacji ilości, jak i generowania opcji formularza.

`require_once` służy do wczytania pliku z danymi produktów oraz plików zawierających funkcje i konfigurację potrzebną do działania projektu. Zapobiega wielokrotnemu dołączeniu tego samego pliku.

## Wspólny szablon PHP

Plik `index.php` pełni funkcję wspólnego szablonu strony. Zawiera elementy powtarzające się na podstronach, takie jak nagłówek, menu nawigacyjne, sekcja główna i stopka.

W laboratorium 5 treści podstron były oddzielone od wspólnego szablonu. W laboratorium 6 zostały przeniesione do bazy danych MariaDB w tabeli `page_list`.

Połączenie publicznej części strony z bazą danych jest realizowane za pomocą PDO i konfiguracji znajdującej się w pliku `cfg.php`. Funkcja `PokazPodstrone()` z pliku `showpage.php` pobiera treść opublikowanej podstrony na podstawie jej aliasu.

W laboratorium 7 dodano osobną konfigurację administracyjną. Dzięki temu publiczna część strony korzysta z konta mającego wyłącznie uprawnienia do odczytu, natomiast panel administracyjny korzysta z konta umożliwiającego zarządzanie rekordami tabeli `page_list`.

W laboratorium 8 dodano kolejne oddzielne połączenie PDO — przeznaczone do obsługi kont administratorów. Dzięki temu operacje na treści strony, zarządzanie podstronami i uwierzytelnianie administratorów korzystają z rozdzielonych uprawnień.

## Panel administracyjny CMS

Panel administracyjny jest dostępny pod adresem:

`http://localhost/lab8/admin/admin.php`

Po zalogowaniu administrator może wyświetlać listę podstron, dodawać nowe wpisy, edytować ich treść i status publikacji oraz usuwać niepotrzebne podstrony.

Dane kont administratorów są przechowywane w tabeli `admin_accounts`. Hasła nie są przechowywane w postaci jawnej — wykorzystywane są hashe generowane przez `password_hash()` i weryfikowane przez `password_verify()`.

Treść HTML jest oczyszczana przed zapisaniem w bazie danych za pomocą HTML Purifier. Dozwolone znaczniki i atrybuty zostały określone w konfiguracji `admin/purifier.php`.

Operacje zmieniające dane są wykonywane za pomocą formularzy POST zabezpieczonych tokenami CSRF. Dane formularzy są walidowane po stronie serwera, a zapytania do bazy danych wykonywane za pomocą PDO.

Dostęp do panelu jest dodatkowo zabezpieczony kontrolą wersji sesji administratora. Zmiana `session_version` w bazie danych pozwala unieważnić wcześniej utworzone sesje.

Strona główna o aliasie `glowna` jest chroniona przed usunięciem i odpublikowaniem.

## Formularz kontaktowy i wysyłanie wiadomości e-mail

Formularz kontaktowy jest dostępny pod adresem:

`http://localhost/lab8/index.php?idp=kontakt`

Obsługę formularza realizuje plik `contact.php`. Wysyłanie wiadomości odbywa się za pomocą PHPMailer, korzystającego z konfiguracji SMTP zapisanej lokalnie w `cfg_mail.php`.

Podczas lokalnego testowania wiadomości są przechwytywane przez Mailpit. Nie są wysyłane do zewnętrznych odbiorców.

Formularz sprawdza poprawność adresu e-mail, długość tematu i treści wiadomości. Wykorzystuje również token CSRF oraz ograniczenie częstotliwości wysyłania kolejnych wiadomości.

Po prawidłowym wysłaniu wiadomości serwer zwraca przekierowanie HTTP 303. W przypadku błędu wysyłania wiadomości wyświetlany jest ogólny komunikat, a serwer zwraca HTTP 503.

## Resetowanie hasła administratora

Strona przypominania hasła i obsługi resetowania jest dostępna pod adresem:

`http://localhost/lab8/reset_hasla.php`

Administrator może podać adres e-mail przypisany do swojego konta. Jeśli konto istnieje, system wysyła wiadomość zawierającą jednorazowy link resetujący.

Token resetujący jest generowany losowo, a w bazie danych przechowywany jest wyłącznie jego skrót SHA-256. Link jest ważny przez 15 minut. Wygenerowanie nowego tokenu unieważnia poprzedni.

Formularz resetowania wymaga podania nowego hasła i jego potwierdzenia. Po pomyślnej zmianie hasła dane tokenu są usuwane, a wersja sesji administratora zwiększana. Dzięki temu wcześniejsze sesje administratora zostają unieważnione.

Mechanizm wykorzystuje ochronę CSRF, walidację danych i ograniczenie częstotliwości wysyłania próśb o reset hasła. Komunikat wyświetlany po wysłaniu prośby nie ujawnia, czy podany adres e-mail należy do istniejącego konta.

## Podstrona z filmami

Podstrona z filmami jest dostępna pod adresem `index.php?idp=filmy`. Jej treść została przeniesiona do tabeli `page_list` w ramach laboratorium 6.

Strona zawiera trzy materiały wideo związane z produktami prezentowanymi w sklepie. Filmy są osadzone za pomocą elementów `iframe` z wykorzystaniem adresów YouTube Embed.

Każdy odtwarzacz posiada tytuł opisujący materiał oraz osobny link umożliwiający otwarcie filmu bezpośrednio w serwisie YouTube.

Odtwarzacze dostosowują się do szerokości dostępnego obszaru. Zastosowano proporcje obrazu 16:9 oraz minimalną wysokość 200 px.

## Testy

Przeprowadzone testy opisano w pliku `TESTY.md`. Dokument zawiera oczekiwane i zaobserwowane wyniki sprawdzeń dotyczących struktury HTML, responsywności, dostępności, JavaScript, jQuery, komunikacji AJAX, katalogu PHP, wspólnego szablonu, dynamicznego ładowania podstron, osadzonych filmów YouTube oraz panelu administracyjnego CMS.

W ramach laboratorium 7 sprawdzono logowanie i wylogowanie administratora, wyświetlanie listy podstron, dodawanie, edycję i usuwanie rekordów, oczyszczanie treści HTML oraz zabezpieczenie strony głównej.

W ramach laboratorium 8 sprawdzono konfigurację PHPMailer i Mailpit, wysyłanie wiadomości z formularza kontaktowego, walidację danych, ochronę CSRF, limity żądań, obsługę niedostępnego serwera SMTP, logowanie administratora, unieważnianie sesji, wysyłanie linków resetujących, zmianę hasła, jednorazowość tokenów oraz ich wygaśnięcie.

## Źródła grafik

Grafiki produktów wykorzystane w projekcie pochodzą ze stron produktowych RTV EURO AGD:

- Telewizor Samsung UE55U8092HU — https://www.euro.com.pl/telewizory-led-lcd-plazmowe/samsung-telewizor-ue55u8092hu.bhtml
- Słuchawki JLab GO Lux ANC — https://www.euro.com.pl/sluchawki/jlab-go-lux-anc-nauszne-bluetooth-5-4-grafitowy.bhtml
- Robot kuchenny MPM TRM-01 — https://www.euro.com.pl/roboty-wieloczynnosciowe/mpm-trm-01.bhtml