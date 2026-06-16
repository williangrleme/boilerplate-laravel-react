# Boilerplate Laravel + React

Boilerplate **opinativo e enxuto** para iniciar novos sistemas: backoffice
**Inertia + React** sobre um backend **Laravel em camadas**, com isolamento por dono,
RBAC sem bypass e API JWT. **Zero regra de negócio** — só o esqueleto e as decisões de base.

O recurso `Item` (+ `Category`) é o **exemplo de referência ponta a ponta**. Para criar um
recurso novo, copie o padrão dele.

> A fonte da verdade das convenções deste repositório é o [`CLAUDE.md`](CLAUDE.md). Este
> README é a porta de entrada para humanos.

## Filosofia

- **Estenda as classes-base — nunca reimplemente.** Um CRUD novo são ~5 arquivos curtos no
  backend; o peso fica nas bases (`BaseModel`, `BaseRepository`, `BaseService`, controllers
  e requests base).
- **Explícito > mágico.** Sem bypass de admin, sem filtro manual de dono, sem `env()` fora
  de `config/`.
- **Isolamento por dono (`owner_id`).** Modelos marcados como _user-owned_ filtram e
  preenchem `owner_id` automaticamente — você nunca escreve `where('owner_id', ...)` na mão.
- **RBAC sem bypass.** As permissões derivam das rotas. Super Admin é um **papel com todas
  as permissões**, não um atalho por id. O backend valida **sempre** — esconder um botão no
  front não autoriza nada.
- **ULID** como chave primária em todos os modelos de domínio (via `BaseModel`).
- **DTOs** (`spatie/laravel-data`) para entrada/saída tipada.
- **Zero regra de negócio.** O boilerplate entrega o esqueleto e os padrões; a lógica do seu
  domínio é sua.

## Stack

**Backend**

- Laravel 13, PHP 8.4
- PostgreSQL 18, Redis, MinIO/S3, Mailpit — tudo em Docker
- Autenticação: Fortify (sessão web, 2FA, passkeys) + JWT
  (`php-open-source-saver/jwt-auth`, HS256) no guard `api`
- Pacotes: `spatie/laravel-permission` (RBAC, sem teams), `spatie/laravel-data` (DTO),
  `owen-it/laravel-auditing` (auditoria), `spatie/laravel-ciphersweet` (LGPD),
  `spatie/laravel-health`

**Frontend**

- Inertia v3 (XHR nativo, **sem Axios**) + React 19 + TypeScript estrito
- Tailwind 4 + shadcn/ui
- Laravel Wayfinder (rotas type-safe em `@/actions` e `@/routes`)

**Qualidade**

- Pint (format) · PHPStan/Larastan nível 7 · Pest 4 (testes) · ESLint + Prettier · `tsc`

## Quick start (Docker)

Pré-requisitos: Docker + Docker Compose.

```bash
docker compose up -d --build
docker compose exec app composer setup
```

O script `composer setup` (definido em `composer.json`) executa, em ordem:

```text
composer install
copia .env.example → .env (se não existir)
php artisan key:generate
php artisan migrate --force
npm install
npm run build
bash git-hooks/install.sh     # instala os git hooks locais
```

Depois disso, gere os segredos que o boilerplate **não** preenche sozinho e rode os seeders
de RBAC:

```bash
docker compose exec app php artisan jwt:secret           # preenche JWT_SECRET
docker compose exec app php artisan ciphersweet:generate-key   # preenche CIPHERSWEET_KEY
docker compose exec app php artisan db:seed               # permissões + papéis
```

> `JWT_SECRET` e `CIPHERSWEET_KEY` começam **vazios** no `.env.example` por design — sem eles
> a API JWT e a criptografia de PII não funcionam.

### Endereços (portas reais do `docker-compose.yml`)

