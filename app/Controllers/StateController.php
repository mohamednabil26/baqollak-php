<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Services\StateService;

final class StateController extends BaseController
{
    public function show(Request $request): array
    {
        return (new StateService())->snapshot($this->auth->currentUser());
    }
}
