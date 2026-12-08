<?php

class ThumbnailService
{
    public function createThumbnail(string $sourcePath, string $destinationDirectory, int $width, int $height): string {

        // Sprawdzenie, czy plik istnieje
        if (!file_exists($sourcePath)) {
            throw new RuntimeException('Oryginalne zdjęcie nie istnieje.');
        }

        // Odczytanie informacji o zdjęciu
        $imageInfo = getimagesize($sourcePath);

        if ($imageInfo === false) {
            throw new RuntimeException('Nie można odczytać zdjęcia.');
        }

        // Wczytanie obrazu w zależności od formatu
        switch ($imageInfo['mime']) {
            case 'image/jpeg':
                $sourceImage = imagecreatefromjpeg($sourcePath);
                break;

            case 'image/png':
                $sourceImage = imagecreatefrompng($sourcePath);
                break;

            default:
                throw new RuntimeException('Nieobsługiwany format zdjęcia.');
        }

        // Pobranie oryginalnych wymiarów
        $originalWidth = imagesx($sourceImage);
        $originalHeight = imagesy($sourceImage);

        // Utworzenie pustej miniatury
        $thumbnail = imagecreatetruecolor($width, $height);

        // Zachowanie przezroczystości
        imagealphablending($thumbnail, false);
        imagesavealpha($thumbnail, true);

        // Przeskalowanie obrazu
        imagecopyresampled(
            $thumbnail,
            $sourceImage,
            0, 0, 0, 0,
            $width, $height,
            $originalWidth, $originalHeight
        );

        // Utworzenie katalogu docelowego
        if (!is_dir($destinationDirectory)) {
            mkdir($destinationDirectory, 0755, true);
        }

        // Nazwa miniatury
        $fileName = bin2hex(random_bytes(16)) . '.webp';

        $destinationPath = rtrim($destinationDirectory, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR . $fileName;

        // Zapis do WebP
        if (!imagewebp($thumbnail, $destinationPath, 80)) {
            throw new RuntimeException('Nie udało się utworzyć miniatury.');
        }

        // Zwolnienie pamięci
        imagedestroy($sourceImage);
        imagedestroy($thumbnail);

        return $fileName;
    }
}
