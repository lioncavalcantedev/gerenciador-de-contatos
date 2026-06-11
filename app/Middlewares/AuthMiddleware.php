<?php

declare(strict_types = 1);

namespace App\Middlewares;

class AuthMiddleware
{
    public function handle(): bool
    {
        if (! auth()) {
            redirect('/login');
        }

        return true;
    }
}
