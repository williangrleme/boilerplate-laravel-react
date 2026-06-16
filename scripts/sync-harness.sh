#!/usr/bin/env bash
#
# Sincroniza as instruções multi-harness a partir da fonte única CLAUDE.md.
# Gera AGENTS.md (Codex) e GEMINI.md (Gemini) e espelha skills/ e agents/
# para os diretórios de cada harness. Use --check no CI para barrar drift.
#
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

CHECK=0
[[ "${1:-}" == "--check" ]] && CHECK=1

HEADER="<!-- GERADO por scripts/sync-harness.sh a partir de CLAUDE.md — NAO EDITE A MAO. -->"
FAIL=0

sync_file() {
    local target="$1"
    local tmp
    tmp="$(mktemp)"
    { printf '%s\n\n' "$HEADER"; cat CLAUDE.md; } >"$tmp"

    if [[ $CHECK -eq 1 ]]; then
        if ! diff -q "$tmp" "$target" >/dev/null 2>&1; then
            echo "DRIFT: $target difere de CLAUDE.md"
            FAIL=1
        fi
    else
        mv "$tmp" "$target"
        echo "sync: $target"
    fi
    rm -f "$tmp" 2>/dev/null || true
}

sync_dir() {
    local src="$1" dest="$2"
    [[ -d "$src" ]] || return 0
    if [[ $CHECK -eq 1 ]]; then
        if ! diff -rq "$src" "$dest" >/dev/null 2>&1; then
            echo "DRIFT: $dest difere de $src"
            FAIL=1
        fi
    else
        mkdir -p "$(dirname "$dest")"
        rm -rf "$dest"
        cp -R "$src" "$dest"
        echo "sync: $dest"
    fi
}

sync_file AGENTS.md
sync_file GEMINI.md

if [[ $CHECK -eq 0 && ! -f .codex ]]; then
    : >.codex
    echo "sync: .codex"
fi

for unit in skills agents; do
    for harness in .claude .gemini .cursor; do
        sync_dir "$unit" "$harness/$unit"
    done
done

if [[ $FAIL -eq 1 ]]; then
    echo "Drift detectado. Rode: bash scripts/sync-harness.sh"
    exit 1
fi

echo "Harness sincronizado."
