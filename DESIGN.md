# Design System — Boilerplate Laravel + React

> **Fonte da verdade visual** deste boilerplate. É **shadcn-first** e **neutro de marca**:
> aqui não há identidade de cliente — nenhuma cor de marca, logo ou tema próprio. Cada
> sistema novo herda este esqueleto e troca **apenas** o `--primary` (placeholder) pela cor
> da sua marca. Todo o resto (neutros, estados, tipografia, forma) já é decisão de base.
>
> Os tokens abaixo **refletem o que já está em `resources/css/app.css`** — não invente
> outros. Ao mudar um token, edite o CSS e atualize esta doc.
>
> **`resources/js/components/ui` (shadcn) é intocável.** Este documento descreve como
> **usar** os primitivos e os tokens; não é licença para reescrevê-los (só patch mínimo de
> type-safety, conforme `CLAUDE.md`).

---

## 1. Princípios

1. **shadcn-first.** Sempre que um primitivo de `components/ui` resolve, use-o — não
   recrie botão, input, dialog etc. Componha por cima.
2. **Token, nunca valor cru.** Cores via classes utilitárias dos pares semânticos
   (`bg-primary`, `text-muted-foreground`…), espaçamento pela escala base 4px, raio via
   `--radius`. Nunca `#hex`, `oklch(...)` inline ou `px` mágico em componente.
3. **Neutro de marca.** O esqueleto é cinza (neutro) + um `--primary` placeholder. Cor só
   aparece com intenção (primário, estados semânticos). Sem decoração gratuita.
4. **Light + dark sempre.** Todo token tem par em `:root` e `.dark`. Nunca cor que só
   funciona em um tema.
5. **Sentence case** em toda a interface. Peso (não cor, não itálico) é o diferenciador da
   hierarquia. **Sem itálico** no chrome (navegação, labels, botões, tabelas).

---

## 2. Tokens — CSS variables (padrão shadcn)

Os tokens vivem em `resources/css/app.css` em **dois lugares**:

- `@theme { … }` expõe cada variável como utilitário Tailwind (`--color-primary` →
  `bg-primary`/`text-primary`). **Não edite os mapeamentos** — eles só apontam para as
  variáveis abaixo.
- `:root { … }` (light) e `.dark { … }` (dark) definem os **valores** em `oklch()`.

Cada cor é um **par semântico** `background / foreground`: o `*-foreground` é o que escreve
**em cima** do fundo correspondente (ex.: texto sobre `bg-primary` é `text-primary-foreground`).

### 2.1 Família neutra

Os neutros são **escala de cinza puro** em OKLCH (croma `0`) — equivalente, em intenção, ao
**`zinc` do Tailwind**: a mesma escala fria/neutra de cinzas, sem matiz. É a base de fundo,
texto, bordas e superfícies. **Não troque por outra família** ao adotar o boilerplate; ela é
de propósito neutra de marca.

### 2.2 Primary — placeholder a trocar

`--primary` / `--primary-foreground` hoje é **cinza quase-preto** (em light) — um
**placeholder neutro**, de propósito sem marca. **É o único token que cada projeto troca**
pela cor da sua identidade. Ao trocar, defina os dois valores (light e dark) e garanta
contraste do `*-foreground` por cima. Todo o resto do design permanece.

### 2.3 Tabela de tokens (valores reais de `app.css`)

| Token (par) | Light `:root` | Dark `.dark` | Uso |
|---|---|---|---|
| `background` / `foreground` | `oklch(1 0 0)` / `oklch(0.145 0 0)` | `oklch(0.145 0 0)` / `oklch(0.985 0 0)` | Fundo da página e texto principal |
| `card` / `card-foreground` | `oklch(1 0 0)` / `oklch(0.145 0 0)` | `oklch(0.145 0 0)` / `oklch(0.985 0 0)` | Superfície de cartão e seu texto |
| `popover` / `popover-foreground` | `oklch(1 0 0)` / `oklch(0.145 0 0)` | `oklch(0.145 0 0)` / `oklch(0.985 0 0)` | Camadas flutuantes (dropdown, tooltip, toast) |
| `primary` / `primary-foreground` | `oklch(0.205 0 0)` / `oklch(0.985 0 0)` | `oklch(0.985 0 0)` / `oklch(0.205 0 0)` | **Placeholder.** Ação principal, ênfase |
| `secondary` / `secondary-foreground` | `oklch(0.97 0 0)` / `oklch(0.205 0 0)` | `oklch(0.269 0 0)` / `oklch(0.985 0 0)` | Ação secundária, chip neutro |
| `muted` / `muted-foreground` | `oklch(0.97 0 0)` / `oklch(0.556 0 0)` | `oklch(0.269 0 0)` / `oklch(0.708 0 0)` | Fundo apagado; **texto de apoio** (legendas, placeholder) |
| `accent` / `accent-foreground` | `oklch(0.97 0 0)` / `oklch(0.205 0 0)` | `oklch(0.269 0 0)` / `oklch(0.985 0 0)` | Realce sutil de hover/seleção |
| `destructive` / `destructive-foreground` | `oklch(0.577 0.245 27.325)` / `oklch(0.577 0.245 27.325)` | `oklch(0.396 0.141 25.723)` / `oklch(0.637 0.237 25.331)` | Ação/estado perigoso (excluir) |
| `border` | `oklch(0.922 0 0)` | `oklch(0.269 0 0)` | Linhas e divisões (default global via `@layer base`) |
| `input` | `oklch(0.922 0 0)` | `oklch(0.269 0 0)` | Borda de campos de formulário |
| `ring` | `oklch(0.87 0 0)` | `oklch(0.439 0 0)` | Anel de foco (`focus-visible`) |

