---
id: security.api-keys
title: Criar uma chave API
description: Crie uma chave que permite a um script, a um assistente de IA ou à agenda de contactos do seu telemóvel agir em seu nome, e saiba porque é que o Monica a mostra só uma vez.
slug: chaves-api
section: a-sua-conta-e-a-seguranca
last_updated: 2026-11-20
---

# Criar uma chave API

Uma chave API permite a um script, a um assistente de IA ou à aplicação de contactos do seu telemóvel agir em seu nome, com exatamente o acesso que você tem. @doc(integrations.overview) explica de qual precisa.

## Criar uma chave

::::steps
:::step title="Abrir as definições de segurança"
Abra as suas definições, escolha **Segurança e acessos**, abra **Chaves API** em **O que age em seu nome** e escolha **Criar chave**.

::screenshot{label="A secção Chaves API das definições de segurança, com um botão Criar chave e nenhuma chave por enquanto" src="1-settings.security.index.webp"}
:::

:::step title="Dar-lhe um nome"
Em **Nome**, escreva algo que reconheça dentro de um ano, como `Agenda do telemóvel` ou o nome do script.
:::

:::step title="Indicar o que a vai usar"
Em **O que vai usar esta chave**, escolha **Script pessoal** ou **Assistente de IA**. Serve apenas para distinguir as suas chaves na lista e nos seus registos. Não muda nada quanto ao que a chave alcança.
:::

:::step title="Decidir quanto aos campos sensíveis"
Deixe **Permitir que esta chave leia os valores dos campos marcados como sensíveis** desligado, a menos que um dispositivo precise deles. Uma agenda num telemóvel pode ser lida pelas outras aplicações que lá estão.
:::

:::step title="Criá-la"
Escolha **Criar chave**. O Monica pede-lhe primeiro que confirme que é você.
:::
::::

:::warning
Copie a chave agora, com **Copiar para a área de transferência**. Esta é a única vez que o Monica a pode mostrar: guarda apenas uma versão baralhada. Se a perder, revogue-a e crie outra.
:::

Uma chave nunca expira por si só. A lista mostra quando cada chave foi criada e utilizada pela última vez.

## Usá-la no telemóvel

Abra **Aplicações de contactos e de calendário**, a seguir a **Chaves API**, para ver o endereço. Na aplicação de contactos do telemóvel ou do computador, use esse endereço, o seu endereço de e-mail e uma chave API como palavra-passe. A palavra-passe da sua conta não funciona aí. [CardDAV e CalDAV](/docs/carddav) explica cada dispositivo passo a passo.

Para scripts, a [referência da API](/docs/api) explica como enviar a chave.

## Revogar uma chave

Escolha **Revogar** na chave e confirme. Tudo o que ainda a use deixa de funcionar de imediato, e a chave não pode ser recuperada.
