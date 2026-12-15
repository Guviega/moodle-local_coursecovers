# Como funciona

## Visão geral

```
 Curso criado (SIGAA, manual, upload, restauração)
        │  evento \core\event\course_created
        ▼
 observer::course_created ──► agenda tarefa ad hoc apply_cover {courseid}
        │                       (nunca lança erro: a criação do curso não é afetada)
        ▼
 cron ──► apply_cover::execute
            ├─ curso apagado nesse meio tempo? → fim
            ├─ curso já tem imagem?            → fim (nada é sobrescrito)
            ├─ cover::find → nenhuma capa?     → registra no log do cron, fim
            └─ copia a capa para a imagem do curso
               e limpa o cache core/course_image desse curso
```

### Por que uma tarefa ad hoc, e não aplicar na hora

- **Restaurações e importações**: o evento `course_created` dispara antes de o conteúdo do backup
  ser restaurado. Rodando depois, o plugin vê a imagem que veio no backup e não a substitui.
- **Segurança da criação**: qualquer falha do plugin fica na tarefa, nunca na criação do curso feita
  pelo SIGAA.
- **Desempenho**: a sincronização do SIGAA cria centenas de cursos de uma vez; procurar capas fica
  para o cron.

Na prática, a capa aparece alguns minutos depois da criação, na próxima execução do cron.

## Correspondência curso ↔ capa

Implementada em `classes/cover.php`.

### 1. Normalização (`cover::normalize`)

Aplicada a todos os nomes antes de comparar:

1. remove o texto entre parênteses;
2. troca acentos e caracteres especiais pela letra simples (`core_text::specialtoascii`);
3. passa para minúsculas;
4. troca qualquer sequência que não seja letra ou número por um espaço e remove espaços nas pontas.

`Língua Portuguesa (EJA) — Leitura, Escrita` → `lingua portuguesa leitura escrita`

### 2. Disciplina (`cover::subject`)

Tirada do nome completo do curso:

- se tem ` / `: a parte antes da primeira ` / ` (formato do SIGAA no Campus Osório:
  `DISCIPLINA / CURSO / Nº semestre / período`);
- senão, se tem pelo menos duas ocorrências de ` - `: tudo entre a primeira e a última parte
  (formato do plugin SIGAA original: `período - Disciplina - CÓDIGO`);
- senão: o nome completo.

### 3. Cursos candidatos (`cover::programs`)

Lista de nomes normalizados que a pasta pode ter:

- o nome da categoria do curso e de **todas** as categorias acima dela;
- a 2ª parte do nome completo (o curso, no formato SIGAA), se houver ` / `.

### 4. Busca (`cover::find`)

Percorre as imagens da área de capas, ordenadas por caminho e nome. A primeira cuja **primeira
pasta** normalizada está entre os candidatos **e** cujo **nome de arquivo** (sem extensão)
normalizado é igual à disciplina é a capa. As subpastas intermediárias não importam.

Arquivos que não são imagens (`image/*`) são ignorados.

### Exemplo

```
Curso:      ENGENHARIA DE SOFTWARE / TECNOLOGIA EM ANÁLISE E DESENVOLVIMENTO DE SISTEMAS / 6º semestre / 2026/2
Categoria:  Superior / Análise e Desenvolvimento de Sistemas / 2026/2 / 6º Semestre

disciplina  = "engenharia de software"
candidatos  = superior, analise e desenvolvimento de sistemas, 2026 2, (6º semestre normalizado),
              tecnologia em analise e desenvolvimento de sistemas   ← 2ª parte do nome completo
capa        = /Tecnologia em Análise e Desenvolvimento de Sistemas/6º Semestre/Engenharia de Software.jpg
```

## Onde cada coisa é gravada

| O quê | Onde | Observação |
|---|---|---|
| Capas enviadas | Área de arquivos `local_coursecovers` / `covers`, contexto do sistema (moodledata) | Gerenciada pela configuração `local_coursecovers/covers` |
| Capa aplicada a um curso | Área `course` / `overviewfiles` do contexto do curso | Mesmo lugar que *Configurações do curso › Imagem do curso*. É uma cópia: o Moodle guarda o conteúdo uma vez só (mesmo hash), então não duplica espaço |
| Tarefas pendentes | Tabela `task_adhoc` (padrão do Moodle) | Uma por curso criado, apagada ao rodar |

O plugin **não cria tabelas** e só tem uma configuração (o próprio campo de capas).

## Cache da imagem do curso

O Painel e *Meus cursos* leem a imagem de cada curso do cache de aplicação `core/course_image`.
Quando um curso é salvo, o próprio Moodle limpa a entrada daquele curso (`update_course()`).
Como o plugin grava a imagem sem salvar o curso, ele limpa a mesma entrada logo depois de copiar
a capa (desde a versão 0.1.2). Só a entrada do curso afetado é removida.

## Relatório e aplicação manual (`report.php`)

- Acesso: `moodle/site:config` (página de administração `local_coursecovers_report`).
- Lista todos os cursos (exceto a página inicial) **sem imagem**, com a capa que seria usada.
- O botão **Aplicar** envia um POST com `sesskey` e chama `cover::apply` para cada curso da
  lista que tem capa encontrada. A regra "só sem imagem" é verificada de novo na hora de aplicar.

## O que o plugin nunca faz

- Substituir uma imagem de curso existente.
- Alterar nome, categoria, configurações, matrículas ou conteúdo de cursos.
- Alterar configurações do site ou de outros plugins.
- Impedir ou atrasar a criação de um curso.
- Guardar dados pessoais (declara `null_provider` na API de privacidade).

## Limitações conhecidas

- Se dois arquivos do mesmo curso têm o mesmo nome de disciplina em subpastas diferentes, vale o
  primeiro em ordem de caminho.
- O relatório percorre todos os cursos numa única página. É rápido para um campus (milhares de
  cursos); para muito mais, precisaria de paginação.
- A correspondência depende do formato do nome que o SIGAA gera. Se o formato mudar, `subject()`
  e `programs()` precisam de ajuste.
