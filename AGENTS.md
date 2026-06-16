<!-- GERADO por scripts/sync-harness.sh a partir de CLAUDE.md — NAO EDITE A MAO. -->

# Boilerplate Laravel + React — Instruções Canônicas

> Esta é a **fonte da verdade** das convenções deste repositório. `AGENTS.md` (Codex) e
> `GEMINI.md` (Gemini) são **cópias geradas** por `scripts/sync-harness.sh` — nunca edite as
> cópias à mão; edite este arquivo e rode o script.

Boilerplate opinativo e enxuto para novos sistemas: backoffice **Inertia + React** sobre um
backend **Laravel** em camadas, com isolamento por dono, RBAC sem bypass e API JWT. **Zero
regra de negócio** — só o esqueleto e as decisões de base. O recurso `Item` (+ `Category`) é o
exemplo de referência ponta a ponta; copie o padrão dele.

## Stack

- **Backend:** Laravel 13, PHP 8.4, PostgreSQL 18, Redis, MinIO/S3, Mailpit. Tudo em Docker.
- **Frontend:** Inertia v3 (XHR nativo, **sem Axios**) + React 19 + TypeScript estrito +
  Tailwind 4 + shadcn/ui + Laravel Wayfinder (rotas type-safe em `@/actions` e `@/routes`).
- **Auth:** Fortify (sessão web, 2FA, passkeys) + JWT (`php-open-source-saver/jwt-auth`, HS256)
  no guard `api`.
- **Pacotes:** spatie/laravel-permission (RBAC, sem teams), spatie/laravel-data (DTO),
  owen-it/laravel-auditing (auditoria), spatie/laravel-ciphersweet (LGPD), spatie/laravel-health.

## Princípios inegociáveis

- **Sempre estenda as classes-base — nunca reimplemente.** Um CRUD novo são ~5 arquivos curtos;
  o peso fica nas bases.
- **Explícito > mágico.** Sem bypass de admin, sem filtro manual de dono, sem `env()` fora de
  `config/`.
- **PHPStan/Larastan nível 7**, sem baseline e sem `@phpstan-ignore`. Generics resolvidos com
  `@var`/`@property`/`@extends`/`@implements`.
- **Pint** (preset Laravel + `declare(strict_types=1)`), **ESLint + Prettier**, **TS estrito**
  (`noUncheckedIndexedAccess`, `exactOptionalPropertyTypes`).
- **`components/ui` (shadcn) é intocável.** Só patch mínimo de type-safety quando estritamente
  necessário.
- **Sem comentários `//` explicativos** no código. Docblocks (`/** */`) quando agregam.
- **LGPD:** nunca logue PII; campos sensíveis via CipherSweet.

## Arquitetura em camadas

Fluxo: **Rota → Middleware (`auth` + `UserOwnedScope` + `check-permission`) → Controller (fino) →
Form Request → Service (orquestra) → Repository (dados) → Model → DB → `Inertia::render` / JSON.**

| Base | Responsabilidade |
|---|---|
| `App\Models\BaseModel` | ULID, SoftDeletes, `UserOwnedScope`, `Auditable`, `owner_id` automático no `creating`, `permissionResource()`, `orderScopeFields()`, `preventDeleteWhenHas()` |
| `App\Repositories\BaseRepository<TModel>` | **todo acesso a dados**: CRUD em transação, `search()` (whitelist `$fieldSearchable` + full-text opt-in), delete-guard por relacionamento (`ValidateDeleteException`); abstrato `model()` |
| `App\Services\BaseService<TModel>` | **orquestra**, delega ao Repository; abstrato `repo()` |
| `App\Http\Controllers\Web\BaseController` | `render()` (Inertia), `back()`, `redirectToRoute()` |
| `App\Http\Controllers\Api\BaseApiController` | envelope `{success, data, message}` via `sendResponse`/`sendError` |
| `App\Http\Requests\BaseRequest` | `authorize()=true` (RBAC fica no middleware), `attributes()` de `lang/models`, abstrato `resourceKey()` |
| `App\Http\Resources\BaseResource` | injeta `id`, `is_active`, timestamps |

Concretos declaram generics com `@extends BaseRepository<Item>` etc.

### Isolamento por dono (`owner_id`)
- `BaseModel` com `protected bool $isUserOwned = true;` ativa o `UserOwnedScope` (filtra
  `where owner_id` ou libera quem tem `{recurso} view-any`) e o preenchimento automático de
  `owner_id` no `creating` (via `OwnerContext`).