| Serviço | URL / porta | Observação |
|---|---|---|
| App (Laravel) | http://localhost:8000 | `APP_PORT` |
| Vite (HMR) | http://localhost:5273 | `VITE_PORT` (→ 5173 no container) |
| Mailpit (UI) | http://localhost:8125 | `MAILPIT_UI_PORT` (→ 8025) |
| MinIO (console) | http://localhost:9001 | `MINIO_CONSOLE_PORT` |
| PostgreSQL | interno (`postgres:5432`) | sem porta exposta no host |
| Redis | interno (`redis:6379`) | sem porta exposta no host |

Serviços que sobem com o compose: `app`, `vite`, `queue`, `scheduler`, `postgres`, `redis`,
`minio`, `mailpit`. As portas são parametrizáveis pelas variáveis acima no `.env`.

## Arquitetura em camadas

Toda requisição percorre o mesmo caminho previsível:

```text
Rota
 → Middleware (auth + UserOwnedScope + check-permission)
 → Controller (fino)
 → Form Request (validação)
 → Service (orquestra)
 → Repository (todo acesso a dados)
 → Model
 → DB
 → Inertia::render  /  JSON
```

### Classes-base

| Base | Responsabilidade |
|---|---|
| `App\Models\BaseModel` | ULID, SoftDeletes, `UserOwnedScope`, auditoria, `owner_id` automático no `creating`, `permissionResource()`, `orderScopeFields()`, `preventDeleteWhenHas()` |
| `App\Repositories\BaseRepository<TModel>` | **todo acesso a dados**: CRUD em transação, `search()` (whitelist `$fieldSearchable` + full-text opt-in), delete-guard por relacionamento; abstrato `model()` |
| `App\Services\BaseService<TModel>` | **orquestra** e delega ao Repository; abstrato `repo()` |
| `App\Http\Controllers\Web\BaseController` | `render()` (Inertia), `back()`, `redirectToRoute()` |
| `App\Http\Controllers\Api\BaseApiController` | envelope `{ success, data, message }` via `sendResponse`/`sendError` |
| `App\Http\Requests\BaseRequest` | `authorize() = true` (RBAC fica no middleware), `attributes()` de `lang/models`; abstrato `resourceKey()` |
| `App\Http\Resources\BaseResource` | injeta `id`, `is_active`, timestamps |

Os concretos declaram os generics com docblocks, ex.: `@extends BaseRepository<Item>`.

### Isolamento por dono (`owner_id`)

- Marcar o modelo com `protected bool $isUserOwned = true;` ativa o `App\Scopes\UserOwnedScope`
  (filtra `where owner_id`, ou libera quem tem a permissão `{recurso} view-any`) **e** o
  preenchimento automático de `owner_id` no evento `creating` (via `App\Support\OwnerContext`).
- **Nunca filtre `owner_id` na mão.** Em testes e seeders, entre no contexto de um usuário com
  `OwnerContext::actingAs($user, fn () => ...)`.

### RBAC sem bypass (derivado das rotas)

- As permissões saem dos nomes de rota sob o middleware `check-permission`:
  `App\Support\PermissionMapper` usa `Str::before($routeName, '.')` como **recurso** e o método
  da action como **ação** (`store`→`create`, `update`/`move`→`edit`).
- Por isso **os nomes de rota começam com `{recurso}.`** — inclusive na API, que usa
  `->name('items.api.')` para **compartilhar a mesma permissão** da web.
- O `PermissionSeeder` varre as rotas e gera `{recurso} {ação}` (+ `view-any`/`manage-any`
  para recursos _owned_, `active` para quem tem `is_active`).
- **Super Admin** é um papel com todas as permissões, não um atalho por id; `check-permission`
  valida todos igualmente.
- O `User` é fixado no guard `web` (`$guard_name = 'web'`), para que web e API compartilhem um
  único conjunto de permissões.
- No front, `HandleInertiaRequests` compartilha `permissions`; o hook `usePermissions(resource)`
  expõe `canIndex/canCreate/canEdit/canDestroy/canActive`. **Esconder botão ≠ autorizar.**

### API JWT

- Guard `api` (driver `jwt`). Rotas em `routes/api.php` sob `/api/v1`.
- `auth/login` é público; os recursos ficam sob `auth:api` + `check-permission`.
- Erros viram o **envelope JSON** no render central do `bootstrap/app.php` (apenas para
  `api/*` ou requisições `expectsJson`): 422, 401, 403, 404, 405, 409, 400.

