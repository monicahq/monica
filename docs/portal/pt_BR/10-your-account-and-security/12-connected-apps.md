---
id: security.assistants
title: Gerenciar seus apps conectados
description: Veja todos os apps que você autorizou a acessar sua conta, o app Monica em um celular ou um assistente de IA, e desconecte os que não usa mais.
slug: apps-conectados
section: sua-conta-e-seguranca
last_updated: 2026-12-10
---

# Gerenciar seus apps conectados

Alguns apps acessam sua conta pedindo que você entre e os aprove, em vez de usar uma chave de API: o app Monica no celular ou um assistente de IA como Claude ou ChatGPT. Cada aprovação é uma conexão. O app age em seu nome até sair, ficar 30 dias sem uso ou você desconectá-lo.

Todo app entra da mesma maneira. O Monica abre a página de entrada dele, você entra como sempre faz e então o Monica pergunta **Conectar** seguido do nome do app, com o endereço para o qual vai mandar você de volta. Escolha **Permitir** apenas se foi você quem iniciou a conexão, já que um app dá o nome que quer a si mesmo. O Monica pergunta isso toda vez que um app se conecta, mesmo um que você já permitiu antes.

Para conectar o app do celular, veja @doc(security.mobile-app). O [guia do MCP](/docs/mcp) explica como conectar um assistente.

## Veja seus apps conectados

Abra suas configurações e escolha **Segurança e acessos**. Em **O que age em seu nome**, abra **Apps conectados**. A lista mostra cada conexão, a mais recente primeiro. Seu celular, por exemplo, aparece como **Pixel 9**, seguido de **Monica para celular**, do que ele pode fazer, de quando se conectou e de quando foi usado pela última vez. Um assistente aparece com o próprio nome. Quando nada está conectado, diz **Nenhum app conectado**.

Cada entrada é uma conexão própria. Dois celulares são duas linhas, e um assistente que você conectou duas vezes também são duas linhas. Um app que usa uma chave de API é listado em **Chaves API**. Veja @doc(security.api-keys).

:::note
Um assistente que você conectou antes de as conexões serem listadas aparece como uma única linha para todo o seu acesso. Ele continua funcionando, e desconectá-lo corta tudo isso.
:::

## Desconecte um app

Faça isso quando perder um celular, vendê-lo ou deixar de usar um assistente.

:::warning
O app perde o acesso na hora e precisa pedir a você de novo antes de poder voltar.
:::

::::steps
:::step title="Comece"
Escolha **Desconectar** no app.
:::

:::step title="Confirme"
O Monica diz que o app perde o acesso na hora e que suas outras conexões continuam como estão. Escolha **Desconectar**. O Monica pede primeiro que você confirme que é você.
:::
::::

O Monica diz que o app foi desconectado. Seus outros celulares, seus assistentes e suas chaves de API continuam funcionando. Sair da conta no próprio app faz o mesmo para aquela conexão.

## Quando um assistente relata um problema

Quando uma ferramenta do Monica falha, está ausente ou induz um assistente ao erro, o assistente pode enviar um relatório aos administradores do seu Monica, para que eles corrijam a ferramenta. Pede-se a ele que descreva seu pedido com as próprias palavras e que deixe de fora nomes, datas e outros detalhes dos seus cofres. O relatório indica de qual conta veio.

Cada relatório aparece no registro da sua conta, e a chamada aparece na sua atividade das integrações.

## Veja o que um app ou uma chave fez

Abra suas configurações, escolha **Segurança e acessos**, abra **Apps conectados** e escolha **Ver atividade das integrações**. A lista mostra cada solicitação que uma chave de API, um app conectado ou um assistente fez à sua conta, a mais recente primeiro, incluindo o que ele apenas leu e o que o Monica recusou. Escolha **Atividade** ao lado de uma chave ou de um app para ver somente as solicitações dele.

Cada solicitação indica qual chave ou app a fez, o que pediu, como terminou e quanto tempo levou. Abra-a para ver o endereço de internet de onde veio e as alterações que fez, que também aparecem em @doc(account.logs). Um app ou uma chave que você removeu mantém o nome aqui, marcado como **Não está mais conectado**.

O Monica guarda apenas os identificadores dos registros que uma solicitação citou, nunca o que ela enviou ou recebeu. As solicitações são removidas depois de 90 dias, ou do prazo que a sua instância definir.
