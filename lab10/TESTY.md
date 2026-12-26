# TESTY — projekt WWW

Przeglądarka: Google Chrome 155.0.8059.80 (Oficjalna wersja) (64-bitowa).

## 1. Struktura HTML

### Test 1 — index.html

Oczekiwany wynik: brak błędów i ostrzeżeń walidacji HTML.

Zaobserwowany wynik: walidator Nu HTML Checker wyświetlił komunikat „Document checking completed. No errors or warnings to show.” Użyto parsera HTML.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek.

### Test 2 — produkt.html

Oczekiwany wynik: brak błędów i ostrzeżeń walidacji HTML.

Zaobserwowany wynik: walidator Nu HTML Checker nie wykrył błędów ani ostrzeżeń.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek.

### Test 3 — kontakt.html

Oczekiwany wynik: brak błędów i ostrzeżeń walidacji HTML.

Zaobserwowany wynik: walidator Nu HTML Checker nie wykrył błędów ani ostrzeżeń.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek.

### Test 4 — wyłączenie CSS

Oczekiwany wynik: po wyłączeniu CSS nagłówki i treści pozostają czytelne, a elementy dokumentu występują w logicznej kolejności.

Zaobserwowany wynik: nagłówek RTV AGD znajdował się na początku, menu pod nagłówkiem, produkty wyświetlały się kolejno wraz z tytułami, opisami i cenami, a stopka „WWW — projekt” znajdowała się na końcu.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek. Struktura dokumentu pozostała czytelna bez stylów CSS.

## 2. Widoki responsywne

### Test 5 — szerokość 375 px

Oczekiwany wynik: produkty wyświetlają się w jednej kolumnie, formularz mieści się na ekranie, a obrazy zachowują proporcje.

Zaobserwowany wynik: produkty wyświetlały się jeden pod drugim, pole formularza mieściło się na ekranie, a zdjęcia zachowywały prawidłowe proporcje.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek.

### Test 6 — szerokość 1280 px

Oczekiwany wynik: produkty wyświetlają się w trzech kolumnach, formularz mieści się na ekranie, a obrazy zachowują proporcje.

Zaobserwowany wynik: produkty wyświetlały się w trzech kolumnach, formularz nie był ucięty, a zdjęcia zachowywały prawidłowe proporcje.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek.

### Test 7 — zmiana szerokości przez granicę 768 px

Oczekiwany wynik: poniżej 768 px produkty wyświetlają się w jednej kolumnie, a od 768 px w trzech kolumnach.

Zaobserwowany wynik: przy 767 px widoczna była jedna kolumna, a przy 768 px i 800 px trzy kolumny.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek. Układ zmieniał się zgodnie z założeniami responsywności.

## 3. Obsługa klawiaturą

### Test 8 — Tab i Shift+Tab

Oczekiwany wynik: fokus przechodzi przez elementy menu w logicznej kolejności i jest widoczny. Shift+Tab pozwala wrócić do poprzedniego elementu.

Zaobserwowany wynik: fokus przechodził kolejno przez linki Katalog, Produkt i Kontakt. Shift+Tab cofał fokus do poprzedniego linku, a zaznaczenie było widoczne.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek.

### Test 9 — aktywowanie linku klawiszem Enter

Oczekiwany wynik: naciśnięcie Enter na zaznaczonym linku otwiera przypisaną mu stronę.

Zaobserwowany wynik: po zaznaczeniu linku „Produkt” i naciśnięciu Enter otworzyła się strona produkt.html.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek.

### Test 10 — kliknięcie etykiety formularza

Oczekiwany wynik: kliknięcie etykiety aktywuje odpowiadające jej pole formularza.

Zaobserwowany wynik: kliknięcie etykiety adresu e-mail aktywowało pole e-mail.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek.

## 4. Walidacja formularza

### Test 11 — pusty formularz

Oczekiwany wynik: przeglądarka zatrzymuje wysyłanie formularza i wskazuje wymagane pole.

Zaobserwowany wynik: formularz nie został wysłany. Przeglądarka wskazała puste pole adresu e-mail.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek. Walidacja wymaganych pól działa prawidłowo.

### Test 12 — błędny adres e-mail

Oczekiwany wynik: przeglądarka zatrzymuje wysyłanie formularza i wskazuje nieprawidłowy adres e-mail.

Zaobserwowany wynik: formularz nie został wysłany, ponieważ adres „abc” nie zawierał znaku @.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek. Walidacja adresu e-mail działa prawidłowo.

### Test 13 — liczba sztuk 0

Oczekiwany wynik: przeglądarka zatrzymuje wysyłanie formularza, ponieważ liczba sztuk musi wynosić co najmniej 1.

Zaobserwowany wynik: przeglądarka wyświetliła komunikat „Wartość mniejsza niż 1”.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek. Walidacja minimalnej liczby sztuk działa prawidłowo.

### Test 14 — liczba sztuk 6

Oczekiwany wynik: przeglądarka zatrzymuje wysyłanie formularza, ponieważ dozwolony zakres liczby sztuk wynosi od 1 do 5.

Zaobserwowany wynik: przeglądarka wyświetliła komunikat, że wartość jest za duża.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek. Walidacja maksymalnej liczby sztuk działa prawidłowo.

### Test 15 — wiadomość krótsza niż 10 znaków

Oczekiwany wynik: przeglądarka zatrzymuje wysyłanie formularza, ponieważ wiadomość musi mieć co najmniej 10 znaków.

Zaobserwowany wynik: formularz nie został wysłany, ponieważ wiadomość „Hej” była krótsza niż wymagane 10 znaków.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek. Walidacja minimalnej długości wiadomości działa prawidłowo.

### Test 16 — wysłanie formularza po dodaniu JavaScriptu

Oczekiwany wynik: po poprawnym wypełnieniu formularza JavaScript przechwytuje zdarzenie `submit`, zatrzymuje domyślne wysyłanie formularza i wyświetla podsumowanie zapytania na stronie.

Zaobserwowany wynik: po kliknięciu przycisku „Sprawdź zapytanie” pojawiło się podsumowanie zawierające nazwę produktu, liczbę sztuk, łączną cenę i wiadomość. Adres URL nie został zmieniony przez wysłanie formularza.

Poprawka lub wyjaśnienie: wykorzystano `event.preventDefault()`. Formularz służy do lokalnego podglądu zapytania i nie wysyła wiadomości na serwer ani e-mailem.

## 5. Eksperyment z atrybutem name

### Test 17 — usunięcie name z pola e-mail

Oczekiwany wynik: po usunięciu `name="email"` wartość adresu e-mail nie zostanie przekazana w parametrach formularza, mimo pozostawienia `id` i etykiety.

Zaobserwowany wynik: po wysłaniu formularza w adresie URL pojawiły się parametry produkt, ilosc i wiadomosc. Parametr email nie wystąpił.

Poprawka lub wyjaśnienie: atrybut `name` określa nazwę parametru przekazywanego podczas wysyłania formularza. Atrybut `id` służy m.in. do powiązania pola z etykietą, ale sam nie powoduje przesłania wartości. Po teście przywrócono `name="email"`.

## 6. Metoda wysyłania formularza

### Test 18 — sprawdzenie metody GET w DevTools

Oczekiwany wynik: w narzędziach deweloperskich, w karcie Network, widoczne jest żądanie formularza z metodą GET.

Zaobserwowany wynik: w kodzie formularza znajduje się `method="get"`. Podczas testu z Lab 1 parametry pojawiły się w adresie URL, co potwierdzało działanie metody GET. Nie udało się odnaleźć żądania na liście Network.

Poprawka lub wyjaśnienie: test wykonano przed dodaniem obsługi formularza w JavaScript. W aktualnej wersji formularz przechwytuje zdarzenie `submit` i nie wysyła danych metodą GET. Wartość parametru `method` określa sposób wysyłania danych formularza, jeśli domyślna obsługa wysyłania nie zostanie przechwycona przez JavaScript.

## 7. Funkcje JavaScript — Lab 2

### Test 19 — przełączanie motywu

Oczekiwany wynik: kliknięcie przycisku przełącza stronę między jasnym i ciemnym motywem. Stan przycisku `aria-pressed` oraz atrybut `data-theme` są aktualizowane.

Zaobserwowany wynik: przełączanie motywu działa prawidłowo.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek.

### Test 20 — zapamiętywanie motywu

Oczekiwany wynik: po odświeżeniu strony zostaje przywrócony wcześniej wybrany motyw.

Zaobserwowany wynik: wybrany motyw jest zachowywany po odświeżeniu strony.

Poprawka lub wyjaśnienie: wykorzystano `localStorage`.

### Test 21 — filtrowanie produktów

Oczekiwany wynik: wpisanie fragmentu nazwy pokazuje pasujące produkty, a pozostałe ukrywa. Licznik aktualizuje się, a dla braku wyników pojawia się odpowiedni komunikat.

Zaobserwowany wynik: wyszukiwanie produktów działa prawidłowo. Dla zapytania bez wyników pojawia się komunikat o braku produktów, a po wyczyszczeniu pola produkty ponownie się wyświetlają.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek.

### Test 22 — zegar Start/Stop

Oczekiwany wynik: przycisk Start uruchamia aktualizację zegara, a Stop zatrzymuje aktualizację. Wielokrotne kliknięcie Start nie powinno uruchamiać kilku interwałów jednocześnie.

Zaobserwowany wynik: zegar działa po uruchomieniu i zatrzymaniu. Zabezpieczenie przed wielokrotnym uruchomieniem interwału działa prawidłowo.

Poprawka lub wyjaśnienie: wykorzystano `setInterval()` i `clearInterval()`.

### Test 23 — wycena produktu

Oczekiwany wynik: zmiana produktu lub liczby sztuk aktualizuje wycenę. Dozwolony zakres wynosi od 1 do 5 sztuk.

Zaobserwowany wynik: wycena aktualizuje się po zmianie produktu i liczby sztuk. Dla nieprawidłowej liczby sztuk wyświetlany jest komunikat o błędzie.

Poprawka lub wyjaśnienie: cenę oblicza się na podstawie danych produktów zapisanych w JavaScript.

### Test 24 — walidacja wiadomości

Oczekiwany wynik: wiadomość krótsza niż 10 znaków lub składająca się wyłącznie ze spacji nie przechodzi walidacji. Wiadomość o prawidłowej długości może zostać zaakceptowana.

