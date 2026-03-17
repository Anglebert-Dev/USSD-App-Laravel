<?php

namespace App\Ussd\Screens;

use App\Models\User;
use App\Models\UssdSession;
use App\Ussd\UssdScreen;
use Illuminate\Support\Facades\Hash;

class LoginPinScreen extends UssdScreen
{
    public function show(UssdSession $session): string
    {
        return $this->con("Enter your PIN");
    }

    public function handle(string $input, UssdSession $session): string
    {
        $user = User::where('phone_number', $session->phone_number)->first();

        if (!$user || !Hash::check($input, $user->pin_hash)) {
            return $this->end("Invalid PIN");
        }

        $session->authenticate($user);

        return $this->next($session, 'main_menu', MainMenuScreen::class);
    }
}
