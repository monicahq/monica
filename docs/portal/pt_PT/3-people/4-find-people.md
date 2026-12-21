---
id: contacts.list
title: Encontrar pessoas num cofre
description: Pesquise as pessoas de um cofre por nome ou alcunha, filtre a lista, ordene-a, escolha as colunas que mostra e atue sobre várias pessoas de uma só vez.
slug: encontrar-pessoas
section: pessoas
last_updated: 2026-12-20
---

# Encontrar pessoas num cofre

Encontre alguém depressa e configure a lista de pessoas à sua maneira.

A lista vive em cada cofre. Na barra lateral do cofre, escolha **Pessoas**. O número ao lado conta as pessoas do cofre.

::screenshot{label="A lista Pessoas do cofre Pessoal, com os filtros Todos, Favoritos e Contactos parciais, a caixa de pesquisa, uma caixa para assinalar em cada linha e Chandler Bing, Ross Geller e Rachel Green em Favoritos" src="1-contacts.index.webp"}

## Pesquisar por nome

Escreva em **Pesquisar nomes e alcunhas** e prima Enter. Bastam algumas letras: `chan` encontra o Chandler Bing, e `Chan Chan Man`, a alcunha dele, também.

A pesquisa olha apenas para nomes e alcunhas, no cofre em que está. Não olha para dentro das secções, por isso não encontra alguém pelo endereço de e-mail ou pela cidade, e não pesquisa os seus outros cofres.

## Filtrar a lista

Os menus por cima da lista escolhem quem ela mostra. Abra um, escolha o que quer: a lista muda de imediato, e o menu mostra a sua escolha.

- **Mostrar** escolhe entre **Todos**, **Favoritos** e **Contactos parciais**. **Todos** mostra todos os contactos completos do cofre, com os favoritos primeiro sob o seu próprio título e depois **Todos os outros**. **Contactos parciais** mostra as pessoas que conhece através de outra pessoa e que mantém fora da lista principal. @doc(contacts.add) explica os contactos parciais.
- **Estado** escolhe entre **Vivos e falecidos**, **Vivo/a** e **Falecido/a**.
- **Categoria** aparece quando alguém na lista tem uma categoria. Escolha uma categoria para mostrar as pessoas que a têm e escolha outra para a juntar: a lista mostra então as pessoas que têm qualquer uma delas. Escolha de novo uma categoria já escolhida para a retirar, ou **Qualquer categoria** para retirar todas.
- **Grupo** aparece quando o cofre tem um grupo. Funciona como **Categoria** e mostra as pessoas que são hoje membros do grupo. Quem saiu de um grupo não é mostrado.

Os menus restringem a lista em conjunto: um grupo e uma categoria mostram apenas as pessoas que estão em ambos. Quando escolheu algo, **Esvaziar** repõe todos os menus como estavam e mantém a sua pesquisa.

A pesquisa funciona dentro dos filtros que escolheu. Para encontrar um contacto parcial pelo nome, escolha primeiro **Contactos parciais**.

As **Estatísticas** sobre as pessoas do cofre estão no menu ao lado de **Adicionar alguém**.

## Ordenar a lista

Escolha o título de uma coluna para ordenar por ela: **Nome**, **Alcunha**, **Último contacto** ou **Data de adição**, quando essas colunas estão visíveis. Escolha o mesmo título outra vez para inverter a ordem. O título pelo qual ordenou fica marcado com uma seta.

Ordenar por **Nome** segue o idioma em que lê o Monica. A maioria dos idiomas ordena as pessoas por apelido. O islandês, o cingalês, o tâmil e o vietnamita ordenam-nas por nome próprio. O neerlandês, o alemão, o francês, o espanhol e o português colocam um apelido como van Gogh ou de la Cruz sob a primeira palavra que não seja uma palavra pequena como van, de ou la. O japonês ordena alguém pela pronúncia do nome, quando está escrito em hiragana ou katakana. @doc(account.preferences) explica como mudar o idioma.

O Monica lembra-se do seu filtro e da sua ordenação, e abre a lista da mesma forma da próxima vez.

## Escolher as colunas

A lista mostra o nome e alguns dados ao lado. Por predefinição são **E-mail**, **Número de telefone** e **Último contacto**. Pode escolher outros dados, reordená-los e mudar o nome dos títulos.

::::steps
:::step title="Abrir o editor de colunas"
Ao lado da caixa de pesquisa, escolha **Personalizar a vista**. Abre-se o ecrã **Personalizar a lista de contactos**.

::screenshot{label="O ecrã Personalizar a lista de contactos, com a coluna Nome fixa em primeiro lugar, E-mail, Número de telefone e Último contacto assinalados, e Modelo por assinalar" src="2-contactListColumns.edit.webp"}
:::

:::step title="Escolher as colunas"
Assinale uma coluna para a mostrar e desassinale-a para a ocultar. Escolha **Adicionar uma coluna** para acrescentar outro dado, como um aniversário, a data em que alguém foi adicionado ou qualquer campo dos seus modelos.
:::

:::step title="Organizá-las"
Arraste uma coluna pela pega para a mover, ou ponha o foco na pega e use as teclas de seta. Escreva por cima de um título para lhe mudar o nome. **Nome** fica sempre visível e em primeiro lugar.
:::

:::step title="Guardar"
Escolha **Guardar as alterações**.
:::
::::

As colunas pertencem ao cofre, por isso cada cofre pode mostrar dados diferentes. Alterá-las nunca altera os seus modelos nem o que está escrito na página de alguém. Para voltar às colunas com que o Monica começou, escolha **Repor as predefinições**.

## Atuar sobre várias pessoas de uma só vez

Assinale a caixa no início de uma linha para selecionar essa pessoa. A caixa no título seleciona todas as pessoas da página, ou nenhuma quando todas já estão selecionadas. Enquanto alguém está selecionado, escolher uma linha seleciona-a em vez de a abrir.

Os filtros e a pesquisa dão lugar a uma barra que diz quantas pessoas estão selecionadas e o que pode fazer com elas:

- **Alterar categoria** coloca todas as pessoas selecionadas na categoria que escolher, no lugar das que tinham. **Remover categoria** tira-lhes a categoria. Uma mensagem diz quantas pessoas mudaram, e **Anular** repõe as categorias como estavam. Uma pessoa cujo modelo não tem um campo de categoria fica como estava, e a mensagem di-lo.
- **Eliminar** pergunta primeiro, nomeando as pessoas que vai eliminar. Tudo o que está escrito nos registos delas é eliminado com elas, e não há como anular. O contacto que o representa nunca é eliminado, e os outros são-no na mesma.

Para limpar a seleção, escolha a cruz no fim da barra ou prima Escape. Mudar o filtro, a pesquisa, a ordenação ou a página também a limpa. Pode atuar sobre até 500 pessoas de uma vez.

## Listas longas

A lista mostra as pessoas uma página de cada vez. No fundo, escolha **Carregar mais** para ver as seguintes. Quando todas estão visíveis, o Monica diz que é o fim da lista.

## Passos seguintes

- @doc(contacts.add, "Adicione uma pessoa") que ainda não está na lista.
- @doc(contacts.edit, "Altere o que sabe") sobre alguém que encontrou.
