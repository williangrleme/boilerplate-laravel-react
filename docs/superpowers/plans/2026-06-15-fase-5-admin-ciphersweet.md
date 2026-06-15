# Fase 5 — Admin User/Role + CipherSweet (LGPD) (Plan)

> Planos/specs/docs deste boilerplate moram AQUI (nunca no oráculo).

**Goal:** Demonstrar criptografia de PII (LGPD) com CipherSweet em campos sensíveis do `User`, busca por blind index, e um backoffice mínimo de `User`/`Role` sob o mesmo RBAC.

**Decisão de escopo (CipherSweet):** encripto **`cpf` + `mobile_number`** (PII inequívoca, sem acoplamento com auth) com **blind index** para busca e unicidade (`EncryptedUniqueRule`). **Não** encripto `email`/`name`: o `email` é a credencial de login do Fortify — encriptá-lo exigiria um user provider por blind index e reescreveria login/registro/reset/verificação, além de vazar email em claro no `password_reset_tokens`. O padrão é idêntico e fica **documentado** como extensão (adicionar `->addField('email')->addBlindIndex(...)` + provider por blind index).

## Chunks (commit por chunk, gate verde)

### A — CipherSweet em cpf + mobile_number
- Publicar migrations (`blind_indexes`) + config; gerar `CIPHERSWEET_KEY` (.env + chave fixa no phpunit.xml).
- Migration: add `cpf` (text, nullable), `mobile_number` (text, nullable) em users.
- `User implements CipherSweetEncrypted` + `UsesCipherSweet` + `configureCipherSweet` (addField cpf+mobile, addBlindIndex `cpf_index`). Fillable + @property.
- UserFactory: cpf/mobile fake.
- Testes (asserts nativos): coluna `cpf` no banco é ciphertext (≠ valor original) e o model devolve em claro; `whereBlind('cpf','cpf_index',$v)` acha o usuário.

### B — Backoffice User/Role
- `UserController` + `RoleController` (web, `Route::resource`, `check-permission`), finos sobre service/repo.
- `UserService`/`UserRepository`, `RoleService`/`RoleRepository` (Role: nome + permissões; User: dados + roles).
- Form Requests: email `Rule::unique`, cpf `Rule::encryptedUnique(User::class,'cpf_index')`.
- Páginas Inertia (index/create/edit) reusando `form/*-field` + `usePermissions`.
- Seeder: papel "Editor" ganha `users`/`roles` index? Não — só Super Admin administra; Editor segue com items.
- Testes: CRUD user/role feliz; **403 sem permissão**; cpf duplicado → 422 (encryptedUnique).

## Pronto quando
- cpf/mobile encriptados e buscáveis provados; admin User/Role no gate verde; 403 coberto; `migrate:fresh --seed` limpo.
