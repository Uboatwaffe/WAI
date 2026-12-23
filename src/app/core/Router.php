<?php

require_once __DIR__ . '/../controller/UploadController.php';
require_once __DIR__ . '/../controller/GalleryController.php';

class Router
{
    public function route(): array
    {
        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === 'POST') {
            $controller = new UploadController();
            $controller->index();

            header('Location: index.php');
            exit;
        }

        $controller = new GalleryController();

        return $controller->index();
    }
}
