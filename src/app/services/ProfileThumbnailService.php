<?php

class ProfileThumbnailService
{
    public function createThumbnail(
        string $sourcePath,
        string $destinationDirectory,
        int $width = 50,
        int $height = 50
    ): string {

        $imageInfo = getimagesize($sourcePath);

        if ($imageInfo === false) {
            throw new RuntimeException('Nieprawidłowy plik graficzny.');
        }

        $mimeType = $imageInfo['mime'];

        if ($mimeType === 'image/jpeg') {
            $sourceImage = imagecreatefromjpeg($sourcePath);
        } elseif ($mimeType === 'image/png') {
            $sourceImage = imagecreatefrompng($sourcePath);
        } else {
            throw new RuntimeException('Nieobsługiwany format zdjęcia.');
        }

        if (!$sourceImage) {
            throw new RuntimeException('Nie udało się odczytać zdjęcia.');
        }

        if (!is_dir($destinationDirectory)) {
            mkdir($destinationDirectory, 0775, true);
        }

        $thumbnail = imagecreatetruecolor($width, $height);

        imagealphablending($thumbnail, false);
        imagesavealpha($thumbnail, true);

        imagecopyresampled(
            $thumbnail,
            $sourceImage,
            0, 0, 0, 0,
            $width, $height,
            imagesx($sourceImage),
            imagesy($sourceImage)
        );

        $fileName = bin2hex(random_bytes(16)) . '.webp';
        $destination = rtrim($destinationDirectory, '/') . '/' . $fileName;

        if (!imagewebp($thumbnail, $destination, 85)) {
            throw new RuntimeException('Nie udało się utworzyć miniatury.');
        }

        imagedestroy($sourceImage);
        imagedestroy($thumbnail);

        return $fileName;
    }
}