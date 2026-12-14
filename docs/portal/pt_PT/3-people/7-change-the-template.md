---
id: contacts.change-template
title: Alterar o modelo de um contacto
description: Passe alguém para outro modelo, veja de antemão o que acontece a tudo o que escreveu sobre essa pessoa e volte atrás se mudar de ideias.
slug: alterar-o-modelo
section: pessoas
last_updated: 2026-11-25
---

# Alterar o modelo de um contacto

A página de cada contacto tem a forma que o seu modelo lhe dá. O modelo decide que separadores, secções e campos a página mostra. Pode passar alguém para outro modelo em qualquer altura. O que escreveu sobre a pessoa nunca é eliminado, e esta página explica exatamente para onde vai cada parte.

Se ainda não conhece os modelos, @doc(templates.introduction) explica o que são e porque é que duas pessoas podem ter páginas diferentes.

## Quando alterar um modelo

Altere o modelo de um contacto quando a página já não se ajusta à pessoa. Por exemplo:

- Adicionou a Rachel Green com **Contacto básico**. Agora ela trabalha consigo, e criou um modelo **Colega** com um separador **Trabalho** para a secretária, a equipa e o chefe dela. Passar a Rachel para **Colega** dá-lhe esse separador.
- Criou alguém com o modelo errado por engano, e a página faz as perguntas erradas.
- Quer eliminar um modelo, e o Monica recusa enquanto houver pessoas a usá-lo. Passe-as primeiro para outro modelo.

Para passar muitas pessoas de uma vez, como todas as que ainda estão num modelo antigo, use antes a página **Estatísticas** da lista de pessoas, como @doc(templates.change-many) explica.

Não precisa de alterar o modelo para corrigir uma única resposta ou acrescentar um campo a uma só pessoa. Edite antes a secção, como @doc(contacts.edit) explica. Nem precisa dele para dar a alguém uma versão mais recente do modelo que já usa: a página do contacto oferece isso por si, como @doc(templates.apply-new-version) explica.

## Alterar o modelo

O modelo escolhe-se no ecrã **Editar contacto**, que contém o que o modelo não decide sobre uma pessoa: a fotografia, o nome e o próprio modelo.

::::steps
:::step title="Abrir Editar contacto"
Abra a página da Rachel e escolha **Editar contacto**.
:::

:::step title="Abrir a lista de modelos"
No painel **Modelo**, abra a lista por baixo de **Modelo usado para Rachel**. Mostra todos os modelos que pode usar para contactos. Um modelo com várias versões publicadas lista cada uma, com a mais recente marcada como **Mais recente**. O que a Rachel usa agora está assinalado.
:::

:::step title="Escolher o modelo"
Escolha **Colega**. O Monica ainda não altera nada. Em vez disso, aparece uma caixa a perguntar **Passar Rachel para o modelo Colega?** e a listar exatamente o que vai acontecer à página da Rachel.
:::

:::step title="Ler o que vai acontecer e confirmar"
Leia as listas na caixa, descritas abaixo. Quando estiver satisfeito com elas, escolha **Alterar modelo**. Para deixar tudo como estava, escolha **Cancelar**.
:::
::::

O Monica leva-o de volta à página da Rachel, que mostra agora os separadores e as secções de **Colega**, e diz **Rachel usa agora o modelo Colega.**

O painel **Modelo** só aparece quando há outra coisa para escolher. Se tem um único modelo para contactos, com uma única versão publicada, não há para onde mudar, e o painel não é mostrado.

## O que o Monica lhe diz antes de confirmar

A caixa que aparece quando escolhe um modelo começa por **Nenhum dado será perdido.** Depois lista, só para a Rachel e esse modelo:

- **Informação que passa para Respostas por usar.** Cada campo é nomeado, com a secção a que pertence, como **Alergias** em **Saúde**. São as respostas para as quais o novo modelo não tem lugar.
- **Informação que regressa.** Respostas que tinham sido postas de lado antes e para as quais o novo modelo volta a ter lugar.
- **Lembretes que param**, e **lembretes que voltam a funcionar**.

Uma lista só aparece quando tem algo dentro. Quando a caixa não mostra nenhuma lista, nada passa para Respostas por usar.

