<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Services\WalletService;

class UssdController extends Controller
{
    public function __construct(private WalletService $walletService) {}

    public function handle(Request $request)
    {
        $text  = trim($request->input('text', ''));
        $phone = $request->input('phoneNumber');

        Log::info('USSD request', [
            'text'       => $text,
            'phone'      => $phone,
            'all_inputs' => $request->all(),
        ]);

        $steps = $text === '' ? [] : explode('*', $text);

        if ($text === '') {
            return $this->con("Welcome\n1. Register\n2. Login");
        }

        if ($steps[0] === '1') return $this->registerFlow($steps, $phone);
        if ($steps[0] === '2') return $this->loginFlow($steps, $phone);

        return $this->end("Invalid option");
    }


    private function registerFlow(array $steps, string $phone)
    {
        if (count($steps) === 1) return $this->con("Enter name");
        if (count($steps) === 2) return $this->con("Create PIN");

        if (count($steps) === 3) {
            if (User::where('phone_number', $phone)->exists()) {
                return $this->end("Already registered");
            }

            $name = trim($steps[1]);
            $pin  = trim($steps[2]);

            if (strlen($pin) < 4) {
                return $this->end("PIN too short. Min 4 digits");
            }

            $user = User::create([
                'phone_number' => $phone,
                'name'         => $name,
                'pin_hash'     => Hash::make($pin),
            ]);

            $user->wallet()->create(['balance' => 0]);

            return $this->end("Registered successfully. Welcome, {$name}!");
        }

        return $this->end("Invalid option");
    }

    private function loginFlow(array $steps, string $phone)
    {
        if (count($steps) === 1) return $this->con("Enter PIN");

        $user = User::where('phone_number', $phone)->first();

        if (!$user || !Hash::check($steps[1], $user->pin_hash)) {
            return $this->end("Invalid PIN");
        }

        if (count($steps) === 2) {
            return $this->con("Hello {$user->name}\n1. Wallet\n2. Statement");
        }

        if ($steps[2] === '1') return $this->walletMenu($steps, $user);
        if ($steps[2] === '2') return $this->statementMenu($user);

        return $this->end("Invalid option");
    }

    private function walletMenu(array $steps, User $user)
    {
        if (count($steps) === 3) {
            return $this->con("1. Deposit\n2. Withdraw\n3. Balance");
        }

        // DEPOSIT
        if ($steps[3] === '1') {
            if (count($steps) === 4) return $this->con("Enter deposit amount");

            if (count($steps) === 5) {
                $amount = $steps[4];

                if (!is_numeric($amount) || $amount <= 0) {
                    return $this->end("Invalid amount");
                }

                $this->walletService->deposit($user->id, (float) $amount);

                return $this->end("Deposit of {$amount} successful");
            }
        }

        // WITHDRAW
        if ($steps[3] === '2') {
            if (count($steps) === 4) return $this->con("Enter withdrawal amount");

            if (count($steps) === 5) {
                $amount = $steps[4];

                if (!is_numeric($amount) || $amount <= 0) {
                    return $this->end("Invalid amount");
                }

                $success = $this->walletService->withdraw($user->id, (float) $amount);

                return $success
                    ? $this->end("Withdrawal of {$amount} successful")
                    : $this->end("Insufficient balance");
            }
        }

        // BALANCE
        if ($steps[3] === '3') {
            $balance = $user->wallet->balance;
            return $this->end("Balance: {$balance}");
        }

        return $this->end("Invalid option");
    }

    private function statementMenu(User $user)
    {
        $transactions = $user->transactions()->latest()->limit(5)->get();

        if ($transactions->isEmpty()) {
            return $this->end("No transactions yet");
        }

        $lines = $transactions
            ->map(fn($t) => strtoupper($t->type) . ': ' . $t->amount)
            ->join("\n");

        return $this->end("Last {$transactions->count()} transactions:\n{$lines}");
    }


    private function con(string $text)
    {
        return response("CON " . $text, 200)
            ->header('Content-Type', 'text/plain');
    }

    private function end(string $text)
    {
        return response("END " . $text, 200)
            ->header('Content-Type', 'text/plain');
    }
}
