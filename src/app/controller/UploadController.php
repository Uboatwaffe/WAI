<?php

require_once __DIR__ . '/../services/UploadService.php';
require_once __DIR__ . '/../services/ThumbnailService.php';
require_once __DIR__ . '/../services/PhotoService.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../repo/PhotoRepository.php';

class UploadController
{
    private UploadService $uploadService;
    private ThumbnailService $thumbnailService;
    private PhotoService $photoService;

    public function __construct()
    {
        $this->uploadService = new UploadService();
        $this->thumbnailService = new ThumbnailService();
        $database = new Database();
        $photoRepository = new PhotoRepository($database);
        $this->photoService = new PhotoService($photoRepository);
    }

    public function index(): void
    {
        $message = '';
        $messageType = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                if (!isset($_FILES['photo'])) {
                    throw new RuntimeException('Nie wybrano pliku.');
                }

                // Katalog na oryginalne zdjęcia
                $destinationDirectory = dirname(__DIR__, 3) . '/images';

                // Zapisanie oryginalnego zdjęcia
                $fileName = $this->uploadService->upload(
                    $_FILES['photo'],
                    $destinationDirectory
                );

                // Ścieżka do zapisanego oryginału
                $sourcePath = $destinationDirectory
                    . DIRECTORY_SEPARATOR . $fileName;

                // Katalog na miniatury
                $thumbnailDirectory = dirname(__DIR__, 2)
                    . '/web/images_min';

                // Wygenerowanie miniatury
                $thumbnailName = $this->thumbnailService->createThumbnail(
                    $sourcePath,
                    $thumbnailDirectory,
                    200,
                    125
                );

                $fileInfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeType = $fileInfo->file($sourcePath);

                if ($mimeType === false) {
                    throw new RuntimeException('Nie udało się odczytać typu pliku.');
                }

                $photoService = new PhotoService();

                $this->photoService->savePhoto(
                    $fileName,
                    $thumbnailName,
                    $mimeType,
                    trim($_POST['title'] ?? ''),
                    trim($_POST['author'] ?? '')
                );

                $message = 'Zdjęcie i miniatura zostały zapisane pomyślnie.';
                $messageType = 'success';

            } catch (RuntimeException $exception) {
                $message = $exception->getMessage();
                $messageType = 'error';
            }
        }

        $_SESSION['upload_message'] = $message;
        $_SESSION['upload_message_type'] = $messageType;
    }
}
