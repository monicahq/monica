---
id: contacts.list
title: Encontre pessoas em um cofre
description: Pesquise as pessoas de um cofre por nome ou alcunha, filtre a lista, ordene-a, escolha as colunas que ela mostra e aja sobre várias pessoas de uma vez.
slug: encontre-pessoas-em-um-cofre
section: pessoas
last_updated: 2026-12-20
---

# Encontre pessoas em um cofre

Encontre alguém depressa e deixe a lista de pessoas como você gosta.

A lista fica em cada cofre. Na barra lateral do cofre, escolha **Pessoas**. O número ao lado conta as pessoas do cofre.

::screenshot{label="A lista Pessoas do cofre Pessoal, com os filtros Todos, Favoritos e Contatos parciais, a caixa de pesquisa, uma caixa para marcar em cada linha e Chandler Bing, Ross Geller e Rachel Green em Favoritos" src="1-contacts.index.webp"}

## Pesquise por nome

Digite em **Pesquisar nomes e alcunhas** e pressione Enter. Algumas letras bastam: `chan` encontra Chandler Bing, e `Chan Chan Man`, a alcunha dele, também.

A pesquisa olha apenas nomes e alcunhas, no cofre em que você está. Ela não olha dentro das seções, então não vai encontrar alguém pelo endereço de e-mail ou pela cidade, e não pesquisa seus outros cofres.

## Filtre a lista

Os menus acima da lista escolhem quem ela mostra. Abra um, depois escolha o que você quer: a lista muda na hora, e o menu repete a sua escolha.

- **Mostrar** escolhe entre **Todos**, **Favoritos** e **Contatos parciais**. **Todos** mostra todos os contatos completos do cofre, com os favoritos primeiro sob o seu próprio título e depois **Todos os outros**. **Contatos parciais** mostra as pessoas que você conhece por meio de outra e mantém fora da lista principal. @doc(contacts.add) explica os contatos parciais.
- **Status** escolhe entre **Vivos e falecidos**, **Vivo/a** e **Falecido/a**.
- **Categoria** aparece quando alguém da lista tem uma categoria. Escolha uma categoria para mostrar as pessoas que a têm e escolha outra para somá-la: a lista então mostra as pessoas que têm qualquer uma delas. Escolha de novo uma categoria já escolhida para removê-la, ou **Qualquer categoria** para remover todas.
- **Grupo** aparece quando o cofre tem um grupo. Funciona como **Categoria** e mostra as pessoas que são membros do grupo hoje. Quem saiu de um grupo não aparece.

Os menus restringem a lista em conjunto: um grupo e uma categoria mostram apenas as pessoas que estão nos dois. Quando você escolheu algo, **Esvaziar** devolve todos os menus ao que eram e mantém a sua pesquisa.

A pesquisa funciona dentro dos filtros que você escolheu. Para encontrar um contato parcial pelo nome, escolha primeiro **Contatos parciais**.

As **Estatísticas** sobre as pessoas do cofre ficam no menu ao lado de **Adicionar alguém**.

## Ordene a lista

Escolha o título de uma coluna para ordenar por ela: **Nome**, **Alcunha**, **Último contato** ou **Data de adição**, quando essas colunas estão visíveis. Escolha o mesmo título de novo para inverter a ordem. O título pelo qual você ordenou fica marcado com uma seta.

Ordenar por **Nome** segue o idioma em que você lê o Monica. A maioria dos idiomas lista as pessoas pelo sobrenome. Islandês, cingalês, tâmil e vietnamita as listam pelo nome próprio. Neerlandês, alemão, francês, espanhol e português listam um sobrenome como van Gogh ou de la Cruz sob a sua primeira palavra que não seja uma palavra pequena, como van, de ou la. O japonês lista alguém pela pronúncia do nome, quando ele está escrito em hiragana ou katakana. @doc(account.preferences) explica como mudar o idioma.

O Monica se lembra do seu filtro e da sua ordenação e abre a lista do mesmo jeito da próxima vez.

## Escolha as colunas

A lista mostra o nome e alguns detalhes ao lado. Por padrão, são **E-mail**, **Número de telefone** e **Último contato**. Você pode escolher outros detalhes, reordená-los e renomear os títulos deles.

::::steps
:::step title="Abra o editor de colunas"
Ao lado da caixa de pesquisa, escolha **Personalizar a visualização**. A tela **Personalizar a lista de contatos** se abre.

::screenshot{label="A tela Personalizar a lista de contatos, com a coluna Nome fixa em primeiro lugar, E-mail, Número de telefone e Último contato marcados e Modelo desmarcado" src="2-contactListColumns.edit.webp"}
:::

:::step title="Escolha as colunas"
Marque uma coluna para mostrá-la e desmarque-a para escondê-la. Escolha **Adicionar uma coluna** para adicionar outro detalhe, como um aniversário, a data em que alguém foi adicionado ou qualquer campo dos seus modelos.
:::

:::step title="Organize-as"
Arraste uma coluna pela alça para movê-la, ou dê foco à alça e use as setas do teclado. Digite sobre um título para renomeá-lo. **Nome** sempre fica visível e em primeiro lugar.
:::

:::step title="Salve"
Escolha **Salvar as alterações**.
:::
::::

As colunas pertencem ao cofre, então cada cofre pode mostrar detalhes diferentes. Mudá-las nunca muda os seus modelos nem o que está escrito na página de ninguém. Para voltar às colunas com que o Monica começou, escolha **Restaurar o padrão**.

## Aja sobre várias pessoas de uma vez

Marque a caixa no início de uma linha para selecionar essa pessoa. A caixa do título seleciona todos da página, ou ninguém quando todos já estão selecionados. Enquanto alguém está selecionado, escolher uma linha a seleciona em vez de abri-la.

Os filtros e a pesquisa dão lugar a uma barra que diz quantas pessoas estão selecionadas e o que você pode fazer com elas:

- **Alterar categoria** arquiva todos os selecionados na categoria que você escolher, no lugar das que tinham. **Remover categoria** tira a categoria deles. Uma mensagem diz quantas pessoas mudaram, e **Desfazer** devolve as categorias como estavam. Uma pessoa cujo modelo não tem campo de categoria fica como estava, e a mensagem diz isso.
- **Excluir** pergunta antes, nomeando as pessoas que vai excluir. Tudo o que está escrito nos registros delas é excluído junto, e não há como desfazer. O contato que representa você nunca é excluído, e os outros ainda são.

Para limpar a seleção, escolha o X no fim da barra ou pressione Escape. Mudar o filtro, a pesquisa, a ordenação ou a página também a limpa. Você pode agir sobre até 500 pessoas de uma vez.

## Listas longas

A lista mostra as pessoas uma página por vez. No fim, escolha **Carregar mais** para ver as seguintes. Quando todos estão à mostra, o Monica diz que é o fim da lista.

## Próximos passos

- @doc(contacts.add, "Adicione uma pessoa") que ainda não está na lista.
- @doc(contacts.edit, "Altere o que você sabe") sobre alguém que você encontrou.
