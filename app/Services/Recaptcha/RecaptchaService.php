<?php

namespace App\Services\Recaptcha;

use Illuminate\Support\Facades\Log;

class RecaptchaService
{
    private static $recaptcha_url = "https://www.google.com/recaptcha/api/siteverify";

    public static function verifyRecaptcha($recaptcha)
    {
        $url = self::$recaptcha_url;
        $valid = false;
        try {
            $recaptcha = file_get_contents($url . '?secret=' . env('RECAPTCHA_SECRET_KEY') . '&response=' . $recaptcha);
            $resultJson = json_decode($recaptcha);
            if ($resultJson->success) {
                // Log::info('reCAPTCHA Score: ' . $resultJson->score);
                if ($resultJson->score >= 0.5) {
                    $valid = true;
                }
            }
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
        }
        return $valid;
    }
}
