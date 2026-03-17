<?php

namespace App\Ussd\Screens;

use App\Models\UssdSession;
use App\Ussd\UssdScreen;

class RegisterNameScreen extends UssdScreen
{
    public function show(UssdSession $session): string
    {
        return $this->con("Enter your name");
    }

    public function handle(string $input, UssdSession $session): string
    {
        $name = trim($input);

        if (empty($name)) {
            return $this->end("Name cannot be empty");
        }

        $session->remember('name', $name);

        return $this->next($session, 'register_pin', RegisterPinScreen::class);
    }
}
