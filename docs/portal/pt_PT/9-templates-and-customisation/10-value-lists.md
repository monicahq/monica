---
id: customise.value-lists
title: Alterar as escolhas que uma lista oferece
description: Adicione, renomeie ou retire as escolhas que um campo oferece, como as categorias de contacto e as etiquetas de telefone.
slug: listas-de-valores
section: modelos-e-personalizacao
last_updated: 2026-12-14
---

# Alterar as escolhas que uma lista oferece

Uma lista de valores contém as escolhas que um campo oferece. A **Categoria** de um contacto escolhe entre as **Categorias de contacto**, a etiqueta de um número de telefone entre as **Etiquetas de telefone**, e assim por diante. Renomeie os valores para as palavras que realmente usa, adicione os seus e ponha-os pela ordem em que os quer ver.

Abra as suas definições e, em **Contactos e tipos**, escolha **Listas de valores**.

::screenshot{label="O ecrã Listas de valores, com as listas fornecidas, como Géneros, Categorias de contacto e Etiquetas de telefone, cada uma com os seus valores" src="1-settings.valueLists.index.webp"}

## Adicionar um valor

Imagine que quer uma categoria para as pessoas que conhece do Central Perk. Em **Categorias de contacto**, escolha **Adicionar um valor**, escreva `Clientes habituais do Central Perk` em **Nome do valor** e escolha **Adicionar**. O Monica diz **O valor está adicionado**, no fim da lista. Arraste-o para onde o quer: os valores são oferecidos pela ordem em que os pôs.

## Renomear um valor

Escolha **Editar** no valor e escreva o novo nome. Tudo o que o oferece, e todos os contactos que já o têm, mostram logo o novo nome.

## Escolher os seus países preferidos

O país de uma morada é escolhido numa lista de todos os países do mundo, cada um com o nome na sua língua. A sua lista **Países** decide quais vêm primeiro: são os seus preferidos, por isso os países que mais usa estão sempre à distância de uma tecla. Escrever na caixa restringe a lista, por isso `jap` encontra o Japão seja ele um preferido ou não.

Para adicionar um preferido, escolha **Adicionar um valor** em **Países**, escolha o país em **País** e escolha **Adicionar**. Tem o nome na língua de quem o lê, por isso o Monica mostra Lituânia a si e Lituanie a alguém que leia em francês. Um país que já está na lista não pode ser adicionado duas vezes.

O Monica também usa o país para dispor a morada como esse país a escreve: o código postal antes da localidade em França, a localidade, o estado e o código ZIP numa só linha nos Estados Unidos.

Para um lugar que não é um país, como uma região que quer tratar como tal, escreva o seu nome em **País** e escolha **Adicionar** seguido desse nome, no fim da lista. É mostrado exatamente como o escreveu, e uma morada aí mantém as suas partes pela ordem em que as escreveu. O país de uma morada funciona da mesma forma: um nome que não corresponde a nenhum país pode ainda assim ser registado, tal como foi escrito.

:::note
Uma morada guardada antes de poder escolher entre todos os países mantém o país que tem, mostrado como foi escrito, até escolher outro.
:::

## Escolher as moedas em que conta

Cada valor que regista num @doc(customise.possessions, "bem"), do seu valor declarado a uma caução de empréstimo, é contado numa moeda. A sua lista **Moedas** decide quais lhe são oferecidas, pela sua ordem, para que as moedas que usa todos os dias fiquem no topo e as que nunca usa fiquem fora do caminho.

Imagine que o Ross comprou uma máscara em rupias durante uma escavação na Indonésia. Em **Moedas**, escolha **Adicionar um valor**, comece a escrever `rupia` em **Moeda**, escolha **Rupia indonésia** e escolha **Adicionar**. A partir daí, todos os valores de um bem podem ser contados nela. Pode adicionar qualquer moeda em uso hoje, e cada uma só uma vez.

Uma moeda é escolhida em vez de escrita porque o Monica tem de saber que moeda um valor representa: dá-lhe o nome na língua de quem o lê e escreve os valores como essa moeda se escreve. Um valor que escreveu como nome antes de poder escolher uma moeda di-lo quando o edita e pergunta que moeda representa. Até escolher uma, os bens não podem ser contados nela.

Escolher **Deixar de oferecer** numa moeda mantém-na fora dos novos valores. Todos os valores já contados nela mantêm-na, e editar esse registo continua a oferecê-la.

:::note
Os valores nunca são convertidos. Um cofre com euros e dólares mostra um total em cada uma das moedas.
:::

## Retirar um valor

O que pode fazer depende de haver algo a usar o valor. Cada valor diz **ainda não usado**, **usado uma vez** ou quantas vezes é usado.

- **Um valor que nada usa** pode ser eliminado. Escolha **Eliminar** e depois **Eliminar o valor**.
- **Um valor em uso** não pode ser eliminado, para que nada do que já foi escrito perca a sua resposta. Escolha antes **Deixar de oferecer**. Deixa de ser oferecido em novas respostas, e todos os contactos que já o têm mantêm-no. **Voltar a oferecer** devolve-o ao sítio onde estava.

## As suas próprias listas

Escolha **Adicionar uma lista** para fazer uma lista sua, como a forma como conheceu alguém. Um campo de um modelo pode então escolher as suas escolhas a partir dela, como mostra @doc(templates.change).

Uma lista que fez pode ser renomeada ou eliminada, e eliminá-la elimina os seus valores. Antes de eliminar uma, verifique se nenhum campo dos seus modelos escolhe a partir dela: o Monica não o verifica por si. As listas que vieram com a sua conta não podem ser eliminadas, porque o próprio Monica lê a partir delas.

## Passos seguintes

- @doc(templates.change, "Adicione um campo") que escolhe a partir da sua lista.
