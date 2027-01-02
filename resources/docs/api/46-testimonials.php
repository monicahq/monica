<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\ViewModels\Docs\ApiDocsFields;
use App\ViewModels\Docs\ApiDocsViewModel;

$base = ApiDocsViewModel::baseUrl();

$testimonial = [
    'type' => 'testimonial',
    'id' => '7c1e5a90-2b3d-4f68-8e14-c9a0d5f37b21',
    'attributes' => [
        'display_name' => 'Pam B.',
        'body' => 'I keep a note on everyone I care about.',
        'website' => 'https://pam.example',
        'has_photo' => false,
        'moderation_status' => 'pending',
        'publication_status' => 'unpublished',
        'rejection_reason' => null,
        'version' => 1,
        'consent_destination' => 'monicahq.com',
        'submitted_at' => 1791547200,
        'consented_at' => 1791547200,
        'approved_at' => null,
        'published_at' => null,
        'withdrawn_at' => null,
    ],
    'links' => ['self' => $base.'/testimonial'],
];

$attributes = [
    ['name' => 'display_name', 'type' => 'string', 'description' => 'The only name ever shown with the testimonial. It can differ from the name of the account.'],
    ['name' => 'body', 'type' => 'string', 'description' => 'The testimonial, as plain text. Escape it before displaying it.'],
    ['name' => 'website', 'type' => 'string', 'description' => 'The address the author chose to show, starting with http or https, or null.'],
    ['name' => 'has_photo', 'type' => 'boolean', 'description' => 'Whether the testimonial carries a photo. Read it from the photo endpoint.'],
    ['name' => 'moderation_status', 'type' => 'string', 'description' => 'pending, approved or rejected.'],
    ['name' => 'publication_status', 'type' => 'string', 'description' => 'unpublished, published or removal_requested. A testimonial waiting for removal can no longer be edited, approved or published.'],
    ['name' => 'rejection_reason', 'type' => 'string', 'description' => 'Why an administrator did not approve it, or null.'],
    ['name' => 'version', 'type' => 'integer', 'description' => 'Starts at 1 and rises with every edit. The agreement given covers exactly this version.'],
    ['name' => 'consent_destination', 'type' => 'string', 'description' => 'The website the agreement to publish names, always monicahq.com.'],
    ['name' => 'submitted_at', 'type' => 'timestamp', 'description' => 'When this version was submitted, as a count of seconds since 1970.'],
    ['name' => 'consented_at', 'type' => 'timestamp', 'description' => 'When the agreement to publish this version was recorded, as a count of seconds since 1970.'],
    ['name' => 'approved_at', 'type' => 'timestamp', 'description' => 'When an administrator approved it, or null.'],
    ['name' => 'published_at', 'type' => 'timestamp', 'description' => 'When an administrator marked it as published, or null.'],
    ['name' => 'withdrawn_at', 'type' => 'timestamp', 'description' => 'When the author withdrew it after it was published, or null.'],
];

$formParams = [
    ['name' => 'display_name', 'type' => 'string', 'required' => true, 'description' => 'The name to show, up to 100 characters.', 'example' => 'Pam B.'],
    ['name' => 'body', 'type' => 'string', 'required' => true, 'description' => 'The testimonial, as plain text, up to 1,000 characters.', 'example' => 'I keep a note on everyone I care about.'],
    ['name' => 'website', 'type' => 'string', 'required' => false, 'description' => 'An address starting with https:// or http://, up to 2,048 characters. Anything else answers 422 on website.', 'example' => 'https://pam.example'],
    ['name' => 'photo', 'type' => 'file', 'required' => false, 'description' => 'A jpeg, png or webp image of at most 2 MB. It is separate from the photo of the account, and kept private until the testimonial is published.'],
    ['name' => 'consent', 'type' => 'boolean', 'required' => true, 'description' => 'Must be true: the author agrees that the testimonial, the display name and the photo and website provided may be published on monicahq.com, and may withdraw it at any time. Anything else answers 422 on consent.', 'example' => true],
];

$switchedOff = 'While testimonials are switched off for this instance, a submission or an edit answers 422 on testimonial. Reading, withdrawing and deleting keep working.';

$rateLimit = 'Sixty requests per minute, per user, shared by every key and device.';

