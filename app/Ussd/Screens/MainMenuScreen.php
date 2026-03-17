<?php

namespace App\Ussd\Screens;

use App\Models\UssdSession;
use App\Ussd\UssdScreen;

class MainMenuScreen extends UssdScreen
{
    public function show(UssdSession $session): string
    {
        $name = $session->user->name;

        return $this->con("Hello {$name}\n1. Wallet\n2. Statement");
    }

    public function handle(string $input, UssdSession $session): string
    {
        if (!$session->isAuthenticated()) {
            return $this->end("Session expired. Dial again.");
        }

        return match ($input) {
            '1' => $this->next($session, 'wallet_menu', WalletMenuScreen::class),
            '2' => $this->next($session, 'statement', StatementScreen::class),
            default => $this->end("Invalid option"),
        };
    }
}
