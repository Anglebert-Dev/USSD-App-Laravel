<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UssdSession;
use App\Ussd\UssdRouter;

class UssdController extends Controller
{
    public function __construct(private UssdRouter $router) {}

    public function handle(Request $request)
    {
        $text      = trim($request->input('text', ''));
        $phone     = $request->input('phoneNumber');
        $sessionId = $request->input('sessionId');

        $session  = UssdSession::findOrCreate($sessionId, $phone);
        $response = $this->router->dispatch($text, $session);

        return response($response, 200)->header('Content-Type', 'text/plain');
    }
}
