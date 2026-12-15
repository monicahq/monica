---
id: export.markdown
title: Exporter un contact en Markdown
description: Téléchargez ou copiez tout ce que vous avez enregistré sur un contact sous forme de document texte, pour le garder ou le confier à un assistant IA.
slug: exporter-un-contact-en-markdown
section: partage-export-et-synchronisation
last_updated: 2026-11-20
---

# Exporter un contact en Markdown

Le Markdown est du texte brut avec quelques marques pour les titres et les listes : il se lit bien tel quel et n’importe quel assistant IA le comprend. Exportez un contact ainsi quand vous voulez interroger un assistant sur quelqu’un, par exemple ce qu’il faut offrir à Jim pour son anniversaire, ou garder une copie lisible de tout ce que vous avez écrit sur lui.

## Télécharger ou copier un contact

::::steps
:::step title="Ouvrir le contact"
Ouvrez la page de la personne que vous voulez exporter, comme Pam Beesly.
:::

:::step title="Télécharger le fichier"
Ouvrez le menu à côté de **Modifier le contact** et choisissez **Exporter en Markdown**. Votre navigateur télécharge un fichier qui porte le nom du contact, comme `pam-beesly.md`.

::screenshot{label="Le haut de la page de Phoebe Buffay, avec le bouton Modifier le contact et le bouton de menu à côté" src="1-contacts.show.webp"}
:::

:::step title="Ou copier le texte"
Choisissez plutôt **Copier en Markdown**. Le même texte est placé dans votre presse-papiers, prêt à être collé dans une conversation avec un assistant. La page affiche **Copié** une fois qu’il y est.
:::
::::

## Ce que contient le document

Le document contient tout ce que montre la page du contact, dans le même ordre :

- le nom, le surnom et les autres façons d’écrire le nom ;
- chaque champ qui contient une valeur, sous la page et la section auxquelles il appartient ;
- les relations, par catégorie ;
- les événements de vie, du plus récent au plus ancien, avec les autres personnes présentes ;
- les groupes, les rappels actifs et les prêts.

Une partie vide est omise. Les titres sont écrits dans votre langue, et ce que vous avez écrit reste exactement tel que vous l’avez écrit. Le document est créé quand vous le demandez et n’est jamais conservé.

:::warning
Le document inclut les champs que vous avez marqués comme sensibles. Toute personne ou tout programme à qui vous le donnez peut les lire, y compris l’entreprise derrière un assistant. Retirez ce que vous ne voulez pas partager avant de le coller.
:::

## Depuis un programme ou un assistant

Le même document est disponible par l’API et le serveur MCP, si bien qu’un assistant que vous avez connecté peut lire un contact entier en une seule étape. Par l’API et MCP, les valeurs sensibles ne sont incluses que si la clé porte la portée des champs sensibles. Voyez la [référence de l’API](/docs/api) et le [serveur MCP](/docs/mcp).

Chaque export, qu’il soit téléchargé, copié ou récupéré, est inscrit dans l’historique de votre compte.

## Pour aller plus loin

- @doc(export.vcard, "Exporter le contact en vCard") pour le mettre plutôt dans un carnet d’adresses.
- @doc(integrations.overview, "Connecter Monica à d’autres outils") pour laisser un assistant lire directement vos coffres.
