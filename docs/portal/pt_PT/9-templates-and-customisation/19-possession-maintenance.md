---
id: customise.possession-maintenance
title: Registar o trabalho feito num bem
description: Registe o trabalho feito num bem, um registo por trabalho, e veja quando é o próximo.
slug: manutencao-de-bem
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Registar o trabalho feito num bem

Um registo de manutenção diz que trabalho foi feito num dos seus @doc(customise.possessions, "bens"), por quem e quando deve ser feito de novo. Cada registo é um trabalho num só exemplar: uma inspeção, uma limpeza, uma reparação, um restauro. A lista de registos é o histórico de como o bem foi cuidado.

Rachel Green manda rever o relógio da avó a um relojoeiro a 12 de março de 2026 por 40 $. Entrou **Gasto** e voltou **Como novo**, e o relojoeiro pede para o ver de novo daí a um ano. Rachel acrescenta um registo de manutenção para esse trabalho. Quando o relógio voltar lá no próximo ano, acrescenta outro.

Abra um bem e escolha **Manutenção** na lista das suas secções, entre **Proveniência** e **Empréstimos**. O número ao lado indica quantos registos contém.

## O que um registo contém

- **Tipo**: que género de trabalho foi. Escolha entre **Inspeção**, **Limpeza**, **Revisão**, **Reparação**, **Restauro**, **Substituição de peças**, **Conservação** ou **Outro**. Cada tipo tem a sua cor na lista.
- **Título**: o que foi feito, em poucas palavras, como `Revisão anual` ou `Pulseira nova`.
- **Realizado por**: a pessoa ou a oficina que fez o trabalho, escrita como texto.
- **Realizado em**: o dia em que o trabalho foi feito. Não pode ser no futuro.
- **Custo** e **Moeda**: quanto o trabalho custou. Um custo precisa da sua moeda e não pode ser inferior a zero.
- **Estado antes** e **Estado depois**: o estado em que o bem estava antes e depois do trabalho. Em conjunto mostram o que o trabalho mudou.
- **Próxima dose**: o dia em que o trabalho deve ser feito de novo. Não pode ser anterior ao dia em que o trabalho foi feito.
- **Descrição**: o que foi encontrado e o que foi feito, com o pormenor que quiser.

Os estados são os da sua conta, listados pela ordem que lhes deu em @doc(customise.possession-conditions, "Estados de bem"). Renomeie um estado aí e todos os registos mostram o novo nome. Elimine um e os registos que o nomeavam mostram **Sem registo** desse lado.

O custo fica apenas no registo. Não é contado nas @doc(customise.possession-transactions, "transações") do bem, nem no seu valor declarado, e nunca é convertido para outra moeda. Se quiser que o dinheiro apareça com as transações, registe também uma transação.

## Adicionar um registo

::::steps
:::step title="Abrir o formulário"
Em **Manutenção**, escolha **Registo de manutenção**. O formulário **Novo registo de manutenção** abre-se por cima da lista.

::screenshot{label="A página Manutenção do anel de noivado, com o botão Registo de manutenção e a limpeza e verificação das garras listadas" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Dizer o que foi feito"
Escolha um **Tipo**, escreva um **Título** e introduza o dia em **Realizado em**.
:::

:::step title="Acrescentar os pormenores que tem"
Preencha **Realizado por**, o **Custo** e a sua **Moeda**, o **Estado antes** e o **Estado depois**, o dia da **Próxima dose** e uma **Descrição**, se os souber.

::screenshot{label="O formulário do registo de manutenção, preenchido com a limpeza e verificação das garras do anel de noivado, com o seu custo, os estados e a data da próxima intervenção" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="Guardá-lo"
Escolha **Acrescentar registo**. O registo junta-se à lista e a contagem ao lado de **Manutenção** acompanha.
:::
::::

O tipo, o título e o dia em que foi realizado são obrigatórios. Tudo o resto pode ficar vazio e ser acrescentado mais tarde.

## Ler a lista

O trabalho mais recente vem primeiro. Quando dois trabalhos foram feitos no mesmo dia, o que acrescentou por último vem primeiro.

Cada registo indica o seu tipo, o seu título, o seu custo (ou **Sem custo**), quem o realizou, o dia em que foi realizado, o estado antes e depois (por exemplo **Gasto → Como novo**), o dia da próxima intervenção (ou **Não agendado**) e a sua descrição.

## Quando um trabalho está em atraso

O registo mais recente leva uma marca **Em atraso** quando a data da próxima intervenção já passou. Uma data da próxima intervenção que seja a de hoje só está em atraso a partir de amanhã.

Só o registo mais recente pode estar em atraso. Um trabalho posterior substitui o calendário de um anterior: se o relógio devia ser revisto em fevereiro e Rachel o mandou rever em março, a data de fevereiro deixa de importar, e só conta a data definida em março.

## Corrigir ou eliminar um

Cada trabalho é o seu próprio registo. Quando o trabalho voltar a ser feito, acrescente um novo registo em vez de editar o antigo, para que o histórico fique completo.

Para corrigir um erro, escolha **Editar** no registo. O formulário **Editar registo de manutenção** abre-se preenchido. Altere o que precisar e escolha **Guardar as alterações**. A ordem da lista e a marca **Em atraso** acompanham a alteração.

:::warning
Eliminar um registo não pode ser anulado, e o histórico de manutenção perde esse trabalho.
:::

Escolha **Eliminar**, leia o aviso e escolha **Eliminar** de novo, ou **Manter** para o deixar como estava. Eliminar um bem elimina com ele os seus registos de manutenção.

## O que ainda não existe

Ainda não é possível anexar documentos, como uma fatura ou um certificado da oficina, a um registo de manutenção. Por agora, escreva na descrição o que importa deles.

## Pela API ou por um assistente

Os registos de manutenção também se podem listar, adicionar, alterar e eliminar através da [referência da API](/docs/api) e por um assistente ligado, como explica o [guia do MCP](/docs/mcp).
