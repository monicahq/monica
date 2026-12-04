<?php

declare(strict_types=1);

return [
    'date' => '2026-12-04',
    'entries' => [
        [
            'id' => 'contact-pages-field-details',
            'kind' => 'Changed',
            'group' => 'Contacts',
            'title' => 'Draw each field of a contact without reading its wording',
            'summary' => 'Each field of the pages of a contact now also gives what its type needs to be drawn: choices for a multiple choice, address_lines for an address, reminder for a date an active reminder follows, record for a relation (the contact or the record it points to), and for a file its mime_type, size and content. stores_value and help_text are added to every field. A divider, a heading and a help text are now listed in their place with stores_value set to false and no value: an integration that shows every field it receives should skip them or draw them as what they are. Sending them back with a section is harmless, as Save a section of a contact ignores them.',
            'why' => 'The wording joins the labels of a multiple choice and the lines of an address with commas, a relation gave a bare id and a file no type nor size, so a phone application could not draw a field as the contact page does.',
            'breaking' => false,
            'changes' => [
                ['field' => 'stores_value', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/pages']],
                ['field' => 'help_text', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/pages']],
                ['field' => 'choices', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/pages']],
                ['field' => 'address_lines', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/pages']],
                ['field' => 'reminder', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/pages']],
                ['field' => 'record', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/pages']],
                ['field' => 'file', 'change' => 'Changed', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/pages']],
                ['field' => 'fields', 'change' => 'Changed', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/pages']],
            ],
        ],
        [
            'id' => 'contact-file-content',
            'kind' => 'Added',
            'group' => 'Contacts',
            'title' => 'Read a file a contact holds',
            'summary' => 'GET /vaults/{vault}/contacts/{contact}/files/{file}/content returns, byte for byte, a file held by a field of the contact, with its type and its name. Its address is given in file.content on the pages of the contact. The file of a sensitive field needs the sensitive fields scope.',
            'why' => 'The address a file field gave was a page of the application, which a key cannot open, so an application could show the name of a file but not the file.',
            'breaking' => false,
            'changes' => [
                ['field' => 'content', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/contacts/{contact}/files/{file}/content']],
            ],
        ],
    ],
];
