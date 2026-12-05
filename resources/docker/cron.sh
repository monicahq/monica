#!/bin/sh
set -eu

# schedule:work stays in the foreground and runs schedule:run every minute.
exec php artisan schedule:work
