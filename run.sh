#!/bin/sh
cd "$(dirname "$0")" || exit 1
echo "Starting the app at http://localhost:8000 (Ctrl+C to stop)"
php -S localhost:8000 -t public
