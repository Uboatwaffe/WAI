<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../repo/UserRepository.php';
require_once __DIR__ . '/../services/UserService.php';

class RegisterController
{
    private UserService $userService;

    public function __construct()
    {
        $database = new Database();
        $userRepository = new UserRepository($database);

        $this->userService = new UserService($userRepository);
    }

    public function register(): void
    {
        try {
            $this->userService->register(
                $_POST['username'] ?? '',
                $_POST['email'] ?? '',
                $_POST['password'] ?? ''
            );

            $_SESSION['register_message'] =
                'Konto zostało utworzone pomyślnie.';

            $_SESSION['register_message_type'] = 'success';

        } catch (RuntimeException $exception) {
            $_SESSION['register_message'] = $exception->getMessage();
            $_SESSION['register_message_type'] = 'error';
        }

        header('Location: index.php?page=register');
        exit;
    }
}
