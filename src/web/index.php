<?php

session_start();

require_once __DIR__ . '/../app/controller/UploadController.php';
require_once __DIR__ . '/../app/controller/GalleryController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new UploadController();
    $controller->index();

    header('Location: index.php');
    exit;
}

$message = $_SESSION['upload_message'] ?? '';
$messageType = $_SESSION['upload_message_type'] ?? '';

unset($_SESSION['upload_message']);
unset($_SESSION['upload_message_type']);

$galleryController = new GalleryController();
$galleryData = $galleryController->index();

$images = $galleryData['images'];
$currentPage = $galleryData['currentPage'];
$totalPages = $galleryData['totalPages'];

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

            <div class="pagination">

                <?php if ($currentPage > 1): ?>
                    <a class="pageChange" href="?page=<?= $currentPage - 1 ?>">
                        Poprzednia
                    </a>
                <?php endif; ?>

                <span>
                    Strona <?= $currentPage ?> z <?= $totalPages ?>
                </span>

                <?php if ($currentPage < $totalPages): ?>
                    <a class="pageChange" href="?page=<?= $currentPage + 1 ?>">
                        Następna
                    </a>
                <?php endif; ?>

            </div>

            <section>
                <h2>Galeria zdjęć</h2>

                <div class="gallery">
                    <?php foreach ($images as $image): ?>
                        <img
                                src="images_min/<?= htmlspecialchars($image) ?>"
                                alt="Zdjęcie z galerii"
                        >
                    <?php endforeach; ?>
                </div>
            </section>


        </main>

        <footer>
            <h3 class="centered2">To jest stopka, tutaj kończy się strona</h3>
        </footer>
    </div>



    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>

    </body>
</html>