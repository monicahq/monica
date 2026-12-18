---
id: integrations.overview
title: Connecter Monica à d’autres outils
description: Choisissez entre la synchronisation du téléphone, l’API et un assistant IA pour laisser d’autres logiciels accéder à vos fiches.
slug: connecter-monica-a-d-autres-outils
section: partage-export-et-synchronisation
last_updated: 2026-12-18
---

# Connecter Monica à d’autres outils

Monica offre trois moyens pour que d’autres logiciels accèdent à ce que vous avez enregistré. Ils diffèrent par qui les utilise et ce qu’ils peuvent faire. Les guides liés ci-dessous contiennent les détails ; cette page vous aide à en choisir un.

## Votre téléphone et votre ordinateur : CardDAV et CalDAV

Utilisez-le pour voir vos contacts Monica dans les applications de contacts et d’agenda que vous utilisez déjà.

- **Les contacts** se synchronisent dans les deux sens. Chaque coffre apparaît comme un carnet d’adresses. Une personne que vous ajoutez sur votre téléphone apparaît dans Monica, et un changement dans Monica arrive sur votre téléphone.
- **Les agendas** sont en lecture seule. Chaque coffre propose un agenda de ses dates récurrentes, comme les anniversaires, et une liste des rappels qui attendent une réponse, pour les applications qui gèrent les listes de tâches.

Configurez-le avec [CardDAV et CalDAV](/docs/carddav).

## Vos propres scripts : l’API

Utilisez-la quand vous écrivez un programme qui lit ou modifie vos fiches, par exemple pour importer des personnes depuis un autre système. L’API répond en JSON, et un script se connecte avec une clé API que vous créez dans vos paramètres. Une clé n’accède aux champs marqués comme sensibles que si vous cochez **Autoriser cette clé à lire les valeurs des champs marqués sensibles** quand vous la créez, comme le montre @doc(security.api-keys).

Lisez la [référence de l’API](/docs/api).

## Un assistant IA : MCP

Utilisez-le pour laisser un assistant comme Claude ou ChatGPT chercher des personnes, en ajouter ou façonner vos modèles au fil d’une conversation. L’assistant se connecte avec une clé API, ou en se connectant à Monica en votre nom. Vous pouvez déconnecter un assistant depuis vos paramètres à tout moment.

Sur monicahq.com, Claude et ChatGPT ont chacun un plugin Monica officiel : ouvrez [le plugin pour Claude](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) ou [le plugin pour ChatGPT](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), connectez-le, puis connectez-vous à votre compte Monica. Aucune clé API n’est nécessaire. Les plugins n’accèdent qu’à monicahq.com. Sur une instance que quelqu’un gère sur son propre serveur, ajoutez Monica à l’assistant comme connecteur personnalisé, comme le montre le guide MCP.

Suivez le [guide MCP](/docs/mcp).

## Ce que les trois ont en commun

- **Ils agissent en votre nom.** Tout ce que fait un téléphone, un script ou un assistant est fait en votre nom, avec les mêmes règles que les écrans que vous utilisez.
- **Ils n’accèdent qu’à votre compte.** Une clé ou une connexion n’accède jamais aux fiches de quelqu’un d’autre.
- **Ils ont des limites de requêtes.** L’API et CardDAV acceptent ensemble 60 requêtes par minute et par personne. Sur monicahq.com, un assistant a sa propre limite de 60 requêtes par minute. Une instance que quelqu’un gère sur son propre serveur ne fixe aucune limite pour les assistants.

## Lequel choisir

| Vous voulez | Utilisez |
| --- | --- |
| Voir les contacts Monica sur votre téléphone | CardDAV |
| Voir les anniversaires dans votre application d’agenda | CalDAV |
| Importer une fois des personnes depuis un autre système | L’API |
| Poser des questions sur vos contacts avec des mots simples | MCP |
| Remettre un contact à quelqu’un | Aucun des deux : @doc(export.vcard, "exportez une vCard") ou @doc(sharing.create-link, "partagez un lien") |
