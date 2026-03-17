<?php

namespace App\Ussd\Screens;

use App\Models\UssdSession;
use App\Ussd\UssdScreen;

class WalletMenuScreen extends UssdScreen
{
    public function show(UssdSession $session): string
    {
        return $this->con("1. Deposit\n2. Withdraw\n3. Balance\n0. Back");
    }

    public function handle(string $input, UssdSession $session): string
    {
        if (!$session->isAuthenticated()) {
            return $this->end("Session expired. Dial again.");
        }

        return match ($input) {
            '1' => $this->next($session, 'deposit_amount', DepositAmountScreen::class),
            '2' => $this->next($session, 'withdraw_amount', WithdrawAmountScreen::class),
            '3' => $this->end("Balance: " . number_format($session->user->wallet->balance, 2)),
            '0' => $this->next($session, 'main_menu', MainMenuScreen::class),
            default => $this->end("Invalid option"),
        };
    }
}
