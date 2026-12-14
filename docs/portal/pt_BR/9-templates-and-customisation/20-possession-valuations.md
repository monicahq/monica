---
id: customise.possession-valuations
title: Registre quanto um bem vale
description: Registre estimativas de quanto um bem vale, cada uma na sua data, e veja como o valor dele variou ao longo dos anos.
slug: registre-quanto-um-bem-vale
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Registre quanto um bem vale

Uma avaliação diz quanto um dos seus @doc(customise.possessions, "bens") valia em um determinado dia e de onde esse valor vem: a sua própria estimativa, uma perícia, uma declaração de seguro, o resultado de um leilão, um anúncio comparável ou uma oferta que você recebeu. A avaliação mais recente por data é quanto o bem vale agora.

Monica Geller estimou o anel da avó em $1.500 em 2019, a partir de anúncios de anéis parecidos. Em março de 2026, um joalheiro o avaliou em $2.100. Ela registra as duas, e a perícia passa a ser o valor atual do anel.

Abra um bem e escolha **Avaliações** na lista das suas seções. O número ao lado diz quantas avaliações ele contém.

## Por que as avaliações nunca são editadas

Cada avaliação é guardada exatamente como você a registrou, então a lista mostra como o valor variou ao longo dos anos. Para corrigir um valor, registre uma nova avaliação em vez de alterar a antiga. Uma avaliação datada antes da atual vai para o histórico, e o valor atual continua onde está.

Use uma avaliação sempre que alguém atribuir um valor ao bem. O **Valor declarado** que você informa ao adicionar um bem é quanto custaria substituí-lo; depois que o bem tem uma avaliação, ela toma o lugar dele em todo lugar em que um valor atual é mostrado.

## Leia quanto ele vale

O alto da seção lê o valor de volta:

- **Valor atual**: o valor da avaliação mais recente, com o tipo e a data dela.
- **Variação em relação à anterior**: quanto ele subiu ou desceu desde a avaliação anterior.
- **Segurado por**: o que o @doc(customise.possession-insurance, "registro de seguro") ativo dele cobre. Quando é menos que o valor atual, diz por quanto.

Dois valores só são comparados quando estão na mesma moeda. Nada é convertido.

A **Vista geral** do bem mostra o mesmo valor atual, de onde ele vem e como variou, com um link para registrar um novo. A seção **Seguro** também compara o valor segurado com ele.

## Registre uma avaliação

::::steps
:::step title="Abra o formulário"
Em **Avaliações**, escolha **Registrar uma avaliação**. Você também pode escolher **Registrar uma avaliação** no menu ao lado de **Editar**, no alto do bem.

::screenshot{label="A página Avaliações do Anel de noivado, com o botão Registrar uma avaliação e o histórico de três avaliações" src="1-possessions.valuations.index.webp"}
:::

:::step title="Diga de onde vem o valor"
Escolha um **Tipo**, a **Data** a que o valor se aplica e uma **Confiança**, se você sabe quão seguro ele é: certo, provável ou incerto.
:::

:::step title="Informe o valor"
Preencha o **Valor** e a **Moeda** dele. Uma linha abaixo diz o que a avaliação muda: se ela passa a ser o valor atual e por quanto o move.
:::

:::step title="Salve-a"
Adicione quem deu o valor, como, um número de referência, um link onde ele possa ser conferido, uma nota ou um certificado ou anúncio, se quiser, e escolha **Adicionar avaliação**.
:::
::::

O tipo, a data, o valor e a moeda dele são obrigatórios.

## Leia o histórico

As avaliações são listadas com a mais recente primeiro, e a que dá o valor atual é marcada com **Valor atual**. Cada uma mostra o tipo, a data, quem a deu, o valor e como ele variou em relação ao anterior, depois a confiança, o método, a referência, o link da fonte, a nota e os documentos anexados a ela.

## Exclua uma

Exclua uma avaliação apenas quando ela foi registrada por engano, como uma digitada duas vezes. Escolha **Excluir**, e o aviso diz no que o valor atual se torna quando ela sair.

:::warning
Excluir uma avaliação não pode ser desfeito, e os documentos anexados a ela vão junto.
:::

Escolha **Excluir** de novo para confirmar, ou **Manter** para deixá-la como estava. Excluir um bem exclui as avaliações dele junto.

## Pela API ou por um assistente

As avaliações também podem ser listadas, registradas e excluídas pela [referência da API](/docs/api) e por um assistente conectado, como explica o [guia do MCP](/docs/mcp).
