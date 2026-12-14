---
id: customise.possession-valuations
title: Registar quanto vale um bem
description: Registe estimativas de quanto vale um bem, cada uma na sua data, e veja como o seu valor variou ao longo dos anos.
slug: avaliacoes-de-bem
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Registar quanto vale um bem

Uma avaliação diz quanto valia um dos seus @doc(customise.possessions, "bens") num determinado dia, e de onde vem esse valor: a sua própria estimativa, uma peritagem, uma declaração de seguro, o resultado de um leilão, um anúncio comparável ou uma oferta que recebeu. A avaliação mais recente por data é quanto o bem vale agora.

Monica Geller estimou o anel da avó em 1500 $ em 2019, a partir de anúncios de anéis semelhantes. Em março de 2026, um joalheiro avaliou-o em 2100 $. Ela regista ambas, e a peritagem passa a ser o valor atual do anel.

Abra um bem e escolha **Avaliações** na lista das suas secções. O número ao lado indica quantas avaliações contém.

## Porque é que as avaliações nunca se editam

Cada avaliação é guardada exatamente como a registou, por isso a lista mostra como o valor variou ao longo dos anos. Para corrigir um valor, registe uma nova avaliação em vez de alterar a antiga. Uma avaliação com data anterior à atual vai para o histórico, e o valor atual mantém-se onde está.

Use uma avaliação sempre que alguém puser um valor no bem. O **Valor declarado** que indica ao adicionar um bem é quanto custaria substituí-lo; quando o bem passa a ter uma avaliação, esta ocupa o seu lugar em todo o lado onde se mostra um valor atual.

## Ler quanto vale

O topo da secção mostra o valor:

- **Valor atual**: o montante da avaliação mais recente, com o seu tipo e data.
- **Variação em relação à anterior**: quanto subiu ou desceu desde a avaliação anterior.
- **Segurado por**: o que cobre o seu @doc(customise.possession-insurance, "registo de seguro") ativo. Quando é menos do que o valor atual, indica por quanto.

Dois montantes só são comparados quando estão na mesma moeda. Nada é alguma vez convertido.

A **Vista geral** do bem mostra o mesmo valor atual, de onde vem e como variou, com uma ligação para registar um novo. A secção **Seguro** também compara com ele o valor seguro.

## Registar uma avaliação

::::steps
:::step title="Abrir o formulário"
Em **Avaliações**, escolha **Registar uma avaliação**. Também pode escolher **Registar uma avaliação** no menu ao lado de **Editar**, no topo do bem.

::screenshot{label="A página Avaliações do anel de noivado, com o botão Registar uma avaliação e o seu histórico de três avaliações" src="1-possessions.valuations.index.webp"}
:::

:::step title="Dizer de onde vem o valor"
Escolha um **Tipo**, a **Data** a que o valor se aplica e uma **Confiança** se souber quão seguro é: certo, provável ou incerto.
:::

:::step title="Introduzir o montante"
Preencha o **Montante** e a sua **Moeda**. Uma linha por baixo indica o que a avaliação altera: se passa a ser o valor atual e quanto o faz variar.
:::

:::step title="Guardá-la"
Se quiser, acrescente quem deu o valor, como, um número de referência, uma ligação onde possa ser verificado, uma nota, ou um certificado ou anúncio e escolha depois **Adicionar avaliação**.
:::
::::

O tipo, a data, o montante e a sua moeda são obrigatórios.

## Ler o histórico

As avaliações são listadas com a mais recente primeiro, e a que dá o valor atual está marcada **Valor atual**. Cada uma indica o seu tipo, a sua data, quem a deu, o seu montante e como variou em relação à anterior e, depois, a sua confiança, o seu método, a sua referência, a sua ligação de origem, a sua nota e os documentos anexados.

## Eliminar uma

Elimine uma avaliação apenas quando foi registada por engano, como uma introduzida duas vezes. Escolha **Eliminar**, e o aviso diz em que se torna o valor atual quando ela desaparecer.

:::warning
Eliminar uma avaliação não pode ser anulado, e os documentos anexados a ela vão com ela.
:::

Escolha **Eliminar** de novo para confirmar, ou **Manter** para a deixar como estava. Eliminar um bem elimina com ele as suas avaliações.

## Pela API ou por um assistente

As avaliações também se podem listar, registar e eliminar através da [referência da API](/docs/api) e por um assistente ligado, como explica o [guia do MCP](/docs/mcp).
