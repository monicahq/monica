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
