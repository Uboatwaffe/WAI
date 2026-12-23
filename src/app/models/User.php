<?php

class User
{
    private string $username;
    private string $email;
    private string $passwordHash;

    public function __construct(
        string $username,
        string $email,
        string $passwordHash
    ) {
        $this->username = $username;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
    }

    public function toArray(): array
    {
        return [
            'username' => $this->username,
            'email' => $this->email,
            'passwordHash' => $this->passwordHash
        ];
    }
}
