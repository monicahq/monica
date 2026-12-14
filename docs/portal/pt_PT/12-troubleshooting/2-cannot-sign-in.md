---
id: troubleshoot.cannot-sign-in
title: Não consigo iniciar sessão
description: Associe a mensagem que o Monica mostra quando o início de sessão falha à sua causa e siga os passos para voltar à sua conta.
slug: nao-consigo-iniciar-sessao
section: resolucao-de-problemas
last_updated: 2026-09-29
---

# Não consigo iniciar sessão

Encontre abaixo a mensagem que o Monica mostra, ou o que vê.

## Estas credenciais não correspondem aos nossos registos.

O Monica mostra isto para uma palavra-passe errada, um endereço que não conhece e uma conta que não pode ser usada. Diz sempre a mesma coisa, seja qual for o caso, para que ninguém consiga descobrir que endereços têm conta.

1. Verifique se há um erro de escrita no endereço e se é aquele com que se registou.
2. Escreva a palavra-passe outra vez, atento às maiúsculas.
3. Se continuar sem conseguir entrar, @doc(signin.magic-link, "peça um link de início de sessão") ou @doc(signin.forgot-password, "escolha uma nova palavra-passe").
4. Se nenhum e-mail chegar, a sua conta pode ter sido desativada por quem gere o seu Monica. Pergunte-lhe. Em monicahq.com, contacte-nos.

## Demasiadas tentativas de início de sessão. Tente de novo dentro de … segundos.

Após cinco tentativas erradas para o mesmo endereço a partir do mesmo sítio, o Monica faz uma pausa. Espere o tempo indicado e tente de novo, ou peça antes um link de início de sessão.

## Esse link já não funciona. Peça outro.

Um link de início de sessão funciona uma só vez, durante alguns minutos, e um link de palavra-passe durante uma hora. Peça um novo e abra o e-mail mais recente. Abrir um mais antigo depois de pedir de novo não funciona.

## Esse código não está certo.

No ecrã **Falta um passo**:

- Verifique se está a ler o código do Monica na sua aplicação de autenticação e se ele não acabou de mudar.
- Verifique se o relógio do telemóvel está definido para acertar automaticamente. Um relógio com um minuto de diferença dá códigos errados.
- Se perdeu o telemóvel, escreva um dos seus códigos de recuperação. Consulte @doc(security.recovery-codes).

Se não tiver nem o telemóvel nem um código de recuperação, peça ajuda a quem gere o seu Monica. Em monicahq.com, contacte-nos.

## Isto demorou demasiado tempo. Inicie sessão outra vez.

O passo do código esperou demasiado tempo. Recomece a partir do ecrã de início de sessão.

## Não há botão de chave de acesso, ou diz que as chaves de acesso precisam de uma ligação segura

As chaves de acesso só funcionam através de uma ligação segura, um endereço que começa por `https`, e num navegador que as suporte. Inicie sessão de outra forma e pergunte a quem gere o seu Monica sobre a ligação segura.

## O botão Continuar com Google não aparece

Só aparecem os serviços que o seu Monica oferece. Se se registou com um e ele desapareceu, quem gere o seu Monica deixou de o oferecer. @doc(signin.forgot-password, "Escolha uma palavra-passe") com o endereço de e-mail da sua conta, ou peça um link de início de sessão.

## Já existe uma conta com esse endereço de e-mail.

Tentou iniciar sessão com um serviço cujo endereço já tem uma conta. Inicie sessão da forma habitual e depois ligue o serviço a partir das suas definições de segurança, como mostra @doc(signin.provider).

## A minha sessão termina logo a seguir

Se inicia sessão e volta ao ecrã de início de sessão, a sua conta pode ter sido desativada. Pergunte a quem gere o seu Monica. Em monicahq.com, contacte-nos.