- **Nunca filtre `owner_id` na mão.** Em testes/seeders, use `OwnerContext::actingAs($user, fn …)`.

### RBAC sem bypass
- Permissões derivam das rotas sob `check-permission`: `PermissionMapper::permission()` usa
  `Str::before($routeName, '.')` como recurso + `getActionMethod()` como ação
  (`store`→`create`, `update`/`move`→`edit`). **Nomes de rota começam com `{recurso}.`** —
  inclusive na API (use `->name('items.api.')`) para compartilhar a mesma permissão.
- `PermissionSeeder` varre as rotas e gera `{recurso} {ação}` (+ `view-any`/`manage-any` p/
  owned, `active` p/ quem tem `is_active`). **Super Admin é um papel com todas as permissões**,
  não um atalho por id. `check-permission` valida **todos** igualmente.
- Front: `HandleInertiaRequests` compartilha `permissions`; hook `usePermissions(resource)` dá
  `canIndex/canCreate/canEdit/canDestroy/canActive`. **Esconder botão ≠ autorizar** — o backend
  sempre valida.
- O `User` é fixado no guard `web` (`protected string $guard_name = 'web';`) para que web e API
  compartilhem um único conjunto de permissões.

### API JWT
- Guard `api` (driver `jwt`). Rotas em `routes/api.php` sob `/api/v1`. `login` público; recursos
  sob `auth:api` + `check-permission`. Erros viram envelope no render central do `bootstrap/app.php`
  (só para `api/*`/`expectsJson`): 422/401/403/404/405/409/400.

### LGPD (CipherSweet)
- `User` encripta `cpf` e `mobile_number` com blind index (`cpf_index`) para busca
  (`User::whereBlind('cpf','cpf_index',$v)`) e unicidade (`EncryptedUniqueRule`). Colunas
  encriptadas são `text`. Mesmo padrão estende a outros campos (email/login exige user provider
  por blind index — ver `docs/`).

## Como adicionar um CRUD (recorra ao `Item`)
1. Migration (ULID + `owner_id` + soft deletes + `is_active` [+ `order`]).
2. `Model extends BaseModel` (`$isUserOwned = true`, fillable, `@property`).
3. `Repository extends BaseRepository` (`model()` + `$fieldSearchable`).
4. `Service extends BaseService` (`repo()`).
5. `Controller extends BaseController` (web) / `BaseApiController` (API), fino.
6. Form Requests `{Ação}{Recurso}Request extends BaseRequest`.
7. `Resource extends BaseResource`.
8. Factory + entrada no `lang/models/{recurso}.php` + rota nomeada `{recurso}.*`.
9. Páginas Inertia tipadas reusando `components/form/*-field` + `usePermissions`.
10. Testes (asserts nativos via `InertiaTestTrait`/`ApiTestTrait`), incluindo **403 sem permissão**.

## Testes
- Pest 4, **integração primeiro** (HTTP→DB), em PostgreSQL (`app_test`), `RefreshDatabase`.
- **Asserts nativos do Laravel** via traits (`tests/InertiaTestTrait.php`, `tests/ApiTestTrait.php`)
  — **não** use `expect()`. Helper `setupUserWithPermissions([...])` semeia permissões + papel +
  autentica.
- Todo recurso novo: caminho feliz + falha + **403 sem permissão**.

## Gate (rode após cada mudança — é o que o CI exige)
```bash
docker compose exec -T app ./vendor/bin/pint              # format (--test no CI)
docker compose exec -T app ./vendor/bin/phpstan analyse   # nível 7, sem baseline
docker compose exec -T app php artisan test               # Pest
docker compose exec -T vite npm run types:check           # tsc --noEmit
docker compose exec -T vite npm run lint                  # ESLint
```
Git hooks (`git-hooks/`) espelham o CI localmente; o CI (`.github/workflows/ci.yml`) é a fonte
da verdade. **Nunca** suba PR vermelho.

## Commits
Semânticos, atômicos, minúsculos: `tipo(escopo): descrição` (`feat`/`fix`/`refactor`/`chore`/
`docs`/`test`/`perf`), título ≤ 100 caracteres. **Sem `Co-authored-by`/trailers.** Só commite
quando pedido.

## Multi-harness
`CLAUDE.md` é canônico; `AGENTS.md`/`GEMINI.md` são cópias geradas por `scripts/sync-harness.sh`
(rode após editar este arquivo; `--check` no CI barra divergência). Skills e subagents ficam em
`skills/` e `agents/` (fonte única, espelhada por harness pelo mesmo script). Tools MCP em
`.mcp.json`. Design system em `DESIGN.md`.
