# Projekt WWW — laboratoria 1–10

**Aktualna wersja projektu: v1.9**

## Opis projektu

Projekt przedstawia prostą stronę internetową sklepu RTV AGD. Zawiera stronę główną, podstrony dotyczące produktów i kontaktu, stronę z materiałami wideo oraz katalog produktów obsługiwany przez PHP. Projekt rozwijany jest w ramach kolejnych laboratoriów z przedmiotu WWW.

W ramach laboratorium 1 przygotowano strukturę stron w semantycznym HTML oraz responsywny wygląd przy użyciu CSS.

W ramach laboratorium 2 dodano funkcje JavaScript: przełączanie motywu z zapamiętywaniem ustawienia, filtrowanie produktów, zegar oraz dynamiczną wycenę i walidację formularza kontaktowego.

W ramach laboratorium 3 wykorzystano bibliotekę jQuery 4.0.0 do tworzenia animacji elementów strony. Przygotowano trzy niezależne animacje, obsługę klawiatury, resetowanie animacji oraz uwzględnienie preferencji ograniczenia ruchu użytkownika. Dodatkowo skonfigurowano lokalny serwer Apache z obsługą PHP oraz komunikację AJAX.

W ramach laboratorium 4 przygotowano katalog produktów obsługiwany przez PHP. Dodano filtrowanie produktów metodą GET, formularz wyboru produktu metodą POST, walidację danych po stronie serwera oraz zapisywanie ostatniego wyboru w sesji.

W ramach laboratorium 5 przebudowano strukturę strony, wprowadzając wspólny szablon PHP. Główne elementy strony, takie jak nagłówek, menu, sekcja główna i stopka, znajdują się w pliku `index.php`. Dodano dynamiczne ładowanie podstron na podstawie parametru GET `idp`, dynamiczne menu oraz obsługę błędów HTTP 404 i 500. Przygotowano także podstronę z trzema filmami YouTube powiązanymi z produktami sklepu.

Laboratorium 6 rozwija projekt z laboratorium 5. Treści podstron zostały przeniesione do bazy danych MariaDB i są pobierane przez PHP za pomocą PDO. Utworzono tabelę `page_list`, przygotowano funkcję pobierającą opublikowane podstrony na podstawie aliasu oraz dynamiczne menu. Dodano również obsługę szkiców i odpowiedzi HTTP 404 oraz 500.

Laboratorium 7 rozwija system CMS przygotowany w laboratorium 6. Utworzono panel administracyjny umożliwiający zarządzanie podstronami. Dodano logowanie administratora, obsługę sesji, zabezpieczenie formularzy za pomocą tokenów CSRF oraz operacje dodawania, edycji i usuwania podstron. Wprowadzono osobną konfigurację połączenia administracyjnego z bazą danych, walidację danych i oczyszczanie treści HTML za pomocą biblioteki HTML Purifier. Zabezpieczono również stronę główną przed usunięciem i odpublikowaniem.

Laboratorium 8 rozwija CMS z laboratorium 7 o formularz kontaktowy obsługujący wysyłkę wiadomości e-mail oraz mechanizm resetowania hasła administratora. Wykorzystano bibliotekę PHPMailer i lokalny serwer SMTP Mailpit. Dodano tabelę `admin_accounts` przechowującą konta administratorów, hashe haseł i dane potrzebne do resetowania hasła. Wprowadzono ochronę CSRF, limity częstotliwości żądań, walidację danych, jednorazowe tokeny resetujące z ograniczonym czasem ważności oraz unieważnianie aktywnych sesji po zmianie hasła.

Laboratorium 9 rozwija projekt z laboratorium 8 poprzez porządkowanie i refaktoryzację istniejącego kodu. Zachowano dotychczasowe funkcjonalności strony, panelu CMS, formularza kontaktowego i resetowania hasła. Wydzielono walidację danych formularza kontaktowego do osobnej funkcji, uporządkowano odpowiedzialności funkcji, dodano dokumentację PHPDoc do kluczowych funkcji oraz sprawdzono zapytania SQL i wykorzystywane indeksy. Przygotowano również dokumentację przepływów żądań HTTP i testów.

