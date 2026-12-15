---
id: troubleshoot.reminder-not-received
title: Um lembrete não chegou
description: Percorra as verificações por ordem, da data e do fuso horário do lembrete até aos seus canais, para descobrir porque não chegou.
slug: lembrete-nao-recebido
section: resolucao-de-problemas
last_updated: 2026-09-29
---

# Um lembrete não chegou

Percorra estas verificações por ordem. Cada uma diz onde procurar. @doc(reminders.how-they-work) explica todo o caminho, do lembrete até à sua caixa de entrada.

## 1. O lembrete existe e está ativo?

Abra a página do contacto e depois **Todos os lembretes sobre …** no fundo do painel **Lembretes**. Abra o lembrete.

- **A página dele diz que está parado**, por exemplo **Nada é enviado enquanto o registo estiver eliminado** ou **Este lembrete não tem nenhuma data a seguir**. O contacto foi eliminado, ou a data que ele lia foi apagada ou retirada do modelo. @doc(reminders.answer) lista cada caso e o que fazer.
- **A data ainda não está listada.** O Monica planeia as datas dos meses seguintes todas as noites. Um lembrete que acabou de adicionar para um dia muito distante pode ainda não mostrar a data.

## 2. A data já foi respondida?

Quando uma data é marcada com **Lembrei-me** ou **Esqueci-me**, nada mais é enviado para ela. Veja o **Histórico** do lembrete.

## 3. Era o dia e a hora certos?

Um lembrete chega no seu dia, à sua hora local, no seu próprio fuso horário, e nunca antes. Um lembrete definido para as 9h00 em Nova Iorque chega às 15h00 em Paris. Abra o lembrete com **Editar** para ver o seu **Fuso horário**, como explica @doc(reminders.create).

## 4. Há um canal ativado e a funcionar?

Abra as suas definições e escolha **Notificações**.

- **Todos os canais estão desativados.** O Monica regista o lembrete mas não envia nada. Ative um.
- **Um canal diz que foi desativado.** Nada passou por ele várias vezes seguidas, por isso o Monica deixou de o usar e enviou-lhe um e-mail. Corrija a causa e volte a ativá-lo. Consulte @doc(notifications.channels).
- **Escolha Enviar um teste** num canal. Se o teste chegar, o canal funciona.

## 5. Chegou a sair?

Nas suas definições, escolha **Registos** e depois **E-mails enviados**. Um e-mail de lembrete está listado sob o texto do lembrete. Se estiver lá, o problema está entre o Monica e a sua caixa de entrada: consulte @doc(troubleshoot.no-email).

Também pode enviar uma cópia a si próprio agora: nos **Lembretes** do cofre, escolha **Mais** no lembrete e depois **Enviar-me um teste**.

## 6. Horas de silêncio e resumo diário

Se definiu horas de silêncio ou um resumo diário através da API, um lembrete pode esperar até as horas de silêncio terminarem, ou chegar dentro do resumo à hora que escolheu.

## Para quem gere a instância

Os lembretes precisam de duas coisas sempre em execução:

- **O agendador**, todos os minutos. Planeia as datas todas as noites e envia, de cinco em cinco minutos, o que está previsto.
- **Um processo de filas** que sirva as filas `high` e `low`.

Se o agendador não for executado, nenhum lembrete é alguma vez enviado, e as mensagens de teste continuam a funcionar, o que torna fácil não dar por isso.
