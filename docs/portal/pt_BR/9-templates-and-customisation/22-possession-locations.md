---
id: customise.possession-locations
title: Registre onde um bem fica guardado
description: Registre onde um bem fica guardado agora, mude-o para outro lugar e acompanhe todos os lugares por onde ele passou.
slug: registre-onde-um-bem-fica-guardado
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Registre onde um bem fica guardado

As coisas mudam de lugar. Um relógio vai ao joalheiro por uma semana, um quadro sai do corredor para o escritório, uma caixa de cartas vai para um depósito enquanto você está fora. A seção **Locais** de um dos seus @doc(customise.possessions, "bens") responde a duas perguntas: onde ele está agora e onde ele já esteve?

A mesa de pebolim de Chandler e Joey ficou na sala deles a partir de 1996, foi para o depósito em 2004, quando eles se mudaram, e voltou para a nova casa de Joey em 2005. São três estadias: uma na sala, uma no depósito e uma na casa de Joey, que é onde a mesa está agora.

Abra um bem e escolha **Locais** na lista das suas seções. O número ao lado diz quantas estadias ele tem.

## Estadias e locais

Uma estadia é um lugar e os dias que o bem passou ali. O lugar é um dos seus @doc(customise.locations, "locais"), definido uma vez nas configurações e compartilhado por todos os bens. **Gerenciar locais**, no alto da seção, os abre.

A estadia sem dia de saída é a estadia aberta: onde o bem está agora. Um bem tem no máximo uma. É também o local mostrado em **Todos os bens** e na página do bem, então os dois nunca discordam.

## Leia onde ele está e onde esteve

Quando o bem tem uma estadia aberta, **Guardado agora em** mostra o local com os lugares ao redor, como `Central Perk › Back room`, e o endereço do lugar mais próximo que tiver um. Abaixo, **Desde** dá o dia em que ele chegou, **Tempo lá** há quanto tempo ele está ali e **Por que está lá** o motivo que você deu.

Quando nenhuma estadia está aberta, a seção diz que o bem não está guardado em lugar nenhum agora.

**Todas as estadias** vêm em seguida, da mais recente à mais antiga, com quantas estadias há e em quantos locais. Cada estadia mostra o local, o período, quanto durou, o motivo e a nota. A aberta diz **Aqui agora**. Quando nada foi registrado entre duas estadias, uma linha entre elas diz por quanto tempo.

## Mude-o para outro lugar

Mudar um bem de lugar fecha a estadia onde ele está agora e abre a seguinte, no mesmo dia.

::::steps
:::step title="Abra o formulário"
Em **Locais**, escolha **Mudar para outro lugar**.

::screenshot{label="A página Locais do Anel de noivado, com o botão Mudar para outro lugar e a estadia dele no Quarto da Casa" src="1-possessions.locationStays.index.webp"}
:::

:::step title="Escolha para onde ele vai"
Escolha um local em **Mover para**. Cada um é mostrado com os lugares dentro dos quais está, então duas prateleiras com o mesmo nome se distinguem.
:::

:::step title="Diga quando e por quê"
**Mudado em** começa em hoje; altere-o se a mudança aconteceu antes. Adicione um **Motivo** e uma **Nota**, se valer a pena lembrá-los. Uma linha abaixo do formulário diz qual estadia fecha e qual abre.
:::

:::step title="Salve a mudança"
Escolha **Mudá-lo**.
:::
::::

Uma mudança é recusada quando o bem já está nesse local e quando o dia dela é anterior ao dia em que a estadia aberta começou. Nesse segundo caso, corrija a estadia aberta.

Escolher um local ao @doc(customise.possessions, "adicionar um bem") abre a primeira estadia dele, no dia em que você o adiciona. Alterar o local no formulário de edição do bem é uma mudança datada desse dia, e limpá-lo fecha a estadia aberta nesse dia.

## Corrija uma estadia

A memória nem sempre acerta. Escolha **Corrigir** em uma estadia para alterar o local, o dia em que chegou, o dia em que saiu, o motivo ou a nota. Deixe **Chegada** vazio quando você não souber o dia.

Corrigir uma estadia altera só essa estadia. As estadias antes e depois dela mantêm as suas datas, então corrija-as também se elas mudaram. Uma estadia passada sempre mantém um dia de saída. A aberta não tem: mude o bem de lugar para fechá-la.

## Exclua uma estadia

Escolha **Excluir** em uma estadia registrada por engano. O período dela passa então a aparecer como sem registro, e o próprio local continua nos seus locais. Excluir a estadia aberta deixa o bem sem local atual até você mudá-lo de lugar.

:::warning
Excluir uma estadia não pode ser desfeito.
:::

Escolha **Excluir** de novo para confirmar, ou **Manter** para deixá-la como estava. Excluir um bem exclui as estadias dele junto.

## Um local com histórico não pode ser excluído

Um local ao qual qualquer estadia se refere, a atual ou uma passada, não pode ser excluído dos seus locais, para que o histórico dos seus bens nunca se perca por acidente. As configurações dizem quantas estadias estão ali. Corrija ou exclua essas estadias primeiro.

## Pela API ou por um assistente

As estadias também podem ser listadas, mudadas, corrigidas e excluídas pela [referência da API](/docs/api) e por um assistente conectado, como explica o [guia do MCP](/docs/mcp).
