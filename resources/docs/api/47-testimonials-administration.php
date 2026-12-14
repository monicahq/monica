<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\ViewModels\Docs\ApiDocsFields;
use App\ViewModels\Docs\ApiDocsViewModel;

$base = ApiDocsViewModel::baseUrl();

$testimonialId = '7c1e5a90-2b3d-4f68-8e14-c9a0d5f37b21';

$testimonial = [
    'type' => 'testimonial',
    'id' => $testimonialId,
    'attributes' => [
        'reference' => 'TES-7C1E5A90',
        'author' => ['name' => 'Pam Beesly', 'email' => 'pam@dundermifflin.test'],
        'author_deleted_at' => null,
        'display_name' => 'Pam B.',
        'body' => 'I keep a note on everyone I care about.',
        'website' => 'https://pam.example',
        'has_photo' => false,
        'moderation_status' => 'pending',
        'publication_status' => 'unpublished',
        'resubmitted_from' => null,
        'rejection_reason' => null,
        'version' => 1,
        'consent_destination' => 'monicahq.com',
        'submitted_at' => 1791547200,
        'consented_at' => 1791547200,
        'consent_revoked_at' => null,
        'approved_at' => null,
        'rejected_at' => null,
        'published_at' => null,
        'withdrawn_at' => null,
    ],
    'links' => ['self' => $base.'/admin/testimonials/'.$testimonialId],
];

$detailed = [...$testimonial, 'attributes' => [
    ...$testimonial['attributes'],
    'events' => [['kind' => 'submitted', 'by' => null, 'at' => 1791547200]],
    'for_the_website' => ['quote' => 'I keep a note on everyone I care about.', 'name' => 'Pam B.', 'website' => 'https://pam.example', 'avatar' => null],
]];

$attributes = [
    ['name' => 'reference', 'type' => 'string', 'description' => 'The short reference administrators quote, such as TES-7C1E5A90.'],
    ['name' => 'author', 'type' => 'object', 'description' => 'The user who wrote it, or null once their account is deleted.'],
    ['name' => 'author.name', 'type' => 'string', 'description' => 'Their name on the account.'],
    ['name' => 'author.email', 'type' => 'string', 'description' => 'Their email address. It is never part of what the website may show.'],
    ['name' => 'author_deleted_at', 'type' => 'timestamp', 'description' => 'When the account of the author was deleted, as a count of seconds since 1970, or null.'],
    ['name' => 'display_name', 'type' => 'string', 'description' => 'The only name ever shown with the testimonial.'],
    ['name' => 'body', 'type' => 'string', 'description' => 'The words, as plain text. Escape them before displaying them. An administrator cannot change them.'],
    ['name' => 'website', 'type' => 'string', 'description' => 'The address the author chose to show, or null.'],
    ['name' => 'has_photo', 'type' => 'boolean', 'description' => 'Whether it carries a photo, kept private until published.'],
    ['name' => 'moderation_status', 'type' => 'string', 'description' => 'pending, approved or rejected.'],
    ['name' => 'publication_status', 'type' => 'string', 'description' => 'unpublished, published or removal_requested.'],
    ['name' => 'resubmitted_from', 'type' => 'string', 'description' => 'rejected or approved when this version comes from an edit of such a testimonial, otherwise null.'],
    ['name' => 'rejection_reason', 'type' => 'string', 'description' => 'The reason shown to the author, or null.'],
    ['name' => 'version', 'type' => 'integer', 'description' => 'Rises with every edit. A decision names the version it read.'],
    ['name' => 'consent_destination', 'type' => 'string', 'description' => 'The website the agreement names, always monicahq.com.'],
    ['name' => 'submitted_at', 'type' => 'timestamp', 'description' => 'When this version was submitted, as a count of seconds since 1970.'],
    ['name' => 'consented_at', 'type' => 'timestamp', 'description' => 'When the agreement for this version was recorded, as a count of seconds since 1970.'],
    ['name' => 'consent_revoked_at', 'type' => 'timestamp', 'description' => 'When the author took the agreement back, or null.'],
    ['name' => 'approved_at', 'type' => 'timestamp', 'description' => 'When it was last approved, or null.'],
    ['name' => 'rejected_at', 'type' => 'timestamp', 'description' => 'When it was last rejected, or null.'],
    ['name' => 'published_at', 'type' => 'timestamp', 'description' => 'When it was marked as published, or null.'],
    ['name' => 'withdrawn_at', 'type' => 'timestamp', 'description' => 'When the author withdrew it after it was published, or null.'],
];

