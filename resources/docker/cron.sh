#!/bin/sh

# SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
#
# SPDX-License-Identifier: AGPL-3.0-or-later

set -eu

# schedule:work stays in the foreground and runs schedule:run every minute.
exec php artisan schedule:work
