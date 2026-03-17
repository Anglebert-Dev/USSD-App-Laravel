<?php

namespace App\Ussd;

use App\Models\UssdSession;
use App\Ussd\Screens\WelcomeScreen;

class UssdRouter
{
 
    private array $screens = [
        'welcome'          => Screens\WelcomeScreen::class,
        'register_name'    => Screens\RegisterNameScreen::class,
        'register_pin'     => Screens\RegisterPinScreen::class,
        'login_pin'        => Screens\LoginPinScreen::class,
        'main_menu'        => Screens\MainMenuScreen::class,
        'wallet_menu'      => Screens\WalletMenuScreen::class,
        'deposit_amount'   => Screens\DepositAmountScreen::class,
        'withdraw_amount'  => Screens\WithdrawAmountScreen::class,
        'withdraw_confirm' => Screens\WithdrawConfirmScreen::class,
        'statement'        => Screens\StatementScreen::class,
    ];

    public function dispatch(string $text, UssdSession $session): string
    {
        if ($text === '') {
            $session->setStep('welcome');
            return app(WelcomeScreen::class)->show($session);
        }

        $latestInput = (string) collect(explode('*', $text))->last();

        $screenClass = $this->screens[$session->current_step] ?? null;

        if (!$screenClass) {
            return 'END Session error. Please dial again.';
        }

        return app($screenClass)->handle($latestInput, $session);
    }
}
