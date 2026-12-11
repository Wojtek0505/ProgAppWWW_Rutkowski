<?php

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();

header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');

require_once __DIR__ . '/contact.php';

$blad = null;
$email = '';
$token = null;
$tryb = 'request';

if (!isset($_SESSION['csrf_reset_request'])) {
    $_SESSION['csrf_reset_request'] = bin2hex(random_bytes(32));
}

if (isset($_GET['token'])) {
    $tryb = 'password';
    $token = $_GET['token'];

    if (
        !is_string($token) ||
        !preg_match('/\A[a-f0-9]{64}\z/', $token)
    ) {
        http_response_code(400);
        $blad = 'Link resetujący jest nieprawidłowy lub wygasł.';
    } else {
        try {
            require_once __DIR__ . '/cfg_auth.php';

            $zapytanie = $pdoAuth->prepare(
                'SELECT id
                 FROM admin_accounts
                 WHERE reset_token_hash = :token_hash
                   AND reset_expires_at > UTC_TIMESTAMP()
                 LIMIT 1'
            );

            $zapytanie->execute([
                'token_hash' => hash('sha256', $token),
            ]);

            if ($zapytanie->fetch(PDO::FETCH_ASSOC) === false) {
                http_response_code(400);
                $blad = 'Link resetujący jest nieprawidłowy lub wygasł.';
                $token = null;
            }
        } catch (Throwable $e) {
            error_log('Błąd weryfikacji linku resetującego: ' . $e->getMessage());
            http_response_code(500);
            $blad = 'Wystąpił błąd serwera. Spróbuj ponownie później.';
            $token = null;
        }
    }

    if (!isset($_SESSION['csrf_reset_password'])) {
        $_SESSION['csrf_reset_password'] = bin2hex(random_bytes(32));
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $akcja = $_POST['akcja'] ?? null;

    if (!is_string($akcja)) {
        http_response_code(400);
        $blad = 'Nieprawidłowe żądanie.';
    } elseif ($akcja === 'request') {
        PrzypomnijHaslo();

        $blad = $GLOBALS['resetBlad'] ?? null;
        $email = $GLOBALS['resetEmail'] ?? '';
    } elseif ($akcja === 'password') {
        $tryb = 'password';
        $token = $_POST['token'] ?? null;

        if (ZmienHasloAdministratora()) {
            header('Location: admin/admin.php', true, 303);
            exit;
        }

        $blad = $GLOBALS['resetHasloBlad'] ?? 'Nie udało się zmienić hasła.';
    } else {
        http_response_code(400);
        $blad = 'Nieprawidłowa akcja.';
    }
}

?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset hasła administratora</title>
</head>
<body>

    <h1>Reset hasła administratora</h1>

    <?php if ($blad !== null): ?>
        <p role="alert">
            <?= htmlspecialchars($blad, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <?php if (
        $_SERVER['REQUEST_METHOD'] === 'GET' &&
        isset($_GET['status']) &&
        $_GET['status'] === 'sent' &&
        isset($_SESSION['reset_request_flash'])
    ): ?>

        <p role="status">
            <?= htmlspecialchars($_SESSION['reset_request_flash'], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <?php unset($_SESSION['reset_request_flash']); ?>

    <?php endif; ?>

    <?php if ($tryb === 'request'): ?>

        <h2>Nie pamiętam hasła</h2>

        <p>
            Podaj adres e-mail przypisany do konta administratora.
            Jeśli adres należy do konta, otrzymasz wiadomość z linkiem
            umożliwiającym ustawienie nowego hasła.
        </p>

        <form method="POST" action="reset_hasla.php">
            <input type="hidden" name="akcja" value="request">

            <input
                type="hidden"
                name="csrf_reset_request"
                value="<?= htmlspecialchars($_SESSION['csrf_reset_request'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <p>
                <label for="email">Adres e-mail:</label><br>
                <input
                    type="email"
                    id="email"
                    name="email"
                    maxlength="254"
                    required
                    value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                >
            </p>

            <button type="submit">Wyślij link resetujący</button>
        </form>

    <?php elseif ($token !== null): ?>

        <h2>Ustaw nowe hasło</h2>

        <p>
            Hasło musi mieć co najmniej 12 znaków
            i maksymalnie 72 bajty.
        </p>

        <form method="POST" action="reset_hasla.php">
            <input type="hidden" name="akcja" value="password">

            <input
                type="hidden"
                name="token"
                value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>"
            >

            <input
                type="hidden"
                name="csrf_reset_password"
                value="<?= htmlspecialchars($_SESSION['csrf_reset_password'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <p>
                <label for="haslo">Nowe hasło:</label><br>
                <input
                    type="password"
                    id="haslo"
                    name="haslo"
                    minlength="12"
                    required
                    autocomplete="new-password"
                >
            </p>

            <p>
                <label for="powtorzenie_hasla">Powtórz nowe hasło:</label><br>
                <input
                    type="password"
                    id="powtorzenie_hasla"
                    name="powtorzenie_hasla"
                    minlength="12"
                    required
                    autocomplete="new-password"
                >
            </p>

            <button type="submit">Zmień hasło</button>
        </form>

    <?php endif; ?>

    <p>
        <a href="admin/admin.php">Powrót do logowania</a>
    </p>

</body>
</html>
