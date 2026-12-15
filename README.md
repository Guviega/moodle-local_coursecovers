# local_coursecovers — Capas das disciplinas

Plugin local do Moodle que define automaticamente a **imagem do curso** (a capa que aparece no
Painel, em *Meus cursos* e nas listas de cursos) quando uma disciplina é criada — pela integração
com o SIGAA ([local_sigaaintegration](https://github.com/igorcemim/sigaaintegration)), manualmente
ou por upload de cursos.

Desenvolvido para o Moodle do IFRS Campus Osório.

| | |
|---|---|
| Componente | `local_coursecovers` |
| Versão atual | 0.1.2 (`2026121503`), maturidade BETA |
| Moodle | 4.1 ou superior (testado no 5.2+, PHP 8.4, PostgreSQL 17) |
| Licença | GNU GPL v3 ou posterior |

## O que ele faz

- Guarda as capas no **moodledata**, na área de arquivos do próprio plugin — nada fica no código
  nem no servidor web.
- Quando um curso é criado, procura a capa pelo **nome do curso** (pasta) e pelo **nome da
  disciplina** (arquivo) e a copia para a imagem do curso.
- **Nunca sobrescreve**: curso que já tem imagem não é tocado.
- Mostra um relatório de **cursos sem capa**, com a capa encontrada para cada um e um botão para
  aplicá-las aos cursos que já existiam antes do plugin.
- Não altera configurações do site, outros plugins, matrículas nem conteúdo dos cursos. Não guarda
  dados pessoais.

## Início rápido

1. Baixe `local_coursecovers-<versão>.zip` da página de [releases](../../releases).
2. *Administração do site › Plugins › Instalar plugins* → arraste o ZIP → *Instalar plugin do
   arquivo ZIP* → *Continuar* → *Atualizar base de dados do Moodle agora*.
3. *Administração do site › Plugins › Plugins locais › Capas das disciplinas*: envie as capas
   (um ZIP por curso), descompacte, apague o ZIP e salve.
4. *Plugins locais › Cursos sem capa*: confira o que foi encontrado e, se quiser, aplique as capas
   aos cursos existentes.

A partir daí, cada curso novo recebe a capa na próxima execução do cron.

## Documentação

| Documento | Para quem | Conteúdo |
|---|---|---|
| [Guia do administrador](docs/ADMINISTRACAO.md) | Quem administra o Moodle | Instalação, atualização, envio das capas, relatório, rotina de cada semestre, problemas comuns, desinstalação |
| [Preparando as capas](docs/CAPAS.md) | Quem produz as capas | Regras de nomes das pastas e arquivos, formato das imagens, script de empacotamento |
| [Como funciona](docs/FUNCIONAMENTO.md) | Quem quer entender ou auditar | Fluxo completo, regras de correspondência, onde cada coisa é gravada, o que o plugin nunca faz |
| [Desenvolvimento](docs/DESENVOLVIMENTO.md) | Quem vai manter o código | Estrutura, testes, fluxo de trabalho no GitHub, como gerar uma release |
| [Histórico de versões](CHANGES.md) | Todos | O que mudou em cada versão |
