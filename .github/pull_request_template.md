## Tipo de PR

- [ ] Funcionalidade nova (feat)
- [ ] Correcao de bug (fix)
- [ ] Refatoracao sem mudanca de comportamento (refactor)
- [ ] Melhoria de performance (perf)
- [ ] Manutencao / dependencias (chore)
- [ ] Documentacao (docs)
- [ ] Testes (test)

## Descricao

<!-- O que muda e por que. Contexto suficiente para revisar sem precisar perguntar. -->

## Rotas e paginas afetadas

<!-- Liste as rotas (nomeadas) e/ou paginas Inertia que foram criadas ou alteradas. Deixe em branco se nao aplicavel. -->

## Migracoes

- [ ] Nao ha migracoes neste PR
- [ ] Ha migracoes — listadas abaixo e testadas com rollback (`php artisan migrate:rollback`)

<!-- Liste as migracoes se houver. -->

## Instrucoes de QA

### UI (Inertia / React)

<!-- Passo a passo para validar o fluxo no navegador. Inclua usuario/papel necessario. -->

### API (JWT)

<!-- Endpoints, payload de exemplo e resposta esperada. Deixe em branco se nao aplicavel. -->

## Screenshots

<!-- Antes e depois, se houver mudanca visual. Remova a secao se nao aplicavel. -->

## Breaking changes

- [ ] Nao ha breaking changes
- [ ] Ha breaking changes — descritos abaixo

<!-- Descreva o impacto e o plano de migracao se houver. -->

## Testes

- [ ] Caminho feliz coberto
- [ ] Falhas e validacoes cobertas
- [ ] 403 sem permissao coberto
- [ ] `php artisan test` passou localmente
- [ ] PHPStan nivel 7 sem erros (`composer types:check`)
- [ ] Pint sem divergencias (`composer lint:check`)
- [ ] TypeScript sem erros (`npm run types:check`)
- [ ] ESLint sem erros (`npm run lint:check`)

## Acoes para publicacao

<!-- Checklist de acoes necessarias apos o merge (ex.: rodar migrations, limpar cache, atualizar env, reindexar). Remova se nao aplicavel. -->
