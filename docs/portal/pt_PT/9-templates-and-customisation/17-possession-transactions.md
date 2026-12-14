---
id: customise.possession-transactions
title: Registar o que mudou de mãos
description: Registe cada vez que dinheiro ou propriedade mudou de mãos para um bem e veja como a sua aquisição é lida a partir daí.
slug: transacoes-de-bem
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Registar o que mudou de mãos

Uma transação é um momento em que dinheiro ou propriedade mudou de mãos para um dos seus @doc(customise.possessions, "bens"): o dia em que o comprou, o envio que pagou, a herança que o trouxe até si, a venda que o levou.

Monica Geller comprou uma batedeira por 299 $ mais 24 $ de imposto, pagou 15 $ para a mandar entregar e, mais tarde, pagou 40 $ de reparação. Com estas transações registadas, a página do bem diz-lhe quando o obteve, quanto lhe custou e quanto custou desde então.

Abra um bem e escolha **Transações** na lista das suas secções. O número ao lado indica quantas contém.

## Porque é importante

A primeira compra, troca, oferta recebida ou herança é a **aquisição** do bem. O topo da secção mostra-a:

- **Aquisição**: o dia, e como e de quem.
- **Preço de aquisição**: o total dessa transação, na sua moeda.
- **Custos desde a aquisição**: as taxas, os impostos, o envio e outro dinheiro gasto desde esse dia, menos qualquer reembolso.

Nada é copiado para o próprio bem, por isso corrigir a transação corrige os três. A **Vista geral** do bem lê as suas linhas **Aquisição** e **Da parte de** a partir da mesma transação.

Os montantes nunca são convertidos. Os custos numa moeda diferente da da aquisição ficam de fora de **Custos desde a aquisição**, e a linha por baixo indica quantos ficaram de fora.

## Registar uma transação

::::steps
:::step title="Abrir o formulário"
Em **Transações**, escolha **Adicionar uma transação**.

::screenshot{label="A página Transações do anel de noivado, com o botão Adicionar uma transação e a compra na Tiffany listada" src="1-possessions.transactions.index.webp"}
:::

:::step title="Dizer o que aconteceu"
Escolha um **Tipo**. Compra, venda, troca, oferta recebida, oferta feita e herança mudam quem é o dono; reembolso, taxa, imposto, envio e outro apenas movem dinheiro. O campo seguinte pede um nome a condizer, como **Vendedor** numa compra.
:::

:::step title="Introduzir os valores"
Preencha o **Montante**, o **Imposto**, as **Taxas** e o **Envio** que conhecer e escolha a **Moeda** em que estão. A linha abaixo soma-os à medida que escreve. Preencha o **Total** apenas quando o total real for diferente dessa soma.
:::

:::step title="Guardá-la"
Se quiser, acrescente uma data, um número de referência, uma ligação onde possa ser verificada ou uma nota e escolha depois **Adicionar transação**.
:::
::::

Só o tipo é obrigatório, e uma moeda assim que introduzir um valor. Vale a pena registar uma herança de que se lembra sem data ou preço: aparece como **Data desconhecida** e conta como a mais antiga.

## Ler a lista

A lista mostra primeiro a transação mais recente. **Mudanças de propriedade** mostra as compras, vendas, ofertas, trocas e heranças; **Todas as transações** acrescenta as taxas, os impostos, o envio e os reembolsos. Cada transação indica o seu total e como se chegou a ele, os seus quatro valores, a sua nota, a sua referência e ligação, e quando foi adicionada e alterada pela última vez. A aquisição leva uma marca **Aquisição**.

## Guardar a fatura ou o recibo

Escolha um ficheiro em **Factura ou recibo** enquanto adiciona uma transação, ou em **Anexar uma factura ou um recibo** numa transação já registada e escolha depois **Anexar**. Cada documento indica o seu nome, o seu tipo e o seu tamanho, e abre quando o escolhe. Um documento conta para o armazenamento da sua conta.

Para retirar um, escolha **Retirar** ao lado dele e confirme. Eliminar uma transação elimina com ela os seus documentos.

## Corrigir ou eliminar uma

Escolha **Editar** numa transação para a abrir no formulário, altere o que precisar e escolha **Guardar as alterações**.

:::warning
Eliminar uma transação não pode ser anulado. Quando era a aquisição, a compra, troca, oferta recebida ou herança mais antiga a seguir ocupa o seu lugar, e o aviso nomeia-a antes de confirmar.
:::

Escolha **Eliminar**, leia o aviso e escolha **Eliminar** de novo, ou **Manter** para a deixar como estava. Eliminar um bem elimina com ele as suas transações. Um @doc(customise.possession-provenance, "evento de proveniência") associado a uma transação eliminada mantém-se, sem a associação.

## Bens registados antes das transações

Um bem registado anteriormente como comprado, oferecido, herdado ou feito por si tem agora uma transação que o diz, na data que tinha, com o nome da pessoa de quem veio. Não tem valores, já que nenhum foi registado: edite-a para acrescentar o preço.

## Pela API ou por um assistente

As transações também se podem listar, registar, alterar e eliminar, e os seus documentos anexar e retirar, através da [referência da API](/docs/api) e por um assistente ligado, como explica o [guia do MCP](/docs/mcp).
