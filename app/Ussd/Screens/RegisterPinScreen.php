<?php

namespace App\Ussd\Screens;

use App\Models\User;
use App\Models\UssdSession;
use App\Ussd\UssdScreen;
use Illuminate\Support\Facades\Hash;

class RegisterPinScreen extends UssdScreen
{
    public function show(UssdSession $session): string
    {
        return $this->con("Create a PIN (min 4 digits)");
    }

    public function handle(string $input, UssdSession $session): string
    {
        $pin = trim($input);

        if (strlen($pin) < 4 || !ctype_digit($pin)) {
            return $this->end("PIN must be at least 4 digits");
        }

        if (User::where('phone_number', $session->phone_number)->exists()) {
            return $this->end("Already registered. Dial again to login");
        }

        $name = $session->recall('name');

        $user = User::create([
            'phone_number' => $session->phone_number,
            'name'         => $name,
            'pin_hash'     => Hash::make($pin),
        ]);

        $user->wallet()->create(['balance' => 0]);

        return $this->end("Registered! Welcome, {$name}. Dial again to login.");
    }
}
