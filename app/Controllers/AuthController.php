<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function showLogin()
    {
        $this->view('auth/login', ['title' => 'Login']);
    }

    public function login()
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->findByUsername($username);

        if ($user && password_verify($password, $user['password'])) {
            if (!$user['is_active']) {
                die("Akun belum disetujui admin.");
            }
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            switch ($user['role']) {
                case 'admin':
                    $this->redirect('/admin/dashboard');
                    break;
                case 'guru':
                    $this->redirect('/guru/dashboard');
                    break;
                default:
                    $this->redirect('/santri/dashboard');
                    break;
            }
        } else {
            die("Invalid credentials.");
        }
    }

    public function showRegister()
    {
        $this->view('auth/register', ['title' => 'Daftar Akun']);
    }

    public function register()
    {
        $data = [
            'username' => $_POST['username'] ?? '',
            'password' => $_POST['password'] ?? '',
            'full_name' => $_POST['full_name'] ?? '',
            'role' => $_POST['role'] ?? 'santri'
        ];

        if ($this->userModel->create($data)) {
            $this->redirect('/login?registered=1');
        } else {
            die("Registration failed.");
        }
    }

    public function logout()
    {
        session_destroy();
        $this->redirect('/');
    }
}
