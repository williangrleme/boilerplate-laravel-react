---
name: backend-generation
description: >-
  Receita para adicionar (ou alterar) um CRUD no backend Laravel deste boilerplate estendendo as
  classes-base — os ~5 arquivos centrais + factory, lang, rota e (opcional) API/DTO. Use sempre
  que for criar um recurso novo no servidor, espelhando o recurso de referência Item. Garante
  isolamento por owner_id, RBAC sem bypass e PHPStan nível 7.
---

# Backend generation — CRUD em camadas

Copie o recurso de referência **`Item`**. Estenda as bases; **nunca reimplemente**. Substitua
`Recurso`/`recurso`/`recursos` pelo nome do seu modelo (singular PascalCase / kebab / plural).

## Antes de começar

- [ ] Releia o `CLAUDE.md` (princípios + arquitetura em camadas).
- [ ] Defina: campos; é owned? (`$isUserOwned`); tem `order`? precisa de API JWT? quais
      relacionamentos bloqueiam exclusão?
- [ ] Leia os arquivos do `Item` correspondentes a cada passo abaixo como gabarito.

## Passos

### 1. Migration
ULID como PK, `owner_id` (quando owned), soft deletes, `is_active`, `order` se ordenável.

### 2. Model — `app/Models/{Recurso}.php`
`extends App\Models\BaseModel`.

```php
<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\RecursoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property string $id
 * @property int $owner_id
 * @property string $name
 * @property bool $is_active
 */
class Recurso extends BaseModel
{
    /** @use HasFactory<RecursoFactory> */
    use HasFactory;

    protected bool $isUserOwned = true;

    /** @var list<string> */
    protected $fillable = ['name', 'is_active'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
```

- `$isUserOwned = true` ativa o `UserOwnedScope` e o preenchimento automático de `owner_id` no
  `creating`. **Não** filtre `owner_id` na mão.
- Ordenável? `use App\Traits\Sortable;` + sobrescreva `orderScopeFields()` com o grupo de irmãos.
- Bloquear exclusão por relacionamento? `protected array $preventDeleteWhenHas = ['filhos'];`
  (vide `app/Models/Category.php`).

### 3. Repository — `app/Repositories/{Recurso}Repository.php`

```php
<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Recurso;

/**
 * @extends BaseRepository<Recurso>
 */
class RecursoRepository extends BaseRepository
{
    /** @var list<string> */
    protected array $fieldSearchable = ['name'];

    /** @return class-string<Recurso> */
    protected function model(): string
    {
        return Recurso::class;
    }
}
```

`$fieldSearchable` é a whitelist do `search()` (ILIKE). Para full-text, preencha
`$fieldsFullText` (opt-in; exige índice tsvector). CRUD/transação/delete-guard já vêm da base.

### 4. Service — `app/Services/{Recurso}Service.php`

```php
<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Recurso;
use App\Repositories\RecursoRepository;

/**
 * @extends BaseService<Recurso>
 */
class RecursoService extends BaseService
{
    public function __construct(private readonly RecursoRepository $repository) {}

    protected function repo(): RecursoRepository
    {
        return $this->repository;
    }
}
```

Lógica de orquestração extra mora aqui — **não** no controller.

### 5. DTO — `app/Data/{Recurso}Data.php`
`extends Spatie\LaravelData\Data`, tipando o payload validado:

```php
<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Data;

class RecursoData extends Data
{
    public function __construct(
        public string $name,
        public bool $is_active = true,
    ) {}
}
```

### 6. Form Requests — `app/Http/Requests/{Store,Update}{Recurso}Request.php`
`extends BaseRequest`. Só `rules()`, `resourceKey()` e `prepareForValidation()` quando precisar
normalizar (ex.: booleanos). **Não** escreva `authorize()` — a base devolve `true` e o RBAC vive
no middleware.

```php
<?php

declare(strict_types=1);

namespace App\Http\Requests;

class StoreRecursoRequest extends BaseRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('is_active')) {
            $this->merge(['is_active' => $this->boolean('is_active')]);
        }
    }

    protected function resourceKey(): string
    {
        return 'recurso';
    }
}
```

### 7. Resource — `app/Http/Resources/{Recurso}Resource.php`
`extends BaseResource`; faça spread de `parent::toArray($request)` (id, is_active, timestamps).

```php
<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Recurso;
use Illuminate\Http\Request;

class RecursoResource extends BaseResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        /** @var Recurso $recurso */
        $recurso = $this->resource;

        return [
            ...parent::toArray($request),
            'name' => $recurso->name,
        ];
    }
}
```

### 8. Controller web — `app/Http/Controllers/Web/{Recurso}Controller.php`
`extends BaseController`, **fino**: injete o Service, use `$this->render('recurso/pagina', [...])`
e `$this->redirectToRoute('recursos.index')`. Converta o payload com
`RecursoData::from($request->validated())->toArray()`.

### 9. (Opcional) Controller API — `app/Http/Controllers/Api/{Recurso}ApiController.php`
`extends BaseApiController`; devolva `$this->sendResponse(RecursoResource::make($m), 'Mensagem.')`.

### 10. Factory + lang + rota
- **Factory**: `database/factories/{Recurso}Factory.php`. Em recursos owned, `owner_id` vem do
  `OwnerContext` — crie dentro de `OwnerContext::actingAs(...)` (vide `ItemFactory`).
- **Lang**: `lang/{locale}/models/{recurso}.php` com `singular`, `plural`, `attributes` (usado por
  `BaseRequest::attributes()`).
- **Rota nomeada começando com `{recurso}.`** em `routes/web/` (`Route::resource('recursos', ...)`).
  Para API, prefixe `->name('recursos.api.')` para **compartilhar a mesma permissão**.

## RBAC e isolamento (automáticos — você só nomeia certo)

- A permissão deriva do nome da rota: `PermissionMapper` usa `Str::before($name,'.')` como recurso
  e a ação (`store`→`create`, `update`/`move`→`edit`). **Por isso o nome da rota importa.**
- `php artisan db:seed --class=PermissionSeeder` varre as rotas e gera `{recurso} {ação}` (+
  `view-any`/`manage-any` para owned, `active` para quem tem `is_active`).
- Super Admin é um **papel** com todas as permissões — nunca um atalho por id. Sem bypass.

## Gate (obrigatório antes de "pronto")

```bash
docker compose exec -T app ./vendor/bin/pint
docker compose exec -T app ./vendor/bin/phpstan analyse
docker compose exec -T app php artisan test
```

- [ ] `declare(strict_types=1)` em todo arquivo PHP.
- [ ] Sem comentário `//` explicativo; docblocks só onde agregam.
- [ ] Nenhuma reimplementação do que as bases já fazem.
- [ ] Tocou PII ou autorização sensível? Veja a skill `laravel-security`.
- [ ] Testes do recurso (incl. **403 sem permissão**)? Veja a skill `test-generation`.
