#!/bin/sh

# SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
#
# SPDX-License-Identifier: AGPL-3.0-or-later

set -eu

exec php /var/www/html/artisan queue:work --sleep=10 --timeout=0 --tries=3 --queue=high,default,low >/proc/1/fd/1 2>/proc/1/fd/2
