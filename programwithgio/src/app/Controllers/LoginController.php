<?php

declare(strict_types=1);

namespace App\Controllers;

use App\View;
use App\Models\User;

class LoginController
{
    public function show(): View
    {
        return View::make('auth/login');
    }

    public function authenticate()
    {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: /invoices');
            exit;
        }

        return View::make('auth/login', ['error' => 'Credenciais inválidas']);
    }

    public function logout()
    {
        session_destroy();
        header('Location: /login');
        exit;
    }
}