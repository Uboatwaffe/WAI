
<?php

require_once __DIR__ . '/../controller/UploadController.php';
require_once __DIR__ . '/../controller/GalleryController.php';
require_once __DIR__ . '/../controller/RegisterController.php';

class Router
{
    public function route(): array
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $page = $_GET['page'] ?? 'home';

        // Rejestracja użytkownika
        if ($page === 'register') {
            $controller = new RegisterController();

            if ($method === 'POST') {
                $controller->register();
            }

            return [
                'page' => 'register'
            ];
        }

        // Upload zdjęcia
        if ($method === 'POST') {
            $controller = new UploadController();
            $controller->index();

            header('Location: index.php');
            exit;
        }

        // Strona główna – galeria
        $controller = new GalleryController();

        return [
            'page' => 'home',
            'gallery' => $controller->index()
        ];
    }
}
