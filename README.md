# php-strings-e-regex

<div align="center">

![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?logo=php&logoColor=white&style=for-the-badge)
![Curso](https://img.shields.io/badge/Alura-PHP%3A%20Strings%20e%20Regex-1E90FF?style=for-the-badge)
![Status](https://img.shields.io/badge/Status-Conclu%C3%ADdo-success?style=for-the-badge)

</div>

> [CURSO_PHP_ALURA] Manipulação de textos com PHP, abordando novidades do PHP 8, extração de partes de strings, separação de strings e união de arrays, detalhes de sintaxe e expressões regulares.

---

## 📋 Sobre o projeto

Repositório criado a partir das aulas do curso de PHP da Alura, com exemplos práticos de manipulação de strings. Cada arquivo PHP cobre um tópico específico do curso.

---

## ⚙️ Requisitos

- **PHP 8.0 ou superior** (necessário para `str_contains()`, `str_starts_with()` e `str_ends_with()`)
- Execução em linha de comando: `php nome-do-arquivo.php`
- O arquivo `html.php` gera saída HTML — recomendado rodar em um servidor com suporte a PHP

---

## 📁 Estrutura de arquivos

| Arquivo | Tópico | Descrição |
|---|---|---|
| [`primeira-aula.php`](primeira-aula.php) | Busca em strings (PHP 8) | `str_contains()` para verificar se uma string contém um texto |
| [`url.php`](url.php) | Início e fim de strings (PHP 8) | `str_starts_with()` e `str_ends_with()` para validar URL segura (https) e domínio `.br` |
| [`telefones.php`](telefones.php) | Unir strings | `implode()` para unir elementos de um array em uma string |
| [`explode.php`](explode.php) | Separar strings | `explode()` com o parâmetro de limite para dividir uma string |
| [`usuario.php`](usuario.php) | Extração e medição | `mb_strlen()`, `strpos()`, `substr()`, `mb_strtoupper()`, `explode()` + `list()`, `trim()` |
| [`aparando-strings.php`](aparando-strings.php) | Aparar strings | `trim()`, `ltrim()` e `rtrim()` com caracteres customizados |
| [`numeros.php`](numeros.php) | Strings numéricas | Conversão implícita em cálculos e comparação flexível (`==`) |
| [`email.php`](email.php) | Heredoc | Sintaxe heredoc (`<<<`) para strings multilinhas com interpolação |
| [`html.php`](html.php) | Segurança e HTML | `htmlentities()` para escapar caracteres e proteger contra XSS |
| [`substituicoes.php`](substituicoes.php) | Substituições | `str_replace()` com arrays e `strtr()` para substituição caractere a caractere |
| [`regex.php`](regex.php) | Expressões regulares | `preg_match()` e `preg_replace()` para validar telefones e mascarar o DDD |

---

## 🔍 Detalhes dos exemplos

### `primeira-aula.php`
Verifica se um nome contém o sobrenome buscado usando `str_contains()`, função introduzida no PHP 8.

### `url.php`
Valida uma URL em dois aspectos:
- **Segurança** — começa com `https`?
- **Domínio** — termina com `.br`?

### `telefones.php`
Junta uma lista de telefones em uma única string com `implode()`, usando `PHP_EOL` como separador.

### `explode.php`
Divide a string `'1 2 3 4'` pelos espaços, limitando o resultado a **2 elementos** com o terceiro argumento de `explode()`.

### `usuario.php`
Demonstrações combinadas:
- `mb_strlen()` — conta caracteres com suporte a acentuação (valida tamanho mínimo de senha)
- `strpos()` + `substr()` — extrai o usuário e o domínio de um e-mail
- `mb_strtoupper()` — converte o usuário para maiúsculas
- `explode()` + `list()` — separa nome/sobrenome e faz parsing de uma linha CSV
- `trim()` — remove espaços das pontas da string

### `aparando-strings.php`
Compara as três variações de aparar strings com conjunto customizado de caracteres:

| Função | Ação |
|---|---|
| `trim()` | Remove dos **dois lados** |
| `ltrim()` | Remove apenas do **início** |
| `rtrim()` | Remove apenas do **final** |

### `numeros.php`
Mostra como o PHP trata strings numéricas:
- Conversão implícita na aritmética (`'  1997  '` usado em um cálculo)
- Comparação flexível com `==`, que converte a string para número

### `email.php`
Sintaxe heredoc (`<<<FINAL ... FINAL;`) para criar textos multilinhas, com interpolação de variáveis (`$nome`) e delimitadores dentro de funções.

### `html.php`
Escapa uma string maliciosa com `htmlentities()` antes de imprimi-la dentro de um `<input>`, evitando que o conteúdo quebre o HTML ou execute scripts (**XSS**).

### `substituicoes.php`
Duas formas de substituir trechos de texto:
- `str_replace()` — substitui palavras completas, aceitando arrays de busca e substituição
- `strtr()` — substituição caractere a caractere (tradução de caracteres)

### `regex.php`
Expressões regulares aplicadas a uma lista de telefones:
- `preg_match()` com padrão `/^\(([0-9]{2}\)) (9?[0-9]{4} - [0-9]{4})$/` para validar o formato `(DDD) NNNN - NNNN`
- Grupos de captura para isolar DDD e número
- `preg_replace()` para mascarar o DDD, trocando-o por `XX` via referência `(XX) \2`

---

## 🚀 Execução dos exemplos

```bash
php primeira-aula.php
php url.php
php telefones.php
php explode.php
php usuario.php
php aparando-strings.php
php numeros.php
php email.php
php html.php
php substituicoes.php
php regex.php
```

---

## 🎯 Desafio

A pasta [`desafio/`](desafio/) contém um desafio prático que resume os aprendizados do curso: **limpar, validar e gerar um relatório** a partir de fichas de cadastro "sujas".

➡️ Enunciado completo em [`desafio/desafio.md`](desafio/desafio.md)

### Solução

| Arquivo | Papel |
|---|---|
| [`desafio/index.php`](desafio/index.php) | Entrada: define os dados brutos, processa e imprime o relatório |
| [`desafio/organizador.php`](desafio/organizador.php) | Funções de organização, validação e formatação |

```bash
php desafio/index.php
```

**Como funciona:**

1. **`orderAndCleanDataReceived()`** — separa as fichas por `;` e os campos por `,` (com limite `6`, para não quebrar a observação que pode conter vírgulas), aplica `trim()` em cada campo e monta um array associativo: `nome completo`, `email`, `telefone`, `url`, `senha`, `observacao`.
2. **Validações** por ficha:
   - **E-mail** (`emailValidador`) — regex `/^[a-zA-Z0-9._%+-]+@(?:[a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}$/`
   - **URL** (`urlValidator`) — remove a `/` final com `rtrim()` e exige `https://` no início e `.br` no fim (`str_starts_with()` + `str_ends_with()`)
   - **Senha** (`passwordValidator`) — mínimo de 8 caracteres com regex `/^.{8,}$/u`
   - **Telefone** (`phoneValidator`) — regex `/^\(\d{2}\) \d{4,5}-\d{4}$/`, aceitando `(XX) XXXX-XXXX` e `(XX) XXXXX-XXXX`
   - **Observação** (`checkBadWords`) — consulta a API [Purgomalum](https://www.purgomalum.com/) para detectar palavrões (com lista extra: `caramba`, `droga`); se houver, substitui por `Palpite censurado, palavras indevidas!`
3. **`formatOutputMessage()`** — monta cada linha do relatório com heredoc.

**Saída:**

```
Ana Silva - O email: ana.SILVA@empresa.com.br é válido!, URL válida!, A senha é Fraca!, Telefone válido!, Gostei do produto, poxa muito legal
Bruno Dias - O email: bruno#dias-empresa.com.br é inválido!, URL inválida!, A senha é Forte!, Telefone válido!, Palpite censurado, palavras indevidas!
Carla Souza - O email: carla@empresa.com.br é válido!, URL válida!, A senha é Forte!, Telefone inválido!, Tudo ok
Diego Oliveira - O email: diego.oliveira@empresa.com.br é válido!, URL válida!, A senha é Forte!, Telefone válido!, Entrega rápida, mas a caixa veio amassada
Elena Costa - O email: elena.costa@empresa..com é inválido!, URL inválida!, A senha é Fraca!, Telefone válido!, Palpite censurado, palavras indevidas!
```

---

## 🏆 Certificado

Certificado de conclusão do curso na Alura:

| Curso | Certificado |
|---|---|
| PHP: Strings e Regex | [Ver certificado](https://cursos.alura.com.br/certificate/1d367b48-d746-4d14-95a4-3420970725df) |

---

> **Observação:** Este README.md foi gerado por um modelo de inteligência artificial (GLM 5.3 Flash).
