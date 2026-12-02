<?php

declare(strict_types=1);

namespace Tests\Fixtures\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Override;

class PreventRequestForgeryDuringTests extends PreventRequestForgery
{
    #[Override]
    protected function runningUnitTests(): bool
    {
        return false;
    }
}
