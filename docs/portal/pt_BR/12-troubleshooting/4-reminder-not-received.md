---
id: troubleshoot.reminder-not-received
title: Um lembrete não chegou
description: Siga as verificações em ordem, da data e do fuso horário do lembrete até os seus canais, para descobrir por que ele não chegou.
slug: lembrete-nao-recebido
section: solucao-de-problemas
last_updated: 2026-09-29
---

# Um lembrete não chegou

Siga estas verificações em ordem. Cada uma diz onde olhar. @doc(reminders.how-they-work) explica todo o caminho de um lembrete até a sua caixa de entrada.

## 1. O lembrete existe e está ativo?

Abra a página do contato e depois **Todos os lembretes sobre …**, no fim do painel **Lembretes**. Abra o lembrete.

- **A página dele diz que está parado**, por exemplo **Nada é enviado enquanto o registro estiver excluído** ou **Este lembrete não tem data para seguir**. O contato dele foi excluído, ou a data que ele lia foi apagada ou retirada do modelo. @doc(reminders.answer) lista cada caso e o que fazer.
- **A data ainda não está listada.** O Monica planeja as datas dos próximos meses a cada noite. Um lembrete que você acabou de adicionar para um dia distante pode ainda não mostrar a data.

## 2. A data já foi respondida?

Quando uma data é marcada como **Lembrei** ou **Esqueci**, nada mais é enviado para ela. Olhe no **Histórico** do lembrete.

## 3. Era o dia e a hora certos?

Um lembrete chega no dia dele, na hora local dele, no fuso horário dele, e nunca antes. Um lembrete definido para as 9h em Nova York chega às 15h em Paris. Abra o lembrete com **Editar** para ver o **Fuso horário**, como @doc(reminders.create) explica.

## 4. Há um canal ativado e funcionando?

Abra suas configurações e escolha **Notificações**.

- **Todos os canais estão desativados.** O Monica registra o lembrete, mas não envia nada. Ative um.
- **Um canal diz que foi desativado.** Nada passou por ele várias vezes seguidas, então o Monica parou de usá-lo e enviou um e-mail a você. Corrija a causa e ative-o de novo. Veja @doc(notifications.channels).
- **Escolha Enviar um teste** em um canal. Se o teste chegar, o canal funciona.

## 5. Ele foi enviado?

Nas suas configurações, escolha **Registros** e depois **E-mails enviados**. Um e-mail de lembrete aparece listado com o texto do lembrete. Se ele estiver ali, o problema está entre o Monica e a sua caixa de entrada: veja @doc(troubleshoot.no-email).

Você também pode enviar uma cópia para si agora: em **Lembretes** do cofre, escolha **Mais** no lembrete e depois **Enviar um teste para mim**.

## 6. Horas de silêncio e resumo diário

Se você definiu horas de silêncio ou um resumo diário pela API, um lembrete pode esperar até o fim das horas de silêncio, ou chegar dentro do resumo na hora que você escolheu.

## Para quem administra a instância

Os lembretes precisam de duas coisas rodando o tempo todo:

- **O agendador**, a cada minuto. Ele planeja as datas a cada noite e envia o que está no prazo a cada cinco minutos.
- **Um worker de fila** que atenda as filas `high` e `low`.

Se o agendador não roda, nenhum lembrete é enviado, e as mensagens de teste continuam funcionando, o que facilita não perceber.
