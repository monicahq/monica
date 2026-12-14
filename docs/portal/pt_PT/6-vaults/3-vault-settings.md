---
id: vaults.settings
title: Alterar o nome, a cor, o modelo por omissão e as secções de um cofre
description: Mude o nome de um cofre, altere a sua cor e descrição, escolha o modelo de que partem os novos contactos e escolha que secções mostra.
slug: alterar-o-nome-a-cor-o-modelo-por-omissao-e-as-seccoes-de-um-cofre
section: cofres
last_updated: 2026-11-25
---

# Alterar o nome, a cor, o modelo por omissão e as secções de um cofre

Cada cofre tem as suas próprias definições: como se chama, a sua cor, o modelo de que partem os novos contactos e que secções mostra.

Estas definições encontram-se no separador **Geral**. O separador **Reciclagem** ao lado contém o que eliminou do cofre: @doc(vaults.trash) explica-o.

Para as abrir, vá ao cofre e escolha **Definições do cofre** na sua barra lateral.

::screenshot{label="O ecrã Definições do cofre do cofre Pessoal, com Como este cofre se chama, Do que parte um novo contacto, O que este cofre mostra e Eliminar este cofre" src="1-vaults.settings.index.webp"}

## Mudar o nome ou a cor

::::steps
:::step title="Alterar os detalhes"
Em **Como este cofre se chama**, altere o **Nome**, a **Descrição** ou a **Cor**.
:::

:::step title="Guardar"
Escolha **Guardar as alterações** sob esse painel.
:::
::::

O Monica diz **O cofre está guardado**. O novo nome e a nova cor aparecem de imediato no seletor de cofres e em **Os seus cofres**. Nada dentro do cofre muda.

## Escolher o ponto de partida de um novo contacto

Um modelo decide que separadores, secções e campos tem a página de um contacto. Cada cofre tem um modelo por omissão para novos contactos, e **Adicionar alguém** usa-o a menos que escolha outro no formulário. @doc(concepts.model) explica os modelos.

::::steps
:::step title="Escolher o modelo"
Em **Do que parte um novo contacto**, abra **Modelo por omissão**. A lista agrupa as versões publicadas de cada um dos seus modelos de contacto e marca a mais recente com **(a mais recente)**.
:::

:::step title="Guardar"
Escolha **Guardar as alterações** sob esse painel.
:::
::::

O Monica diz **O modelo foi guardado**. Só os contactos que adicionar a partir de agora partem dele: os contactos que já estão no cofre mantêm o modelo em que foram escritos. Para passar um deles para outra versão, veja @doc(contacts.edit).

Só as versões publicadas aparecem na lista. Um rascunho em que ainda está a trabalhar não é oferecido até o publicar.

Se eliminar um modelo que um cofre usa como predefinido, o cofre fica sem nenhum. O formulário de um novo contacto diz então **Este cofre não tem modelo de onde partir para um contacto novo** até escolher aqui outro modelo por omissão.

## Escolher que secções o cofre mostra

A barra lateral de um cofre tem três secções abaixo de **Painel**, **Lembretes** e **Definições do cofre**:

| Secção | O que contém |
| --- | --- |
| **Pessoas** | Os contactos do cofre, os tipos de registos que inventou e os seus grupos |
| **Coisas** | Os bens do cofre. Só aparece quando a sua conta tem um tipo de bem |
| **Conhecimento** | As notas e listas do cofre |

Se nunca usar uma delas neste cofre, pode escondê-la.

::::steps
:::step title="Mexer nos interruptores"
Em **O que este cofre mostra**, desative cada secção que não usa. A palavra junto a cada interruptor diz **Visível** ou **Escondido**.
:::

:::step title="Guardar"
Escolha **Guardar as alterações** sob esse painel.
:::
::::

O Monica diz **O cofre está guardado**. As secções escondidas saem da barra lateral deste cofre, e uma secção **Pessoas** escondida sai também da pesquisa: as pessoas deste cofre não são encontradas a partir da sua pesquisa, nem quando pesquisa todos os cofres. As barras laterais dos seus outros cofres não são afetadas.

Esconder uma secção não elimina nada, e nunca é uma forma de manter algo privado:

- Um contacto, um bem ou uma nota continua a abrir a partir de uma ligação, de um lembrete ou de um marcador.
- A API e os assistentes que ligar continuam a ler e a alterar tudo o que está na secção.
- Voltar a ativar o interruptor e guardar traz a secção de volta como estava.

## Passos seguintes

- @doc(vaults.delete, "Eliminar um cofre") de que já não precisa.
- @doc(contacts.add, "Adicionar uma pessoa") com o novo modelo por omissão.
