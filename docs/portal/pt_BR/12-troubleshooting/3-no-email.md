---
id: troubleshoot.no-email
title: Não estou recebendo e-mails
description: Confira sua pasta de spam, seu endereço e o registro de E-mails enviados para descobrir por que um e-mail de entrada, de senha ou de lembrete não chegou.
slug: sem-e-mail
section: solucao-de-problemas
last_updated: 2026-12-20
---

# Não estou recebendo e-mails

Um e-mail que você esperava do Monica não chegou: um link de entrada, um link de senha, uma confirmação ou um lembrete.

## Conferir do seu lado

1. **Espere um minuto.** Os e-mails podem demorar um pouco.
2. **Olhe na pasta de spam** e em qualquer outra pasta em que o seu programa de e-mail classifica as mensagens.
3. **Confira o endereço.** Abra suas configurações e escolha **Perfil**. O Monica escreve para o endereço mostrado ali, e apenas para esse.
4. **Peça de novo.** Um novo link substitui o antigo, então abra o e-mail mais recente.

## Conferir se o Monica o enviou

Se você consegue entrar, abra suas configurações, escolha **Registros** e veja **E-mails enviados**. @doc(account.logs) explica.

- **O e-mail aparece como Entregue.** Seu provedor de e-mail o aceitou. Olhe de novo no spam ou pergunte ao seu provedor de e-mail.
- **Ele aparece como Devolvido.** Não foi possível entregá-lo. Confira o endereço no seu perfil.
- **Ele aparece como A caminho.** O Monica o enviou. Algumas instâncias nunca ficam sabendo o que aconteceu depois, então isso pode continuar assim mesmo para um e-mail que chegou.
- **Ele não aparece de forma alguma.** Ele nunca foi enviado. A próxima seção é para quem administra o seu Monica.

## Para quem administra a instância

Quando nenhum e-mail sai, confira estes pontos, em ordem:

1. **Um worker de fila está rodando e atende as filas `high` e `low`.** Todo e-mail que o Monica envia espera na fila `high`, exceto a mensagem de teste de um canal de notificação, que sai na hora, e o resumo diário e o e-mail Manter contato, que saem da fila `low`. Sem um worker processando essas filas, nada é enviado.
2. **Um serviço de e-mail está configurado.** Confira as configurações de e-mail da instância, no ambiente ou na tela de configuração do administrador.
3. **O mailer não está gravando no log.** Com o mailer `log`, os e-mails são gravados no log da aplicação em vez de enviados. Isso é útil em uma máquina de desenvolvimento e nunca é o que você quer em uso.

Um e-mail de lembrete também precisa que o agendador rode a cada minuto, como @doc(troubleshoot.reminder-not-received) explica.

No monicahq.com, entre em contato conosco se um e-mail que você espera continuar não chegando.
