<?php

class User
{
    public $id;
    public $email;
    public $password_hash;
    public $otp_code;
    public $otp_expires_at;
    public $is_active = false;

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($email, $password, $otp)
    {
        $stmt = $this->db->prepare("
            INSERT INTO users (email, password_hash, otp_code, otp_expires_at, is_active)
            VALUES (?, ?, ?, ?, 0)
        ");

        return $stmt->execute([
            $email,
            password_hash($password, PASSWORD_BCRYPT),
            $otp['code'],
            $otp['expires_at']
        ]);
    }

    public function findByEmail($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function activate($email)
    {
        $stmt = $this->db->prepare("UPDATE users SET is_active = 1 WHERE email = ?");
        return $stmt->execute([$email]);
    }
}