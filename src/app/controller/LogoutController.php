<?php

class LogoutController
{
    public function logout(): void
    {
        unset($_SESSION['user']);

        $_SESSION['login_message'] = 'Wylogowano pomyślnie.';
        $_SESSION['login_message_type'] = 'success';

        header('Location: index.php?page=login');
        exit;
    }
}