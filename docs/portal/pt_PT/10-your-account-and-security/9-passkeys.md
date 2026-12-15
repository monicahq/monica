---
id: security.passkeys
title: Adicionar e remover chaves de acesso
description: Adicione uma chave de acesso à sua conta, dê-lhe um nome que reconheça e retire-a quando deixar de usar esse dispositivo.
slug: chaves-de-acesso
section: a-sua-conta-e-a-seguranca
last_updated: 2026-11-01
---

# Adicionar e remover chaves de acesso

Uma chave de acesso fica guardada no telemóvel, no computador ou numa chave de segurança, e é desbloqueada pela sua impressão digital, pelo rosto ou pelo PIN do dispositivo. Não há nada para escrever, por isso nada pode ser alvo de phishing. Depois de adicionar uma, pode @doc(signin.passkey, "iniciar sessão com ela").

As chaves de acesso precisam de uma ligação segura, um endereço que começa por `https`. Sem uma, a linha **Chaves de acesso** das suas definições de segurança diz **Indisponível** e, depois de aberta, explica porquê e não oferece mais nada.

## Adicionar uma chave de acesso

::::steps
:::step title="Abrir as definições de segurança"
Abra as suas definições e escolha **Segurança e acessos**.
:::

:::step title="Adicioná-la"
Abra **Chaves de acesso**, em **Acesso**, e escolha **Adicionar uma chave de acesso**. O Monica pede-lhe primeiro que confirme que é você.
:::

:::step title="Confirmar no dispositivo"
O navegador ou o dispositivo pede-lhe que crie a chave de acesso, com a impressão digital, o rosto ou o bloqueio.
:::
::::

A chave de acesso aparece na lista com o nome do dispositivo onde está guardada, a data em que foi adicionada e a da última utilização. O Monica envia-lhe um e-mail com o assunto **Foi adicionada uma chave de acesso à sua conta Monica**.

Se fechar o pedido do dispositivo, o Monica diz **Não foi adicionada nenhuma chave de acesso. O pedido foi dispensado.** Se este dispositivo já tiver uma, diz **Este dispositivo já tem uma chave de acesso aqui.**

## Renomear uma chave de acesso

Escolha **Renomear** na chave de acesso, escreva um nome que reconheça, como `Portátil do trabalho`, e escolha **Guardar**.

## Remover uma chave de acesso

Escolha **Retirar** na chave de acesso e depois **Retirar** outra vez para confirmar. Esse dispositivo deixa de iniciar a sua sessão. O Monica envia-lhe um e-mail com o assunto **Foi removida uma chave de acesso da sua conta Monica**.

:::warning
Se for a sua última chave de acesso e a sua conta não tiver palavra-passe, um link enviado para o seu endereço de e-mail passa a ser a única forma de iniciar sessão. O Monica avisa-o antes de a remover. Defina primeiro uma palavra-passe, como mostra @doc(security.password), se quiser outra forma de entrar.
:::

## Iniciar sessão só com chaves de acesso

Com uma chave de acesso num dispositivo que tem consigo, pode remover por completo a palavra-passe, e assim já não resta nada que possa ser alvo de phishing. Consulte @doc(security.password).
