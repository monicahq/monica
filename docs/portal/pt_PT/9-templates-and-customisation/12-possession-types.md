---
id: customise.possession-types
title: Descrever as coisas que possui
description: Configure os tipos de coisas que possui e os detalhes que cada tipo traz, partilhados por todos os cofres da sua conta.
slug: tipos-de-bem
section: modelos-e-personalizacao
last_updated: 2026-12-20
---

# Descrever as coisas que possui

Um tipo de bem é um género de coisa que possui, como **Livros**, **Automóveis** ou **Instrumentos musicais**. Diz que detalhes traz uma coisa desse género: um autor, um número de matrícula, uma afinação. Os tipos pertencem à sua conta, por isso todos os cofres veem os mesmos.

Abra as suas definições e, em **Bens**, escolha **Tipos de bem**.

## Os tipos com que começa

A sua conta vem com 25 tipos já escritos, cada um com campos adequados e um ícone do seu género: **Livros**, **Banda desenhada**, **Discos de vinil**, **Moedas**, **Vinho**, **Automóveis**, **Bicicletas**, **Eletrodomésticos**, **Eletrónica e informática**, **Mobiliário**, **Joalharia**, **Instrumentos musicais**, **Habitações** e mais. **Outro** não tem nenhum campo, para tudo o que não cabe noutro sítio.

Estão escritos na língua que escolheu ao registar-se. São seus como qualquer tipo que crie: renomeie-os, altere os seus campos ou elimine os de que não precisa. Um tipo que eliminar não volta.

Um tipo descreve um género de coisa. Onde as coisas são guardadas é a lista separada de @doc(customise.locations, "locais"), e as próprias coisas são os seus @doc(customise.possessions, "bens").

## Adicionar um tipo

::::steps
:::step title="Criá-lo"
Escolha **Novo tipo**. Abre-se um tipo chamado **Tipo sem nome**.
:::

:::step title="Dar-lhe nome"
Em **Nome**, escreva `Material de escritório` e saia do campo. Escolha uma cor em **Cor** e um ícone em **Ícone**. Um tipo sem ícone mostra uma página em branco.
:::

:::step title="Adicionar os seus campos"
Escolha **Adicionar um campo**. Aparece um campo de texto; dê-lhe o nome `Número de série`. Escolha **Adicionar um campo** de novo para `Estado`, defina o seu **Tipo** como **Escolha numa lista** e adicione as escolhas `Novo`, `Usado` e `Avariado`.

::screenshot{label="O tipo de bem Eletrónica e informática, com o seu nome, cor e ícone, e os seus grupos de campos com os respetivos campos e tipos" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Cada alteração é guardada assim que sai de um campo. Não há nenhum botão para carregar.

## Agrupar campos

Quando um tipo tem muitos campos, reúna-os sob um nome. Escolha **Adicionar um grupo**, dê-lhe o nome `Compra` e use o botão de mais no grupo para adicionar `Preço` e `Loja` lá dentro.

Mova um grupo ou um campo com os seus botões de subir e descer. Um campo move-se entre os campos do seu próprio grupo, ou entre os campos soltos.

Retirar um grupo mantém os seus campos. Passam a ser campos soltos, depois dos que já lá estavam.

## Tipos de campo

| Tipo | Contém |
| --- | --- |
| Texto | Algumas palavras, como um número de série |
| Número | Uma quantidade, como uma potência |
| Ano | Um ano, como uma colheita |
| Data | Um dia, como o fim de uma garantia |
| Sim ou não | Uma de duas respostas |
| Escolha numa lista | Uma das escolhas que escreveu |
| Classificação de um a cinco | Uma pontuação |

## Partilhar ou guardar uma cópia de um tipo

Escolha **Exportar como JSON** num tipo para ver o seu ficheiro. Copie-o ou descarregue-o. O ficheiro contém o nome, a cor, o ícone, os grupos e os campos, e nada do que escreveu sobre uma coisa que possui.

Para trazer um ficheiro, escolha **Importar JSON** na lista de tipos, cole o ficheiro e escolha **Verificar este ficheiro**. O Monica lista todos os problemas que encontrar antes de criar o que quer que seja. Um ficheiro que pode ser importado chega como um novo tipo, e os tipos que já tem ficam como estão.

## Eliminar um tipo

No fundo de um tipo, escolha **Eliminar este tipo**. Os seus grupos e campos vão com ele, e também todos os bens desse tipo, com os detalhes que continham. Isto não pode ser desfeito.
