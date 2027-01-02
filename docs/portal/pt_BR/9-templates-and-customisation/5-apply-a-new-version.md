---
id: templates.apply-new-version
title: Mover um contato para uma nova versão do modelo
description: Mova um contato para uma versão mais nova do modelo quando quiser que a página dele mostre as novas seções e os novos campos.
slug: mover-um-contato-para-uma-nova-versao-do-modelo
section: modelos-e-personalizacao
last_updated: 2026-12-20
---

# Mover um contato para uma nova versão do modelo

Quando um modelo tem uma versão mais nova, os contatos que já estão nele continuam onde estão até que você os mova. Mova um contato quando quiser que a página dele mostre as novas seções e os novos campos, e deixe-o quando não quiser. @doc(templates.versions) explica por quê.

## Aplique a nova versão

Quando uma versão mais nova do modelo de um contato é publicada, a página dele diz **A versão 2 do modelo Amigos está pronta**, com o número e o nome do seu modelo, e a nota escrita quando ela foi publicada.

::::steps
:::step title="Leia o aviso"
Abra a página do contato. O aviso explica que nada muda até que você aplique a nova versão, e que tudo o que já foi escrito continua.

::screenshot{label="A página de Rachel Green com um aviso dizendo que a versão 2 do modelo Contato básico está pronta, e um botão Aplicar a versão 2" src="1-contacts.show.webp"}
:::

:::step title="Aplique-a"
Escolha **Aplicar a versão 2**.
:::
::::

O Monica diz **Rachel Green está agora na versão 2** e que nada do que foi escrito foi tocado. A página agora mostra as seções e os campos da versão 2.

Para deixar um contato na versão dele, não faça nada. O aviso continua até que você aplique a nova versão.

Cada contato muda por conta própria, na sua página. Para mover de uma só vez todos os contatos que ainda estão em uma versão mais antiga, use **Atualizar para a v2…** nas estatísticas da lista, como @doc(templates.change-many) explica.

## O que acontece com o que você escreveu

- **Antes da mudança**, o Monica tira uma cópia do contato, para que você possa voltar atrás.
- **As respostas a campos que a versão 2 ainda tem** continuam exatamente onde estão.
- **As respostas a campos que a versão 2 não tem mais** são postas de lado, não apagadas. Elas ficam esperando em **Respostas a perguntas que já não são feitas** e voltam sozinhas se uma versão posterior tiver o campo de novo. Os lembretes criados a partir de uma data assim param e recomeçam quando o campo volta.

## Volte a uma versão anterior

::::steps
:::step title="Abra o histórico de versões do contato"
Na página do contato, abra o menu ao lado de **Editar contato** e escolha **Histórico de versões**. Ele lista cada versão que o contato usou, marca a que está em uso como **Em curso** e diz por quanto tempo cada uma ficou em uso.
:::

:::step title="Reverta"
Na versão anterior, escolha **Reverter**. O Monica pergunta **Reverter para a versão 1?** e explica que as respostas em campos que essa versão não tem ficam ocultas, não excluídas.
:::

:::step title="Confirme"
Escolha **Reverter** para voltar, ou **Ficar na versão 2** para manter a atual.
:::
::::

Você só pode reverter para uma versão publicada, deste modelo ou de outro modelo que o contato usou antes e que ainda está ativado. A mudança fica registrada no histórico de versões, como qualquer outra.

Sob o histórico, uma linha diz quantos valores escritos em outras versões estão ocultos, com um link para **Respostas sem uso**.

## Próximos passos

- @doc(templates.change, "Altere o modelo") de novo.
- @doc(contacts.edit, "Altere o que você sabe") sobre o contato na nova versão dele.
