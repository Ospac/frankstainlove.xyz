#!/usr/bin/env bash
set -e

cd "$(dirname "$0")"

if [ "$#" -eq 0 ]; then
    printf 'Usage: %s "commit message"\n' "$0" >&2
    exit 1
fi

git add --all

if git diff --cached --quiet; then
    printf 'No changes to commit.\n'
    exit 0
fi

if git diff --cached --name-only | grep -E '(^|/)(\.env($|\.)|.*\.(pem|p12)$)' >/dev/null; then
    printf 'Refusing to commit a possible secret file (.env, .pem, or .p12).\n' >&2
    exit 1
fi

if git diff --cached | grep -iE '(password|api_key|secret|token)[[:space:]]*[:=][[:space:]]*[^[:space:]]+' >/dev/null; then
    printf 'Refusing to commit: the staged diff may contain a credential.\n' >&2
    exit 1
fi

git status --short
git commit -m "$*"
git push
