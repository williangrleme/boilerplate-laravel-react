---
name: frontend-generation
description: >-
  Receita para criar páginas Inertia tipadas (index/create/edit) no frontend React deste
  boilerplate, reusando os components/form/*-field, as rotas type-safe do Wayfinder e o hook
  usePermissions, sob TypeScript estrito. Use sempre que adicionar a UI de um recurso, espelhando
  resources/js/pages/item/. Mantém o shadcn (components/ui) intocável.
---

# Frontend generation — páginas Inertia tipadas

Copie as páginas do recurso de referência **`Item`** (`resources/js/pages/item/index.tsx`,
`create.tsx`, `edit.tsx`). Substitua `recurso`/`Recurso` pelo seu modelo.

## Antes de começar

- [ ] Releia o `CLAUDE.md` (princípios de frontend).
- [ ] Confirme que o backend do recurso existe: action do Wayfinder em
      `@/actions/App/Http/Controllers/Web/{Recurso}Controller` e tipos em `@/types/{recurso}`.
- [ ] Decisão de UI não trivial? Feche-a com a skill/agent de design antes de codar.

## Regras inegociáveis

- **TS estrito**: `noUncheckedIndexedAccess`, `exactOptionalPropertyTypes`. Sem `any`, sem `as`
  para silenciar o compilador, sem `@ts-ignore`. Props opcionais usam `?` exato.
- **`components/ui` (shadcn) é intocável.** Componha por cima; nunca redesenhe o primitivo.
- **Inertia = XHR nativo, sem Axios.** Submeta com `<Form {...Controller.acao.form(id?)}>` ou
  `router.get/post/...`.
- **Rotas só via Wayfinder** — nunca hard-code URL.
- Sem comentário `//` explicativo.

## Passo a passo

### index — `resources/js/pages/{recurso}/index.tsx`
- `interface Props` com a lista paginada como `{ data: Recurso[] }` (vem de
  `Resource::collection(...)`), além de `filters` e quaisquer `options` de selects.
- `const { canCreate, canEdit, canDestroy, canActive } = usePermissions('recursos');` e
  **condicione** botões/ações a essas flags.
- Cabeçalho com `Heading`; botão "Novo" só se `canCreate`, via `<Link href={Controller.create()}>`.
- Lista em `divide-y rounded-md border`; estado vazio com mensagem em `text-muted-foreground`.
- Ações por linha via `<Form {...Controller.destroy.form(item.id)}>` etc.; ação de toggle
  (`active`) também por `<Form>`.
- `Pagina.layout = { breadcrumbs: [{ title: '...', href: Controller.index() }] };`.

### create — `resources/js/pages/{recurso}/create.tsx`
- `<Form {...Controller.store.form()} className="space-y-4">`; o callback dá `{ processing, errors }`.
- Use os campos prontos: `TextField`, `SelectField`, `CheckboxGroup` de `@/components/form/*`,
  passando `error={errors.campo}`.
- Booleano `is_active`: replique o par `<input type="hidden" name="is_active" value="0" />` +
  `<input type="checkbox" name="is_active" value="1" defaultChecked />` do `item/create.tsx`, para
  o valor desmarcado chegar ao backend.
- Submit `<Button type="submit" disabled={processing}>`.
- `<Head title="Novo recurso" />` e `Pagina.layout` com breadcrumbs.

### edit — `resources/js/pages/{recurso}/edit.tsx`
- `interface Props { recurso: Recurso; ... }`; `<Form {...Controller.update.form(recurso.id)}>`.
- Preencha os campos com `defaultValue` a partir do `recurso`.

## Permissões (esconder ≠ autorizar)

`usePermissions(resource)` lê as flags compartilhadas por `HandleInertiaRequests` e serve **só**
para mostrar/ocultar UI. O backend **sempre** revalida via `check-permission`. Nunca trate o hook
como autorização real.

## Tipos

Tipos do recurso vivem em `@/types/{recurso}`. Mantenha-os em sincronia com o `Resource` do
backend (o que `toArray()` devolve = o shape que o front consome).

## Gate (obrigatório antes de "pronto")

```bash
docker compose exec -T vite npm run types:check
docker compose exec -T vite npm run lint
```

- [ ] `tsc --noEmit` verde, sem `any`/`as`/`@ts-ignore`.
- [ ] ESLint + Prettier verdes.
- [ ] `components/ui` não foi redesenhado.
- [ ] Toda ação destrutiva/edição condicionada à permissão correta.
