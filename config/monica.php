<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Enums\SsoProviderEnum;
use Laravel\Socialite\SocialiteServiceProvider;
use SocialiteProviders\Apple\Provider as AppleProvider;

if (! function_exists('readVersion')) {
    function readVersion(string $file, string $gitArguments, ?string $default = null): ?string
    {
        $content = null;
        $nullDevice = str_starts_with(php_uname(), 'Windows') ? 'NUL' : '/dev/null';
        $git = 'git -C "'.base_path().'"';

        if (is_file($file)) {
            $content = file_get_contents($file);
        } elseif (exec("{$git} rev-parse --is-inside-work-tree 2>{$nullDevice}") === 'true') {
            // prints "true" only when git is installed and base_path() is inside a work tree
            $content = trim(exec("{$git} {$gitArguments} 2>{$nullDevice}"));
        }

        return trim($content ?? $default);
    }
}

$providersWithoutDriver = class_exists(AppleProvider::class) ? [] : ['apple'];

return [

    /*
    |--------------------------------------------------------------------------
    | Remember me
    |--------------------------------------------------------------------------
    |
    | How long a session survives when somebody ticks "remember me" on the sign
    | in screen. The screen names this number, so changing it here changes what
    | the visitor is promised.
    |
    */

    'remember_duration_days' => env('MONICA_REMEMBER_DURATION_DAYS', 400),

    /*
    |--------------------------------------------------------------------------
    | Login using a link
    |--------------------------------------------------------------------------
    |
    | Whether somebody may sign in with a link emailed to them rather than with a password.
    | Switching it off takes the request screen, the submission and the link itself out of
    | the instance rather than merely hiding the offer.
    |
    */
    'magic_link_enabled' => (bool) env('MONICA_MAGIC_LINK_ENABLED', true),

    'magic_link_duration_minutes' => env('MONICA_MAGIC_LINK_DURATION_MINUTES', 5),

    /*
    |--------------------------------------------------------------------------
    | Registration
    |--------------------------------------------------------------------------
    |
    | Whether somebody may create an account on this instance. Switching it off takes the sign up
    | screen, both of its submissions and the API endpoint out of the instance, and refuses a
    | first sign in through an outside provider. Whoever already has an account is not affected.
    |
    */
    'registration_enabled' => (bool) env('MONICA_REGISTRATION_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Preview list
    |--------------------------------------------------------------------------
    |
    | Whether a visitor may leave an email address to wait for an account while registration is
    | closed. The root address then shows a card taking that address, and an administrator admits
    | people from the admin space. It does nothing while registration is open.
    |
    */
    'preview_list_enabled' => (bool) env('MONICA_PREVIEW_LIST_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Support
    |--------------------------------------------------------------------------
    |
    | Whether people may ask the administrators of this instance for help from inside the
    | application. Off by default. Switching it off takes every support screen, the queue of the
    | administrators, the API endpoints, the MCP tools and their documentation out of the
    | instance rather than merely hiding the offer. Requests already written are kept.
    |
    */
    'support_enabled' => (bool) env('MONICA_SUPPORT_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | What's new
    |--------------------------------------------------------------------------
    |
    | Whether the instance shows What's new, the changelog of Monica, with its votes and comments.
    | Off by default. Switching it off takes the screen, the link in the top bar, the comments of
    | the administrators, the API endpoints and their documentation out of the instance. Comments
    | and votes already written are kept.
    |
    */
    'changelog_enabled' => (bool) env('MONICA_CHANGELOG_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Testimonials
    |--------------------------------------------------------------------------
    |
    | Whether people may share a testimonial about Monica for the administrators to review and
    | publish on the marketing website. Off by default. Switching it off stops every new
    | submission and edit. Testimonials already written are kept, and their authors can still
    | read and withdraw them.
    |
    */
    'testimonials_enabled' => (bool) env('TESTIMONIALS_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Search engine indexing
    |--------------------------------------------------------------------------
    |
    | Whether search engines may list the pages anybody can read: the documentation, the guide and
    | the marketplace. Switching it off asks them to leave out every page of the instance. Every
    | other page, a private link included, is left out whatever this says.
    |
    */
    'search_engine_indexing' => (bool) env('MONICA_SEARCH_ENGINE_INDEXING', true),

    /*
    |--------------------------------------------------------------------------
    | Signing in through an outside provider
    |--------------------------------------------------------------------------
    |
    | Which providers this instance could offer, meaning the ones whose driver is
    | installed: every one the product knows, once Socialite is there, except
    | Apple, whose package is suggested rather than required. A provider
    | is only offered once its settings are supplied as well, which
    | SsoProviderAvailability decides. The presence of a package is read here
    | rather than where it is used, so a test can reach either state by
    | overriding this key.
    |
    */
    'sso_installed' => class_exists(SocialiteServiceProvider::class)
        ? array_values(array_diff(SsoProviderEnum::values(), $providersWithoutDriver))
        : [],

    /*
    |--------------------------------------------------------------------------
    | Legal pages
    |--------------------------------------------------------------------------
    |
    | Where the terms of use and the privacy policy live. They sit on the public
    | site rather than in the application, so an instance that runs its own copy
    | of those documents can point at them here.
    |
    */

    'terms_url' => env('MONICA_TERMS_URL', 'https://monicahq.com/en/terms'),

    'privacy_url' => env('MONICA_PRIVACY_URL', 'https://monicahq.com/en/privacy'),

    /*
    |--------------------------------------------------------------------------
    | Public marketing site
    |--------------------------------------------------------------------------
    |
    | The address of the public site, which the header of the documentation
    | portal links to. Every instance shows the same header, so a self hosted
    | one links there too.
    |
    */

    'marketing_url' => env('MONICA_MARKETING_URL', 'https://www.monicahq.com'),

    /*
    |--------------------------------------------------------------------------
    | Self hosted
    |--------------------------------------------------------------------------
    |
    | Whether this instance runs outside of the cloud one. An account created on
    | a self hosted instance is never metered: it has no storage ceiling and no
    | rate limit applies to it.
    |
    */

    'self_hosted' => env('MONICA_SELF_HOSTED', false),

    /*
    |--------------------------------------------------------------------------
    | Free storage
    |--------------------------------------------------------------------------
    |
    | How many bytes of files an account gets on the free offer of the cloud
    | instance, before the one time purchase. The ceiling is stored on the
    | account when it is created, so raising this number here does not raise it
    | for the accounts that already exist.
    |
    */

    'free_storage_limit_in_bytes' => env('MONICA_FREE_STORAGE_LIMIT_IN_BYTES', 104857600),

    'free_vault_limit' => env('MONICA_FREE_VAULT_LIMIT', 1),

    'free_contact_limit' => env('MONICA_FREE_CONTACT_LIMIT', 30),

    'paid_storage_limit_in_bytes' => env('MONICA_PAID_STORAGE_LIMIT_IN_BYTES', 10737418240),

    'offer_tag' => env('MONICA_OFFER_TAG', 'offer'),

    'product_tag' => [
        'key' => env('MONICA_PRODUCT_TAG_KEY', 'version'),
        'value' => env('MONICA_PRODUCT_TAG_VALUE'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Orphaned files
    |--------------------------------------------------------------------------
    |
    | How many days a file nothing points at is kept before the sweep takes it.
    | It has to be longer than the window in which a record can be restored to
    | an earlier version, or a restore recovers a pointer to nothing.
    |
    */

    'orphaned_file_grace_period_in_days' => env('MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS', 30),

    /*
    |--------------------------------------------------------------------------
    | Trash
    |--------------------------------------------------------------------------
    |
    | How many days something deleted from a vault waits in the vault's trash
    | before it is deleted for good. It is fixed rather than read from the
    | environment, since every screen promises 30 days in its own words, and it
    | must not be longer than the grace period of orphaned files.
    |
    */

    'trash_retention_in_days' => 30,

    /*
    |--------------------------------------------------------------------------
    | How far ahead reminder deadlines are generated
    |--------------------------------------------------------------------------
    |
    | A rule is expanded into concrete deadlines over a rolling window rather
    | than for ever, because a yearly rule multiplied across hundreds of records
    | would otherwise fill a table nobody reads. Ninety days is long enough that
    | no realistic outage of the generator loses a deadline, since the sweep runs
    | daily and only has to have run once inside the window.
    |
    | Shortening it below the interval between two runs of the generator loses
    | deadlines outright.
    |
    */

    'reminder_generation_window_in_days' => env('MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS', 90),

    /*
    |--------------------------------------------------------------------------
    | How many times a notification is attempted
    |--------------------------------------------------------------------------
    |
    | A channel that refuses a notification is tried again, and abandoned after
    | this many attempts with the reason written on the row. Nothing is deleted
    | on failure, so a notification nobody received is still visible as one.
    |
    */

    'notification_maximum_attempts' => env('MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS', 3),

    'notification_retention_months' => env('MONICA_NOTIFICATION_RETENTION_MONTHS', 12),

    /*
    |--------------------------------------------------------------------------
    | Integration activity
    |--------------------------------------------------------------------------
    |
    | Every request an API key, a connected app or an assistant makes is kept
    | this many days, then removed by the daily prune. The activity screen
    | states the figure. The MCP variable is still read when it is the only
    | one set, since it is what the history was configured with before.
    |
    */

    'integration_call_retention_in_days' => env('MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS', env('MONICA_MCP_CALL_RETENTION_IN_DAYS', 90)),

    /*
    |--------------------------------------------------------------------------
    | Visits of a sharing link
    |--------------------------------------------------------------------------
    |
    | Every opening of a sharing link is kept, with the address and the browser
    | it came from. Set a positive whole number of days to have the daily prune
    | remove visits older than that. The page of the link states the period.
    | The opening count stays on the link. An empty, zero, or invalid value
    | keeps every visit.
    |
    */

    'share_link_visit_retention_in_days' => env('MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS'),

    /*
    |--------------------------------------------------------------------------
    | MCP rate limit
    |--------------------------------------------------------------------------
    |
    | How many requests one API key or one connected assistant may send to the
    | MCP server in a minute on the hosted version. A self hosted instance
    | sets no limit at all.
    |
    */

    'mcp_requests_per_minute' => (int) env('MONICA_MCP_REQUESTS_PER_MINUTE', 60),

    /*
    |--------------------------------------------------------------------------
    | CardDAV rate limit
    |--------------------------------------------------------------------------
    |
    | How many requests the phones and other apps of one person may send in a
    | minute to synchronise over CardDAV and CalDAV, on any instance. Zero sets
    | no limit. An empty, negative, or invalid value counts as 60.
    |
    */

    'carddav_requests_per_minute' => filter_var(
        env('MONICA_CARDDAV_REQUESTS_PER_MINUTE', 60),
        FILTER_VALIDATE_INT,
        ['options' => ['default' => 60, 'min_range' => 0]],
    ),

    /*
    |--------------------------------------------------------------------------
    | Smart list query time
    |--------------------------------------------------------------------------
    |
    | How long the query behind a smart list, its count or its preview may run
    | on MySQL, MariaDB or PostgreSQL before it is abandoned and the list says
    | it could not be computed. SQLite has no such limit.
    |
    */

    'smart_list_query_timeout_in_seconds' => (int) env('MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS', 5),

    'notification_channel_failure_threshold' => env('MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD', 5),

    'notification_proof_code_minutes' => env('MONICA_NOTIFICATION_PROOF_CODE_MINUTES', 10),

    'notification_proof_maximum_attempts' => env('MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS', 5),

    'notification_proof_maximum_sends' => env('MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS', 3),

    'notification_proof_resend_seconds' => env('MONICA_NOTIFICATION_PROOF_RESEND_SECONDS', 60),

    /*
    |--------------------------------------------------------------------------
    | The largest single file
    |--------------------------------------------------------------------------
    |
    | How many kilobytes one upload may weigh. The account's own storage ceiling
    | is the real limit and is enforced where the file is written; this is here
    | so a form can refuse an enormous file with a sentence under the control,
    | rather than letting PHP truncate it and reporting nothing at all.
    |
    | It has to stay under `upload_max_filesize` and `post_max_size` in the php
    | configuration, since neither of those can be argued with from here.
    |
    */

    'max_file_size_in_kilobytes' => env('MONICA_MAX_FILE_SIZE_IN_KILOBYTES', 10240),

    /*
    |--------------------------------------------------------------------------
    | The longest side of a photo
    |--------------------------------------------------------------------------
    |
    | Photos are stored exactly as uploaded. Set a number of pixels, such as
    | 2560, to have a JPEG, PNG or WebP photo added to an image field scaled
    | down to fit it and written as WebP, without its EXIF data, such as the
    | place where it was taken. The original is not kept. A photo within the
    | limit, an animated one, or one in another format is kept exactly as
    | uploaded, and so is one that would not get smaller. Documents are never
    | touched. Leave it empty, or set it to 0, to keep every photo as uploaded.
    |
    */

    'photo_max_side_in_pixels' => (int) env('MONICA_PHOTO_MAX_SIDE_IN_PIXELS'),

    /*
    |--------------------------------------------------------------------------
    | What this instance is, and which release it runs
    |--------------------------------------------------------------------------
    |
    | The status endpoint of the API reports both, so that somebody pointing a
    | monitor at an instance can tell which one answered and what it was running
    | when it did. The version is the release rather than a commit: a self hosted
    | instance is a copy somebody chose to install, and the number they read here
    | is the number they compare against the changelog.
    |
    | The name is the host, and it defaults to the application URL rather than to
    | a fixed string, so an instance nobody configured still says something true
    | about itself.
    |
    */

    'version' => env('MONICA_VERSION', readVersion(__DIR__.'/.version', 'describe --abbrev=0 --tags', '0.0.0')),

    /*
    |--------------------------------------------------------------------------
    | The commit the application was built from
    |--------------------------------------------------------------------------
    |
    | The release changes rarely, so monica:setup compares the commit instead to
    | decide whether the reference data needs seeding again. Images and packages
    | carry it in config/.commit; a checkout asks git. It is empty when neither
    | answers, and setup then falls back to the version above.
    |
    */

    'commit' => env('MONICA_COMMIT', readVersion(__DIR__.'/.commit', 'rev-parse HEAD', '')),

    'instance' => env('MONICA_INSTANCE', parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST)),

    /*
    |--------------------------------------------------------------------------
    | The oldest mobile app this instance accepts
    |--------------------------------------------------------------------------
    |
    | The status endpoint tells the Android and iOS apps the oldest version of
    | each that this instance still works with, so an older app asks to be
    | updated rather than failing halfway. Leave one empty to accept every
    | version of that app.
    |
    */

    'mobile' => [
        'minimum_android_version' => env('MONICA_MINIMUM_ANDROID_VERSION'),
        'minimum_ios_version' => env('MONICA_MINIMUM_IOS_VERSION'),
    ],

    /*
    |--------------------------------------------------------------------------
    | How many things one page of an API list holds
    |--------------------------------------------------------------------------
    |
    | Every list the API answers is paginated the same way, which the reference
    | promises under Getting started: `page` moves through the results and
    | `per_page` sizes them. The first value here is what a caller gets when it
    | asks for nothing, and the second is the ceiling: a request for more is
    | brought back down to it rather than refused, because a page size somebody
    | typed wrongly is not a reason to fail their call.
    |
    | It sits here rather than in the framework's own configuration because the
    | ceiling is an operator's decision. A hosted instance and a self hosted one
    | run the same product and differ in quotas, and this is one of them.
    |
    */

    'api_default_items_per_page' => env('MONICA_API_DEFAULT_ITEMS_PER_PAGE', 25),

    'api_maximum_items_per_page' => env('MONICA_API_MAXIMUM_ITEMS_PER_PAGE', 100),

    'api_default_contact_summaries_per_page' => env('MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE', 100),

    'api_maximum_contact_summaries_per_page' => env('MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE', 500),

    /*
    |--------------------------------------------------------------------------
    | The queue behind each priority
    |--------------------------------------------------------------------------
    |
    | The application sends its background work at one of three priorities,
    | high, default and low, and these name the queue each one lands on. Work
    | that names no queue goes to the default one. A value left blank keeps the
    | shipped name. The worker command keeps listing the priorities,
    | `high,default,low`, and reaches the queues named here. A priority is sent
    | to the queue named here and no further, so to run everything on one queue,
    | give all three the same name.
    |
    | A worker reads these once, when it starts, so a change needs the workers
    | restarted. Change a name while its queue is empty: work already waiting
    | on the old name is not moved.
    |
    */

    'queues' => [
        'high' => env('MONICA_QUEUE_HIGH', 'high'),
        'default' => env('MONICA_QUEUE_DEFAULT', 'default'),
        'low' => env('MONICA_QUEUE_LOW', 'low'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Screenshot Link
    |--------------------------------------------------------------------------
    |
    | A signed link that signs somebody in, so a screenshot tool that can only open a URL can reach
    | a screen behind the sign in.
    |
    | Three things have to be true at once for it to work: the environment is a development one,
    | this setting has been switched on by hand, and the instance answers on a development host.
    | The host is asked for because `.env.example` ships `APP_ENV=local`, so an instance deployed
    | from it would otherwise be one forgotten setting away from a way in. Above all that the link
    | is signed with the application key and expires, so minting one already takes everything an
    | attacker would need anyway.
    |
    */
    'screenshot_link' => [
        'enabled' => (bool) env('MONICA_SCREENSHOT_LINK_ENABLED', false),
        'lifetime_in_minutes' => (int) env('MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES', 5),
        'allowed_hosts' => [
            'localhost',
            '127.0.0.1',
            '[::1]',
            '*.test',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Translation sources
    |--------------------------------------------------------------------------
    |
    | Where monica:localize looks for the strings to translate: the folders
    | it reads every PHP and Blade file of, and the folder holding the enums
    | whose labels are translated. A test overrides them to read a small tree.
    |
    */
    'translation_source_directories' => [base_path('app'), base_path('resources/views')],

    'translation_enum_directory' => app_path('Enums'),

];
