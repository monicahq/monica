---
id: security.password
title: Alterar, definir ou remover sua senha
description: Altere sua senha quando você a conhece, defina uma se a sua conta não tem nenhuma, ou remova-a e conte com outras formas de entrar.
slug: sua-senha
section: sua-conta-e-seguranca
last_updated: 2026-12-20
---

# Alterar, definir ou remover sua senha

Abra suas configurações e escolha **Segurança e acessos**. Em **Acesso**, abra **Senha**. Ela mostra o que se aplica à sua conta: um formulário para alterá-la, um formulário para definir uma ou uma forma de removê-la. Cada mudança pede que você confirme que é você, com sua senha, uma chave de acesso ou um link que o Monica envia por e-mail, e depois disso o Monica deixa você em paz por três horas, por padrão.

Escolha uma que você não use em nenhum outro lugar. Uma senha longa é melhor do que uma complicada.

## Altere sua senha

::::steps
:::step title="Informe a atual"
Digite-a em **Senha atual**.

::screenshot{label="A seção Senha das configurações de segurança, com campos para a senha atual, a nova e a confirmação, e um botão Salvar" src="1-settings.security.index.webp"}
:::

:::step title="Informe a nova"
Digite-a em **Nova senha** e de novo em **Confirme a nova senha**. Ela precisa ter pelo menos 12 caracteres, com letras maiúsculas e minúsculas, um número e um símbolo, e não pode ser uma senha conhecida por um vazamento de dados.
:::

:::step title="Salve"
Escolha **Salvar**.
:::
::::

O Monica diz **A sua senha foi alterada.** Você continua conectado, e a nova senha é a que você digita da próxima vez. O Monica envia um e-mail com o assunto **A sua senha do Monica foi alterada**. **Última alteração** abaixo do formulário indica quando você a alterou pela última vez.

Alterar a senha desconecta você de todos os outros navegadores em que você estava conectado. Os apps conectados e as chaves de API continuam funcionando.

Se você esqueceu a senha atual, siga @doc(signin.forgot-password).

## Defina uma senha

Uma conta criada com um serviço externo ou com uma chave de acesso não tem senha. A linha **Senha** diz então **Não definida** e, uma vez aberta, **Esta conta não tem senha.** Para adicionar uma, digite-a em **Nova senha** e **Confirme a nova senha**, seguindo as mesmas regras, e escolha **Definiu uma senha**.

O Monica diz **A sua senha foi definida.** e envia um e-mail com o assunto **Uma senha foi definida na sua conta Monica**.

## Remova sua senha

Uma senha é a única coisa que alguém pode capturar de você por phishing. Se você entra com uma chave de acesso ou com um serviço externo, pode dispensá-la.

::::steps
:::step title="Comece"
Escolha **Remover a senha**.
:::

:::step title="Confirme"
Leia o aviso e escolha **Remover a senha** de novo. Para desistir, escolha **Manter a minha senha**.
:::
::::

O Monica diz **A sua senha foi removida.** e envia um e-mail com o assunto **A sua senha do Monica foi removida**. Suas chaves de acesso, um serviço conectado e um link enviado para o seu endereço de e-mail continuam fazendo você entrar. Você pode definir uma senha de novo a qualquer momento.

A opção só aparece quando a sua conta tem outra forma de entrada. Caso contrário, o Monica recusa, por exemplo: **Adicione primeiro uma chave de acesso. Remover a sua senha sem ter uma deixaria apenas um link enviado por e-mail.**
