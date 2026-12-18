---
id: integrations.overview
title: Ligar o Monica a outras ferramentas
description: Escolha entre a sincronização com o telemóvel, a API e um assistente de IA para deixar outro software aceder aos seus registos.
slug: ligar-a-outras-ferramentas
section: partilha-exportacao-e-sincronizacao
last_updated: 2026-12-18
---

# Ligar o Monica a outras ferramentas

O Monica oferece três formas de outro software aceder ao que registou. Diferem em quem as usa e no que podem fazer. Os guias ligados abaixo têm os pormenores; esta página ajuda a escolher uma.

## O telemóvel e o computador: CardDAV e CalDAV

Use-o para ver os seus contactos do Monica nas aplicações de contactos e de calendário que já utiliza.

- Os **Contactos** sincronizam nos dois sentidos. Cada cofre aparece como um livro de endereços. Uma pessoa que adicione no telemóvel aparece no Monica, e uma alteração no Monica chega ao telemóvel.
- Os **Calendários** são só de leitura. Cada cofre oferece um calendário das suas datas recorrentes, como os aniversários, e uma lista dos lembretes à espera de resposta, para as aplicações que suportam listas de tarefas.

Configure-o com [CardDAV e CalDAV](/docs/carddav).

## Os seus próprios scripts: a API

Use-a quando escreve um programa que lê ou altera os seus registos, por exemplo para importar pessoas de outro sistema. A API responde em JSON, e um script inicia sessão com uma chave API que cria nas suas definições. Uma chave só acede aos campos marcados como sensíveis se marcar **Permitir que esta chave leia os valores dos campos marcados como sensíveis** ao criá-la, como mostra @doc(security.api-keys).

Leia a [referência da API](/docs/api).

## Um assistente de IA: MCP

Use-o para deixar um assistente como o Claude ou o ChatGPT procurar pessoas, adicioná-las ou adaptar os seus modelos numa conversa. O assistente liga-se com uma chave API, ou iniciando sessão no Monica em seu nome. Pode desligar um assistente nas suas definições a qualquer momento.

Em monicahq.com, o Claude e o ChatGPT têm cada um um plugin oficial do Monica: abra [o plugin para o Claude](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) ou [o plugin para o ChatGPT](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), ligue-o e inicie sessão na sua conta do Monica. Não é preciso nenhuma chave API. Os plugins só acedem a monicahq.com. Numa instância que alguém gere no seu próprio servidor, adicione o Monica ao assistente como conector personalizado, como mostra o guia do MCP.

Siga o [guia do MCP](/docs/mcp).

## O que os três têm em comum

- **Agem por si.** Tudo o que um telemóvel, um script ou um assistente faz é feito em seu nome, com as mesmas regras dos ecrãs que usa.
- **Só acedem à sua conta.** Uma chave ou uma ligação nunca acede aos registos de mais ninguém.
- **Têm limites de pedidos.** A API e o CardDAV aceitam, em conjunto, 60 pedidos por minuto por pessoa. Em monicahq.com, um assistente tem o seu próprio limite de 60 pedidos por minuto. Uma instância que alguém gere no seu próprio servidor não define limite para os assistentes.

## Qual escolher

| Quer | Use |
| --- | --- |
| Ver os contactos do Monica no telemóvel | CardDAV |
| Ver os aniversários na aplicação de calendário | CalDAV |
| Importar pessoas de outro sistema uma só vez | A API |
| Fazer perguntas sobre os seus contactos por palavras simples | MCP |
| Entregar um contacto a alguém | Nenhum: @doc(export.vcard, "exporte um vCard") ou @doc(sharing.create-link, "partilhe uma ligação") |
