<?php

declare(strict_types=1);

namespace App\Oidc\Views;

use Bambamboole\LaravelOidc\Server\Authentication\Views\LoginPrompt;
use Bambamboole\LaravelOidc\Server\Authentication\Views\LoginView as LoginViewContract;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LoginPage implements LoginViewContract
{
    public function respond(LoginPrompt $prompt, Request $request): Responsable|Response
    {
        return response()->view('auth.login', [
            'status' => $prompt->status ?? $request->session()->get('status'),
        ]);
    }
}
