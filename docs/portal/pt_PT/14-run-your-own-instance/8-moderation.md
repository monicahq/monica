---
id: admin.moderation
title: Moderar as submissões ao mercado
description: Leia o que alguém enviou para o mercado, aceite-o no catálogo ou recuse-o com uma razão, e saiba o que o autor recebe.
slug: moderar-as-submissoes-ao-mercado
section: gerir-a-sua-propria-instancia
last_updated: 2026-12-05
---

# Moderar as submissões ao mercado

Nada chega ao mercado da sua instância antes de um administrador o ter lido. Esta página mostra onde as submissões esperam, como aceitar ou recusar uma e o que o autor recebe.

*Para administradores de uma instância.*

@doc(marketplace.overview, "O mercado") é o catálogo público de modelos e secções que as pessoas construíram e oferecem a todas as outras da instância.

## Por agora, a fila está vazia

As pessoas ainda não podem submeter nada. O ecrã onde alguém partilha um modelo diz **Escrever um anúncio ainda não está aberto**, e nenhuma definição da instância o abre mais cedo. Até a publicação estar construída, **Revisão do mercado** mostra **Nada está à espera**, e tudo o que se segue descreve o que fará quando as submissões chegarem.

O próprio catálogo está retido pelo sinalizador `marketplace`. @doc(admin.flags) explica como se liga um sinalizador.

## Onde as submissões esperam

No espaço de administração, escolha **Revisão do mercado**, em **Por tratar**. A **Vista geral** indica também quantas submissões estão à espera, com um link chamado **Abrir a moderação**.

A lista contém todas as versões que esperam uma decisão, as mais antigas primeiro. Cada autor envia uma versão de um anúncio, por isso um anúncio que já está no catálogo regressa aqui sempre que o autor envia uma nova versão. Uma linha indica o nome do anúncio, o autor, a categoria, o número da versão, o dia em que foi enviada e há quanto tempo espera.

## Ler uma submissão

::::steps
:::step title="Abrir a submissão"
Escolha **Ler** na sua linha. O topo do ecrã repete o autor, a categoria, a versão e o dia em que foi submetida.
:::

:::step title="Ler o que o autor diz"
**O que o autor diz** contém o **Resumo** e a **Descrição** que as pessoas lerão no catálogo. Quando o autor explicou uma atualização, **O que mudou nesta versão** mostra-a.
:::

:::step title="Ler o que as pessoas vão instalar"
**O que as pessoas vão instalar** mostra a estrutura que esta versão copia para uma conta, exatamente como foi submetida. É mostrada como texto estruturado (JSON), não como pré-visualização do modelo. Verifique se corresponde à descrição e se nenhum campo contém algo que não devia ser público.
:::

:::step title="Decidir"
**A sua decisão** contém as duas escolhas descritas abaixo.
:::
::::

:::warning
Uma decisão é definitiva. Depois de uma versão ser aceite ou recusada, o ecrã só diz quem decidiu, e o espaço de administração não tem maneira de a reverter.
:::

## Aceitá-la no catálogo

Escolha **Aceitar no catálogo**. O Monica confirma com **Está no catálogo.**

- A versão passa a ser aquela que as pessoas instalam a partir do catálogo, a partir desse momento.
- Ninguém que tenha uma versão anterior é mudado. Uma cópia que alguém já instalou fica exatamente como está.
- O autor recebe um e-mail com o título formado pelo nome do anúncio seguido de **está no mercado**. Indica a versão que foi aprovada e traz um botão, **Ver no mercado**.

## Recusá-la

Escreva a razão em **Porque está a ser recusada** e escolha depois **Recusar esta versão**. A razão é obrigatória, e o autor lê-a palavra por palavra, por isso escreva o que ele precisaria de corrigir.

Por exemplo, o Ross Geller submete a versão 2 de um modelo chamado Colegas do museu, e um campo pede uma morada de casa que a descrição nunca menciona. Poderia escrever: «O campo Morada de casa não é mencionado na descrição. Remova-o ou explique para que serve e envie depois uma nova versão.»

- A versão fica fora do catálogo.
- Quando uma versão anterior do mesmo anúncio já está no catálogo, essa versão anterior permanece lá e as pessoas continuam a instalá-la.
- O autor recebe um e-mail que diz que a versão não foi aceite e mostra a sua razão. Diz-lhe também que nada do que construiu foi tocado e que nada foi removido da sua conta.

O autor responde a uma recusa submetendo uma nova versão, que regressa a esta fila.

## O que é guardado

Ambas as decisões ficam escritas no **Registo do administrador**, com o seu nome, o número da versão e o nome do anúncio. O anúncio guarda também o nome do administrador que decidiu, que é o que outro administrador vê quando abre uma versão já decidida.

## Passos seguintes

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
