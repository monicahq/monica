---
id: customise.possession-transactions
title: Registre o que mudou de mãos
description: Registre cada vez que dinheiro ou propriedade mudou de mãos para um bem e veja como a aquisição dele é lida a partir delas.
slug: registre-o-que-mudou-de-maos
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Registre o que mudou de mãos

Uma transação é um momento em que dinheiro ou propriedade mudou de mãos para um dos seus @doc(customise.possessions, "bens"): o dia em que você o comprou, o frete que pagou, a herança que o trouxe até você, a venda que o levou embora.

Monica Geller comprou uma batedeira por $299 mais $24 de imposto, pagou $15 para enviá-la e depois pagou $40 por um conserto. Registrado como transações, a página do bem diz quando ela o obteve, quanto ele custou e quanto custou desde então.

Abra um bem e escolha **Transações** na lista das suas seções. O número ao lado diz quantas ele contém.

## Por que isso importa

A primeira compra, troca, presente recebido ou herança é a **aquisição** do bem. O alto da seção a lê de volta:

- **Aquisição**: o dia, e como e de quem.
- **Preço de aquisição**: o total dessa transação, na moeda dela.
- **Custos desde a aquisição**: as taxas, impostos, fretes e outros gastos feitos a partir desse dia, menos qualquer reembolso.

Nada é copiado para o próprio bem, então corrigir a transação corrige os três. A **Vista geral** do bem lê as linhas **Aquisição** e **Da parte de** a partir da mesma transação.

Os valores nunca são convertidos. Os custos em outra moeda que não a da aquisição ficam fora de **Custos desde a aquisição**, e a linha abaixo diz quantos ficaram de fora.

## Registre uma transação

::::steps
:::step title="Abra o formulário"
Em **Transações**, escolha **Adicionar uma transação**.

::screenshot{label="A página Transações do Anel de noivado, com o botão Adicionar uma transação e a compra na Tiffany listada" src="1-possessions.transactions.index.webp"}
:::

:::step title="Diga o que aconteceu"
Escolha um **Tipo**. Compra, venda, troca, presente recebido, presente dado e herança mudam quem é o dono; reembolso, taxa, imposto, frete e outro apenas movem dinheiro. O campo seguinte pede um nome correspondente, como **Vendedor** para uma compra.
:::

:::step title="Informe os valores"
Preencha o **Valor**, o **Imposto**, as **Taxas** e o **Frete** que você conhece e escolha a **Moeda** em que estão. A linha abaixo os soma enquanto você digita. Preencha **Total** apenas quando o total real for diferente dessa soma.
:::

:::step title="Salve-a"
Adicione uma data, um número de referência, um link onde ela possa ser conferida ou uma nota, se quiser, e escolha **Adicionar transação**.
:::
::::

Só o tipo é obrigatório, e uma moeda assim que você informa um valor. Uma herança lembrada sem data nem preço ainda vale a pena ser registrada: ela aparece como **Data desconhecida** e conta como a mais antiga.

## Leia a lista

A lista mostra a transação mais recente primeiro. **Mudanças de propriedade** mostra as compras, vendas, presentes, trocas e heranças; **Todas as transações** acrescenta as taxas, impostos, fretes e reembolsos. Cada transação mostra o total e como ele foi obtido, os seus quatro valores, a nota, a referência e o link, e quando foi adicionada e alterada pela última vez. A aquisição leva uma marca **Aquisição**.

## Guarde a fatura ou o recibo

Escolha um arquivo em **Fatura ou recibo** ao adicionar uma transação, ou em **Anexar uma fatura ou um recibo** em uma transação já registrada, e depois escolha **Anexar**. Cada documento mostra o nome, o tipo e o tamanho dele, e abre quando você o escolhe. Um documento conta no armazenamento da sua conta.

Para retirar um, escolha **Retirar** ao lado dele e confirme. Excluir uma transação remove os documentos dela junto.

## Corrija ou exclua uma

Escolha **Editar** em uma transação para abri-la no formulário, altere o que precisar e escolha **Salvar as alterações**.

:::warning
Excluir uma transação não pode ser desfeito. Quando ela era a aquisição, a próxima compra, troca, presente recebido ou herança mais antiga toma o lugar dela, e o aviso a nomeia antes de você confirmar.
:::

Escolha **Excluir**, leia o aviso e escolha **Excluir** de novo, ou **Manter** para deixá-la como estava. Excluir um bem exclui as transações dele junto. Um @doc(customise.possession-provenance, "evento de procedência") vinculado a uma transação excluída permanece, sem o vínculo.

## Bens registrados antes das transações

Um bem registrado antes como comprado, presente, herdado ou feito agora tem uma transação dizendo isso, na data que ele tinha, com o nome da pessoa de quem veio. Ela não tem valores, porque nenhum foi registrado: edite-a para adicionar o preço.

## Pela API ou por um assistente

As transações também podem ser listadas, registradas, alteradas e excluídas, e os documentos delas anexados e retirados, pela [referência da API](/docs/api) e por um assistente conectado, como explica o [guia do MCP](/docs/mcp).