Laboratorium 10 rozpoczyna etap budowy sklepu internetowego. Projekt został skopiowany z laboratorium 9 do osobnego katalogu `lab10`. Przygotowano oddzielną bazę danych `moja_strona_lab10`, osobne konta użytkowników bazy danych oraz lokalne konfiguracje połączeń. Wersję projektu oznaczono jako `v1.9`.

W ramach laboratorium 10 utworzono tabelę `kategorie`, która umożliwia przechowywanie hierarchicznej struktury kategorii i podkategorii. Rozbudowano panel administracyjny CMS o moduł zarządzania kategoriami. Administrator może dodawać kategorie główne i podkategorie, edytować ich nazwy, zmieniać ich położenie w drzewie oraz usuwać kategorie, które nie posiadają dzieci. Dodano kontrolę poprawności danych, ochronę przed utworzeniem cykli w hierarchii oraz zabezpieczenia formularzy.

## Struktura projektu

Najważniejsze pliki i katalogi projektu:

- `index.php` — główny plik strony zawierający wspólny szablon HTML, nagłówek, dynamiczne menu, sekcję główną i stopkę.
- `lab4.php` — katalog produktów obsługiwany przez PHP.
- `status.php` — skrypt PHP zwracający odpowiedź serwera dla komunikacji AJAX.
- `cfg.php` — lokalna konfiguracja publicznego połączenia z bazą danych za pomocą PDO.
- `cfg.example.php` — przykładowa konfiguracja publicznego połączenia z bazą danych.
- `cfg_auth.php` — lokalna konfiguracja połączenia PDO wykorzystywanego do uwierzytelniania administratorów.
- `cfg_mail.php` — lokalna konfiguracja serwera SMTP, nadawcy, odbiorcy i bazowego adresu aplikacji.
- `showpage.php` — funkcje pobierające i wyświetlające podstrony z bazy danych.
- `contact.php` — obsługa formularza kontaktowego, walidacji danych, wysyłania wiadomości e-mail i operacji związanych z resetowaniem hasła.
- `reset_hasla.php` — obsługa strony resetowania hasła administratora.
- `sql/schema.sql` — definicja struktury tabeli `page_list`.
- `sql/seed.sql` — początkowe dane podstron.
- `sql/08_admin.sql` — skrypt tworzący tabelę `admin_accounts`.
- `sql/10_kategorie.sql` — definicja tabeli `kategorie` wraz z kluczem obcym.
- `sql/10_kategorie_testowe.sql` — przykładowe dane kategorii i podkategorii.
- `admin/admin.php` — panel administracyjny CMS obsługujący logowanie, wylogowanie, zarządzanie podstronami i kategoriami.
- `admin/cfg_admin.php` — lokalna konfiguracja administracyjnego połączenia z bazą danych.
- `admin/cfg_admin.example.php` — przykładowa konfiguracja administracyjna.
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

**Przygotowanie środowiska**

- Skopiowano projekt laboratorium 9 do osobnego katalogu `lab10`.
- Utworzono oddzielną bazę danych `moja_strona_lab10`.
- Przygotowano osobne konta MariaDB dla publicznego odczytu podstron, uwierzytelniania administratora oraz operacji administracyjnych CMS.
- Zaktualizowano lokalne konfiguracje połączeń PDO.
- Zachowano dotychczasowe funkcjonalności strony i panelu administracyjnego.
- Wersję projektu oznaczono jako `v1.9`.

**Tabela kategorii**

Utworzono tabelę `kategorie`, która przechowuje hierarchię kategorii i podkategorii.

Tabela zawiera trzy kolumny:

| Kolumna | Typ | Przeznaczenie |
|---|---|---|
| `id` | `INT UNSIGNED` | Unikalny identyfikator kategorii, klucz główny i AUTO_INCREMENT |
| `matka` | `INT UNSIGNED NULL` | Identyfikator kategorii nadrzędnej; `NULL` oznacza kategorię główną |
| `nazwa` | `VARCHAR(100)` | Nazwa kategorii |

Tabela korzysta z silnika InnoDB i kodowania `utf8mb4`. Kolumna `matka` jest kluczem obcym wskazującym na `id` w tej samej tabeli. Zastosowano regułę `ON DELETE RESTRICT`, która uniemożliwia usunięcie kategorii nadrzędnej, jeśli nadal posiada ona podkategorie.

