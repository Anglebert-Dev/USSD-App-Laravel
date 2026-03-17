<?php

namespace App\Ussd\Screens;

use App\Models\UssdSession;
use App\Ussd\UssdScreen;

class WithdrawAmountScreen extends UssdScreen
{
    public function show(UssdSession $session): string
    {
        return $this->con("Enter withdrawal amount");
    }

    public function handle(string $input, UssdSession $session): string
    {
        if (!$session->isAuthenticated()) {
            return $this->end("Session expired. Dial again.");
        }

        if (!is_numeric($input) || (float) $input <= 0) {
            return $this->end("Invalid amount");
        }

        $session->remember('withdraw_amount', (float) $input);

        return $this->next($session, 'withdraw_confirm', WithdrawConfirmScreen::class);
    }
}
