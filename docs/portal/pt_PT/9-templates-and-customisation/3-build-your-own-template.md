---
id: templates.build-your-own
title: Crie o seu próprio modelo de contacto
description: Copie o Contacto básico, acrescente uma secção Como nos conhecemos, publique o seu modelo e adicione um amigo com ele, passo a passo.
slug: crie-o-seu-proprio-modelo-de-contacto
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Crie o seu próprio modelo de contacto

Faça um modelo seu para os seus amigos, com uma secção **Como nos conhecemos**, publique-o e adicione alguém com ele.

O **Contacto básico**, o modelo com que o Monica o faz começar, cobre o que a maioria das pessoas quer guardar. Neste tutorial copia-o, acrescenta uma secção sobre como conheceu cada amigo, com uma linha de texto e uma data, e usa-o para o Mike Hannigan.

## O que vai aprender

Como um modelo é copiado, alterado como rascunho, publicado e depois usado para um novo contacto. @doc(templates.versions) explica porque é que os modelos funcionam em versões, e vale a pena ler primeiro.

## Antes de começar

Não precisa de nada além da sua conta. Nada neste tutorial altera um contacto que já tenha.

## Passo 1: copiar o Contacto básico e dar-lhe um nome

Trabalha numa cópia, por isso o **Contacto básico** e todos os contactos que o usam ficam como estão. Dá nome à cópia antes de ela ser feita, porque o seu slug, o nome curto que aparece no endereço, não pode ser alterado depois.

::::steps
:::step title="Abrir os seus modelos"
Abra as suas definições e, em **Contactos e tipos**, escolha **Modelos**. O **Contacto básico** está listado em **Fornecido com o Monica**.
:::

:::step title="Copiá-lo"
No **Contacto básico**, escolha **Copiar**.

::screenshot{label="O ecrã Modelos, com o Contacto básico e o Animal básico em Fornecido com o Monica, cada um com Copiar e Abrir" src="1-settings.templates.index.webp"}
:::

:::step title="Dar nome à cópia"
Em **Nome**, substitua **Cópia de Contacto básico** por `Amigos`. O **Slug** acompanha-o enquanto escreve e passa a ser `amigos`. Escolha **Criar a cópia**.

::screenshot{label="O formulário para copiar o Contacto básico, com Cópia de Contacto básico como nome e copy-of-basic-contact como slug" src="2-settings.templateCopy.new.webp"}
:::
::::

**Confirme o resultado.** O Monica diz **O modelo foi copiado** e abre o construtor de **Amigos**, marcado como **Rascunho**, com `amigos` no endereço. A cópia fica listada em **Os seus modelos**.

## Passo 2: adicionar a secção Como nos conhecemos

::::steps
:::step title="Abrir o separador Geral"
No construtor, escolha o separador **Geral**.
:::

:::step title="Adicionar uma secção"
Escolha **Adicionar uma secção a Geral**. Escolha uma marca para ela, escreva `Como nos conhecemos` em **Nome da secção** e depois escolha **Adicionar**.
:::

:::step title="Adicionar uma linha de texto"
Em **Como nos conhecemos**, escolha **Adicionar um campo**. Escreva `Onde` em **Rótulo**, escolha **Texto curto** e depois escolha **Adicionar o campo**.
:::

:::step title="Adicionar uma data"
Escolha **Adicionar um campo** de novo. Escreva `Quando` em **Rótulo**, escolha **Data** e depois escolha **Adicionar o campo**.

::screenshot{label="A secção Como nos conhecemos no construtor do rascunho Amigos, com um campo Onde de texto curto e um campo Quando de data" src="3-settings.templateBuilder.index--draft.webp"}
:::
::::

**Confirme o resultado.** **Como nos conhecemos** está no separador **Geral** do rascunho, com os seus dois campos. Escolha um campo para ver as suas definições no painel ao lado, como **Obrigatório** ou **Sensível**.

## Passo 3: publicá-lo

Um rascunho é invisível para os seus contactos. Publicá-lo torna-o uma versão que eles podem usar.

::::steps
:::step title="Publicar"
Escolha **Publicar esta versão**.
:::
::::

**Confirme o resultado.** O Monica diz **A versão 1 foi publicada**. O construtor passa a dizer **Esta versão está publicada, pelo que não pode ser alterada**: uma alteração posterior começa uma nova versão ao lado dela.

::screenshot{label="O cabeçalho do modelo Amigos depois de publicado, com a versão 1 marcada como Publicada e um botão para criar uma nova versão" src="4-settings.templateBuilder.index--published.webp"}

## Passo 4: adicionar o Mike com ele

::::steps
:::step title="Abrir o formulário para uma nova pessoa"
No seu cofre **Pessoal**, escolha **Pessoas** e depois **Adicionar alguém**.
:::

:::step title="Escolher o modelo"
Em **De onde parte este contacto**, escolha **Amigos** em **Modelo**. A lista aparece porque a sua conta passa a ter mais de um modelo de contacto.
:::

:::step title="Introduzir o nome"
Escreva `Mike` em **Nome próprio** e `Hannigan` em **Apelido** e depois escolha **Criar o contacto**.
:::
::::

**Confirme o resultado.** A página do Mike abre-se. No separador **Geral**, **Como nos conhecemos** está à espera de ser preenchido. Escolha **Editar** nela, escreva `Central Perk` e a data, e escolha **Guardar esta secção**.

::screenshot{label="A secção Como nos conhecemos no separador Geral do Mike Hannigan, com Central Perk como local e 6 de março de 2003 como data" src="5-contacts.show.webp"}

## O que fez

Copiou um modelo, alterou-o como rascunho, publicou-o e deu a um novo contacto a sua forma. O **Contacto básico**, e todos os contactos que o usam, não mudaram.

Se um passo não corresponder ao que vê:

- **Não há lista Modelo no formulário de novo contacto.** Só aparece quando tem mais de um modelo de contacto publicado. Verifique se publicou **Amigos** no Passo 3.
- **Adicionar um campo é recusado.** O construtor está a mostrar uma versão publicada. Escolha **Criar uma nova versão** para começar primeiro um rascunho.

## Passos seguintes

- @doc(templates.change, "Altere o modelo") de novo: a sua próxima alteração passa a ser a versão 2.
- @doc(templates.apply-new-version, "Mova um contacto para a versão 2") depois de a publicar.
- Para usar **Amigos** em todos os novos contactos de um cofre, escolha-o como modelo predefinido em @doc(vaults.settings, "as definições do cofre").