### LGPD (CipherSweet)

- O `User` encripta `cpf` e `mobile_number` com **blind index** (`cpf_index`) para busca
  (`User::whereBlind('cpf', 'cpf_index', $v)`) e unicidade (`EncryptedUniqueRule`). Colunas
  encriptadas são `text`.
- O mesmo padrão estende a outros campos sensíveis. **Nunca logue PII.**

## Como adicionar um CRUD

Use o `Item` como molde — o conjunto **central de ~5 arquivos** no backend é:

| Camada | Arquivo de referência |
|---|---|
| Model | `app/Models/Item.php` (`extends BaseModel`, `$isUserOwned = true`, `$fillable`, `@property`) |
| Repository | `app/Repositories/ItemRepository.php` (`model()` + `$fieldSearchable`) |
| Service | `app/Services/ItemService.php` (`repo()`) |
| Controller | `app/Http/Controllers/Web/ItemController.php` (fino) e `app/Http/Controllers/Api/ItemApiController.php` |
| Form Requests | `app/Http/Requests/StoreItemRequest.php`, `UpdateItemRequest.php` (`extends BaseRequest`) |

E ao redor desse núcleo:

1. **Migration** — ULID + `owner_id` + soft deletes + `is_active` (e `order`, se ordenável):
   `database/migrations/2026_06_15_230000_create_items_table.php`.
2. **Resource** — `app/Http/Resources/ItemResource.php` (`extends BaseResource`).
3. **DTO** — `app/Data/ItemData.php`.
4. **Factory** — `database/factories/ItemFactory.php`.
5. **Rótulos** — `lang/pt_BR/models/item.php` (+ `lang/en/...`) para os atributos.
6. **Rotas nomeadas** `{recurso}.*` — `routes/web/item.php` (web) e bloco em `routes/api.php`
   com `->name('items.api.')`.
7. **Páginas Inertia tipadas** — `resources/js/pages/item/` reusando `components/form/*-field`
   e o hook `usePermissions`; tipos em `resources/js/types/item.ts`. As rotas type-safe são
   geradas pelo Wayfinder em `resources/js/actions/...`.
8. **Testes** — caminho feliz + falha + **403 sem permissão** (veja abaixo).

## Testes

- **Pest 4, integração primeiro** (HTTP → DB), em PostgreSQL (`app_test`) com `RefreshDatabase`.
- **Asserts nativos do Laravel** via traits — **não** use `expect()`. As traits
  (`tests/InertiaTestTrait.php`, `tests/ApiTestTrait.php`) embrulham os asserts de Inertia e da
  API.
- O helper `setupUserWithPermissions([...])` semeia permissões + papel e autentica o usuário.
- **Todo recurso novo** tem: caminho feliz + falha + **teste de 403 sem permissão**.

Os testes do `Item` cobrem o padrão completo e servem de referência:

```text
tests/Feature/Item/ItemCrudTest.php
tests/Feature/Item/ItemAuthorizationTest.php      # 403 sem permissão
tests/Feature/Item/ItemIsolationTest.php          # isolamento por owner_id
tests/Feature/Item/ItemActiveToggleTest.php
tests/Feature/Item/ItemOrderingTest.php
tests/Feature/Api/ItemApiTest.php                 # API JWT + envelope
```

## Gate (rode após cada mudança — é o que o CI exige)

```bash
docker compose exec -T app ./vendor/bin/pint              # format (--test no CI)
docker compose exec -T app ./vendor/bin/phpstan analyse   # nível 7, sem baseline
docker compose exec -T app php artisan test               # Pest
docker compose exec -T vite npm run types:check           # tsc --noEmit
docker compose exec -T vite npm run lint                  # ESLint
```

Os git hooks em `git-hooks/` espelham o CI localmente; o CI
(`.github/workflows/ci.yml`) é a fonte da verdade. **Nunca** suba PR vermelho.

