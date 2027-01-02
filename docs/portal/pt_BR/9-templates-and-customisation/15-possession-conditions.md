---
id: customise.possession-conditions
title: Diga em que estado estão as suas coisas
description: Defina os estados em que um bem pode estar, do melhor ao pior, cada um com a sua cor.
slug: diga-em-que-estado-estao-as-suas-coisas
section: modelos-e-personalizacao
last_updated: 2026-12-20
---

# Diga em que estado estão as suas coisas

Um estado de bem diz em que estado uma coisa está: **Novo**, **Usado**, **Quebrado**. Um @doc(customise.possession-types, "tipo") diz o que uma coisa é, um @doc(customise.locations, "local") diz onde ela está, uma @doc(customise.possession-tags, "palavra-chave") diz o que você quer lembrar sobre ela, e um estado diz como ela se conservou. Os estados pertencem à sua conta, então todos os cofres usam a mesma lista.

Abra suas configurações e, em **Bens**, escolha **Estados de bem**.

Sua conta começa com seis, do melhor ao pior: **Novo**, **Como novo**, **Usado**, **Desgastado**, **Danificado** e **Quebrado**. Eles estão escritos no idioma que você usou ao criar sua conta, e você pode alterar, mover ou excluir qualquer um deles.

Um bem ainda não tem um estado próprio. A lista é oferecida quando você registra o estado antes e depois de um @doc(customise.possession-maintenance, "serviço de manutenção") e o estado em que um @doc(customise.possession-loans, "empréstimo") saiu e voltou.

## Adicione um estado

::::steps
:::step title="Dê um nome a ele"
Em **Adicionar um estado**, digite `Impecável` em **Nome**. Um estado tem no máximo 50 caracteres.

::screenshot{label="A tela Estados de bem, com o formulário Adicionar um estado acima da lista de estados, de Novo a Quebrado" src="1-settings.possessionConditions.index.webp"}
:::

:::step title="Escolha o ícone e a cor dele"
Escolha **Ícone** para selecionar um símbolo, ou **Sem ícone** para não usar nenhum. Escolha **Cor** para selecionar uma das oito cores. A pré-visualização abaixo mostra como o estado ficará.
:::

:::step title="Adicione-o"
Escolha **Adicionar estado** ou pressione Enter. O estado entra no fim da lista em **Seus estados**.
:::
::::

Dois estados não podem ter o mesmo nome, mesmo escrito com maiúsculas diferentes: com **Usado** na lista, `usado` é recusado.

## Coloque-os em ordem

A lista vai do melhor ao pior, e a ordem é sua. Arraste um estado pela alça para outro lugar, ou use os botões **Mover para cima** e **Mover para baixo** dele, que também funcionam pelo teclado. Depois de um movimento, o foco permanece no estado que você moveu.

## Altere ou exclua um estado

Escolha **Editar** em um estado para renomeá-lo ou para mudar o ícone ou a cor dele e depois **Salvar as alterações**. **Cancelar**, ou a tecla Esc, o deixa como estava. O estado mantém o seu lugar na lista.

Escolha **Excluir** em um estado e confirme. A exclusão não pode ser desfeita, e os estados seguintes sobem para fechar o espaço. Se você excluir os seis, eles não são adicionados de volta.

## Pela API ou por um assistente

Tudo o que esta tela faz também pode ser feito pela [referência da API](/docs/api) e por um assistente conectado, como explica o [guia do MCP](/docs/mcp).
