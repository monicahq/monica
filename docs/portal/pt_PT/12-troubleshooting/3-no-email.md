---
id: troubleshoot.no-email
title: Não recebo e-mails
description: Verifique a pasta de spam, o endereço e o registo de E-mails enviados para descobrir porque um e-mail de início de sessão, de palavra-passe ou de lembrete não chegou.
slug: nao-recebo-e-mails
section: resolucao-de-problemas
last_updated: 2026-12-20
---

# Não recebo e-mails

Um e-mail que esperava do Monica não chegou: um link de início de sessão, um link de palavra-passe, uma confirmação ou um lembrete.

## Verificar do seu lado

1. **Espere um minuto.** Os e-mails podem demorar um instante.
2. **Veja na pasta de spam**, e em qualquer outra pasta em que o seu programa de e-mail arrume as mensagens.
3. **Verifique o endereço.** Abra as suas definições e escolha **Perfil**. O Monica escreve para o endereço mostrado aí, e só para esse.
4. **Peça de novo.** Um link novo substitui o antigo, por isso abra o e-mail mais recente.

## Verificar se o Monica o enviou

Se consegue iniciar sessão, abra as suas definições, escolha **Registos** e veja **E-mails enviados**. @doc(account.logs) explica-o.

- **O e-mail está listado como Entregue.** O seu fornecedor de e-mail aceitou-o. Veja outra vez no spam, ou pergunte ao seu fornecedor de e-mail.
- **Está listado como Devolvido.** Não pôde ser entregue. Verifique o endereço no seu perfil.
- **Está listado como A caminho.** O Monica enviou-o. Algumas instâncias nunca sabem o que aconteceu a seguir, por isso isto pode ficar assim mesmo para um e-mail que chegou.
- **Não está listado de todo.** Nunca foi enviado. A secção seguinte é para quem gere o seu Monica.

## Para quem gere a instância

Quando não sai nenhum e-mail, verifique isto, por ordem:

1. **Um processo de filas está em execução e serve as filas `high` e `low`.** Todos os e-mails que o Monica envia esperam na fila `high`, exceto a mensagem de teste de um canal de notificação, que sai logo, e o resumo diário e o e-mail Manter contacto, que saem da fila `low`. Sem um processo a tratar essas filas, nada é enviado.
2. **Um serviço de correio está configurado.** Verifique as definições de correio da instância, no ambiente ou no ecrã de configuração do administrador.
3. **O sistema de envio não está a escrever no registo.** Com o sistema de envio `log`, os e-mails são escritos no registo da aplicação em vez de serem enviados. Isto é útil numa máquina de desenvolvimento, e nunca o que se quer em utilização.

Um e-mail de lembrete precisa também de que o agendador seja executado todos os minutos, como explica @doc(troubleshoot.reminder-not-received).

Em monicahq.com, contacte-nos se um e-mail que espera continuar a não chegar.
