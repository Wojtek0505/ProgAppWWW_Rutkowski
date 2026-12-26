
<?php

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();

require_once __DIR__ . '/cfg_admin.php';
require_once __DIR__ . '/../cfg_auth.php';
require_once __DIR__ . '/purifier.php';

$komunikat = '';
$typKomunikatu = 'blad';
$kodOdpowiedzi = 200;
$edytowanaPodstrona = null;

function h($wartosc): string
{
    return htmlspecialchars((string) $wartosc, ENT_QUOTES, 'UTF-8');
}

function PobierzId($wartosc): int
{
    if (!is_string($wartosc) && !is_int($wartosc)) {
        throw new InvalidArgumentException('Nieprawidłowy identyfikator podstrony.');
    }

    $id = filter_var($wartosc, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);

    if ($id === false) {
        throw new InvalidArgumentException('Nieprawidłowy identyfikator podstrony.');
    }

    return $id;
}

function PobierzPodstrone(PDO $pdo_admin, int $id): ?array
{
    $zapytanie = $pdo_admin->prepare(
        'SELECT id, alias, page_title, page_content, status FROM page_list WHERE id = :id'
    );

    $zapytanie->execute(['id' => $id]);

    $wynik = $zapytanie->fetch(PDO::FETCH_ASSOC);

    return $wynik ?: null;
}

function ListaPodstron(PDO $pdo_admin): void
{
    try {
        $zapytanie = $pdo_admin->query(
            'SELECT id, alias, page_title, status FROM page_list ORDER BY id'
        );

        echo '<h2>Lista podstron</h2>';
        echo '<table border="1" cellpadding="8">';
        echo '<thead><tr>';
        echo '<th>ID</th>';
        echo '<th>Alias</th>';
        echo '<th>Tytuł</th>';
        echo '<th>Status</th>';
        echo '<th>Akcje</th>';
        echo '</tr></thead><tbody>';

        $znaleziono = false;

        while ($wiersz = $zapytanie->fetch(PDO::FETCH_ASSOC)) {
            $znaleziono = true;
            $id = (int) $wiersz['id'];

            echo '<tr>';
            echo '<td>' . h($id) . '</td>';
            echo '<td>' . h($wiersz['alias']) . '</td>';
            echo '<td>' . h($wiersz['page_title']) . '</td>';
            echo '<td>' . ((int) $wiersz['status'] === 1 ? 'Opublikowana' : 'Szkic') . '</td>';
            echo '<td>';
            echo '<a href="admin.php?edytuj=' . $id . '">Edytuj</a>';

            if ($wiersz['alias'] !== 'glowna') {
                echo ' | ';
                echo '<form method="POST" action="admin.php" style="display:inline">';
                echo '<input type="hidden" name="akcja" value="usun">';
                echo '<input type="hidden" name="id" value="' . $id . '">';
                echo '<input type="hidden" name="csrf_admin" value="' . h($_SESSION['csrf_admin']) . '">';
                echo '<button type="submit">Usuń</button>';
                echo '</form>';
            }

            echo '</td>';
            echo '</tr>';
        }

        if (!$znaleziono) {
            echo '<tr><td colspan="5">Brak podstron w bazie danych.</td></tr>';
        }

        echo '</tbody></table>';
    } catch (PDOException $e) {
        error_log($e->getMessage());
        http_response_code(500);
        exit('Wystąpił błąd podczas pobierania listy podstron.');
    }
}

/*
 * Pobiera wszystkie kategorie jednym zapytaniem SQL.
 */
function PobierzKategorie(PDO $pdo_admin): array
{
    $zapytanie = $pdo_admin->query(
        'SELECT id, matka, nazwa FROM kategorie ORDER BY nazwa, id'
    );

    return $zapytanie->fetchAll(PDO::FETCH_ASSOC);
}

/*
 * Grupuje kategorie według identyfikatora rodzica.
 * Wartość 0 oznacza kategorie główne, których matka wynosi NULL.
 */
function GrupujKategorie(array $kategorie): array
{
    $dzieci = [];

    foreach ($kategorie as $kategoria) {
        $kluczMatki = $kategoria['matka'] === null
            ? 0
            : (int) $kategoria['matka'];

        $dzieci[$kluczMatki][] = $kategoria;
    }

    return $dzieci;
}