Zaobserwowany wynik: zbyt krótka wiadomość i wiadomość składająca się ze spacji są odrzucane. Po wpisaniu poprawnej wiadomości walidacja długości przechodzi prawidłowo.

Poprawka lub wyjaśnienie: wykorzystano `trim()` i sprawdzanie długości wiadomości.

### Test 25 — podsumowanie zapytania

Oczekiwany wynik: po poprawnym wypełnieniu formularza na stronie pojawia się podsumowanie z produktem, liczbą sztuk, łączną ceną i wiadomością. Dane nie są wysyłane ani zapisywane na serwerze.

Zaobserwowany wynik: podsumowanie wyświetla prawidłowe dane. Dla telewizora Samsung UE55U8092HU i jednej sztuki wyświetlono cenę 2999,00 zł.

Poprawka lub wyjaśnienie: formularz przechwytuje zdarzenie `submit` i używa `event.preventDefault()`.

### Test 26 — bezpieczne wyświetlanie wiadomości

Oczekiwany wynik: tekst przypominający kod HTML lub JavaScript jest wyświetlany jako zwykły tekst i nie jest wykonywany.

Zaobserwowany wynik: wpis `<script>alert(1)</script>` został wyświetlony jako tekst. Nie pojawiło się okno `alert`.

Poprawka lub wyjaśnienie: do wyświetlania wiadomości użyto `textContent`.

## 8. Animacje jQuery — Lab 3

### Test 27 — animacja A: przełączanie rozmiaru

Oczekiwany wynik: kliknięcie przycisku zmienia jego rozmiar z 160 × 90 px na 240 × 130 px. Kolejne kliknięcie przywraca rozmiar początkowy.

Zaobserwowany wynik: przycisk zmienia rozmiar po kliknięciu. Kolejne kliknięcia przełączają go między dwoma rozmiarami.

Poprawka lub wyjaśnienie: wykorzystano zmienną `isExpanded`, która przechowuje aktualny stan animacji.

### Test 28 — animacja B: reakcja na kursor i fokus

Oczekiwany wynik: najechanie kursorem lub uzyskanie fokusu klawiatury powoduje powiększenie przycisku do 220 × 120 px. Przycisk zmniejsza się dopiero wtedy, gdy kursor nie znajduje się nad nim i nie ma on fokusu.

Zaobserwowany wynik: animacja działa prawidłowo zarówno po najechaniu kursorem, jak i po przejściu do przycisku klawiszem Tab.

Poprawka lub wyjaśnienie: wykorzystano zdarzenia `mouseenter`, `mouseleave`, `focus` i `blur`. Stan powiększenia jest ustalany na podstawie zmiennych `isHovered` i `isFocused`.

### Test 29 — animacja C: stopniowe powiększanie

Oczekiwany wynik: każde zaakceptowane kliknięcie zwiększa szerokość przycisku o 20 px, a wysokość o 10 px. Po pięciu powiększeniach przycisk osiąga rozmiar 260 × 140 px. Kolejne kliknięcia nie powodują zmian.

Zaobserwowany wynik: przycisk zwiększa rozmiar po kolejnych kliknięciach. Po osiągnięciu pięciu powiększeń dalsze kliknięcia nie zmieniają jego wymiarów. Licznik prawidłowo pokazuje liczbę powiększeń.

Poprawka lub wyjaśnienie: wykorzystano zmienną `stepsC`, która przechowuje liczbę wykonanych powiększeń.

### Test 30 — szybkie klikanie animacji A

Oczekiwany wynik: po dziesięciu szybkich kliknięciach przycisk powinien zakończyć działanie w stanie początkowym, bez oczekujących animacji w kolejce.

Zaobserwowany wynik: po dziesięciu szybkich kliknięciach przycisk wrócił do rozmiaru 160 × 90 px.

Poprawka lub wyjaśnienie: przed rozpoczęciem kolejnej animacji wykorzystano `.stop(true, false)`, aby zatrzymać poprzednią animację i wyczyścić kolejkę.

### Test 31 — resetowanie animacji A i C

Oczekiwany wynik: kliknięcie przycisku resetowania zatrzymuje animacje A i C, przywraca im rozmiar 160 × 90 px, zeruje licznik C oraz przywraca początkowy stan A.

Zaobserwowany wynik: resetowanie działa prawidłowo. Oba przyciski wracają do początkowych wymiarów, a licznik C zostaje wyzerowany.

Poprawka lub wyjaśnienie: wykorzystano metody `.stop()` i `.css()` oraz przywrócono wartości zmiennych przechowujących stan animacji.

### Test 32 — resetowanie podczas trwającej animacji

Oczekiwany wynik: kliknięcie resetowania podczas trwającej animacji A lub C powinno natychmiast zatrzymać animację i przywrócić początkowy rozmiar przycisku.

Zaobserwowany wynik: resetowanie podczas animacji A i C działa prawidłowo. Przyciski natychmiast wracają do rozmiaru 160 × 90 px.

Poprawka lub wyjaśnienie: zastosowano zatrzymanie aktualnej animacji przed przywróceniem wymiarów.

### Test 33 — ograniczenie animacji przez prefers-reduced-motion

Oczekiwany wynik: po włączeniu preferencji ograniczenia ruchu animacje powinny zmieniać rozmiar elementów natychmiast, bez płynnych przejść. Funkcjonalność przycisków powinna pozostać dostępna.

Zaobserwowany wynik: po ustawieniu emulacji `prefers-reduced-motion: reduce` w narzędziach deweloperskich animacje zmieniały rozmiar elementów natychmiast. Po przywróceniu `No emulation` animacje ponownie działały płynnie.

Poprawka lub wyjaśnienie: wykorzystano `window.matchMedia()` oraz właściwość `$.fx.off` biblioteki jQuery.

## 9. Komunikacja AJAX i PHP — Lab 3

### Test 34 — poprawne zapytanie AJAX

Oczekiwany wynik: po kliknięciu przycisku „Sprawdź serwer” JavaScript wysyła zapytanie AJAX metodą GET do pliku `status.php`. Serwer zwraca odpowiedź „PHP działa”, bez przeładowania strony.

Zaobserwowany wynik: po kliknięciu przycisku pojawił się komunikat „PHP działa”. W DevTools → Network widoczne było żądanie do `http://localhost/lab3/status.php` z metodą GET i statusem 200 OK. W zakładce Response widoczna była odpowiedź „PHP działa”.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek. Komunikacja AJAX z serwerem działa prawidłowo.

### Test 35 — obsługa błędu 404

Oczekiwany wynik: w przypadku braku pliku `status.php` aplikacja powinna wykryć błąd żądania i wyświetlić komunikat „Nie udało się połączyć z serwerem.”.

Zaobserwowany wynik: po tymczasowej zmianie nazwy pliku `status.php` na `status-test.php` i kliknięciu przycisku „Sprawdź serwer” pojawił się komunikat o błędzie połączenia.

Poprawka lub wyjaśnienie: wykorzystano obsługę błędów zapytania AJAX. Po zakończeniu testu przywrócono pierwotną nazwę pliku `status.php`. Ponowne sprawdzenie zakończyło się poprawną odpowiedzią.

### Test 36 — timeout zapytania AJAX

Oczekiwany wynik: po przekroczeniu ustawionego limitu czasu oczekiwania aplikacja powinna przerwać zapytanie i wyświetlić komunikat o błędzie połączenia.

Zaobserwowany wynik: podczas pierwszej próby z ograniczeniem prędkości sieci do 3G odpowiedź PHP dotarła po około 2 sekundach. Następnie tymczasowo zmieniono wartość `timeout` z 5000 ms na 1000 ms. Żądanie zostało anulowane, a aplikacja wyświetliła komunikat „Nie udało się połączyć z serwerem.”.

Poprawka lub wyjaśnienie: test potwierdził działanie limitu czasu oczekiwania. Po zakończeniu testu przywrócono wartość `timeout: 5000` i ustawienie sieciowe `No throttling`. Ponownie sprawdzono działanie PHP — odpowiedź „PHP działa” została odebrana prawidłowo.

## 10. Katalog PHP — Lab 4

### Test 37 — wyświetlanie katalogu PHP

Oczekiwany wynik: strona `lab4.php` wyświetla produkty pobrane z osobnego pliku `includes/produkty.php`. Każdy produkt zawiera nazwę, kategorię, stan magazynowy i informację o dostępności.

Zaobserwowany wynik: katalog wyświetlił wszystkie cztery produkty. Dane produktów zostały poprawnie odczytane z osobnego pliku PHP.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek.

### Test 38 — filtrowanie produktów metodą GET

Oczekiwany wynik: wybranie kategorii `ksiazki` powoduje wyświetlenie wyłącznie produktów należących do tej kategorii.

Zaobserwowany wynik: po wejściu na adres `lab4.php?kategoria=ksiazki` wyświetlił się wyłącznie poradnik obsługi i konserwacji sprzętu AGD.

Poprawka lub wyjaśnienie: wykorzystano parametr `$_GET['kategoria']` do filtrowania produktów.

### Test 39 — nieprawidłowa kategoria GET

Oczekiwany wynik: przekazanie nieznanej kategorii powoduje wyświetlenie wszystkich produktów oraz komunikatu o nieprawidłowej kategorii.

Zaobserwowany wynik: po wejściu na adres `lab4.php?kategoria=nieznana` wyświetliły się wszystkie cztery produkty oraz komunikat „Nieprawidłowa kategoria. Wyświetlono wszystkie produkty.”.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek. Nieprawidłowe wartości GET są odrzucane.

### Test 40 — parametr GET w postaci tablicy

Oczekiwany wynik: przekazanie parametru kategorii w postaci tablicy nie powoduje błędu PHP. Wyświetlane są wszystkie produkty i komunikat o nieprawidłowej kategorii.

Zaobserwowany wynik: po wejściu na adres `lab4.php?kategoria[]=ksiazki` wyświetliły się wszystkie cztery produkty oraz komunikat o nieprawidłowej kategorii.

Poprawka lub wyjaśnienie: wykorzystano sprawdzenie `is_string()`, aby odrzucić tablicę zamiast pojedynczej wartości tekstowej.

### Test 41 — poprawny zapis wyboru produktu metodą POST

Oczekiwany wynik: po wybraniu istniejącego produktu i prawidłowej liczby sztuk dane zostają zapisane w sesji. Następuje przekierowanie do strony katalogu.

