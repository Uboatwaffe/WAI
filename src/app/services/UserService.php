<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../repo/UserRepository.php';

class UserService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function register(
        string $username,
        string $email,
        string $password
    ): void {
        $username = trim($username);
        $email = trim($email);

        if ($username === '' || $email === '' || $password === '') {
            throw new RuntimeException('Wszystkie pola są wymagane.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Podany adres e-mail jest nieprawidłowy.');
        }

        if (strlen($password) < 8) {
            throw new RuntimeException('Hasło musi mieć co najmniej 8 znaków.');
        }

        if ($this->userRepository->existsByUsernameOrEmail(
            $username,
            $email
        )) {
            throw new RuntimeException('Podany login lub e-mail jest już zajęty.');
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $user = new User(
            $username,
            $email,
            $passwordHash
        );

        $this->userRepository->save($user->toArray());
    }
}
