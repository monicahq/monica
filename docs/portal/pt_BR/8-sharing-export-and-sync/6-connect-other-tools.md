---
id: integrations.overview
title: Conectar o Monica a outras ferramentas
description: Escolha entre a sincronização com o celular, a API e um assistente de IA para deixar outros programas acessarem seus registros.
slug: conectar-outras-ferramentas
section: compartilhamento-exportacao-e-sincronizacao
last_updated: 2026-12-18
---

# Conectar o Monica a outras ferramentas

O Monica oferece três formas de outros programas acessarem o que você registrou. Elas diferem em quem as usa e no que podem fazer. Os guias indicados abaixo trazem os detalhes; esta página ajuda você a escolher uma.

## Seu celular e seu computador: CardDAV e CalDAV

Use esta opção para ver seus contatos do Monica nos aplicativos de contatos e de calendário que você já usa.

- **Contatos** são sincronizados nos dois sentidos. Cada cofre aparece como uma agenda de contatos. Uma pessoa que você adiciona no celular aparece no Monica, e uma alteração no Monica chega ao celular.
- Os **calendários** são somente leitura. Cada cofre oferece um calendário das datas recorrentes, como aniversários, e uma lista dos lembretes à espera de resposta, para os aplicativos que aceitam listas de tarefas.

Configure com [CardDAV e CalDAV](/docs/carddav).

## Seus próprios scripts: a API

Use esta opção quando você escreve um programa que lê ou altera seus registros, por exemplo para importar pessoas de outro sistema. A API responde em JSON, e um script entra com uma chave de API que você cria nas suas configurações. Uma chave só acessa campos marcados como sensíveis se você marcar **Permitir que esta chave leia os valores dos campos marcados como sensíveis** ao criá-la, como @doc(security.api-keys) mostra.

Leia a [referência da API](/docs/api).

## Um assistente de IA: MCP

Use esta opção para deixar um assistente como o Claude ou o ChatGPT procurar pessoas, adicioná-las ou moldar seus modelos em uma conversa. O assistente se conecta com uma chave de API, ou entrando no Monica em seu nome. Você pode desconectar um assistente nas suas configurações a qualquer momento.

No monicahq.com, o Claude e o ChatGPT têm, cada um, um plugin oficial do Monica: abra [o plugin para o Claude](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) ou [o plugin para o ChatGPT](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), conecte-o e entre na sua conta do Monica. Não é preciso nenhuma chave de API. Os plugins acessam apenas o monicahq.com. Em uma instância que alguém mantém no próprio servidor, adicione o Monica ao assistente como conector personalizado, como mostra o guia do MCP.

Siga o [guia do MCP](/docs/mcp).

## O que as três têm em comum

- **Elas agem como você.** Tudo o que um celular, um script ou um assistente faz é feito em seu nome, com as mesmas regras das telas que você usa.
- **Elas acessam apenas a sua conta.** Uma chave ou uma conexão nunca acessa os registros de mais ninguém.
- **Elas têm limites de requisições.** A API e o CardDAV aceitam juntos 60 requisições por minuto por pessoa. No monicahq.com, um assistente tem o próprio limite de 60 requisições por minuto. Uma instância que alguém mantém no próprio servidor não define limite para assistentes.

## Qual escolher

| Você quer | Use |
| --- | --- |
| Ver os contatos do Monica no celular | CardDAV |
| Ver aniversários no aplicativo de calendário | CalDAV |
| Importar pessoas de outro sistema uma única vez | A API |
| Fazer perguntas sobre seus contatos em palavras simples | MCP |
| Entregar um contato a alguém | Nenhuma: @doc(export.vcard, "exportar um vCard") ou @doc(sharing.create-link, "compartilhar um link") |
