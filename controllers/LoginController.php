<?php

class LoginController
{
    private $userModel;

    public function __construct($db)
    {
    $this->userModel = new User($db);
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
        }
    }

    public function showLoginForm()
    {
        include __DIR__ . '/../views/login_form.php';
    }

    public function login()
    {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $user = $this->userModel->findByEmail($email);

        // 1. lépés: létezik-e a felhasználó?
        if (!$user) {
            echo "Hibás email vagy jelszó.";
            return;
        }

        // 2. lépés: aktív-e a fiók?
        if (!$user['is_active']) {
            echo "A fiók még nincs aktiválva.";
            return;
        }

        // 3. lépés: jelszó ellenőrzése
        if (!password_verify($password, $user['password_hash'])) {
            echo "Hibás email vagy jelszó.";
            return;
        }

        // 4. lépés: session indítása
        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email']
        ];

        include __DIR__ . '/../views/dashboard.php';
    }

    public function logout()
    {
        session_destroy();
        echo "Sikeresen kijelentkeztél.";
    }
}   