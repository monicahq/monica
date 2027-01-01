<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use App\Jobs\DeliverDueNotifications;
use App\Jobs\DetectDuplicateContacts;
use App\Jobs\ExtendRecurringDateOccurrences;
use App\Jobs\GenerateDueReminderOccurrences;
use App\Jobs\GenerateTasksFromReminders;
use App\Jobs\PurgeAbandonedAccountImports;
use App\Jobs\PurgeDeletedVaults;
use App\Jobs\PurgeExpiredAccountExports;
use App\Jobs\PurgeOrphanedFiles;
use App\Jobs\PurgeOrphanedTaskLinks;
use App\Jobs\PurgeVaultTrash;
use App\Jobs\RecordLastInTouchOfTheDay;
use App\Jobs\SendKeepInTouchDigests;
use App\Jobs\SendNotificationDigests;
use Illuminate\Support\Facades\Schedule;

Schedule::command('sanctum:prune-expired --hours=24')->dailyAt('01:00');
Schedule::command('model:prune')->dailyAt('01:05');
Schedule::command('queue:prune-batches')->dailyAt('01:10');
Schedule::command('queue:prune-failed')->dailyAt('01:15');
Schedule::command('passport:purge')->dailyAt('01:20');
Schedule::command('auth:clear-resets')->everyFifteenMinutes();

if (config('telescope.enabled')) {
    Schedule::command('telescope:prune')->daily();
}

if (config('laravelcloudflare.enabled')) {
    Schedule::command('cloudflare:reload')->dailyAt('01:25');
}

Schedule::job(new PurgeVaultTrash, 'low')->dailyAt('03:10')->sentryMonitor();

Schedule::job(new PurgeDeletedVaults, 'low')->dailyAt('03:15')->sentryMonitor();

Schedule::job(new PurgeOrphanedFiles, 'low')->dailyAt('03:20')->sentryMonitor();

Schedule::job(new PurgeOrphanedTaskLinks, 'low')->dailyAt('03:25')->sentryMonitor();

Schedule::job(new PurgeExpiredAccountExports, 'low')->dailyAt('03:30')->sentryMonitor();

Schedule::job(new PurgeAbandonedAccountImports, 'low')->dailyAt('03:35')->sentryMonitor();

Schedule::job(new DetectDuplicateContacts, 'low')->dailyAt('03:40')->sentryMonitor();

Schedule::job(new RecordLastInTouchOfTheDay, 'low')->dailyAt('02:15')->sentryMonitor();

Schedule::job(new GenerateDueReminderOccurrences, 'low')->dailyAt('02:30')->sentryMonitor();

Schedule::job(new ExtendRecurringDateOccurrences, 'low')->dailyAt('02:40')->sentryMonitor();

Schedule::job(new DeliverDueNotifications, 'high')->everyFiveMinutes()->sentryMonitor();

Schedule::job(new GenerateTasksFromReminders, 'high')->everyFiveMinutes()->sentryMonitor();

Schedule::job(new SendNotificationDigests, 'low')->hourly()->sentryMonitor();
Schedule::job(new SendKeepInTouchDigests, 'low')->hourly()->sentryMonitor();