**Przykładowa hierarchia kategorii**

Dane testowe tworzą dwie główne gałęzie:

| ID | Matka | Nazwa |
|---:|---:|---|
| 1 | NULL | Elektronika |
| 2 | NULL | Dom i ogród |
| 3 | 1 | Komputery |
| 4 | 3 | Laptopy |
| 5 | 4 | Laptopy gamingowe |
| 6 | 1 | Telefony |
| 7 | 6 | Smartfony |
| 8 | 2 | AGD |
| 9 | 8 | Małe AGD |

Przykładowa ścieżka kategorii posiadająca cztery poziomy:

`Elektronika → Komputery → Laptopy → Laptopy gamingowe`

Relacje między rekordami są zapisane za pomocą kolumn `id` i `matka`. Dzięki temu kategoria może posiadać dowolną liczbę podkategorii, a struktura nie jest ograniczona do dwóch poziomów.

**Wyświetlanie drzewa kategorii**

W panelu administracyjnym dodano sekcję Kategorie.

Wszystkie rekordy pobierane są jednym zapytaniem SQL:

```sql
SELECT id, matka, nazwa
FROM kategorie
ORDER BY nazwa, id;
```

Pobrane rekordy są następnie grupowane w PHP według wartości `matka`. Dzięki temu funkcja wyświetlająca drzewo nie wykonuje kolejnych zapytań do bazy danych dla każdego poziomu hierarchii.

Do wyświetlania wykorzystano funkcję rekurencyjną `WyswietlDzieciKategorii()`. Funkcja otrzymuje identyfikator kategorii nadrzędnej i wyszukuje w przygotowanej tablicy jej bezpośrednie dzieci.

Pierwsze wywołanie funkcji przekazuje `NULL`, dzięki czemu wyszukiwane są kategorie główne. Dla każdej znalezionej kategorii tworzony jest element listy HTML `<li>`. Jeżeli kategoria posiada dzieci, funkcja tworzy zagnieżdżoną listę `<ul>` i wywołuje samą siebie, przekazując identyfikator aktualnej kategorii.

Przykładowy przebieg dla kategorii `Elektronika`:

1. Wywołanie początkowe z argumentem `NULL` znajduje kategorie główne.
2. Funkcja znajduje kategorię `Elektronika` o ID 1.
3. Następuje wywołanie dla ID 1, które znajduje `Komputery` i `Telefony`.
4. Dla ID 3 zostaje znaleziona kategoria `Laptopy`.
5. Dla ID 4 zostaje znaleziona kategoria `Laptopy gamingowe`.
6. Wywołanie dla ID 5 nie znajduje dzieci, więc kończy przetwarzanie tej gałęzi.
7. Po zakończeniu rekurencji funkcja wraca do kolejnych kategorii na poprzednich poziomach.

Rekurencja kończy się, gdy dla przekazanego identyfikatora nie ma już dzieci. Jeżeli tabela jest pusta, panel wyświetla komunikat „Brak kategorii”.

Nazwy kategorii są zabezpieczane przed umieszczeniem w HTML za pomocą `htmlspecialchars()`.

**Zarządzanie kategoriami**

Panel administracyjny umożliwia:

- dodawanie kategorii głównych;
- dodawanie podkategorii z wyborem kategorii nadrzędnej;
- edytowanie nazwy kategorii;
- zmianę kategorii nadrzędnej;
- usuwanie kategorii, które nie posiadają dzieci.

Podczas przenoszenia kategorii jej potomkowie pozostają przypisani do niej. Zmiana rodzica nie powoduje zmiany identyfikatorów kategorii ani bezpośrednich relacji między nią a jej dziećmi.

Usuwanie jest możliwe wyłącznie dla kategorii będących liśćmi drzewa. Jeżeli kategoria posiada dzieci, operacja jest blokowana, a panel wyświetla odpowiedni komunikat. Usunięcie kategorii nadrzędnej wymaga wcześniejszego usunięcia jej podkategorii.

**Walidacja i zabezpieczenia**

W module kategorii zastosowano następujące zabezpieczenia:

