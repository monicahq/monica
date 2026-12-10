<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\Actions;

use App\Enums\AccountImportOutcomeEnum;
use App\Enums\AccountImportReasonEnum;
use App\Enums\AccountImportSourceEnum;
use App\Exceptions\ImportFileIsNotReadable;
use App\Helpers\FlagState;
use App\Http\Dav\VCardReader;
use App\Models\AccountImport;
use App\Models\AccountImportItem;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Read a vCard file once into the items an import writes later: one item per card, whether it can be
 * imported or is left out with its reason. The file is cut on its marker lines without parsing, so
 * one damaged card costs one card and never the file. Nothing reaches a vault here.
 */
class ReadVCardFile
{
    private const int ITEMS_PER_INSERT = 75;

    private const int BYTES_PER_INSERT = 4_000_000;

    private int $number = 0;

    private int $waitingBytes = 0;

    private int $importable = 0;

    /** @var array<string, array{found: int, left_out: int}> */
    private array $summary = [];

    /** @var list<array<string, mixed>> */
    private array $waitingItems = [];

    public function __construct(
        private readonly AccountImport $import,
    ) {}

    public function execute(): void
    {
        $stream = Storage::disk($this->import->disk)->readStream($this->import->path);

        if (! is_resource($stream)) {
            throw new ImportFileIsNotReadable(__('The uploaded file is no longer there. Upload it again.'));
        }

        try {
            $this->import->items()->delete();

            $this->cutIntoCards($stream);
            $this->insertTheWaitingItems();
        } finally {
            fclose($stream);
        }

        if ($this->importable === 0) {
            throw new ImportFileIsNotReadable(__('No card of this file can be imported.'));
        }

        $this->import->summary = $this->summary;
        $this->import->source_references = null;
        $this->import->source_format = AccountImportSourceEnum::VCard;
        $this->import->me_source_uuid = null;
        $this->import->items_total = $this->import->items()->whereNull('outcome')->count();
        $this->import->save();
    }

    /** @param resource $stream */
    private function cutIntoCards($stream): void
    {
        $lines = null;
        $first = true;

        while (($line = fgets($stream)) !== false) {
            if ($first) {
                $line = (string) preg_replace('/^\xEF\xBB\xBF/', '', $line);
                $first = false;
            }

            $text = rtrim($line, "\r\n");
            $marker = mb_strtoupper(mb_trim($text));

            if ($marker === 'BEGIN:VCARD') {
                if ($lines !== null) {
                    $this->readACard($lines, complete: false);
                }

                $lines = [$text];

                continue;
            }

            if ($lines === null) {
                if (mb_trim($text) !== '') {
                    $lines = [];
                    $this->readACard([$text], complete: false);
                    $lines = null;
                }

                continue;
            }

            $lines[] = $text;

            if ($marker === 'END:VCARD') {
                $this->readACard($lines, complete: true);
                $lines = null;
            }
        }

        if ($lines !== null) {
            $this->readACard($lines, complete: false);
        }
    }

    /** @param list<string> $lines */
    private function readACard(array $lines, bool $complete): void
    {
        $this->number++;
        $card = implode("\r\n", $lines)."\r\n";

        if (! $complete) {
            $this->add('contact', null, null, null, AccountImportReasonEnum::CardNotReadable);

            return;
        }

        try {
            $reader = new VCardReader($card);
            $name = $this->nameOf($reader);
        } catch (Throwable) {
            $this->add('contact', null, null, null, AccountImportReasonEnum::CardNotReadable);

            return;
        }

        $uid = mb_trim((string) $reader->first('UID')?->getValue());
        $uid = $uid === '' || mb_strlen($uid) > 64 ? null : $uid;

        if (mb_strtolower((string) $reader->first('KIND')?->getValue()) === 'group') {
            $this->add('group', $uid, null, $name, AccountImportReasonEnum::GroupCardNotImported);

            return;
        }

        if ($name === null) {
            $this->add('contact', $uid, null, null, AccountImportReasonEnum::CardWithoutAName);

            return;
        }

        $photoBytes = $this->countThePhoto($reader);

        $this->count('contact_fields', count($reader->propertiesOf('EMAIL')) + count($reader->propertiesOf('TEL')) + count($reader->propertiesOf('URL')));
        $this->count('addresses', count($reader->propertiesOf('ADR')));
        $this->count('values_kept_on_cards', $reader->valuesWithNoField());

        $this->add('contact', $uid, [
            'card' => base64_encode($card),
            'photo_bytes' => $photoBytes,
        ], $name);
    }