> **Atenção** ao `destructive`: hoje `background` e `foreground` têm o **mesmo valor** em
> light. Os primitivos shadcn contornam isso usando `text-white` sobre `bg-destructive` (ver
> `button.tsx`/`badge.tsx`). Siga o mesmo padrão; não dependa de `text-destructive-foreground`
> como "contraste sobre destructive".

### 2.4 Tokens auxiliares (mesma fonte)

- **Sidebar** — família dedicada (`sidebar`, `sidebar-foreground`, `sidebar-primary`,
  `sidebar-accent`, `sidebar-border`, `sidebar-ring` + `*-foreground`), consumida pelo
  primitivo `sidebar.tsx`. Não use fora da navegação lateral.
- **Charts** — `chart-1` … `chart-5` (única paleta **com matiz** do sistema). Use **só** em
  data-viz (matplotlib/gráficos), nunca como cor de UI.

---

## 3. Estados semânticos (success / info / warning / error)

O CSS de base traz **apenas `destructive`** como cor de estado. Os demais estados de
feedback são entregues via primitivos (sonner, alert) **mapeados a tokens existentes** —
não há `--success`/`--warning`/`--info` no `app.css`, então **não os invente como token**.
Padronize assim:

| Estado | Canal preferido | Como expressar (sem token novo) |
|---|---|---|
| **error** | `toast.error` / `<Alert variant="destructive">` | Token `destructive` (já existe) |
| **success** | `toast.success` | Cor de sucesso embutida no sonner; texto sentence case |
| **warning** | `toast.warning` / `<Alert>` + ícone | `<Alert>` neutro com ícone de aviso; ênfase pelo ícone/cópia |
| **info** | `toast.info` / `<Alert>` | `<Alert>` neutro (`bg-background`) com ícone informativo |

Diretrizes:

- **Feedback transitório → `sonner`** (toast, canto inferior-direito, já lê o tema atual).
  Erro de validação de formulário fica **inline no campo** (`aria-invalid` ⇒ `ring-destructive`).
- **Feedback persistente/contextual → `Alert`**. Use ícone (lucide) para carregar o
  significado do estado; não dependa só de cor (acessibilidade).
- Se um produto realmente precisar de `success`/`warning`/`info` **como cor de marca**,
  promova-os primeiro como pares de token em `app.css` (light+dark) — só então consuma.

---

## 4. Tipografia

### 4.1 Família única

Uma só família, definida em `--font-sans` no `@theme`:

```
Instrument Sans, ui-sans-serif, system-ui, sans-serif, <emoji fallbacks>
```

Exposta como `font-sans` (default do `body`). **Sem segunda família** (sem serif, sem mono
decorativa). Mono só onde semântica (código), via utilitário do Tailwind, não como token de
marca.

### 4.2 Hierarquia

Peso e tamanho fazem a hierarquia — **nunca cor nem itálico**. Use a escala de tipografia do
Tailwind; abaixo o mapa canônico:

| Papel | Tamanho / peso (Tailwind) | Uso |
|---|---|---|
| **Display** | `text-3xl`/`text-4xl` · `font-semibold` · `tracking-tight` | Título de página/herói (1 por tela) |
| **H1** | `text-2xl` · `font-semibold` · `tracking-tight` | Título principal de conteúdo |
| **H2** | `text-xl` · `font-semibold` | Seção |
| **H3** | `text-lg` · `font-medium` | Subseção |
| **H4** | `text-base` · `font-medium` | Rótulo de grupo / card title |
| **Body** | `text-sm` · `font-normal` · `leading-relaxed` | Texto corrente (base da UI shadcn = `text-sm`) |
| **Label** | `text-sm` · `font-medium` | Rótulo de campo (primitivo `label.tsx`) |
| **Caption** | `text-xs` · `text-muted-foreground` | Auxiliar, legenda, metadado |

