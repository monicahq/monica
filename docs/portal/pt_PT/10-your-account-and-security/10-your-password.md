---
id: security.password
title: Alterar, definir ou remover a palavra-passe
description: Altere a sua palavra-passe quando a conhece, defina uma se a sua conta não tiver nenhuma, ou remova-a e confie noutras formas de iniciar sessão.
slug: a-sua-palavra-passe
section: a-sua-conta-e-a-seguranca
last_updated: 2026-12-20
---

# Alterar, definir ou remover a palavra-passe

Abra as suas definições e escolha **Segurança e acessos**. Em **Acesso**, abra **Palavra-passe**. Mostra o que se aplica à sua conta: um formulário para a alterar, um formulário para definir uma, ou uma forma de a remover. Cada alteração pede-lhe primeiro que confirme que é você, com a palavra-passe, uma chave de acesso ou um link que o Monica lhe envia por e-mail, e depois disso o Monica não volta a perguntar durante três horas, por omissão.

Escolha uma que não use em mais nenhum sítio. Uma palavra-passe longa é melhor do que uma complicada.

## Alterar a palavra-passe

::::steps
:::step title="Indicar a palavra-passe atual"
Escreva-a em **Palavra-passe atual**.

::screenshot{label="A secção Palavra-passe das definições de segurança, com campos para a palavra-passe atual, a nova e a confirmada e um botão Guardar" src="1-settings.security.index.webp"}
:::

:::step title="Indicar a nova"
Escreva-a em **Nova palavra-passe** e outra vez em **Confirme a nova palavra-passe**. Tem de ter pelo menos 12 carateres, com letras maiúsculas e minúsculas, um número e um símbolo, e não pode ser uma palavra-passe conhecida de uma fuga de dados.
:::

:::step title="Guardar"
Escolha **Guardar**.
:::
::::

O Monica diz **A sua palavra-passe foi alterada.** A sua sessão continua iniciada e a nova palavra-passe é a que vai escrever da próxima vez. O Monica envia-lhe um e-mail com o assunto **A sua palavra-passe Monica foi alterada**. **Última alteração** por baixo do formulário indica quando a alterou pela última vez.

Alterar a palavra-passe termina a sua sessão em todos os outros navegadores onde a tinha iniciada. As aplicações ligadas e as chaves API continuam a funcionar.

Se se esqueceu da palavra-passe atual, siga antes @doc(signin.forgot-password).

## Definir uma palavra-passe

Uma conta criada com um serviço externo ou com uma chave de acesso não tem palavra-passe. A linha **Palavra-passe** diz então **Não definida** e, depois de aberta, **Esta conta não tem palavra-passe.** Para adicionar uma, escreva-a em **Nova palavra-passe** e **Confirme a nova palavra-passe**, seguindo as mesmas regras, e escolha **Definiu uma palavra-passe**.

O Monica diz **A sua palavra-passe foi definida.** e envia-lhe um e-mail com o assunto **Foi definida uma palavra-passe na sua conta Monica**.

## Remover a palavra-passe

Uma palavra-passe é a única coisa que alguém lhe pode roubar por phishing. Se inicia sessão com uma chave de acesso ou com um serviço externo, pode passar sem ela.

::::steps
:::step title="Começar"
Escolha **Remover a palavra-passe**.
:::

:::step title="Confirmar"
Leia o aviso e escolha outra vez **Remover a palavra-passe**. Para desistir, escolha **Manter a minha palavra-passe**.
:::
::::

O Monica diz **A sua palavra-passe foi removida.** e envia-lhe um e-mail com o assunto **A sua palavra-passe Monica foi removida**. As suas chaves de acesso, um serviço ligado e um link enviado para o seu endereço de e-mail continuam a iniciar a sua sessão. Pode voltar a definir uma palavra-passe a qualquer momento.

A opção só aparece quando a sua conta tem outra forma de entrar. Caso contrário, o Monica recusa, por exemplo: **Adicione primeiro uma chave de acesso. Remover a sua palavra-passe sem ter uma deixaria apenas um link enviado por e-mail.**
