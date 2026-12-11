<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/cfg_mail.php';

/**
 * Wysyła wiadomość przez skonfigurowany serwer SMTP.
 *
 * @param string $adresOdbiorcy Adres e-mail odbiorcy.
 * @param string $nazwaOdbiorcy Nazwa odbiorcy.
 * @param string $temat Temat wiadomości.
 * @param string $tresc Treść wiadomości.
 * @param string|null $replyTo Opcjonalny adres do odpowiedzi.
 * @return bool Informacja o powodzeniu wysyłki.
 */
function WyslijWiadomosc(
    string $adresOdbiorcy,
    string $nazwaOdbiorcy,
    string $temat,
    string $tresc,
    ?string $replyTo = null
): bool {
    global $SMTP_HOST, $SMTP_PORT;
    global $MAIL_FROM, $MAIL_FROM_NAME;

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $SMTP_HOST;
        $mail->Port = $SMTP_PORT;
        $mail->SMTPAuth = false;

        $mail->CharSet = 'UTF-8';
        $mail->setFrom($MAIL_FROM, $MAIL_FROM_NAME);
        $mail->addAddress($adresOdbiorcy, $nazwaOdbiorcy);

        if ($replyTo !== null) {
            $mail->addReplyTo($replyTo);
        }

        $mail->isHTML(false);
        $mail->Subject = $temat;
        $mail->Body = $tresc;

        $mail->send();

        return true;
    } catch (Exception $e) {
        error_log('Błąd wysyłania wiadomości SMTP: ' . $mail->ErrorInfo);

        return false;
    }
}

/**
 * Sprawdza i normalizuje dane formularza kontaktowego.
 *
 * @param array $pola Dane otrzymane z formularza.
 * @return array Tablica zawierająca sprawdzone dane i listę błędów.
 */
function WalidujDaneKontaktu(array $pola): array
{
    $dane = [
        'email' => '',
        'temat' => '',
        'tresc' => '',
    ];

    foreach (['email', 'temat', 'tresc'] as $pole) {
        if (!isset($pola[$pole]) || !is_string($pola[$pole])) {
            return [
                'dane' => $dane,
                'bledy' => ['Nieprawidłowe dane formularza.'],
            ];
        }

        $dane[$pole] = trim($pola[$pole]);
    }

    $bledy = [];

    if (filter_var($dane['email'], FILTER_VALIDATE_EMAIL) === false) {
        $bledy[] = 'Nieprawidłowy adres e-mail.';
    }

    $dlugoscTematu = mb_strlen($dane['temat'], 'UTF-8');

    if ($dlugoscTematu < 3 || $dlugoscTematu > 120) {
        $bledy[] = 'Temat musi mieć od 3 do 120 znaków.';
    }

    $dlugoscTresci = mb_strlen($dane['tresc'], 'UTF-8');

    if ($dlugoscTresci < 10 || $dlugoscTresci > 2000) {
        $bledy[] = 'Treść wiadomości musi mieć od 10 do 2000 znaków.';
    }

    return [
        'dane' => $dane,
        'bledy' => $bledy,
    ];
}

/**
 * Obsługuje przesłanie formularza kontaktowego.
 *
 * Sprawdza token CSRF, waliduje dane, ogranicza częstotliwość wysyłania
 * i przekazuje wiadomość do skonfigurowanego odbiorcy.
 *
 * @return void
 * @global array $_SESSION Przechowuje token CSRF, limit wysyłania i komunikat.
 * @global array $GLOBALS Przechowuje dane formularza i komunikaty błędów.
 * @side-effects Wysyła wiadomość e-mail i może wykonać przekierowanie HTTP 303.
 */
