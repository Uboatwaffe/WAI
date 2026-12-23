<?php

require_once __DIR__ . '/../services/GalleryService.php';
require_once __DIR__ . '/../repo/PhotoRepository.php';
require_once __DIR__ . '/../config/Database.php';

class GalleryController
{
    private GalleryService $galleryService;

    public function __construct()
    {
        $database = new Database();
        $photoRepository = new PhotoRepository($database);

        $this->galleryService = new GalleryService($photoRepository);
    }

    public function index(): array
    {
        $directory = dirname(__DIR__, 2) . '/web/images_min';

        $page = isset($_GET['page'])
            ? max(1, (int) $_GET['page'])
            : 1;

        $perPage = 6;

        $totalPages = $this->galleryService->getTotalPages(
            $directory,
            $perPage
        );

        // Nie pozwalamy wybrać strony większej niż istniejąca
        if ($totalPages > 0) {
            $page = min($page, $totalPages);
        } else {
            $page = 1;
        }

        $images = $this->galleryService->getImagesPage(
            $directory,
            $page,
            $perPage
        );

        return [
            'images' => $images,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ];
    }
}