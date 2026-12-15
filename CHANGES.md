# Histórico de versões

## 0.1.2 (2026121503) — 15/12/2026

- **Correção:** a capa aplicada não aparecia no Painel e em *Meus cursos* até o curso ser salvo.
  O plugin agora limpa a entrada do curso no cache `core/course_image` depois de aplicar a capa
  ([#20](https://github.com/Guviega/moodle-local_coursecovers/issues/20)).
- Documentação completa em `docs/`.

Atualizando a partir de 0.1.0 ou 0.1.1 com capas já aplicadas: limpe uma vez o cache
`core/course_image` (veja o Guia do administrador).

## 0.1.1 (2026121502) — 15/12/2026

- A pasta do curso também é encontrada pelo nome do curso no nome completo SIGAA
  (`DISCIPLINA / CURSO / ...`), não só pelas categorias. Cobre cursos em outra árvore de categorias
  (ex.: `Superior / Análise e Desenvolvimento de Sistemas`)
  ([#18](https://github.com/Guviega/moodle-local_coursecovers/issues/18)).
- Script de empacotamento reduz as capas para 1024 px (envio em conexões lentas)
  ([#16](https://github.com/Guviega/moodle-local_coursecovers/issues/16)).

## 0.1.0 (2026121501) — 15/12/2026

Primeira versão.

- Capas guardadas no moodledata, na área de arquivos do plugin, enviadas pela página de
  configuração (com subpastas e ZIP).
- Aplicação automática da capa a cursos novos por tarefa ad hoc, só em cursos sem imagem.
- Correspondência por categoria (pasta) e nome da disciplina (arquivo), ignorando acentos,
  maiúsculas, pontuação e parênteses; formatos de nome do SIGAA do Campus Osório e do plugin
  original.
- Relatório *Cursos sem capa* com aplicação manual aos cursos existentes.
- Script `tools/empacotar-capas.ps1` para converter e empacotar as capas.
