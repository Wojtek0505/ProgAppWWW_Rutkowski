# Projekt WWW — laboratoria 1, 2, 3, 4, 5, 6 i 7

**Aktualna wersja projektu: v1.6**

## Opis projektu

Projekt przedstawia prostą stronę internetową sklepu RTV AGD. Zawiera stronę główną, podstrony dotyczące produktu i kontaktu, stronę z materiałami wideo oraz katalog produktów obsługiwany przez PHP.

W ramach laboratorium 1 przygotowano strukturę stron w semantycznym HTML oraz responsywny wygląd przy użyciu CSS.

W ramach laboratorium 2 dodano funkcje JavaScript: przełączanie motywu z zapamiętywaniem ustawienia, filtrowanie produktów, zegar oraz dynamiczną wycenę i walidację formularza kontaktowego.

W ramach laboratorium 3 wykorzystano bibliotekę jQuery 4.0.0 do tworzenia animacji elementów strony. Przygotowano trzy niezależne animacje, obsługę klawiatury, resetowanie animacji oraz uwzględnienie preferencji ograniczenia ruchu użytkownika. Dodatkowo skonfigurowano lokalny serwer Apache z obsługą PHP oraz komunikację AJAX.

W ramach laboratorium 4 przygotowano katalog produktów obsługiwany przez PHP. Dodano filtrowanie produktów metodą GET, formularz wyboru produktu metodą POST, walidację danych po stronie serwera oraz zapisywanie ostatniego wyboru w sesji.

W ramach laboratorium 5 przebudowano strukturę strony, wprowadzając wspólny szablon PHP. Główne elementy strony, takie jak nagłówek, menu, sekcja główna i stopka, znajdują się w pliku `index.php`. Dodano dynamiczne ładowanie podstron na podstawie parametru GET `idp`, dynamiczne menu oraz obsługę błędów HTTP 404 i 500. Przygotowano także podstronę z trzema filmami YouTube powiązanymi z produktami sklepu.

Laboratorium 6 rozwija projekt z laboratorium 5. Treści podstron zostały przeniesione do bazy danych MariaDB i są pobierane przez PHP za pomocą PDO. Utworzono bazę danych `moja_strona` z tabelą `page_list`, przygotowano funkcję pobierającą opublikowane podstrony na podstawie aliasu oraz dynamiczne menu. Dodano również obsługę szkiców i odpowiedzi HTTP 404 oraz 500.

Laboratorium 7 rozwija system CMS przygotowany w laboratorium 6. Głównym celem było utworzenie funkcjonalnego panelu administracyjnego umożliwiającego zarządzanie podstronami. Dodano logowanie administratora, obsługę sesji, zabezpieczenie formularzy za pomocą tokenów CSRF oraz operacje dodawania, edycji i usuwania podstron. Wprowadzono osobną konfigurację połączenia administracyjnego z bazą danych, walidację danych i oczyszczanie treści HTML za pomocą biblioteki HTML Purifier. Zabezpieczono również stronę główną przed usunięciem i odpublikowaniem.

Aktualna wersja projektu to **v1.6**.

## Struktura projektu

- `index.php` — główny plik strony zawierający wspólny szablon HTML, nagłówek, dynamiczne menu, sekcję główną i stopkę.
- `lab4.php` — niezależny katalog produktów obsługiwany przez PHP.
- `status.php` — skrypt PHP zwracający odpowiedź serwera dla komunikacji AJAX.
- `cfg.php` — lokalna konfiguracja publicznego połączenia z bazą danych za pomocą PDO.
- `cfg.example.php` — przykładowa konfiguracja publicznego połączenia z bazą danych bez rzeczywistych danych dostępowych.
- `showpage.php` — funkcja pobierająca opublikowaną podstronę z bazy danych na podstawie aliasu.
- `sql/schema.sql` — definicja struktury bazy danych i tabeli `page_list`.
- `sql/seed.sql` — początkowe dane podstron.
- `admin/admin.php` — panel administracyjny CMS obsługujący logowanie, wylogowanie i zarządzanie podstronami.
- `admin/cfg_admin.php` — lokalna konfiguracja administracyjnego połączenia z bazą danych oraz dane uwierzytelniające administratora.
- `admin/purifier.php` — konfiguracja HTML Purifier i dozwolonych elementów HTML.
- `admin/cfg_admin.example.php` — przykładowa konfiguracja administracyjna bez rzeczywistych danych dostępowych.
- `includes/naglowek.php` — fragment nagłówka wykorzystywany przez katalog PHP.
- `includes/produkty.php` — dane produktów zapisane w tablicy PHP.
- `css/style.css` — arkusz stylów CSS odpowiedzialny za wygląd i układ responsywny.
- `js/main.js` — funkcje JavaScript obsługujące interakcje z laboratoriów 1 i 2.
- `js/lab3.js` — funkcje jQuery oraz komunikacja AJAX przygotowane w laboratorium 3.
- `vendor/` — lokalne biblioteki i zależności projektu, w tym jQuery oraz biblioteki instalowane przez Composer.
- `composer.json` — definicja zależności PHP instalowanych przez Composer.
- `composer.lock` — zapis wersji zainstalowanych zależności.
- `img/` — grafiki wykorzystywane na stronach.
- `TESTY.md` — opis przeprowadzonych testów, oczekiwanych wyników i zaobserwowanych rezultatów.
- `README.md` — opis projektu, jego funkcjonalności i instrukcja uruchomienia.

Pliki zawierające lokalne dane dostępowe, takie jak `cfg.php` i `admin/cfg_admin.php`, nie powinny być publikowane w repozytorium.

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