- kontrolę aktywnej sesji administratora przed wyświetleniem chronionej sekcji i wykonaniem operacji;
- obsługę operacji zmieniających dane wyłącznie metodą POST;
- ochronę formularzy za pomocą tokenów CSRF;
- zapytania PDO przygotowywane za pomocą `prepare()` i wykonywane przez `execute()`;
- walidację nazwy kategorii po zastosowaniu `trim()`;
- ograniczenie długości nazwy do 100 znaków;
- sprawdzanie poprawności identyfikatorów kategorii;
- sprawdzanie istnienia wybranej kategorii nadrzędnej;
- blokowanie prób przeniesienia kategorii do samej siebie lub do własnego potomka;
- blokowanie usuwania kategorii posiadających dzieci;
- przekierowanie HTTP 303 po poprawnym zapisie, aby odświeżenie strony nie ponawiało operacji.

Przy edycji kategorii kontrola cyklu polega na sprawdzeniu proponowanego rodzica i kolejnych jego przodków. Jeżeli podczas przechodzenia w górę hierarchii zostanie napotkana edytowana kategoria, przeniesienie zostałoby wykonane do własnego potomka i musi zostać odrzucone. Wykrycie powtórzonego identyfikatora również oznacza nieprawidłową strukturę.

**Podział odpowiedzialności w kodzie**

Obsługa modułu kategorii została zorganizowana w pliku `admin/admin.php` z podziałem na funkcje realizujące różne zadania:

- **Obsługa bazy danych:** `PobierzKategorie()`, `PobierzKategoriePoId()` oraz funkcje wykonujące operacje dodawania, aktualizacji i usuwania rekordów.
- **Przygotowanie i reguły danych:** `GrupujKategorie()`, `PobierzPotomkowKategorii()` oraz `SprawdzCzyNiePowstanieCykl()`.
- **Wyświetlanie:** `WyswietlDzieciKategorii()`, `WyswietlOpcjeKategorii()`, `FormularzDodawaniaKategorii()`, `FormularzEdycjiKategorii()` i `ListaKategorii()`.

Takie rozwiązanie oddziela pobieranie danych, sprawdzanie poprawności operacji oraz prezentację drzewa i formularzy.

## Baza danych i zapytania SQL

Projekt wykorzystuje bazę danych MariaDB `moja_strona_lab10`.

### Tabela `page_list`

Tabela `page_list` przechowuje treści podstron serwisu.

| Kolumna | Typ | Przeznaczenie |
|---|---|---|
| `id` | `INT UNSIGNED` | Identyfikator podstrony, klucz główny i AUTO_INCREMENT |
| `alias` | `VARCHAR(20)` | Unikalny alias podstrony |
| `page_title` | `VARCHAR(255)` | Tytuł podstrony |
| `page_content` | `TEXT` | Treść podstrony |
| `status` | `TINYINT UNSIGNED` | Status publikacji |

Tabela wykorzystuje klucz główny na kolumnie `id` oraz unikalny indeks na kolumnie `alias`. Indeks zapobiega tworzeniu podstron o powtarzających się aliasach i przyspiesza ich wyszukiwanie.

### Tabela `admin_accounts`

Tabela `admin_accounts` przechowuje konta administratorów oraz dane wykorzystywane podczas uwierzytelniania i resetowania haseł. Zawiera również mechanizm wersjonowania sesji administratora.

### Tabela `kategorie`

Tabela `kategorie` przechowuje hierarchię kategorii i podkategorii. Szczegóły jej struktury, relacji i przykładowych danych opisano w sekcji Laboratorium 10.

### Najważniejsze zapytania SQL

**1. Odczyt opublikowanej podstrony na podstawie aliasu**

```sql
SELECT id, page_title, page_content
FROM page_list
WHERE alias = :alias AND status = 1
LIMIT 1;
```

Zapytanie jest wykorzystywane do pobierania opublikowanej podstrony.

**2. Pobieranie opublikowanych podstron**

```sql
SELECT id, page_title, alias
FROM page_list
WHERE status = 1
ORDER BY id;
```

Zapytanie pobiera listę opublikowanych podstron wykorzystywaną między innymi przy budowaniu menu.

**3. Aktualizacja podstrony**

```sql
UPDATE page_list
SET page_title = :page_title,
    page_content = :page_content,
    status = :status
WHERE id = :id;
```

Zapytanie umożliwia zmianę tytułu, treści i statusu podstrony w panelu administracyjnym.

