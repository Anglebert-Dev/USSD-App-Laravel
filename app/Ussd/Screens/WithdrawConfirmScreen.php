<?php

namespace App\Ussd\Screens;

use App\Models\UssdSession;
use App\Services\WalletService;
use App\Ussd\UssdScreen;

class WithdrawConfirmScreen extends UssdScreen
{
    public function __construct(private WalletService $walletService) {}

    public function show(UssdSession $session): string
    {
        $amount = number_format((float) $session->recall('withdraw_amount'), 2);

        return $this->con("Withdraw {$amount}?\n1. Confirm\n2. Cancel");
    }

    public function handle(string $input, UssdSession $session): string
    {
        if (!$session->isAuthenticated()) {
            return $this->end("Session expired. Dial again.");
        }

        if ($input === '2') {
            return $this->end("Withdrawal cancelled.");
        }

        if ($input !== '1') {
            return $this->end("Invalid option");
        }

        $amount  = (float) $session->recall('withdraw_amount');
        $success = $this->walletService->withdraw($session->user_id, $amount);

        return $success
            ? $this->end("Withdrawal of {$amount} successful.")
            : $this->end("Insufficient balance.");
    }
}
