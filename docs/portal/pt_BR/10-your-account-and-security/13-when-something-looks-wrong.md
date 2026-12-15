---
id: security.suspicious-activity
title: Um e-mail diz que alguém entrou
description: Encontre o assunto de um e-mail de segurança do Monica, entenda o que ele significa e veja o que fazer se a entrada não foi sua.
slug: quando-algo-parece-errado
section: sua-conta-e-seguranca
last_updated: 2026-10-29
---

# Um e-mail diz que alguém entrou

O Monica envia um e-mail quando algo acontece com o caminho de entrada da sua conta. Na maioria das vezes foi você. Esta página ajuda a distinguir e diz o que fazer quando não foi. Encontre abaixo o assunto do e-mail que você recebeu.

## Tentativa de entrada malsucedida na sua conta Monica

Alguém digitou seu endereço e uma senha errada. Se foi você, ignore. Se não, alguém conhece seu endereço e está tentando adivinhar: @doc(security.password, "altere sua senha") para uma que você não use em nenhum outro lugar e @doc(security.two-factor, "ative a autenticação em dois passos").

## Você entrou no Monica sem senha

Alguém usou um link de entrada enviado ao seu endereço. Se não foi você, quem o fez pode ter acesso à sua caixa de e-mail. Proteja primeiro sua conta de e-mail e depois altere sua senha do Monica.

## Você entrou no Monica com uma chave de acesso

Uma chave de acesso fez a entrada. Se não foi você, remova as chaves de acesso que não reconhece, como mostra @doc(security.passkeys), e altere sua senha.

## Você entrou no Monica com Google

O nome do serviço varia: GitHub, Google, Apple, Microsoft, Facebook ou outro serviço que o seu Monica ofereça. Se não foi você, proteja sua conta nesse serviço e depois desconecte-o do Monica, como mostra @doc(signin.provider).

## Uma entrada de um lugar novo na sua conta Monica

Sua conta foi acessada a partir de um endereço de internet que o Monica não tinha visto na sua última entrada. O Monica compara apenas esse endereço com o anterior: ele não sabe nada sobre o dispositivo nem sobre o país. Uma viagem, uma VPN, um celular novo ou até o seu provedor de internet mudando seu endereço podem causar isso, então muitas vezes não é nada. Se você não reconhece o horário, altere sua senha.

## Uma chave de acesso foi adicionada ou removida da sua conta Monica

Se não foi você, outra pessoa pode ter acessado sua conta. Altere sua senha agora e remova qualquer chave de acesso que não reconheça.

## Uma senha foi definida, alterada ou removida

Os assuntos são **Uma senha foi definida na sua conta Monica**, **A sua senha do Monica foi alterada** e **A sua senha do Monica foi removida**. Se não foi você, @doc(signin.forgot-password, "peça um link para escolher uma nova senha") imediatamente e verifique suas chaves de acesso e os serviços conectados.

## O Google foi desconectado da sua conta Monica

Um serviço deixou de fazer você entrar. Nada mais mudou. Se não foi você, conecte-o de novo a partir das suas configurações de segurança.

## Proteja sua conta

Se você acha que outra pessoa acessou sua conta:

1. @doc(security.password, "Altere sua senha") para uma que você não use em nenhum outro lugar.
2. Em **Segurança e acessos**, abra **Dispositivos**, em **Onde você está conectado**, e remova qualquer dispositivo que não reconheça. Ele será convidado a entrar de novo na próxima solicitação. Para encerrar todas as sessões, menos a que você está usando, escolha **Sair de todos os outros** e digite sua senha.
3. Remova qualquer chave de acesso, chave de API ou assistente conectado que não reconheça, no mesmo lugar.
4. @doc(security.two-factor, "Ative a autenticação em dois passos").
5. Leia @doc(account.logs, "seu registro de atividade") para ver o que foi feito.
