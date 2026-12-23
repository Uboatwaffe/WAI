<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../repo/UserRepository.php';
require_once __DIR__ . '/../services/UserService.php';
require_once __DIR__ . '/../services/ProfilePhotoService.php';
require_once __DIR__ . '/../services/ProfileThumbnailService.php';

class RegisterController
{
    private UserService $userService;
    private ProfilePhotoService $profilePhotoService;
    private ProfileThumbnailService $profileThumbnailService;

    public function __construct()
    {
        $database = new Database();
        $userRepository = new UserRepository($database);

        $this->userService = new UserService($userRepository);
        $this->profilePhotoService = new ProfilePhotoService();
        $this->profileThumbnailService = new ProfileThumbnailService();
    }

    public function register(): void
    {
        try {
            $profilePhoto = $this->profilePhotoService->upload(
                $_FILES['profile_photo'] ?? [],
                '/var/www/dev/images/users'
            );

            $profileThumbnail = $this->profileThumbnailService->createThumbnail(
                '/var/www/dev/images/users/' . $profilePhoto,
                '/var/www/dev/src/web/user_min'
            );

            $this->userService->register(
                $_POST['username'] ?? '',
                $_POST['email'] ?? '',
                $_POST['password'] ?? '',
                $_POST['confirm_password'] ?? '',
                $profilePhoto,
                $profileThumbnail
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
