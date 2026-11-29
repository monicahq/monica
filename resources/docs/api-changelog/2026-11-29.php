<?php

declare(strict_types=1);

return [
    'date' => '2026-11-29',
    'entries' => [
        [
            'id' => 'entity-types-in-every-vault',
            'kind' => 'Changed',
            'group' => 'Kinds of record',
            'title' => 'A kind of record with a published template is reachable in every vault',
            'summary' => 'A kind of record that is turned on and has an active template with a published version now answers in every vault of the account. Until now it answered 404 in a vault that had no default template for it, which was every vault for a kind you created yourself. A vault’s default only decides which template a new record starts on when you name none; without one, the first template of the kind is used.',
            'why' => 'A kind of record created through the API, or by an assistant, could never receive a record: no endpoint and no screen could give a vault a default for it.',
            'breaking' => false,
            'changes' => [
                ['field' => 'entityType', 'change' => 'Changed', 'endpoints' => ['GET /vaults/{vault}/entity-types/{entityType}/entities', 'POST /vaults/{vault}/entity-types/{entityType}/entities']],
            ],
        ],
        [
            'id' => 'life-event-user-was-there',
            'kind' => 'Added',
            'group' => 'Life events',
            'title' => 'A life event says whether you were there',
            'summary' => 'A life event now carries user_was_there. Send false for something you were told about, such as an argument between two of your contacts, and the Last in touch date of its participants stays as it is. Left out of a new life event it is true, so an integration that does not send it records life events as before. Left out of an update, it keeps its value.',
            'why' => 'Last in touch moved for everybody in a life event, even one the person had only heard about.',
            'breaking' => false,
            'changes' => [
                ['field' => 'user_was_there', 'change' => 'Added', 'endpoints' => ['POST /vaults/{vault}/life-events', 'PUT /vaults/{vault}/life-events/{lifeEvent}']],
                ['field' => 'data.attributes.user_was_there', 'change' => 'Added', 'endpoints' => ['GET /vaults/{vault}/life-events', 'GET /vaults/{vault}/life-events/{lifeEvent}', 'GET /vaults/{vault}/groups/{group}/life-events']],
            ],
        ],
    ],
];
