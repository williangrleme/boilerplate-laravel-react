---
name: laravel-security
description: >-
  Checklist de segurança deste boilerplate Laravel: RBAC sem bypass de admin, isolamento por
  owner_id automático e proteção de PII com CipherSweet (LGPD). Use ao adicionar/alterar rotas,
  permissões, recursos por dono ou campos sensíveis, e ao revisar autorização. Garante explícito
  > mágico: nada de filtro manual de dono nem atalho de super admin por id.
---

# Laravel security — RBAC, isolamento por dono e LGPD

Autorização aqui é **explícita e automática** — você configura as peças certas, não escreve
verificação ad-hoc. Releia o `CLAUDE.md` (seções RBAC, Isolamento por dono e LGPD).

## RBAC sem bypass

A permissão é **derivada da rota** pelo middleware `check-permission`:

- `PermissionMapper::permission($routeName, $action)` = `Str::before($routeName, '.')` (recurso) +
  ação normalizada (`store`→`create`, `update`/`move`→`edit`; demais iguais).
- **Por isso o nome da rota define a permissão.** Nomeie toda rota começando com `{recurso}.`.
  Na API, prefixe `->name('recursos.api.')` para **compartilhar a mesma permissão** do web.
- `PermissionSeeder` varre as rotas e gera `{recurso} {ação}` (+ `view-any`/`manage-any` p/ owned,
  `active` p/ quem tem `is_active`). Rode-o após adicionar rotas:
  `php artisan db:seed --class=PermissionSeeder`.

Regras:
- [ ] **Sem atalho de super admin por id.** Super Admin é um **papel** com todas as permissões;
      o `check-permission` valida **todos** igualmente. Nunca escreva `if ($user->id === 1)` ou
      `if ($user->isAdmin())` para liberar acesso.
- [ ] **Form Request não autoriza** — `BaseRequest::authorize()` devolve `true` de propósito; a
      autorização vive no middleware. Não mova RBAC para o `authorize()`.
- [ ] **Frontend não autoriza** — `usePermissions` só esconde UI. O backend sempre revalida.
- [ ] O `User` está fixado no guard `web` (`protected string $guard_name = 'web';`) para que web e
      API compartilhem um único conjunto de permissões. Não troque isso.

## Isolamento por dono (`owner_id`)

- Marque o model com `protected bool $isUserOwned = true;`. Isso liga, via `BelongsToUser` +
  `UserOwnedScope`:
  - filtro automático `where owner_id = <usuário atual>` (ou liberação total para quem tem
    `{recurso} view-any`);
  - preenchimento automático de `owner_id` no evento `creating`, a partir do `OwnerContext`.
- [ ] **Nunca filtre `owner_id` na mão** num controller/repository/query — o scope já faz.
- [ ] **Nunca atribua `owner_id` manualmente** no fluxo normal — vem do `OwnerContext`.
- Em testes/seeders (sem request HTTP), envolva a criação em
  `OwnerContext::actingAs($user, fn () => Recurso::factory()->create())`.

## LGPD / dados pessoais (CipherSweet)

- [ ] **Nunca logue PII** (CPF, telefone, e-mail de cidadão, etc.).
- Campos sensíveis são **encriptados via CipherSweet**, não em texto puro. Padrão no `User`:

```php
public static function configureCipherSweet(EncryptedRow $encryptedRow): void
{
    $encryptedRow
        ->addOptionalTextField('cpf')
        ->addOptionalTextField('mobile_number')
        ->addBlindIndex('cpf', new BlindIndex('cpf_index'));
}
```

- A coluna encriptada é `text` na migration. Para **buscar** por valor encriptado, use o blind
  index: `User::whereBlind('cpf', 'cpf_index', $valor)`. Para **unicidade**, use
  `EncryptedUniqueRule`. Replique esse padrão (campo + blind index + regra) em qualquer outro
  model que armazene dado pessoal pesquisável.

## Outras regras

- [ ] **Sem `env()` fora de `config/`** — leia config, nunca o env direto no código.
- [ ] Erros de API viram envelope `{success, data, message}` no render central de
      `bootstrap/app.php` (apenas `api/*`/`expectsJson`): 422/401/403/404/405/409/400. Não invente
      formato de erro próprio.

## Verificação

```bash
docker compose exec -T app ./vendor/bin/phpstan analyse
docker compose exec -T app php artisan test
```

Toda mudança de autorização precisa de um teste **403 sem permissão** provando a ausência de
bypass — veja a skill `test-generation`.
