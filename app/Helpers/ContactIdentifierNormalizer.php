<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Helpers;

use App\Enums\FieldTypeEnum;
use Egulias\EmailValidator\EmailValidator;
use Egulias\EmailValidator\Validation\RFCValidation;
use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;

class ContactIdentifierNormalizer
{
    public static function normalize(FieldTypeEnum $type, #[\SensitiveParameter] string $value, ?string $country = null): ?string
    {
        $value = mb_trim($value);

        return match ($type) {
            FieldTypeEnum::Email => $country === null && strlen($value) <= 254 && preg_match('/[\r\n]/', $value) === 0
                && new EmailValidator()->isValid($value, new RFCValidation)
                ? mb_strtolower($value)
                : null,
            FieldTypeEnum::Phone => self::phone($value, $country),
            default => null,
        };
    }

    public static function key(FieldTypeEnum $type, string $normalized): string
    {
        return hash('sha256', $type->value."\0".$normalized);
    }

    public static function storedKey(string $type, ?string $value): ?string
    {
        $fieldType = FieldTypeEnum::tryFrom($type);

        if ($fieldType === null || $value === null) {
            return null;
        }

        $normalized = self::normalize($fieldType, $value);

        return $normalized === null ? null : self::key($fieldType, $normalized);
    }

    private static function phone(#[\SensitiveParameter] string $value, ?string $country): ?string
    {
        if (preg_match('~^\+?[0-9\s()./-]+$~Du', $value) !== 1) {
            return null;
        }

        $international = str_starts_with($value, '+');

        if (! $international && $country === null) {
            return null;
        }

        $numbers = PhoneNumberUtil::getInstance();
        $country = $country === null ? null : strtoupper($country);

        if ($country !== null && (! in_array($country, CountryCodes::known(), true) || ! in_array($country, $numbers->getSupportedRegions(), true))) {
            return null;
        }

        try {
            $number = $numbers->parse($value, $international ? null : $country);
        } catch (NumberParseException) {
            return null;
        }

        if (! $numbers->isValidNumber($number) || ($country !== null && ! $numbers->isValidNumberForRegion($number, $country))) {
            return null;
        }

        return $numbers->format($number, PhoneNumberFormat::E164);
    }
}
