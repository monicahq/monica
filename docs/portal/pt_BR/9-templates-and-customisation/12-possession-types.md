---
id: customise.possession-types
title: Descrever o que você possui
description: Defina os tipos de coisas que você possui e os detalhes que cada tipo traz, compartilhados por todos os cofres da sua conta.
slug: descrever-o-que-voce-possui
section: modelos-e-personalizacao
last_updated: 2026-12-20
---

# Descrever o que você possui

Um tipo de bem é um tipo de coisa que você possui, como **Livros**, **Carros** ou **Instrumentos musicais**. Ele diz quais detalhes uma coisa desse tipo traz: um autor, um número de registro, uma afinação. Os tipos pertencem à sua conta, então todos os cofres veem os mesmos.

Abra as suas configurações e, em **Bens**, escolha **Tipos de bem**.

## Os tipos com que você começa

A sua conta vem com 25 tipos já escritos, cada um com campos adequados e um ícone do seu gênero: **Livros**, **Histórias em quadrinhos**, **Discos de vinil**, **Moedas**, **Vinho**, **Carros**, **Bicicletas**, **Eletrodomésticos**, **Eletrônicos e informática**, **Móveis**, **Joias**, **Instrumentos musicais**, **Imóveis** e mais. **Outro** não tem nenhum campo, para o que não cabe em lugar nenhum.

Eles são escritos no idioma que você escolheu ao se inscrever. São seus como qualquer tipo que você criar: renomeie-os, mude os campos deles ou exclua os de que você não precisa. Um tipo que você exclui não volta.

Um tipo descreve um gênero de coisa. Onde as coisas ficam guardadas é a lista separada de @doc(customise.locations, "locais"), e as coisas em si são os seus @doc(customise.possessions, "bens").

## Adicione um tipo

::::steps
:::step title="Crie-o"
Escolha **Novo tipo**. Um tipo chamado **Tipo sem nome** se abre.
:::

:::step title="Dê um nome"
Em **Nome**, digite `Equipamento de escritório` e saia do campo. Escolha uma cor em **Cor** e um ícone em **Ícone**. Um tipo sem ícone mostra uma página em branco.
:::

:::step title="Adicione os campos dele"
Escolha **Adicionar um campo**. Um campo de texto aparece; dê a ele o nome `Número de série`. Escolha **Adicionar um campo** de novo para `Estado`, defina o **Tipo** dele como **Escolha de uma lista** e adicione as opções `Novo`, `Usado` e `Quebrado`.

::screenshot{label="O tipo de bem Eletrônicos e informática, mostrando o nome, a cor e o ícone, e seus grupos de campos com os campos e os tipos" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Cada alteração é salva assim que você sai de um campo. Não há botão para apertar.

## Agrupe campos

Quando um tipo tem muitos campos, reúna-os sob um nome. Escolha **Adicionar um grupo**, dê a ele o nome `Compra` e use o botão de mais no grupo para adicionar `Preço` e `Loja` dentro dele.

Mova um grupo ou um campo com os botões de subir e descer. Um campo se move entre os campos do seu próprio grupo, ou entre os campos avulsos.

Retirar um grupo mantém os campos dele. Eles passam a ser campos avulsos, depois dos que já estavam lá.

## Tipos de campo

| Tipo | Contém |
| --- | --- |
| Texto | Poucas palavras, como um número de série |
| Número | Uma quantidade, como uma potência |
| Ano | Um ano, como uma safra |
| Data | Um dia, como o fim de uma garantia |
| Sim ou não | Uma de duas respostas |
| Escolha de uma lista | Uma das opções que você escreveu |
| Nota de um a cinco | Uma pontuação |

## Compartilhe ou fazer cópia de segurança de um tipo

Escolha **Exportar como JSON** em um tipo para ver o arquivo dele. Copie-o ou baixe-o. O arquivo contém o nome, a cor, o ícone, os grupos e os campos, e nada do que você escreveu sobre uma coisa que possui.

Para trazer um arquivo, escolha **Importar JSON** na lista de tipos, cole o arquivo e escolha **Verificar este arquivo**. O Monica lista todos os problemas que encontra antes de criar qualquer coisa. Um arquivo que pode ser importado chega como um novo tipo, e os tipos que você já tem continuam como estão.

## Exclua um tipo

No fim de um tipo, escolha **Excluir este tipo**. Os grupos e os campos dele vão junto, e também todo bem desse tipo, com os detalhes que ele continha. Isso não pode ser desfeito.
