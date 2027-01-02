---
id: signin.password
title: Entrar com a sua senha
description: Entre com seu endereço de e-mail e sua senha, escolha se quer continuar conectado e entenda o que o Monica diz quando recusa.
slug: entrar-com-a-sua-senha
section: sua-conta-e-seguranca
last_updated: 2026-12-20
---

# Entrar com a sua senha

Entre com o endereço de e-mail e a senha que você escolheu ao criar sua conta.

::::steps
:::step title="Abra a tela de entrada"
Acesse o seu Monica, por exemplo monicahq.com. A tela **Bem-vindo de volta** se abre.

::screenshot{label="O formulário de entrada, com Endereço de e-mail, Senha, Continuar conectado por 30 dias, Esqueceu a senha? e Continuar" src="1-auth.login.new.webp"}
:::

:::step title="Informe seus dados"
Digite seu **Endereço de e-mail** e sua **Senha**.
:::

:::step title="Escolha se quer continuar conectado"
**Continuar conectado por … dias** já vem marcado. Ele mostra o número de dias em que o seu Monica mantém você conectado, 400 a menos que quem o administra tenha escolhido outro número. Deixe marcado em um computador que só você usa e desmarque em um computador compartilhado ou público.
:::

:::step title="Continue"
Escolha **Continuar**. Se você ativou a autenticação em dois passos, o Monica pede um código em seguida, como explica @doc(security.two-factor).
:::
::::

## Quando o Monica recusa

O Monica diz **Estas credenciais não correspondem aos nossos registros.** Ele diz a mesma coisa quando o endereço é desconhecido, quando a senha está errada ou quando a conta não pode ser usada. Isso é proposital: uma mensagem diferente revelaria a um estranho quais endereços têm uma conta.

Cada vez que alguém erra a senha de uma conta existente, o Monica envia um e-mail ao titular com o assunto **Tentativa de entrada malsucedida na sua conta Monica**. Se foi você, pode ignorá-lo. Se não foi, veja @doc(security.suspicious-activity).

Depois de cinco tentativas malsucedidas a partir do mesmo lugar para o mesmo endereço, o Monica deixa de aceitar tentativas por um momento e diz **Muitas tentativas de entrada. Tente de novo daqui a … segundos.** Espere e tente de novo.

## Outras formas de entrar

- @doc(signin.magic-link), se você prefere não digitar uma senha.
- @doc(signin.passkey), se você adicionou uma.
- @doc(signin.forgot-password), se você não se lembra mais dela.
