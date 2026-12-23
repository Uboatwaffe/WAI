<?php

class User
{
    private string $username;
    private string $email;
    private string $passwordHash;
    private string $profilePhoto;
    private string $profileThumbnail;

    public function __construct(
        string $username,
        string $email,
        string $passwordHash,
        string $profilePhoto,
        string $profileThumbnail
    ) {
        $this->username = $username;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
        $this->profilePhoto = $profilePhoto;
        $this->profileThumbnail = $profileThumbnail;
    }

    public function toArray(): array
    {
        return [
            'username' => $this->username,
            'email' => $this->email,
            'passwordHash' => $this->passwordHash,
            'profilePhoto' => $this->profilePhoto,
            'profileThumbnail' => $this->profileThumbnail
        ];
    }
}