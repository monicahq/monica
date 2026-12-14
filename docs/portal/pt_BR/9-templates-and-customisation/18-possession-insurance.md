---
id: customise.possession-insurance
title: Registre como um bem está segurado
description: Registre quem segura um bem, por quanto e até quando, um registro por período de apólice.
slug: registre-como-um-bem-esta-segurado
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Registre como um bem está segurado

Um registro de seguro diz quem segura um dos seus @doc(customise.possessions, "bens"), por quanto e até quando. Cada registro cobre um período de apólice, então a lista de registros é o histórico de como o bem foi coberto.

Monica Geller segura o anel da avó com o seguro da casa por $1.900, listado individualmente, até 1º de janeiro de 2027. Quando a apólice é renovada com um novo valor, ela adiciona um novo registro e marca o antigo como expirado.

Abra um bem e escolha **Seguro** na lista das suas seções, logo abaixo de **Transações**. O número ao lado diz quantos registros ele contém.

## Por que isso importa

O alto da seção lê a cobertura de volta:

- **Segurado por enquanto**: o valor segurado do registro ativo, a seguradora e se o bem está listado individualmente ou sob o conteúdo geral da casa.
- **Valor estimado atual**: a @doc(customise.possession-valuations, "avaliação") mais recente do bem, ou o valor declarado enquanto ele não tem nenhuma, e como ele se compara ao valor segurado.
- **Próxima renovação**: o dia em que o registro ativo termina ou é renovado, e a que distância está.

Quando o bem está segurado por menos que esse valor, um aviso diz por quanto e sugere pedir à seguradora que atualize o valor segurado antes da renovação. Os dois valores só são comparados quando estão na mesma moeda. Nada é convertido.

A **Vista geral** do bem lê a linha **Segurado** a partir do mesmo registro.

## Adicione um registro

::::steps
:::step title="Abra o formulário"
Em **Seguro**, escolha **Adicionar um registro de seguro**.

::screenshot{label="A página Seguro do Anel de noivado, com o botão Adicionar um registro de seguro e a apólice da Chubb listada" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Informe a seguradora e o status"
Escreva a **Seguradora** e escolha um **Status**: ativo, pendente, expirado ou cancelado. O status é o que você escolhe; ele não muda sozinho quando a data de término passa.
:::

:::step title="Informe o valor e as datas"
Preencha o **Valor segurado** e a **Moeda** dele, e a **Franquia**, se houver. Adicione o dia em que o período **Começa** e o dia em que **Termina ou renova**, ou deixe o término vazio para uma apólice sem data de término.

::screenshot{label="O formulário de registro de seguro, preenchido com a apólice da Chubb do anel de noivado, o valor segurado, a moeda, a franquia e a data de início" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Salve-o"
Marque **Listado individualmente na apólice** quando a apólice nomeia este bem. Adicione um número de apólice, o que ela cobre, a quem ligar na seguradora ou uma nota, se quiser, e escolha **Adicionar registro**.
:::
::::

A seguradora, o status e o valor segurado com a moeda são obrigatórios.

## Leia a lista

Os registros ativos vêm primeiro, depois os pendentes, os expirados e os cancelados, com o início mais recente primeiro dentro de cada grupo. Cada registro mostra a seguradora e o status, o que ele cobre, o valor segurado, o número da apólice, o período, a franquia, se está listado individualmente, a quem ligar, a nota, e quando foi adicionado e alterado pela última vez.

## Corrija ou exclua um

Quando uma apólice é renovada com um novo valor segurado, ou você muda de seguradora, adicione um novo registro em vez de editar o antigo. Escolha **Editar** para corrigir um erro em um registro, altere o que precisar e escolha **Salvar as alterações**. Os outros registros não são tocados.

:::warning
Excluir um registro não pode ser desfeito, e o histórico da cobertura perde esse período de apólice.
:::

Escolha **Excluir**, leia o aviso e escolha **Excluir** de novo, ou **Manter** para deixá-lo como estava. Excluir um bem exclui os registros de seguro dele junto.

## Pela API ou por um assistente

Os registros de seguro também podem ser listados, adicionados, alterados e excluídos pela [referência da API](/docs/api) e por um assistente conectado, como explica o [guia do MCP](/docs/mcp).
