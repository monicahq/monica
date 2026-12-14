---
id: security.passkeys
title: Adicionar e remover chaves de acesso
description: Adicione uma chave de acesso à sua conta, dê a ela um nome que você reconheça e remova-a quando não usar mais aquele dispositivo.
slug: chaves-de-acesso
section: sua-conta-e-seguranca
last_updated: 2026-11-01
---

# Adicionar e remover chaves de acesso

Uma chave de acesso fica guardada no seu celular, no seu computador ou em uma chave de segurança, e é desbloqueada pela sua impressão digital, pelo seu rosto ou pelo PIN do dispositivo. Não há nada para digitar, então nada pode ser capturado por phishing. Depois de adicionar uma, você pode @doc(signin.passkey, "entrar com ela").

As chaves de acesso precisam de uma conexão segura, um endereço que começa com `https`. Sem uma, a linha **Chaves de acesso** das suas configurações de segurança diz **Indisponível** e, uma vez aberta, explica o motivo e não oferece mais nada.

## Adicione uma chave de acesso

::::steps
:::step title="Abra suas configurações de segurança"
Abra suas configurações e escolha **Segurança e acessos**.
:::

:::step title="Adicione-a"
Abra **Chaves de acesso**, em **Acesso**, e escolha **Adicionar uma chave de acesso**. O Monica pede primeiro que você confirme que é você.
:::

:::step title="Confirme no dispositivo"
O navegador ou o dispositivo pede que você crie a chave de acesso, com sua impressão digital, seu rosto ou o bloqueio dele.
:::
::::

A chave de acesso aparece na lista com o nome do dispositivo em que está, a data em que foi adicionada e a do último uso. O Monica envia um e-mail com o assunto **Uma chave de acesso foi adicionada à sua conta Monica**.

Se você fechar a solicitação do dispositivo, o Monica diz **Nenhuma chave de acesso foi adicionada. A solicitação foi descartada.** Se este dispositivo já tem uma, ele diz **Este dispositivo já tem uma chave de acesso aqui.**

## Renomeie uma chave de acesso

Escolha **Renomear** na chave de acesso, digite um nome que você reconheça, como `Work laptop`, e escolha **Salvar**.

## Remova uma chave de acesso

Escolha **Retirar** na chave de acesso e, em seguida, **Retirar** de novo para confirmar. Aquele dispositivo deixa de fazer você entrar. O Monica envia um e-mail com o assunto **Uma chave de acesso foi removida da sua conta Monica**.

:::warning
Se for a sua última chave de acesso e a sua conta não tiver senha, um link enviado para o seu endereço de e-mail passa a ser a única forma de entrar. O Monica avisa você antes de removê-la. Defina antes uma senha, como mostra @doc(security.password), se quiser outra forma de entrada.
:::

## Entre somente com chaves de acesso

Com uma chave de acesso em um dispositivo que você possui, você pode remover a senha por completo, e assim não sobra nada para ser capturado por phishing. Veja @doc(security.password).
