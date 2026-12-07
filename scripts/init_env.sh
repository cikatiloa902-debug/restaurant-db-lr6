#!/usr/bin/env bash
set -euo pipefail
cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.."
if [[ -e .env ]]; then
    printf '.env вже існує.\n'
    exit 0
fi
umask 077
while IFS='=' read -r key value; do
    if [[ $value == GENERATE_* ]]; then
        value=$(od -An -N24 -tx1 /dev/urandom | tr -d '[:space:]')
    fi
    printf '%s=%s\n' "$key" "$value"
done < .env.example > .env
printf 'Створено локальний .env.\n'
