<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Supported locales
    |--------------------------------------------------------------------------
    |
    | What the interface knows about each language it is translated into. The
    | lang folder is what decides which languages those are: a locale exists
    | because lang/{locale}.json exists, which php artisan lang:add writes, and
    | this array only describes it. A locale nobody has described here is still
    | offered, under its own code.
    |
    | The label is the language in its own words, and the region the country in
    | its own words. The flag is a css value for the background property, drawn
    | rather than shipped as an image. The date format is the order that language
    | reads dates in, and the number format the separators it writes numbers
    | with, both used for whoever has not picked one of their own. The
    | direction is rtl for a language written right to left, and ltr, the
    | default, for every other one; it sets the dir attribute of each page.
    | The numbers name the digits money is written with, for a language whose
    | own default differs from the Western digits used everywhere else.
    |
    | Where a language ships in several variants, answers_languages lists the
    | scripts and regions a browser may announce that this variant also serves,
    | and answers_bare_language marks the one serving all the others.
    |
    | The typography is how that language punctuates, read by monica:localize to
    | refuse a translation written any other way. It is optional: a locale that
    | declares none is not checked, which is where most of them stand. The rules
    | themselves are written down in .claude/rules/translations.md. The
    | characters are escaped rather than pasted, because a non-breaking space is
    | invisible and an apostrophe has a twin that is wrong.
    |
    | The name filing is how that language orders the names of people, read
    | when a contact's sort name is built. files_under says which part comes
    | first (family or given), skipped_particles lists the words a family name
    | opening with them is filed after, and phonetic_scripts the scripts of a
    | pronunciation the name is filed under instead. A locale that declares
    | none files family name first and skips nothing. The sources of each rule
    | are in specs/145-contact-sort-name-languages/research.md.
    |
    */

    'locales' => [
        'en' => [
            'label' => 'English',
            'region' => 'United Kingdom',
            'currency' => 'gbp',
            'date_format' => 'd/m/Y',
            'number_format' => 'comma_dot',
            'answers_bare_language' => true,
            'flag' => 'linear-gradient(to bottom, transparent 40%, #C8102E 40% 60%, transparent 60%), linear-gradient(to right, transparent 38%, #C8102E 38% 62%, transparent 62%), linear-gradient(to bottom, transparent 30%, #fff 30% 70%, transparent 70%), linear-gradient(to right, transparent 28%, #fff 28% 72%, transparent 72%), linear-gradient(to bottom right, transparent 44%, #fff 44% 56%, transparent 56%), linear-gradient(to bottom left, transparent 44%, #fff 44% 56%, transparent 56%), #012169',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '“',
                    'close' => '”',
                ],
            ],
        ],
        'af_ZA' => [
            'label' => 'Afrikaans',
            'region' => 'Suid-Afrika',
            'currency' => 'zar',
            'date_format' => 'Y-m-d',
            'number_format' => 'space_comma',
            'flag' => 'conic-gradient(from 236deg at 30% 50%, #000 0 68deg, transparent 68deg), conic-gradient(from 236deg at 38% 50%, #ffb612 0 68deg, transparent 68deg), conic-gradient(from 236deg at 54% 50%, #007a4d 0 68deg, transparent 68deg), linear-gradient(to bottom, transparent 40%, #007a4d 40% 60%, transparent 60%), linear-gradient(to bottom, #de3831 0 33%, #fff 33% 67%, #002395 67%)',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '“',
                    'close' => '”',
                ],
            ],
        ],
        'ar_SA' => [
            'label' => 'العربية',
            'region' => 'السعودية',
            'date_format' => 'd/m/Y',
            'number_format' => 'comma_dot',
            'direction' => 'rtl',
            'numbers' => 'latn',
            'flag' => 'linear-gradient(to bottom, transparent 66%, #fff 66% 71%, transparent 71%) 50% 0 / 60% 100% no-repeat, #006c35',
        ],
        'bg_BG' => [
            'label' => 'Български',
            'region' => 'България',
            'currency' => 'eur',
            'date_format' => 'j F Y',
            'number_format' => 'space_comma',
            'flag' => 'linear-gradient(to bottom, #fff 0 33%, #00966e 33% 66%, #d62612 66%)',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '„',
                    'close' => '“',
                ],
            ],
        ],
        'bn_BD' => [
            'label' => 'বাংলা',
            'region' => 'বাংলাদেশ',
            'date_format' => 'd/m/Y',
            'number_format' => 'comma_dot',
            'flag' => 'radial-gradient(circle at 45% 50%, #f42a41 0 24%, transparent 24%), linear-gradient(to bottom, #006a4e 0 100%)',
        ],
        'ca_ES' => [
            'label' => 'Català',
            'region' => 'Catalunya',
            'date_format' => 'd/m/Y',
            'number_format' => 'dot_comma',
            'flag' => 'linear-gradient(to bottom, #fcdd09 0 11.11%, #da121a 11.11% 22.22%, #fcdd09 22.22% 33.33%, #da121a 33.33% 44.44%, #fcdd09 44.44% 55.55%, #da121a 55.55% 66.66%, #fcdd09 66.66% 77.77%, #da121a 77.77% 88.88%, #fcdd09 88.88%)',
        ],
        'cs_CZ' => [
            'label' => 'Čeština',
            'region' => 'Česko',
            'currency' => 'czk',
            'date_format' => 'j. n. Y',
            'number_format' => 'space_comma',
            'flag' => 'linear-gradient(to bottom right, #11457e 0 50%, transparent 50%) 0 0 / 50% 50% no-repeat, linear-gradient(to top right, #11457e 0 50%, transparent 50%) 0 100% / 50% 50% no-repeat, linear-gradient(to bottom, #fff 0 50%, #d7141a 50%)',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '„',
                    'close' => '“',
                ],
            ],
        ],
        'da_DK' => [
            'label' => 'Dansk',
            'region' => 'Danmark',
            'date_format' => 'd-m-Y',
            'number_format' => 'dot_comma',
            'flag' => 'linear-gradient(to bottom, transparent 40%, #fff 40% 60%, transparent 60%), linear-gradient(to right, transparent 31%, #fff 31% 44%, transparent 44%), #c8102e',
        ],
        'de_DE' => [
            'label' => 'Deutsch',
            'region' => 'Deutschland',
            'currency' => 'eur',
            'date_format' => 'd.m.Y',
            'number_format' => 'dot_comma',
            'flag' => 'linear-gradient(to bottom, #000 0 33%, #dd0000 33% 66%, #ffce00 66%)',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '„',
                    'close' => '“',
                ],
            ],
            'name_filing' => [
                'skipped_particles' => ['von und zu', 'von der', 'von dem', 'von den', 'von', 'zu', 'van der', 'van den', 'van de', 'van'],
            ],
        ],
        'el_GR' => [
            'label' => 'Ελληνικά',
            'region' => 'Ελλάδα',
            'date_format' => 'd/m/Y',
            'number_format' => 'dot_comma',
            'flag' => 'linear-gradient(to bottom, #0d5eaf 0 11.11%, #fff 11.11% 22.22%, #0d5eaf 22.22% 33.33%, #fff 33.33% 44.44%, #0d5eaf 44.44% 55.55%, #fff 55.55% 66.66%, #0d5eaf 66.66% 77.77%, #fff 77.77% 88.88%, #0d5eaf 88.88%), linear-gradient(to right, #0d5eaf 0 40%, transparent 40%) 0 0 / 100% 55.55% no-repeat, linear-gradient(to bottom, transparent 11.11%, #fff 11.11% 22.22%, transparent 22.22% 33.33%, #fff 33.33% 44.44%, transparent 44.44%) 0 0 / 40% 55.55% no-repeat, linear-gradient(to right, transparent 16%, #fff 16% 24%, transparent 24%) 0 0 / 40% 55.55% no-repeat',
        ],
        'en_US' => [
            'label' => 'English',
            'region' => 'United States',
            'currency' => 'usd',
            'date_format' => 'm/d/Y',
            'number_format' => 'comma_dot',
            'flag' => 'linear-gradient(#3c3b6e, #3c3b6e) top left / 40% 53.85% no-repeat, linear-gradient(to bottom, #b22234 0 7.69%, #fff 7.69% 15.38%, #b22234 15.38% 23.08%, #fff 23.08% 30.77%, #b22234 30.77% 38.46%, #fff 38.46% 46.15%, #b22234 46.15% 53.85%, #fff 53.85% 61.54%, #b22234 61.54% 69.23%, #fff 69.23% 76.92%, #b22234 76.92% 84.62%, #fff 84.62% 92.31%, #b22234 92.31%)',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '“',
                    'close' => '”',
                ],
            ],
        ],
        'es_419' => [
            'label' => 'Español',
            'region' => 'Latinoamérica',
            'date_format' => 'd/m/Y',
            'number_format' => 'comma_dot',
            /* The countries CLDR files under Latin America (419), whose browsers announce their own. */
            'answers_languages' => ['es_AR', 'es_BO', 'es_BR', 'es_BZ', 'es_CL', 'es_CO', 'es_CR', 'es_CU', 'es_DO', 'es_EC', 'es_GT', 'es_HN', 'es_JP', 'es_MX', 'es_NI', 'es_PA', 'es_PE', 'es_PR', 'es_PY', 'es_SV', 'es_US', 'es_UY', 'es_VE'],
            /* A region has no flag of its own: a plain globe, so that no one country stands for the others. */
            'flag' => 'linear-gradient(#fff, #fff) 50% 50% / 34% 8% no-repeat, radial-gradient(circle at 50% 50%, transparent 0 26%, #fff 26% 36%, transparent 36%), #0f766e',
            'typography' => [
                'quotes' => [
                    'open' => '“',
                    'close' => '”',
                ],
            ],
            'name_filing' => [
                'skipped_particles' => ['de la', 'de las', 'de los', 'del', 'de'],
            ],
        ],
        'es_ES' => [
            'label' => 'Español',
            'region' => 'España',
            'currency' => 'eur',
            'date_format' => 'd/m/Y',
            'number_format' => 'dot_comma',
            'answers_bare_language' => true,
            'flag' => 'linear-gradient(to bottom, #aa151b 0 25%, #f1bf00 25% 75%, #aa151b 75%)',
            'typography' => [
                'quotes' => [
                    'open' => '«',
                    'close' => '»',
                ],
            ],
            'name_filing' => [
                'skipped_particles' => ['de la', 'de las', 'de los', 'del', 'de'],
            ],
        ],
        'et_EE' => [
            'label' => 'Eesti',
            'region' => 'Eesti',
            'currency' => 'eur',
            'date_format' => 'd.m.Y',
            'number_format' => 'space_comma',
            'flag' => 'linear-gradient(to bottom, #0072ce 0 33%, #000 33% 66%, #fff 66%)',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '„',
                    'close' => '”',
                ],
            ],
        ],
        'fa_IR' => [
            'label' => 'فارسی',
            'region' => 'ایران',
            /* Slashes, since a browser shows the parts of a date written with hyphens in reverse after Persian letters. */
            'date_format' => 'Y/m/d',
            'number_format' => 'comma_dot',
            'direction' => 'rtl',
            'numbers' => 'latn',
            /* The emblem is a red dot: at 20 by 14 pixels its shape and the lettering on the bands would read as a smudge. */
            'flag' => 'radial-gradient(circle at 50% 50%, #da0000 0 15%, transparent 15%), linear-gradient(to bottom, #239f40 0 33%, #fff 33% 66%, #da0000 66%)',
        ],
        'fi_FI' => [
            'label' => 'Suomi',
            'region' => 'Suomi',
            'date_format' => 'j.n.Y',
            'number_format' => 'space_comma',
            'flag' => 'linear-gradient(to bottom, transparent 40%, #002f6c 40% 60%, transparent 60%), linear-gradient(to right, transparent 31%, #002f6c 31% 44%, transparent 44%), #fff',
        ],
        'fil_PH' => [
            'label' => 'Filipino',
            'region' => 'Pilipinas',
            'date_format' => 'm/d/Y',
            'number_format' => 'comma_dot',
            'flag' => 'radial-gradient(circle at 13% 50%, #fcd116 0 9%, transparent 9%), linear-gradient(to bottom right, #fff 0 40%, transparent 40%) 0 0 / 100% 50% no-repeat, linear-gradient(to top right, #fff 0 40%, transparent 40%) 0 100% / 100% 50% no-repeat, linear-gradient(to bottom, #0038a8 0 50%, #ce1126 50%)',
        ],
        'fr_CA' => [
            'label' => 'Français',
            'region' => 'Canada',
            'currency' => 'cad',
            'date_format' => 'Y-m-d',
            'number_format' => 'space_comma',
            'flag' => 'linear-gradient(to right, #d80621 0 25%, transparent 25% 75%, #d80621 75%), radial-gradient(circle at 50% 50%, #d80621 0 17%, transparent 17%), #fff',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'space_before' => [
                    ':' => "\u{00A0}",
                ],
                'quotes' => [
                    'open' => '«',
                    'close' => '»',
                    'inner_space' => "\u{00A0}",
                ],
                'forbidden_words' => ['tu', 'toi', 'tes'],
            ],
            'name_filing' => [
                'skipped_particles' => ['de', "d'", "d\u{2019}"],
            ],
        ],
        'fr_FR' => [
            'label' => 'Français',
            'region' => 'France',
            'currency' => 'eur',
            'date_format' => 'd/m/Y',
            'number_format' => 'space_comma',
            'answers_bare_language' => true,
            'flag' => 'linear-gradient(to right, #002395 0 33%, #fff 33% 66%, #ed2939 66%)',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'space_before' => [
                    ':' => "\u{00A0}",
                    ';' => "\u{202F}",
                    '!' => "\u{202F}",
                    '?' => "\u{202F}",
                ],
                'quotes' => [
                    'open' => '«',
                    'close' => '»',
                    'inner_space' => "\u{202F}",
                ],
                'forbidden_words' => ['tu', 'toi', 'tes'],
            ],
            'name_filing' => [
                'skipped_particles' => ['de', "d'", "d\u{2019}"],
            ],
        ],
        'ga_IE' => [
            'label' => 'Gaeilge',
            'region' => 'Éire',
            'date_format' => 'd/m/Y',
            'number_format' => 'comma_dot',
            'flag' => 'linear-gradient(to right, #169b62 0 33%, #fff 33% 66%, #ff883e 66%)',
        ],
        'gu_IN' => [
            'label' => 'ગુજરાતી',
            'region' => 'ભારત',
            'currency' => 'inr',
            'date_format' => 'd/m/Y',
            'number_format' => 'comma_dot',
            'flag' => 'radial-gradient(circle at 50% 50%, transparent 0 5%, #000080 5% 7%, transparent 7%), linear-gradient(to bottom, #ff9933 0 33.33%, #fff 33.33% 66.66%, #138808 66.66%)',
        ],
        'he_IL' => [
            'label' => 'עברית',
            'region' => 'ישראל',
            'currency' => 'ils',
            'date_format' => 'j.n.Y',
            'number_format' => 'comma_dot',
            'direction' => 'rtl',
            'flag' => 'radial-gradient(circle at 50% 50%, #fff 0 9%, transparent 9%), conic-gradient(from 150deg at 50% 0, #0038b8 0 60deg, transparent 60deg) 50% 38.8% / 32% 39.3% no-repeat, conic-gradient(from -30deg at 50% 100%, #0038b8 0 60deg, transparent 60deg) 50% 61.2% / 32% 39.3% no-repeat, linear-gradient(to bottom, #fff 0 9%, #0038b8 9% 23%, #fff 23% 77%, #0038b8 77% 91%, #fff 91%)',
        ],
        'hi_IN' => [
            'label' => 'हिन्दी',
            'region' => 'भारत',
            'date_format' => 'd/m/Y',
            'number_format' => 'comma_dot',
            'flag' => 'radial-gradient(circle at 50% 50%, transparent 0 5%, #000080 5% 7%, transparent 7%), linear-gradient(to bottom, #ff9933 0 33.33%, #fff 33.33% 66.66%, #138808 66.66%)',
        ],
        'hr_HR' => [
            'label' => 'Hrvatski',
            'region' => 'Hrvatska',
            'currency' => 'eur',
            'date_format' => 'd. m. Y.',
            'number_format' => 'dot_comma',
            'flag' => 'conic-gradient(#fff 0 25%, #d52b1e 0 50%, #fff 0 75%, #d52b1e 0) 50% 50% / 30% 44% no-repeat, linear-gradient(to bottom, #d52b1e 0 33%, #fff 33% 66%, #171796 66%)',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '„',
                    'close' => '”',
                ],
            ],
        ],
        'hu_HU' => [
            'label' => 'Magyar',
            'region' => 'Magyarország',
            'date_format' => 'Y. m. d.',
            'number_format' => 'space_comma',
            'flag' => 'linear-gradient(to bottom, #ce2939 0 33%, #fff 33% 66%, #477050 66%)',
        ],
        'id_ID' => [
            'label' => 'Bahasa Indonesia',
            'region' => 'Indonesia',
            'date_format' => 'd/m/Y',
            'number_format' => 'dot_comma',
            'flag' => 'linear-gradient(to bottom, #ce1126 0 50%, #fff 50%)',
            'name_filing' => [
                'files_under' => 'given',
            ],
        ],
        'is_IS' => [
            'label' => 'Íslenska',
            'region' => 'Ísland',
            'date_format' => 'j.n.Y',
            'number_format' => 'dot_comma',
            'flag' => 'linear-gradient(to bottom, transparent 43%, #d72828 43% 57%, transparent 57%), linear-gradient(to right, transparent 33.5%, #d72828 33.5% 41.5%, transparent 41.5%), linear-gradient(to bottom, transparent 36%, #fff 36% 64%, transparent 64%), linear-gradient(to right, transparent 28%, #fff 28% 47%, transparent 47%), #02529c',
            'name_filing' => [
                'files_under' => 'given',
            ],
        ],
        'it_IT' => [
            'label' => 'Italiano',
            'region' => 'Italia',
            'currency' => 'eur',
            'date_format' => 'd/m/Y',
            'number_format' => 'dot_comma',
            'flag' => 'linear-gradient(to right, #008c45 0 33%, #fff 33% 66%, #cd212a 66%)',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '«',
                    'close' => '»',
                ],
            ],
        ],
        'ja_JP' => [
            'label' => '日本語',
            'region' => '日本',
            'date_format' => 'Y/m/d',
            'number_format' => 'comma_dot',
            'flag' => 'radial-gradient(circle at 50% 50%, #bc002d 0 35%, #fff 35%)',
            'name_filing' => [
                'phonetic_scripts' => ['Hira', 'Kana'],
            ],
        ],
        'ka_GE' => [
            'label' => 'ქართული',
            'region' => 'საქართველო',
            'currency' => 'gel',
            'date_format' => 'd.m.Y',
            'number_format' => 'space_comma',
            'flag' => 'radial-gradient(circle at 21% 20%, #f00 0 6%, transparent 7%), radial-gradient(circle at 79% 20%, #f00 0 6%, transparent 7%), radial-gradient(circle at 21% 80%, #f00 0 6%, transparent 7%), radial-gradient(circle at 79% 80%, #f00 0 6%, transparent 7%), linear-gradient(to right, transparent 43%, #f00 43% 57%, transparent 57%), linear-gradient(to bottom, transparent 40%, #f00 40% 60%, transparent 60%), #fff',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '„',
                    'close' => '“',
                ],
            ],
        ],
        'ko_KR' => [
            'label' => '한국어',
            'region' => '대한민국',
            'date_format' => 'Y. m. d.',
            'number_format' => 'comma_dot',
            'flag' => 'linear-gradient(to bottom right, transparent 7%, #000 7% 9.5%, transparent 9.5% 11.5%, #000 11.5% 14%, transparent 14% 16%, #000 16% 18.5%, transparent 18.5% 81.5%, #000 81.5% 84%, transparent 84% 86%, #000 86% 88.5%, transparent 88.5% 90.5%, #000 90.5% 93%, transparent 93%), linear-gradient(to bottom left, transparent 7%, #000 7% 9.5%, transparent 9.5% 11.5%, #000 11.5% 14%, transparent 14% 16%, #000 16% 18.5%, transparent 18.5% 81.5%, #000 81.5% 84%, transparent 84% 86%, #000 86% 88.5%, transparent 88.5% 90.5%, #000 90.5% 93%, transparent 93%), radial-gradient(circle at 50% 50%, transparent 0 27%, #fff 27%), linear-gradient(to bottom right, #cd2e3a 0 50%, #0047a0 50%)',
        ],
        'lt_LT' => [
            'label' => 'Lietuvių',
            'region' => 'Lietuva',
            'date_format' => 'Y-m-d',
            'number_format' => 'space_comma',
            'flag' => 'linear-gradient(to bottom, #fdb913 0 33%, #006a44 33% 66%, #c1272d 66%)',
        ],
        'mr_IN' => [
            'label' => 'मराठी',
            'region' => 'भारत',
            'date_format' => 'd/m/Y',
            'number_format' => 'comma_dot',
            'numbers' => 'latn',
            'flag' => 'radial-gradient(circle at 50% 50%, transparent 0 5%, #000080 5% 7%, transparent 7%), linear-gradient(to bottom, #ff9933 0 33.33%, #fff 33.33% 66.66%, #138808 66.66%)',
        ],
        'ml_IN' => [
            'label' => 'മലയാളം',
            'region' => 'ഇന്ത്യ',
            'date_format' => 'd/m/Y',
            'number_format' => 'comma_dot',
            'flag' => 'radial-gradient(circle at 50% 50%, transparent 0 5%, #000080 5% 7%, transparent 7%), linear-gradient(to bottom, #ff9933 0 33.33%, #fff 33.33% 66.66%, #138808 66.66%)',
            'name_filing' => [
                'files_under' => 'given',
            ],
        ],
        'ms_MY' => [
            'label' => 'Bahasa Melayu',
            'region' => 'Malaysia',
            'currency' => 'myr',
            'date_format' => 'd/m/Y',
            'number_format' => 'comma_dot',
            /* The crescent is a yellow disc with a blue one laid over it, and the star is a dot, as on the Turkish flag. */
            'flag' => 'radial-gradient(circle at 68% 50%, #fc0 0 17%, transparent 17%) 0 0 / 50% 57.14% no-repeat, radial-gradient(circle at 46% 50%, #010066 0 23%, transparent 23%) 0 0 / 50% 57.14% no-repeat, radial-gradient(circle at 38% 50%, #fc0 0 30%, transparent 30%) 0 0 / 50% 57.14% no-repeat, linear-gradient(#010066, #010066) 0 0 / 50% 57.14% no-repeat, repeating-linear-gradient(to bottom, #c00 0 7.14%, #fff 7.14% 14.28%)',
            'name_filing' => [
                'files_under' => 'given',
                'skipped_particles' => ['a/k', 'a/l', 'a/p', 'anak', 'b.', 'bin', 'binte', 'binti', 'bt', 'bt.', 'bte', 'bte.', 'd/o', 's/o'],
            ],
        ],
        'nb_NO' => [
            'label' => 'Norsk bokmål',
            'region' => 'Norge',
            'date_format' => 'd.m.Y',
            'number_format' => 'space_comma',
            'flag' => 'linear-gradient(to bottom, transparent 43%, #00205b 43% 57%, transparent 57%), linear-gradient(to right, transparent 33.5%, #00205b 33.5% 41.5%, transparent 41.5%), linear-gradient(to bottom, transparent 36%, #fff 36% 64%, transparent 64%), linear-gradient(to right, transparent 28%, #fff 28% 47%, transparent 47%), #ba0c2f',
        ],
        'nl_NL' => [
            'label' => 'Nederlands',
            'region' => 'Nederland',
            'currency' => 'eur',
            'date_format' => 'd-m-Y',
            'number_format' => 'dot_comma',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '“',
                    'close' => '”',
                ],
            ],
            'flag' => 'linear-gradient(to bottom, #ae1c28 0 33%, #fff 33% 66%, #21468b 66%)',
            'name_filing' => [
                'skipped_particles' => ['af', 'aan', 'bij', 'de', 'den', 'der', 'het', "'t", "\u{2019}t", 'in', 'onder', 'op', 'over', "'s", "\u{2019}s", 'te', 'ten', 'ter', 'tot', 'uit', 'uijt', 'van', 'voor'],
            ],
        ],
        'pa_IN' => [
            'label' => 'ਪੰਜਾਬੀ',
            'region' => 'ਭਾਰਤ',
            'currency' => 'inr',
            'date_format' => 'd/m/Y',
            'number_format' => 'comma_dot',
            'flag' => 'radial-gradient(circle at 50% 50%, transparent 0 5%, #000080 5% 7%, transparent 7%), linear-gradient(to bottom, #ff9933 0 33.33%, #fff 33.33% 66.66%, #138808 66.66%)',
            'name_filing' => [
                'skipped_particles' => ['ਸਿੰਘ', 'ਕੌਰ', 'Singh', 'Kaur'],
            ],
        ],
        'pl_PL' => [
            'label' => 'Polski',
            'region' => 'Polska',
            'date_format' => 'd.m.Y',
            'number_format' => 'space_comma',
            'flag' => 'linear-gradient(to bottom, #fff 0 50%, #dc143c 50%)',
        ],
        'pt_BR' => [
            'label' => 'Português',
            'region' => 'Brasil',
            'currency' => 'brl',
            'date_format' => 'd/m/Y',
            'number_format' => 'dot_comma',
            'answers_bare_language' => true,
            /* Four green corners over yellow leave the lozenge, and the disc sits on top of it. */
            'flag' => 'radial-gradient(circle at 50% 50%, #002776 0 28%, transparent 28%), linear-gradient(to bottom right, #009c3b 0 25%, transparent 25%), linear-gradient(to bottom left, #009c3b 0 25%, transparent 25%), linear-gradient(to top right, #009c3b 0 25%, transparent 25%), linear-gradient(to top left, #009c3b 0 25%, transparent 25%), #fedf00',
            'typography' => [
                'quotes' => [
                    'open' => '“',
                    'close' => '”',
                ],
            ],
            'name_filing' => [
                'skipped_particles' => ['da', 'das', 'de', 'do', 'dos', "d'", "d\u{2019}"],
            ],
        ],
        'pt_PT' => [
            'label' => 'Português',
            'region' => 'Portugal',
            'currency' => 'eur',
            'date_format' => 'd/m/Y',
            'number_format' => 'space_comma',
            'flag' => 'linear-gradient(to right, #006600 0 40%, #ff0000 40%)',
            'typography' => [
                'quotes' => [
                    'open' => '«',
                    'close' => '»',
                ],
            ],
            'name_filing' => [
                'skipped_particles' => ['da', 'das', 'de', 'do', 'dos', "d'", "d\u{2019}"],
            ],
        ],
        'ro_RO' => [
            'label' => 'Română',
            'region' => 'România',
            'currency' => 'ron',
            'date_format' => 'd.m.Y',
            'number_format' => 'dot_comma',
            'flag' => 'linear-gradient(to right, #002b7f 0 33%, #fcd116 33% 66%, #ce1126 66%)',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '„',
                    'close' => '”',
                ],
            ],
        ],
        'ru_RU' => [
            'label' => 'Русский',
            'region' => 'Россия',
            'date_format' => 'd.m.Y',
            'number_format' => 'space_comma',
            'flag' => 'linear-gradient(to bottom, #fff 0 33%, #0039a6 33% 66%, #d52b1e 66%)',
        ],
        'si_LK' => [
            'label' => 'සිංහල',
            'region' => 'ශ්‍රී ලංකාව',
            'date_format' => 'Y-m-d',
            'number_format' => 'comma_dot',
            'flag' => 'linear-gradient(to right, #ffbe29 0 6%, #00534e 6% 20%, #eb7400 20% 34%, #ffbe29 34% 40%, #8d2029 40%)',
            'name_filing' => [
                'files_under' => 'given',
            ],
        ],
        'sr_Latn' => [
            'label' => 'Srpski',
            'region' => 'Srbija',
            'currency' => 'rsd',
            'date_format' => 'j. n. Y.',
            'number_format' => 'dot_comma',
            'flag' => 'linear-gradient(to bottom, #c6363c 0 33.33%, #0c4076 33.33% 66.66%, #fff 66.66%)',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '„',
                    'close' => '”',
                ],
            ],
        ],
        'sq_AL' => [
            'label' => 'Shqip',
            'region' => 'Shqipëri',
            'currency' => 'all',
            'date_format' => 'j.n.Y',
            'number_format' => 'space_comma',
            /* A black double-headed eagle on red: two heads, spread wings, the body and the tail. */
            'flag' => 'conic-gradient(from 285deg at 100% 100%, #000 0 14deg, transparent 0 20deg, #000 0 34deg, transparent 0 40deg, #000 0 54deg, transparent 0) 26% 38% / 27% 46% no-repeat, conic-gradient(from 21deg at 0 100%, #000 0 14deg, transparent 0 20deg, #000 0 34deg, transparent 0 40deg, #000 0 54deg, transparent 0) 74% 38% / 27% 46% no-repeat, radial-gradient(ellipse 7% 24% at 50% 52%, #000 99%, transparent), conic-gradient(from 155deg at 50% 0, #000 0 50deg, transparent 0) 50% 88% / 26% 30% no-repeat, radial-gradient(circle at 45% 24%, #000 0 6%, transparent 7%), radial-gradient(circle at 55% 24%, #000 0 6%, transparent 7%), linear-gradient(#000, #000) 39.5% 22% / 6% 4% no-repeat, linear-gradient(#000, #000) 60.5% 22% / 6% 4% no-repeat, #e41e20',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '“',
                    'close' => '”',
                ],
            ],
        ],
        'sl_SI' => [
            'label' => 'Slovenščina',
            'region' => 'Slovenija',
            'currency' => 'eur',
            'date_format' => 'j. n. Y',
            'number_format' => 'dot_comma',
            'flag' => 'radial-gradient(circle at 50% 65%, #fff 0 25%, #005da4 30%) 22% 30% / 24% 38% no-repeat, linear-gradient(to bottom, #fff 0 33%, #005da4 33% 66%, #ed1c24 66%)',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '»',
                    'close' => '«',
                ],
            ],
        ],
        'sk_SK' => [
            'label' => 'Slovenčina',
            'region' => 'Slovensko',
            'currency' => 'eur',
            'date_format' => 'j. n. Y',
            'number_format' => 'space_comma',
            /* A white double cross on a blue hill in a red shield tells it apart from the other white, blue and red flags. */
            'flag' => 'linear-gradient(#fff, #fff) 29.2% 40.9% / 4% 34% no-repeat, linear-gradient(#fff, #fff) 27.3% 33.7% / 12% 5% no-repeat, linear-gradient(#fff, #fff) 25.6% 45.3% / 18% 5% no-repeat, radial-gradient(ellipse 50% 100% at 50% 100%, #0b4ea2 0 99%, transparent 100%) 22.2% 72.5% / 28% 20% no-repeat, linear-gradient(#ee1c25, #ee1c25) 22.2% 50% / 28% 56% no-repeat, linear-gradient(#fff, #fff) 20.6% 50% / 32% 62% no-repeat, linear-gradient(to bottom, #fff 0 33.33%, #0b4ea2 33.33% 66.66%, #ee1c25 66.66%)',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '„',
                    'close' => '“',
                ],
            ],
        ],
        'sv_SE' => [
            'label' => 'Svenska',
            'region' => 'Sverige',
            'date_format' => 'Y-m-d',
            'number_format' => 'space_comma',
            'flag' => 'linear-gradient(to bottom, transparent 40%, #fecc00 40% 60%, transparent 60%), linear-gradient(to right, transparent 31%, #fecc00 31% 44%, transparent 44%), #006aa7',
        ],
        'sw_KE' => [
            'label' => 'Kiswahili',
            'region' => 'Kenya',
            'currency' => 'kes',
            'date_format' => 'd/m/Y',
            'number_format' => 'comma_dot',
            'flag' => 'radial-gradient(ellipse 12% 30% at 50% 50%, #b00 0 70%, #fff 72% 100%, transparent 102%), linear-gradient(to bottom, #000 0 30%, #fff 30% 35%, #b00 35% 65%, #fff 65% 70%, #060 70%)',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '“',
                    'close' => '”',
                ],
            ],
        ],
        'ta_IN' => [
            'label' => 'தமிழ்',
            'region' => 'இந்தியா',
            'date_format' => 'd/m/Y',
            'number_format' => 'comma_dot',
            'flag' => 'radial-gradient(circle at 50% 50%, transparent 0 5%, #000080 5% 7%, transparent 7%), linear-gradient(to bottom, #ff9933 0 33.33%, #fff 33.33% 66.66%, #138808 66.66%)',
            'name_filing' => [
                'files_under' => 'given',
            ],
        ],
        'te_IN' => [
            'label' => 'తెలుగు',
            'region' => 'భారతదేశం',
            'date_format' => 'd/m/Y',
            'number_format' => 'comma_dot',
            'flag' => 'radial-gradient(circle at 50% 50%, transparent 0 5%, #000080 5% 7%, transparent 7%), linear-gradient(to bottom, #ff9933 0 33.33%, #fff 33.33% 66.66%, #138808 66.66%)',
        ],
        'th_TH' => [
            'label' => 'ไทย',
            'region' => 'ประเทศไทย',
            'date_format' => 'd/m/Y',
            'number_format' => 'comma_dot',
            'flag' => 'linear-gradient(to bottom, #a51931 0 16.66%, #f4f5f8 16.66% 33.33%, #2d2a4a 33.33% 66.66%, #f4f5f8 66.66% 83.33%, #a51931 83.33%)',
        ],
        'tr_TR' => [
            'label' => 'Türkçe',
            'region' => 'Türkiye',
            'currency' => 'try',
            'date_format' => 'd.m.Y',
            'number_format' => 'dot_comma',
            /* The crescent is a red disc laid over a white one, and the star is a dot: at 20 by 14 pixels a five-pointed star drawn in gradients reads as a smudge. */
            'flag' => 'radial-gradient(circle at 62% 50%, #fff 0 9%, transparent 9%), radial-gradient(circle at 46% 50%, #e30a17 0 31%, transparent 31%), radial-gradient(circle at 40% 50%, #fff 0 32%, transparent 32%), #e30a17',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '“',
                    'close' => '”',
                ],
            ],
        ],
        'uk_UA' => [
            'label' => 'Українська',
            'region' => 'Україна',
            'currency' => 'uah',
            'date_format' => 'd.m.Y',
            'number_format' => 'space_comma',
            'flag' => 'linear-gradient(to bottom, #0057b7 0 50%, #ffd700 50%)',
            'typography' => [
                'apostrophe' => "\u{2019}",
                'quotes' => [
                    'open' => '«',
                    'close' => '»',
                ],
                'forbidden_words' => ['ти', 'тебе', 'тобі', 'тобою', 'твій', 'твоя', 'твоє', 'твої', 'твого', 'твоєї', 'твоєму', 'твоїх', 'твою', 'твоїм', 'твоїми', 'твоєю'],
            ],
        ],
        'uz_UZ' => [
            'label' => 'Oʻzbekcha',
            'region' => 'Oʻzbekiston',
            'date_format' => 'd.m.Y',
            'number_format' => 'space_comma',
            'flag' => 'linear-gradient(to bottom, #0099b5 0 30%, #ce1126 30% 33%, #fff 33% 67%, #ce1126 67% 70%, #1eb53a 70%)',
        ],
        'vi_VN' => [
            'label' => 'Tiếng Việt',
            'region' => 'Việt Nam',
            'date_format' => 'd/m/Y',
            'number_format' => 'dot_comma',
            'flag' => 'conic-gradient(from 180deg, transparent 0 18deg, #ffff00 18deg 54deg, transparent 54deg 90deg, #ffff00 90deg 126deg, transparent 126deg 162deg, #ffff00 162deg 198deg, transparent 198deg 234deg, #ffff00 234deg 270deg, transparent 270deg 306deg, #ffff00 306deg 342deg, transparent 342deg) 50% 50% / 46% 62% no-repeat, #da251d',
            'name_filing' => [
                'files_under' => 'given',
            ],
        ],
        'zh_CN' => [
            'label' => '简体中文',
            'region' => '中国',
            'date_format' => 'Y-m-d',
            'number_format' => 'comma_dot',
            'answers_bare_language' => true,
            'flag' => 'radial-gradient(circle at 20% 32%, #ffde00 0 22%, transparent 22%), radial-gradient(circle at 40% 15%, #ffde00 0 7%, transparent 7%), radial-gradient(circle at 49% 30%, #ffde00 0 7%, transparent 7%), radial-gradient(circle at 46% 49%, #ffde00 0 7%, transparent 7%), radial-gradient(circle at 35% 61%, #ffde00 0 7%, transparent 7%), #de2910',
        ],
        'zh_TW' => [
            'label' => '繁體中文',
            'region' => '台灣',
            'date_format' => 'Y/m/d',
            'number_format' => 'comma_dot',
            'answers_languages' => ['zh_Hant', 'zh_HK', 'zh_MO'],
            'flag' => 'radial-gradient(circle at 20% 30%, #fff 0 10%, transparent 11%), linear-gradient(to right, #000095 0 50%, transparent 50%) top / 100% 50% no-repeat, #fe0000',
        ],
    ],

];
