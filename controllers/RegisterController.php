<?php

class RegisterController
{
    private $userModel;
    private $otpService;
    private $mailService;

    public function __construct($db)
    {
        $this->userModel = new User($db);
        $this->otpService = new OtpService();
        $this->mailService = new MailService();
    }

    public function showForm()
    {
        include __DIR__ . '/../views/register_form.php';
    }

    public function register()
    {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $otp = $this->otpService->generate();

        $this->userModel->create($email, $password, $otp);

        $this->mailService->sendOtp($email, $otp['code']);

        include __DIR__ . '/../views/register_success.php';
    }

    public function verifyForm()
    {
        include __DIR__ . '/../views/verify_form.php';
    }

    public function verify()
    {
        $email = $_POST['email'];
        $code = $_POST['otp'];

        $user = $this->userModel->findByEmail($email);

        if ($this->otpService->isValid($user, $code)) {
            $this->userModel->activate($email);
            echo "Fiók aktiválva!";
        } else {
            echo "Hibás vagy lejárt kód.";
        }
    }
}