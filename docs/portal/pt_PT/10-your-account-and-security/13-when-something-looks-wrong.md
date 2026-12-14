---
id: security.suspicious-activity
title: Um e-mail diz que alguém iniciou sessão
description: Encontre o assunto de um e-mail de segurança do Monica, perceba o que significa e veja o que fazer se o início de sessão não foi seu.
slug: quando-algo-parece-errado
section: a-sua-conta-e-a-seguranca
last_updated: 2026-10-29
---

# Um e-mail diz que alguém iniciou sessão

O Monica envia-lhe um e-mail quando acontece algo à forma de entrar na sua conta. Na maior parte das vezes foi você. Esta página ajuda-o a perceber, e diz o que fazer quando não foi. Encontre abaixo o assunto do e-mail que recebeu.

## Tentativa de início de sessão falhada na sua conta Monica

Alguém escreveu o seu endereço e a palavra-passe errada. Se foi você, ignore. Se não foi, alguém conhece o seu endereço e está a tentar adivinhar: @doc(security.password, "altere a sua palavra-passe") para uma que não use em mais nenhum sítio e @doc(security.two-factor, "ative a autenticação em dois passos").

## Iniciou sessão no Monica sem palavra-passe

Alguém usou um link de início de sessão enviado para o seu endereço. Se não foi você, quem o fez pode ter acesso à sua caixa de correio. Proteja primeiro a sua conta de e-mail e depois altere a palavra-passe do Monica.

## Iniciou sessão no Monica com uma chave de acesso

Uma chave de acesso iniciou uma sessão. Se não foi você, remova as chaves de acesso que não reconhece, como mostra @doc(security.passkeys), e altere a sua palavra-passe.

## Iniciou sessão no Monica com Google

O nome do serviço varia: GitHub, Google, Apple, Microsoft, Facebook ou outro serviço que o seu Monica ofereça. Se não foi você, proteja a sua conta nesse serviço e depois desligue-o do Monica, como mostra @doc(signin.provider).

## Uma sessão iniciada a partir de um sítio novo na sua conta Monica

Iniciou-se sessão na sua conta a partir de um endereço de internet que o Monica não tinha visto no seu último início de sessão. O Monica compara apenas esse endereço com o anterior: não sabe nada sobre o dispositivo nem sobre o país. Uma viagem, uma VPN, um telemóvel novo ou até o seu fornecedor de internet mudar o seu endereço podem causá-lo, por isso muitas vezes não é nada. Se não reconhece a hora, altere a sua palavra-passe.

## Foi adicionada ou removida uma chave de acesso da sua conta Monica

Se não foi você, outra pessoa pode ter acedido à sua conta. Altere já a sua palavra-passe e remova qualquer chave de acesso que não reconheça.

## Foi definida, alterada ou removida uma palavra-passe

Os assuntos são **Foi definida uma palavra-passe na sua conta Monica**, **A sua palavra-passe Monica foi alterada** e **A sua palavra-passe Monica foi removida**. Se não foi você, @doc(signin.forgot-password, "peça um link para escolher uma nova palavra-passe") de imediato e verifique as suas chaves de acesso e os serviços ligados.

## O Google foi desligado da sua conta Monica

Um serviço deixou de iniciar a sua sessão. Mais nada mudou. Se não foi você, volte a ligá-lo nas suas definições de segurança.

## Proteger a sua conta

Se pensa que outra pessoa acedeu à sua conta:

1. @doc(security.password, "Altere a sua palavra-passe") para uma que não use em mais nenhum sítio.
2. Em **Segurança e acessos**, abra **Dispositivos** em **Onde tem sessão iniciada** e remova qualquer dispositivo que não reconheça. Ser-lhe-á pedido que inicie sessão de novo no pedido seguinte. Para terminar todas as sessões menos a que está a usar, escolha **Terminar sessão em todos os outros** e escreva a sua palavra-passe.
3. Remova qualquer chave de acesso, chave API ou assistente ligado que não reconheça, no mesmo sítio.
4. @doc(security.two-factor, "Ative a autenticação em dois passos").
5. Leia @doc(account.logs, "o registo da sua atividade") para ver o que foi feito.
