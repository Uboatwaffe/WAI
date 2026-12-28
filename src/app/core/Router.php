<?php

require_once __DIR__ . '/../controller/UploadController.php';
require_once __DIR__ . '/../controller/GalleryController.php';
require_once __DIR__ . '/../controller/RegisterController.php';
require_once __DIR__ . '/../controller/LoginController.php';
require_once __DIR__ . '/../controller/LogoutController.php';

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

        // Logowanie użytkownika
        if ($page === 'login') {
            $controller = new LoginController();

            if ($method === 'POST') {
                $controller->login();
            }

            return [
                'page' => 'login'
            ];
        }

        // Wylogowanie użytkownika
        if ($page === 'logout') {
            $controller = new LogoutController();
            $controller->logout();
        }

        // Upload zdjęcia
        // Upload zdjęcia
        if ($method === 'POST') {

            if (!isset($_SESSION['user'])) {
                header('Location: index.php?page=login');
                exit;
            }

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
