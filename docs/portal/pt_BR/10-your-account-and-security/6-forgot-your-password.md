---
id: signin.forgot-password
title: Escolher uma nova senha quando você a esqueceu
description: Peça um link por e-mail que permite escolher uma nova senha e saiba quanto tempo o link dura e o que o Monica faz em seguida.
slug: esqueceu-a-senha
section: sua-conta-e-seguranca
last_updated: 2026-12-20
---

# Escolher uma nova senha quando você a esqueceu

Peça ao Monica um link por e-mail e use-o para escolher uma nova senha.

Se você só quer entrar, um link que faz você entrar é mais rápido: veja @doc(signin.magic-link).

::::steps
:::step title="Peça um link"
Na tela de entrada, escolha **Esqueceu a senha?** Digite seu **Endereço de e-mail** e escolha **Me envie um link**.

::screenshot{label="O formulário Esqueceu a senha, com um campo de endereço de e-mail e o botão Me envie um link" src="1-auth.password.new.webp"}
:::

:::step title="Abra o e-mail"
O Monica diz que um link está a caminho, se o endereço tiver uma conta. Abra o e-mail com o assunto **Escolha uma nova senha para o Monica** e escolha **Escolha uma nova senha**. O link funciona por uma hora.
:::

:::step title="Escolha a nova senha"
Digite-a em **Nova senha** e de novo em **Confirmar a senha**. Ela precisa ter pelo menos 12 caracteres, com letras maiúsculas e minúsculas, um número e um símbolo, e não pode ser uma senha conhecida por um vazamento de dados. Escolha **Alterar a minha senha**.
:::

:::step title="Entre"
O Monica diz **A sua senha foi alterada. Já dá para entrar com ela.** Entre com a nova senha.
:::
::::

O Monica então envia um e-mail com o assunto **A sua senha do Monica foi alterada**, para que você perceba se outra pessoa fez isso.

## O que saber

- **A mensagem é a mesma para todos.** O Monica confirma que um link está a caminho quer o endereço tenha uma conta ou não, para que ninguém use esta tela para descobrir quem está cadastrado.
- **Um link por minuto.** Pedir de novo logo em seguida não envia nada de novo. Espere um minuto.
- **Um link antigo deixa de funcionar.** Depois que a hora passa ou que você já usou o link, o Monica o recusa. Peça outro.
- **Você é desconectado dos outros lugares.** Alterar a senha desconecta você de todos os outros navegadores em que você estava conectado. Os apps conectados e as chaves de API continuam funcionando.

Se nenhum e-mail chegar, olhe na sua pasta de spam e peça de novo.
