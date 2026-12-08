# Desafio — Processador de Fichas de Cadastro

Desafio prático que resume os aprendizados do curso **PHP: Strings e Regex** (Alura). A ideia é receber fichas de cadastro "sujas" em formato de texto, limpar, validar e gerar um relatório formatado — usando **apenas** os conceitos vistos nas aulas.

## Enunciado

Você recebeu o seguinte bloco de texto bruto, contendo **3 fichas de cadastro** separadas por `;`. Cada ficha tem **6 campos** separados por `,`, nesta ordem:

```
nome completo , e-mail , telefone , URL , senha , observação
```

Dados de entrada:

```
  Ana Silva , ana.SILVA@empresa.com.br , (21) 99999-8888 , https://site.com.br/ , abc123 , Gostei do produto, poxa muito legal ;
  Bruno Dias , bruno#dias-empresa.com.br , (24) 2222-2222 , http://site.com.br/ , senhaForte123 , Atendimento caramba ruim ;
  Carla Souza , carla@empresa.com.br , (11) 3333-4444 , https://empresa.com.br/ , 12345678 , Tudo ok ;
```

Repare: há espaços extras em tudo, um e-mail inválido, uma URL insegura, uma senha fraca e palavras proibidas na observação.

## O que você precisa fazer

Escreva um script PHP (sugestão: `solucao.php`) que processe as fichas e imprima um relatório. Requisitos, mapeados com as aulas:

| # | Requisito | Conceito / Aula |
|---|---|---|
| 1 | Separar as fichas pelo `;` e os campos pela `,` | `explode()` — *Separar strings* |
| 2 | Remover espaços (e sujeira) do início/fim de cada campo | `trim()` — *Aparando strings* |
| 3 | Separar nome e sobrenome do campo "nome completo" | `explode()` + `list()` — *Extração* |
| 4 | Validar o e-mail: precisa ter `@` e um `.` **depois** do `@` | `strpos()` + `substr()` / `str_contains()` |
| 5 | Validar a senha: mínimo de **8 caracteres**, contando acentos corretamente | `mb_strlen()` — *Extração e medição* |
| 6 | Validar a URL: deve começar com `https://` e terminar com `.br` (dica: remova a `/` final antes) | `str_starts_with()`, `str_ends_with()`, `rtrim()` |
| 7 | Validar o telefone no formato `(XX) XXXXX-XXXX` ou `(XX) XXXX-XXXX` | `preg_match()` — *Expressões regulares* |
| 8 | Censurar as palavras `poxa` e `caramba` na observação | `str_replace()` — *Substituições* |
| 9 | Montar o relatório com template multilinha e interpolação de variáveis | Heredoc `<<<` — *Heredoc e Nowdoc* |
| 10 | Escapar os dados antes de exibir (proteção contra XSS) | `htmlentities()` — *Segurança e HTML* |
| 11 | Imprimir todos os blocos do relatório de uma só vez, unindo strings | `implode()` — *Unir strings* |

**Dica importante (aula de `explode` com limite):** a observação pode conter vírgulas (veja a ficha da Ana). Se você der `explode(',')` sem limite, vai quebrar a observação em vários pedaços. Use o terceiro parâmetro do `explode()` para limitar a divisão.

**Dica (aula de regex):** o padrão do `regex.php` valida telefones no formato `(XX) XXXX - XXXX`. O telefone das fichas vem sem espaços ao redor do hífen (`(XX) XXXXX-XXXX`), então adapte o padrão (e os dados já estarão com `trim()` aplicado).

## Resultado esperado (resumido)

- **Ana Silva** — e-mail válido, URL válida, senha **fraca** (6 caracteres), telefone válido, observação censurada.
- **Bruno Dias** — e-mail **inválido** (não tem `@`), URL **inválida** (não é `https`), senha forte, telefone válido, observação censurada.
- **Carla Souza** — tudo válido, senha forte (8 caracteres), observação sem censura.

## Critérios de avaliação

- [ ] Usa `explode()` com limite para não quebrar a observação
- [ ] Limpa todos os campos com `trim()`
- [ ] Validações de e-mail, senha, URL e telefone corretas para as 3 fichas
- [ ] Observação sai censurada com `str_replace()`
- [ ] Saída montada com heredoc e exibida via `implode()`
- [ ] Dados escapados com `htmlentities()`

---

> **Observação:** Este desafio foi gerado por um modelo de inteligência artificial (GLM 5.3 Flash).