Zaobserwowany wynik: po wybraniu Termorobota MPM TRM-01 i liczby 4 wybór został zapisany i wyświetlony w sekcji „Ostatni zapisany wybór”.

Poprawka lub wyjaśnienie: dane zapisano w `$_SESSION['ostatni_wybor']`.

### Test 42 — przekroczenie stanu magazynowego

Oczekiwany wynik: próba zamówienia większej liczby sztuk niż dostępna w magazynie zostaje odrzucona.

Zaobserwowany wynik: po wybraniu słuchawek JLab GO Lux ANC, których stan magazynowy wynosi 1, i podaniu liczby 2 pojawił się komunikat „Wybrana liczba sztuk przekracza stan magazynowy.”.

Poprawka lub wyjaśnienie: nie było potrzeby wprowadzania poprawek. Serwer sprawdza stan magazynowy niezależnie od zakresu liczby sztuk w formularzu.

### Test 43 — walidacja nieprawidłowych ilości POST

Oczekiwany wynik: serwer odrzuca wartości 0, 6, 2.5 oraz 2abc. Liczba sztuk musi być liczbą całkowitą z zakresu od 1 do 5.

Zaobserwowany wynik: wartość 0 i 6 zostały odrzucone komunikatem „Liczba sztuk musi wynosić od 1 do 5.”. Wartości 2.5 i 2abc zostały odrzucone komunikatem „Produkt i liczba sztuk muszą być liczbami całkowitymi.”.

Poprawka lub wyjaśnienie: wykorzystano `FILTER_VALIDATE_INT` oraz dodatkowe sprawdzenie zakresu liczby sztuk.

### Test 44 — brak wymaganego pola POST

Oczekiwany wynik: usunięcie atrybutu `name` z pola ilości powoduje odrzucenie formularza.

Zaobserwowany wynik: po usunięciu `name="ilosc"` formularz został odrzucony. Pojawił się komunikat „Nie przesłano prawidłowych danych formularza.”.

Poprawka lub wyjaśnienie: serwer sprawdza obecność wymaganych pól w `$_POST`.

### Test 45 — pole POST przesłane jako tablica

Oczekiwany wynik: zmiana nazwy pola na `ilosc[]` powoduje odrzucenie formularza.

Zaobserwowany wynik: po zmianie `name="ilosc"` na `name="ilosc[]"` pojawił się komunikat „Nie przesłano prawidłowych danych formularza.”.

Poprawka lub wyjaśnienie: wykorzystano `is_string()`, aby odrzucić dane przesłane w postaci tablicy.

### Test 46 — wybór nieistniejącego produktu

Oczekiwany wynik: przesłanie identyfikatora produktu, który nie istnieje w katalogu, zostaje odrzucone.

Zaobserwowany wynik: po zmianie wartości identyfikatora produktu na `999` pojawił się komunikat „Wybrany produkt nie istnieje.”.

Poprawka lub wyjaśnienie: serwer wyszukuje produkt w tablicy `$produkty` i odrzuca nieznane identyfikatory.

### Test 47 — zachowanie poprzedniego wyboru po błędzie

Oczekiwany wynik: nieprawidłowe dane POST nie nadpisują wcześniej zapisanego wyboru w sesji.

Zaobserwowany wynik: po wykonaniu prób z nieprawidłowymi ilościami, brakiem pola, tablicą i nieistniejącym produktem w sekcji „Ostatni zapisany wybór” nadal widniał Termorobot MPM TRM-01 w liczbie 4 sztuk.

Poprawka lub wyjaśnienie: zapis w sesji następuje wyłącznie po poprawnej walidacji danych.

### Test 48 — przekierowanie po poprawnym POST

Oczekiwany wynik: po poprawnym wysłaniu formularza serwer zwraca kod HTTP 303, a następnie przeglądarka wykonuje żądanie GET zakończone kodem 200 OK.

Zaobserwowany wynik: w DevTools → Network widoczne były dwa żądania: POST `lab4.php` ze statusem 303 See Other oraz GET `lab4.php` ze statusem 200 OK.

Poprawka lub wyjaśnienie: wykorzystano `header('Location: lab4.php', true, 303)` oraz `exit`. Mechanizm zapobiega ponownemu wysłaniu formularza po odświeżeniu strony.

### Test 49 — kod HTTP 400 dla błędnego POST

Oczekiwany wynik: przesłanie nieprawidłowych danych formularza powoduje zwrócenie przez serwer kodu HTTP 400 Bad Request.

Zaobserwowany wynik: po przesłaniu nieprawidłowej ilości w DevTools → Network widoczna była odpowiedź 400 Bad Request.

Poprawka lub wyjaśnienie: wykorzystano `http_response_code(400)` przy nieprawidłowych danych.

### Test 50 — nowa sesja przeglądarki

Oczekiwany wynik: otwarcie katalogu w nowej sesji przeglądarki nie wyświetla wyboru zapisanego w innej sesji.

Zaobserwowany wynik: po otwarciu katalogu w oknie incognito pojawił się komunikat „Nie zapisano jeszcze żadnego wyboru.”.

Poprawka lub wyjaśnienie: wybór produktu jest przechowywany w sesji użytkownika.

### Test 51 — bezpieczne wyświetlanie nazw produktów

Oczekiwany wynik: nazwa produktu zawierająca znaczniki HTML jest wyświetlana jako zwykły tekst, a znaczniki nie są interpretowane przez przeglądarkę.

Zaobserwowany wynik: po tymczasowej zmianie nazwy produktu na `<b>Test</b>` tekst został wyświetlony dosłownie, bez pogrubienia.

Poprawka lub wyjaśnienie: wykorzystano `htmlspecialchars()` z kodowaniem UTF-8. Po zakończeniu testu przywrócono oryginalną nazwę produktu.

### Test 52 — działanie strony głównej i podstron po zmianie struktury

Oczekiwany wynik: po przeniesieniu podstron do folderu `html` strona główna, podstrony, style CSS, obrazy i funkcje JavaScript nadal działają prawidłowo.

Zaobserwowany wynik: strona główna oraz podstrony Produkt i Kontakt otwierały się prawidłowo. Wygląd strony, obrazy, animacje jQuery i funkcja „Sprawdź serwer” działały poprawnie.

Poprawka lub wyjaśnienie: poprawiono ścieżki do przeniesionych podstron i zasobów.

### Test 53 — link do katalogu PHP

Oczekiwany wynik: w menu strony głównej znajduje się dodatkowy link „Katalog PHP”, który otwiera plik `lab4.php`.

Zaobserwowany wynik: dodano czwartą pozycję menu „Katalog PHP”. Kliknięcie linku poprawnie otworzyło katalog PHP.

Poprawka lub wyjaśnienie: dodano odnośnik `href="lab4.php"` w menu nawigacyjnym pliku `index.php`.

### *Test 54 — niezależna zmiana limitu liczby sztuk*

Oczekiwany wynik: po tymczasowej zmianie limitu maksymalnej liczby sztuk z 5 na 4 serwer odrzuca próbę zamówienia 5 sztuk, nawet jeśli taka opcja zostanie ręcznie dodana do formularza. Zamówienie 4 sztuk powinno zostać zaakceptowane.

Zaobserwowany wynik: po zmianie limitu na 4 i ręcznym dodaniu opcji 5 do formularza próba zamówienia 5 sztuk została odrzucona komunikatem „Liczba sztuk musi wynosić od 1 do 4.”. Następnie zamówienie 4 sztuk zostało zaakceptowane i zapisane w sesji.

Poprawka lub wyjaśnienie: test potwierdził, że limit jest sprawdzany po stronie PHP, a nie tylko przez opcje dostępne w formularzu. Po zakończeniu testu należy przywrócić pierwotny limit 5 sztuk w walidacji PHP i generowaniu opcji formularza.

## 11. Wspólny szablon PHP — Lab 5, Zadanie 1

### Test 55 — wyświetlanie strony głównej ze wspólnego szablonu

Oczekiwany wynik: po otwarciu pliku `index.php` wyświetla się strona główna zawierająca wspólny nagłówek, menu nawigacyjne, treść główną oraz stopkę.

Zaobserwowany wynik: strona główna wyświetliła się prawidłowo. Nagłówek, menu, zawartość strony głównej oraz stopka zostały poprawnie wyświetlone.

Poprawka lub wyjaśnienie: zawartość strony głównej została przeniesiona do pliku `html/glowna.html` i dołączona do wspólnego szablonu za pomocą instrukcji `include`.

### Test 56 — identyfikator projektu w stopce

Oczekiwany wynik: stopka wyświetla identyfikator projektu pobrany ze zmiennej PHP zadeklarowanej w pliku `index.php`.

Zaobserwowany wynik: w stopce pojawił się tekst „WWW — projekt: sklep-demo”.

Poprawka lub wyjaśnienie: identyfikator projektu przechowywany jest w zmiennej `$identyfikatorProjektu`, a następnie wyświetlany za pomocą instrukcji `echo`.

### Test 57 — przechodzenie między stroną główną a katalogiem PHP

Oczekiwany wynik: link „Katalog PHP” w menu strony głównej otwiera plik `lab4.php`. Link powrotny z katalogu PHP prowadzi do nowego pliku `index.php`.

Zaobserwowany wynik: przechodzenie między stroną główną a katalogiem PHP działa prawidłowo. Obie strony otwierają się poprawnie.

Poprawka lub wyjaśnienie: link powrotny został zaktualizowany z `index.html` na `index.php`. Katalog PHP zachował niezależne działanie.

## 12. Dynamiczne podstrony PHP — Lab 5, Zadanie 2

### Test 58 — Wyświetlanie strony głównej
- **Cel:** Sprawdzenie domyślnego ładowania strony głównej.
- **Czynności:** Otworzenie `http://localhost/lab5/index.php`.
- **Oczekiwany wynik:** Wyświetla się strona główna z odpowiednim tytułem i menu.
- **Wynik:** Pozytywny.

### Test 59 — Przełączanie podstron
- **Cel:** Sprawdzenie dynamicznego ładowania podstron.
- **Czynności:** Przejście kolejno na strony Produkt i Kontakt za pomocą menu.
- **Oczekiwany wynik:** Każda podstrona wyświetla właściwą zawartość, tytuł i aktywny element menu.
- **Wynik:** Pozytywny.

### Test 60 — Nieistniejący identyfikator podstrony
- **Cel:** Sprawdzenie obsługi nieznanego identyfikatora.
- **Czynności:** Otwarcie `index.php?idp=nieistniejaca`.
- **Oczekiwany wynik:** Wyświetlenie komunikatu błędu 404 — nie znaleziono podstrony.
- **Wynik:** Pozytywny.

