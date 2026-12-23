<?php

require_once __DIR__ . '/../config/Database.php';

class UserRepository
{
    private $collection;

    public function __construct(Database $database)
    {
        $this->collection = $database
            ->getDatabase()
            ->selectCollection('users');
    }

    public function save(array $userData): void
    {
        $this->collection->insertOne($userData);
    }

    public function existsByUsernameOrEmail(
        string $username,
        string $email
    ): bool {
        $user = $this->collection->findOne([
            '$or' => [
                ['username' => $username],
                ['email' => $email]
            ]
        ]);

        return $user !== null;
    }

    public function findByUsername(string $username): ?array
    {
        $user = $this->collection->findOne([
            'username' => $username
        ]);

        return $user ? (array) $user : null;
    }
}
