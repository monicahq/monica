<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace App\ViewModels\Admin;

use App\Enums\AgentFeedbackStatusEnum;
use App\Enums\ChangelogCommentStatusEnum;
use App\Enums\SupportRequestStatusEnum;
use App\Helpers\TestimonialQueue;
use App\Models\AgentFeedbackReport;
use App\Models\ChangelogComment;
use App\Models\SupportRequest;

class AdminNavigationViewModel
{
    public function supportToHandleCount(): int
    {
        return SupportRequest::query()->where('status', SupportRequestStatusEnum::ToHandle->value)->count();
    }

    public function changelogToReviewCount(): int
    {
        return ChangelogComment::query()->where('status', ChangelogCommentStatusEnum::New->value)->count();
    }

    public function testimonialsWaitingCount(): int
    {
        return TestimonialQueue::waitingCount();
    }

    public function newAgentFeedbackCount(): int
    {
        return AgentFeedbackReport::query()->where('status', AgentFeedbackStatusEnum::New->value)->count();
    }
}