function ObsluzKontakt(): void
{
    global $MAIL_TO, $MAIL_TO_NAME;

    if (!isset($_SESSION['csrf_contact'])) {
        $_SESSION['csrf_contact'] = bin2hex(random_bytes(32));
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    if (
        !isset($_POST['csrf_contact']) ||
        !is_string($_POST['csrf_contact']) ||
        !isset($_SESSION['csrf_contact']) ||
        !hash_equals($_SESSION['csrf_contact'], $_POST['csrf_contact'])
    ) {
        http_response_code(403);
        $GLOBALS['kontaktBlad'] = 'Nieprawidłowy token bezpieczeństwa.';

        return;
    }

    $wynikWalidacji = WalidujDaneKontaktu([
        'email' => $_POST['email'] ?? null,
        'temat' => $_POST['temat'] ?? null,
        'tresc' => $_POST['tresc'] ?? null,
    ]);

    $dane = $wynikWalidacji['dane'];
    $bledy = $wynikWalidacji['bledy'];

    $GLOBALS['kontaktDane'] = $dane;

    if ($bledy !== []) {
        http_response_code(400);
        $GLOBALS['kontaktBlad'] = implode(' ', $bledy);

        return;
    }

    if (
        isset($_SESSION['kontakt_ostatnia_proba']) &&
        time() - $_SESSION['kontakt_ostatnia_proba'] < 30
    ) {
        http_response_code(429);
        $GLOBALS['kontaktBlad'] = 'Odczekaj 30 sekund przed wysłaniem kolejnej wiadomości.';

        return;
    }

    $_SESSION['kontakt_ostatnia_proba'] = time();

    $wiadomosc = "Nowa wiadomość z formularza kontaktowego.\n\n";
    $wiadomosc .= "Adres e-mail nadawcy: " . $dane['email'] . "\n";
    $wiadomosc .= "Temat: " . $dane['temat'] . "\n\n";
    $wiadomosc .= "Treść wiadomości:\n" . $dane['tresc'];

    if (!WyslijWiadomosc(
        $MAIL_TO,
        $MAIL_TO_NAME,
        'Nowa wiadomość z formularza kontaktowego',
        $wiadomosc,
        $dane['email']
    )) {
        http_response_code(503);
        $GLOBALS['kontaktBlad'] = 'Nie udało się wysłać wiadomości. Spróbuj ponownie później.';

        return;
    }

    $_SESSION['kontakt_flash'] = 'Wiadomość została wysłana. Dziękujemy za kontakt.';

    header('Location: index.php?idp=kontakt', true, 303);
    exit;
}

function PokazKontakt(): void
{
    if (!isset($_SESSION['csrf_contact'])) {
        $_SESSION['csrf_contact'] = bin2hex(random_bytes(32));
    }

    $dane = $GLOBALS['kontaktDane'] ?? [
        'email' => '',
        'temat' => '',
        'tresc' => '',
    ];

    $blad = $GLOBALS['kontaktBlad'] ?? null;

    if (isset($_SESSION['kontakt_flash'])) {
        echo '<p role="status">' .
            htmlspecialchars($_SESSION['kontakt_flash'], ENT_QUOTES, 'UTF-8') .
            '</p>';

        unset($_SESSION['kontakt_flash']);
    }

    if ($blad !== null) {
        echo '<p role="alert">' .
            htmlspecialchars($blad, ENT_QUOTES, 'UTF-8') .
            '</p>';
    }
    ?>

    <section>
        <h2>Kontakt</h2>

        <p>
            Masz pytania dotyczące naszych produktów?
            Wypełnij formularz kontaktowy.
        </p>

        <form action="index.php?idp=kontakt" method="POST">
            <input
                type="hidden"
                name="csrf_contact"
                value="<?= htmlspecialchars($_SESSION['csrf_contact'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="email">Adres e-mail:</label>
            <input
                type="email"
                id="email"
                name="email"
                maxlength="254"
                required
                value="<?= htmlspecialchars($dane['email'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="temat">Temat wiadomości:</label>
            <input
                type="text"
                id="temat"
                name="temat"
                minlength="3"
                maxlength="120"
                required
                value="<?= htmlspecialchars($dane['temat'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="tresc">Treść wiadomości:</label>
            <textarea
                id="tresc"
                name="tresc"
                minlength="10"
                maxlength="2000"
                required
            ><?= htmlspecialchars($dane['tresc'], ENT_QUOTES, 'UTF-8') ?></textarea>

            <button type="submit">Wyślij wiadomość</button>
        </form>
    </section>

    <?php
}

/**
 * Obsługuje żądanie wysłania linku do resetowania hasła.
 *
 * Sprawdza adres e-mail, generuje token resetujący, zapisuje jego skrót
 * w bazie danych i wysyła link na adres administratora.
 *
 * @return void
 * @global array $_SESSION Przechowuje token CSRF, limit prób i komunikat.
 * @side-effects Zapisuje dane resetowania w bazie, wysyła wiadomość e-mail i przekierowuje HTTP 303.
 */
function PrzypomnijHaslo(): void
{
    global $APP_BASE_URL;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    if (
        !isset($_POST['csrf_reset_request']) ||
        !is_string($_POST['csrf_reset_request']) ||
        !isset($_SESSION['csrf_reset_request']) ||
        !hash_equals($_SESSION['csrf_reset_request'], $_POST['csrf_reset_request'])
    ) {
        http_response_code(403);
        $GLOBALS['resetBlad'] = 'Nieprawidłowy token bezpieczeństwa.';

        return;
    }

    $email = $_POST['email'] ?? null;

    if (!is_string($email)) {
        http_response_code(400);
        $GLOBALS['resetBlad'] = 'Nieprawidłowy adres e-mail.';

        return;
    }

    $email = trim($email);

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        http_response_code(400);
        $GLOBALS['resetBlad'] = 'Podaj prawidłowy adres e-mail.';
        $GLOBALS['resetEmail'] = $email;

        return;
    }

    if (
        isset($_SESSION['reset_ostatnia_proba']) &&
        time() - $_SESSION['reset_ostatnia_proba'] < 30
    ) {
        http_response_code(429);
        $GLOBALS['resetBlad'] = 'Odczekaj 30 sekund przed kolejną próbą.';
        $GLOBALS['resetEmail'] = $email;

        return;
    }

    $_SESSION['reset_ostatnia_proba'] = time();

    try {
        require_once __DIR__ . '/cfg_auth.php';

        $zapytanie = $pdoAuth->prepare(
            'SELECT id, email
             FROM admin_accounts
             WHERE email = :email
             LIMIT 1'
        );

        $zapytanie->execute(['email' => $email]);
        $konto = $zapytanie->fetch(PDO::FETCH_ASSOC);

        if ($konto !== false) {
            $token = bin2hex(random_bytes(32));
            $hashTokena = hash('sha256', $token);

            $aktualizacja = $pdoAuth->prepare(
                'UPDATE admin_accounts
                 SET reset_token_hash = :token_hash,
                     reset_expires_at = DATE_ADD(UTC_TIMESTAMP(), INTERVAL 15 MINUTE)
                 WHERE id = :id'
            );

            $aktualizacja->execute([
                'token_hash' => $hashTokena,
                'id' => $konto['id'],
            ]);

            $link = rtrim($APP_BASE_URL, '/') .
                '/reset_hasla.php?token=' . urlencode($token);

            $tresc = "Otrzymaliśmy prośbę o zmianę hasła administratora.\n\n";
            $tresc .= "Aby ustawić nowe hasło, otwórz poniższy link:\n";
            $tresc .= $link . "\n\n";
            $tresc .= "Link jest ważny przez 15 minut i może zostać użyty tylko raz.\n";
            $tresc .= "Jeśli nie wysyłano prośby o zmianę hasła, zignoruj tę wiadomość.";

            if (!WyslijWiadomosc(
                $konto['email'],
                'Administrator',
                'Reset hasła administratora',
                $tresc
            )) {
                error_log('Nie udało się wysłać wiadomości resetującej hasło.');
            }
        }
    } catch (Throwable $e) {
        error_log('Błąd obsługi żądania resetu hasła: ' . $e->getMessage());
    }

    $_SESSION['reset_request_flash'] =
        'Jeśli adres należy do konta, sprawdź skrzynkę.';

    header('Location: reset_hasla.php?status=sent', true, 303);
    exit;
}

