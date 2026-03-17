<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class WalletService
{
    public function deposit(int $userId, float $amount): void
    {
        DB::transaction(function () use ($userId, $amount) {
            $wallet = Wallet::where('user_id', $userId)->lockForUpdate()->firstOrFail();

            $wallet->balance += $amount;
            $wallet->save();

            Transaction::create([
                'user_id'   => $userId,
                'type'      => 'deposit',
                'amount'    => $amount,
                'reference' => Str::uuid(),
            ]);
        });
    }

 
    public function withdraw(int $userId, float $amount): bool
    {
        try {
            DB::transaction(function () use ($userId, $amount) {
                $wallet = Wallet::where('user_id', $userId)->lockForUpdate()->firstOrFail();

                if ($wallet->balance < $amount) {
                    throw new RuntimeException('insufficient_balance');
                }

                $wallet->balance -= $amount;
                $wallet->save();

                Transaction::create([
                    'user_id'   => $userId,
                    'type'      => 'withdrawal',
                    'amount'    => $amount,
                    'reference' => Str::uuid(),
                ]);
            });

            return true;
        } catch (RuntimeException $e) {
            if ($e->getMessage() === 'insufficient_balance') {
                return false;
            }
            throw $e;
        }
    }
}