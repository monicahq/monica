# SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
#
# SPDX-License-Identifier: AGPL-3.0-or-later

# ENV FILE FOR THE GITHUB ACTION RUNNING POSTGRESQL
APP_NAME=Monica
APP_ENV=testing
APP_KEY=base64:1zIqSKT/IRwsdzeakTeYfC/In+k0BxaCtfnzw9ApxnA=
APP_DEBUG=true
APP_URL=http://localhost

DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=monica
DB_USERNAME=monica
DB_PASSWORD=secret

BROADCAST_CONNECTION=log
CACHE_STORE=array
FILESYSTEM_DISK=local
MAIL_MAILER=array
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
