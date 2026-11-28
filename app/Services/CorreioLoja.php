<?php

namespace App\Services;

class CorreioLoja
{
    public static function disponivel(): bool
    {
        if (! app()->isProduction()) {
            return true;
        }

        return match (config('mail.default')) {
            'log', 'array' => false,
            'resend' => filled(config('services.resend.key')),
            default => true,
        };
    }
}
