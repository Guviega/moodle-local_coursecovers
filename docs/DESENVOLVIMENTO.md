# Desenvolvimento

## Estrutura

```
version.php                    versão, requisito de Moodle, maturidade
settings.php                   página de configuração (campo Capas) e link do relatório
report.php                     relatório "Cursos sem capa" e aplicação manual
db/events.php                  observador de \core\event\course_created
classes/cover.php              normalização, correspondência, aplicação da capa
classes/observer.php           agenda a tarefa ad hoc
classes/task/apply_cover.php   tarefa ad hoc que aplica a capa
classes/privacy/provider.php   null_provider (sem dados pessoais)
lang/en, lang/pt_br            textos
tests/cover_test.php           testes PHPUnit
tools/empacotar-capas.ps1      script de empacotamento das capas (fora do ZIP)
docs/                          documentação
```

Toda a regra de negócio está em `classes/cover.php`; os outros arquivos só ligam essa classe ao
Moodle.

## Testes

Os testes PHPUnit ficam em `tests/cover_test.php` e cobrem normalização, extração da disciplina,
busca e aplicação da capa (incluindo a outra árvore de categorias e o cache da imagem) e o
agendamento da tarefa ao criar um curso.

Rodam numa instalação de desenvolvimento do Moodle com PHPUnit configurado:

```bash
# dentro do Moodle, com o plugin em public/local/coursecovers (Moodle 5.1+) ou local/coursecovers
php admin/tool/phpunit/cli/init.php
vendor/bin/phpunit --filter local_coursecovers
```

Uma opção sem instalar nada localmente é o [moodle-docker](https://github.com/moodlehq/moodle-docker)
(exige Docker; no Windows, WSL 2).

Verificação mínima, sem Moodle: `php -l` em cada arquivo PHP.

## Fluxo de trabalho

- Cada mudança tem uma **issue** e uma **branch** `task/<n>-<descrição>`.
- O PR referencia a issue (`Closes #n`) e é mesclado em `main` com *merge commit*.
- Mudança de código que vai para o Moodle sobe a versão em `version.php`:
  - `$plugin->version` — `AAAAMMDDXX`, sempre maior que a anterior (o Moodle só atualiza se
    aumentar);
  - `$plugin->release` — versão semântica (`0.1.2`).
- Registre a mudança em `CHANGES.md`.

## Gerar uma release

1. Com `main` atualizado e a versão nova em `version.php` e `CHANGES.md`, crie a tag:
   ```bash
   git tag -a v0.1.3 -m "0.1.3"
   git push origin v0.1.3
   ```
2. Gere o ZIP instalável. A pasta raiz do ZIP **deve** se chamar `coursecovers`; o
   `.gitattributes` exclui `tools/` e os arquivos do git:
   ```bash
   git archive --format=zip --prefix=coursecovers/ -o local_coursecovers-0.1.3.zip v0.1.3
   ```
3. Publique a release com o ZIP anexado e as notas do `CHANGES.md`:
   ```bash
   gh release create v0.1.3 local_coursecovers-0.1.3.zip --title "0.1.3" --notes "..."
   ```
4. Instale no Moodle de teste antes de produção (veja o
   [Guia do administrador](ADMINISTRACAO.md#atualizar-para-uma-nova-versão)).

## Pontos de atenção

- O observador **nunca** pode lançar exceção: a criação de cursos do SIGAA depende disso.
- Qualquer gravação de imagem fora de `update_course()` precisa limpar
  `cache::make('core', 'course_image')->delete($courseid)`.
- Nunca sobrescrever `overviewfiles` de um curso que já tem imagem.