**4. Usuwanie podstrony**

```sql
DELETE FROM page_list
WHERE id = :id;
```

Zapytanie usuwa podstronę na podstawie jej identyfikatora.

**5. Pobieranie kategorii**

```sql
SELECT id, matka, nazwa
FROM kategorie
ORDER BY nazwa, id;
```

Zapytanie pobiera wszystkie kategorie. Grupowanie i budowanie hierarchii odbywa się później po stronie PHP.

**6. Sprawdzanie liczby podkategorii**

```sql
SELECT COUNT(*)
FROM kategorie
WHERE matka = :id;
```

Zapytanie pozwala sprawdzić, czy dana kategoria posiada bezpośrednie dzieci. Jest wykorzystywane do blokowania usuwania kategorii nadrzędnych.

### Analiza wydajności zapytania

Dla zapytania wyszukującego podstronę po aliasie wykonano analizę za pomocą `EXPLAIN`.

```sql
EXPLAIN
SELECT id, page_title, page_content
FROM page_list
WHERE alias = 'glowna' AND status = 1
LIMIT 1;
```

Wyszukiwanie wykorzystuje indeks na kolumnie `alias`, co pozwala uniknąć konieczności przeszukiwania całej tabeli w celu znalezienia podstrony.

## Uruchomienie projektu

Projekt można uruchomić lokalnie za pomocą serwera Apache, PHP i MariaDB, na przykład w środowisku XAMPP.

1. Skopiować katalog projektu do katalogu dokumentów serwera Apache, np. `htdocs`.
2. Uruchomić Apache i MariaDB.
3. Utworzyć bazę danych `moja_strona_lab10`.
4. Zaimportować skrypty SQL w odpowiedniej kolejności:
   - `sql/schema.sql` — struktura tabeli `page_list`;
   - `sql/seed.sql` — początkowe dane podstron;
   - `sql/08_admin.sql` — tabela `admin_accounts`;
   - `sql/10_kategorie.sql` — tabela `kategorie`;
   - `sql/10_kategorie_testowe.sql` — przykładowe dane kategorii.
5. Przygotować lokalne pliki konfiguracyjne połączeń PDO na podstawie dostępnych plików przykładowych.
6. Skonfigurować osobne konta MariaDB i nadać im odpowiednie uprawnienia.
7. Zainstalować zależności PHP za pomocą Composer:

```powershell
composer install
```

8. Skonfigurować lokalny serwer SMTP Mailpit zgodnie z ustawieniami w `cfg_mail.php`.
9. Otworzyć stronę pod adresem:

```text
http://localhost/lab10
```

Panel administracyjny jest dostępny pod adresem:

```text
http://localhost/lab10/admin/admin.php
```

Dane dostępowe administratora należy skonfigurować lokalnie. Nie należy umieszczać haseł ani rzeczywistych danych dostępowych w publicznym repozytorium.

## Testowanie

Przeprowadzone próby funkcjonalne i testy regresji są opisane w pliku `TESTY.md`.

Dokumentacja testów obejmuje między innymi:

- sprawdzenie struktury tabeli kategorii i poprawności danych;
- wyświetlanie hierarchii kategorii;
- dodawanie kategorii i podkategorii;
- edycję nazwy kategorii;
- zmianę kategorii nadrzędnej;
- zachowanie potomków po przeniesieniu kategorii;
- kontrolę przed utworzeniem cyklu w hierarchii;
- walidację długości nazwy;
- blokowanie usuwania kategorii posiadającej dzieci;
- usuwanie kategorii będących liśćmi drzewa;
- sprawdzenie poprawności działania strony publicznej;
- kontrolę składni pliku PHP.

Wyniki poszczególnych prób, ich oczekiwane rezultaty i zaobserwowane zachowanie aplikacji znajdują się w `TESTY.md`. Zakres wykonanych prób należy interpretować zgodnie z opisem konkretnego testu.

## Repozytorium

Kod źródłowy projektu jest przechowywany w repozytorium GitHub:

`https://github.com/Wojtek0505/ProgAppWWW_Rutkowski`

Laboratoria są przechowywane w osobnych katalogach, aby zmiany w kolejnych etapach projektu nie nadpisywały wcześniejszych wersji.