$writeLimit = 'Three requests per minute and ten per hour, per user, for sending or editing a testimonial.';

return [
    'name' => 'Testimonials',
    'description' => 'Share a few words about Monica. An administrator of the instance reads it and, once approved, adds it by hand to the website. Nothing is published without the agreement given with the testimonial, and the author can withdraw it at any time. Each user has one testimonial at a time.',
    'sections' => [
        [
            'id' => 'testimonial-show',
            'testimonials' => true,
            'returnFields' => ApiDocsFields::one('testimonial', 'testimonial', $attributes),
            'title' => 'Get your testimonial',
            'label' => 'Get it',
            'method' => 'GET',
            'path' => '/testimonial',
            'description' => 'Return the testimonial of the signed in user, and where it stands.',
            'rateLimit' => $rateLimit,
            'returns' => 'The testimonial object. 404 when the user wrote none.',
            'response' => ['data' => $testimonial],
        ],
        [
            'id' => 'testimonial-create',
            'testimonials' => true,
            'returnFields' => ApiDocsFields::one('testimonial', 'testimonial', $attributes),
            'title' => 'Share a testimonial',
            'label' => 'Share one',
            'method' => 'POST',
            'path' => '/testimonial',
            'description' => 'Send a testimonial. It starts pending and unpublished, the agreement is recorded with its moment, and the administrators are emailed.',
            'body' => ['Send the form as multipart form data when you attach a photo. A user who already has a testimonial answers 422 on testimonial. '.$switchedOff],
            'rateLimit' => $writeLimit,
            'bodyParams' => $formParams,
            'returns' => 'The testimonial object.',
            'responseStatus' => 201,
            'response' => ['data' => $testimonial],
        ],
        [
            'id' => 'testimonial-revisions-create',
            'testimonials' => true,
            'returnFields' => ApiDocsFields::one('testimonial', 'testimonial', $attributes),
            'title' => 'Edit and send a testimonial again',
            'label' => 'Edit it',
            'method' => 'POST',
            'path' => '/testimonial/revisions',
            'description' => 'Change the words and send them for review again, with a new agreement. An approval is lost. When the version published on the website is edited, it waits in the removal queue of the administrators and the new words become a new testimonial, which cannot be published before that removal is confirmed.',
            'body' => ['This is a POST rather than a PUT because PHP reads an uploaded file on a POST and on nothing else. A testimonial waiting for its removal answers 422 on testimonial. '.$switchedOff],
            'rateLimit' => $writeLimit,
            'bodyParams' => [
                ...$formParams,
                ['name' => 'remove_photo', 'type' => 'boolean', 'required' => false, 'description' => 'True to delete the photo the testimonial carries. Ignored when a new photo is sent.', 'example' => false],
            ],
            'returns' => 'The testimonial object as it stands now.',
            'response' => ['data' => [...$testimonial, 'attributes' => [...$testimonial['attributes'], 'version' => 2]]],
        ],
        [
            'id' => 'testimonial-destroy',
            'testimonials' => true,
            'title' => 'Withdraw your testimonial',
            'label' => 'Withdraw it',
            'method' => 'DELETE',
            'path' => '/testimonial',
            'description' => 'Take the testimonial back. One that was never published is deleted at once with its photo. A published one has its agreement revoked now, joins the removal queue of the administrators, and is deleted once they confirm it is off the website.',
            'body' => ['A testimonial already waiting for its removal answers 422 on testimonial. This works while testimonials are switched off.'],
            'rateLimit' => $rateLimit,
            'returns' => 'Nothing at all. 404 when the user wrote none.',
            'responseStatus' => 204,
        ],
        [
            'id' => 'testimonial-photo-show',
            'testimonials' => true,
            'title' => 'Download your testimonial photo',
            'label' => 'Download the photo',
            'method' => 'GET',
            'path' => '/testimonial/photo',
            'description' => 'Return the photo of the testimonial of the signed in user.',
            'body' => ['This endpoint does not answer in JSON. The body is the image, as webp.'],
            'rateLimit' => $rateLimit,
            'returns' => 'The image. 404 when there is no testimonial or it carries no photo.',
            'responseMediaType' => 'image/webp',
            'responseIsFile' => true,
        ],
    ],
];
