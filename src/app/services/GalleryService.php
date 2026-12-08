<?php

class GalleryService
{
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

        // Obliczamy, od którego zdjęcia zacząć
        $offset = ($page - 1) * $perPage;

        // Pobieramy zdjęcia dla wybranej strony
        return array_slice($images, $offset, $perPage);
    }

    public function getTotalPages(
        string $directory,
        int $perPage
    ): int {
        $images = $this->getImages($directory);

        return (int) ceil(count($images) / $perPage);
    }
}
