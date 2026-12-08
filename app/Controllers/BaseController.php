<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Services\AuthService;
use App\Services\StateService;

abstract class BaseController
{
    protected AuthService $auth;

    public function __construct()
    {
        $this->auth = new AuthService();
    }

    protected function user(): User
    {
        return $this->auth->requireUser();
    }

    protected function state(array $extra = []): array
    {
        return ['ok' => true] + $extra + ['state' => (new StateService())->snapshot($this->auth->currentUser())];
    }
}