### Test 61 — Identyfikator w postaci tablicy
- **Cel:** Sprawdzenie obsługi nieprawidłowego typu parametru `idp`.
- **Czynności:** Otwarcie `index.php?idp[]=produkt`.
- **Oczekiwany wynik:** Wyświetlenie komunikatu błędu 404 bez ostrzeżeń PHP.
- **Wynik:** Pozytywny.

### Test 62 — Próba manipulacji ścieżką
- **Cel:** Sprawdzenie zabezpieczenia przed dostępem do plików spoza mapy podstron.
- **Czynności:** Otwarcie `index.php?idp=..%2Fstatus.php`.
- **Oczekiwany wynik:** Wyświetlenie komunikatu błędu 404.
- **Wynik:** Pozytywny.

### Test 63 — Brak pliku podstrony
- **Cel:** Sprawdzenie obsługi brakującego pliku HTML.
- **Czynności:** Tymczasowa zmiana ścieżki pliku podstrony Produkt na nieistniejący plik i otwarcie `index.php?idp=produkt`.
- **Oczekiwany wynik:** Wyświetlenie komunikatu błędu 500 — plik podstrony jest niedostępny.
- **Wynik:** Pozytywny.

### Test 64 — Przywrócenie poprawnej ścieżki
- **Cel:** Sprawdzenie działania podstrony po przywróceniu prawidłowej ścieżki pliku.
- **Czynności:** Przywrócenie ścieżki `html/produkt.html` i ponowne otwarcie `index.php?idp=produkt`.
- **Oczekiwany wynik:** Poprawne wyświetlenie strony Produkt.
- **Wynik:** Pozytywny.


## 13. Filmy YouTube i końcowe testy — Lab 5, Zadanie 3

### Test 65 — Pusty parametr idp

- **Cel:** Sprawdzenie obsługi pustego parametru identyfikującego podstronę.
- **Czynności:** Otwarcie `index.php?idp=`.
- **Oczekiwany wynik:** Wyświetlenie strony głównej, tak samo jak przy braku parametru `idp`.
- **Wynik:** Pozytywny.

### Test 66 — Wyświetlanie błędu 404 we wspólnym szablonie

- **Cel:** Sprawdzenie wyglądu i obsługi błędu 404.
- **Czynności:** Otwarcie `index.php?idp=nieistniejaca` i sprawdzenie linku powrotnego.
- **Oczekiwany wynik:** Wyświetlenie komunikatu 404 we wspólnym szablonie strony, wraz z linkiem powrotu do strony głównej.
- **Wynik:** Pozytywny. Komunikat wyświetla się w motywie RTV AGD, a link powrotu działa prawidłowo.

### Test 67 — Wyświetlanie trzech filmów YouTube

- **Cel:** Sprawdzenie poprawnego osadzenia materiałów wideo.
- **Czynności:** Otwarcie `index.php?idp=filmy`, uruchomienie trzech filmów dotyczących produktów Samsung, JLab i MPM oraz sprawdzenie linków do YouTube.
- **Oczekiwany wynik:** Wszystkie trzy filmy są widoczne i można je odtwarzać. Linki prowadzą do odpowiednich materiałów na YouTube.
- **Wynik:** Pozytywny.

### Test 68 — Responsywność podstrony z filmami

- **Cel:** Sprawdzenie poprawnego wyświetlania filmów na małych ekranach.
- **Czynności:** Ustawienie szerokości 360 px w narzędziach deweloperskich przeglądarki oraz otwarcie strony na telefonie.
- **Oczekiwany wynik:** Filmy mieszczą się w szerokości ekranu, a strona nie posiada poziomego przewijania.
- **Wynik:** Pozytywny. Strona działa prawidłowo przy szerokości 360 px oraz na telefonie.

### Test 69 — Obsługa strony z filmami za pomocą klawiatury

- **Cel:** Sprawdzenie dostępności linków przy użyciu klawiatury.
- **Czynności:** Przechodzenie między elementami strony za pomocą klawisza Tab i aktywowanie linków klawiszem Enter.
- **Oczekiwany wynik:** Możliwość przejścia do linków pod wszystkimi filmami i ich aktywowania.
- **Wynik:** Pozytywny. Wszystkie linki można osiągnąć za pomocą klawisza Tab.

### Test 70 — Brak pliku z filmami

- **Cel:** Sprawdzenie obsługi błędu 500 dla brakującej podstrony.
- **Czynności:** Tymczasowa zmiana ścieżki `html/filmy.html` w mapie podstron na nieistniejący plik i otwarcie `index.php?idp=filmy`.
- **Oczekiwany wynik:** Wyświetlenie komunikatu błędu 500 we wspólnym szablonie, bez ujawniania ścieżki systemowej.
- **Wynik:** Pozytywny. Wyświetlony został komunikat o niedostępności pliku.

### Test 71 — Przywrócenie pliku z filmami

- **Cel:** Sprawdzenie działania podstrony po przywróceniu prawidłowej ścieżki.
- **Czynności:** Przywrócenie ścieżki `html/filmy.html` i ponowne otwarcie `index.php?idp=filmy`.
- **Oczekiwany wynik:** Poprawne wyświetlenie wszystkich trzech filmów.
- **Wynik:** Pozytywny.

### Test 72 — Zachowanie sesji i przekierowanie formularza

- **Cel:** Sprawdzenie zachowania zapisanego wyboru produktu oraz prawidłowego działania formularza katalogu po przejściu między podstronami.
- **Czynności:** Zapisanie wyboru produktu w katalogu PHP, przejście na stronę główną i podstronę Filmy, a następnie ponowne otwarcie katalogu. Sprawdzenie w zakładce Network przekierowania po wysłaniu formularza.
- **Oczekiwany wynik:** Zapisany wybór pozostaje widoczny, a formularz wykonuje przekierowanie HTTP 303, po którym następuje żądanie GET z kodem 200.
- **Wynik:** Pozytywny. Wybór został zachowany, a w zakładce Network zaobserwowano odpowiedzi 303 i 200.

## 14. Baza danych i konfiguracja PDO — Lab 6, Zadania 1–3

### Test 73 — Kopia projektu Lab 5

- **Cel:** Sprawdzenie poprawnego utworzenia projektu Lab 6 na podstawie Lab 5.
- **Czynności:** Otwarcie `http://localhost/lab6/` i sprawdzenie strony głównej, podstron, katalogu produktów, filtrowania, sesji, obrazów, stylów, animacji i filmów.
- **Oczekiwany wynik:** Projekt działa tak jak w Lab 5, a dotychczasowe funkcjonalności zostały zachowane.
- **Wynik:** Pozytywny. Dotychczasowe funkcjonalności projektu działają prawidłowo.

### Test 74 — Utworzenie panelu CMS

- **Cel:** Sprawdzenie dostępności przygotowanego pliku panelu administracyjnego.
- **Czynności:** Otwarcie `http://localhost/lab6/admin/admin.php`.
- **Oczekiwany wynik:** Wyświetlenie komunikatu „Panel CMS w przygotowaniu” oraz linku powrotu do strony głównej.
- **Wynik:** Pozytywny.

### Test 75 — Utworzenie bazy danych i migracja treści

- **Cel:** Sprawdzenie poprawnego utworzenia bazy danych i tabeli oraz przeniesienia dotychczasowych treści.
- **Czynności:** Otwarcie bazy `moja_strona` w phpMyAdmin i sprawdzenie tabeli `page_list`.
- **Oczekiwany wynik:** Tabela zawiera pięć rekordów: stronę główną, produkt, kontakt, filmy oraz stronę testową. Cztery rekordy mają status `1`, a jeden status `0`.
- **Wynik:** Pozytywny. Wszystkie pięć rekordów zostało zaimportowanych prawidłowo.

### Test 76 — Połączenie z bazą danych za pomocą PDO

- **Cel:** Sprawdzenie dostępności rozszerzenia PDO MySQL oraz poprawności konfiguracji połączenia.
- **Czynności:** Sprawdzenie rozszerzeń PHP za pomocą `php -m` z użyciem pełnej ścieżki do interpretera oraz wykonanie testowego zapytania z pliku `cfg.php`.
- **Oczekiwany wynik:** Dostępne są rozszerzenia `PDO` i `pdo_mysql`. Połączenie z bazą danych działa, a zapytanie zwraca liczbę pięciu rekordów.
- **Wynik:** Pozytywny. Połączenie PDO działa, liczba rekordów: 5.

### Test 77 — Ochrona plików konfiguracyjnych przez .gitignore

- **Cel:** Sprawdzenie, czy pliki zawierające dane dostępowe nie zostaną przypadkowo dodane do repozytorium.
- **Czynności:** W katalogu głównym projektu wykonanie polecenia `git check-ignore hasla.txt lab6/cfg.php`.
- **Oczekiwany wynik:** Git wskazuje oba pliki jako ignorowane. Plik `lab6/cfg.example.php` pozostaje dostępny do śledzenia w repozytorium i nie zawiera prawdziwych danych dostępowych.
- **Wynik:** Pozytywny. Pliki `hasla.txt` i `lab6/cfg.php` są ignorowane, a `cfg.example.php` nie jest objęty regułą ignorowania.

## 15. Dynamiczny CMS i obsługa błędów — Lab 6, Zadania 4–5

### Test 78 — Dynamiczne menu i tytuł podstrony

- **Cel:** Sprawdzenie pobierania nazw podstron bezpośrednio z bazy danych.
- **Czynności:** Zmieniono `page_title` rekordu `produkt` w phpMyAdmin. Następnie sprawdzono menu i tytuł strony po odświeżeniu.
- **Oczekiwany wynik:** Zmieniona nazwa pojawia się automatycznie w menu i tytule dokumentu.
- **Wynik:** Pozytywny. Zmiana została wyświetlona prawidłowo. Przywrócono oryginalną nazwę.

### Test 79 — Dynamiczna treść podstrony

- **Cel:** Sprawdzenie pobierania treści podstrony z bazy danych.
- **Czynności:** Zmieniono nagłówek `h2` w polu `page_content` rekordu `produkt` i sprawdzono wyświetlaną stronę.
- **Oczekiwany wynik:** Zmieniona treść pojawia się bez konieczności edycji plików PHP.
- **Wynik:** Pozytywny. Zmiana została wyświetlona prawidłowo. Przywrócono oryginalną treść.

