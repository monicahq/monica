<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\TrimStrings as BaseTrimStrings;
use Illuminate\Http\Request;
use Override;

class TrimStrings extends BaseTrimStrings
{
    private ?string $keptKey = null;

    /**
     * @param  Request  $request
     * @param  Closure(Request): mixed  $next
     */
    #[Override]
    public function handle($request, Closure $next): mixed
    {
        // Markdown, where an indented first line or a closing newline is part of the text.
        $this->keptKey = match (true) {
            ! in_array($request->method(), ['POST', 'PUT'], true) => null,
            preg_match('#^(api/v1/)?vaults/[^/]+/knowledge/notes(/[^/]+)?$#', $request->path()) === 1 => 'body',
            preg_match('#^api/v1/vaults/[^/]+/tasks(/[^/]+)?$#', $request->path()) === 1 => 'description',
            default => null,
        };

        return parent::handle($request, $next);
    }

    /**
     * @param  string  $key
     */
    #[Override]
    protected function transform($key, $value): mixed
    {
        if ($this->keptKey !== null && $key === $this->keptKey) {
            return $value;
        }

        return parent::transform($key, $value);
    }
}
