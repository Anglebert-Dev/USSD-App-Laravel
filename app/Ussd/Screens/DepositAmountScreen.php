<?php

namespace App\Ussd\Screens;

use App\Models\UssdSession;
use App\Services\WalletService;
use App\Ussd\UssdScreen;

class DepositAmountScreen extends UssdScreen
{
    public function __construct(private WalletService $walletService) {}

    public function show(UssdSession $session): string
    {
        return $this->con("Enter deposit amount");
    }

    public function handle(string $input, UssdSession $session): string
    {
        if (!$session->isAuthenticated()) {
            return $this->end("Session expired. Dial again.");
        }

        if (!is_numeric($input) || (float) $input <= 0) {
            return $this->end("Invalid amount");
        }

        $this->walletService->deposit($session->user_id, (float) $input);

        return $this->end("Deposit of {$input} successful. Dial again for more.");
    }
}
