<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Admin;

use App\Enums\EmailDeliveryStatusEnum;
use App\Enums\MarketplaceVersionStatusEnum;
use App\Enums\NumberFormatEnum;
use App\Helpers\AvailableLocales;
use App\Helpers\StorageSize;
use App\Models\Account;
use App\Models\Contact;
use App\Models\EmailSent;
use App\Models\MarketplaceListingVersion;
use App\Models\User;
use App\Models\Vault;
use Carbon\CarbonImmutable;

class OverviewViewModel
{
    public const int SIGNED_IN_DAYS = 7;

    private const string COUNT_MARK = "\u{E000}";

    public function __construct(
        private readonly User $user,
        private readonly string $period = '30',
    ) {}

    public function acquisition(): OverviewAcquisition
    {
        return once(fn (): OverviewAcquisition => new OverviewAcquisition(user: $this->user, period: $this->period));
    }

    public function period(): string
    {
        return $this->period;
    }

    public function countedAtMoment(): CarbonImmutable
    {
        return once(fn (): CarbonImmutable => CarbonImmutable::now($this->user->timezone));
    }

    public function countedAt(): string
    {
        return $this->user->time_format->format($this->countedAtMoment());
    }

    public function accountCount(): int
    {
        return once(fn (): int => Account::query()->count());
    }

    public function userCount(): int
    {
        return once(fn (): int => User::query()->count());
    }

    public function vaultCount(): int
    {
        return once(fn (): int => Vault::query()->count());
    }

    public function contactCount(): int
    {
        return once(fn (): int => Contact::query()->count());
    }

    public function storageUsed(): string
    {
        return StorageSize::readable($this->storageUsedInBytes());
    }

    public function storageUsedInBytes(): int
    {
        return once(fn (): int => (int) Account::query()->sum('storage_used_in_bytes'));
    }

    public function signedInRecently(): int
    {
        return once(fn (): int => User::query()
            ->where('last_login_at', '>=', now()->subDays(self::SIGNED_IN_DAYS))
            ->count());
    }

    public function awaitingModeration(): int
    {
        return once(fn (): int => MarketplaceListingVersion::query()
            ->where('status', MarketplaceVersionStatusEnum::Submitted)
            ->count());
    }

    public function nothingWaits(): bool
    {
        return $this->awaitingModeration() === 0;
    }

    public function moderationTitle(): string
    {
        if ($this->nothingWaits()) {
            return __('Nothing is waiting for you');
        }

        return trans_choice(':count marketplace submission is waiting for a decision.|:count marketplace submissions are waiting for a decision.', $this->awaitingModeration());
    }

    public function moderationBody(): string
    {
        if ($this->nothingWaits()) {
            return __('The moderation queue is empty. Submissions people send in will appear here when they need a decision.');
        }

        return __('Open the moderation queue to approve or reject them.');
    }

    public function signedInShare(): int
    {
        if ($this->accountCount() === 0 || $this->signedInRecently() === 0) {
            return 0;
        }

        return min(100, max(1, (int) round($this->signedInRecently() / $this->accountCount() * 100)));
    }

    /**
     * The sentence the figure of people who signed in stands in, cut at the place of the figure, so
     * the screen can print the figure large between the two halves wherever the language puts it.
     *
     * @return array{before: string, after: string}
     */
    public function signedInSentence(): array
    {
        $sentence = trans_choice(':count account signed in during the last :days days|:count accounts signed in during the last :days days', $this->signedInRecently(), [
            'count' => self::COUNT_MARK,
            'days' => self::SIGNED_IN_DAYS,
        ]);

        if (! str_contains($sentence, self::COUNT_MARK)) {
            return ['before' => '', 'after' => $sentence];
        }

        [$before, $after] = explode(self::COUNT_MARK, $sentence, 2);

        return ['before' => $before, 'after' => $after];
    }