/*
 * Rekurencyjnie wyświetla kategorie.
 * Funkcja korzysta wyłącznie z przygotowanej tablicy.
 */
function WyswietlDzieciKategorii(array $dzieci, int $idMatki = 0): void
{
    if (empty($dzieci[$idMatki])) {
        return;
    }

    echo '<ul>';

    foreach ($dzieci[$idMatki] as $kategoria) {
        $id = (int) $kategoria['id'];

        echo '<li>' . h($kategoria['nazwa']);

        WyswietlDzieciKategorii($dzieci, $id);

        echo '</li>';
    }

    echo '</ul>';
}

/*
 * Wyświetla kompletne drzewo kategorii.
 */
function ListaKategorii(PDO $pdo_admin): void
{
    try {
        $kategorie = PobierzKategorie($pdo_admin);

        echo '<h2>Drzewo kategorii</h2>';

        if (empty($kategorie)) {
            echo '<p>Brak kategorii</p>';
            return;
        }

        $dzieci = GrupujKategorie($kategorie);

        WyswietlDzieciKategorii($dzieci);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        http_response_code(500);
        exit('Wystąpił błąd podczas pobierania kategorii.');
    }
}

function WalidujTytul($wartosc): string
{
    if (!is_string($wartosc) || !preg_match('//u', $wartosc)) {
        throw new InvalidArgumentException('Nieprawidłowy tytuł.');
    }

    $tytul = trim($wartosc);

    if ($tytul === '' || mb_strlen($tytul, 'UTF-8') > 255) {
        throw new InvalidArgumentException('Tytuł musi mieć od 1 do 255 znaków.');
    }

    return $tytul;
}

function WalidujAlias($wartosc): string
{
    if (
        !is_string($wartosc) ||
        !preg_match('/\A[a-z0-9-]{1,20}\z/', $wartosc)
    ) {
        throw new InvalidArgumentException(
            'Alias może zawierać wyłącznie małe litery, cyfry i myślniki. Maksymalnie 20 znaków.'
        );
    }

    return $wartosc;
}

function WalidujStatus(array $dane): int
{
    if (!array_key_exists('status', $dane)) {
        return 0;
    }

    if (!is_string($dane['status']) || $dane['status'] !== '1') {
        throw new InvalidArgumentException('Nieprawidłowa wartość statusu.');
    }

    return 1;
}

function WalidujTresc($wartosc, HTMLPurifier $purifier): string
{
    if (!is_string($wartosc) || !preg_match('//u', $wartosc)) {
        throw new InvalidArgumentException('Treść musi być prawidłowym tekstem UTF-8.');
    }

    if (strlen($wartosc) > 60000) {
        throw new InvalidArgumentException('Treść nie może przekraczać 60000 bajtów.');
    }

    $oczyszczonaTresc = $purifier->purify($wartosc);

    if (trim($oczyszczonaTresc) === '') {
        throw new InvalidArgumentException('Treść podstrony nie może być pusta.');
    }

    if (strlen($oczyszczonaTresc) > 60000) {
        throw new InvalidArgumentException('Oczyszczona treść przekracza limit 60000 bajtów.');
    }

    return $oczyszczonaTresc;
}

function Przekieruj(string $komunikat): void
{
    $_SESSION['komunikat_admin'] = $komunikat;
    header('Location: admin.php', true, 303);
    exit;
}

