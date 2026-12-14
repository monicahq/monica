---
id: templates.versions
title: Porque é que os modelos têm versões
description: Perceba porque é que publicar uma nova versão de um modelo deixa os seus contactos como estão, e como eles a acompanham quando decidir.
slug: porque-e-que-os-modelos-tem-versoes
section: modelos-e-personalizacao
last_updated: 2026-09-29
---

# Porque é que os modelos têm versões

Porque é que alterar um modelo não altera os seus contactos, e como eles o acompanham quando quiser.

## Um modelo é publicado em versões

Um modelo é a forma da página de um contacto: os seus separadores, as secções de cada separador e os campos de cada secção. @doc(concepts.model) explica a ideia.

Nunca altera um modelo diretamente. Trabalha num **rascunho**, que nenhum contacto usa, e quando está pronto **publica-o**. Publicar fixa essa versão exatamente como está. A alteração seguinte começa um novo rascunho ao lado dela, que passa a ser a versão seguinte quando a publicar.

Um modelo tem no máximo um rascunho de cada vez. O seu **Histórico de versões** lista todas as versões, quando foram publicadas, o que contêm e o que mudou em relação à anterior.

## Os contactos ficam na sua versão

Cada contacto aponta para uma versão de um modelo. Quando publica a versão 2, os contactos que estão na versão 1 ficam na versão 1. As suas páginas ficam exatamente como estavam, e nada do que escreveu se move.

Um novo contacto parte da versão que o seu cofre indica como predefinida, a qual se mantém a mesma depois de publicar uma versão mais recente. Para que os novos contactos partam da versão 2, escolha-a nas definições do cofre, como mostra @doc(vaults.settings). Os contactos já escritos só a acompanham quando os mover, um a um, com **Aplicar a versão 2** na sua página. @doc(templates.apply-new-version) mostra como.

Imagine que publica uma versão 2 do seu modelo de amigos, com uma nova secção **Como nos conhecemos**. A Rachel, escrita no ano passado, continua a mostrar a versão 1 até lhe aplicar a versão 2. Depois de escolher a versão 2 nas definições do cofre, as pessoas que adicionar a partir daí começam nela.

## Porque funciona assim

Acreditamos que nada deve mudar debaixo dos seus pés. Um modelo é partilhado por muitos contactos, e uma alteração a ele reorganizaria de uma só vez todas as suas páginas, talvez escondendo algo com que contava. As versões tornam cada alteração deliberada e deixam-no ver o seu efeito numa pessoa antes de mover as outras.

## Nada do que escreveu se perde

Mover um contacto para outra versão nunca elimina uma resposta:

- **Antes da mudança**, o Monica tira uma cópia do contacto, para que o **Histórico de versões** do contacto possa mostrar que versões usou e devolvê-lo a uma anterior.
- **Uma resposta a um campo que a nova versão já não tem** é posta de lado, não eliminada. Fica à espera em **Respostas a perguntas que já não são feitas** e volta por si se o campo regressar. @doc(contacts.edit) mostra onde encontrar estas respostas.

## Passos seguintes

- @doc(templates.build-your-own, "Crie o seu próprio modelo de contacto").
- @doc(templates.apply-new-version, "Mova um contacto para uma nova versão").
