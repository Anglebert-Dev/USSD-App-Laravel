<?php

namespace App\Ussd\Screens;

use App\Models\UssdSession;
use App\Ussd\UssdScreen;

class WelcomeScreen extends UssdScreen
{
    public function show(UssdSession $session): string
    {
        return $this->con("Welcome\n1. Register\n2. Login");
    }

    public function handle(string $input, UssdSession $session): string
    {
        return match ($input) {
            '1' => $this->next($session, 'register_name', RegisterNameScreen::class),
            '2' => $this->next($session, 'login_pin', LoginPinScreen::class),
            default => $this->end("Invalid option"),
        };
    }
}