function AdminSesjaAktywna(PDO $pdoAuth): bool
{
    if (
        !isset($_SESSION['admin_zalogowany']) ||
        !isset($_SESSION['admin_id']) ||
        !isset($_SESSION['admin_session_version'])
    ) {
        return false;
    }

    try {
        $zapytanie = $pdoAuth->prepare(
            'SELECT session_version
             FROM admin_accounts
             WHERE id = :id
             LIMIT 1'
        );

        $zapytanie->execute([
            'id' => $_SESSION['admin_id']
        ]);

        $konto = $zapytanie->fetch(PDO::FETCH_ASSOC);

        if (
            $konto !== false &&
            (int) $konto['session_version'] === (int) $_SESSION['admin_session_version']
        ) {
            return true;
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        throw new RuntimeException('Nie można zweryfikować sesji administratora.', 500);
    }

    unset(
        $_SESSION['admin_zalogowany'],
        $_SESSION['admin_id'],
        $_SESSION['admin_session_version']
    );

    session_regenerate_id(true);
    $_SESSION['csrf_admin'] = bin2hex(random_bytes(32));

    return false;
}

if (!isset($_SESSION['csrf_admin'])) {
    $_SESSION['csrf_admin'] = bin2hex(random_bytes(32));
}

if (isset($_SESSION['komunikat_admin'])) {
    $komunikat = $_SESSION['komunikat_admin'];
    unset($_SESSION['komunikat_admin']);
    $typKomunikatu = 'sukces';
}

if (isset($_SESSION['reset_password_flash'])) {
    $komunikat = $_SESSION['reset_password_flash'];
    unset($_SESSION['reset_password_flash']);
    $typKomunikatu = 'sukces';
}

/*
 * Obsługa operacji POST.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (
            !isset($_POST['csrf_admin']) ||
            !is_string($_POST['csrf_admin']) ||
            !isset($_SESSION['csrf_admin']) ||
            !hash_equals($_SESSION['csrf_admin'], $_POST['csrf_admin'])
        ) {
            http_response_code(403);
            throw new RuntimeException('Nieprawidłowy token bezpieczeństwa.', 403);
        }

        $akcja = $_POST['akcja'] ?? '';

        if (!is_string($akcja)) {
            throw new InvalidArgumentException('Nieprawidłowa akcja.');
        }

        if ($akcja === 'login') {
            $login = $_POST['login'] ?? '';
            $haslo = $_POST['haslo'] ?? '';

            if (
                !is_string($login) ||
                !is_string($haslo) ||
                $login === '' ||
                $haslo === ''
            ) {
                throw new InvalidArgumentException('Uzupełnij login i hasło.');
            }

            $zapytanie = $pdoAuth->prepare(
                'SELECT id, password_hash, session_version
                 FROM admin_accounts
                 WHERE login = :login
                 LIMIT 1'
            );

            $zapytanie->execute(['login' => $login]);
            $konto = $zapytanie->fetch(PDO::FETCH_ASSOC);

            if (
                $konto !== false &&
                password_verify($haslo, $konto['password_hash'])
            ) {
                session_regenerate_id(true);

                $_SESSION['admin_zalogowany'] = true;
                $_SESSION['admin_id'] = (int) $konto['id'];
                $_SESSION['admin_session_version'] = (int) $konto['session_version'];
                $_SESSION['csrf_admin'] = bin2hex(random_bytes(32));

                Przekieruj('Zalogowano pomyślnie.');
            }

            throw new RuntimeException('Nieprawidłowy login lub hasło.');
        }

        if ($akcja === 'logout') {
            if (!AdminSesjaAktywna($pdoAuth)) {
                throw new RuntimeException('Nie jesteś zalogowany.', 403);
            }

            unset(
                $_SESSION['admin_zalogowany'],
                $_SESSION['admin_id'],
                $_SESSION['admin_session_version'],
                $_SESSION['csrf_admin']
            );

            session_regenerate_id(true);

            Przekieruj('Wylogowano pomyślnie.');
        }

        if (!AdminSesjaAktywna($pdoAuth)) {
            throw new RuntimeException('Brak uprawnień do wykonania tej operacji.', 403);
        }

        if ($akcja === 'dodaj' || $akcja === 'zapisz') {
            $tytul = WalidujTytul($_POST['page_title'] ?? null);
            $alias = WalidujAlias($_POST['alias'] ?? null);
            $tresc = WalidujTresc($_POST['page_content'] ?? null, $purifier);
            $status = WalidujStatus($_POST);

            if ($akcja === 'dodaj') {
                $zapytanie = $pdo_admin->prepare(
                    'INSERT INTO page_list (alias, page_title, page_content, status)
                     VALUES (:alias, :tytul, :tresc, :status)'
                );

                $zapytanie->execute([
                    'alias' => $alias,
                    'tytul' => $tytul,
                    'tresc' => $tresc,
                    'status' => $status
                ]);

                Przekieruj('Podstrona została dodana.');
            }

            $id = PobierzId($_POST['id'] ?? null);
            $istniejaca = PobierzPodstrone($pdo_admin, $id);

            if ($istniejaca === null) {
                throw new RuntimeException('Nie znaleziono podstrony.', 404);
            }

            if ($istniejaca['alias'] === 'glowna' && $status !== 1) {
                throw new RuntimeException('Nie można odpublikować podstrony głównej.', 409);
            }

            $zapytanie = $pdo_admin->prepare(
                'UPDATE page_list
                 SET alias = :alias, page_title = :tytul, page_content = :tresc, status = :status
                 WHERE id = :id'
            );

            $zapytanie->execute([
                'alias' => $alias,
                'tytul' => $tytul,
                'tresc' => $tresc,
                'status' => $status,
                'id' => $id
            ]);

            Przekieruj('Podstrona została zaktualizowana.');
        }

        if ($akcja === 'usun') {
            $id = PobierzId($_POST['id'] ?? null);
            $istniejaca = PobierzPodstrone($pdo_admin, $id);

            if ($istniejaca === null) {
                throw new RuntimeException('Nie znaleziono podstrony.', 404);
            }

            if ($istniejaca['alias'] === 'glowna') {
                throw new RuntimeException('Nie można usunąć strony głównej.', 409);
            }

            $zapytanie = $pdo_admin->prepare(
                'DELETE FROM page_list WHERE id = :id'
            );

            $zapytanie->execute(['id' => $id]);

            Przekieruj('Podstrona została usunięta.');
        }

        throw new InvalidArgumentException('Nieprawidłowa akcja.');
    } catch (InvalidArgumentException $e) {
        http_response_code(400);
        $komunikat = $e->getMessage();
    } catch (RuntimeException $e) {
        $kod = $e->getCode();

        if (in_array($kod, [403, 404, 409, 500], true)) {
            http_response_code($kod);
        }

        $komunikat = $e->getMessage();
    } catch (PDOException $e) {
        error_log($e->getMessage());

        if ($e->getCode() === '23000') {
            http_response_code(409);
            $komunikat = 'Podany alias jest już zajęty.';
        } else {
            http_response_code(500);
            $komunikat = 'Wystąpił błąd podczas wykonywania operacji na bazie danych.';
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        http_response_code(500);
        $komunikat = 'Wystąpił nieoczekiwany błąd.';
    }
}

/*
 * Wybór widoku panelu.
 */
$widok = $_GET['widok'] ?? 'podstrony';

if (!is_string($widok) || !in_array($widok, ['podstrony', 'kategorie'], true)) {
    http_response_code(400);
    $komunikat = 'Nieprawidłowy widok panelu.';
    $widok = 'podstrony';
}

/*
 * Pobieranie podstrony do edycji.
 * Edycja jest dostępna wyłącznie w widoku podstron.
 */
if (
    $_SERVER['REQUEST_METHOD'] === 'GET' &&
    $widok === 'podstrony' &&
    AdminSesjaAktywna($pdoAuth) &&
    isset($_GET['edytuj'])
) {
    try {
        $id = PobierzId($_GET['edytuj']);
        $edytowanaPodstrona = PobierzPodstrone($pdo_admin, $id);

        if ($edytowanaPodstrona === null) {
            http_response_code(404);
            $komunikat = 'Nie znaleziono podstrony.';
        }
    } catch (InvalidArgumentException $e) {
        http_response_code(400);
        $komunikat = $e->getMessage();
    } catch (PDOException $e) {
        error_log($e->getMessage());
        http_response_code(500);
        $komunikat = 'Wystąpił błąd podczas pobierania podstrony.';
    }
}

?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel administracyjny CMS</title>
</head>
<body>

    <h1>Panel administracyjny CMS</h1>

    <?php if ($komunikat !== ''): ?>
        <p role="<?= $typKomunikatu === 'sukces' ? 'status' : 'alert' ?>">
            <?= h($komunikat) ?>
        </p>
    <?php endif; ?>

    <?php if (AdminSesjaAktywna($pdoAuth)): ?>

        <h2>Witaj w panelu administracyjnym!</h2>
        <p>Jesteś zalogowany jako administrator.</p>

        <nav>
            <a href="admin.php">Lista podstron</a>
            |
            <a href="admin.php?widok=kategorie">Kategorie</a>
        </nav>

        <?php if ($widok === 'kategorie'): ?>

            <?php ListaKategorii($pdo_admin); ?>

        <?php else: ?>

            <?php ListaPodstron($pdo_admin); ?>

            <h2><?= $edytowanaPodstrona === null ? 'Dodaj podstronę' : 'Edytuj podstronę' ?></h2>

            <form method="POST" action="admin.php">
                <input
                    type="hidden"
                    name="akcja"
                    value="<?= $edytowanaPodstrona === null ? 'dodaj' : 'zapisz' ?>"
                >

                <?php if ($edytowanaPodstrona !== null): ?>
                    <input type="hidden" name="id" value="<?= h($edytowanaPodstrona['id']) ?>">
                <?php endif; ?>

                <input type="hidden" name="csrf_admin" value="<?= h($_SESSION['csrf_admin']) ?>">

                <p>
                    <label for="alias">Alias:</label><br>
                    <input
                        type="text"
                        id="alias"
                        name="alias"
                        maxlength="20"
                        pattern="[a-z0-9-]{1,20}"
                        required
                        value="<?= h($edytowanaPodstrona['alias'] ?? '') ?>"
                    >
                </p>

                <p>
                    <label for="page_title">Tytuł:</label><br>
                    <input
                        type="text"
                        id="page_title"
                        name="page_title"
                        maxlength="255"
                        required
                        value="<?= h($edytowanaPodstrona['page_title'] ?? '') ?>"
                    >
                </p>

                <p>
                    <label for="page_content">Treść HTML:</label><br>
                    <textarea
                        id="page_content"
                        name="page_content"
                        rows="15"
                        cols="80"
                        maxlength="60000"
                        required
                    ><?= h($edytowanaPodstrona['page_content'] ?? '') ?></textarea>
                </p>

                <p>
                    <?php if (($edytowanaPodstrona['alias'] ?? '') === 'glowna'): ?>
                        <input type="hidden" name="status" value="1">
                        <input type="checkbox" checked disabled>
                        <label>Opublikowana (strona główna musi pozostać opublikowana)</label>
                    <?php else: ?>
                        <input
                            type="checkbox"
                            id="status"
                            name="status"
                            value="1"
                            <?= $edytowanaPodstrona === null || (int) $edytowanaPodstrona['status'] === 1 ? 'checked' : '' ?>
                        >
                        <label for="status">Opublikowana</label>
                    <?php endif; ?>
                </p>

                <button type="submit">
                    <?= $edytowanaPodstrona === null ? 'Dodaj podstronę' : 'Zapisz zmiany' ?>
                </button>

                <?php if ($edytowanaPodstrona !== null): ?>
                    <a href="admin.php">Anuluj edycję</a>
                <?php endif; ?>
            </form>

        <?php endif; ?>

        <form method="POST" action="admin.php">
            <input type="hidden" name="akcja" value="logout">
            <input type="hidden" name="csrf_admin" value="<?= h($_SESSION['csrf_admin']) ?>">
            <button type="submit">Wyloguj się</button>
        </form>

    <?php else: ?>

        <h2>Logowanie</h2>

        <form method="POST" action="admin.php">
            <input type="hidden" name="akcja" value="login">
            <input type="hidden" name="csrf_admin" value="<?= h($_SESSION['csrf_admin']) ?>">

            <p>
                <label for="login">Login:</label><br>
                <input type="text" id="login" name="login" required>
            </p>

            <p>
                <label for="haslo">Hasło:</label><br>
                <input type="password" id="haslo" name="haslo" required>
            </p>

            <button type="submit">Zaloguj się</button>
        </form>

        <p>
            <a href="../reset_hasla.php">Nie pamiętam hasła</a>
        </p>

    <?php endif; ?>

    <p><a href="../index.php">Wróć na stronę główną</a></p>

</body>
</html>
