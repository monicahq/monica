---
id: admin.moderation
title: Modérer les propositions de la place de marché
description: Lisez ce que quelqu’un a envoyé à la place de marché, acceptez-le dans le catalogue ou refusez-le en donnant une raison, et sachez ce que l’auteur reçoit.
slug: moderer-les-propositions-de-la-place-de-marche
section: heberger-votre-propre-instance
last_updated: 2026-12-05
---

# Modérer les propositions de la place de marché

Rien n’atteint la place de marché de votre instance avant qu’un administrateur l’ait lu. Cette page montre où les propositions attendent, comment en accepter ou en refuser une, et ce que l’auteur reçoit.

*Pour les administrateurs d’une instance.*

@doc(marketplace.overview, "La place de marché") est le catalogue public des modèles et des sections que les gens ont créés et offrent à tous les autres de l’instance.

## La file est vide pour l’instant

Personne ne peut encore rien proposer. L’écran où quelqu’un partage un modèle affiche **Rédiger une annonce n’est pas encore ouvert**, et aucun paramètre de l’instance ne l’ouvre plus tôt. Tant que la publication n’est pas construite, **Modération** affiche **Rien n’attend**, et tout ce qui suit décrit ce que vous ferez quand des propositions arriveront.

Le catalogue lui-même est retenu par l’indicateur `marketplace`. @doc(admin.flags) explique comment activer un indicateur.

## Où les propositions attendent

Dans l’espace d’administration, choisissez **Modération**, sous **À traiter**. La **Vue d’ensemble** indique aussi combien de propositions attendent, avec un lien nommé **Ouvrir la modération**.

La liste contient chaque version qui attend une décision, la plus ancienne en premier. Chaque auteur envoie une version d’une annonce : une annonce déjà présente dans le catalogue revient donc ici chaque fois que son auteur envoie une nouvelle version. Une ligne donne le nom de l’annonce, son auteur, sa catégorie, le numéro de version, le jour de l’envoi et depuis combien de temps elle attend.

## Lire une proposition

::::steps
:::step title="Ouvrir la proposition"
Choisissez **Le lire** sur sa ligne. Le haut de l’écran rappelle l’auteur, la catégorie, la version et le jour de la proposition.
:::

:::step title="Lire ce que dit l’auteur"
**Ce que dit l’auteur** contient le **Résumé** et la **Description** que les gens liront dans le catalogue. Quand l’auteur a expliqué une mise à jour, **Ce qui a changé dans cette version** l’affiche.
:::

:::step title="Lire ce que les gens vont installer"
**Ce que les gens vont installer** montre la structure que cette version copie dans un compte, exactement telle qu’elle a été proposée. Elle est affichée sous forme de texte structuré (JSON), et non comme un aperçu du modèle. Vérifiez qu’elle correspond à la description et qu’aucun champ ne contient quelque chose qui ne devrait pas être public.
:::

:::step title="Décider"
**Votre décision** contient les deux choix décrits ci-dessous.
:::
::::

:::warning
Une décision est définitive. Une fois qu’une version est acceptée ou refusée, l’écran indique seulement qui a décidé, et l’espace d’administration n’a aucun moyen de revenir en arrière.
:::

## L’accepter dans le catalogue

Choisissez **L’accepter dans le catalogue**. Monica confirme par **C’est dans le catalogue.**

- La version devient celle que les gens installent depuis le catalogue, dès ce moment.
- Personne qui a une version antérieure n’est basculé sur celle-ci. Une copie déjà installée par quelqu’un reste exactement comme elle est.
- L’auteur reçoit un e-mail dont l’objet est le nom de l’annonce suivi de **est dans la place de marché**. Il nomme la version approuvée et contient un bouton, **Le voir dans la place de marché**.

## La refuser

Écrivez la raison dans **Pourquoi c’est refusé**, puis choisissez **Refuser cette version**. La raison est obligatoire, et l’auteur la lit mot pour mot : écrivez donc ce qu’il aurait besoin de corriger.

Par exemple, Ross Geller propose la version 2 d’un modèle nommé Collègues du musée, et l’un des champs demande une adresse personnelle que la description ne mentionne jamais. Vous pourriez écrire : « Le champ Adresse personnelle n’est pas mentionné dans la description. Retirez-le ou expliquez à quoi il sert, puis envoyez une nouvelle version. »

- La version reste hors du catalogue.
- Quand une version antérieure de la même annonce figure déjà dans le catalogue, cette version antérieure y reste et les gens continuent de l’installer.
- L’auteur reçoit un e-mail qui dit que la version n’a pas été acceptée et affiche votre raison. Il lui indique aussi que rien de ce qu’il a construit n’a été touché et que rien n’a été retiré de son compte.

L’auteur répond à un refus en proposant une nouvelle version, qui revient dans cette file.

## Ce qui est conservé

Les deux décisions sont écrites dans le **Journal des administrateurs**, avec votre nom, le numéro de version et le nom de l’annonce. L’annonce conserve aussi le nom de l’administrateur qui a décidé, ce que voit un autre administrateur quand il ouvre une version déjà tranchée.

## Pour aller plus loin

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
