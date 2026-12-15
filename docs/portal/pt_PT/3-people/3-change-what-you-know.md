---
id: contacts.edit
title: Alterar o que sabe sobre alguém
description: Edite uma secção de cada vez da página de um contacto, adicione um segundo número de telefone ou corrija um nome, e perceba como os separadores estão organizados.
slug: alterar-o-que-sabe-sobre-alguem
section: pessoas
last_updated: 2026-11-25
---

# Alterar o que sabe sobre alguém

Preencha uma secção da página de um contacto, adicione um segundo número de telefone ou corrija um nome.

Digamos que o Chandler Bing tem um novo telefone de trabalho e quer guardá-lo ao lado do telemóvel dele. Abre a página dele, edita uma secção e guarda-a.

## Como está organizada a página de um contacto

A página de um contacto está dividida em separadores, mostrados por baixo do nome:

- **Vista geral** é sempre o primeiro. Mostra a cronologia, a família próxima e os lembretes.
- Os separadores do meio vêm do modelo do contacto. Com **Contacto básico**, o modelo com que o Monica o faz começar, são **Geral**, **Formas de contactar** e **Informação**.
- **Relações** é sempre o último. Lista como o contacto está ligado a outras pessoas.

Cada separador de modelo contém secções, como **Dados de contacto** ou **Moradas**, e cada secção contém campos. O número ao lado de um separador conta as entradas escritas nele. @doc(concepts.model) explica os modelos e porque é que dois contactos podem mostrar separadores diferentes.

## Editar uma secção

Edita uma secção de cada vez. Guardar escreve apenas essa secção, por isso o resto da página fica exatamente como estava.

::::steps
:::step title="Abrir o separador"
Na página do Chandler, escolha **Formas de contactar**.
:::

:::step title="Editar a secção"
Em **Dados de contacto**, escolha **Editar**. A secção passa para o modo de edição e mostra **A editar** no canto.
:::

:::step title="Adicionar o segundo número de telefone"
Em **Telefones**, escolha **Adicionar outro**. Escolha **Trabalho** na lista ao lado da nova linha e escreva o número.

::screenshot{label="A secção Dados de contacto do Chandler Bing em modo de edição, com o endereço de e-mail e o número de telemóvel, um botão Adicionar outro por baixo de cada um e Guardar esta secção" src="1-contacts.sections.edit.webp"}
:::

:::step title="Guardar a secção"
Escolha **Guardar esta secção**.
:::
::::

O Monica diz **Guardado** e **Dados de contacto** lista agora os dois números. Para sair do modo de edição sem guardar, escolha **Cancelar**.

## Listas de valores

Alguns campos têm vários valores, como **E-mails** e **Telefones**. Cada valor tem a sua própria linha, e a maioria tem uma etiqueta que diz para que serve, como **Casa**, **Trabalho** ou **Telemóvel**.

- Escolha **Adicionar outro** para acrescentar uma linha vazia.
- Escolha **Retirar** numa linha para a tirar. O Monica diz **Este desaparece quando guardar a secção**, e **Manter** repõe a linha se mudar de ideias.

Um campo pode definir os seus próprios limites, por exemplo um número mínimo ou máximo de linhas. Quando ultrapassa um, o Monica di-lo e não guarda nada.

## Quando uma secção se recusa a guardar

O Monica guarda o que escreveu e indica o campo que precisa de atenção:

- **… tem de ser preenchido.** O modelo marca este campo como obrigatório. Preencha-o, ou escolha **Cancelar**.
- **Outro registo neste cofre já tem este ….** O campo tem de ser único no cofre, e outro contacto já tem este valor. Verifique se está a editar a pessoa certa, ou procure um duplicado.

## Alterar o nome

O nome não faz parte de nenhuma secção, porque todos os contactos têm um, seja qual for o modelo.

::::steps
:::step title="Abrir Editar contacto"
Na página do contacto, escolha **Editar contacto**.
:::

:::step title="Corrigir o nome"
Em **Alterar o nome**, corrija qualquer parte dele: **Nome próprio**, **Apelido**, **Alcunha** e as restantes. **Lê-se** decide se o nome próprio ou o apelido vem primeiro.

::screenshot{label="O painel Alterar o nome de Editar contacto para o Chandler Bing, com o nome próprio, o apelido e a alcunha preenchidos" src="2-contacts.edit.webp"}
:::

:::step title="Guardar o nome"
Escolha **Guardar o nome**.
:::
::::

O Monica diz **Guardado** e depois **Esta pessoa chama-se agora Chandler Bing**, com o novo nome.

O endereço da página de um contacto é construído a partir do nome dele, por isso muda com o nome. Um marcador para o endereço antigo deixa de funcionar. Abra o contacto a partir de **Pessoas** e guarde o novo endereço como marcador.

## Respostas a perguntas que já não são feitas

Um modelo pode mudar. Se um campo desaparece da versão do modelo que um contacto usa, o que escreveu nele não é eliminado. O Monica oculta-o e guarda-o.

Para ver estas respostas, abra o menu ao lado de **Editar contacto**, escolha **Histórico de versões** e depois **Respostas por usar**. O ecrã, **Respostas a perguntas que já não são feitas**, lista cada resposta oculta e quando deixou de ser usada. Volte a pôr o campo no modelo, e as respostas regressam por si à página do contacto. Passar alguém para outro modelo põe as respostas de lado da mesma maneira, como @doc(contacts.change-template) explica.

## Quando uma nova versão do modelo está pronta

Quando o modelo que um contacto usa tem uma versão mais recente, a página dele mostra **A versão 2 do modelo Contacto básico está pronta**, com o número e o nome do seu próprio modelo. Nada muda na página até escolher **Aplicar a versão 2**. Aplicá-la altera as secções e os campos que o contacto mostra, e tudo o que já está escrito permanece.

## Tornar alguém um contacto parcial

Um contacto parcial serve para alguém que só precisa de conhecer através de outra pessoa, como o parceiro de um colega ou o filho de um amigo. Para tornar parcial um contacto completo:

1. Abra a página dele e escolha **Editar contacto**.
2. Por cima de **Eliminar contacto**, escolha **Tornar contacto parcial**.
3. Leia o que muda e escolha de novo **Tornar contacto parcial**.

A pessoa passa então a:

- sair das listas **Todos** e **Favoritos**, e aparecer em **Contactos parciais**;
- deixar de contar para o plano gratuito no monicahq.com;
- sair das agendas de contactos e do calendário de aniversários que os seus telemóveis sincronizam, até voltar a ser um contacto completo;
- manter tudo o que está escrito sobre ela, incluindo as relações, as atividades e os lembretes, e continuar a ser encontrada pela pesquisa.

Quando ninguém está ligado a ela, a confirmação diz que só a encontrará em **Contactos parciais** ou através da pesquisa.

O contacto que o representa é sempre um contacto completo, por isso o botão fica indisponível nele. Para tornar alguém outra vez um contacto completo, use a faixa no topo da página da pessoa. @doc(contacts.add) explica os contactos parciais.

## Passos seguintes

- @doc(contacts.photo, "Adicione uma fotografia") ao contacto.
- @doc(contacts.list, "Encontre pessoas num cofre") quando a lista crescer.
