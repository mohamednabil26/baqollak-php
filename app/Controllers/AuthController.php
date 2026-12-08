<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;

final class AuthController extends BaseController
{
    public function signup(Request $request): array
    {
        $user = $this->auth->signup(
            $request->string('name'),
            $request->string('handle'),
            $request->string('email'),
            (string) $request->input('password', ''),
        );
        return $this->state(['name' => $user->getName()]);
    }

    public function login(Request $request): array
    {
        $user = $this->auth->login($request->string('login'), (string) $request->input('password', ''));
        return $this->state(['name' => $user->getName()]);
    }

    public function logout(Request $request): array
    {
        $this->auth->logout();
        return $this->state();
    }
}
