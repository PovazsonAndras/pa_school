<?php

class OtpService
{
    public function generate()
    {
        return [
            'code' => rand(100000, 999999),
            'expires_at' => date('Y-m-d H:i:s', time() + 300) // 5 perc
        ];
    }

    public function isValid($user, $inputCode)
    {
        if ($user['otp_code'] != $inputCode) {
            return false;
        }

        return strtotime($user['otp_expires_at']) > time();
    }
}