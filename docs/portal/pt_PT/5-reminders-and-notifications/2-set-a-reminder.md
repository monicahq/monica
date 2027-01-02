---
id: reminders.create
title: Definir um lembrete
description: Peça ao Monica para lhe falar de uma pessoa num dia e hora à sua escolha, uma só vez ou de forma repetida.
slug: definir-um-lembrete
section: lembretes-e-notificacoes
last_updated: 2027-01-01
---

# Definir um lembrete

Peça ao Monica para lhe falar de algo relacionado com uma pessoa, num dia à sua escolha, uma só vez ou repetidamente.

Imagine que Joey tem uma audição na próxima semana e quer lembrar-se de lhe perguntar como correu. Adiciona um lembrete na página de Joey, e o Monica avisa-o nesse dia.

Um lembrete que adiciona aqui pertence a um contacto. Um lembrete sobre uma tarefa é adicionado por um assistente ou um script, como explica @doc(tasks.overview). O Monica avisa-o no próprio dia, à hora que escolher, uma vez em cada canal que ativou. Nunca envia nada antes do dia.

## Aniversários e outras datas

Não precisa desta página para um aniversário. Quando escreve uma data numa secção de um contacto, como **Aniversário**, assinale **Lembrar-me desta data**, e o Monica constrói o lembrete a partir da própria data. @doc(start.first-contact) mostra como. Um lembrete construído assim segue a data: mude o aniversário e o lembrete muda com ele. A mesma caixa existe sob cada data de um perfil, como o aniversário de um animal: @doc(profiles.add) mostra onde.

Use os passos abaixo para tudo o resto.

## Adicionar um lembrete

::::steps
:::step title="Abrir o formulário"
Na página de Joey, escolha o separador **Vista geral**. No painel **Lembretes**, escolha **Adicionar**. Abre-se um formulário curto no painel.

Para o formulário completo, escolha **Todos os lembretes sobre Joey** no fim do painel e depois **Adicionar um lembrete**.
:::

:::step title="Dizer do que se trata"
Em **O que deve dizer** (**De que devemos lembrá-lo?** no formulário curto), escreva `Perguntar ao Joey como correu a audição`. Este é o texto da notificação que recebe.

::screenshot{label="O formulário Adicionar um lembrete, com O que deve dizer, Data, Hora local, Com que frequência e Fuso horário" src="1-contacts.reminders.new.webp"}
:::

:::step title="Escolher o dia"
Em **Data**, escolha o primeiro dia em que quer ser avisado. Não pode ser no passado, e se escolher hoje, a hora que escolher ainda tem de estar por chegar.
:::

:::step title="Escolher a frequência"
Em **Com que frequência** (**Repetir** no formulário curto), escolha **Uma só vez**, **Todas as semanas**, **Todos os meses** ou **Todos os anos**. Para um lembrete repetido, **A cada** define o intervalo: **Todos os meses** com `3` avisa-o de três em três meses.
:::

:::step title="Escolher a hora"
Em **Hora local**, escolha a hora a que quer ser avisado. A hora predefinida é 9:00. No formulário curto, escolha **Alterar** junto a **Hora do aviso** para ver a **Hora** e o fuso horário.
:::

:::step title="Adicioná-lo"
Escolha **Adicionar o lembrete**, ou **Adicionar lembrete** no formulário curto.
:::
::::

O Monica diz **O lembrete foi adicionado** e lista-o no painel **Lembretes** do contacto e nos **Lembretes** do cofre.

## Fusos horários

Cada lembrete tem o seu próprio fuso horário, definido como o seu quando o adiciona. Mantém esse fuso depois, mesmo que mude o seu fuso horário mais tarde ou viaje. Um lembrete para as 9:00 em Nova Iorque chega às 9:00 em Nova Iorque, esteja onde estiver.

Escolha outro fuso em **Fuso horário** quando o dia pertencer a outro lugar, por exemplo o aniversário de um amigo do outro lado do mundo.

## Alterar ou eliminar um lembrete

Na página de lembretes do contacto, abra o menu do lembrete e escolha **Editar**. Pode alterar tudo no formulário. Alterar a data, a hora, o fuso horário ou a frequência cancela as datas que ainda estão por vir e planeia novas a partir da nova programação. As respostas que já deu são mantidas.

Um lembrete construído a partir de um campo de data não tem uma data própria para editar. Altere antes a data na secção do contacto, ou desassinale **Lembrar-me desta data** para o parar.

:::warning
Eliminar um lembrete interrompe-o. Já não é enviado mais nada, e as datas que ainda aguardam resposta são descartadas. As respostas que já deu são mantidas. O lembrete espera 30 dias na Reciclagem do cofre, de onde pode ser restaurado.
:::

Para o eliminar, abra o menu do lembrete e escolha **Eliminar** e depois **Eliminar o lembrete**.

## Experimentá-lo antes do dia

Para ver o aspeto de um lembrete quando chega, abra os **Lembretes** do cofre, escolha **Mais** no lembrete e depois **Enviar-me um teste** e **Enviar**. O Monica envia-lho por e-mail de imediato. Nada mais muda, e o verdadeiro continua a chegar no dia.

## Passos seguintes

- @doc(reminders.answer, "Responder ao lembrete") quando o dia chegar.
- @doc(notifications.channels, "Escolher como é notificado").
