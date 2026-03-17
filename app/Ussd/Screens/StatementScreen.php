<?php

namespace App\Ussd\Screens;

use App\Models\UssdSession;
use App\Ussd\UssdScreen;

class StatementScreen extends UssdScreen
{
    public function show(UssdSession $session): string
    {
        $transactions = $session->user->transactions()->latest()->limit(5)->get();

        if ($transactions->isEmpty()) {
            return $this->end("No transactions yet.");
        }

        $lines = $transactions
            ->map(fn($t) => strtoupper($t->type) . ': ' . number_format($t->amount, 2))
            ->join("\n");

        return $this->end("Last {$transactions->count()} transactions:\n{$lines}");
    }

    public function handle(string $input, UssdSession $session): string
    {
        return $this->show($session);
    }
}