Regras:

- **Sentence case** em títulos, botões, labels, menus — nada de Title Case nem CAPS.
- **Peso é o diferenciador** entre níveis; mantenha o número de pesos baixo
  (`normal`/`medium`/`semibold`).
- **Sem itálico** no chrome. Itálico só em citação/conteúdo do usuário, se houver.
- Texto de apoio sempre em `text-muted-foreground` (não em cinza cru).
- `tracking-tight` em títulos grandes (espelha `alert-title`/padrão shadcn); corpo em
  tracking normal.

---

## 5. Layout & espaçamento

### 5.1 Escala base 4px

A escala de espaçamento é a do **Tailwind (base `0.25rem` = 4px)**. Use **só** múltiplos da
escala (`1`=4px, `2`=8px, `3`=12px, `4`=16px, `6`=24px, `8`=32px…) em `p-*`, `m-*`,
`gap-*`, `space-*`. Nada de `px` arbitrário.

| Token de espaço | px | Uso típico |
|---|---|---|
| `1` / `2` | 4 / 8 | Gaps internos finos (ícone↔texto, badge) |
| `3` / `4` | 12 / 16 | Padding de controles e células; gap de campo |
| `6` | 24 | Gap entre blocos de um card / seções curtas |
| `8` / `10` | 32 / 40 | Separação entre seções de página |
| `12`+ | 48+ | Respiro de topo/rodapé de página |

### 5.2 Container & grid

- **Container** centralizado com largura máxima de leitura e padding lateral responsivo
  (`px-4` mobile → `px-6`/`px-8` em telas maiores). Conteúdo denso de backoffice respira
  dentro do container, não cola na borda.
- **Grid** via utilitários (`grid grid-cols-…`, `gap-4`/`gap-6`); formulários em 1 coluna
  no mobile, 2 colunas a partir de `md`. Listagens/tabelas ocupam a largura do container.
- **Whitespace é estrutura.** Prefira espaço a linhas: agrupe por proximidade; use
  `separator.tsx` só quando o espaço não basta para separar.

---

## 6. Forma & profundidade

### 6.1 Raio — `--radius`

Raio único na variável `--radius` (hoje `0.625rem`). O `@theme` deriva a escala:

| Utilitário | Valor | Uso |
|---|---|---|
| `rounded-sm` | `calc(var(--radius) - 4px)` | Elementos pequenos (badge, checkbox) |
| `rounded-md` | `calc(var(--radius) - 2px)` | **Default** de controles (button, input, select) |
| `rounded-lg` | `var(--radius)` | Superfícies (card, dialog, alert) |

Para arredondar mais/menos o produto inteiro, mude **só `--radius`**; tudo escala junto.
Full-round (`rounded-full`) só para avatar e dot/indicador.

### 6.2 Sombra

Profundidade **mínima e funcional** — sinaliza elevação, não decora.

| Nível | Onde |
|---|---|
| `shadow-xs` | Controles que "sobem" no hover (button, badge, input — ver `button.tsx`) |
| `shadow-sm` | Cards e superfícies em repouso |
| `shadow-md` | Camadas flutuantes (dropdown, popover, dialog, sheet, toast) |

Proibido: `shadow-lg`/`xl` decorativos, **glow**, **gradiente decorativo**, sombra colorida.
Foco é comunicado pelo **`ring`** (`focus-visible:ring-ring/50 ring-[3px]`), não por sombra.

---

## 7. Componentes (mapa shadcn → uso)

Primitivos presentes em `resources/js/components/ui` (intocáveis). Use-os; não recrie.

