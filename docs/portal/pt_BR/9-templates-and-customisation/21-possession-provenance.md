---
id: customise.possession-provenance
title: Registre de onde um bem vem
description: Registre onde um bem foi feito, quem o teve ou o guardou e o que o comprova, na ordem em que aconteceu.
slug: registre-de-onde-um-bem-vem
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Registre de onde um bem vem

A procedência de um dos seus @doc(customise.possessions, "bens") é a história dele: onde foi feito, quem o teve, quem o guardou por um tempo e o que o comprova. Cada momento dessa história é um evento, e os eventos são lidos na ordem em que aconteceram.

Monica Geller guarda o anel da avó. Ele foi feito em Nova York por volta de 1940, a avó o deixou para a mãe dela em 1985, e a mãe o deu a ela para o casamento em 2001. Um joalheiro o certificou em 2026. São quatro eventos: uma origem, uma herança, um presente e uma autenticação.

Abra um bem e escolha **Procedência** na lista das suas seções. O número ao lado diz quantos eventos ele contém.

## O que cabe aqui e o que não cabe

A procedência registra quem teve o bem e como isso é sabido. Ela não guarda dinheiro. Quando um momento custou algo, como uma compra, registre o preço como uma @doc(customise.possession-transactions, "transação") e vincule o evento a ela. O evento então mostra o total da transação, e um preço nunca é digitado duas vezes.

Use um evento para qualquer coisa que conte a história: a origem, uma compra, um presente, uma herança, uma venda, uma temporada com outra pessoa, uma perda e uma recuperação, um certificado, uma exposição, uma menção em um catálogo.

## Leia a história

O alto da seção resume os eventos:

- **Origem**: onde o bem foi feito, lido do evento de origem dele, com a data e se está verificado.
- **Cadeia de propriedade**: quantos donos são conhecidos, nomeados em ordem. Eles vêm do campo **Para** dos eventos de propriedade.
- **Verificado**: quantos eventos são sustentados por um registro e quantos se apoiam só na memória.

Os eventos vêm em seguida, do mais antigo ao mais recente. Um evento de data desconhecida vem por último. Cada um mostra a data, o tipo, se está verificado, o título, de quem passou para quem e onde, e a descrição, a referência e o link da fonte, quando houver. Um evento vinculado também mostra a transação e quanto ela custou; escolha-a para abrir **Transações**.

Escolha **Todos os eventos**, **Propriedade**, **Custódia** ou **Autenticidade** acima da lista para ver um tipo de cada vez.

## Adicione um evento

::::steps
:::step title="Abra o formulário"
Em **Procedência**, escolha **Adicionar um evento**.

::screenshot{label="A página Procedência do Anel de noivado, com o botão Adicionar um evento e três eventos listados" src="1-possessions.provenance.index.webp"}
:::

:::step title="Diga o que aconteceu"
Escolha um **Tipo** e, se quiser, dê um **Título** a ele. Se ficar vazio, o evento recebe o nome do tipo.
:::

:::step title="Diga quando, com a precisão que você sabe"
Escolha uma **Precisão da data**: uma data exata, um mês e ano, um ano, por volta de um ano ou desconhecida. O campo de data muda para combinar, e um evento por volta de um ano aparece como “Por volta de 1940”.

::screenshot{label="O formulário de evento de procedência, preenchido com a origem do anel de noivado, feito à mão em Nova York por volta do ano 2000" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Diga quem e onde"
Preencha **Da parte de**, **Para** e **Localização**, uma descrição do que aconteceu e de como se sabe, um número de referência e um link da fonte.
:::

:::step title="Vincule-o e salve-o"
Escolha uma **Transação vinculada** quando o momento custou algo, marque **Este evento foi verificado** quando um documento, um registro ou um especialista o confirma e escolha **Adicionar evento**.
:::
::::

Só o tipo e a precisão da data são obrigatórios. A memória da família sozinha continua sem verificação: marque a caixa quando um registro a sustentar.

## Altere ou exclua um evento

Escolha **Editar** em um evento para corrigi-lo. Ele passa para o novo lugar na lista quando a data muda.

Escolha **Excluir** para remover um evento registrado por engano. A transação à qual ele está vinculado permanece em **Transações**.

:::warning
Excluir um evento não pode ser desfeito.
:::

Escolha **Excluir** de novo para confirmar, ou **Manter** para deixá-lo como estava. Excluir uma transação mantém os eventos vinculados a ela, sem o vínculo. Excluir um bem exclui os eventos dele junto.

## Pela API ou por um assistente

Os eventos também podem ser listados, registrados, alterados e excluídos pela [referência da API](/docs/api) e por um assistente conectado, como explica o [guia do MCP](/docs/mcp).
