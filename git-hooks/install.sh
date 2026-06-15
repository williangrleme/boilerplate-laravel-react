#!/usr/bin/env bash
set -e

HOOK_DIR="$(git rev-parse --git-path hooks)"

for hook in pre-commit commit-msg pre-push; do
    chmod +x "git-hooks/${hook}"
    ln -sf "../../git-hooks/${hook}" "${HOOK_DIR}/${hook}"
done

echo "Git hooks instalados em ${HOOK_DIR}."
