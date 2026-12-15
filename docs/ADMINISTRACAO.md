# Guia do administrador

Tudo o que se faz pela interface do Moodle, sem acesso ao servidor. Exige uma conta de
**administrador do site**.

- [Requisitos](#requisitos)
- [Instalar](#instalar)
- [Atualizar para uma nova versão](#atualizar-para-uma-nova-versão)
- [Enviar as capas](#enviar-as-capas)
- [Relatório "Cursos sem capa"](#relatório-cursos-sem-capa)
- [Aplicar capas a cursos que já existem](#aplicar-capas-a-cursos-que-já-existem)
- [Rotina a cada semestre](#rotina-a-cada-semestre)
- [Trocar ou corrigir uma capa](#trocar-ou-corrigir-uma-capa)
- [Problemas comuns](#problemas-comuns)
- [Desinstalar](#desinstalar)

## Requisitos

- Moodle 4.1 ou superior.
- **Cron do Moodle funcionando.** A capa de um curso novo é aplicada por uma tarefa ad hoc, que só
  roda com o cron. Confira em *Administração do site › Notificações* (aviso de cron parado) ou em
  *Servidor › Tarefas › Tarefas ad hoc*.
- Instalação de plugins pela interface habilitada (é o padrão).

## Instalar

1. Baixe `local_coursecovers-<versão>.zip` da página de **Releases** do repositório.
2. Vá em *Administração do site › Plugins › Instalar plugins*.
3. Arraste o ZIP para *Pacote ZIP* e clique em **Instalar plugin do arquivo ZIP**.
4. A validação mostra `Validando local_coursecovers ... OK`. O aviso *Nível de maturidade declarada
   [MATURITY_BETA]* é esperado. Clique em **Continuar**.
5. A página de verificação de ambiente aparece; clique em **Continuar**.
6. Na **Verificação de plugins**, confira que só *Capas das disciplinas* (`/local/coursecovers`)
   está como **Para ser instalado**. Outros plugins podem aparecer com "Há uma nova versão
   disponível" — isso é só um aviso; **não clique** em "Instalar esta atualização" deles.
7. Clique em **Atualizar base de dados do Moodle agora**. Deve aparecer
   `local_coursecovers — Sucesso`.
8. Na página seguinte (configurações do novo plugin), apenas clique em **Salvar mudanças** — as
   capas podem ser enviadas depois.

O plugin não cria tabelas nem altera configurações do site.

## Atualizar para uma nova versão

O mesmo caminho da instalação. Na validação aparece também
*A localização de destino já existe e será removida [.../local/coursecovers]*: isso substitui
apenas o **código** do plugin. As capas ficam no moodledata e **não são apagadas**.

Na verificação de plugins, o plugin aparece como **Para ser atualizado**, com a versão antiga e a
nova (por exemplo `2026121502 → 2026121503`). Confira que é o único da lista e clique em
**Atualizar base de dados do Moodle agora**.

## Enviar as capas

Local: *Administração do site › Plugins › Plugins locais › Capas das disciplinas*, campo **Capas**.

As capas são organizadas em pastas — veja as regras em [Preparando as capas](CAPAS.md):

```
Tecnologia em Análise e Desenvolvimento de Sistemas/
  1º Semestre/
    Introdução à Informática.jpg
    Algoritmos e Programação I.jpg
  2º Semestre/
    ...
Matemática - Licenciatura/
  ...
```

### Passo a passo

1. Gere um ZIP por curso (o script [`tools/empacotar-capas.ps1`](CAPAS.md#script-de-empacotamento)
   faz isso). Cada ZIP deve ter a **pasta do curso na raiz**.
2. Arraste os ZIPs para o campo **Capas**, **um de cada vez**, esperando a barra de progresso de
   cada um terminar.
   - O limite de upload do site vale para cada arquivo.
   - Em conexões lentas, envios grandes são cortados ("Erro ao conectar ao servidor"). Com capas
     de 1024 px em JPG, um curso inteiro tem de 0,5 a 4 MB.
3. Clique em cada ZIP e escolha **Descompactar**. As pastas aparecem no campo.
4. Apague os ZIPs (clique no ZIP › **Excluir**). Arquivos que não são imagens são ignorados, mas
   não há motivo para mantê-los.
5. Clique em **Salvar mudanças**. Sem salvar, nada é gravado.

Para incluir ou trocar algumas capas depois, envie só as imagens novas para dentro da pasta certa
(é possível criar pastas e navegar no campo) e salve.

### Renomear uma pasta

No campo **Capas**, entre na pasta, clique no ícone de edição da pasta, mude o nome e salve. Útil
quando o nome de um curso muda no Moodle.

## Relatório "Cursos sem capa"

Local: *Administração do site › Plugins › Plugins locais › Cursos sem capa*.

Lista **todos os cursos que ainda não têm imagem**, com quatro colunas:

| Coluna | Significado |
|---|---|
| Curso | Nome completo, com link para o curso |
| Categoria | Caminho completo da categoria |
| Disciplina (arquivo) | Nome que o plugin procura como nome de arquivo |
| Capas | Caminho da capa encontrada, ou **Nenhuma capa encontrada** |

Abrir o relatório **não altera nada**. Use-o para:

- conferir, depois de enviar as capas, quantos cursos teriam capa;
- descobrir por que um curso ficou sem capa: compare *Categoria* com o nome das pastas e
  *Disciplina (arquivo)* com o nome dos arquivos.

Cursos de teste, modelos e cursos sem disciplina correspondente vão aparecer sempre como
"Nenhuma capa encontrada" — é esperado.

## Aplicar capas a cursos que já existem

O plugin age sozinho apenas em cursos **criados depois da instalação**. Para os que já existiam,
use o botão **Aplicar as N capas encontradas (só em cursos sem imagem)** no relatório.

- Só cursos **sem imagem** recebem capa; nenhuma imagem existente é trocada.
- Ao terminar, aparece *Capas aplicadas: N* e esses cursos somem da lista.
- A capa passa a aparecer para alunos e professores imediatamente.

Como os cursos já estão em uso, combine com a coordenação antes de aplicar.

## Rotina a cada semestre

Quando o SIGAA cria as disciplinas de um novo período (por exemplo 2027/1):

1. **Antes**, se houver disciplinas ou cursos novos, envie as capas novas (veja
   [Preparando as capas](CAPAS.md)). Não é preciso reenviar as que já existem: o ano e o período
   não fazem parte da correspondência.
2. Depois que os cursos forem criados e o cron rodar, abra **Cursos sem capa**.
3. Para cada curso listado como "Nenhuma capa encontrada" que deveria ter capa:
   - se falta a imagem, envie-a;
   - se o nome difere, renomeie o arquivo ou a pasta para bater com o nome do Moodle.
4. Clique em **Aplicar** para os que agora foram encontrados.

## Trocar ou corrigir uma capa

O plugin nunca troca uma imagem existente. Para trocar a capa de um curso:

1. Substitua o arquivo na área **Capas** e salve (se o problema era a imagem).
2. No curso: *Configurações › Imagem do curso*, remova a imagem e salve.
3. No relatório **Cursos sem capa**, clique em **Aplicar** — ou envie a imagem nova diretamente na
   configuração do curso.

## Problemas comuns

**Um curso novo não recebeu capa.**
1. O cron rodou? A tarefa `local_coursecovers\task\apply_cover` aparece em
   *Servidor › Tarefas › Tarefas ad hoc* enquanto não roda.
2. O curso aparece no relatório? Se aparece com "Nenhuma capa encontrada", o nome da pasta ou do
   arquivo não bate — veja as regras em [Preparando as capas](CAPAS.md#regras-de-nomes).
3. O curso foi criado já com imagem (por restauração de backup, por exemplo)? Então o plugin não
   faz nada, de propósito.

**A capa foi aplicada mas não aparece no Painel / Meus cursos.**
Corrigido na versão 0.1.2. Em capas aplicadas pelas versões 0.1.0 e 0.1.1, limpe só o cache da
imagem dos cursos: *Administração do site › Plugins › Caching › Configuração*, procure a linha
`core` / `course_image` e clique em **Limpar**. Isso não apaga dados; o Moodle recalcula a imagem
de cada curso na próxima visita. Recarregue a página com Ctrl+F5.

**"Erro ao conectar ao servidor" ao enviar as capas.**
O envio demorou demais. Envie um ZIP por vez e use imagens menores (o script gera JPG de 1024 px).

**A disciplina aparece com a capa de outra disciplina de mesmo nome.**
Dentro da pasta de um curso, se duas subpastas têm arquivos com o mesmo nome (por exemplo
`Optativas/Espanhol.jpg` e `2º Semestre/Espanhol.jpg`), vale o primeiro em ordem alfabética do
caminho. Mantenha um só.

## Desinstalar

*Administração do site › Plugins › Visão geral dos plugins* › *Capas das disciplinas* ›
**Desinstalar**.

- Remove o plugin e a área de arquivos com as capas enviadas.
- As imagens já aplicadas aos cursos **continuam** nos cursos (são cópias).
- Tarefas ad hoc pendentes do plugin são descartadas.
