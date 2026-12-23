<?php

require_once __DIR__ . '/../models/Photo.php';
require_once __DIR__ . '/../repo/PhotoRepository.php';
require_once __DIR__ . '/../config/Database.php';

class PhotoService
{
    private PhotoRepository $photoRepository;

    public function __construct()
    {
        $database = new Database();

        $this->photoRepository = new PhotoRepository($database);
    }

    public function savePhoto(
        string $fileName,
        string $thumbnailName,
        string $mimeType,
        string $title,
        string $author
    ): void {
        $photo = new Photo(
            $fileName,
            $thumbnailName,
            $mimeType,
            $title,
            $author
        );

        $this->photoRepository->save(
            $photo->toArray()
        );
    }
}