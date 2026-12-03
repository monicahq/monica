<?php

declare(strict_types=1);

return [
    'date' => '2026-12-03',
    'entries' => [
        [
            'id' => 'contact-pages',
            'kind' => 'Added',
            'group' => 'Contacts',
            'title' => 'Read what is written on a contact, page by page',
            'summary' => 'GET /vaults/{vault}/contacts/{contact}/pages returns every page of the contact’s template, its sections and each field with its value. A field gives value, the wording the contact page shows, and input, the value in the shape Save a section of a contact takes back, so a value can be read, changed and sent back without guessing its shape. A repeating field lists its rows. Sensitive values need the sensitive fields scope.',
            'why' => 'An application could save a section of a contact but could not read what the sections held, short of parsing the Markdown export.',
            'breaking' => false,
            'changes' => [
                ['field' => 'contact_pages', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/pages']],
            ],
        ],
    ],
];