/**
 * Ustawia nowe hasło administratora na podstawie ważnego tokenu resetującego.
 *
 * Sprawdza token CSRF, poprawność danych i ważność tokenu resetującego.
 * Aktualizuje hasło, unieważnia token i zwiększa wersję sesji administratora.
 *
 * @return bool Informacja o powodzeniu zmiany hasła.
 * @global array $_SESSION Przechowuje token CSRF i komunikat o wyniku.
 * @global array $GLOBALS Przechowuje komunikat o błędzie.
 * @side-effects Aktualizuje konto administratora w bazie danych i unieważnia wcześniejsze sesje.
 */
function ZmienHasloAdministratora(): bool
{
    if (
        !isset($_POST['csrf_reset_password']) ||
        !is_string($_POST['csrf_reset_password']) ||
        !isset($_SESSION['csrf_reset_password']) ||
        !hash_equals($_SESSION['csrf_reset_password'], $_POST['csrf_reset_password'])
    ) {
        http_response_code(403);
        $GLOBALS['resetHasloBlad'] = 'Nieprawidłowy token bezpieczeństwa.';

        return false;
    }

    $token = $_POST['token'] ?? null;
    $haslo = $_POST['haslo'] ?? null;
    $powtorzenieHasla = $_POST['powtorzenie_hasla'] ?? null;

    if (
        !is_string($token) ||
        !preg_match('/\A[a-f0-9]{64}\z/', $token)
    ) {
        http_response_code(400);
        $GLOBALS['resetHasloBlad'] = 'Link resetujący jest nieprawidłowy lub wygasł.';

        return false;
    }

    if (
        !is_string($haslo) ||
        !is_string($powtorzenieHasla)
    ) {
        http_response_code(400);
        $GLOBALS['resetHasloBlad'] = 'Nieprawidłowe dane formularza.';

        return false;
    }

    if ($haslo !== $powtorzenieHasla) {
        http_response_code(400);
        $GLOBALS['resetHasloBlad'] = 'Podane hasła nie są identyczne.';

        return false;
    }

    if (
        mb_strlen($haslo, 'UTF-8') < 12 ||
        strlen($haslo) > 72
    ) {
        http_response_code(400);
        $GLOBALS['resetHasloBlad'] = 'Hasło musi mieć co najmniej 12 znaków i maksymalnie 72 bajty.';

        return false;
    }

    try {
        require_once __DIR__ . '/cfg_auth.php';

        $hashHasla = password_hash($haslo, PASSWORD_DEFAULT);

        if ($hashHasla === false) {
            throw new RuntimeException('Nie udało się utworzyć skrótu hasła.');
        }

        $aktualizacja = $pdoAuth->prepare(
            'UPDATE admin_accounts
             SET password_hash = :password_hash,
                 reset_token_hash = NULL,
                 reset_expires_at = NULL,
                 session_version = session_version + 1
             WHERE reset_token_hash = :token_hash
               AND reset_expires_at > UTC_TIMESTAMP()'
        );

        $aktualizacja->execute([
            'password_hash' => $hashHasla,
            'token_hash' => hash('sha256', $token),
        ]);

        if ($aktualizacja->rowCount() !== 1) {
            http_response_code(400);
            $GLOBALS['resetHasloBlad'] = 'Link resetujący jest nieprawidłowy lub wygasł.';

            return false;
        }

        unset($_SESSION['csrf_reset_password']);

        $_SESSION['reset_password_flash'] =
            'Hasło zostało zmienione. Możesz teraz zalogować się nowym hasłem.';

        return true;
    } catch (Throwable $e) {
        error_log('Błąd zmiany hasła administratora: ' . $e->getMessage());
        http_response_code(500);
        $GLOBALS['resetHasloBlad'] = 'Wystąpił błąd serwera. Spróbuj ponownie później.';

        return false;
    }
}
