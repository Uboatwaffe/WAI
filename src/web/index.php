<?php

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

require_once __DIR__ . '/../app/core/Router.php';

// Uruchamiamy routing
$router = new Router();
$galleryData = $router->route();

$page = $galleryData['page'];

// Dane galerii
if ($page === 'home') {
    $images = $galleryData['gallery']['images'];
    $currentPage = $galleryData['gallery']['currentPage'];
    $totalPages = $galleryData['gallery']['totalPages'];
}

// Komunikaty uploadu
$message = $_SESSION['upload_message'] ?? '';
$messageType = $_SESSION['upload_message_type'] ?? '';

unset($_SESSION['upload_message']);
unset($_SESSION['upload_message_type']);

// Komunikaty rejestracji
$registerMessage = $_SESSION['register_message'] ?? '';
$registerMessageType = $_SESSION['register_message_type'] ?? '';

unset($_SESSION['register_message']);
unset($_SESSION['register_message_type']);

// Komunikaty logowania
$loginMessage = $_SESSION['login_message'] ?? '';
$loginMessageType = $_SESSION['login_message_type'] ?? '';

unset($_SESSION['login_message']);
unset($_SESSION['login_message_type']);

$loggedUser = $_SESSION['user'] ?? null;
?>


<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="something">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>WAI</title>

</head>
<body>

    <div id="contents">
        <header>
            <h1 class="centered">
                Projekt WAI
            </h1>
        </header>

        <nav>
            <a href="index.php">
                <div class="item">
                    <h2 class="centered2">Strona główna</h2>
                </div>
            </a>

            <?php if ($loggedUser === null): ?>

                <a href="index.php?page=register">
                    <div class="item">
                        <h2 class="centered2">Rejestracja</h2>
                    </div>
                </a>

                <a href="index.php?page=login">
                    <div class="item">
                        <h2 class="centered2">Logowanie</h2>
                    </div>
                </a>

            <?php else: ?>

                <div class="item">
                    <img
                            src="user_min/<?= htmlspecialchars($loggedUser['profileThumbnail']) ?>"
                            alt="Zdjęcie profilowe"
                            class="profile-thumbnail"
                    >

                    <h2 class="centered2">
                        Witaj, <?= htmlspecialchars($loggedUser['username']) ?>!
                    </h2>
                </div>

                <a href="index.php?page=logout">
                    <div class="item">
                        <h2 class="centered2">Wyloguj</h2>
                    </div>
                </a>

            <?php endif; ?>
        </nav>


        <main>

            <?php if ($page === 'register'): ?>

                <?php require_once __DIR__ . '/../app/views/register.php'; ?>

            <?php elseif ($page === 'login'): ?>

                <?php require_once __DIR__ . '/../app/views/login.php'; ?>

            <?php else: ?>

                <br>

                <?php if ($loggedUser !== null): ?>

                    <h3>
                        Formularz
                    </h3>

                    <!-- tutaj pozostaje cały Twój formularz uploadu -->

                    <?php if ($message !== ''): ?>
                        <p class="<?= htmlspecialchars($messageType) ?>">
                            <?= htmlspecialchars($message) ?>
                        </p>
                    <?php endif; ?>

                    <hr>

                    <form id="form" method="POST" enctype="multipart/form-data">
                        <label for="title">Tytuł zdjęcia:</label><br>
                        <input type="text" id="title" name="title" required>

                        <br>
                        <br>

                        <label for="author">Autor zdjęcia:</label><br>
                        <input type="text" id="author" name="author" required>

                        <br>
                        <br>

                        <label for="file">Plik:</label><br>
                        <input type="file" id="file" name="photo" required>

                        <br>
                        <br>

                        <button type="reset">Reset</button>
                        <button type="submit">Wyślij</button>

                    </form>
                <?php endif; ?>

                <hr>

                <?php require_once __DIR__ . '/../app/views/gallery.php'; ?>

            <?php endif; ?>

        </main>

        <footer>
            <h3 class="centered2">To jest stopka, tutaj kończy się strona</h3>
        </footer>
    </div>



    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>

    </body>
</html>