    private function countThePhoto(VCardReader $reader): int
    {
        if ($reader->first('PHOTO') === null) {
            return 0;
        }

        $bytes = $reader->photo();
        $kept = $bytes !== null && FlagState::isOn('file-upload', $this->import->account);

        $this->summary['photos'] ??= ['found' => 0, 'left_out' => 0];
        $this->summary['photos']['found']++;
        $this->summary['photos']['left_out'] += $kept ? 0 : 1;

        return $kept ? strlen((string) $bytes) : 0;
    }

    private function count(string $kind, int $amount): void
    {
        if ($amount === 0) {
            return;
        }

        $this->summary[$kind] ??= ['found' => 0, 'left_out' => 0];
        $this->summary[$kind]['found'] += $amount;
    }

    private function nameOf(VCardReader $reader): ?string
    {
        foreach ($reader->nameRepresentations() as $row) {
            if ($row['kind'] === 'phonetic') {
                continue;
            }

            $name = mb_trim((string) ($row['formatted_name'] ?? implode(' ', array_filter([
                $row['prefix'], $row['given_name'], $row['additional_name'], $row['family_name'], $row['suffix'],
            ]))));

            if ($name !== '') {
                return $name;
            }
        }

        $candidates = [
            $reader->first('ORG')?->getParts()[0] ?? null,
            $reader->nickname(),
            $reader->first('EMAIL')?->getValue(),
            $reader->first('TEL')?->getValue(),
        ];

        foreach ($candidates as $candidate) {
            $name = mb_trim((string) $candidate);

            if ($name !== '') {
                return $name;
            }
        }

        return null;
    }

    /** @param array<string, mixed>|null $payload */
    private function add(string $kind, ?string $sourceUuid, ?array $payload, ?string $name, ?AccountImportReasonEnum $leftOutBecause = null): void
    {
        $this->summary['contacts'] ??= ['found' => 0, 'left_out' => 0];

        if ($kind === 'group') {
            $this->summary['groups'] ??= ['found' => 0, 'left_out' => 0];
            $this->summary['groups']['found']++;
            $this->summary['groups']['left_out']++;
        } else {
            $this->summary['contacts']['found']++;
            $this->summary['contacts']['left_out'] += $leftOutBecause === null ? 0 : 1;
        }

        if ($leftOutBecause === null) {
            $this->importable++;
        }

        $encoded = $payload === null ? null : json_encode($payload, JSON_THROW_ON_ERROR);
        $this->waitingBytes += strlen((string) $encoded);

        $this->waitingItems[] = [
            'account_id' => $this->import->account_id,
            'account_import_id' => $this->import->id,
            'vault_source_uuid' => null,
            'kind' => $kind,
            'source_uuid' => $sourceUuid,
            'name' => $name === null ? null : mb_substr(mb_scrub($name), 0, 255),
            'position' => AccountImportItem::RANKS[$kind] * AccountImportItem::RANK_SPAN + $this->number,
            'payload' => $encoded,
            'outcome' => $leftOutBecause === null ? null : AccountImportOutcomeEnum::LeftOut->value,
            'reason' => $leftOutBecause?->value,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (count($this->waitingItems) >= self::ITEMS_PER_INSERT || $this->waitingBytes >= self::BYTES_PER_INSERT) {
            $this->insertTheWaitingItems();
        }
    }

    private function insertTheWaitingItems(): void
    {
        if ($this->waitingItems === []) {
            return;
        }

        AccountImportItem::query()->insert($this->waitingItems);

        $this->waitingItems = [];
        $this->waitingBytes = 0;
    }
}
