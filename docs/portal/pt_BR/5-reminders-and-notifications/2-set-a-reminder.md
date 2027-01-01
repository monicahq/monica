---
id: reminders.create
title: Criar um lembrete
description: Peça ao Monica que avise você sobre uma pessoa em um dia e horário à sua escolha, uma vez ou em um calendário repetido.
slug: criar-um-lembrete
section: lembretes-e-notificacoes
last_updated: 2027-01-01
---

# Criar um lembrete

Peça ao Monica que avise você sobre algo ligado a uma pessoa, em um dia que você escolher, uma vez ou várias vezes.

Digamos que Joey tenha um teste de elenco na semana que vem e você queira se lembrar de perguntar como foi. Você adiciona um lembrete na página de Joey, e o Monica avisa você no dia.

Um lembrete adicionado aqui pertence a um contato. Um lembrete sobre uma tarefa é adicionado por um assistente ou um script, como @doc(tasks.overview) explica. O Monica avisa você no próprio dia, no horário que você escolher, uma vez em cada canal que você ativou. Ela nunca envia nada antes do dia.

## Aniversários e outras datas

Você não precisa desta página para um aniversário. Quando você escreve uma data na seção de um contato, como **Aniversário**, marque **Lembrar-me desta data**, e o Monica cria o lembrete a partir da própria data. @doc(start.first-contact) mostra como. Um lembrete criado assim acompanha a data: mude o aniversário, e o lembrete se move com ele. A mesma caixa fica sob cada data de um perfil, como o aniversário de um animal de estimação: @doc(profiles.add) mostra onde.

Use os passos abaixo para todo o resto.

## Adicione um lembrete

::::steps
:::step title="Abra o formulário"
Na página de Joey, escolha a aba **Vista geral**. No painel **Lembretes**, escolha **Adicionar**. Um formulário curto se abre no painel.

Para o formulário completo, escolha **Todos os lembretes de Joey** na parte de baixo do painel e depois **Adicionar um lembrete**.
:::

:::step title="Diga do que se trata"
Em **O que deve dizer** (**Do que devemos lembrar você?** no formulário curto), digite `Ask Joey how the audition went`. Este é o texto da notificação que você recebe.

::screenshot{label="O formulário Adicionar um lembrete, com O que deve dizer, Data, Hora local, Com que frequência e Fuso horário" src="1-contacts.reminders.new.webp"}
:::

:::step title="Escolha o dia"
Em **Data**, escolha o primeiro dia em que você quer ser avisado. Ele não pode estar no passado e, se você escolher hoje, o horário escolhido ainda precisa estar por vir.
:::

:::step title="Escolha a frequência"
Em **Com que frequência** (**Repetir** no formulário curto), escolha **Uma só vez**, **Toda semana**, **Todo mês** ou **Todo ano**. Para um lembrete repetido, **A cada** define o intervalo: **Todo mês** com `3` avisa você a cada três meses.
:::

:::step title="Escolha o horário"
Em **Hora local**, escolha a hora em que você quer ser avisado. O padrão é 9h. No formulário curto, escolha **Alterar** ao lado de **Horário do aviso** para ver a **Hora** e o fuso horário.
:::

:::step title="Adicione"
Escolha **Adicionar o lembrete**, ou **Adicionar lembrete** no formulário curto.
:::
::::

O Monica diz **O lembrete foi adicionado** e o lista no painel **Lembretes** do contato e em **Lembretes** do cofre.

## Fusos horários

Cada lembrete tem o próprio fuso horário, definido como o seu quando você o adiciona. Ele o mantém depois, mesmo que você mude o seu fuso horário ou viaje. Um lembrete para as 9h em Nova York chega às 9h em Nova York, onde quer que você esteja.

Escolha outro fuso em **Fuso horário** quando o dia pertencer a outro lugar, por exemplo o aniversário de um amigo do outro lado do mundo.

## Altere ou excluir um lembrete

Na página de lembretes do contato, abra o menu do lembrete e escolha **Editar**. Você pode alterar qualquer coisa do formulário. Mudar a data, o horário, o fuso horário ou a frequência cancela as datas que ainda estão por vir e planeja novas a partir do novo calendário. As respostas que você já deu são mantidas.

Um lembrete criado a partir de um campo de data não tem data própria para editar. Mude a data na seção do contato, ou desmarque **Lembrar-me desta data** para pará-lo.

:::warning
Excluir um lembrete o interrompe. Nada mais é enviado, e as datas que ainda aguardam uma resposta são descartadas. As respostas que você já deu são mantidas. O lembrete espera 30 dias na lixeira do cofre, de onde pode ser restaurado.
:::

Para excluí-lo, abra o menu do lembrete e escolha **Excluir** e depois **Eliminar o lembrete**.

## Experimente antes do dia

Para ver como um lembrete fica quando chega, abra **Lembretes** do cofre, escolha **Mais** no lembrete e depois **Enviar um teste para mim** e **Enviar**. O Monica o envia por e-mail na hora. Nada mais muda, e o verdadeiro ainda chega no dia.

## Próximos passos

- @doc(reminders.answer, "Responder ao lembrete") quando o dia chegar.
- @doc(notifications.channels, "Escolher como você é avisado").
