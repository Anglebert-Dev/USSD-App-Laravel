<?php

namespace App\Ussd;

use App\Models\UssdSession;

abstract class UssdScreen
{
   
    abstract public function show(UssdSession $session): string;

    
    abstract public function handle(string $input, UssdSession $session): string;


    protected function next(UssdSession $session, string $step, string $screenClass): string
    {
        $session->setStep($step);
        return app($screenClass)->show($session);
    }

    protected function con(string $text): string
    {
        return 'CON ' . $text;
    }

    protected function end(string $text): string
    {
        return 'END ' . $text;
    }
}
