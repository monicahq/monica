---
id: customise.profile-types
title: Criar um tipo de perfil
description: Crie um tipo de perfil para coisas que não são pessoas, como plantas ou empresas, ao lado dos Animais integrados.
slug: tipos-de-perfil
section: modelos-e-personalizacao
last_updated: 2026-12-20
---

# Criar um tipo de perfil

Um perfil guarda o registo de algo que não é uma pessoa. O Monica dá-lhe um tipo para começar, **Animais**, e pode criar outros, como **Plantas** ou **Empresas**. @doc(profiles.add) explica os perfis, e @doc(concepts.model) como se combinam com os contactos.

Abra as suas definições e, em **Contactos e tipos**, escolha **Contactos e mais**. **Contactos** está listado em primeiro lugar, marcado como **Integrado**: é o tipo que todos os cofres mantêm, e não pode ser eliminado.

## Criar um tipo de perfil

::::steps
:::step title="Abrir o formulário"
Escolha **Criar um tipo de perfil**.
:::

:::step title="Dar-lhe nome"
Em **Nome, singular**, escreva `Planta` e, em **Nome, plural**, escreva `Plantas`. O **Slug** é feito a partir do nome se o deixar vazio.

::screenshot{label="O formulário Criar um tipo de registo, com os nomes no singular e no plural, o slug, os seletores de ícone e de cor e a caixa de disponibilidade" src="1-settings.entityTypes.new.webp"}
:::

:::step title="Escolher o aspeto"
Escolha um **Ícone** e uma **Cor**. Marcam este tipo de perfil na barra lateral do cofre.
:::

:::step title="Criá-lo"
Deixe **Podem ser criados novos registos deste tipo** ativado e escolha **Criar o tipo**.
:::
::::

O Monica diz **O tipo está criado**.

:::note
Um novo tipo de perfil aparece na barra lateral de todos os cofres assim que um dos seus modelos é publicado. Até lá, não há nada de onde um novo perfil possa partir, por isso o tipo fica fora de vista.
:::

Depois de guardado, um perfil aparece na sua lista e abre-se numa página própria, onde o pode ler e corrigir. @doc(profiles.add) mostra como.

## Reordenar, desativar ou eliminar

- **Reordenar.** Arraste uma linha para mudar a ordem em que os tipos aparecem na barra lateral do cofre.
- **Desativar.** No tipo, desative **Podem ser criados novos registos deste tipo**. Ninguém pode adicionar novos, e os perfis existentes ficam.
- **Eliminar.** Escolha **Eliminar este tipo** e depois **Eliminar o tipo**. Isto só funciona enquanto não existir nenhum perfil desse tipo. Caso contrário, o Monica diz **O tipo ainda contém registos e fica** e sugere desativá-lo.

## Passos seguintes

- @doc(profiles.add, "Guarde o registo de um animal de estimação").
