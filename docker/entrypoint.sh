#!/usr/bin/env bash
set -e

# Postgres readiness is guaranteed by compose (depends_on: service_healthy).
case "${CONTAINER_ROLE:-app}" in
    app)
        php artisan package:discover --ansi || true
        php artisan migrate --force
        exec "$@"
        ;;
    queue)
        exec php artisan queue:work --tries=3 --max-time=3600
        ;;
    scheduler)
        exec php artisan schedule:work
        ;;
    *)
        exec "$@"
        ;;
esac
