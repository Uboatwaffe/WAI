<?php


class UploadService
{
    private const MAX_FILE_SIZE = 1024 * 1024; // 1 MB

    private const ALLOWED_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    public function upload(array $file, string $destinationDirectory): string {
        if (!isset($file['error']) || is_array($file['error'])) {
            throw new RuntimeException('Nieprawidłowe dane pliku.');
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException(
                $this->getUploadErrorMessage($file['error'])
            );
        }

        if ($file['size'] > self::MAX_FILE_SIZE) {
            throw new RuntimeException('Plik jest większy niż 1 MB.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!isset(self::ALLOWED_TYPES[$mimeType])) {
            throw new RuntimeException(
                'Dozwolone są tylko pliki JPG, JPEG i PNG.'
            );
        }

        if (!is_dir($destinationDirectory)) {
            if (!mkdir($destinationDirectory, 0755, true)) {
                throw new RuntimeException(
                    'Nie udało się utworzyć katalogu docelowego.'
                );
            }
        }

        $extension = self::ALLOWED_TYPES[$mimeType];
        $fileName = bin2hex(random_bytes(16)).'.'.$extension;

        $destinationPath = rtrim($destinationDirectory, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.$fileName;


        if (!move_uploaded_file($file['tmp_name'], $destinationPath)) {
            throw new RuntimeException(
                'Nie udało się zapisać przesłanego pliku.'
            );
        }

        return $fileName;
    }

    private function getUploadErrorMessage(int $errorCode): string
    {
        return match ($errorCode) {
            UPLOAD_ERR_INI_SIZE,
            UPLOAD_ERR_FORM_SIZE => 'Plik przekracza dozwolony rozmiar.',
            UPLOAD_ERR_PARTIAL => 'Plik został przesłany tylko częściowo.',
            UPLOAD_ERR_NO_FILE => 'Nie wybrano pliku.',
            UPLOAD_ERR_NO_TMP_DIR => 'Brak katalogu tymczasowego.',
            UPLOAD_ERR_CANT_WRITE => 'Nie udało się zapisać pliku na dysku.',
            default => 'Wystąpił nieznany błąd podczas przesyłania pliku.',
        };
    }
}