    public function signedInShareSentence(): string
    {
        if ($this->signedInRecently() === 0) {
            return __('Nobody signed in during that time.');
        }

        return trans_choice('That is :percent of the :count account on this instance.|That is :percent of the :count accounts on this instance.', $this->accountCount(), [
            'percent' => $this->signedInShare().'%',
            'count' => $this->numberFormat()->format($this->accountCount(), 0),
        ]);
    }

    /** @return array<string, int> */
    public function emailsSentByStatus(): array
    {
        return once(fn (): array => [
            EmailDeliveryStatusEnum::Delivered->value => EmailSent::query()
                ->whereNull('complained_at')
                ->whereNull('bounced_at')
                ->whereNotNull('delivered_at')
                ->count(),
            EmailDeliveryStatusEnum::Bounced->value => EmailSent::query()
                ->whereNull('complained_at')
                ->whereNotNull('bounced_at')
                ->count(),
            EmailDeliveryStatusEnum::Complained->value => EmailSent::query()
                ->whereNotNull('complained_at')
                ->count(),
            EmailDeliveryStatusEnum::Sent->value => EmailSent::query()
                ->whereNull('complained_at')
                ->whereNull('bounced_at')
                ->whereNull('delivered_at')
                ->count(),
        ]);
    }

    public function emailsSentCount(): int
    {
        return array_sum($this->emailsSentByStatus());
    }

    /** @return array<string, float> */
    public function emailShares(): array
    {
        $total = $this->emailsSentCount();

        return array_map(
            fn (int $count): float => $total === 0 ? 0.0 : round($count / $total * 100, 1),
            $this->emailsSentByStatus(),
        );
    }

    public function deliveredShare(): ?string
    {
        $total = $this->emailsSentCount();

        if ($total === 0) {
            return null;
        }

        $tenths = intdiv($this->emailsSentByStatus()[EmailDeliveryStatusEnum::Delivered->value] * 1000, $total);

        return $this->numberFormat()->format($tenths / 10, 1).'%';
    }

    public function deliveredSentence(): string
    {
        return trans_choice('of the :count email sent was delivered|of the :count emails sent were delivered', $this->emailsSentCount(), [
            'count' => $this->numberFormat()->format($this->emailsSentCount(), 0),
        ]);
    }

    /** @return list<array{label: string, value: string}> */
    public function holds(): array
    {
        $format = fn (int $number): string => $this->numberFormat()->format($number, 0);

        return [
            ['label' => __('Accounts'), 'value' => $format($this->accountCount())],
            ['label' => __('People'), 'value' => $format($this->userCount())],
            ['label' => __('Vaults'), 'value' => $format($this->vaultCount())],
            ['label' => __('Contacts'), 'value' => $format($this->contactCount())],
            ['label' => __('Storage held'), 'value' => $this->storageUsed()],
            ['label' => __('Emails sent'), 'value' => $format($this->emailsSentCount())],
        ];
    }

    public function emailCountLabel(EmailDeliveryStatusEnum $status): string
    {
        return $this->numberFormat()->format($this->emailsSentByStatus()[$status->value], 0);
    }

    public function emailSummary(): string
    {
        if ($this->emailsSentCount() === 0) {
            return __('No email sent yet.');
        }

        $counts = $this->emailsSentByStatus();

        return trans_choice(':count email sent: :delivered delivered, :bounced bounced, :complained marked as spam, :sent on its way.|:count emails sent: :delivered delivered, :bounced bounced, :complained marked as spam, :sent on its way.', $this->emailsSentCount(), [
            'delivered' => $counts[EmailDeliveryStatusEnum::Delivered->value],
            'bounced' => $counts[EmailDeliveryStatusEnum::Bounced->value],
            'complained' => $counts[EmailDeliveryStatusEnum::Complained->value],
            'sent' => $counts[EmailDeliveryStatusEnum::Sent->value],
        ]);
    }

    public function isEmpty(): bool
    {
        return $this->accountCount() === 0;
    }

    private function numberFormat(): NumberFormatEnum
    {
        return $this->user->number_format
            ?? NumberFormatEnum::tryFrom((string) AvailableLocales::details(app()->getLocale())['number_format'])
            ?? NumberFormatEnum::CommaAndDot;
    }
}
