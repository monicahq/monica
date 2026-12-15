---
id: troubleshoot.limit-reached
title: Atingi um limite
description: Encontre o limite que o Monica indica quando recusa adicionar um cofre, um contacto ou um ficheiro, e veja o que pode fazer.
slug: limite-atingido
section: resolucao-de-problemas
last_updated: 2026-09-29
---

# Atingi um limite

O Monica recusa adicionar algo e indica um limite. A maioria dos limites pertence ao plano gratuito em monicahq.com. Uma instância que alguém gere no seu próprio servidor não tem nenhum deles, exceto o tamanho de um ficheiro e o ritmo dos pedidos. @doc(reference.limits) lista todos os números.

Nada do que já está na sua conta é removido quando atinge um limite. O Monica apenas recusa o acréscimo seguinte.

## O plano gratuito inclui 1 cofre

Tentou criar um segundo cofre. O plano gratuito em monicahq.com inclui um. Obtenha acesso completo em **Facturação** nas suas definições, ou mantenha todas as pessoas no cofre que tem. @doc(vaults.introduction) explica quando um segundo cofre ajuda.

## O plano gratuito inclui 30 contactos em todos os cofres

Tentou adicionar um contacto além do plano gratuito. Os contactos parciais e o contacto que o representa a si não contam. Pode:

- obter acesso completo em **Facturação** nas suas definições;
- adicionar antes alguém como @doc(contacts.add, "contacto parcial"), quando um nome é tudo o que precisa;
- fundir pessoas registadas duas vezes, como mostra @doc(duplicates.merge).

## Este ficheiro faria a conta ultrapassar o armazenamento permitido.

As fotografias e os ficheiros contam para o armazenamento da sua conta: 100 MB no plano gratuito, e mais com acesso completo. Remova fotografias ou ficheiros de que já não precisa, ou obtenha acesso completo.

## Um ficheiro é demasiado grande

Um único ficheiro pode ter até 10 MB por predefinição, e uma fotografia de uma pessoa até 5 MB. Reduza o tamanho do ficheiro antes de o enviar.

## Demasiados pedidos

Um script, um telemóvel ou um assistente enviou mais de 60 pedidos num minuto em seu nome. A API e a sincronização do telemóvel partilham esta quota. Espere um minuto e depois abrande o script. A [referência da API](/docs/api) explica como espaçar os pedidos.

## Quando os números são diferentes

Quem gere o seu Monica pode definir outros limites. Quando o faz, a mensagem que vê indica o número que se aplica a si.
