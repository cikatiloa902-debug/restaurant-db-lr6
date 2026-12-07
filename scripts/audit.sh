#!/usr/bin/env bash
set -euo pipefail
cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.."
docker compose exec -T db sh -c '
    export MYSQL_PWD="$MYSQL_ROOT_PASSWORD"
    exec mysql -uroot -t
' < sql/db_audit.sql
docker compose exec -T db sh -c '
    export MYSQL_PWD="$APP_DB_PASSWORD"
    exec mysql -uapp_sec --database=secdemo -t
' <<'SQL'
SELECT CURRENT_USER() AS application_account;
SELECT COUNT(*) AS visible_students FROM students;
SQL
