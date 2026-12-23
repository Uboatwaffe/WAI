<?php

require_once __DIR__ . '/../repo/PhotoRepository.php';
require_once __DIR__ . '/../config/Database.php';

class GalleryService
{
    private PhotoRepository $photoRepository;

    public function __construct()
    {
        $database = new Database();

        $this->photoRepository = new PhotoRepository($database);
    }

    public function getImages(string $directory): array
    {
        if (!is_dir($directory)) {
            return [];
        }

        $files = scandir($directory);

        $images = [];

        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }

            $extension = strtolower(
                pathinfo($file, PATHINFO_EXTENSION)
            );

            if ($extension === 'webp') {
                $images[] = $file;
            }
        }

        return $images;
    }


    public function getImagesPage(
        string $directory,
        int $page,
        int $perPage
    ): array {
        $images = $this->getImages($directory);

        // Pobieramy metadane zdjęć z MongoDB
        $photos = $this->photoRepository->getAll();

        // Tworzymy mapę metadanych według nazwy miniatury
        $photoData = [];

        foreach ($photos as $photo) {
            $photoData[$photo['thumbnailName']] = [
                'title' => $photo['title'] ?? 'Bez tytułu',
                'author' => $photo['author'] ?? 'Nieznany autor'
            ];
        }

        // Obliczamy początek strony
        $offset = ($page - 1) * $perPage;

        // Pobieramy miniatury dla wybranej strony
        $imagesOnPage = array_slice($images, $offset, $perPage);

        $result = [];

        foreach ($imagesOnPage as $image) {
            $result[] = [
                'thumbnailName' => $image,
                'title' => $photoData[$image]['title'] ?? 'Bez tytułu',
                'author' => $photoData[$image]['author'] ?? 'Nieznany autor'
            ];
        }

        return $result;
    }


    public function getTotalPages(
        string $directory,
        int $perPage
    ): int {
        $images = $this->getImages($directory);

        return (int) ceil(count($images) / $perPage);
    }
}
