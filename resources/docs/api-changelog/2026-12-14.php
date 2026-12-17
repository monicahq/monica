<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'date' => '2026-12-14',
    'entries' => [
        [
            'id' => 'testimonials',
            'kind' => 'Added',
            'group' => 'Testimonials',
            'title' => 'Share a testimonial, and moderate the ones people shared',
            'summary' => 'A user writes one testimonial about Monica with GET, POST and DELETE on /testimonial, edits it with POST /testimonial/revisions and reads its photo. An administrator holding a key with the administration scope lists the testimonials in five views, reads one, approves or rejects it, marks it as published once it is on the website, and confirms the removal of one its author withdrew. Everything exists only while testimonials are switched on for the instance, apart from reading and withdrawing a testimonial that already exists, and the administrator side.',
            'why' => 'Whatever a person does for their testimonial on the screens, an application can do too, so the interface is not the only way to share, moderate or take back words about Monica.',
            'breaking' => false,
            'changes' => [
                ['field' => 'testimonial', 'change' => 'Added', 'endpoints' => ['GET /testimonial', 'POST /testimonial', 'DELETE /testimonial', 'POST /testimonial/revisions', 'GET /testimonial/photo']],
                ['field' => 'admin testimonials', 'change' => 'Added', 'endpoints' => ['GET /admin/testimonials', 'GET /admin/testimonials/{testimonial}', 'POST /admin/testimonials/{testimonial}/approval', 'POST /admin/testimonials/{testimonial}/rejection', 'POST /admin/testimonials/{testimonial}/publication', 'DELETE /admin/testimonials/{testimonial}', 'GET /admin/testimonials/{testimonial}/photo']],
            ],
        ],
        [
            'id' => 'relationship-people-avatar',
            'kind' => 'Added',
            'group' => 'Relationships',
            'title' => 'The picture and the colour of each person of a relationship',
            'summary' => 'Both people of a relationship, contact_a and contact_b, now carry avatar_colour and avatar, as a contact does. avatar holds the id and the url of the picture, or is null when the person is drawn as their initials.',
            'why' => 'An application listing the relationships of a contact could only draw initials: it had to read every linked contact one by one to learn whether they have a picture.',
            'breaking' => false,
            'changes' => [
                ['field' => 'contact_a.avatar_colour', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/relationships', 'POST /vaults/{vault}/contacts/{contact}/relationships', 'GET /vaults/{vault}/contacts/{contact}/relationships/{relationship}', 'PUT /vaults/{vault}/contacts/{contact}/relationships/{relationship}']],
                ['field' => 'contact_a.avatar', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/relationships', 'POST /vaults/{vault}/contacts/{contact}/relationships', 'GET /vaults/{vault}/contacts/{contact}/relationships/{relationship}', 'PUT /vaults/{vault}/contacts/{contact}/relationships/{relationship}']],
                ['field' => 'contact_b.avatar_colour', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/relationships', 'POST /vaults/{vault}/contacts/{contact}/relationships', 'GET /vaults/{vault}/contacts/{contact}/relationships/{relationship}', 'PUT /vaults/{vault}/contacts/{contact}/relationships/{relationship}']],
                ['field' => 'contact_b.avatar', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/relationships', 'POST /vaults/{vault}/contacts/{contact}/relationships', 'GET /vaults/{vault}/contacts/{contact}/relationships/{relationship}', 'PUT /vaults/{vault}/contacts/{contact}/relationships/{relationship}']],
            ],
        ],
        [
            'id' => 'life-events-in-person',
            'kind' => 'Added',
            'group' => 'Life events',
            'title' => 'Say whether you met in person, and read when you last saw a contact',
            'summary' => 'A life event type carries is_in_person, the answer it suggests: true, false or null when it depends. A life event carries is_in_person too, true, false or null for unspecified, which is not false. A life event recorded or changed through the API reads and writes it, and the life event lists of a vault and of a group take in_person=true, false or unspecified. A contact carries last_seen, the days its latest meeting in person may have been on, its precision and the life event it comes from. Left out of a new life event, the answer takes the suggestion of its type when the person was there with somebody else. Left out of a change, it keeps the saved answer.',
            'why' => 'A call every day and a dinner three years ago looked the same under Last in touch, so nothing told you who you had not seen for a long time.',
            'breaking' => false,
            'changes' => [
                ['field' => 'is_in_person', 'change' => 'Added', 'endpoints' => [
                    'GET /life-event-types',
                    'GET /life-event-types/{lifeEventType}',
                    'POST /life-event-types',
                    'PUT /life-event-types/{lifeEventType}',
                    'GET /vaults/{vault}/life-events',
                    'GET /vaults/{vault}/life-events/{lifeEvent}',
                    'POST /vaults/{vault}/life-events',
                    'PUT /vaults/{vault}/life-events/{lifeEvent}',
                    'POST /vaults/{vault}/groups/{group}/life-events',
                ]],
                ['field' => 'in_person', 'change' => 'Added', 'endpoints' => [
                    'GET /vaults/{vault}/life-events',
                    'GET /vaults/{vault}/groups/{group}/life-events',
                ]],
                ['field' => 'last_seen', 'change' => 'Added', 'endpoints' => [
                    'GET /vaults/{vault}/contacts',
                    'GET /vaults/{vault}/contacts/{contact}',
                ]],
            ],
        ],
        [
            'id' => 'currencies-of-the-account',
            'kind' => 'Added',
            'group' => 'Possessions',
            'title' => 'Every currency of the standard, chosen through the Currencies list',
            'summary' => 'GET /currencies lists the currencies the account counts in, from its Currencies list, in list order. A value of that list takes currency_code, any three letter ISO 4217 code, and every value now returns currency_code. Every amount of a possession takes any code GET /currencies returns, in any case, instead of the ten it took before.',
            'why' => 'A possession could only be counted in ten currencies, so somebody paying in rupiah or zloty had no way to record it.',
            'breaking' => false,
            'changes' => [
                ['field' => 'currencies', 'change' => 'Added', 'endpoints' => ['GET /currencies']],
                ['field' => 'currency_code', 'change' => 'Added', 'endpoints' => ['POST /value-lists/{valueList}/items', 'PUT /value-lists/{valueList}/items/{valueListItem}', 'GET /value-lists']],
                ['field' => 'declared_value_currency', 'change' => 'Changed', 'endpoints' => ['POST /vaults/{vault}/possessions', 'PUT /vaults/{vault}/possessions/{possession}']],
                ['field' => 'currency', 'change' => 'Changed', 'endpoints' => ['POST /vaults/{vault}/possessions/{possession}/transactions', 'POST /vaults/{vault}/possessions/{possession}/valuations', 'POST /vaults/{vault}/possessions/{possession}/insurance-records', 'POST /vaults/{vault}/possessions/{possession}/maintenance-records']],
                ['field' => 'deposit_currency', 'change' => 'Changed', 'endpoints' => ['POST /vaults/{vault}/possessions/{possession}/loans']],
            ],
        ],
    ],
];
