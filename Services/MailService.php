<?php

class MailService
{
    public function sendOtp($email, $otpCode)
    {
        $subject = "Regisztráció megerősítése";
        $message = "A megerősítő kódod: " . $otpCode;

        mail($email, $subject, $message);
    }
}