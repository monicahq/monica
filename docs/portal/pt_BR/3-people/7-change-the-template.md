---
id: contacts.change-template
title: Altere o modelo de um contato
description: Mova alguém para outro modelo, veja de antemão o que acontece com tudo o que você escreveu sobre a pessoa e volte atrás se mudar de ideia.
slug: altere-o-modelo-de-um-contato
section: pessoas
last_updated: 2026-11-25
---

# Altere o modelo de um contato

A página de cada contato é moldada por um modelo. O modelo decide quais abas, seções e campos a página mostra. Você pode mover alguém para outro modelo a qualquer momento. O que você escreveu sobre a pessoa nunca é excluído, e esta página explica exatamente para onde vai cada parte.

Se você ainda não conhece os modelos, @doc(templates.introduction) explica o que são e por que duas pessoas podem ter páginas diferentes.

## Quando alterar um modelo

Altere o modelo de um contato quando a página não combina mais com a pessoa. Por exemplo:

- Você adicionou Rachel Green com **Contato básico**. Agora ela trabalha com você, e você criou um modelo **Colega** com uma aba **Trabalho** para a mesa, a equipe e o gestor dela. Mover Rachel para **Colega** dá a ela essa aba.
- Você criou alguém com o modelo errado por engano, e a página faz as perguntas erradas.
- Você quer excluir um modelo, e o Monica recusa enquanto houver pessoas que o usam. Mova-as primeiro para outro modelo.

Para mover muitas pessoas de uma vez, como todas as que ainda estão em um modelo antigo, use a página de **Estatísticas** da lista de pessoas, como @doc(templates.change-many) explica.

Você não precisa alterar o modelo para corrigir uma única resposta ou adicionar um campo a uma só pessoa. Edite a seção, como @doc(contacts.edit) explica. E você também não precisa dele para dar a alguém uma versão mais nova do modelo que a pessoa já usa: a página do contato oferece isso por conta própria, como @doc(templates.apply-new-version) explica.

## Altere o modelo

O modelo é escolhido na tela **Editar contato**, que guarda o que o modelo não decide sobre uma pessoa: a foto, o nome e o próprio modelo.

::::steps
:::step title="Abra Editar contato"
Abra a página de Rachel e escolha **Editar contato**.
:::

:::step title="Abra a lista de modelos"
No painel **Modelo**, abra a lista sob **Modelo usado para Rachel**. Ela mostra todos os modelos que você pode usar para contatos. Um modelo com várias versões publicadas lista cada uma delas, e a mais nova vem marcada com **Mais recente**. O que Rachel usa agora está marcado.
:::

:::step title="Escolha o modelo"
Escolha **Colega**. O Monica ainda não muda nada. Em vez disso, aparece uma caixa perguntando **Trocar Rachel para o modelo Colega?** e listando exatamente o que vai acontecer com a página de Rachel.
:::

:::step title="Leia o que vai acontecer e confirme"
Leia as listas da caixa, descritas abaixo. Quando estiver de acordo, escolha **Alterar modelo**. Para deixar tudo como estava, escolha **Cancelar**.
:::
::::

O Monica leva você de volta à página de Rachel, que agora mostra as abas e as seções de **Colega**, e diz **Rachel agora usa o modelo Colega.**

O painel **Modelo** só aparece quando há algo mais para escolher. Se você tem um único modelo para contatos, com uma única versão publicada, não há para onde trocar, e o painel não aparece.

## O que o Monica diz antes de você confirmar

A caixa que aparece quando você escolhe um modelo começa com **Nenhum dado será perdido.** Depois ela lista, só para Rachel e esse modelo:

- **Informação passando para Respostas sem uso.** Cada campo é nomeado, com a seção a que pertence, como **Alergias** em **Saúde**. São as respostas para as quais o novo modelo não tem lugar.
- **Informação voltando.** Respostas que foram postas de lado antes e para as quais o novo modelo volta a ter lugar.
- **Lembretes que param**, e **lembretes que voltam a funcionar**.

Uma lista só aparece quando tem algo dentro. Quando a caixa não mostra nenhuma lista, nada passa para Respostas sem uso.

Antes de escolher um modelo, a linha **Trocar de modelo terá algumas consequências** dá as mesmas regras em termos gerais. Escolha **Ler mais** para abri-la.

