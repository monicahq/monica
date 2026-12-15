---
id: templates.versions
title: Por que os modelos têm versões
description: Entenda por que publicar uma nova versão do modelo deixa seus contatos como estão, e como eles se atualizam quando você escolhe.
slug: por-que-os-modelos-tem-versoes
section: modelos-e-personalizacao
last_updated: 2026-09-29
---

# Por que os modelos têm versões

Por que alterar um modelo não altera seus contatos, e como eles se atualizam quando você quer.

## Um modelo é publicado em versões

Um modelo é o formato da página de um contato: suas abas, as seções de cada aba e os campos de cada seção. @doc(concepts.model) explica a ideia.

Você nunca altera um modelo no lugar. Você trabalha em um **rascunho**, que nenhum contato usa, e quando ele está pronto você o **publica**. Publicar congela essa versão exatamente como está. A alteração seguinte começa um novo rascunho ao lado dela, que vira a próxima versão quando você o publica.

Um modelo tem no máximo um rascunho por vez. O **Histórico de versões** dele lista cada versão, quando foi publicada, o que ela contém e o que mudou em relação à anterior.

## Os contatos ficam na sua versão

Cada contato aponta para uma versão de um modelo. Quando você publica a versão 2, os contatos que estão na versão 1 continuam na versão 1. As páginas deles ficam exatamente como estavam, e nada do que você escreveu se move.

Um novo contato parte da versão que o cofre indica como padrão, e ela continua a mesma depois que você publica uma versão mais nova. Para que os novos contatos partam da versão 2, escolha-a nas configurações do cofre, como mostra @doc(vaults.settings). Os contatos já escritos só se atualizam quando você os move, um a um, com **Aplicar a versão 2** na página deles. @doc(templates.apply-new-version) mostra como.

Digamos que você publique uma versão 2 do seu modelo de amigos, com uma nova seção **Como nos conhecemos**. Rachel, escrita no ano passado, continua mostrando a versão 1 até que você aplique a versão 2 a ela. Quando você escolhe a versão 2 nas configurações do cofre, as pessoas que você adicionar a partir daí já começam nela.

## Por que funciona assim

Achamos que nada deve mudar debaixo dos seus pés. Um modelo é compartilhado por muitos contatos, e uma mudança nele reorganizaria todas as páginas de uma só vez, talvez escondendo algo de que você dependia. As versões tornam cada mudança deliberada e deixam você ver o efeito em uma pessoa antes de mover as outras.

## Nada do que você escreveu se perde

Mover um contato para outra versão nunca apaga uma resposta:

- **Antes da mudança**, o Monica tira uma cópia do contato, para que o **Histórico de versões** dele possa mostrar quais versões ele usou e levá-lo de volta a uma anterior.
- **Uma resposta a um campo que a nova versão não tem mais** é posta de lado, não apagada. Ela fica esperando em **Respostas a perguntas que já não são feitas** e volta sozinha se o campo reaparecer. @doc(contacts.edit) mostra onde encontrar essas respostas.

## Próximos passos

- @doc(templates.build-your-own, "Crie o seu próprio modelo de contato").
- @doc(templates.apply-new-version, "Mova um contato para uma nova versão").
