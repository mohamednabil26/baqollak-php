<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;

final class AccountController extends BaseController
{
    public function changePassword(Request $request): array
    {
        $this->auth->changePassword($this->user(), (string) $request->input('current', ''), (string) $request->input('password', ''));
        return $this->state();
    }

    public function delete(Request $request): array
    {
        $this->auth->deleteAccount($this->user(), (string) $request->input('password', ''));
        return $this->state();
    }
}
