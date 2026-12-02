<?php

declare(strict_types=1);

namespace App\Rules;

use App\Helpers\FieldSettingsCatalogue;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;
use Override;

class OrderedNumberRange implements ValidationRule
{
    /** @param  Closure(string, string|null=): PotentiallyTranslatedString  $fail */
    #[Override]
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_array($value) || ! FieldSettingsCatalogue::numberRangeIsInverted($value)) {
            return;
        }

        $fail('validation.gte.numeric')->translate([
            'attribute' => mb_strtolower(__('Largest')),
            'value' => $value['min'],
        ]);
    }
}
