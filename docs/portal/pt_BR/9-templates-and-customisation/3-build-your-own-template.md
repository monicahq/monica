---
id: templates.build-your-own
title: Crie o seu próprio modelo de contato
description: Copie o Contato básico, adicione uma seção Como nos conhecemos, publique o seu modelo e adicione um amigo com ele, passo a passo.
slug: crie-o-seu-proprio-modelo-de-contato
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Crie o seu próprio modelo de contato

Faça um modelo seu para os seus amigos, com uma seção **Como nos conhecemos**, publique-o e adicione alguém com ele.

O **Contato básico**, o modelo com que o Monica começa, cobre o que a maioria das pessoas quer guardar. Neste tutorial você o copia, adiciona uma seção sobre como conheceu cada amigo, com uma linha de texto e uma data, e a usa para Mike Hannigan.

## O que você vai aprender

Como um modelo é copiado, alterado como rascunho, publicado e depois usado para um novo contato. @doc(templates.versions) explica por que os modelos funcionam em versões, e vale a pena ler antes.

## Antes de começar

Você não precisa de nada além da sua conta. Nada neste tutorial altera um contato que você já tem.

## Passo 1: copiar o Contato básico e dar um nome

Você trabalha em uma cópia, de modo que o **Contato básico** e todos os contatos que o usam continuam como estão. Você dá o nome à cópia antes de criá-la, porque o slug dela, o nome curto que aparece no endereço, não pode ser alterado depois.

::::steps
:::step title="Abra os seus modelos"
Abra as suas configurações e, em **Contatos e tipos**, escolha **Modelos**. O **Contato básico** está listado em **Fornecido com o Monica**.
:::

:::step title="Copie-o"
No **Contato básico**, escolha **Copiar**.

::screenshot{label="A tela Modelos, com Contato básico e Animal básico em Fornecido com o Monica, cada um com Copiar e Abrir" src="1-settings.templates.index.webp"}
:::

:::step title="Dê um nome à cópia"
Em **Nome**, substitua **Cópia de Contato básico** por `Amigos`. O **Slug** acompanha enquanto você digita e vira `amigos`. Escolha **Criar a cópia**.

::screenshot{label="O formulário para copiar o Contato básico, com Cópia de Contato básico como nome e copia-de-contato-basico como slug" src="2-settings.templateCopy.new.webp"}
:::
::::

**Confira o resultado.** O Monica diz **O modelo foi copiado** e abre o construtor de **Amigos**, marcado como **Rascunho**, com `amigos` no endereço. A cópia fica listada em **Os seus modelos**.

## Passo 2: adicionar a seção Como nos conhecemos

::::steps
:::step title="Abra a aba Geral"
No construtor, escolha a aba **Geral**.
:::

:::step title="Adicione uma seção"
Escolha **Adicionar uma seção a Geral**. Escolha uma marca para ela, digite `Como nos conhecemos` em **Nome da seção** e escolha **Adicionar**.
:::

:::step title="Adicione uma linha de texto"
Em **Como nos conhecemos**, escolha **Adicionar um campo**. Digite `Onde` em **Rótulo**, escolha **Texto curto** e depois **Adicionar o campo**.
:::

:::step title="Adicione uma data"
Escolha **Adicionar um campo** de novo. Digite `Quando` em **Rótulo**, escolha **Data** e depois **Adicionar o campo**.

::screenshot{label="A seção Como nos conhecemos no construtor do rascunho Amigos, com um campo Onde de texto curto e um campo Quando de data" src="3-settings.templateBuilder.index--draft.webp"}
:::
::::

**Confira o resultado.** **Como nos conhecemos** está na aba **Geral** do rascunho, com seus dois campos. Escolha um campo para ver suas configurações no painel ao lado, como **Obrigatório** ou **Sensível**.

## Passo 3: publicá-lo

Um rascunho é invisível para os seus contatos. Publicar o transforma em uma versão que eles podem usar.

::::steps
:::step title="Publique"
Escolha **Publicar esta versão**.
:::
::::

**Confira o resultado.** O Monica diz **A versão 1 foi publicada**. O construtor agora diz **Esta versão está publicada, então não pode ser alterada**: uma alteração posterior começa uma nova versão ao lado dela.

::screenshot{label="O cabeçalho do modelo Amigos depois da publicação, com a versão 1 marcada como Publicada e um botão para criar uma nova versão" src="4-settings.templateBuilder.index--published.webp"}

## Passo 4: adicionar o Mike com ele

::::steps
:::step title="Abra o formulário para uma nova pessoa"
No seu cofre **Pessoal**, escolha **Pessoas** e depois **Adicionar alguém**.
:::

:::step title="Escolha o modelo"
Em **De onde parte este contato**, escolha **Amigos** em **Modelo**. A lista aparece porque a sua conta agora tem mais de um modelo de contato.
:::

:::step title="Digite o nome"
Digite `Mike` em **Nome próprio** e `Hannigan` em **Apelido**, e depois escolha **Criar o contato**.
:::
::::

**Confira o resultado.** A página do Mike se abre. Na aba **Geral**, **Como nos conhecemos** espera que você a preencha. Escolha **Editar** nela, escreva `Central Perk` e a data, e escolha **Salvar esta seção**.

::screenshot{label="A seção Como nos conhecemos na aba Geral de Mike Hannigan, com Central Perk como onde e 6 de março de 2003 como quando" src="5-contacts.show.webp"}

## O que você fez

Você copiou um modelo, alterou-o como rascunho, publicou-o e deu a um novo contato o formato dele. O **Contato básico**, e todos os contatos que o usam, não mudaram.

Se um passo não corresponder ao que você vê:

- **Não há lista Modelo no formulário de novo contato.** Ela só aparece quando você tem mais de um modelo de contato publicado. Confira se você publicou **Amigos** no Passo 3.
- **Adicionar um campo é recusado.** O construtor está mostrando uma versão publicada. Escolha **Criar uma nova versão** para começar um rascunho primeiro.

## Próximos passos

- @doc(templates.change, "Altere o modelo") de novo: sua próxima alteração vira a versão 2.
- @doc(templates.apply-new-version, "Mova um contato para a versão 2") quando você a publicar.
- Para usar **Amigos** em todos os novos contatos de um cofre, escolha-o como modelo padrão em @doc(vaults.settings, "as configurações do cofre").
