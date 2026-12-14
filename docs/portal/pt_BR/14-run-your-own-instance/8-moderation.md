---
id: admin.moderation
title: Modere os envios ao mercado
description: Leia o que alguém enviou ao mercado, aceite no catálogo ou recuse com um motivo e saiba o que o autor recebe.
slug: modere-os-envios-ao-mercado
section: execute-sua-propria-instancia
last_updated: 2026-12-05
---

# Modere os envios ao mercado

Nada chega ao mercado da sua instância antes de um administrador ler. Esta página mostra onde os envios esperam, como aceitar ou recusar um e o que o autor recebe.

*Para administradores de uma instância.*

@doc(marketplace.overview, "O mercado") é o catálogo público de modelos e seções que as pessoas construíram e oferecem a todas as outras da instância.

## Por enquanto a fila está vazia

As pessoas ainda não podem enviar nada. A tela em que alguém compartilha um modelo diz **Escrever um anúncio ainda não está aberto**, e nenhuma configuração da instância o abre antes. Enquanto a publicação não estiver construída, **Revisão do mercado** mostra **Nada está esperando**, e tudo o que se segue descreve o que você fará quando os envios chegarem.

O próprio catálogo é retido pelo sinalizador `marketplace`. @doc(admin.flags) explica como um sinalizador é ativado.

## Onde os envios esperam

No espaço de administração, escolha **Revisão do mercado**, em **Por tratar**. A **Vista geral** também diz quantos envios estão esperando, com um link chamado **Abrir a moderação**.

A lista contém todas as versões que esperam uma decisão, a mais antiga primeiro. Cada autor envia uma versão de um anúncio, então um anúncio que já está no catálogo volta para cá sempre que o autor envia uma nova versão. Uma linha informa o nome do anúncio, seu autor, sua categoria, o número da versão, o dia em que foi enviada e há quanto tempo espera.

## Leia um envio

::::steps
:::step title="Abra o envio"
Escolha **Ler** na linha dele. O alto da tela repete o autor, a categoria, a versão e o dia em que foi enviado.
:::

:::step title="Leia o que o autor diz"
**O que o autor diz** contém o **Resumo** e a **Descrição** que as pessoas vão ler no catálogo. Quando o autor explicou uma atualização, **O que mudou nesta versão** a mostra.
:::

:::step title="Leia o que as pessoas vão instalar"
**O que as pessoas vão instalar** mostra a estrutura que esta versão copia para uma conta, exatamente como foi enviada. Ela é mostrada como texto estruturado (JSON), não como uma prévia do modelo. Confira se ela corresponde à descrição e se nenhum campo contém algo que não deveria ser público.
:::

:::step title="Decida"
**A sua decisão** contém as duas escolhas descritas abaixo.
:::
::::

:::warning
Uma decisão é definitiva. Depois que uma versão é aceita ou recusada, a tela apenas diz quem decidiu, e o espaço de administração não tem como revertê-la.
:::

## Aceite no catálogo

Escolha **Aceitar no catálogo**. O Monica confirma com **Está no catálogo.**

- A versão passa a ser aquela que as pessoas instalam a partir do catálogo, desse momento em diante.
- Ninguém que tenha uma versão anterior é movido. Uma cópia que alguém já instalou continua exatamente como está.
- O autor recebe um e-mail com o nome do anúncio seguido de **is in the marketplace**. Ele nomeia a versão que foi aprovada e traz um botão, **Ver no mercado**.

## Recuse

Escreva o motivo em **Por que está sendo recusada** e depois escolha **Recusar esta versão**. O motivo é obrigatório, e o autor o lê palavra por palavra, então escreva o que ele precisaria corrigir.

Por exemplo, Ross Geller envia a versão 2 de um modelo chamado Museum colleagues, e um campo pede um endereço residencial que a descrição nunca menciona. Você poderia escrever: “O campo Endereço residencial não é mencionado na descrição. Remova-o ou explique para que serve e depois envie uma nova versão.”

- A versão fica fora do catálogo.
- Quando uma versão anterior do mesmo anúncio já está no catálogo, essa versão anterior continua lá e as pessoas continuam a instalá-la.
- O autor recebe um e-mail que diz que a versão não foi aceita e mostra o seu motivo. Ele também informa que nada do que o autor construiu foi tocado e nada foi removido da conta dele.

O autor responde a uma recusa enviando uma nova versão, que volta para esta fila.

## O que é guardado

As duas decisões são escritas no **Registro do administrador**, com o seu nome, o número da versão e o nome do anúncio. O anúncio também guarda o nome do administrador que decidiu, que é o que outro administrador vê ao abrir uma versão que já foi decidida.

## Próximos passos

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