## O que acontece com cada tipo de informação

Trocar o modelo muda a página, não o que você escreveu. Veja para onde vai cada coisa.

### Respostas que têm lugar no novo modelo

Uma resposta passa para o campo correspondente do novo modelo. Um campo corresponde quando faz a mesma pergunta do mesmo jeito: o mesmo campo, do mesmo tipo, como uma data para uma data. O Monica olha primeiro na mesma seção e depois em qualquer outro lugar do modelo.

O aniversário de Rachel, escrito em **Contato básico**, aparece no campo de aniversário de **Colega**, se esse modelo tiver um. O lembrete dele continua funcionando, intacto.

### Respostas sem lugar no novo modelo

Uma resposta sem campo correspondente vai para **Respostas sem uso**. Ela não é excluída. Deixa de aparecer na página, porque a página não faz mais essa pergunta, mas o Monica a guarda.

Para ver essas respostas, abra o menu ao lado de **Editar contato**, escolha **Histórico de versões** e depois **Respostas sem uso**. A tela, **Respostas a perguntas que já não são feitas**, lista cada uma e quando ela deixou de ser usada.

Uma resposta sem uso volta sozinha assim que o contato usa de novo um modelo com um campo correspondente, quer você mova a pessoa de volta, quer adicione o campo ao modelo.

Um arquivo guardado em um desses campos, como um cartão digitalizado, é mantido com a sua resposta e volta com ela.

### Lembretes

Um lembrete de uma data que vai para **Respostas sem uso** é interrompido e diz por quê. Ele não envia nada enquanto está interrompido e recomeça quando a data volta.

Um lembrete de uma data que tem lugar no novo modelo continua funcionando.

### O que nunca muda

Algumas coisas pertencem à pessoa, e não ao modelo, e uma troca de modelo nunca as toca:

- o nome e a forma como ele é lido;
- a foto;
- as relações, as atividades e os grupos;
- o cofre em que a pessoa mora.

### O histórico de versões

Antes de mudar qualquer coisa, o Monica guarda uma cópia da página de Rachel como era, no **Histórico de versões** dela. O histórico mostra qual modelo e qual versão ela usava, e de quando até quando.

## Volte atrás

Se o novo modelo foi um engano, você tem dois caminhos de volta.

- **Escolha de novo o modelo antigo.** Em **Editar contato**, escolha o modelo que Rachel usava antes. As respostas que foram para **Respostas sem uso** voltam a ter seus campos, então voltam, e seus lembretes voltam a funcionar.
- **Reverta pelo histórico de versões.** Abra **Histórico de versões** no menu ao lado de **Editar contato**, encontre a entrada do modelo que ela usava antes e escolha **Reverter**. Isso a coloca de volta exatamente nessa versão.

De uma forma ou de outra, nada se perde na ida e volta.

Você só pode reverter para uma versão que ainda esteja publicada, de um modelo que ainda esteja ativado. Quando não for o caso, o histórico diz por quê ao lado da entrada.

## Pela API ou por um assistente

Scripts e assistentes de IA podem fazer a mesma coisa, com as mesmas regras e as mesmas recusas.

- A [referência da API](/docs/api) descreve como visualizar uma troca de modelo e como fazê-la, um contato por vez.
- Um assistente conectado visualiza a mudança, diz a você o que vai acontecer e pergunta antes de alterar qualquer coisa. O [guia do MCP](/docs/mcp) explica como conectar um, e @doc(security.assistants) como gerenciá-lo.

## O que você ainda não pode fazer

- **Trocar o modelo de algo que não é uma pessoa**, como um animal. Por enquanto, só contatos podem trocar de modelo.
- **Alterar muitas pessoas de uma vez.** Na tela, você altera uma pessoa por vez.
- **Escolher um modelo desativado.** Um modelo desativado não é oferecido. Quem já o usa continua com ele até você mover a pessoa.

## Próximos passos

- @doc(templates.build-your-own, "Crie um modelo seu") para dar às pessoas a página que combina com elas.
- @doc(templates.versions) para entender o que é uma versão de um modelo.
- @doc(reminders.how-they-work) para ver como os lembretes seguem as suas respostas.