### Test 80 — Ukrywanie nieopublikowanej podstrony

- **Cel:** Sprawdzenie, czy podstrony ze statusem `0` są niedostępne dla użytkowników.
- **Czynności:** Otworzono `index.php?idp=strona-testowa`.
- **Oczekiwany wynik:** Podstrona nie jest dostępna, a serwer zwraca błąd 404.
- **Wynik:** Pozytywny. Wyświetlono błąd 404.

### Test 81 — Nieznany alias

- **Cel:** Sprawdzenie obsługi aliasu, który nie istnieje w bazie danych.
- **Czynności:** Otworzono `index.php?idp=nieistniejaca`.
- **Oczekiwany wynik:** Wyświetlenie błędu 404.
- **Wynik:** Pozytywny. Serwer zwrócił błąd 404.

### Test 82 — Parametr idp będący tablicą

- **Cel:** Sprawdzenie walidacji parametru `idp`.
- **Czynności:** Otworzono `index.php?idp[]=filmy`.
- **Oczekiwany wynik:** Wyświetlenie błędu 404 bez ostrzeżeń PHP.
- **Wynik:** Pozytywny.

### Test 83 — Próba przejścia do pliku konfiguracyjnego

- **Cel:** Sprawdzenie ochrony przed przekazaniem nieprawidłowego aliasu zawierającego ścieżkę do pliku.
- **Czynności:** Otworzono `index.php?idp=../cfg.php`.
- **Oczekiwany wynik:** Wyświetlenie błędu 404 bez ujawnienia zawartości pliku konfiguracyjnego.
- **Wynik:** Pozytywny.

### Test 84 — Próba SQL Injection

- **Cel:** Sprawdzenie odporności zapytania SQL na próbę wstrzyknięcia kodu.
- **Czynności:** Przekazano parametr odpowiadający wartości `' OR 1=1--`.
- **Oczekiwany wynik:** Wyświetlenie błędu 404. Nie powinny zostać wyświetlone inne podstrony.
- **Wynik:** Pozytywny.

### Test 85 — Obsługa błędu połączenia z bazą danych

- **Cel:** Sprawdzenie zachowania aplikacji w przypadku niedostępności bazy danych.
- **Czynności:** Tymczasowo zmieniono port MySQL w `cfg.php` z 3306 na 3307.
- **Oczekiwany wynik:** Wyświetlenie ogólnego komunikatu o błędzie serwera bez ujawniania danych dostępowych ani szczegółów technicznych.
- **Wynik:** Pozytywny. Wyświetlono ogólny komunikat o błędzie serwera.

### Test 86 — Weryfikacja kodu HTTP 500

- **Cel:** Sprawdzenie, czy awaria połączenia z bazą danych zwraca odpowiedni kod HTTP.
- **Czynności:** Wykonano polecenie `curl.exe -I http://localhost/lab6/` podczas ustawienia nieprawidłowego portu MySQL.
- **Oczekiwany wynik:** Serwer zwraca `HTTP/1.1 500 Internal Server Error`.
- **Wynik:** Pozytywny. Serwer zwrócił kod HTTP 500.

### Test 87 — Przywrócenie połączenia z bazą danych

- **Cel:** Sprawdzenie poprawnego działania aplikacji po usunięciu przyczyny błędu.
- **Czynności:** Przywrócono prawidłowy port MySQL 3306 w `cfg.php`.
- **Oczekiwany wynik:** Strona główna, menu i podstrony ponownie działają prawidłowo.
- **Wynik:** Pozytywny. Połączenie zostało przywrócone, a strona działa prawidłowo.

### Test 88 — Kontrola składni PHP

- **Cel:** Sprawdzenie poprawności składni pliku głównego aplikacji.
- **Czynności:** Wykonano polecenie `php.exe -l index.php`.
- **Oczekiwany wynik:** Brak błędów składni PHP.
- **Wynik:** Pozytywny. `No syntax errors detected in index.php`.

### Test 89 — Dodawanie nowej podstrony do bazy danych

- **Cel:** Sprawdzenie, czy nowa podstrona dodana bezpośrednio do bazy danych jest automatycznie obsługiwana przez CMS.
- **Czynności:** Dodano w phpMyAdmin nowy rekord do tabeli `page_list`, zawierający unikalny alias, tytuł, treść i status `1`. Następnie sprawdzono dostępność podstrony pod jej aliasem.
- **Oczekiwany wynik:** Nowa podstrona wyświetla się prawidłowo, a jej tytuł pojawia się w dynamicznym menu.
- **Wynik:** Pozytywny.

### Test 90 — Kontrola unikalności aliasu

- **Cel:** Sprawdzenie, czy baza danych nie pozwala na dodanie dwóch podstron z takim samym aliasem.
- **Czynności:** Podjęto próbę dodania kolejnego rekordu z aliasem już istniejącym w tabeli `page_list`.
- **Oczekiwany wynik:** Baza danych odrzuca dodanie rekordu z powodu naruszenia ograniczenia `UNIQUE`.
- **Wynik:** Pozytywny. Dodanie rekordu z powtórzonym aliasem zostało odrzucone.

### Test 91 — Publikowanie szkicu

- **Cel:** Sprawdzenie, czy zmiana statusu podstrony z `0` na `1` powoduje jej udostępnienie.
- **Czynności:** Zmieniono status rekordu `strona-testowa` z `0` na `1` w phpMyAdmin. Następnie odświeżono menu i otwarto podstronę.
- **Oczekiwany wynik:** Podstrona pojawia się w menu i jest dostępna pod swoim aliasem.
- **Wynik:** Pozytywny.

### Test 92 — Ponowne ukrycie opublikowanej podstrony

- **Cel:** Sprawdzenie, czy zmiana statusu podstrony z `1` na `0` ponownie blokuje jej dostępność.
- **Czynności:** Przywrócono status `strona-testowa` do wartości `0`, odświeżono menu i ponownie otwarto jej adres.
- **Oczekiwany wynik:** Podstrona znika z menu, a próba jej otwarcia kończy się błędem 404.
- **Wynik:** Pozytywny.

**Podsumowanie:** Wszystkie opisane testy Lab 6 zakończyły się wynikiem pozytywnym. Sprawdzono zachowanie dotychczasowych funkcjonalności projektu, poprawność połączenia z bazą danych, dynamiczne pobieranie treści i menu, obsługę szkiców, walidację aliasów, odporność na nieprawidłowe parametry i próby SQL Injection oraz obsługę błędów połączenia z bazą danych.


## 16. Panel administracyjny CMS i zabezpieczenia — Lab 7

### Test 93 — Logowanie do panelu administracyjnego

- **Cel:** Sprawdzenie poprawności logowania administratora.
- **Czynności:** Zalogowano się do panelu administracyjnego przy użyciu poprawnych danych.
- **Oczekiwany wynik:** Uzyskanie dostępu do panelu i wyświetlenie listy podstron.
- **Wynik:** Pozytywny.

### Test 94 — Lista podstron w panelu administracyjnym

- **Cel:** Sprawdzenie wyświetlania podstron pobranych z bazy danych.
- **Czynności:** Sprawdzono listę podstron, ich aliasy, tytuły, statusy i dostępne akcje.
- **Oczekiwany wynik:** Poprawne wyświetlenie wszystkich podstron.
- **Wynik:** Pozytywny.

### Test 95 — Dodawanie podstron

- **Cel:** Sprawdzenie możliwości dodawania nowych podstron.
- **Czynności:** Dodano testową podstronę `test-crud`.
- **Oczekiwany wynik:** Zapisanie podstrony w bazie danych i wyświetlenie jej na liście.
- **Wynik:** Pozytywny.

### Test 96 — Edycja podstron

- **Cel:** Sprawdzenie możliwości edycji istniejących podstron.
- **Czynności:** Zmieniono tytuł i treść testowej podstrony.
- **Oczekiwany wynik:** Zapisanie zmian w bazie danych.
- **Wynik:** Pozytywny.

### Test 97 — Usuwanie podstron

- **Cel:** Sprawdzenie możliwości usuwania podstron.
- **Czynności:** Usunięto testową podstronę `test-crud`.
- **Oczekiwany wynik:** Usunięcie podstrony z bazy danych i listy w panelu.
- **Wynik:** Pozytywny.

### Test 98 — Oczyszczanie treści HTML

- **Cel:** Sprawdzenie ochrony przed niebezpiecznym kodem HTML i atakami XSS.
- **Czynności:** Dodano treść zawierającą znacznik `<script>` i atrybut `onclick`.
- **Oczekiwany wynik:** Usunięcie niebezpiecznych elementów przy zachowaniu bezpiecznej treści.
- **Wynik:** Pozytywny.

### Test 99 — Ochrona strony głównej

- **Cel:** Sprawdzenie zabezpieczenia podstrony `glowna` przed usunięciem i odpublikowaniem.
- **Czynności:** Sprawdzono formularz edycji strony głównej oraz brak przycisku usuwania na liście.
- **Oczekiwany wynik:** Brak możliwości usunięcia lub odpublikowania strony głównej.
- **Wynik:** Pozytywny.

### Test 100 — Działanie publicznej części CMS

- **Cel:** Sprawdzenie zachowania dotychczasowych funkcjonalności po rozbudowie projektu.
- **Czynności:** Sprawdzono stronę główną, menu oraz podstrony `produkt`, `kontakt` i `filmy`.
- **Oczekiwany wynik:** Poprawne działanie publicznej części CMS.
- **Wynik:** Pozytywny.

### Test 101 — Wylogowanie administratora

- **Cel:** Sprawdzenie poprawności wylogowania z panelu.
- **Czynności:** Użyto przycisku „Wyloguj się”.
- **Oczekiwany wynik:** Zakończenie sesji administratora.
- **Wynik:** Pozytywny.

**Podsumowanie:** Wszystkie wykonane testy Lab 7 zakończyły się wynikiem pozytywnym. Sprawdzono działanie panelu administracyjnego, logowanie i wylogowanie, zarządzanie podstronami (CRUD), oczyszczanie treści HTML za pomocą HTML Purifier, ochronę strony głównej oraz zachowanie dotychczasowych funkcjonalności publicznej części CMS.

### *Test 102 — Konfiguracja PHPMailer i Mailpit*

