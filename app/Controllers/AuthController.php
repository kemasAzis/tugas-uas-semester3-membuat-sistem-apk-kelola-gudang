<?php

class AuthController extends Controller {

    public function login() {
        $this->view('auth/login');
    }

    public function authenticate() {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $user = (new User)->findByUsername($username);

        if (!$user) {
            die("Username tidak ditemukan");
        }

        if (!password_verify($password, $user['password'])) {
            die("Password salah");
        }

    // 🔐 TAMBAHKAN DI SINI
    session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'role' => $user['role']
        ];

        header("Location: /dashboard");
        exit;
    }

    public function logout() {
        session_destroy();
        header("Location: /login");
        exit;
    }
}
