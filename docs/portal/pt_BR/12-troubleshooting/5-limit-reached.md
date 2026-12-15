---
id: troubleshoot.limit-reached
title: Cheguei a um limite
description: Encontre o limite que o Monica cita quando se recusa a adicionar um cofre, um contato ou um arquivo e veja o que você pode fazer.
slug: limite-atingido
section: solucao-de-problemas
last_updated: 2026-09-29
---

# Cheguei a um limite

O Monica se recusa a adicionar algo e cita um limite. A maioria dos limites pertence ao plano gratuito do monicahq.com. Uma instância que alguém mantém no próprio servidor não tem nenhum deles, exceto o tamanho de um arquivo e o ritmo das requisições. @doc(reference.limits) lista todos os números.

Nada que já está na sua conta é removido quando você chega a um limite. O Monica apenas recusa a próxima adição.

## O plano gratuito inclui 1 cofre

Você tentou criar um segundo cofre. O plano gratuito do monicahq.com inclui um. Obtenha o acesso completo em **Faturação**, nas suas configurações, ou mantenha todo mundo no cofre que você tem. @doc(vaults.introduction) explica quando um segundo cofre ajuda.

## O plano gratuito inclui 30 contatos em todos os cofres

Você tentou adicionar um contato além do plano gratuito. Contatos parciais e o contato que representa você não contam. Você pode:

- obter o acesso completo em **Faturação**, nas suas configurações;
- adicionar alguém como @doc(contacts.add, "contato parcial"), quando um nome é tudo o que você precisa;
- mesclar pessoas registradas duas vezes, como @doc(duplicates.merge) mostra.

## Este arquivo levaria a conta além do armazenamento permitido.

Fotos e arquivos contam para o armazenamento da sua conta: 100 MB no plano gratuito e mais com o acesso completo. Remova fotos ou arquivos de que você não precisa mais, ou obtenha o acesso completo.

## Um arquivo é grande demais

Um único arquivo pode ter até 10 MB por padrão, e a foto de uma pessoa, até 5 MB. Reduza o arquivo antes de enviá-lo.

## Muitas solicitações

Um script, um celular ou um assistente enviou mais de 60 requisições em um minuto em seu nome. A API e a sincronização do celular compartilham essa cota. Espere um minuto e depois deixe o script mais lento. A [referência da API](/docs/api) explica como controlar o ritmo das requisições.

## Quando os números são diferentes

Quem administra o seu Monica pode definir outros limites. Quando faz isso, a mensagem que você vê indica o número que vale para você.
