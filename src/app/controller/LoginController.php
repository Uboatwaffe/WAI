<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../repo/UserRepository.php';
require_once __DIR__ . '/../services/UserService.php';

class LoginController
{
    private UserService $userService;

    public function __construct()
    {
        $database = new Database();
        $userRepository = new UserRepository($database);
        $this->userService = new UserService($userRepository);
    }

    public function login(): void
    {
        try {
            $userData = $this->userService->login(
                $_POST['username'] ?? '',
                $_POST['password'] ?? ''
            );

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'username' => $userData['username'],
                'email' => $userData['email'],
                'profileThumbnail' => $userData['profileThumbnail']
            ];

            $_SESSION['login_message'] = 'Zalogowano pomyślnie.';
            $_SESSION['login_message_type'] = 'success';

        } catch (RuntimeException $exception) {
            $_SESSION['login_message'] = $exception->getMessage();
            $_SESSION['login_message_type'] = 'error';
        }

        header('Location: index.php?page=login');
        exit;
    }
}