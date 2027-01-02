---
id: duplicates.review
title: Revisar possíveis duplicados
description: Veja quais contatos o Monica sugere que podem ser a mesma pessoa, por que ele os sugeriu e marque os pares que não são.
slug: revisar-possiveis-duplicados
section: manter-os-registros-em-ordem
last_updated: 2026-12-20
---

# Revisar possíveis duplicados

O Monica procura, em um cofre, pessoas que podem ser a mesma e as lista para você decidir. Ele apenas sugere: nada é mesclado até você escolher.

## Como o Monica os encontra

O Monica sugere um par quando:

- **Os nomes são parecidos.** Dois contatos cujos nomes se leem quase da mesma forma, como “Phoebe Buffay” e “Phoebe Bufay”.
- **Eles compartilham um dado que identifica alguém.** Dois contatos com o mesmo endereço de e-mail ou o mesmo número de telefone, sejam quais forem os nomes.

Cada par diz por que foi sugerido, por exemplo **os nomes deles são parecidos** ou **eles compartilham phoebe.buffay@smellycat.example**.

O contato que representa você nunca é sugerido.

O Monica procura em segundo plano, em três momentos: pouco depois de você adicionar um contato ou alterar o nome dele, toda noite em todo o cofre e sempre que você pedir. A busca noturna é também a que percebe um modelo que acabou de ganhar um campo identificador. Enquanto uma importação grava em um cofre, o Monica espera e procura nesse cofre uma única vez quando a importação termina.

## Abra a lista

::::steps
:::step title="Abra as pessoas do cofre"
Na barra lateral do cofre, escolha **Pessoas**.
:::

:::step title="Abra os duplicados"
Abra o menu ao lado de **Adicionar alguém** e escolha **Gerenciar duplicados**. A tela **Pessoas que podem ser a mesma** lista todos os pares em **Duplicados possíveis**.

::screenshot{label="A tela Pessoas que podem ser a mesma, listando Joey Tribbiani e Joseph Tribbiani como possível duplicado, com um botão Comparar os dois" src="1-vaults.duplicates.index.webp"}
:::
::::

Quando não há nenhum par para revisar, a tela diz **Nada parece duplicado**.

## Procure de novo agora

Para procurar sem esperar a noite, escolha **Procurar duplicados**. O Monica diz **Procurando duplicados.** A busca roda em segundo plano, então volte à tela daqui a pouco para ver o que ela encontrou. Durante uma importação no cofre, o Monica diz **A busca aguarda a importação.** e procura por conta própria quando a importação termina.

## Decida sobre um par

Para cada par, escolha uma de duas ações:

- **Comparar os dois** se eles podem ser a mesma pessoa. O Monica abre os dois registros lado a lado, prontos para mesclar. @doc(duplicates.merge) explica o resto.
- **Duas pessoas diferentes** se não são. A Phoebe e a irmã gêmea dela, Ursula, têm o mesmo sobrenome e o mesmo rosto, mas são duas pessoas.

:::note
**Duas pessoas diferentes** é definitivo. O Monica diz **Este par não será sugerido de novo**, e nunca mais sugere essas duas pessoas uma à outra.
:::

## Próximos passos

- @doc(duplicates.merge, "Mescle dois contatos") que são a mesma pessoa.
