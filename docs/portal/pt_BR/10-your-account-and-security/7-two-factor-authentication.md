---
id: security.two-factor
title: Ativar a autenticação em dois passos
description: Adicione à sua entrada um código de seis dígitos de um aplicativo de autenticação, para que uma senha roubada sozinha não abra a sua conta.
slug: autenticacao-em-dois-passos
section: sua-conta-e-seguranca
last_updated: 2026-12-20
---

# Ativar a autenticação em dois passos

Uma senha pode ser adivinhada, reutilizada ou roubada. Com a autenticação em dois passos ativada, o Monica também pede um código de seis dígitos de um aplicativo no seu celular, um código que muda a cada trinta segundos e não pode ser tirado de você à distância. Quem descobrir sua senha ainda assim não consegue entrar sem o seu celular.

Você precisa de um aplicativo de autenticação no celular, e qualquer um serve. Uma chave de segurança faz o mesmo trabalho sem código, como explicado abaixo.

## Ative

::::steps
:::step title="Abra suas configurações de segurança"
Abra suas configurações e escolha **Segurança e acessos**. Em **Acesso**, abra **Autenticação em dois passos** e, ao lado de **Aplicação de autenticação**, escolha **Ativar**. O Monica pede primeiro que você confirme que é você.

::screenshot{label="A seção Autenticação em dois passos das configurações de segurança, com uma linha Aplicação de autenticação e o botão Ativar" src="1-settings.security.index.webp"}
:::

:::step title="Pareie o seu aplicativo"
No aplicativo de autenticação, adicione uma conta e aponte a câmera para o quadrado que o Monica mostra. Sem câmera, digite a chave exibida em **Não tem câmera? Digite isto no aplicativo.**
:::

:::step title="Comprove que funcionou"
Digite os seis dígitos que o aplicativo mostra em **Código de seis dígitos** e escolha **Ativar**.
:::

:::step title="Guarde seus códigos de recuperação"
O Monica mostra oito códigos de recuperação. Guarde-os agora: eles são mostrados uma única vez. @doc(security.recovery-codes) os explica.
:::
::::

Nada muda na sua conta até o código ser aceito, então você não corre o risco de se trancar para fora durante a configuração. Se o Monica disser **Esse código não está certo**, verifique se o aplicativo mostra o código atual e tente de novo.

## Entre com ela ativada

Depois da senha, de um link de entrada ou de um serviço externo, o Monica mostra **Falta um passo**. Digite o código que o aplicativo mostra em **Código de seis dígitos** e escolha **Verificar**.

O Monica não pede código depois de uma chave de acesso, porque ela já comprova que você tem o dispositivo e que consegue desbloqueá-lo.

Se você perdeu o celular, digite um dos seus códigos de recuperação no mesmo campo. Cada um funciona uma vez.

## Use uma chave de segurança em vez de um código

Uma chave de segurança é algo que você toca em vez de um código que digita: uma pequena chave USB ou NFC, ou o leitor de impressão digital ou o bloqueio de tela do seu computador ou celular. É um segundo passo depois da senha, exatamente como o aplicativo, e você pode usar um, o outro ou os dois.

Em **Segurança e acessos**, abra **Autenticação em dois passos** e, ao lado de **Chaves de segurança**, escolha **Adicionar uma chave de segurança**; depois siga o que o navegador pedir. A primeira chave que você adiciona ativa a autenticação em dois passos e fornece códigos de recuperação, do mesmo modo que o aplicativo.

Ao entrar, **Falta um passo** oferece **Usar uma chave de segurança ou uma chave de acesso**. Toque na chave, ou desbloqueie o dispositivo, quando o navegador pedir.

Se você remover sua última chave e nenhum aplicativo estiver pareado, a autenticação em dois passos é desativada e seus códigos de recuperação deixam de funcionar.

Uma chave de segurança apenas acrescenta um passo depois da senha. Uma chave de acesso substitui a senha e faz você entrar sozinha: @doc(security.passkeys) a explica.

## Desative

Em **Segurança e acessos**, abra **Autenticação em dois passos**, escolha **Desativar** e confirme.

:::warning
Desativar esquece o pareamento com o seu aplicativo e os seus códigos de recuperação. Só a senha volta a fazer você entrar, a menos que você tenha adicionado uma chave de segurança: o Monica continua pedindo essa chave, e os seus códigos de recuperação continuam funcionando. Para ativar de novo, você pareia o aplicativo outra vez desde o início.
:::

O Monica não envia e-mail quando você ativa ou desativa a autenticação em dois passos.
