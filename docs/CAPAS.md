# Preparando as capas

## Estrutura de pastas

```
<Nome do curso>/<qualquer subpasta, opcional>/<Nome da disciplina>.<jpg|png|webp|gif>
```

Exemplo:

```
Tecnologia em Análise e Desenvolvimento de Sistemas/1º Semestre/Introdução à Informática.jpg
Matemática - Licenciatura/8º Semestre/Libras.jpg
Tecnologia em Processos Gerenciais/Optativas/Espanhol Básico.jpg
```

- A **primeira pasta** identifica o curso.
- As **subpastas** (semestre, ano, "Optativas"…) servem só para organizar; o plugin ignora.
- O **nome do arquivo**, sem a extensão, identifica a disciplina.

## Regras de nomes

### Pasta do curso

O nome deve ser igual a **um destes**:

1. o nome de **qualquer categoria** acima da disciplina no Moodle, ou a própria categoria;
2. o **nome do curso** que o SIGAA coloca no nome completo da disciplina (a 2ª parte).

Exemplo: para a disciplina

```
Nome completo:  ÁLGEBRA LINEAR / MATEMÁTICA - LICENCIATURA / 6º semestre / 2026/2
Categoria:      Categoria Padrão / Campus Osorio / Matemática - Licenciatura / 2026/2 / 6º Semestre
```

servem como pasta: `Matemática - Licenciatura` (categoria e nome SIGAA), e também — embora não
faça sentido — `Campus Osorio` ou `6º Semestre`. Use sempre o nome do curso.

A regra 2 garante que a capa é encontrada mesmo que as categorias sejam reorganizadas (no Moodle
de teste há duas árvores: `Campus Osorio / <Curso> / ...` e `Superior / <Curso> / ...`, com nomes
de categoria diferentes).

### Arquivo da disciplina

O nome do arquivo deve ser igual ao **nome da disciplina** no Moodle, que o plugin tira do nome
completo do curso:

| Formato do nome completo | Disciplina procurada |
|---|---|
| `ÁLGEBRA LINEAR / MATEMÁTICA - LICENCIATURA / 6º semestre / 2026/2` (SIGAA do Campus Osório) | `ÁLGEBRA LINEAR` (antes da primeira ` / `) |
| `2027/1 - Álgebra Linear - MAT123` (plugin SIGAA original) | `Álgebra Linear` (o meio) |
| Qualquer outro | o nome completo inteiro |

### O que é ignorado na comparação

Para pastas e arquivos:

- **maiúsculas e minúsculas** — `ÁLGEBRA LINEAR` = `Álgebra Linear`;
- **acentos e cedilha** — `Introducao a Informatica` = `Introdução à Informática`;
- **pontuação e espaços repetidos** — `Política, Sociedade e Cidadania` = `Politica Sociedade e Cidadania`;
- **texto entre parênteses** — `Operador de Computador (EJA-FIC)` = `Operador de Computador`.

Algarismos romanos e números **contam**: `Inglês Instrumental I` ≠ `Inglês Instrumental II`.
Abreviações também: `Libras` ≠ `Língua Brasileira de Sinais` — o arquivo deve ter o nome que o
SIGAA usa.

### Como descobrir o nome certo

Abra *Plugins locais › Cursos sem capa*: as colunas **Categoria** e **Disciplina (arquivo)**
mostram exatamente o que o plugin compara para cada curso sem imagem.

## Formato das imagens

- Formatos aceitos: qualquer imagem web (JPG, PNG, WEBP, GIF, SVG). Recomendado: **JPG**.
- Proporção: o Moodle exibe a capa num cartão largo; imagens em 16:9 ou próximas (ex.: 1376×768)
  ficam bem.
- Tamanho: **1024 px de largura**, qualidade 80, dá cerca de 60 KB por capa e continua nítido nos
  cartões (exibidos com ~400 px). PNGs grandes (~900 KB cada) tornam o envio lento.

## Script de empacotamento

`tools/empacotar-capas.ps1` (Windows PowerShell, não precisa instalar nada) converte as capas PNG em
JPG, reduz a largura e gera **um ZIP por curso**, com a pasta do curso na raiz, pronto para enviar.

```powershell
powershell -ExecutionPolicy Bypass -File tools\empacotar-capas.ps1 -Origem "C:\caminho\das\capas" -Destino "dist\capas"
```

| Parâmetro | Padrão | Uso |
|---|---|---|
| `-Origem` | pasta acima do repositório | Pasta que contém uma pasta por curso, com PNGs |
| `-Destino` | `dist\capas` | Onde os ZIPs são gravados (os existentes são substituídos) |
| `-Qualidade` | `80` | Qualidade JPG (0–100) |
| `-Largura` | `1024` | Largura máxima em pixels; imagens menores não são ampliadas |

Ao final, o script mostra quantas capas converteu e o tamanho de cada ZIP.

O script fica fora do ZIP do plugin (`export-ignore`); ele só existe no repositório.

## Capas pendentes

As matrizes curriculares de 2027/1 de Letras, Processos Gerenciais e Matemática têm disciplinas
sem capa. A lista está na issue
[#8](https://github.com/Guviega/moodle-local_coursecovers/issues/8).
