---
id: reminders.how-they-work
title: Como os lembretes chegam até você
description: Saiba quando um lembrete é enviado, por que ele mantém o próprio fuso horário e o que pode retê-lo.
slug: como-os-lembretes-chegam-ate-voce
section: lembretes-e-notificacoes
last_updated: 2026-09-29
---

# Como os lembretes chegam até você

Quando exatamente você é avisado, em qual canal e o que pode reter um lembrete.

## Um lembrete e suas datas

Um lembrete é uma regra: “O aniversário de Chandler, todo ano em 8 de abril, às 9h, horário de Nova York”. Cada dia em que a regra cai é uma data própria, que você responde separadamente. Um lembrete que se repete tem muitas datas, e um lembrete que acontece uma vez tem uma única data.

O Monica não guarda todas as datas futuras de uma vez. A cada noite, ela planeja as datas que caem nos meses seguintes, 90 dias por padrão, e acrescenta mais com o passar do tempo. É por isso que **Lembretes** do cofre mostra os próximos meses, e não os próximos dez anos.

Quando você muda o calendário de um lembrete, o Monica cancela as datas que havia planejado e planeja novas a partir da nova regra. As datas que você já respondeu continuam como estavam.

## No dia

Uma data vence no horário local dela, no fuso horário do próprio lembrete. A cada poucos minutos, o Monica envia o que venceu, uma vez em cada canal que você ativou. Um lembrete para as 9h chega, portanto, às 9h, ou poucos minutos depois.

Nada é enviado antes do dia. O Monica nunca avisa você uma semana antes de um aniversário: se quiser tempo para comprar um presente, adicione um segundo lembrete uma semana antes.

## Por que um lembrete mantém o próprio fuso horário

Cada lembrete é definido no fuso horário que você escolheu quando o adicionou e o mantém. Se você se mudar de Nova York para Londres, o lembrete do aniversário de Chandler continua chegando às 9h, horário de Nova York, que são 14h em Londres. O Monica faz isso para que uma data ligada a um lugar nunca se desloque porque você viajou ou mudou uma configuração. Edite o lembrete para dar a ele outro fuso.

## Quando um canal falha

Se um canal não aceita uma notificação, o Monica tenta de novo, até três tentativas no total por padrão. Se nada passar nesse canal várias vezes seguidas, cinco por padrão, o Monica desativa o canal e envia um e-mail a você com o assunto **Telegram foi desativado**, ou o nome do canal que falhou, dizendo o que foi devolvido. Nada se perde: corrija as configurações, ative o canal de novo, e ele volta a levar as notificações. @doc(notifications.channels) mostra onde.

Os números desta página são padrões. Quem administra o Monica que você usa pode alterá-los.

## Horas de silêncio e um resumo diário

O Monica pode reter as notificações durante horas de silêncio, como a noite, e enviá-las quando essas horas terminam. Ela também pode reunir as notificações de um dia em um único resumo, enviado na hora que você escolher, em vez de uma mensagem para cada uma.

As duas coisas são definidas hoje pela [API](/docs/api). Ainda não há tela no aplicativo que as altere.

## O que faz um lembrete parar

- **Você responde à data.** Tudo o que ainda esperava para ser enviado para essa data é descartado. @doc(reminders.answer) explica as respostas.
- **Você exclui o lembrete.** Nada mais é enviado.
- **O contato está excluído.** Os lembretes dele param com ele.
- **A data que ele lia desaparece.** Um lembrete de aniversário é interrompido quando o aniversário é apagado, e um novo pode ser criado quando você escreve a data de novo. Ele também é interrompido quando o campo sai do modelo do contato e recomeça sozinho quando o campo volta.
- **Nenhum canal está ativado.** O Monica continua registrando seus lembretes, e você os vê só quando abre o aplicativo.

## Próximos passos

- @doc(notifications.channels, "Escolher como você é avisado").
- @doc(reminders.create, "Criar um lembrete").
