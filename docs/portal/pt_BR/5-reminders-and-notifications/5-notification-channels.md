---
id: notifications.channels
title: Escolher como você é avisado
description: Ative ou desative os canais no aplicativo, e-mail, Telegram e mensagem de texto, e envie um teste para ver o que chega.
slug: escolher-como-voce-e-avisado
section: lembretes-e-notificacoes
last_updated: 2026-10-29
---

# Escolher como você é avisado

Um canal é uma maneira de o Monica alcançar você. Cada lembrete que vence sai uma vez em cada canal que você ativou, então você escolhe seus canais uma única vez, e não para cada lembrete.

Para vê-los, abra suas configurações e escolha **Notificações**.

::screenshot{label="A tela de configurações Notificações, com No aplicativo e E-mail ativados, cada um com um botão Enviar um teste e uma prévia do que chega" src="1-settings.notifications.index.webp"}

## Os canais

- **No aplicativo.** Um cartão desliza no canto inferior direito da página em que você estiver e fica até você dispensá-lo. Ele só alcança você enquanto você usa o Monica. Já vem ativado.
- **E-mail.** Um e-mail por notificação, enviado ao endereço com que você entra. Já vem ativado.
- **Telegram.** Uma mensagem em uma conversa com o bot do Monica.
- **Mensagem de texto.** Uma mensagem de texto curta para um número de telefone que você informa.

O Telegram e as mensagens de texto só aparecem quando quem administra o seu Monica os configurou. Se você não os vê, sua instância não os oferece.

Cada canal leva os lembretes que vencem e o resumo diário, se você pediu um.

## Ative ou desativar um canal

Use o interruptor ao lado do nome do canal. O Monica salva a mudança na hora.

Quando um canal é o único que ainda funciona, uma nota sob ele avisa, porque desativá-lo significa que nada chega até você. Você ainda pode desativá-lo: o Monica continua registrando seus lembretes, e você os vê quando abre o aplicativo.

## O que desativar o e-mail não impede

O canal E-mail leva apenas os lembretes e o resumo diário. Os e-mails sobre a sua conta sempre vão para o endereço com que você entra, seja qual for o estado desta tela: links de acesso, trocas de senha, avisos de segurança e o e-mail dizendo que o Monica desativou um canal.

## Verifique se um canal funciona

Escolha **Enviar um teste** no canal. O Monica diz **Uma mensagem de teste está a caminho** e envia uma somente nesse canal. Se o canal a recusar, o Monica mostra o que foi devolvido.

## Conecte o Telegram

::::steps
:::step title="Inicie a conexão"
Em **Telegram**, escolha **Conectar o Telegram**. O Telegram abre uma conversa com o bot do Monica.
:::

:::step title="Inicie a conversa"
No Telegram, inicie a conversa com o bot. O bot diz ao Monica para onde enviar, então não há nada a digitar.
:::

:::step title="Confira a conexão"
De volta a **Notificações**, o Telegram diz **Conectado** e está ativado para você. Escolha **Enviar um teste**.
:::
::::

Para enviar a outra conversa do Telegram mais tarde, escolha **Conectar outra conversa**.

## Conecte um telefone para mensagens de texto

Um provedor de mensagens de texto aceita qualquer número, até um errado, então o Monica pede que você prove que o número é seu antes de enviar qualquer coisa.

::::steps
:::step title="Informe o número"
Em **Mensagem de texto**, digite seu número em **Número de telefone**, com o código do país, como `+1 212 555 0120`.
:::

:::step title="Peça um código"
Escolha **Me envie um código**. O Monica envia por mensagem de texto um código de seis dígitos para o número.
:::

:::step title="Digite o código de volta"
Em **O código**, digite o código e escolha **Confirmar**. Por padrão, o código vale por 10 minutos, e você tem cinco tentativas. Se ele expirou ou você usou todas as tentativas, escolha **Enviar outro código**: o novo código substitui o antigo. Você pode pedir uma vez por minuto, e três códigos no total para um mesmo número.
:::

:::step title="Ative o canal"
Ative o canal e depois escolha **Enviar um teste**.
:::
::::

:::warning
Use um número que seja só seu. Qualquer pessoa que consiga ler as mensagens dele lerá tudo o que o Monica disser a você.
:::

## Remova um número ou uma conversa do Telegram

Quando você troca de telefone ou deixa de usar o Telegram, escolha **Retirar a configuração** sob o canal. O Monica pede que você confirme, depois apaga o número ou esquece a conversa e desativa o canal. Nada mais é enviado para lá, nem uma notificação que estava esperando. Para usar o canal de novo, configure-o desde o início.

Se as mensagens de texto não são mais oferecidas na sua conta, o aviso que diz que o seu número foi mantido oferece **Retirar o número**.

## Quando o Monica desativa um canal

Se nada passar em um canal várias vezes seguidas, o Monica o desativa e envia um e-mail avisando. O canal então diz **Desligado depois de parar de funcionar**, com o que foi devolvido. Corrija a causa, como um número de telefone que mudou, e ative-o de novo. @doc(reminders.how-they-work) explica as novas tentativas.

## Horas de silêncio e um resumo diário

Reter as notificações à noite, ou reunir as notificações de um dia em um único resumo, é definido hoje pela [API](/docs/api). Esta tela ainda não as altera.

## Próximos passos

- @doc(notifications.inbox, "Ler as notificações no aplicativo").
- @doc(reminders.create, "Criar um lembrete") para experimentar seus canais.
