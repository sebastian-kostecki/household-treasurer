#!/usr/bin/env bash
# Runs php or composer in the Sail image against this checkout, on the Sail
# network, with its own PostgreSQL database. Meant for worktrees: the running
# Sail stack serves the main checkout, so `vendor/bin/sail` does not reach a
# worktree's code (context/foundation/agents/parallel-changes.md).
#
# Usage: scripts/worktree-run.sh <database> <php|composer> [args...]
#   scripts/worktree-run.sh testing_<change> php artisan test --compact tests/Feature/FooTest.php
#   scripts/worktree-run.sh testing_<change> composer ci:check
#   scripts/worktree-run.sh preview_<change> php artisan migrate --seed --force
set -euo pipefail

if [[ $# -lt 2 ]]; then
    echo "Usage: $0 <database> <php|composer> [args...]" >&2
    exit 1
fi

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
database="$1"
entrypoint="$2"
shift 2

exec docker run --rm -u 1000:1000 -e HOME=/tmp \
    -e DB_CONNECTION=pgsql -e DB_HOST=pgsql -e DB_DATABASE="${database}" \
    -e DB_USERNAME=sail -e DB_PASSWORD=password \
    --network household-treasurer_sail \
    -v "${ROOT}":/var/www/html -w /var/www/html \
    --entrypoint "${entrypoint}" sail-8.5/app "$@"
