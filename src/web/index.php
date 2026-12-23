<?php

session_start();

require_once __DIR__ . '/../app/core/Router.php';

// Uruchamiamy routing
$router = new Router();
$galleryData = $router->route();

// Pobieramy dane galerii
$images = $galleryData['images'];
$currentPage = $galleryData['currentPage'];
$totalPages = $galleryData['totalPages'];

// Pobieramy komunikaty z sesji
$message = $_SESSION['upload_message'] ?? '';
$messageType = $_SESSION['upload_message_type'] ?? '';

// Usuwamy komunikaty po ich odczytaniu
unset($_SESSION['upload_message']);
unset($_SESSION['upload_message_type']);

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
            <a href="#">
                <div class="item">
                    <h2 class="centered2">
                        Strona główna
                    </h2>
                </div>
            </a>
        </nav>


        <main>


            <br>

            <h3>
                Formularz
            </h3>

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

            <hr>

            <?php require_once __DIR__ . '/../app/views/gallery.php'; ?>


        </main>

        <footer>
            <h3 class="centered2">To jest stopka, tutaj kończy się strona</h3>
        </footer>
    </div>



    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>

    </body>
</html>