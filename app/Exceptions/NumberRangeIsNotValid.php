<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class NumberRangeIsNotValid extends RuntimeException
{
    /** @param  array<string, mixed>|null  $options */
    public static function inverted(?array $options): self
    {
        return new self(__('validation.gte.numeric', [
            'attribute' => mb_strtolower(__('Largest')),
            'value' => $options['min'] ?? null,
        ]));
    }
}
