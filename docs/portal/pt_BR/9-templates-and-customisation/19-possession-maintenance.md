---
id: customise.possession-maintenance
title: Registre o trabalho feito em um bem
description: Registre o trabalho feito em um bem, um registro por serviço, e veja quando o próximo é devido.
slug: registre-o-trabalho-feito-em-um-bem
section: modelos-e-personalizacao
last_updated: 2026-11-20
---

# Registre o trabalho feito em um bem

Um registro de manutenção diz que trabalho foi feito em um dos seus @doc(customise.possessions, "bens"), por quem e quando deve ser feito de novo. Cada registro é um serviço em um exemplar: uma inspeção, uma limpeza, um reparo, uma restauração. A lista de registros é o histórico de como o bem foi cuidado.

Rachel Green leva o relógio da avó a um relojoeiro para revisão em 12 de março de 2026, por $40. Ele entrou **Desgastado** e voltou **Como novo**, e o relojoeiro pede para vê-lo de novo em um ano. Rachel adiciona um registro de manutenção para esse serviço. Quando o relógio voltar no ano que vem, ela adiciona outro.

Abra um bem e escolha **Manutenção** na lista das suas seções, entre **Procedência** e **Empréstimos**. O número ao lado diz quantos registros ele contém.

## O que um registro contém

- **Tipo**: que tipo de serviço foi. Escolha entre **Inspeção**, **Limpeza**, **Revisão**, **Reparo**, **Restauração**, **Substituição de peças**, **Conservação** ou **Outro**. Cada tipo tem a sua própria cor na lista.
- **Título**: o que foi feito, em poucas palavras, como `Annual service` ou `New strap`.
- **Realizado por**: a pessoa ou a oficina que fez o serviço, escrita como texto.
- **Realizado em**: o dia em que o serviço foi feito. Não pode ser no futuro.
- **Custo** e **Moeda**: quanto o serviço custou. Um custo precisa da sua moeda e não pode ser menor que zero.
- **Estado antes** e **Estado depois**: o estado em que o bem estava antes e depois do serviço. Juntos mostram o que o serviço mudou.
- **Próxima dose**: o dia em que o serviço deve ser feito de novo. Não pode ser anterior ao dia em que o serviço foi feito.
- **Descrição**: o que foi encontrado e o que foi feito, com o detalhe que você quiser.

Os estados são os da sua conta, listados na ordem que você deu em @doc(customise.possession-conditions, "Estados de bem"). Renomeie um estado lá e todos os registros mostram o novo nome. Exclua um e os registros que o citavam mostram **Sem registro** nesse lado.

O custo fica apenas no registro. Ele não é contado nas @doc(customise.possession-transactions, "transações") do bem, nem no valor declarado, e nunca é convertido para outra moeda. Se você quiser que o dinheiro apareça com as transações, registre também uma transação.

## Adicione um registro

::::steps
:::step title="Abra o formulário"
Em **Manutenção**, escolha **Registro de manutenção**. O formulário **Novo registro de manutenção** abre acima da lista.

::screenshot{label="A página Manutenção do Anel de noivado, com o botão Registro de manutenção e a limpeza e a verificação das garras listadas" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Diga o que foi feito"
Escolha um **Tipo**, escreva um **Título** e informe o dia em que foi **Realizado em**.
:::

:::step title="Adicione os detalhes que você tem"
Preencha **Realizado por**, o **Custo** e a **Moeda** dele, o **Estado antes** e o **Estado depois**, o dia da **Próxima dose** do serviço e uma **Descrição**, se você os souber.

::screenshot{label="O formulário de registro de manutenção, preenchido com a limpeza e a verificação das garras do anel de noivado, com o custo, os estados e a data da próxima vez" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="Salve-o"
Escolha **Adicionar registro**. O registro entra na lista e a contagem ao lado de **Manutenção** o acompanha.
:::
::::

O tipo, o título e o dia em que foi realizado são obrigatórios. Todo o resto pode ficar vazio e ser adicionado depois.

## Leia a lista

O serviço mais recente vem primeiro. Quando dois serviços foram feitos no mesmo dia, o que você adicionou por último vem primeiro.

Cada registro mostra o tipo, o título, o custo (ou **Sem custo**), quem o realizou, o dia em que foi realizado, o estado antes e depois (por exemplo **Desgastado → Como novo**), o dia da próxima vez (ou **Não agendado**) e a descrição.

## Quando um serviço está atrasado

O registro mais recente leva uma marca **Atrasado** quando a data da próxima vez já passou. Uma data para hoje só fica atrasada amanhã.

Só o registro mais recente pode estar atrasado. Um serviço posterior substitui o calendário de um anterior: se o relógio devia ser revisado em fevereiro e Rachel o revisou em março, a data de fevereiro deixa de importar, e só vale a data definida em março.

## Corrija ou exclua um

Cada serviço é o seu próprio registro. Quando o trabalho é feito de novo, adicione um novo registro em vez de editar o antigo, para que o histórico fique completo.

Para corrigir um erro, escolha **Editar** no registro. O formulário **Editar registro de manutenção** abre preenchido. Altere o que precisar e escolha **Salvar as alterações**. A ordem da lista e a marca **Atrasado** acompanham a alteração.

:::warning
Excluir um registro não pode ser desfeito, e o histórico de manutenção perde esse serviço.
:::

Escolha **Excluir**, leia o aviso e escolha **Excluir** de novo, ou **Manter** para deixá-lo como estava. Excluir um bem exclui os registros de manutenção dele junto.

## O que ainda não existe

Documentos, como uma fatura ou um certificado da oficina, ainda não podem ser anexados a um registro de manutenção. Por enquanto, escreva na descrição o que importa deles.

## Pela API ou por um assistente

Os registros de manutenção também podem ser listados, adicionados, alterados e excluídos pela [referência da API](/docs/api) e por um assistente conectado, como explica o [guia do MCP](/docs/mcp).
