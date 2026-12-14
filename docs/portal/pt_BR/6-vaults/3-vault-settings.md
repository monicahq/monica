---
id: vaults.settings
title: Alterar o nome, a cor, o modelo padrão e as seções de um cofre
description: Renomeie um cofre, mude a cor e a descrição dele, escolha o modelo do qual os novos contatos partem e escolha quais seções ele mostra.
slug: configuracoes-do-cofre
section: cofres
last_updated: 2026-11-25
---

# Alterar o nome, a cor, o modelo padrão e as seções de um cofre

Cada cofre tem as próprias configurações: como se chama, a cor, o modelo do qual os novos contatos dele partem e quais seções ele mostra.

Essas configurações ficam na aba **Geral**. A aba **Lixeira**, ao lado, guarda o que você excluiu do cofre: @doc(vaults.trash) a explica.

Para abri-las, vá ao cofre e escolha **Definições do cofre** na barra lateral dele.

::screenshot{label="A tela Definições do cofre do cofre Pessoal, com Como este cofre se chama, Do que parte um novo contato, O que este cofre mostra e Excluir este cofre" src="1-vaults.settings.index.webp"}

## Renomeie-o ou mude a cor

::::steps
:::step title="Altere os detalhes"
Em **Como este cofre se chama**, altere o **Nome**, a **Descrição** ou a **Cor**.
:::

:::step title="Salve"
Escolha **Salvar as alterações** sob esse painel.
:::
::::

O Monica diz **O cofre está salvo**. O novo nome e a nova cor aparecem na hora no seletor de cofres e em **Os seus cofres**. Nada dentro do cofre muda.

## Escolha do que parte um novo contato

Um modelo decide quais abas, seções e campos a página de um contato tem. Cada cofre tem um modelo padrão para novos contatos, e **Adicionar alguém** o usa, a menos que você escolha outro no formulário. @doc(concepts.model) explica os modelos.

::::steps
:::step title="Escolha o modelo"
Em **Do que parte um novo contato**, abra **Modelo padrão**. A lista agrupa as versões publicadas de cada um dos seus modelos de contato e marca a mais nova como **(a mais recente)**.
:::

:::step title="Salve"
Escolha **Salvar as alterações** sob esse painel.
:::
::::

O Monica diz **O modelo foi salvo**. Apenas os contatos que você adicionar a partir de agora partem dele: os contatos que já estão no cofre mantêm o modelo em que foram escritos. Para mover um deles para outra versão, veja @doc(contacts.edit).

Apenas as versões publicadas aparecem na lista. Um rascunho em que você ainda trabalha não é oferecido até você publicá-lo.

Se você excluir um modelo que um cofre usa como padrão, o cofre fica sem um. O formulário de novo contato então diz **Este cofre não tem modelo do qual um contato novo possa partir** até você escolher outro padrão aqui.

## Escolha quais seções o cofre mostra

A barra lateral de um cofre tem três seções abaixo de **Painel**, **Lembretes** e **Definições do cofre**:

| Seção | O que ela guarda |
| --- | --- |
| **Pessoas** | Os contatos do cofre, os tipos de registro que você inventou e os grupos dele |
| **Coisas** | Os bens do cofre. Ela só aparece quando a sua conta tem um tipo de bem |
| **Conhecimento** | As notas e listas do cofre |

Se você nunca usa uma delas neste cofre, pode ocultá-la.

::::steps
:::step title="Mexa nos interruptores"
Em **O que este cofre mostra**, desligue cada seção que você não usa. A palavra ao lado de cada interruptor diz **Visível** ou **Oculto**.
:::

:::step title="Salve"
Escolha **Salvar as alterações** sob esse painel.
:::
::::

O Monica diz **O cofre está salvo**. As seções ocultas saem da barra lateral deste cofre, e uma seção **Pessoas** oculta também sai da pesquisa: as pessoas deste cofre não são encontradas pela pesquisa dele, nem quando você pesquisa todos os cofres. As barras laterais dos seus outros cofres não são afetadas.

Ocultar uma seção não exclui nada e nunca é uma forma de manter algo privado:

- Um contato, um bem ou uma nota ainda se abre a partir de um link, de um lembrete ou de um favorito.
- A API e os assistentes que você conecta ainda leem e alteram tudo o que está na seção.
- Ligar o interruptor de novo e salvar traz a seção de volta como estava.

## Próximos passos

- @doc(vaults.delete, "Excluir um cofre") de que você não precisa mais.
- @doc(contacts.add, "Adicionar uma pessoa") com o novo padrão.
