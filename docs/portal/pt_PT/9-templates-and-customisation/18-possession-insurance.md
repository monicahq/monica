---
id: customise.possession-insurance
title: Registar como um bem está segurado
description: Registe quem segura um bem, por quanto e até quando, um registo por período de apólice.
slug: seguro-de-bem
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Registar como um bem está segurado

Um registo de seguro diz quem segura um dos seus @doc(customise.possessions, "bens"), por quanto e até quando. Cada registo cobre um período de apólice, por isso a lista de registos é o histórico de como o bem foi coberto.

Monica Geller segura o anel da avó com o seguro da casa por 1900 $, listado individualmente, até 1 de janeiro de 2027. Quando a apólice se renova com um novo valor, acrescenta um novo registo e marca o antigo como expirado.

Abra um bem e escolha **Seguro** na lista das suas secções, logo por baixo de **Transações**. O número ao lado indica quantos registos contém.

## Porque é importante

O topo da secção resume a cobertura:

- **Segurado de momento**: o valor seguro do registo ativo, a seguradora e se o bem está listado individualmente ou entre o recheio geral da casa.
- **Valor estimado atual**: a última @doc(customise.possession-valuations, "avaliação") do bem, ou o seu valor declarado enquanto não tiver nenhuma, e como se compara com o valor seguro.
- **Próxima renovação**: o dia em que o registo ativo termina ou se renova, e a que distância está.

Quando o bem está segurado por menos do que esse valor, um aviso indica por quanto e sugere pedir à seguradora que atualize o valor seguro antes da renovação. Os dois valores só são comparados quando estão na mesma moeda. Nada é alguma vez convertido.

A **Vista geral** do bem lê a sua linha **Segurado** a partir do mesmo registo.

## Adicionar um registo

::::steps
:::step title="Abrir o formulário"
Em **Seguro**, escolha **Acrescentar um registo de seguro**.

::screenshot{label="A página Seguro do anel de noivado, com o botão Acrescentar um registo de seguro e a apólice da Chubb listada" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Indicar a seguradora e o estado"
Escreva a **Seguradora** e escolha um **Estado**: ativo, pendente, expirado ou cancelado. O estado é o que escolher; não muda por si quando a data de fim passa.
:::

:::step title="Introduzir o valor e as datas"
Preencha o **Valor seguro** e a sua **Moeda**, e a **Franquia** se houver. Acrescente o dia em que o período **Começa** e o dia em que **Termina ou renova**, ou deixe o fim vazio para uma apólice sem data de fim.

::screenshot{label="O formulário do registo de seguro, preenchido com a apólice da Chubb do anel de noivado, o seu valor seguro, a moeda, a franquia e a data de início" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Guardá-lo"
Assinale **Listado individualmente na apólice** quando a apólice nomeia este bem. Se quiser, acrescente um número de apólice, o que cobre, a quem ligar na seguradora ou uma nota e escolha depois **Acrescentar registo**.
:::
::::

A seguradora, o estado e o valor seguro com a sua moeda são obrigatórios.

## Ler a lista

Os registos ativos vêm primeiro, depois os pendentes, os expirados e os cancelados, com o início mais recente primeiro dentro de cada estado. Cada registo indica a sua seguradora e o seu estado, o que cobre, o seu valor seguro, o seu número de apólice, o seu período, a sua franquia, se está listado individualmente, a quem ligar, a sua nota e quando foi adicionado e alterado pela última vez.

## Corrigir ou eliminar um

Quando uma apólice se renova com um novo valor seguro, ou muda de seguradora, acrescente um novo registo em vez de editar o antigo. Escolha **Editar** para corrigir um erro num registo, altere o que precisar e escolha **Guardar as alterações**. Os outros registos não são tocados.

:::warning
Eliminar um registo não pode ser anulado, e o histórico da cobertura perde esse período de apólice.
:::

Escolha **Eliminar**, leia o aviso e escolha **Eliminar** de novo, ou **Manter** para o deixar como estava. Eliminar um bem elimina com ele os seus registos de seguro.

## Pela API ou por um assistente

Os registos de seguro também se podem listar, adicionar, alterar e eliminar através da [referência da API](/docs/api) e por um assistente ligado, como explica o [guia do MCP](/docs/mcp).
