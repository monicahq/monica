<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin;

use App\Models\SupportIssueLink;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/**
 * A GitHub issue a support request waits on, as the administrators reach it.
 *
 * @mixin SupportIssueLink
 */
class SupportIssueLinkResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'type' => 'support_issue_link',
            'id' => $this->uuid,
            'attributes' => [
                'reference' => $this->reference,
                'url' => $this->url,
                'linked_by' => $this->user_name,
                'linked_at' => $this->created_at->timestamp,
            ],
        ];
    }
}
