# Instrucoes para gerar mensagens de commit

## Formato

```
tipo(escopo): descricao curta

Corpo opcional com contexto adicional.
```

## Tipos validos

| Tipo       | Quando usar                                               |
|------------|-----------------------------------------------------------|
| `feat`     | Nova funcionalidade ou comportamento novo                 |
| `fix`      | Correcao de bug                                           |
| `refactor` | Mudanca interna sem alterar comportamento externo         |
| `chore`    | Manutencao, dependencias, configuracao, scripts           |
| `docs`     | Documentacao apenas                                       |
| `test`     | Adicao ou correcao de testes                              |
| `perf`     | Melhoria de performance sem mudanca de comportamento      |

## Escopo (opcional)

Identifica o modulo, recurso ou camada afetada. Exemplos: `item`, `auth`, `api`, `user`, `migration`.

## Regras

- Titulo (primeira linha) com no maximo 100 caracteres.
- Descricao no imperativo, minuscula, sem ponto final: "add", "fix", "remove" — nao "added" nem "adds".
- Atomico: um commit = uma mudanca logica coesa. Nao agrupe mudancas nao relacionadas.
- Sem `Co-authored-by`, `Signed-off-by` ou qualquer trailer.
- Corpo apenas quando o titulo nao e suficiente para entender o "por que".

## Exemplos corretos

```
feat(item): add soft delete with restore endpoint
```

```
fix(auth): prevent session fixation on login
```

```
refactor(repository): extract search logic into SearchScope
```

```
chore: update php-open-source-saver/jwt-auth to 2.4
```

```
test(item): cover 403 for store and update without permission
```

## Exemplos incorretos

```
feat: Added new feature for items.        # passado, ponto final, vago
Fix bug                                   # sem tipo/escopo, imperativo incorreto
chore(deps): bump all packages            # nao atomico se houver mudancas nao relacionadas
feat: implement item CRUD Co-authored-by: ...  # trailer proibido
```
