---
id: reminders.how-they-work
title: Como os lembretes chegam até si
description: Perceba quando um lembrete é enviado, porque mantém o seu próprio fuso horário e o que o pode reter.
slug: como-os-lembretes-chegam-ate-si
section: lembretes-e-notificacoes
last_updated: 2026-09-29
---

# Como os lembretes chegam até si

Quando exatamente é avisado, em que canal, e o que pode reter um lembrete.

## Um lembrete e as suas datas

Um lembrete é uma regra: «O aniversário de Chandler, todos os anos a 8 de abril, às 9:00 hora de Nova Iorque». Cada dia em que a regra cai é uma data à parte, a que responde separadamente. Um lembrete que se repete tem muitas datas, e um lembrete que acontece uma só vez tem uma única data.

O Monica não guarda todas as datas futuras de uma vez. Todas as noites, planeia as datas que caem nos meses seguintes, 90 dias por predefinição, e acrescenta mais à medida que o tempo passa. É por isso que os **Lembretes** do cofre mostram os próximos meses e não os próximos dez anos.

Quando altera a programação de um lembrete, o Monica cancela as datas que tinha planeado e planeia novas a partir da nova regra. As datas a que já respondeu ficam como estavam.

## No dia

Uma data chega à sua hora local, no fuso horário do próprio lembrete. De poucos em poucos minutos, o Monica envia o que chegou à hora, uma vez em cada canal que ativou. Um lembrete para as 9:00 chega, portanto, às 9:00, ou alguns minutos depois.

Nada é enviado antes do dia. O Monica nunca o avisa uma semana antes de um aniversário: se quiser tempo para comprar uma prenda, adicione um segundo lembrete uma semana antes.

## Porque é que um lembrete mantém o seu próprio fuso horário

Cada lembrete é definido no fuso horário que escolheu quando o adicionou e mantém-no. Se se mudar de Nova Iorque para Londres, o lembrete do aniversário de Chandler continua a chegar às 9:00 hora de Nova Iorque, que são as 14:00 em Londres. O Monica faz isto para que uma data ligada a um lugar nunca se desvie porque viajou ou mudou uma definição. Edite o lembrete para lhe dar outro fuso.

## Quando um canal falha

Se um canal não aceita uma notificação, o Monica tenta de novo, até três tentativas no total por predefinição. Se nada passar nesse canal várias vezes seguidas, cinco por predefinição, o Monica desativa o canal e envia-lhe um e-mail com o assunto **Telegram foi desativado**, ou o nome do canal que falhou, e indica a resposta recebida. Nada se perde: corrija as definições, volte a ativar o canal e ele volta a enviar notificações. @doc(notifications.channels) mostra onde.

Os números desta página são predefinições. Quem gere o Monica que usa pode alterá-los.

## Horas de silêncio e um resumo diário

O Monica pode reter as notificações durante horas de silêncio, como a noite, e enviá-las quando essas horas terminam. Pode também juntar as notificações de um dia num só resumo, enviado à hora que escolher, em vez de uma mensagem para cada uma.

Ambas se definem hoje através da [API](/docs/api). Nenhum ecrã da aplicação as altera ainda.

## O que faz parar um lembrete

- **Responde à data.** Tudo o que ainda aguardava envio para essa data é descartado. @doc(reminders.answer) explica as respostas.
- **Elimina o lembrete.** Já não é enviado mais nada.
- **O contacto é eliminado.** Os lembretes dele param com ele.
- **A data que ele lia desaparece.** Um lembrete de aniversário para quando o aniversário é apagado, e pode construir-se um novo quando escrever de novo a data. Para também quando o campo sai do modelo do contacto, e recomeça por si quando o campo volta.
- **Nenhum canal está ativado.** O Monica continua a registar os seus lembretes, e só os vê quando abre a aplicação.

## Passos seguintes

- @doc(notifications.channels, "Escolher como é notificado").
- @doc(reminders.create, "Definir um lembrete").
