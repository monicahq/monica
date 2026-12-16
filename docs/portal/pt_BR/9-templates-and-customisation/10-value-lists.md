---
id: customise.value-lists
title: Alterar as escolhas que uma lista oferece
description: Adicione, renomeie ou retire as escolhas que um campo oferece, como as categorias de contato e as etiquetas de telefone.
slug: alterar-as-escolhas-que-uma-lista-oferece
section: modelos-e-personalizacao
last_updated: 2026-12-14
---

# Alterar as escolhas que uma lista oferece

Uma lista de valores contém as escolhas que um campo oferece. A **Categoria** de um contato escolhe entre as **Categorias de contato**, a etiqueta de um número de telefone entre as **Etiquetas de telefone**, e assim por diante. Renomeie os valores para as palavras que você realmente usa, adicione os seus e coloque-os na ordem em que quer vê-los.

Abra as suas configurações e, em **Contatos e tipos**, escolha **Listas de valores**.

::screenshot{label="A tela Listas de valores, com as listas fornecidas, como Gêneros, Categorias de contato e Etiquetas de telefone, cada uma com seus valores" src="1-settings.valueLists.index.webp"}

## Adicionar um valor

Digamos que você queira uma categoria para as pessoas que conhece do Central Perk. Em **Categorias de contato**, escolha **Adicionar um valor**, digite `Frequentadores do Central Perk` em **Nome do valor** e escolha **Adicionar**. O Monica diz **O valor está adicionado**, no fim da lista. Arraste-o para onde quiser: os valores são oferecidos na ordem em que você os colocou.

## Renomear um valor

Escolha **Editar** no valor e digite o novo nome. Tudo o que o oferece, e todo contato que já o tem, mostra o novo nome imediatamente.

## Escolher os seus países favoritos

O país de um endereço é escolhido em uma lista de todos os países do mundo, cada um com o nome no seu idioma. A sua lista de **Países** decide quais vêm primeiro: são os seus favoritos, de modo que os países que você mais usa ficam sempre a uma tecla de distância. Digitar na caixa reduz a lista, então `jap` encontra o Japão seja ele um favorito ou não.

Para adicionar um favorito, escolha **Adicionar um valor** em **Países**, escolha o país em **País** e escolha **Adicionar**. Ele aparece no idioma de quem lê, então o Monica mostra Lituânia para você e Lituanie para quem lê em francês. Um país que já está na lista não pode ser adicionado duas vezes.

O Monica também usa o país para dispor o endereço do jeito que esse país o escreve: o código postal antes da cidade na França, a cidade, o estado e o ZIP code em uma linha nos Estados Unidos.

Para um lugar que não é um país, como uma região que você quer tratar como tal, digite o nome dele em **País** e escolha **Adicionar** seguido desse nome, no fim da lista. Ele é mostrado exatamente como você o escreveu, e um endereço nele mantém as partes na ordem em que você as digitou. O país de um endereço funciona do mesmo jeito: um nome que não corresponde a nenhum país ainda pode ser registrado, como foi escrito.

:::note
Um endereço salvo antes de você poder escolher entre todos os países mantém o país que tem, mostrado como foi escrito, até que você escolha outro.
:::

## Escolher as moedas em que você conta

Cada valor que você registra em um @doc(customise.possessions, "bem"), do valor declarado ao depósito de um empréstimo, é contado em uma moeda. A sua lista de **Moedas** decide quais são oferecidas a você, na ordem dela, de modo que as moedas que você usa todo dia ficam no topo e as que você nunca usa ficam fora do caminho.

Digamos que Ross comprou uma máscara em rupias durante uma escavação na Indonésia. Em **Moedas**, escolha **Adicionar um valor**, comece a digitar `rupia` em **Moeda**, escolha **Rupia indonésia** e escolha **Adicionar**. A partir daí, todo valor de um bem pode ser contado nela. Qualquer moeda em uso hoje pode ser adicionada, e cada uma só uma vez.

Uma moeda é escolhida em vez de digitada porque o Monica precisa saber a qual moeda um valor corresponde: ele a nomeia no idioma de quem lê e escreve os valores do jeito que essa moeda é escrita. Um valor que você digitou como nome antes de poder escolher uma moeda avisa isso quando você o edita e pergunta a qual moeda ele corresponde. Até você escolher uma, os bens não podem ser contados nela.

Escolher **Deixar de oferecer** em uma moeda a mantém fora dos novos valores. Todo valor já contado nela a mantém, e editar esse registro ainda a oferece.

:::note
Os valores nunca são convertidos. Um cofre com euros e dólares mostra um total em cada um.
:::

## Retirar um valor

O que você pode fazer depende de algo usar ou não o valor. Cada valor diz **ainda não usado**, **usado uma vez** ou quantas vezes é usado.

- **Um valor que nada usa** pode ser excluído. Escolha **Excluir** e depois **Excluir o valor**.
- **Um valor em uso** não pode ser excluído, para que nada do que já foi escrito perca a resposta. Escolha **Deixar de oferecer** em vez disso. Ele deixa de ser oferecido em novas respostas, e todo contato que já o tem o mantém. **Voltar a oferecer** o traz de volta onde estava.

## Listas suas

Escolha **Adicionar uma lista** para fazer uma lista sua, como a de como você conheceu alguém. Um campo de um modelo pode então escolher suas opções nela, como mostra @doc(templates.change).

Uma lista que você fez pode ser renomeada ou excluída, e excluí-la exclui os valores dela. Antes de excluir uma, confira se nenhum campo dos seus modelos escolhe nela: o Monica não confere isso por você. As listas que vieram com a sua conta não podem ser excluídas, porque o próprio Monica lê delas.

## Próximos passos

- @doc(templates.change, "Adicione um campo") que escolhe na sua lista.
