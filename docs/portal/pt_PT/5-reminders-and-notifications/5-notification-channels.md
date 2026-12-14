---
id: notifications.channels
title: Escolher como é notificado
description: Ative ou desative os canais na aplicação, por e-mail, Telegram e mensagem de texto, e envie um teste para ver o que chega.
slug: canais-de-notificacao
section: lembretes-e-notificacoes
last_updated: 2026-10-29
---

# Escolher como é notificado

Um canal é uma forma de o Monica chegar até si. Cada lembrete que chega à hora sai uma vez em cada canal que ativar, por isso escolhe os seus canais uma só vez, não para cada lembrete.

Para os ver, abra as suas definições e escolha **Notificações**.

::screenshot{label="O ecrã de definições Notificações, com Na aplicação e E-mail ambos ativados, cada um com um botão Enviar um teste e uma pré-visualização do que chega" src="1-settings.notifications.index.webp"}

## Os canais

- **Na aplicação.** Um cartão desliza no canto inferior direito da página em que estiver e fica lá até o dispensar. Só lhe chega enquanto está a usar o Monica. Está ativado desde o início.
- **E-mail.** Um e-mail por notificação, enviado para o endereço com que inicia sessão. Está ativado desde o início.
- **Telegram.** Uma mensagem numa conversa com o bot do Monica.
- **Mensagem de texto.** Uma mensagem de texto curta para um número de telefone que indicar.

O Telegram e as mensagens de texto só aparecem quando quem gere o seu Monica os configurou. Se não os vir, a sua instância não os oferece.

Cada canal envia os lembretes que chegam à hora, e o resumo diário se tiver pedido um.

## Ativar ou desativar um canal

Use o interruptor junto ao nome do canal. O Monica guarda a alteração de imediato.

Quando um canal é o único que ainda funciona, uma nota por baixo di-lo, porque desativá-lo significa que nada lhe chega. Pode na mesma desativá-lo: o Monica continua a registar os seus lembretes, e vê-os quando abre a aplicação.

## O que desativar o e-mail não impede

O canal E-mail envia apenas lembretes e o resumo diário. Os e-mails sobre a sua conta vão sempre para o endereço com que inicia sessão, diga o que disser este ecrã: links de início de sessão, alterações da palavra-passe, avisos de segurança e o e-mail a dizer que o Monica desativou um canal.

## Verificar que um canal funciona

Escolha **Enviar um teste** no canal. O Monica diz **Vai uma mensagem de teste a caminho** e envia uma apenas nesse canal. Se o canal a recusar, o Monica mostra o que veio de volta.

## Ligar o Telegram

::::steps
:::step title="Iniciar a ligação"
Em **Telegram**, escolha **Ligar o Telegram**. O Telegram abre uma conversa com o bot do Monica.
:::

:::step title="Iniciar a conversa"
No Telegram, inicie a conversa com o bot. O bot diz ao Monica para onde enviar, por isso não há nada para escrever.
:::

:::step title="Verificar a ligação"
De volta a **Notificações**, o Telegram diz **Ligado** e está ativado para si. Escolha **Enviar um teste**.
:::
::::

Para enviar para outra conversa do Telegram mais tarde, escolha **Ligar outra conversa**.

## Ligar um telefone para mensagens de texto

Um fornecedor de mensagens de texto aceita qualquer número, mesmo um errado, por isso o Monica pede-lhe que prove que o número é seu antes de enviar o que quer que seja.

::::steps
:::step title="Introduzir o número"
Em **Mensagem de texto**, escreva o seu número em **Número de telefone**, com o indicativo do país, como `+1 212 555 0120`.
:::

:::step title="Pedir um código"
Escolha **Enviem-me um código**. O Monica envia por mensagem de texto um código de seis dígitos para o número.
:::

:::step title="Escrever o código de volta"
Em **O código**, escreva o código e depois escolha **Confirmar**. Por predefinição, o código vale 10 minutos e tem cinco tentativas. Se expirou ou esgotou as tentativas, escolha **Enviar outro código**: o novo código substitui o antigo. Pode pedir uma vez por minuto, e três códigos no total para um mesmo número.
:::

:::step title="Ativá-lo"
Ative o canal e depois escolha **Enviar um teste**.
:::
::::

:::warning
Use um número que seja só seu. Quem puder ler as mensagens desse número lerá tudo o que o Monica lhe disser.
:::

## Remover um número ou uma conversa do Telegram

Quando mudar de telefone, ou deixar de usar o Telegram, escolha **Retirar a configuração** sob o canal. O Monica pede-lhe que confirme e depois apaga o número ou esquece a conversa e desativa o canal. Já não é enviado mais nada para lá, nem sequer uma notificação que estava à espera. Para voltar a usar o canal, configure-o desde o início.

Se as mensagens de texto já não forem oferecidas na sua conta, o aviso que diz que o seu número é mantido oferece **Retirar o número**.

## Quando o Monica desativa um canal

Se nada passar num canal várias vezes seguidas, o Monica desativa-o e envia-lhe um e-mail a dizê-lo. O canal passa então a dizer **Desligado depois de deixar de funcionar**, com o que veio de volta. Corrija a causa, como um número de telefone que mudou, e volte a ativá-lo. @doc(reminders.how-they-work) explica as novas tentativas.

## Horas de silêncio e um resumo diário

Reter as notificações à noite, ou juntar as notificações de um dia num só resumo, define-se hoje através da [API](/docs/api). Este ecrã ainda não as altera.

## Passos seguintes

- @doc(notifications.inbox, "Ler as notificações na aplicação").
- @doc(reminders.create, "Definir um lembrete") para experimentar os seus canais.
