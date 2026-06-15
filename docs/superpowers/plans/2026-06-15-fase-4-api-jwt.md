# Fase 4 — API JWT (Plan)

> Planos/specs/docs deste boilerplate moram AQUI (nunca no oráculo).

**Goal:** Expor o `Item` via API v1 autenticada por JWT (HS256), com o mesmo envelope `{success,data,message}`, o mesmo RBAC (sem bypass) e o mesmo isolamento por `owner_id` do web — provado por testes com asserts nativos.

**Arquitetura:** `php-open-source-saver/jwt-auth` no guard `api` (driver `jwt`). Rotas em `routes/api.php` sob prefixo `/api/v1`. Auth pública (`login`) + recursos sob `auth:api` + `check-permission`. Nomes de rota dos recursos começam com `items.` (→ `PermissionMapper::resource()` = `Str::before(name,'.')`) para reusar as permissões do web. Erros caem no render central do `bootstrap/app.php` (envelope só em `api/*`/`expectsJson`).

**Decisões herdadas:** envelope via `BaseApiController`+`ResponseUtil` (Fase 2); RBAC aplicado igualmente (teste 403 obrigatório); isolamento via `UserOwnedScope` (binding de rota já filtra dono → 404 para item de outro).

## Chunks (commit por chunk, gate verde)

### A — Auth JWT
- `User implements JWTSubject` (`getJWTIdentifier`/`getJWTCustomClaims`).
- `config/auth.php`: guard `api` (`driver=jwt`, `provider=users`). `.env.example`: `JWT_SECRET=`.
- `routes/api.php` registrado em `bootstrap/app.php` (`withRouting api:`).
- `Api/AuthApiController`: `login` (attempt→token | 401), `me`, `logout`.
- `tests/ApiTestTrait` (asserts nativos: `assertApiSuccess`/`assertApiError`/`tokenFor`) + bind no `Pest.php`.
- Testes: login ok → token; credenciais erradas → 401; `me` sem token → 401.

### B — Item CRUD na API
- `Api/ItemApiController extends BaseApiController` (index/store/show/update/destroy) reusando `ItemService`+`ItemData`+`ItemResource`.
- Rotas `items.api.*` sob `auth:api`+`check-permission`.
- `bootstrap/app.php`: caso 403 (HttpException 403) → envelope.
- Testes: CRUD feliz (com token+permissão); sem token → 401; sem permissão → 403; payload inválido → 422; item de outro dono → 404 (isolamento).

## Pronto quando
- CRUD + auth provados; 401/403/422/404 no envelope; gate verde (pint, phpstan nível 7, pest); `php artisan route:list --path=api` mostra as rotas.
