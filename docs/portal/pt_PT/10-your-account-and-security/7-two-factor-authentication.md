---
id: security.two-factor
title: Ativar a autenticação em dois passos
description: Acrescente ao seu início de sessão um código de seis dígitos de uma aplicação de autenticação, para que uma palavra-passe roubada, por si só, não abra a sua conta.
slug: autenticacao-em-dois-passos
section: a-sua-conta-e-a-seguranca
last_updated: 2026-12-20
---

# Ativar a autenticação em dois passos

Uma palavra-passe pode ser adivinhada, reutilizada ou roubada. Com a autenticação em dois passos ativa, o Monica pede também um código de seis dígitos de uma aplicação no seu telemóvel, um código que muda a cada trinta segundos e não pode ser obtido à distância. Quem descobrir a sua palavra-passe continua sem conseguir iniciar sessão sem o seu telemóvel.

Precisa de uma aplicação de autenticação no telemóvel, e qualquer uma serve. Uma chave de segurança faz o mesmo trabalho sem código, como se explica mais abaixo.

## Ativar

::::steps
:::step title="Abrir as definições de segurança"
Abra as suas definições e escolha **Segurança e acessos**. Em **Acesso**, abra **Autenticação em dois passos** e, junto a **Aplicação de autenticação**, escolha **Ativar**. O Monica pede-lhe primeiro que confirme que é você.

::screenshot{label="A secção Autenticação em dois passos das definições de segurança, com uma linha Aplicação de autenticação e o respetivo botão Ativar" src="1-settings.security.index.webp"}
:::

:::step title="Emparelhar a aplicação"
Na sua aplicação de autenticação, adicione uma conta e aponte a câmara para o quadrado que o Monica mostra. Sem câmara, escreva a chave indicada em **Não tem câmara? Escreva antes isto na aplicação.**
:::

:::step title="Provar que funcionou"
Escreva os seis dígitos que a aplicação mostra em **Código de seis dígitos** e escolha **Ativar**.
:::

:::step title="Guardar os códigos de recuperação"
O Monica mostra oito códigos de recuperação. Guarde-os agora: só são mostrados uma vez. @doc(security.recovery-codes) explica-os.
:::
::::

Nada muda na sua conta enquanto o código não for aceite, por isso não se pode bloquear a si próprio durante a configuração. Se o Monica disser **Esse código não está certo**, verifique se a aplicação mostra o código atual e tente de novo.

## Iniciar sessão com a opção ativa

Depois da palavra-passe, de um link de início de sessão ou de um serviço externo, o Monica mostra **Falta um passo**. Escreva o código que a aplicação mostra em **Código de seis dígitos** e escolha **Verificar**.

O Monica não pede um código depois de uma chave de acesso, porque uma chave de acesso já prova que tem o dispositivo e que o consegue desbloquear.

Se perdeu o telemóvel, escreva um dos seus códigos de recuperação no mesmo campo. Cada um funciona uma só vez.

## Usar uma chave de segurança em vez de um código

Uma chave de segurança é algo em que toca, em vez de um código que escreve: uma pequena chave USB ou NFC, ou o leitor de impressões digitais ou o bloqueio de ecrã do computador ou do telemóvel. É um segundo passo depois da palavra-passe, exatamente como a aplicação, e pode usar uma, a outra, ou ambas.

Em **Segurança e acessos**, abra **Autenticação em dois passos** e, junto a **Chaves de segurança**, escolha **Adicionar uma chave de segurança** e siga o que o navegador pedir. A primeira chave que adicionar ativa a autenticação em dois passos e dá-lhe códigos de recuperação, tal como a aplicação.

Quando inicia sessão, **Falta um passo** oferece **Usar uma chave de segurança ou uma chave de acesso**. Toque na chave, ou desbloqueie o dispositivo, quando o navegador pedir.

Se remover a sua última chave e não houver nenhuma aplicação emparelhada, a autenticação em dois passos desativa-se e os seus códigos de recuperação deixam de funcionar.

Uma chave de segurança apenas acrescenta um passo depois da palavra-passe. Uma chave de acesso substitui a palavra-passe e inicia a sua sessão por si só: @doc(security.passkeys) explica-o.

## Desativar

Em **Segurança e acessos**, abra **Autenticação em dois passos**, escolha **Desativar** e confirme.

:::warning
Desativar esquece o emparelhamento com a sua aplicação e os seus códigos de recuperação. A palavra-passe sozinha volta a iniciar a sua sessão, a menos que tenha adicionado uma chave de segurança: o Monica continua a pedi-la, e os seus códigos de recuperação continuam a funcionar. Para a ativar de novo, tem de emparelhar a aplicação outra vez desde o início.
:::

O Monica não envia nenhum e-mail quando ativa ou desativa a autenticação em dois passos.
