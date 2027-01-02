---
id: customise.profile-types
title: Crie um tipo de perfil
description: Crie um tipo de perfil para o que não são pessoas, como plantas ou empresas, ao lado dos Animais integrados.
slug: crie-um-tipo-de-perfil
section: modelos-e-personalizacao
last_updated: 2026-12-20
---

# Crie um tipo de perfil

Um perfil guarda o registro de algo que não é uma pessoa. O Monica começa com um tipo, **Animais**, e você pode criar outros, como **Plantas** ou **Empresas**. @doc(profiles.add) explica os perfis, e @doc(concepts.model) como eles se encaixam com os contatos.

Abra as suas configurações e, em **Contatos e tipos**, escolha **Contatos e mais**. **Contatos** está listado primeiro, marcado como **Integrado**: é o tipo que todo cofre mantém, e ele não pode ser excluído.

## Crie um tipo de perfil

::::steps
:::step title="Abra o formulário"
Escolha **Criar um tipo de perfil**.
:::

:::step title="Dê um nome"
Em **Nome, singular**, digite `Planta` e, em **Nome, plural**, digite `Plantas`. O **Slug** é feito a partir do nome se você o deixar vazio.

::screenshot{label="O formulário Criar um tipo de registro, com os nomes no singular e no plural, o slug, os seletores de ícone e de cor e a caixa de disponibilidade" src="1-settings.entityTypes.new.webp"}
:::

:::step title="Escolha a aparência"
Escolha um **Ícone** e uma **Cor**. Eles marcam este tipo de perfil na barra lateral do cofre.
:::

:::step title="Crie-o"
Deixe **Podem ser criados novos registros deste tipo** ativado e escolha **Criar o tipo**.
:::
::::

O Monica diz **O tipo está criado**.

:::note
Um novo tipo de perfil aparece na barra lateral de todos os cofres quando um de seus modelos é publicado. Até lá, não há nada de que um novo perfil possa partir, então o tipo fica fora de vista.
:::

Depois de salvo, um perfil aparece na sua lista e se abre em uma página própria, onde você pode lê-lo e corrigi-lo. @doc(profiles.add) mostra como.

## Reordene, desative ou exclua

- **Reordenar.** Arraste uma linha para mudar a ordem em que os tipos aparecem na barra lateral do cofre.
- **Desativar.** No tipo, desative **Podem ser criados novos registros deste tipo**. Ninguém pode adicionar novos, e os perfis existentes continuam.
- **Excluir.** Escolha **Excluir este tipo** e depois **Excluir o tipo**. Isso só funciona enquanto não existir nenhum perfil desse tipo. Caso contrário, o Monica diz **O tipo ainda contém registros e fica** e sugere desativá-lo.

## Próximos passos

- @doc(profiles.add, "Guarde o registro de um animal de estimação").
