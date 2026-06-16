---
name: test-generation
description: >-
  Receita para escrever a suíte Pest de um recurso neste boilerplate, integração-first (HTTP → DB)
  sobre PostgreSQL, usando os asserts nativos do Laravel expostos pelas traits (InertiaTestTrait /
  ApiTestTrait) e o helper setupUserWithPermissions. Use ao adicionar ou completar testes de um
  recurso. Cobertura obrigatória: caminho feliz + falha de validação + 403 sem permissão. Nunca usa expect().
---

# Test generation — Pest, integração-first

Copie o padrão de **`tests/Feature/Item/`**. Você testa de fora pra dentro: bate no HTTP e
verifica o banco. Releia o `CLAUDE.md` (seção Testes).

## Regras inegociáveis

- **Integração primeiro**: requisição HTTP (`$this->post/put/delete/get`) + assert no banco.
  Unit só para lógica pura.
- **Asserts nativos via traits — nunca `expect()`.** As traits já estão registradas no
  `tests/Pest.php` (`pest()->use(InertiaTestTrait::class, ApiTestTrait::class)`):
  - `tests/InertiaTestTrait.php`: `assertInertiaComponent`, `assertInertiaList`,
    `assertSuccessRedirect`, `assertValidationErrors`, `assertModelWasCreated`,
    `assertModelWasUpdated`, `assertModelWasDeleted`, `assertDatabaseMissingModel`.
  - `tests/ApiTestTrait.php`: `tokenFor`, `assertApiSuccess`, `assertApiError`.
- **PostgreSQL real (`app_test`) + `RefreshDatabase`** (já aplicado em `Feature` via `Pest.php`).
- `declare(strict_types=1);` no topo de cada arquivo.

## Helpers

- `setupUserWithPermissions(['recursos create', ...])` — semeia permissões, cria papel, atribui e
  autentica. Passe **só** as permissões que o teste exige.
- Recurso owned: crie a fixture dentro de
  `OwnerContext::actingAs($user, fn () => Recurso::factory()->create())` para o `owner_id` casar
  com o usuário autenticado.

## Esqueleto (web) — `tests/Feature/Recurso/RecursoCrudTest.php`

```php
<?php

declare(strict_types=1);

use App\Models\Recurso;
use App\Support\OwnerContext;

it('lista recursos', function (): void {
    $user = setupUserWithPermissions(['recursos index']);
    OwnerContext::actingAs($user, fn () => Recurso::factory()->create());

    $this->assertInertiaList($this->get('/recursos'), 'recurso/index');
});

it('cria um recurso', function (): void {
    setupUserWithPermissions(['recursos create']);

    $this->assertSuccessRedirect($this->post('/recursos', ['name' => 'Novo']), '/recursos');
    $this->assertModelWasCreated('recursos', ['name' => 'Novo']);
});

it('valida nome obrigatório ao criar', function (): void {
    setupUserWithPermissions(['recursos create']);

    $this->assertValidationErrors($this->post('/recursos', ['name' => '']), 'name');
});

it('atualiza um recurso', function (): void {
    $user = setupUserWithPermissions(['recursos edit']);
    $recurso = OwnerContext::actingAs($user, fn () => Recurso::factory()->create());

    $this->assertSuccessRedirect($this->put("/recursos/{$recurso->id}", ['name' => 'Editado']), '/recursos');
    $this->assertModelWasUpdated('recursos', ['id' => $recurso->id, 'name' => 'Editado']);
});

it('exclui um recurso (soft delete)', function (): void {
    $user = setupUserWithPermissions(['recursos destroy']);
    $recurso = OwnerContext::actingAs($user, fn () => Recurso::factory()->create());

    $this->assertSuccessRedirect($this->delete("/recursos/{$recurso->id}"), '/recursos');
    $this->assertModelWasDeleted('recursos', ['id' => $recurso->id]);
});

it('nega criar sem permissão (403)', function (): void {
    setupUserWithPermissions([]);

    $this->post('/recursos', ['name' => 'X'])->assertForbidden();
});
```

## Esqueleto (API JWT) — quando o recurso expõe `/api/v1`

```php
<?php

declare(strict_types=1);

use App\Models\User;

it('lista recursos via API com token e permissão', function (): void {
    $user = setupUserWithPermissions(['recursos index']);

    $this->assertApiSuccess(
        $this->withToken($this->tokenFor($user))->getJson('/api/v1/recursos')
    );
});

it('nega API sem token (401)', function (): void {
    $this->assertApiError($this->getJson('/api/v1/recursos'), 401);
});

it('nega API com token mas sem permissão (403)', function (): void {
    $user = setupUserWithPermissions([]);

    $this->assertApiError(
        $this->withToken($this->tokenFor($user))->getJson('/api/v1/recursos'),
        403,
    );
});
```

## Cobertura mínima (obrigatória)

- [ ] Caminho feliz de cada ação (index, store, update, destroy; + `move`/`active` se existirem).
- [ ] Pelo menos uma falha de validação (`assertValidationErrors`).
- [ ] **403 sem permissão** — web e (se houver) API. Esse teste prova que o RBAC não tem bypass e
      é obrigatório em todo recurso.
- [ ] API com JWT: feliz + 401 (sem token) + 403 (token sem permissão).

## Gate

```bash
docker compose exec -T app php artisan test
```

Entregue só com a suíte verde. Sem `expect()` em lugar nenhum.