$detailAttributes = [
    ...$attributes,
    ['name' => 'events', 'type' => 'array', 'description' => 'What happened to it, the oldest first.'],
    ['name' => 'events[]', 'type' => 'object', 'description' => 'One event.'],
    ['name' => 'events[].kind', 'type' => 'string', 'description' => 'submitted, resubmitted, approved, rejected, published or withdrawn.'],
    ['name' => 'events[].by', 'type' => 'string', 'description' => 'The name of the administrator, or null when the author did it.'],
    ['name' => 'events[].at', 'type' => 'timestamp', 'description' => 'When it happened, as a count of seconds since 1970.'],
    ['name' => 'for_the_website', 'type' => 'object', 'description' => 'Exactly what the website may show, and nothing about the author.'],
    ['name' => 'for_the_website.quote', 'type' => 'string', 'description' => 'The words.'],
    ['name' => 'for_the_website.name', 'type' => 'string', 'description' => 'The display name.'],
    ['name' => 'for_the_website.website', 'type' => 'string', 'description' => 'The address, or null.'],
    ['name' => 'for_the_website.avatar', 'type' => 'string', 'description' => 'The file name to give the photo, or null when there is none.'],
];

$identifier = [
    ['name' => 'testimonial', 'type' => 'uuid', 'required' => true, 'description' => 'The id of the testimonial, of any user on the instance.'],
];

$administrationNote = 'Only an administrator of this instance can use this endpoint, and only with an API key that carries the administration scope by name. Anybody else, including an administrator whose key lacks the scope, answers 404. It keeps working while testimonials are switched off.';

$rateLimit = 'Sixty requests per minute, per user, shared by every key and device.';

$versionParam = ['name' => 'version', 'type' => 'integer', 'required' => true, 'description' => 'The version you read. When the author edited the testimonial since, it answers 422 on testimonial and nothing changes.', 'example' => 1];

