# Instrucoes para gerar descricao de PR

Use o template em `.github/pull_request_template.md` como estrutura. Preencha cada secao com base nos commits e no diff do PR. Nao remova secoes — marque como "nao aplicavel" quando necessario.

## Passos

1. **Leia todos os commits do PR** (do primeiro ao ultimo), nao apenas o ultimo.
2. **Leia o diff completo** para entender o que mudou de fato, nao apenas o que as mensagens de commit dizem.
3. **Preencha o template** seguindo as instrucoes de cada secao abaixo.

## Como preencher cada secao

### Tipo de PR
Marque apenas o tipo predominante. Se o PR mistura tipos (ex.: feat + test), marque o principal.

### Descricao
Escreva 2 a 5 frases explicando o que muda e por que. Foque no "por que", nao no "o que" (o diff ja mostra o que). Inclua contexto de negocio quando relevante.

### Rotas e paginas afetadas
Liste as rotas nomeadas do Laravel (ex.: `items.index`, `items.store`) e/ou os componentes de pagina Inertia (ex.: `Items/Index.tsx`, `Items/Form.tsx`) criados ou alterados. Se nao houver, escreva "Nao aplicavel."

### Migracoes
Se houver migrations, liste os nomes dos arquivos. Confirme que rollback foi testado antes de marcar o checkbox.

### Instrucoes de QA — UI
Descreva o passo a passo para validar o fluxo no navegador: qual usuario/papel usar, quais acoes executar, qual resultado esperar. Seja especifico o suficiente para que o revisor consiga reproduzir sem perguntar.

### Instrucoes de QA — API
Se houver endpoints de API (JWT), liste: metodo + rota, payload de exemplo e resposta esperada (status + body resumido). Deixe em branco se nao houver mudancas na API.

### Screenshots
Inclua antes e depois para qualquer mudanca visual. Se nao houver mudanca visual, escreva "Nao aplicavel."

### Breaking changes
Se houver quebra de contrato (API, schema, comportamento externo), descreva o impacto e o plano de migracao. Se nao houver, marque o checkbox correspondente.

### Testes
Marque apenas os itens que foram de fato verificados. Nao marque por padrao — o revisor confia nessa lista.

### Acoes para publicacao
Liste qualquer acao necessaria apos o merge: migrations a rodar, variaveis de ambiente novas, cache a limpar, indices a recriar. Se nao houver, escreva "Nenhuma."

## Estilo

- Em portugues, sem emoji.
- Direto e objetivo — sem frases de enchimento como "este PR implementa" ou "foram realizadas alteracoes".
- Nao repita informacoes entre secoes.
