#!/usr/bin/env bash
(
    set -euo pipefail
    if [[ ! ${APP_DB_PASSWORD:-} =~ ^[a-f0-9]{48}$ ]]; then
        printf 'Некоректний APP_DB_PASSWORD. Створіть .env через scripts/init_env.sh.\n' >&2
        exit 1
    fi
    export MYSQL_PWD="$MYSQL_ROOT_PASSWORD"
    mysql --protocol=socket -uroot <<SQL
CREATE USER IF NOT EXISTS 'app_sec'@'%' IDENTIFIED BY '${APP_DB_PASSWORD}';
SQL
)
