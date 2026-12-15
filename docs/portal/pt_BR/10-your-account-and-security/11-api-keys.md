---
id: security.api-keys
title: Criar uma chave de API
description: Crie uma chave que permite a um script, a um assistente de IA ou à agenda do seu celular agir em seu nome, e saiba por que o Monica a mostra só uma vez.
slug: chaves-de-api
section: sua-conta-e-seguranca
last_updated: 2026-11-20
---

# Criar uma chave de API

Uma chave de API permite que um script, um assistente de IA ou o aplicativo de contatos do seu celular ajam em seu nome, com exatamente o acesso que você tem. @doc(integrations.overview) explica de qual deles você precisa.

## Crie uma chave

::::steps
:::step title="Abra suas configurações de segurança"
Abra suas configurações, escolha **Segurança e acessos**, abra **Chaves API** em **O que age em seu nome** e escolha **Criar chave**.

::screenshot{label="A seção Chaves API das configurações de segurança, com um botão Criar chave e nenhuma chave ainda" src="1-settings.security.index.webp"}
:::

:::step title="Dê um nome a ela"
Em **Nome**, digite algo que você reconheça daqui a um ano, como `Phone address book` ou o nome do script.
:::

:::step title="Diga o que vai usá-la"
Em **O que vai usar esta chave**, escolha **Script pessoal** ou **Assistente de IA**. Isso serve apenas para distinguir suas chaves na lista e nos seus registros. Não muda nada sobre o que a chave alcança.
:::

:::step title="Decida sobre os campos sensíveis"
Deixe **Permitir que esta chave leia os valores dos campos marcados como sensíveis** desmarcado, a menos que um dispositivo precise deles. Uma agenda em um celular pode ser lida pelos outros aplicativos dele.
:::

:::step title="Crie-a"
Escolha **Criar chave**. O Monica pede primeiro que você confirme que é você.
:::
::::

:::warning
Copie a chave agora, com **Copiar para a área de transferência**. Esta é a única vez que o Monica pode mostrá-la: ele guarda apenas uma versão embaralhada. Se você a perder, revogue-a e crie outra.
:::

Uma chave nunca expira por conta própria. A lista mostra quando cada chave foi criada e usada pela última vez.

## Use-a no celular

Abra **Aplicativos de contatos e de calendário**, depois de **Chaves API**, para ver o endereço. No aplicativo de contatos do celular ou do computador, use esse endereço, seu endereço de e-mail e uma chave de API como senha. A senha da sua conta não funciona ali. [CardDAV e CalDAV](/docs/carddav) explica passo a passo cada dispositivo.

Para scripts, a [referência da API](/docs/api) explica como enviar a chave.

## Revogue uma chave

Escolha **Revogar** na chave e confirme. Tudo que ainda a usa deixa de funcionar imediatamente, e a chave não pode ser recuperada.
