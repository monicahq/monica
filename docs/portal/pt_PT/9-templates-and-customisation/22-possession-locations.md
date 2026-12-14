---
id: customise.possession-locations
title: Registar onde um bem está guardado
description: Registe onde um bem está guardado agora, mude-o de local e acompanhe todos os locais por onde passou.
slug: locais-de-bem
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Registar onde um bem está guardado

As coisas mudam de local. Um relógio vai ao joalheiro durante uma semana, um quadro sai do corredor para o escritório, uma caixa de cartas vai para um arrumo enquanto está fora. A secção **Locais** de um dos seus @doc(customise.possessions, "bens") responde a duas perguntas: onde está agora e onde esteve?

A mesa de matraquilhos de Chandler e Joey esteve na sala deles desde 1996, foi para o arrumo em 2004 quando se mudaram e voltou para a nova casa de Joey em 2005. São três estadias: uma na sala, uma no arrumo e uma em casa de Joey, que é onde a mesa está agora.

Abra um bem e escolha **Locais** na lista das suas secções. O número ao lado indica quantas estadias tem.

## Estadias e locais

Uma estadia é um local e os dias que o bem passou lá. O local é um dos seus @doc(customise.locations, "locais"), definido uma vez nas definições e partilhado por todos os bens. **Gerir locais**, no topo da secção, abre-os.

A estadia sem dia de saída é a estadia em aberto: onde o bem está agora. Um bem tem no máximo uma. É também o local mostrado em **Todos os bens** e na página do bem, por isso os dois nunca discordam.

## Ler onde está e onde esteve

Quando o bem tem uma estadia em aberto, **Guardado agora em** mostra o local com os locais à sua volta, como `Central Perk › Sala dos fundos`, e a morada do local mais próximo que tenha uma. Por baixo, **Desde** indica o dia em que chegou, **Tempo lá** há quanto tempo está lá e **Porque está lá** o motivo que indicou.

Quando nenhuma estadia está em aberto, a secção diz que o bem não está guardado em lado nenhum neste momento.

**Todas as estadias** seguem-se, a mais recente primeiro, com quantas estadias há e em quantos locais. Cada estadia indica o seu local, o seu período, quanto durou, o seu motivo e a sua nota. A que está em aberto diz **Aqui agora**. Quando nada foi registado entre duas estadias, uma linha entre elas indica durante quanto tempo.

## Mudá-lo de local

Mudar um bem fecha a estadia onde ele está agora e abre a seguinte, no mesmo dia.

::::steps
:::step title="Abrir o formulário"
Em **Locais**, escolha **Mudar para outro sítio**.

::screenshot{label="A página Locais do anel de noivado, com o botão Mudar para outro sítio e a sua estadia no Quarto da Casa" src="1-possessions.locationStays.index.webp"}
:::

:::step title="Escolher para onde vai"
Escolha um local em **Mover para**. Cada um aparece com os locais dentro dos quais se encontra, para que duas prateleiras com o mesmo nome se distingam.
:::

:::step title="Dizer quando e porquê"
**Mudado em** começa com a data de hoje; altere-o se a mudança aconteceu mais cedo. Acrescente um **Motivo** e uma **Nota** se valer a pena recordá-los. Uma linha por baixo do formulário diz que estadia fecha e qual abre.
:::

:::step title="Guardar a mudança"
Escolha **Mudá-lo**.
:::
::::

Uma mudança é recusada quando o bem já está nesse local, e quando o seu dia é anterior ao dia em que a estadia em aberto começou. Neste segundo caso, corrija antes a estadia em aberto.

Escolher um local quando @doc(customise.possessions, "adiciona um bem") abre a sua primeira estadia, no dia em que o adiciona. Alterar o local no formulário de edição do bem é uma mudança datada desse dia, e limpá-lo fecha nesse dia a estadia em aberto.

## Corrigir uma estadia

A memória nem sempre acerta. Escolha **Corrigir** numa estadia para alterar o seu local, o dia em que chegou, o dia em que saiu, o seu motivo ou a sua nota. Deixe **Chegada** vazio quando não souber o dia.

Corrigir uma estadia altera apenas essa estadia. As estadias anteriores e seguintes mantêm as suas datas, por isso corrija-as também se mudaram. Uma estadia passada tem sempre um dia de saída. A estadia em aberto não tem: mude o bem para a fechar.

## Eliminar uma estadia

Escolha **Eliminar** numa estadia registada por engano. O seu período aparece então como não registado, e o próprio local permanece nos seus locais. Eliminar a estadia em aberto deixa o bem sem local atual até o mudar.

:::warning
Eliminar uma estadia não pode ser anulado.
:::

Escolha **Eliminar** de novo para confirmar, ou **Manter** para a deixar como estava. Eliminar um bem elimina com ele as suas estadias.

## Um local com histórico não pode ser eliminado

Um local a que qualquer estadia se refira, a atual ou uma passada, não pode ser eliminado dos seus locais, para que o histórico dos seus bens nunca se perca por acidente. As definições indicam quantas estadias lá estão. Corrija ou elimine primeiro essas estadias.

## Pela API ou por um assistente

As estadias também se podem listar, mudar, corrigir e eliminar através da [referência da API](/docs/api) e por um assistente ligado, como explica o [guia do MCP](/docs/mcp).