> Restrições do gate: PHPStan **sem baseline e sem `@phpstan-ignore`**; Pint com preset
> Laravel + `declare(strict_types=1)`; TS estrito (`noUncheckedIndexedAccess`,
> `exactOptionalPropertyTypes`); `components/ui` (shadcn) é intocável; **sem comentários
> `//` explicativos** no código (docblocks `/** */` quando agregam valor).

## Estrutura do projeto

```text
.
├── app/
│   ├── Actions/            # ações de aplicação (ex.: Fortify)
│   ├── Concerns/
│   ├── Console/
│   ├── Data/               # DTOs (spatie/laravel-data) — ItemData
│   ├── Exceptions/         # GenericException, ValidateDeleteException, ...
│   ├── Helpers/            # ResponseUtil (envelope da API)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/        # BaseApiController, AuthApiController, ItemApiController
│   │   │   ├── Settings/
│   │   │   └── Web/        # BaseController, ItemController, UserController, RoleController
│   │   ├── Middleware/     # CheckPermission, HandleInertiaRequests, HandleAppearance
│   │   ├── Requests/       # BaseRequest + Store/Update{Recurso}Request
│   │   └── Resources/      # BaseResource + {Recurso}Resource
│   ├── Models/             # BaseModel, Item, Category, User, ...
│   ├── Providers/
│   ├── Repositories/       # BaseRepository + {Recurso}Repository
│   ├── Scopes/             # UserOwnedScope
│   ├── Services/           # BaseService + {Recurso}Service, OrderService
│   ├── Support/            # OwnerContext, PermissionMapper
│   └── Traits/             # BelongsToUser, Sortable
├── bootstrap/app.php       # middleware + render central de erros JSON
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/            # PermissionSeeder, RoleSeeder, DatabaseSeeder
├── docker/                 # Dockerfile, php.ini, postgres/init.sql
├── docker-compose.yml      # app, vite, queue, scheduler, postgres, redis, minio, mailpit
├── git-hooks/              # commit-msg, pre-commit, pre-push, install.sh
├── lang/                   # en/, pt_BR/ (models/{recurso}.php)
├── resources/js/
│   ├── actions/            # rotas type-safe geradas (Wayfinder)
│   ├── components/         # ui (shadcn, intocável), form/*-field, ...
│   ├── hooks/              # usePermissions, ...
│   ├── layouts/
│   ├── pages/              # item/, user/, role/, settings/, auth/, dashboard, welcome
│   ├── routes/             # rotas type-safe geradas (Wayfinder)
│   └── types/
├── routes/
│   ├── api.php             # /api/v1 (JWT)
│   ├── web.php             # entrada web
│   └── web/                # item.php, admin.php (+ settings.php)
├── scripts/sync-harness.sh # gera AGENTS.md e GEMINI.md a partir do CLAUDE.md
├── tests/
│   ├── Feature/            # integração-first
│   ├── Unit/
│   ├── ApiTestTrait.php
│   ├── InertiaTestTrait.php
│   └── Pest.php
├── CLAUDE.md               # fonte da verdade das convenções
├── AGENTS.md / GEMINI.md   # cópias geradas (não editar à mão)
├── composer.json
└── package.json
```

## Tooling multi-harness

O [`CLAUDE.md`](CLAUDE.md) é a **fonte canônica** das instruções de IA deste repositório.
`AGENTS.md` (Codex) e `GEMINI.md` (Gemini) são **cópias geradas** por
`scripts/sync-harness.sh` — **nunca edite as cópias à mão**: edite o `CLAUDE.md` e rode o
script.

```bash
bash scripts/sync-harness.sh           # regenera AGENTS.md e GEMINI.md
bash scripts/sync-harness.sh --check    # falha se houver divergência (usado no CI)
```

## Commits

Mensagens semânticas, atômicas e enxutas: `tipo(escopo): descrição`
(`feat` / `fix` / `refactor` / `chore` / `docs` / `test` / `perf`), título ≤ 100 caracteres.
**Sem `Co-authored-by` / trailers.** Só commite quando pedido.