- **Cel:** Sprawdzenie poprawności konfiguracji lokalnej wysyłki wiadomości e-mail.
- **Czynności:** Skonfigurowano PHPMailer z lokalnym serwerem SMTP Mailpit. Sprawdzono połączenie oraz odebranie wiadomości.
- **Oczekiwany wynik:** Poprawne wysyłanie wiadomości do lokalnej skrzynki Mailpit.
- **Wynik:** Pozytywny.

### *Test 103 — Wysyłanie wiadomości z formularza kontaktowego*

- **Cel:** Sprawdzenie poprawności wysyłania wiadomości przez formularz kontaktowy.
- **Czynności:** Wysłano wiadomość zawierającą polskie znaki. Sprawdzono pola From, To i Reply-To oraz treść wiadomości w Mailpit.
- **Oczekiwany wynik:** Poprawne dostarczenie wiadomości z właściwymi nagłówkami i treścią.
- **Wynik:** Pozytywny.

### *Test 104 — Przekierowanie po wysłaniu formularza kontaktowego*

- **Cel:** Sprawdzenie zabezpieczenia przed ponownym wysłaniem formularza po odświeżeniu strony.
- **Czynności:** Wysłano formularz i sprawdzono odpowiedź serwera oraz przekierowanie po żądaniu POST.
- **Oczekiwany wynik:** Przekierowanie HTTP 303 i wyświetlenie potwierdzenia po ponownym żądaniu GET.
- **Wynik:** Pozytywny.

### *Test 105 — Walidacja adresu e-mail w formularzu kontaktowym*

- **Cel:** Sprawdzenie odrzucania nieprawidłowych adresów e-mail po stronie serwera.
- **Czynności:** Wysłano formularz z nieprawidłowym adresem e-mail, omijając walidację przeglądarki.
- **Oczekiwany wynik:** Odrzucenie żądania i odpowiedź HTTP 400.
- **Wynik:** Pozytywny.

### *Test 106 — Ochrona CSRF formularza kontaktowego*

- **Cel:** Sprawdzenie ochrony formularza przed żądaniami bez tokenu CSRF.
- **Czynności:** Wysłano żądanie POST bez tokenu bezpieczeństwa.
- **Oczekiwany wynik:** Odrzucenie żądania z kodem HTTP 403.
- **Wynik:** Pozytywny.

### *Test 107 — Limit wysyłania formularza kontaktowego*

- **Cel:** Sprawdzenie ograniczenia częstotliwości wysyłania wiadomości.
- **Czynności:** Wysłano dwa poprawne formularze w odstępie krótszym niż 30 sekund.
- **Oczekiwany wynik:** Drugie żądanie zostaje zablokowane kodem HTTP 429.
- **Wynik:** Pozytywny.

### *Test 108 — Obsługa niedostępnego serwera SMTP*

- **Cel:** Sprawdzenie zachowania formularza kontaktowego w przypadku awarii serwera pocztowego.
- **Czynności:** Zatrzymano Mailpit i wysłano poprawnie wypełniony formularz kontaktowy.
- **Oczekiwany wynik:** Wyświetlenie ogólnego komunikatu o błędzie wysyłania i zwrócenie HTTP 503.
- **Wynik:** Pozytywny.

### *Test 109 — Logowanie administratora z bazy danych*

- **Cel:** Sprawdzenie uwierzytelniania administratora na podstawie danych przechowywanych w tabeli `admin_accounts`.
- **Czynności:** Zalogowano się przy użyciu istniejącego konta administratora i sprawdzono dostęp do panelu.
- **Oczekiwany wynik:** Poprawne uwierzytelnienie i dostęp do panelu administracyjnego.
- **Wynik:** Pozytywny.

### *Test 110 — Weryfikacja hasła administratora*

- **Cel:** Sprawdzenie poprawności weryfikacji hasła przechowywanego w postaci bezpiecznego hasha.
- **Czynności:** Sprawdzono logowanie przy użyciu nieprawidłowego i prawidłowego hasła.
- **Oczekiwany wynik:** Odrzucenie nieprawidłowego hasła i zaakceptowanie prawidłowego.
- **Wynik:** Pozytywny.

### *Test 111 — Unieważnianie sesji administratora*

- **Cel:** Sprawdzenie unieważniania sesji po zmianie wersji sesji administratora.
- **Czynności:** Zmieniono wartość `session_version` w bazie danych i odświeżono panel administratora.
- **Oczekiwany wynik:** Unieważnienie dotychczasowej sesji i konieczność ponownego logowania.
- **Wynik:** Pozytywny.

### *Test 112 — Wysyłanie żądania resetowania hasła*

- **Cel:** Sprawdzenie działania mechanizmu przypominania hasła administratora.
- **Czynności:** Wysłano prośbę o reset hasła dla istniejącego konta i sprawdzono wiadomość w Mailpit.
- **Oczekiwany wynik:** Wysłanie wiadomości zawierającej link do ustawienia nowego hasła.
- **Wynik:** Pozytywny.

### *Test 113 — Zmiana hasła za pomocą linku resetującego*

- **Cel:** Sprawdzenie możliwości ustawienia nowego hasła przez link resetujący.
- **Czynności:** Otworzono poprawny link, dwukrotnie wpisano nowe hasło i zatwierdzono formularz.
- **Oczekiwany wynik:** Zapisanie nowego hasha hasła, wyczyszczenie danych tokenu i przekierowanie do logowania.
- **Wynik:** Pozytywny.

### *Test 114 — Odrzucenie starego hasła po resecie*

- **Cel:** Sprawdzenie, czy poprzednie hasło przestaje być poprawne po wykonaniu resetu.
- **Czynności:** Podjęto próbę logowania starym hasłem, a następnie nowym.
- **Oczekiwany wynik:** Odrzucenie starego hasła i poprawne logowanie nowym.
- **Wynik:** Pozytywny.

### *Test 115 — Jednorazowość tokenu resetującego*

- **Cel:** Sprawdzenie, czy wykorzystany token resetujący nie może zostać użyty ponownie.
- **Czynności:** Po zmianie hasła ponownie otworzono wykorzystany link resetujący.
- **Oczekiwany wynik:** Odrzucenie linku i zwrócenie HTTP 400.
- **Wynik:** Pozytywny.

### *Test 116 — Czyszczenie danych tokenu resetującego*

- **Cel:** Sprawdzenie usuwania danych tokenu po pomyślnej zmianie hasła.
- **Czynności:** Sprawdzono rekord administratora w tabeli `admin_accounts` w bazie danych.
- **Oczekiwany wynik:** Pola `reset_token_hash` i `reset_expires_at` mają wartość NULL, a `session_version` zostaje zwiększona.
- **Wynik:** Pozytywny.

### *Test 117 — Ochrona CSRF formularza resetowania hasła*

- **Cel:** Sprawdzenie ochrony formularza resetowania hasła przed żądaniami bez tokenu CSRF.
- **Czynności:** Wysłano żądanie POST bez tokenu bezpieczeństwa.
- **Oczekiwany wynik:** Odrzucenie żądania z kodem HTTP 403.
- **Wynik:** Pozytywny.

### *Test 118 — Limit żądań resetowania hasła*

- **Cel:** Sprawdzenie ograniczenia częstotliwości wysyłania próśb o reset hasła.
- **Czynności:** Wysłano kolejne żądanie resetowania hasła przed upływem 30 sekund.
- **Oczekiwany wynik:** Zablokowanie kolejnej próby i wyświetlenie komunikatu o konieczności odczekania.
- **Wynik:** Pozytywny.

### *Test 119 — Walidacja adresu e-mail przy resecie hasła*

- **Cel:** Sprawdzenie odrzucania nieprawidłowych adresów e-mail w formularzu resetowania hasła.
- **Czynności:** Wysłano formularz z nieprawidłowym adresem e-mail, omijając walidację przeglądarki.
- **Oczekiwany wynik:** Odrzucenie żądania i odpowiedź HTTP 400.
- **Wynik:** Pozytywny.

### *Test 120 — Ochrona przed ujawnianiem istniejących kont*

- **Cel:** Sprawdzenie, czy komunikaty resetowania hasła nie ujawniają istnienia konta administratora.
- **Czynności:** Wysłano prośbę o reset dla nieistniejącego adresu e-mail i sprawdzono odpowiedź oraz skrzynkę Mailpit.
- **Oczekiwany wynik:** Wyświetlenie ogólnego komunikatu niezależnie od istnienia konta oraz niewysyłanie wiadomości dla nieistniejącego adresu.
- **Wynik:** Pozytywny.

### *Test 121 — Zastępowanie poprzedniego tokenu resetującego*

- **Cel:** Sprawdzenie unieważniania poprzedniego tokenu po wygenerowaniu nowego linku resetującego.
- **Czynności:** Wysłano dwie prośby o reset hasła i otworzono link z pierwszej wiadomości.
- **Oczekiwany wynik:** Odrzucenie poprzedniego linku jako nieprawidłowego lub wygasłego.
- **Wynik:** Pozytywny.

### *Test 122 — Wygaśnięcie tokenu resetującego*

- **Cel:** Sprawdzenie automatycznego wygasania linku resetującego po upływie 15 minut.
- **Czynności:** Sprawdzono działanie linku resetującego po upływie okresu jego ważności.
- **Oczekiwany wynik:** Odrzucenie wygasłego tokenu i wyświetlenie komunikatu o nieprawidłowym lub wygasłym linku.
- **Wynik:** Pozytywny.

### *Test 123 — Unieważnianie sesji po resecie hasła*

- **Cel:** Sprawdzenie automatycznego unieważniania aktywnych sesji administratora po zmianie hasła.
- **Czynności:** Zalogowano się do CMS w jednym oknie przeglądarki, a następnie w drugim wykonano reset hasła. Po zmianie hasła odświeżono panel w pierwszym oknie.
- **Oczekiwany wynik:** Unieważnienie wcześniejszej sesji i konieczność ponownego logowania.
- **Wynik:** Pozytywny.

### *Podsumowanie Lab 8*

Wszystkie wykonane testy Lab 8 zakończyły się wynikiem pozytywnym. Sprawdzono konfigurację PHPMailer i lokalnego serwera Mailpit, wysyłanie wiadomości z formularza kontaktowego, walidację danych, ochronę CSRF, limity żądań, obsługę błędów SMTP, uwierzytelnianie administratora na podstawie tabeli `admin_accounts`, bezpieczny reset hasła, jednorazowość i wygaśnięcie tokenów resetujących oraz unieważnianie aktywnych sesji po zmianie hasła.

## 17. Refaktoryzacja i testy regresji — Lab 9

### Test 124 — Działanie strony głównej i katalogu po refaktoryzacji

