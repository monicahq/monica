---
id: signin.password
title: Iniciar sessão com a palavra-passe
description: Inicie sessão com o seu endereço de e-mail e a sua palavra-passe, escolha se quer manter a sessão iniciada e perceba o que o Monica diz quando recusa.
slug: iniciar-sessao-com-a-palavra-passe
section: a-sua-conta-e-a-seguranca
last_updated: 2026-12-20
---

# Iniciar sessão com a palavra-passe

Inicie sessão com o endereço de e-mail e a palavra-passe que escolheu quando criou a sua conta.

::::steps
:::step title="Abrir o ecrã de início de sessão"
Aceda ao seu Monica, por exemplo monicahq.com. Abre-se o ecrã **Bem-vindo de volta**.

::screenshot{label="O formulário de início de sessão, com Endereço de e-mail, Palavra-passe, Manter a sessão iniciada durante 30 dias, Esqueceu-se da palavra-passe? e Prosseguir" src="1-auth.login.new.webp"}
:::

:::step title="Indicar os seus dados"
Escreva o seu **Endereço de e-mail** e a sua **Palavra-passe**.
:::

:::step title="Escolher se quer manter a sessão iniciada"
**Manter a sessão iniciada durante … dias** já vem assinalado. Mostra o número de dias durante os quais o seu Monica mantém a sua sessão iniciada, 400 a menos que quem o administra tenha escolhido outro número. Deixe-o assinalado num computador que só você utilize e desassinale-o num computador partilhado ou público.
:::

:::step title="Prosseguir"
Escolha **Prosseguir**. Se ativou a autenticação em dois passos, o Monica pede-lhe a seguir um código, como explica @doc(security.two-factor).
:::
::::

## Quando o Monica recusa

O Monica diz **Estas credenciais não correspondem aos nossos registos.** Diz o mesmo quando o endereço é desconhecido, quando a palavra-passe está errada ou quando a conta não pode ser utilizada. É de propósito: uma mensagem diferente revelaria a um desconhecido quais são os endereços que têm conta.

De cada vez que alguém erra a palavra-passe numa conta existente, o Monica envia ao titular um e-mail com o assunto **Tentativa de início de sessão falhada na sua conta Monica**. Se foi você, pode ignorá-lo. Se não foi, consulte @doc(security.suspicious-activity).

Depois de cinco tentativas falhadas a partir do mesmo local para o mesmo endereço, o Monica deixa de aceitar tentativas durante um momento e diz **Demasiadas tentativas de início de sessão. Tente de novo dentro de … segundos.** Aguarde e tente de novo.

## Outras formas de entrar

- @doc(signin.magic-link) se preferir não escrever uma palavra-passe.
- @doc(signin.passkey) se adicionou uma.
- @doc(signin.forgot-password) se já não se lembra dela.