Antes de escolher um modelo, a linha **Mudar de modelo terá algumas consequências** dá as mesmas regras em termos gerais. Escolha **Ler mais** para a desdobrar.

## O que acontece a cada tipo de informação

Mudar de modelo muda a página, não o que escreveu. Eis para onde vai tudo.

### Respostas que têm lugar no novo modelo

Uma resposta passa para o campo correspondente do novo modelo. Um campo corresponde quando faz a mesma pergunta da mesma forma: o mesmo campo, do mesmo tipo, como uma data para uma data. O Monica procura primeiro na mesma secção e depois em qualquer outro lado do modelo.

O aniversário da Rachel, escrito em **Contacto básico**, aparece no campo de aniversário de **Colega** se esse modelo tiver um. O lembrete dele continua a funcionar, intacto.

### Respostas sem lugar no novo modelo

Uma resposta sem campo correspondente vai para **Respostas por usar**. Não é eliminada. Deixa de aparecer na página, porque a página já não faz essa pergunta, mas o Monica guarda-a.

Para ver estas respostas, abra o menu ao lado de **Editar contacto**, escolha **Histórico de versões** e depois **Respostas por usar**. O ecrã, **Respostas a perguntas que já não são feitas**, lista cada uma e quando deixou de ser usada.

Uma resposta por usar regressa por si assim que o contacto voltar a usar um modelo com um campo correspondente, quer volte a passar a pessoa para o modelo anterior, quer acrescente o campo ao modelo.

Um ficheiro guardado num desses campos, como um cartão digitalizado, é guardado com a sua resposta e regressa com ela.

### Lembretes

Um lembrete numa data que vai para **Respostas por usar** para e diz porquê. Não envia nada enquanto está parado. Recomeça quando a data regressar.

Um lembrete numa data que tem lugar no novo modelo continua a funcionar.

### O que nunca muda

Algumas coisas pertencem à pessoa, não ao modelo, e uma mudança de modelo nunca lhes toca:

- o nome e a forma como se lê;
- a fotografia;
- as relações, as atividades e os grupos;
- o cofre onde a pessoa vive.

### O histórico de versões

Antes de alterar o que quer que seja, o Monica guarda uma cópia da página da Rachel como estava, no **Histórico de versões** dela. O histórico mostra que modelo e que versão ela usou, e de quando a quando.

## Voltar atrás

Se o novo modelo foi um engano, tem duas formas de voltar.

- **Escolher de novo o modelo antigo.** Em **Editar contacto**, escolha o modelo que a Rachel usava antes. As respostas que foram para **Respostas por usar** voltam a ter os seus campos, por isso regressam, e os lembretes delas voltam a funcionar.
- **Reverter a partir do histórico de versões.** Abra **Histórico de versões** no menu ao lado de **Editar contacto**, encontre a entrada do modelo que ela usava antes e escolha **Reverter**. Isto devolve-a exatamente a essa versão.

De qualquer das formas, nada se perde na ida e volta.

Só pode reverter para uma versão que ainda esteja publicada, de um modelo que ainda esteja ativado. Quando não for esse o caso, o histórico diz porquê ao lado da entrada.

## Através da API ou de um assistente

Os scripts e os assistentes de IA podem fazer a mesma coisa, com as mesmas regras e as mesmas recusas.

- A [referência da API](/docs/api) descreve como pré-visualizar uma mudança de modelo e como a fazer, um contacto de cada vez.
- Um assistente ligado pré-visualiza a mudança, diz-lhe o que vai acontecer e pergunta antes de alterar o que quer que seja. O [guia do MCP](/docs/mcp) explica como ligar um, e @doc(security.assistants) como o gerir.

## O que ainda não pode fazer

- **Alterar o modelo de algo que não é uma pessoa**, como um animal. Por agora, só os contactos podem mudar de modelo.
- **Alterar muitas pessoas de uma vez.** No ecrã, altera uma pessoa de cada vez.
- **Escolher um modelo que está desativado.** Um modelo desativado não é oferecido. Quem já o usa mantém-no até o passar para outro.

## Passos seguintes

- @doc(templates.build-your-own, "Crie um modelo próprio") para dar às pessoas a página que lhes convém.
- @doc(templates.versions) para perceber o que é uma versão de um modelo.
- @doc(reminders.how-they-work) para ver como os lembretes acompanham as suas respostas.
