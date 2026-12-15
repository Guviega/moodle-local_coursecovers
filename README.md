# local_coursecovers — Capas automáticas para disciplinas do Moodle

Plugin local do Moodle que define a **imagem do curso** (capa) automaticamente quando uma
disciplina é criada — por exemplo, pela integração com o SIGAA
([local_sigaaintegration](https://github.com/igorcemim/sigaaintegration)).

## Como funciona

1. O administrador envia as capas pela página de configuração do plugin
   (*Administração do site › Plugins › Plugins locais › Capas das disciplinas*), em pastas
   `Nome do curso/<qualquer subpasta>/Nome da disciplina.jpg`. As capas ficam no moodledata,
   na área de arquivos do próprio plugin.
2. Quando um curso é criado, o plugin agenda uma tarefa ad hoc que procura a capa:
   - **curso**: nome da categoria da disciplina (ou da categoria-pai, quando a categoria é
     "Semestre N", como faz o SIGAA);
   - **disciplina**: nome completo do curso; no formato do SIGAA
     (`2027/1 - Nome da Disciplina - COD`) usa só o nome do meio.
   A comparação ignora acentos, maiúsculas, pontuação e trechos entre parênteses.
3. Se o curso **ainda não tem imagem**, a capa é copiada para ele. Nada é sobrescrito.

O plugin não altera configurações do site, outros plugins nem cursos que já têm imagem.

## Instalação

Baixe o ZIP da [release](../../releases) e instale em
*Administração do site › Plugins › Instalar plugins*.
