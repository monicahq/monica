---
id: contacts.edit
title: Altere o que você sabe sobre alguém
description: Edite uma seção da página de um contato por vez, adicione um segundo telefone ou corrija um nome, e saiba como as abas são organizadas.
slug: altere-o-que-voce-sabe-sobre-alguem
section: pessoas
last_updated: 2026-11-25
---

# Altere o que você sabe sobre alguém

Preencha uma seção da página de um contato, adicione um segundo telefone ou corrija um nome.

Digamos que Chandler Bing tem um novo telefone de trabalho e você quer guardá-lo ao lado do celular dele. Você abre a página dele, edita uma seção e a salva.

## Como a página de um contato é organizada

A página de um contato é dividida em abas, mostradas sob o nome dele:

- **Vista geral** é sempre a primeira. Ela mostra a linha do tempo, a família próxima e os lembretes do contato.
- As abas do meio vêm do modelo do contato. Com **Contato básico**, o modelo com que o Monica já vem, elas são **Geral**, **Formas de contactar** e **Informação**.
- **Relações** é sempre a última. Ela lista como o contato se liga às outras pessoas.

Cada aba do modelo guarda seções, como **Dados de contato** ou **Moradas**, e cada seção guarda campos. O número ao lado de uma aba conta as entradas escritas nela. @doc(concepts.model) explica os modelos e por que dois contatos podem mostrar abas diferentes.

## Edite uma seção

Você edita uma seção por vez. Salvar grava apenas essa seção, então o resto da página fica exatamente como estava.

::::steps
:::step title="Abra a aba"
Na página de Chandler, escolha **Formas de contactar**.
:::

:::step title="Edite a seção"
Em **Dados de contato**, escolha **Editar**. A seção passa para o modo de edição e mostra **A editar** no canto.
:::

:::step title="Adicione o segundo telefone"
Em **Telefones**, escolha **Adicionar outro**. Escolha **Trabalho** na lista ao lado da nova linha e digite o número.

::screenshot{label="A seção Dados de contato de Chandler Bing em modo de edição, com o endereço de e-mail, o número do celular, um botão Adicionar outro sob cada um e Salvar esta seção" src="1-contacts.sections.edit.webp"}
:::

:::step title="Salve a seção"
Escolha **Salvar esta seção**.
:::
::::

O Monica diz **Salvo**, e **Dados de contato** agora lista os dois números. Para sair do modo de edição sem salvar, escolha **Cancelar**.

## Listas de valores

Alguns campos guardam vários valores, como **E-mails** e **Telefones**. Cada valor tem a sua própria linha, e a maioria tem um rótulo que diz para que serve, como **Casa**, **Trabalho** ou **Telemóvel**.

- Escolha **Adicionar outro** para adicionar uma linha vazia.
- Escolha **Retirar** em uma linha para tirá-la. O Monica diz **Esta sai quando você salvar a seção**, e **Manter** traz a linha de volta se você mudar de ideia.

Um campo pode definir seus próprios limites, por exemplo um número mínimo ou máximo de linhas. Quando você ultrapassa um deles, o Monica avisa e não salva nada.

## Quando uma seção se recusa a salvar

O Monica guarda o que você digitou e nomeia o campo que precisa de atenção:

- **… precisa ser preenchido.** O modelo marca este campo como obrigatório. Preencha-o ou escolha **Cancelar**.
- **Outro registro deste cofre já tem este ….** O campo precisa ser único no cofre, e outro contato já tem este valor. Confira se você está editando a pessoa certa ou procure um duplicado.

## Altere o nome

O nome não faz parte de nenhuma seção, porque todo contato tem um, seja qual for o modelo.

::::steps
:::step title="Abra Editar contato"
Na página do contato, escolha **Editar contato**.
:::

:::step title="Corrija o nome"
Em **Alterar o nome**, corrija qualquer parte dele: **Nome próprio**, **Apelido**, **Alcunha** e o resto. **Lê-se como** decide se o nome próprio ou o sobrenome vem primeiro.

::screenshot{label="O painel Alterar o nome de Editar contato para Chandler Bing, com o nome próprio, o apelido e a alcunha preenchidos" src="2-contacts.edit.webp"}
:::

:::step title="Salve o nome"
Escolha **Salvar o nome**.
:::
::::

O Monica diz **Salvo** e depois **Agora o nome é Chandler Bing**, com o novo nome.

O endereço da página de um contato é construído a partir do nome dele, então muda junto com o nome. Um favorito do navegador apontando para o endereço antigo deixa de funcionar. Abra o contato por **Pessoas** e guarde o novo endereço.

## Respostas a perguntas que já não são feitas

Um modelo pode mudar. Se um campo desaparece da versão do modelo que um contato usa, o que você escreveu nele não é excluído. O Monica o esconde e o guarda.

Para ver essas respostas, abra o menu ao lado de **Editar contato**, escolha **Histórico de versões** e depois **Respostas sem uso**. A tela, **Respostas a perguntas que já não são feitas**, lista cada resposta escondida e quando ela deixou de ser usada. Coloque o campo de volta no modelo, e as respostas voltam sozinhas para a página do contato. Mover alguém para outro modelo põe respostas de lado do mesmo jeito, como @doc(contacts.change-template) explica.

## Quando uma nova versão do modelo está pronta

Quando o modelo que um contato usa tem uma versão mais nova, a página dele mostra **A versão 2 do modelo Contato básico está pronta**, com os números e o nome do seu próprio modelo. Nada muda na página até você escolher **Aplicar a versão 2**. Aplicá-la muda quais seções e campos o contato mostra, e tudo o que já foi escrito permanece.

## Torne alguém um contato parcial

Um contato parcial serve para alguém que você só precisa conhecer por meio de outra pessoa, como o parceiro de um colega ou o filho de um amigo. Para tornar parcial um contato completo:

1. Abra a página dele e escolha **Editar contato**.
2. Acima de **Excluir contato**, escolha **Tornar contato parcial**.
3. Leia o que muda e escolha **Tornar contato parcial** de novo.

A pessoa então:

- sai das listas **Todos** e **Favoritos** e aparece em **Contatos parciais**;
- deixa de contar para o plano gratuito do monicahq.com;
- sai das agendas de contatos e do calendário de aniversários que seus celulares sincronizam, até voltar a ser um contato completo;
- mantém tudo o que foi escrito sobre ela, inclusive as relações, as atividades e os lembretes, e continua sendo encontrada pela pesquisa.

Quando ninguém está ligado a ela, a confirmação diz que você só a encontrará em **Contatos parciais** ou pela pesquisa.

O contato que representa você é sempre um contato completo, então o botão fica indisponível nele. Para tornar alguém um contato completo de novo, use a faixa no alto da página da pessoa. @doc(contacts.add) explica os contatos parciais.

## Próximos passos

- @doc(contacts.photo, "Adicione uma foto") ao contato.
- @doc(contacts.list, "Encontre pessoas em um cofre") quando a sua lista crescer.