return [
    'name' => 'Testimonials administration',
    'description' => 'Read the testimonials of every user, approve or reject them, record that one is on the website, and confirm the removal of one its author took back. Approving does not publish. Publishing is manual, so marking a testimonial as published only records it.',
    'sections' => [
        [
            'id' => 'admin-testimonials-index',
            'testimonials' => true,
            'returnFields' => [
                ...ApiDocsFields::page('testimonial', 'testimonial', 'testimonials', $attributes),
                ['name' => 'meta.view', 'type' => 'string', 'description' => 'The view the list shows.'],
                ['name' => 'meta.counts', 'type' => 'object', 'description' => 'How many testimonials each view holds.'],
                ['name' => 'meta.counts.pending', 'type' => 'integer', 'description' => 'Waiting for review.'],
                ['name' => 'meta.counts.approved', 'type' => 'integer', 'description' => 'Approved and not published.'],
                ['name' => 'meta.counts.published', 'type' => 'integer', 'description' => 'Published.'],
                ['name' => 'meta.counts.rejected', 'type' => 'integer', 'description' => 'Rejected.'],
                ['name' => 'meta.counts.removals', 'type' => 'integer', 'description' => 'Waiting to be removed from the website.'],
            ],
            'title' => 'List testimonials',
            'label' => 'List testimonials',
            'method' => 'GET',
            'path' => '/admin/testimonials',
            'description' => 'List the testimonials of one view, the oldest first.',
            'body' => [$administrationNote],
            'rateLimit' => $rateLimit,
            'queryParams' => [
                ['name' => 'view', 'type' => 'string', 'required' => false, 'description' => 'pending, approved, published, rejected or removals. Any other value is taken as pending.', 'default' => 'pending', 'example' => 'removals'],
                ['name' => 'page', 'type' => 'integer', 'required' => false, 'description' => 'Which page to answer with.', 'default' => '1', 'example' => 2],
                ['name' => 'per_page', 'type' => 'integer', 'required' => false, 'description' => 'How many records one page holds, between 1 and 100. A number outside the range is brought back into it rather than refused.', 'default' => '25', 'example' => 25],
            ],
            'returns' => 'A page of testimonial objects, how many there are, and in meta.counts how many each view holds.',
            'response' => [
                'data' => [$testimonial],
                'meta' => ['view' => 'pending', 'page' => 1, 'per_page' => 25, 'total' => 1, 'counts' => ['pending' => 1, 'approved' => 0, 'published' => 0, 'rejected' => 0, 'removals' => 0]],
            ],
        ],
        [
            'id' => 'admin-testimonials-show',
            'testimonials' => true,
            'returnFields' => ApiDocsFields::one('testimonial', 'testimonial', $detailAttributes),
            'title' => 'Get a testimonial',
            'label' => 'Get a testimonial',
            'method' => 'GET',
            'path' => '/admin/testimonials/{testimonial}',
            'examplePath' => '/admin/testimonials/'.$testimonialId,
            'description' => 'Return one testimonial with its history and the block the website may show.',
            'body' => [$administrationNote],
            'rateLimit' => $rateLimit,
            'pathParams' => $identifier,
            'returns' => 'The testimonial object. An id that matches none answers 404.',
            'response' => ['data' => $detailed],
        ],
        [
            'id' => 'admin-testimonials-approval-create',
            'testimonials' => true,
            'returnFields' => ApiDocsFields::one('testimonial', 'testimonial', $attributes),
            'title' => 'Approve a testimonial',
            'label' => 'Approve it',
            'method' => 'POST',
            'path' => '/admin/testimonials/{testimonial}/approval',
            'examplePath' => '/admin/testimonials/'.$testimonialId.'/approval',
            'description' => 'Approve a testimonial that waits for review. It does not publish it. The author is emailed, and the decision is written to the administrator log.',
            'body' => [$administrationNote, 'Only a pending testimonial can be approved. Any other answers 422 on testimonial.'],
            'rateLimit' => $rateLimit,
            'pathParams' => $identifier,
            'bodyParams' => [$versionParam],
            'returns' => 'The testimonial object as it stands now.',
            'response' => ['data' => [...$testimonial, 'attributes' => [...$testimonial['attributes'], 'moderation_status' => 'approved', 'approved_at' => 1791550800]]],
        ],
        [
            'id' => 'admin-testimonials-rejection-create',
            'testimonials' => true,
            'returnFields' => ApiDocsFields::one('testimonial', 'testimonial', $attributes),
            'title' => 'Reject a testimonial',
            'label' => 'Reject it',
            'method' => 'POST',
            'path' => '/admin/testimonials/{testimonial}/rejection',
            'examplePath' => '/admin/testimonials/'.$testimonialId.'/rejection',
            'description' => 'Reject a testimonial that waits for review, with a reason its author reads. The author is emailed, and may edit it and send it again.',
            'body' => [$administrationNote, 'Only a pending testimonial can be rejected. Any other answers 422 on testimonial.'],
            'rateLimit' => $rateLimit,
            'pathParams' => $identifier,
            'bodyParams' => [
                $versionParam,
                ['name' => 'reason', 'type' => 'string', 'required' => true, 'description' => 'Why it is not approved, up to 1,000 characters. A reason left empty answers 422 on reason.', 'example' => 'Please say more about how you use it.'],
            ],
            'returns' => 'The testimonial object as it stands now.',
            'response' => ['data' => [...$testimonial, 'attributes' => [...$testimonial['attributes'], 'moderation_status' => 'rejected', 'rejection_reason' => 'Please say more about how you use it.', 'rejected_at' => 1791550800]]],
        ],
        [
            'id' => 'admin-testimonials-publication-create',
            'testimonials' => true,
            'returnFields' => ApiDocsFields::one('testimonial', 'testimonial', $attributes),
            'title' => 'Mark a testimonial as published',
            'label' => 'Mark as published',
            'method' => 'POST',
            'path' => '/admin/testimonials/{testimonial}/publication',
            'examplePath' => '/admin/testimonials/'.$testimonialId.'/publication',
            'bodyParams' => [$versionParam],
            'description' => 'Record that an approved testimonial is now on the website. Nothing is published by this call: add it to the website by hand first.',
            'body' => [$administrationNote, 'Only an approved, unpublished testimonial can be marked. While an earlier version of the same author still waits for its removal, it answers 422 on testimonial.'],
            'rateLimit' => $rateLimit,
            'pathParams' => $identifier,
            'returns' => 'The testimonial object as it stands now.',
            'response' => ['data' => [...$testimonial, 'attributes' => [...$testimonial['attributes'], 'moderation_status' => 'approved', 'publication_status' => 'published', 'approved_at' => 1791550800, 'published_at' => 1791554400]]],
        ],
        [
            'id' => 'admin-testimonials-destroy',
            'testimonials' => true,
            'title' => 'Confirm the removal of a testimonial',
            'label' => 'Confirm the removal',
            'method' => 'DELETE',
            'path' => '/admin/testimonials/{testimonial}',
            'examplePath' => '/admin/testimonials/'.$testimonialId,
            'description' => 'Confirm that a testimonial its author took back is off the website. Its text, its history and its photo are deleted for good.',
            'body' => [$administrationNote, 'Only a testimonial waiting for its removal can be deleted here. Any other answers 422 on testimonial.'],
            'rateLimit' => $rateLimit,
            'pathParams' => $identifier,
            'returns' => 'Nothing at all.',
            'responseStatus' => 204,
        ],
        [
            'id' => 'admin-testimonials-photo-show',
            'testimonials' => true,
            'title' => 'Download the photo of a testimonial',
            'label' => 'Download the photo',
            'method' => 'GET',
            'path' => '/admin/testimonials/{testimonial}/photo',
            'examplePath' => '/admin/testimonials/'.$testimonialId.'/photo',
            'description' => 'Return the photo of a testimonial, named after its author as the website expects it.',
            'body' => [$administrationNote, 'This endpoint does not answer in JSON. The body is the image, as webp.'],
            'rateLimit' => $rateLimit,
            'pathParams' => $identifier,
            'returns' => 'The image. A testimonial without a photo answers 404.',
            'responseMediaType' => 'image/webp',
            'responseIsFile' => true,
        ],
    ],
];
