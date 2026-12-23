<?php

class ProfilePhotoService
{
    public function upload(array $file, string $destinationDirectory): string
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Wystąpił błąd podczas przesyłania zdjęcia.');
        }

        if ($file['size'] > 1024 * 1024) {
            throw new RuntimeException('Zdjęcie może mieć maksymalnie 1 MB.');
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Nieprawidłowy plik.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png'
        ];

        if (!isset($allowedTypes[$mimeType])) {
            throw new RuntimeException('Dozwolone są tylko pliki JPG i PNG.');
        }

        if (!is_dir($destinationDirectory)) {
            mkdir($destinationDirectory, 0775, true);
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
        $destination = rtrim($destinationDirectory, '/') . '/' . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException('Nie udało się zapisać zdjęcia.');
        }

        return $fileName;
    }
}