- **Cel:** Sprawdzenie zachowania publicznej części strony po skopiowaniu i refaktoryzacji projektu.
- **Czynności:** Otworzono stronę główną Lab9. Sprawdzono menu, katalog produktów oraz poprawne wyświetlanie polskich znaków.
- **Oczekiwany wynik:** Poprawne wyświetlanie strony głównej, menu i katalogu bez błędów.
- **Wynik:** Pozytywny.

### Test 125 — Logowanie i lista podstron po refaktoryzacji

- **Cel:** Sprawdzenie poprawności działania panelu administracyjnego.
- **Czynności:** Zalogowano się do panelu administracyjnego i sprawdzono listę podstron pobranych z bazy danych.
- **Oczekiwany wynik:** Poprawne uwierzytelnienie i wyświetlenie listy podstron.
- **Wynik:** Pozytywny.

### Test 126 — Walidacja identyfikatora podstrony

- **Cel:** Sprawdzenie odrzucania nieprawidłowych identyfikatorów podstron.
- **Czynności:** Otworzono adres `admin.php?edytuj=0` i sprawdzono odpowiedź serwera w zakładce Network przeglądarki.
- **Oczekiwany wynik:** Odrzucenie nieprawidłowego identyfikatora i zwrócenie HTTP 400.
- **Wynik:** Pozytywny. Serwer zwrócił HTTP 400 Bad Request.

### Test 127 — Edycja istniejącej podstrony

- **Cel:** Sprawdzenie poprawności pobierania danych podstrony do formularza edycji.
- **Czynności:** Otworzono formularz edycji podstrony o ID `5` (`strona-testowa`). Sprawdzono alias, tytuł, treść HTML i status.
- **Oczekiwany wynik:** Poprawne pobranie danych z bazy i wyświetlenie ich w formularzu edycji.
- **Wynik:** Pozytywny. Dane zostały poprawnie wyświetlone, bez zapisywania zmian.

### Test 128 — Ochrona strony głównej przed usunięciem i odpublikowaniem

- **Cel:** Sprawdzenie zabezpieczenia głównej podstrony przed przypadkową zmianą jej statusu lub usunięciem.
- **Czynności:** Otworzono formularz edycji podstrony `glowna` i sprawdzono dostępność opcji zmiany statusu. Sprawdzono również listę podstron.
- **Oczekiwany wynik:** Brak możliwości odpublikowania lub usunięcia strony głównej.
- **Wynik:** Pozytywny. Opcja odpublikowania była nieaktywna, a przycisk usuwania nie był dostępny.

### Test 129 — Wylogowanie i ochrona dostępu do panelu

- **Cel:** Sprawdzenie poprawności zakończenia sesji administratora.
- **Czynności:** Wylogowano się z panelu i ponownie otworzono adres panelu administracyjnego.
- **Oczekiwany wynik:** Zakończenie sesji i wymaganie ponownego logowania.
- **Wynik:** Pozytywny.

### Test 130 — Unieważnianie sesji po zmianie session_version

- **Cel:** Sprawdzenie wykrywania nieaktualnej wersji sesji administratora.
- **Czynności:** Zwiększono wartość `session_version` administratora w tabeli `admin_accounts` i odświeżono wcześniej otwarty panel.
- **Oczekiwany wynik:** Automatyczne unieważnienie dotychczasowej sesji i wyświetlenie formularza logowania.
- **Wynik:** Pozytywny.

### Test 131 — Wysyłanie wiadomości z formularza kontaktowego po refaktoryzacji

- **Cel:** Sprawdzenie poprawności działania wydzielonej walidacji danych i wysyłania wiadomości.
- **Czynności:** Wysłano poprawnie wypełniony formularz kontaktowy. Sprawdzono wiadomość w Mailpit oraz pola From, To i Reply-To.
- **Oczekiwany wynik:** Poprawna walidacja danych i dostarczenie wiadomości do lokalnej skrzynki Mailpit z właściwymi nagłówkami.
- **Wynik:** Pozytywny.

### Test 132 — Walidacja nieprawidłowego adresu e-mail po stronie serwera

- **Cel:** Sprawdzenie działania wydzielonej funkcji walidującej dane formularza kontaktowego.
- **Czynności:** Tymczasowo pominięto walidację przeglądarki za pomocą atrybutu `novalidate` i wysłano formularz z nieprawidłowym adresem e-mail.
- **Oczekiwany wynik:** Odrzucenie nieprawidłowych danych przez PHP i wyświetlenie komunikatu o błędnym adresie e-mail.
- **Wynik:** Pozytywny.

### Test 133 — Reset hasła administratora po refaktoryzacji

- **Cel:** Sprawdzenie poprawności działania całego procesu resetowania hasła.
- **Czynności:** Wysłano prośbę o reset hasła dla istniejącego konta administratora, odebrano wiadomość w Mailpit, otworzono link resetujący i ustawiono hasło. Następnie ponownie zalogowano się do panelu.
- **Oczekiwany wynik:** Poprawne wysłanie wiadomości, zaakceptowanie tokenu, zapisanie nowego hasha hasła, unieważnienie tokenu oraz możliwość ponownego logowania.
- **Wynik:** Pozytywny.

### Test 134 — Jednorazowość tokenu resetującego

- **Cel:** Sprawdzenie, czy wykorzystany token resetujący nie może zostać użyty ponownie.
- **Czynności:** Po pomyślnym ustawieniu hasła ponownie otworzono wykorzystany link resetujący.
- **Oczekiwany wynik:** Odrzucenie wykorzystanego tokenu i wyświetlenie komunikatu o nieprawidłowym lub wygasłym linku.
- **Wynik:** Pozytywny.

### Test 135 — Zachowanie danych podstron po testach

- **Cel:** Sprawdzenie, czy wykonane testy nie spowodowały niezamierzonych zmian w bazie danych.
- **Czynności:** Sprawdzono liczbę rekordów w tabeli `page_list` po zakończeniu testów.
- **Oczekiwany wynik:** Zachowanie dotychczasowych rekordów bez niezamierzonych zmian.
- **Wynik:** Pozytywny. W tabeli nadal znajdowało się 5 podstron.

### Test 136 — Kompletność projektu w repozytorium GitHub

- **Cel:** Sprawdzenie kompletności plików projektu i przygotowania go do uruchomienia w nowym środowisku.
- **Czynności:** Sprawdzono strukturę projektu, obecność plików PHP, plików SQL, konfiguracji Composer, przykładowych plików konfiguracyjnych oraz dokumentacji README. Zweryfikowano również wykluczenie lokalnych konfiguracji zawierających hasła z repozytorium.
- **Oczekiwany wynik:** Komplet plików niezbędnych do przygotowania i uruchomienia projektu po pobraniu z GitHuba.
- **Wynik:** Pozytywny.

Oczekiwany wynik: Komplet plików niezbędnych do przygotowania i uruchomienia projektu po pobraniu z GitHuba.

Wynik: Pozytywny.

### Podsumowanie Lab 9

Wszystkie wykonane testy funkcjonalne Lab 9 zakończyły się wynikiem pozytywnym. Sprawdzono zachowanie publicznej części strony, działanie panelu administracyjnego, walidację identyfikatorów, edycję podstron, ochronę strony głównej, wylogowanie i unieważnianie sesji administratora. Zweryfikowano również działanie wydzielonej walidacji formularza kontaktowego, wysyłanie wiadomości przez Mailpit oraz pełny proces resetowania hasła wraz z jednorazowością tokenu. Potwierdzono zachowanie danych podstron w bazie danych.

## 18. Moduł kategorii i testy funkcjonalne — Lab 10

### Test 137 — Struktura tabeli kategorii i dane testowe

- **Cel:** Sprawdzenie poprawności utworzenia tabeli `kategorie` oraz przygotowania danych początkowych.
- **Czynności:** Wykonano zapytanie `SELECT * FROM kategorie ORDER BY id` w bazie `moja_strona_lab10`. Sprawdzono liczbę rekordów, wartości pola `matka`, hierarchię kategorii i polskie znaki.
- **Oczekiwany wynik:** Tabela zawiera 9 rekordów, w tym 2 kategorie główne oraz poprawnie powiązane kategorie podrzędne. Polskie znaki są wyświetlane prawidłowo.
- **Wynik:** Pozytywny. Tabela zawierała 9 rekordów. Kategorie główne to `Elektronika` i `Dom i ogród`. Potwierdzono poprawność hierarchii oraz wyświetlania polskich znaków.

### Test 138 — Wyświetlanie drzewa kategorii w panelu administracyjnym

- **Cel:** Sprawdzenie poprawności pobierania kategorii z bazy danych i wyświetlania ich w postaci hierarchicznego drzewa.
- **Czynności:** Zalogowano się do panelu administracyjnego Lab10 i otworzono zakładkę „Kategorie”. Sprawdzono rozmieszczenie kategorii głównych i podrzędnych oraz poprawność zagnieżdżenia kolejnych poziomów.
- **Oczekiwany wynik:** Kategorie są wyświetlane w postaci prawidłowo zagnieżdżonego drzewa, z zachowaniem relacji nadrzędnych i podrzędnych.
- **Wynik:** Pozytywny. Drzewo kategorii zostało poprawnie wyświetlone.

### Test 139 — Dodawanie kategorii i podkategorii

- **Cel:** Sprawdzenie poprawności dodawania nowych kategorii głównych oraz kategorii podrzędnych.
- **Czynności:** Dodano testową kategorię główną, a następnie przypisaną do niej podkategorię. Sprawdzono ich obecność w drzewie kategorii.
- **Oczekiwany wynik:** Nowe rekordy zostają zapisane w bazie danych, a podkategoria zostaje prawidłowo przypisana do wybranej kategorii nadrzędnej.
- **Wynik:** Pozytywny. Kategorie zostały dodane i poprawnie wyświetlone w drzewie.

### Test 140 — Edycja nazwy kategorii

- **Cel:** Sprawdzenie poprawności zmiany nazwy istniejącej kategorii.
- **Czynności:** Otworzono formularz edycji kategorii `Laptopy`, zmieniono jej nazwę na testową i zapisano zmiany. Sprawdzono wynik w drzewie kategorii.
- **Oczekiwany wynik:** Nowa nazwa zostaje zapisana w bazie danych i wyświetlona w panelu administracyjnym.
- **Wynik:** Pozytywny. Zmiana nazwy kategorii została poprawnie zapisana.

