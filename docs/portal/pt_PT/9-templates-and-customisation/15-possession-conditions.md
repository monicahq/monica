---
id: customise.possession-conditions
title: Dizer em que estado estão as suas coisas
description: Defina os estados em que um bem pode estar, do melhor ao pior, cada um com a sua cor.
slug: estados-de-bem
section: modelos-e-personalizacao
last_updated: 2026-12-20
---

# Dizer em que estado estão as suas coisas

Um estado de bem diz em que estado está uma coisa: **Novo**, **Usado**, **Partido**. Um @doc(customise.possession-types, "tipo") diz o que uma coisa é, um @doc(customise.locations, "local") diz onde ela está, uma @doc(customise.possession-tags, "palavra-chave") diz o que quer recordar sobre ela e um estado diz como ela aguentou o tempo. Os estados pertencem à sua conta, por isso todos os cofres usam a mesma lista.

Abra as suas definições e, em **Bens**, escolha **Estados de bem**.

A sua conta começa com seis, do melhor ao pior: **Novo**, **Como novo**, **Usado**, **Gasto**, **Danificado** e **Partido**. Estão escritos na língua que usou ao criar a sua conta, e pode alterar, mover ou eliminar qualquer um deles.

Um bem ainda não tem um estado próprio. A lista é oferecida quando regista o estado antes e depois de um @doc(customise.possession-maintenance, "trabalho de manutenção") e o estado em que um @doc(customise.possession-loans, "empréstimo") saiu e voltou.

## Adicionar um estado

::::steps
:::step title="Dar-lhe um nome"
Em **Adicionar um estado**, escreva `Impecável` em **Nome**. Um estado tem no máximo 50 carateres.

::screenshot{label="O ecrã Estados de bem, com o formulário Adicionar um estado por cima da lista de estados, de Novo a Partido" src="1-settings.possessionConditions.index.webp"}
:::

:::step title="Escolher o seu ícone e a sua cor"
Escolha **Ícone** para escolher um símbolo, ou **Sem ícone** para não ter nenhum. Escolha **Cor** para escolher uma das oito cores. A pré-visualização por baixo mostra o estado tal como vai ficar.
:::

:::step title="Adicioná-lo"
Escolha **Adicionar estado** ou prima Enter. O estado junta-se ao fim da lista em **Os seus estados**.
:::
::::

Dois estados não podem ter o mesmo nome, mesmo escritos com maiúsculas diferentes: com **Usado** na lista, `usado` é recusado.

## Pô-los por ordem

A lista lê-se do melhor ao pior, e a ordem é sua. Arraste um estado pela sua pega para outro lugar, ou use os botões **Mover para cima** e **Mover para baixo**, que também funcionam pelo teclado. Depois de mover um estado, o foco fica no estado que moveu.

## Alterar ou eliminar um estado

Escolha **Editar** num estado para o renomear, ou para mudar o seu ícone ou a sua cor e, depois, **Guardar as alterações**. **Cancelar**, ou a tecla Escape, deixa-o como estava. O estado mantém o seu lugar na lista.

Escolha **Eliminar** num estado e confirme. A eliminação não pode ser anulada, e os estados seguintes sobem para fechar o intervalo. Se eliminar os seis, não voltam a ser adicionados.

## Pela API ou por um assistente

Tudo o que se faz neste ecrã também se pode fazer através da [referência da API](/docs/api) e por um assistente ligado, como explica o [guia do MCP](/docs/mcp).