| Primitivo | Uso canônico |
|---|---|
| `button.tsx` | Ações. Variantes: `default` (primária), `secondary`, `outline`, `ghost`, `link`, `destructive`. Tamanhos `sm`/`default`/`lg`/`icon`. **1 ação primária por contexto** |
| `badge.tsx` | Status/rótulo curto. `default`/`secondary`/`outline`/`destructive`. Não é botão |
| `alert.tsx` | Feedback contextual persistente. `default` (neutro/info/warning + ícone) ou `destructive` (erro) |
| `card.tsx` | Superfície de agrupamento (`rounded-lg` + `shadow-sm`). Container de blocos de conteúdo |
| `input.tsx` / `label.tsx` | Campo de texto + rótulo (`text-sm font-medium`). Erro via `aria-invalid` |
| `input-otp.tsx` | Entrada de código (OTP/2FA — combina com Fortify/passkeys) |
| `select.tsx` | Seleção única em lista; superfície flutuante usa `popover` |
| `checkbox.tsx` | Booleano / múltipla escolha em lista |
| `toggle.tsx` / `toggle-group.tsx` | Estado on/off; grupo para escolha exclusiva ou múltipla compacta |
| `dialog.tsx` | Modal central (confirmação, formulário curto bloqueante) |
| `sheet.tsx` | Painel lateral deslizante (filtros, detalhes, form longo) |
| `dropdown-menu.tsx` | Menu de ações por item / overflow |
| `tooltip.tsx` | Dica curta em hover/focus de ícone-botão. Não para conteúdo essencial |
| `popover.tsx` (via `popover` tokens) | Conteúdo flutuante rico ancorado |
| `navigation-menu.tsx` | Navegação principal horizontal |
| `breadcrumb.tsx` | Trilha de localização hierárquica |
| `sidebar.tsx` | Navegação lateral do backoffice (tokens `sidebar-*` dedicados) |
| `separator.tsx` | Divisão visual quando o espaço não basta |
| `collapsible.tsx` | Mostrar/ocultar bloco (grupos de menu, seções) |
| `avatar.tsx` | Identidade de usuário (iniciais/imagem), `rounded-full` |
| `skeleton.tsx` | Placeholder de carregamento (preserva layout) |
| `spinner.tsx` | Carregamento pontual em ação/botão |
| `placeholder-pattern.tsx` | Padrão de fundo para estados vazios/áreas reservadas |
| `sonner.tsx` (`Toaster`) | Toasts transitórios (canto inferior-direito; lê o tema atual) |
| `icon.tsx` | Wrapper de ícone **lucide** (lib única, ver `components.json`); ícones a `size-4` por padrão |

Composição: combine primitivos em `components/form/*-field`, listas e páginas Inertia. **Não
fork** de `components/ui`; estenda **por fora** com `className` + `cn()`.

---

## 8. Do's & Don'ts

**Do**
- Usar os pares semânticos (`bg-card`/`text-card-foreground`, `text-muted-foreground`…).
- Trocar **só** `--primary` (light+dark) ao dar marca a um projeto.
- Compor sobre `components/ui`; passar ajustes via `className`/`cn()`.
- Sentence case; hierarquia por peso/tamanho; texto de apoio em `muted-foreground`.
- Espaçar pela escala 4px; profundidade por `shadow-xs/sm/md`; foco por `ring`.
- Garantir paridade light/dark em qualquer cor nova.

**Don't**
- ❌ `#hex`, `oklch()` inline, `rgb()` ou `px` mágico em componente.
- ❌ Editar `components/ui` (salvo patch mínimo de type-safety, conforme `CLAUDE.md`).
- ❌ Inventar token (`--success`, `--brand`…) sem promovê-lo antes em `app.css` (light+dark).
- ❌ Glow, gradiente decorativo, sombra colorida, `shadow-lg/xl` por estética.
- ❌ Title Case, CAPS, itálico no chrome; cor para hierarquia de texto.
- ❌ Cor única que só funciona em light **ou** dark.
- ❌ Segunda família tipográfica; logo/identidade de cliente neste boilerplate.

---

## 9. Responsividade

- **Breakpoints**: os do Tailwind — `sm 640` · `md 768` · `lg 1024` · `xl 1280` · `2xl 1536`.
  **Mobile-first**: estilo base é mobile; adicione `md:`/`lg:` para cima.
- **Layout adaptativo**: formulário 1 coluna → `md:` 2 colunas; navegação lateral
  (`sidebar.tsx`) colapsa em `sheet.tsx` no mobile; tabela densa rola horizontalmente ou
  vira lista de cards em telas estreitas.
- **Touch targets ≥ 44×44px**: em mobile, alvos tocáveis respeitam o mínimo. O `button`
  `default` tem `h-9` (36px) — confortável a mouse; em contexto touch use `size="lg"`
  (`h-10`) e/ou padding extra, e dê área de toque a ícone-botões (`size="icon"` + folga).
- **Conteúdo legível**: largura de leitura limitada pelo container; nada cola na borda
  (padding lateral responsivo `px-4` → `px-6/8`).
- **Sem hover-only**: nada essencial deve depender de `:hover` (não existe em touch); ações
  importantes ficam visíveis ou via toque explícito.

---

> **Manutenção.** Token novo ou alteração de valor entra em `resources/css/app.css` (sempre
> light **e** dark) e é refletido aqui. Este DESIGN.md descreve o sistema; o CSS é a
> implementação. Mantê-los em sincronia é parte do gate de qualidade.