Formularz kontaktowy służy do lokalnego podglądu zapytania. Dane nie są wysyłane na serwer ani przesyłane e-mailem.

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
- Przechowywanie loginu administratora i skrótu hasła wygenerowanego za pomocą `password_hash()`.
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

## Wymagania

- Przeglądarka internetowa, np. Google Chrome.
- XAMPP z serwerem Apache i obsługą PHP.
- MariaDB lub MySQL.
- Rozszerzenia PHP `PDO` i `pdo_mysql`.
- Rozszerzenie PHP `mbstring`.
- Composer do instalowania zależności PHP.
- jQuery 4.0.0 dołączone lokalnie w katalogu `vendor/`.

## Uruchomienie projektu

1. Zainstaluj i uruchom XAMPP Control Panel.
2. Uruchom serwer Apache oraz bazę danych MySQL przyciskami Start.
3. Upewnij się, że katalog główny Apache wskazuje na folder `www`.
4. Skonfiguruj lokalne połączenie z bazą danych w plikach `cfg.php` oraz `admin/cfg_admin.php`.
5. Upewnij się, że baza danych `moja_strona` i tabela `page_list` zostały utworzone oraz zawierają dane początkowe.
6. W katalogu projektu `lab7` uruchom instalację zależności Composer:

   ```powershell
   composer install
   ```

7. Otwórz przeglądarkę i przejdź pod adres odpowiedniego laboratorium, np.:

   - `http://localhost/lab3/` — laboratorium 3.
   - `http://localhost/lab4/` — laboratorium 4.
   - `http://localhost/lab5/` — projekt z laboratorium 5.
   - `http://localhost/lab6/` — projekt z laboratorium 6.
   - `http://localhost/lab7/` — projekt z laboratorium 7.
   - `http://localhost/lab7/index.php?idp=produkt` — podstrona produktu.
   - `http://localhost/lab7/index.php?idp=kontakt` — podstrona kontaktowa.
   - `http://localhost/lab7/index.php?idp=filmy` — podstrona z filmami.
   - `http://localhost/lab7/lab4.php` — katalog produktów PHP.
   - `http://localhost/lab7/status.php` — skrypt obsługujący zapytania AJAX.
   - `http://localhost/lab7/admin/admin.php` — panel administracyjny CMS.

8. Aby zakończyć działanie serwerów, kliknij Stop przy Apache i MySQL w XAMPP Control Panel.

**Uwaga:** Projekt jest skonfigurowany do pracy lokalnej. Apache korzysta bezpośrednio z folderu `www`, dzięki czemu zmiany zapisane w PyCharm są dostępne bez kopiowania plików do katalogu `htdocs`.

Do uruchomienia panelu administracyjnego wymagane jest wcześniejsze skonfigurowanie lokalnego pliku `admin/cfg_admin.php`. Dane logowania administratora są przechowywane w konfiguracji i nie powinny być umieszczane w publicznym repozytorium.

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

## Panel administracyjny CMS

Panel administracyjny jest dostępny pod adresem:

`http://localhost/lab7/admin/admin.php`

Po zalogowaniu administrator może wyświetlać listę podstron, dodawać nowe wpisy, edytować ich treść i status publikacji oraz usuwać niepotrzebne podstrony.

Treść HTML jest oczyszczana przed zapisaniem w bazie danych za pomocą HTML Purifier. Dozwolone znaczniki i atrybuty zostały określone w konfiguracji `admin/purifier.php`.

Operacje zmieniające dane są wykonywane za pomocą formularzy POST zabezpieczonych tokenami CSRF. Dane formularzy są walidowane po stronie serwera, a zapytania do bazy danych wykonywane za pomocą PDO.

Strona główna o aliasie `glowna` jest chroniona przed usunięciem i odpublikowaniem.

## Podstrona z filmami

Podstrona z filmami jest dostępna pod adresem `index.php?idp=filmy`. Jej treść została przeniesiona do tabeli `page_list` w ramach laboratorium 6.

Strona zawiera trzy materiały wideo związane z produktami prezentowanymi w sklepie. Filmy są osadzone za pomocą elementów `iframe` z wykorzystaniem adresów YouTube Embed.

Każdy odtwarzacz posiada tytuł opisujący materiał oraz osobny link umożliwiający otwarcie filmu bezpośrednio w serwisie YouTube.

Odtwarzacze dostosowują się do szerokości dostępnego obszaru. Zastosowano proporcje obrazu 16:9 oraz minimalną wysokość 200 px.

## Testy

Przeprowadzone testy opisano w pliku `TESTY.md`. Dokument zawiera oczekiwane i zaobserwowane wyniki sprawdzeń dotyczących struktury HTML, responsywności, dostępności, JavaScript, jQuery, komunikacji AJAX, katalogu PHP, wspólnego szablonu, dynamicznego ładowania podstron, osadzonych filmów YouTube oraz panelu administracyjnego CMS.

W ramach laboratorium 7 sprawdzono logowanie i wylogowanie administratora, wyświetlanie listy podstron, dodawanie, edycję i usuwanie rekordów, oczyszczanie treści HTML oraz zabezpieczenie strony głównej.

## Źródła grafik

Grafiki produktów wykorzystane w projekcie pochodzą ze stron produktowych RTV EURO AGD:

- Telewizor Samsung UE55U8092HU — https://www.euro.com.pl/telewizory-led-lcd-plazmowe/samsung-telewizor-ue55u8092hu.bhtml
- Słuchawki JLab GO Lux ANC — https://www.euro.com.pl/sluchawki/jlab-go-lux-anc-nauszne-bluetooth-5-4-grafitowy.bhtml
- Robot kuchenny MPM TRM-01 — https://www.euro.com.pl/roboty-wieloczynnosciowe/mpm-trm-01.bhtml