---
id: customise.possession-provenance
title: Registar de onde vem um bem
description: Registe onde um bem foi feito, quem o teve ou guardou e o que o comprova, pela ordem em que aconteceu.
slug: proveniencia-de-bem
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Registar de onde vem um bem

A proveniência de um dos seus @doc(customise.possessions, "bens") é a sua história: onde foi feito, quem foi o seu dono, quem o guardou durante algum tempo e o que o comprova. Cada momento dessa história é um evento, e os eventos leem-se pela ordem em que aconteceram.

Monica Geller guarda o anel da avó. Foi feito em Nova Iorque por volta de 1940, a avó deixou-o à mãe em 1985, e a mãe deu-lho para o casamento em 2001. Um joalheiro certificou-o em 2026. São quatro eventos: uma origem, uma herança, uma oferta e uma autenticação.

Abra um bem e escolha **Proveniência** na lista das suas secções. O número ao lado indica quantos eventos contém.

## O que cabe aqui e o que não cabe

A proveniência regista quem teve o bem e como isso se sabe. Não contém dinheiro. Quando um momento custou algo, como uma compra, registe o preço como uma @doc(customise.possession-transactions, "transação") e associe o evento a ela. O evento mostra então o total da transação, e um preço nunca é escrito duas vezes.

Use um evento para tudo o que conta a história: a origem, uma compra, uma oferta, uma herança, uma venda, uma estadia com outra pessoa, uma perda e uma recuperação, um certificado, uma exposição, uma menção num catálogo.

## Ler a história

O topo da secção resume os eventos:

- **Origem**: onde o bem foi feito, lido do seu evento de origem, com a sua data e se está verificado.
- **Cadeia de propriedade**: quantos donos se conhecem, nomeados por ordem. Vêm do **Para** dos eventos de propriedade.
- **Verificado**: quantos eventos são sustentados por um registo e quantos assentam apenas na memória.

Os eventos seguem-se, do mais antigo para o mais recente. Um evento de data desconhecida vem em último. Cada um indica a sua data, o seu tipo, se está verificado, o seu título, de quem passou para quem e onde e, quando existem, a sua descrição, referência e ligação de origem. Um evento associado mostra também a sua transação e o que custou; escolha-a para abrir **Transações**.

Escolha **Todos os eventos**, **Propriedade**, **Custódia** ou **Autenticidade** por cima da lista para ver um género de cada vez.

## Adicionar um evento

::::steps
:::step title="Abrir o formulário"
Em **Proveniência**, escolha **Adicionar um evento**.

::screenshot{label="A página Proveniência do anel de noivado, com o botão Adicionar um evento e três eventos listados" src="1-possessions.provenance.index.webp"}
:::

:::step title="Dizer o que aconteceu"
Escolha um **Tipo** e, se quiser, dê-lhe um **Título**. Se ficar vazio, o evento toma o nome do seu tipo.
:::

:::step title="Dizer quando, com a precisão que souber"
Escolha uma **Precisão da data**: uma data exata, um mês e ano, um ano, por volta de um ano, ou desconhecida. O campo da data muda para corresponder, e um evento por volta de um ano lê-se «Cerca de 1940».

::screenshot{label="O formulário do evento de proveniência, preenchido com a origem do anel de noivado, feito à mão em Nova Iorque por volta do ano 2000" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Dizer quem e onde"
Preencha **Da parte de**, **Para** e **Localização**, uma descrição do que aconteceu e de como se sabe, um número de referência e uma ligação de origem.
:::

:::step title="Associá-lo e guardá-lo"
Escolha uma **Transação associada** quando o momento custou algo, assinale **Este evento foi verificado** quando um documento, um registo ou um perito o confirma e escolha depois **Adicionar evento**.
:::
::::

Só o tipo e a precisão da data são obrigatórios. A memória da família, por si só, continua por verificar: assinale a caixa quando um registo a sustentar.

## Alterar ou eliminar um evento

Escolha **Editar** num evento para o corrigir. Ele passa para o seu novo lugar na lista quando a sua data muda.

Escolha **Eliminar** para remover um evento registado por engano. A transação a que está associado permanece em **Transações**.

:::warning
Eliminar um evento não pode ser anulado.
:::

Escolha **Eliminar** de novo para confirmar, ou **Manter** para o deixar como estava. Eliminar uma transação mantém os eventos associados a ela, sem a associação. Eliminar um bem elimina com ele os seus eventos.

## Pela API ou por um assistente

Os eventos também se podem listar, registar, alterar e eliminar através da [referência da API](/docs/api) e por um assistente ligado, como explica o [guia do MCP](/docs/mcp).
