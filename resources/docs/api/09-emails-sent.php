<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\ViewModels\Docs\ApiDocsFields;
use App\ViewModels\Docs\ApiDocsViewModel;

$base = ApiDocsViewModel::baseUrl();

$delivered = [
    'type' => 'email_sent',
    'id' => '42',
    'attributes' => [
        'email_type' => 'new_login',
        'subject' => 'A sign-in from a new place',
        'email_address' => 'michael.scott@dundermifflin.com',
        'delivery_status' => 'delivered',
        'sent_at' => 1756339200,
        'delivered_at' => 1756339260,
        'bounced_at' => null,
        'complained_at' => null,
        'created_at' => 1756339200,
    ],
    'links' => [
        'self' => $base.'/emails-sent/42',
    ],
];

$bounced = [
    'type' => 'email_sent',
    'id' => '41',
    'attributes' => [
        'email_type' => 'magic_link_created',
        'subject' => 'Your sign-in link',
        'email_address' => 'dwight.schrute@dundermifflin.com',
        'delivery_status' => 'bounced',
        'sent_at' => 1756252800,
        'delivered_at' => null,
        'bounced_at' => 1756252860,
        'complained_at' => null,
        'created_at' => 1756252800,
    ],
    'links' => [
        'self' => $base.'/emails-sent/41',
    ],
];

$withBody = $delivered;
$withBody['attributes'] = array_merge(
    array_slice($delivered['attributes'], 0, 3, true),
    ['body' => 'Somebody just signed in to your account from a device we have not seen before.'],
    array_slice($delivered['attributes'], 3, null, true),
);

$emailAttributes = [
    ['name' => 'email_type', 'type' => 'string', 'description' => 'Which of our emails this was, as a key such as new_login or magic_link_created, up to 255 characters. The keys come from a set the product keeps and adds to as it sends new kinds of mail, so match the ones you care about and let an unfamiliar one through rather than treating it as an error.'],
    ['name' => 'subject', 'type' => 'string', 'description' => 'The subject line as it was sent, of no fixed length, or null for a record written before we kept them.'],
    ['name' => 'email_address', 'type' => 'string', 'description' => 'The address it went to, up to 255 characters. It need not belong to anybody with an account: what matters is that it left on behalf of yours.'],
    ['name' => 'delivery_status', 'type' => 'string', 'description' => 'Where the email got to: one of complained, bounced, delivered or sent. It is the one word you want out of the four moments below, worked out the same way the account screen works it out, and read in that order, so a complaint outranks a bounce and either outranks a delivery when a provider reports them out of order.'],
    ['name' => 'sent_at', 'type' => 'timestamp', 'description' => 'When it left us, as a count of seconds since 1970, or null for a record written before we kept it. This is the moment the list is ordered by.'],
    ['name' => 'delivered_at', 'type' => 'timestamp', 'description' => 'When the provider told us it arrived, as a count of seconds, or null when nobody has told us. Null means we have not heard, not that it failed.'],
    ['name' => 'bounced_at', 'type' => 'timestamp', 'description' => 'When it came back, as a count of seconds, or null when it has not. An email with a moment here reached nobody, whether the receiving server refused it or our provider never managed to send it at all.'],
    ['name' => 'complained_at', 'type' => 'timestamp', 'description' => 'When the recipient marked it as spam, as a count of seconds, or null when they have not. It is a separate fact from a bounce: the address works, the person did not want the email.'],
    ['name' => 'created_at', 'type' => 'timestamp', 'description' => 'When the record was written, as a count of seconds. Usually the same second it was sent, and not the same field.'],
];

$emailBody = ['name' => 'body', 'type' => 'string', 'description' => 'The copy that was sent, or null for a record written before we kept it. It is carried only when one email is read, never on a list row, so that asking for a page never turns into a download. Links and web addresses are removed from the copy before it is kept, so a sign-in link can never be read back.'];

$emailAttributesWithBody = [
    ...array_slice($emailAttributes, 0, 3),
    $emailBody,
    ...array_slice($emailAttributes, 3),
];

return [
    'name' => 'Emails sent',
    'description' => 'Every message the product sent on the account behalf, with what became of it.',
    'sections' => [
        [
            'id' => 'emails-sent-index',
            'returnFields' => ApiDocsFields::page('email_sent', 'email', 'emails', $emailAttributes),
            'title' => 'List emails sent',
            'label' => 'List emails sent',
            'method' => 'GET',
            'path' => '/emails-sent',
            'description' => 'List the emails we sent on behalf of your account, most recently sent first.',
            'body' => [
                'This is the same record the emails screen in your settings shows, which is where to look when somebody says a sign-in link never arrived. Each email carries the four moments that can happen to it, when it left, when it arrived, when it came back and when the recipient marked it as spam, and one word that reads them for you.',
                'The copy of each email is deliberately left out of this list. A page holds twenty five emails by default, and carrying the full text of each would turn a list somebody is scanning into a download. Ask for one email to read what it said.',
                'The record belongs to the account rather than to you personally, so an email we sent to an address that has no account of its own is still listed here.',
                'Nothing here can be written, changed or removed. The record is written as the mail leaves and updated only when the provider tells us what became of it.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'queryParams' => [
                [
                    'name' => 'page',
                    'type' => 'integer',
                    'required' => false,
                    'description' => 'Which page to answer with.',
                    'default' => '1',
                    'example' => 2,
                ],
                [
                    'name' => 'per_page',
                    'type' => 'integer',
                    'required' => false,
                    'description' => 'How many emails one page holds, between 1 and 100. A number outside the range is brought back into it rather than refused.',
                    'default' => '25',
                    'example' => 10,
                ],
            ],
            'returns' => 'A page of emails we sent, and how many there are in all. An account that has never had an email leave gets an empty list rather than an error.',
            'response' => [
                'data' => [$delivered, $bounced],
                'meta' => [
                    'page' => 1,
                    'per_page' => 25,
                    'total' => 2,
                ],
            ],
        ],
        [
            'id' => 'emails-sent-show',
            'returnFields' => ApiDocsFields::one('email_sent', 'email', $emailAttributesWithBody),
            'title' => 'Get an email sent',
            'label' => 'Get an email sent',
            'method' => 'GET',
            'path' => '/emails-sent/{emailSent}',
            'examplePath' => '/emails-sent/42',
            'description' => 'Retrieve one email we sent, including the copy that left.',
            'body' => [
                'Everything a row in the list carries, and one field more: `body`, the text of the email as it was sent. That is what tells you what we actually said, rather than only that we said something.',
                'The `delivery_status` is one of four words. `delivered` means it arrived, `bounced` means it came back, `complained` means the recipient marked it as spam, and `sent` means it left and nothing has come back yet. When a provider reports several of these for the same email, which it can do out of order, a complaint outranks a bounce and a bounce outranks a delivery.',
            ],
            'rateLimit' => 'Sixty requests per minute, per user, shared by every key and device.',
            'pathParams' => [
                [
                    'name' => 'emailSent',
                    'type' => 'integer',
                    'required' => true,
                    'description' => 'The id of the email.',
                ],
            ],
            'returns' => 'One email we sent. An email belonging to another account answers 404, and so does an id that matches nothing, deliberately: the two cannot be told apart.',
            'response' => ['data' => $withBody],
        ],
    ],
];
