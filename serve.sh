#!/usr/bin/env bash
# Локальний dev-сервер: вбудований сервер PHP, docroot = public/.
# -n: не читати php.ini від Herd — він посилається на видалений Herd.app
#     (auto_prepend_file і extension), і без -n кожен запит падав би з fatal error.
# -d: вмикаємо показ усіх помилок, як і належить у dev.
set -euo pipefail
cd "$(dirname "$0")"
PORT="${PORT:-8040}"
exec php -n \
  -d display_errors=1 \
  -d error_reporting=-1 \
  -d log_errors=0 \
  -d date.timezone=Europe/Kyiv \
  -S "localhost:${PORT}" -t public
