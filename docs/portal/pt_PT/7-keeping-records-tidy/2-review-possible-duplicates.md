---
id: duplicates.review
title: Rever possíveis duplicados
description: Veja que contactos o Monica sugere que possam ser a mesma pessoa, porque os sugeriu, e marque os pares que não o são.
slug: rever-possiveis-duplicados
section: manter-os-registos-arrumados
last_updated: 2026-12-20
---

# Rever possíveis duplicados

O Monica procura num cofre as pessoas que possam ser a mesma e apresenta-as para que decida. Limita-se a sugerir: nada é fundido enquanto não o decidir.

## Como o Monica os encontra

O Monica sugere um par quando:

- **Os nomes são parecidos.** Dois contactos cujos nomes se leem quase da mesma forma, como «Phoebe Buffay» e «Phoebe Bufay».
- **Partilham um dado que identifica alguém.** Dois contactos com o mesmo endereço de e-mail ou o mesmo número de telefone, sejam quais forem os nomes.

Cada par indica porque foi sugerido, por exemplo **os nomes deles são parecidos** ou **partilham phoebe.buffay@smellycat.example**.

O contacto que o representa a si nunca é sugerido.

O Monica procura em segundo plano, em três momentos: pouco depois de adicionar um contacto ou de alterar o nome dele, todas as noites em todo o cofre, e sempre que lho pedir. A pesquisa noturna é também a que repara num modelo que acabou de ganhar um campo identificador. Enquanto uma importação está a escrever num cofre, o Monica espera e pesquisa esse cofre uma só vez quando a importação termina.

## Abrir a lista

::::steps
:::step title="Abrir as pessoas do cofre"
Na barra lateral do cofre, escolha **Pessoas**.
:::

:::step title="Abrir os duplicados"
Abra o menu junto a **Adicionar alguém** e escolha **Gerir duplicados**. O ecrã **Pessoas que podem ser a mesma** lista todos os pares em **Duplicados possíveis**.

::screenshot{label="O ecrã Pessoas que podem ser a mesma pessoa, com Joey Tribbiani e Joseph Tribbiani como possível duplicado e um botão Compará-los" src="1-vaults.duplicates.index.webp"}
:::
::::

Quando não há nenhum par para rever, o ecrã indica **Nada parece duplicado**.

## Procurar de novo agora

Para pesquisar sem esperar pela noite, escolha **Procurar duplicados**. O Monica indica **A procurar duplicados.** A pesquisa decorre em segundo plano, por isso volte ao ecrã daqui a pouco para ver o que encontrou. Durante uma importação para o cofre, o Monica indica antes **A pesquisa aguarda a importação.** e pesquisa por si quando a importação terminar.

## Decidir sobre um par

Para cada par, escolha uma de duas ações:

- **Compará-los**, se podem ser a mesma pessoa. O Monica abre os dois registos lado a lado, prontos a fundir. @doc(duplicates.merge) explica o resto.
- **Duas pessoas diferentes**, se não são. A Phoebe e a irmã gémea Ursula têm o mesmo apelido e a mesma cara, mas são duas pessoas.

:::note
**Duas pessoas diferentes** é definitivo. O Monica indica **Este par não voltará a ser assinalado** e nunca mais sugere essas duas pessoas uma à outra.
:::

## Passos seguintes

- @doc(duplicates.merge, "Funda dois contactos") que são a mesma pessoa.