### Test 141 — Zmiana kategorii nadrzędnej

- **Cel:** Sprawdzenie poprawności przenoszenia kategorii do innej kategorii nadrzędnej.
- **Czynności:** Zmieniono kategorię nadrzędną dla kategorii `Laptopy`, a następnie sprawdzono jej położenie w drzewie kategorii. Po zakończeniu testu przywrócono pierwotne przypisanie.
- **Oczekiwany wynik:** Kategoria zostaje przeniesiona do wybranego rodzica, a zmiana zostaje poprawnie zapisana w bazie danych.
- **Wynik:** Pozytywny. Zmiana kategorii nadrzędnej zadziałała prawidłowo. Następnie przywrócono pierwotną strukturę.

### Test 142 — Zachowanie potomków po zmianie kategorii nadrzędnej

- **Cel:** Sprawdzenie, czy zmiana rodzica kategorii nie powoduje utraty lub nieprawidłowego przypisania jej podkategorii.
- **Czynności:** Po zmianie kategorii nadrzędnej sprawdzono położenie kategorii potomnej `Laptopy gamingowe` w drzewie.
- **Oczekiwany wynik:** Potomkowie pozostają przypisani do swojej bezpośredniej kategorii nadrzędnej i zachowują dotychczasową strukturę.
- **Wynik:** Pozytywny. Kategoria `Laptopy gamingowe` zachowała przypisanie do `Laptopy`.

### Test 143 — Ochrona przed utworzeniem cyklu w hierarchii kategorii

- **Cel:** Sprawdzenie zabezpieczenia przed przypisaniem kategorii jako własnego rodzica lub przypisaniem jej do jednego z własnych potomków.
- **Czynności:** Sprawdzono dostępne opcje kategorii nadrzędnych podczas edycji kategorii. Zweryfikowano, czy edytowana kategoria i jej potomkowie są wykluczeni z listy możliwych rodziców.
- **Oczekiwany wynik:** Formularz nie pozwala wybrać kategorii, której przypisanie spowodowałoby powstanie cyklu w hierarchii.
- **Wynik:** Pozytywny. Edytowana kategoria oraz jej potomkowie nie byli dostępni na liście kategorii nadrzędnych.

### Test 144 — Walidacja nazwy kategorii

- **Cel:** Sprawdzenie ograniczenia długości nazwy kategorii do maksymalnie 100 znaków.
- **Czynności:** Sprawdzono formularz dodawania kategorii i jego ograniczenie długości pola nazwy. Wykorzystano również testową nazwę o długości 100 znaków.
- **Oczekiwany wynik:** Formularz pozwala wprowadzić maksymalnie 100 znaków, a nazwa mieszcząca się w limicie może zostać zapisana.
- **Wynik:** Pozytywny. Pole formularza ograniczało długość nazwy do 100 znaków. Testowa nazwa o długości 100 znaków została zapisana.

### Test 145 — Blokowanie usuwania kategorii posiadającej podkategorie

- **Cel:** Sprawdzenie zabezpieczenia przed usunięciem kategorii nadrzędnej, która posiada kategorie podrzędne.
- **Czynności:** Podjęto próbę usunięcia testowej kategorii głównej `Kategoria testowa` (ID 10), do której przypisana była `Podkategoria testowa` (ID 11).
- **Oczekiwany wynik:** Operacja usunięcia zostaje zablokowana, a administrator otrzymuje odpowiedni komunikat.
- **Wynik:** Pozytywny. Usunięcie zostało zablokowane. Wyświetlono komunikat: „Nie można usunąć kategorii, która posiada podkategorie.”

### Test 146 — Usuwanie kategorii podrzędnej

- **Cel:** Sprawdzenie poprawności usuwania kategorii, która nie posiada własnych podkategorii.
- **Czynności:** Usunięto testową kategorię `Podkategoria testowa` (ID 11) za pomocą przycisku „Usuń” w panelu administracyjnym.
- **Oczekiwany wynik:** Kategoria zostaje usunięta z bazy danych, a administrator otrzymuje potwierdzenie wykonania operacji.
- **Wynik:** Pozytywny. Kategoria została usunięta. Wyświetlono komunikat: „Kategoria została usunięta.”

### Test 147 — Usuwanie kategorii po usunięciu jej podkategorii

- **Cel:** Sprawdzenie możliwości usunięcia kategorii nadrzędnej po wcześniejszym usunięciu wszystkich jej podkategorii.
- **Czynności:** Po usunięciu `Podkategorii testowej` ponownie usunięto `Kategorię testową` (ID 10).
- **Oczekiwany wynik:** Kategoria, która nie posiada już podkategorii, zostaje poprawnie usunięta.
- **Wynik:** Pozytywny. Kategoria została usunięta z bazy danych.

### Test 148 — Zachowanie danych po zakończeniu testów

- **Cel:** Sprawdzenie, czy po zakończeniu testowania modułu kategorii baza danych zawiera wyłącznie pierwotne dane testowe.
- **Czynności:** Usunięto pozostałą kategorię testową o ID 12, zawierającą nazwę o długości 100 znaków. Następnie sprawdzono zawartość tabeli `kategorie`.
- **Oczekiwany wynik:** W tabeli pozostaje 9 pierwotnych kategorii, bez dodatkowych rekordów utworzonych na potrzeby testów.
- **Wynik:** Pozytywny. W tabeli pozostało 9 pierwotnych kategorii.

### Test 149 — Zachowanie publicznej części strony po dodaniu modułu kategorii

- **Cel:** Sprawdzenie, czy wprowadzenie modułu kategorii w panelu administracyjnym nie spowodowało niezamierzonych zmian w publicznej części strony.
- **Czynności:** Otworzono stronę główną Lab10 i sprawdzono jej poprawne działanie po wprowadzeniu zmian w panelu administracyjnym.
- **Oczekiwany wynik:** Publiczna część strony działa poprawnie i zachowuje dotychczasowy wygląd.
- **Wynik:** Pozytywny.

### Test 150 — Poprawność składni pliku panelu administracyjnego

- **Cel:** Sprawdzenie poprawności składni PHP po rozbudowaniu panelu administracyjnego o obsługę kategorii.
- **Czynności:** W terminalu wykonano polecenie `php -l .\admin\admin.php` z katalogu `lab10`.
- **Oczekiwany wynik:** Brak błędów składni PHP.
- **Wynik:** Pozytywny. PHP zwróciło komunikat `No syntax errors detected in .\admin\admin.php`.

## 19. Końcowe testy bezpieczeństwa i regresji — Lab 10

### Test 151 — dostęp do panelu po wylogowaniu
- **Cel:** Sprawdzenie ochrony panelu administratora.
- **Czynności:** Wylogowanie i bezpośrednie otwarcie `admin/admin.php`.
- **Oczekiwany wynik:** Wyświetlenie formularza logowania.
- **Wynik:** Pozytywny. Panel wymaga ponownego zalogowania.

### Test 152 — nieprawidłowy token CSRF
- **Cel:** Sprawdzenie ochrony operacji POST.
- **Czynności:** Zmiana wartości `csrf_admin` w formularzu dodawania kategorii i wysłanie formularza.
- **Oczekiwany wynik:** Odrzucenie żądania.
- **Wynik:** Pozytywny. Serwer zwrócił HTTP 403 Forbidden.

### Test 153 — pusta nazwa kategorii
- **Cel:** Sprawdzenie walidacji nazwy po usunięciu białych znaków.
- **Czynności:** Wysłanie formularza z nazwą składającą się wyłącznie ze spacji.
- **Oczekiwany wynik:** Odrzucenie danych.
- **Wynik:** Pozytywny. Serwer zwrócił HTTP 400 Bad Request.

### Test 154 — nieistniejący rodzic kategorii
- **Cel:** Sprawdzenie walidacji identyfikatora kategorii nadrzędnej.
- **Czynności:** Próba dodania kategorii z identyfikatorem rodzica `999999`.
- **Oczekiwany wynik:** Odrzucenie nieistniejącego identyfikatora.
- **Wynik:** Pozytywny. Serwer zwrócił HTTP 400 Bad Request.

### Test 155 — próba utworzenia cyklu przez przypisanie potomka
- **Cel:** Sprawdzenie ochrony przed cykliczną hierarchią.
- **Czynności:** Próba przypisania kategorii Elektronika (ID 1) do jej potomka Komputery (ID 3).
- **Oczekiwany wynik:** Odrzucenie operacji.
- **Wynik:** Pozytywny. Serwer zwrócił HTTP 400 Bad Request.

### Test 156 — próba przypisania kategorii do samej siebie
- **Cel:** Sprawdzenie blokowania samodzielnego przypisania jako rodzica.
- **Czynności:** Próba ustawienia Elektroniki (ID 1) jako własnej kategorii nadrzędnej.
- **Oczekiwany wynik:** Odrzucenie operacji.
- **Wynik:** Pozytywny. Serwer zwrócił HTTP 400 Bad Request.

### Test 157 — zagnieżdżenie drzewa kategorii
- **Cel:** Sprawdzenie poprawności struktury HTML drzewa kategorii.
- **Czynności:** Kontrola poziomów zagnieżdżenia elementów listy w narzędziach deweloperskich przeglądarki.
- **Oczekiwany wynik:** Poprawne wyświetlenie hierarchii do czterech poziomów.
- **Wynik:** Pozytywny. Potwierdzono występowanie poziomów 1, 2, 3 i 4.

### Test 158 — regresja edycji podstron CMS
- **Cel:** Sprawdzenie, czy moduł kategorii nie uszkodził wcześniejszej funkcjonalności CMS.
- **Czynności:** Edycja tytułu podstrony `produkt`, zapis zmiany, a następnie przywrócenie oryginalnego tytułu `Telewizor Samsung UE55U8092HU`.
- **Oczekiwany wynik:** Poprawny zapis i przekierowanie po operacji POST.
- **Wynik:** Pozytywny. Oba zapisy zakończyły się odpowiedzią HTTP 303 See Other. Oryginalny tytuł został przywrócony.

### Test 159 — końcowa kontrola projektu
- **Cel:** Sprawdzenie poprawności składni i zmian przed publikacją.
- **Czynności:** Wykonanie `php -l .\\lab10\\admin\\admin.php` oraz `git diff --check`.
- **Oczekiwany wynik:** Brak błędów składni i problemów z formatowaniem zmian.
- **Wynik:** Pozytywny. PHP zgłosił brak błędów składni, a `git diff --check` nie wykazał problemów.
