---
id: customise.value-lists
title: Modifier les choix qu’une liste propose
description: Ajoutez, renommez ou retirez les choix qu’un champ propose, comme les catégories de contacts et les étiquettes de téléphone.
slug: modifier-les-choix-qu-une-liste-propose
section: modeles-et-personnalisation
last_updated: 2026-11-21
---

# Modifier les choix qu’une liste propose

Une liste de valeurs contient les choix qu’un champ propose. La **Catégorie** d’un contact se choisit dans **Catégories de contact**, l’étiquette d’un numéro de téléphone dans **Étiquettes de téléphone**, et ainsi de suite. Renommez les valeurs avec les mots que vous employez vraiment, ajoutez les vôtres, et mettez-les dans l’ordre où vous voulez les voir.

Ouvrez vos paramètres, et sous **Contacts et types** choisissez **Listes de valeurs**.

::screenshot{label="L’écran des listes de valeurs, avec les listes fournies comme Genres, Catégories de contact et Étiquettes de téléphone, chacune avec ses valeurs" src="1-settings.valueLists.index.webp"}

## Ajouter une valeur

Imaginons que vous vouliez une catégorie pour les personnes que vous connaissez du Central Perk. Dans **Catégories de contact**, choisissez **Ajouter une valeur**, tapez `Habitués du Central Perk` dans **Nom de la valeur**, et choisissez **Ajouter**. Monica dit **La valeur est ajoutée**, à la fin de la liste. Faites-la glisser où vous voulez : les valeurs sont proposées dans l’ordre où vous les avez mises.

## Renommer une valeur

Choisissez **Éditer** sur la valeur, et tapez le nouveau nom. Tout ce qui la propose, et chaque contact qui l’a déjà, affiche aussitôt le nouveau nom.

## Choisir vos pays favoris

Le pays d’une adresse se choisit dans une liste de tous les pays du monde, chacun nommé dans votre langue. Votre liste **Pays** décide lesquels viennent en premier : ce sont vos favoris, si bien que les pays que vous utilisez le plus sont toujours à une touche de distance. Saisir du texte dans la zone réduit la liste, de sorte que `jap` trouve le Japon, qu’il soit favori ou non.

Pour ajouter un favori, choisissez **Ajouter une valeur** dans **Pays**, choisissez le pays dans **Pays**, puis choisissez **Ajouter**. Il est nommé dans la langue de la personne qui lit, si bien que Monica affiche Lituanie pour vous, et Lithuania pour quelqu’un qui lit en anglais. Un pays déjà dans la liste ne peut pas être ajouté deux fois.

Monica se sert aussi du pays pour disposer l’adresse comme ce pays l’écrit : le code postal avant la ville en France, la ville, l’État et le code ZIP sur une seule ligne aux États-Unis.

Pour un endroit qui n’est pas un pays, comme une région que vous voulez traiter comme tel, tapez son nom dans **Pays** et choisissez **Ajouter** suivi de ce nom, à la fin de la liste. Il est affiché exactement comme vous l’avez écrit, et une adresse située là garde ses éléments dans l’ordre où vous les avez tapés. Le pays d’une adresse fonctionne de la même façon : un nom qui ne correspond à aucun pays peut quand même être enregistré, tel qu’il est écrit.

:::note
Une adresse enregistrée avant que vous puissiez choisir parmi tous les pays garde le pays qu’elle contient, affiché tel qu’il a été écrit, jusqu’à ce que vous en choisissiez un autre.
:::

## Retirer une valeur

Ce que vous pouvez faire dépend de l’usage de la valeur. Chaque valeur indique **pas encore utilisée**, **utilisée une fois**, ou combien de fois elle est utilisée.

- **Une valeur que rien n’utilise** peut être supprimée. Choisissez **Supprimer**, puis **Supprimer la valeur**.
- **Une valeur utilisée** ne peut pas être supprimée, pour que rien de ce qui est déjà écrit ne perde sa réponse. Choisissez plutôt **Ne plus proposer**. Elle cesse d’être proposée dans les nouvelles réponses, et chaque contact qui l’a déjà la garde. **Proposer à nouveau** la remet là où elle était.

## Vos propres listes

Choisissez **Ajouter une liste** pour créer une liste à vous, comme la façon dont vous avez rencontré quelqu’un. Un champ d’un modèle peut alors y puiser ses choix, comme le montre @doc(templates.change).

Une liste que vous avez créée peut être renommée ou supprimée, et la supprimer supprime ses valeurs. Avant d’en supprimer une, vérifiez qu’aucun champ de vos modèles n’y puise : Monica ne le vérifie pas pour vous. Les listes venues avec votre compte ne peuvent pas être supprimées, car Monica elle-même y puise.

## Pour aller plus loin

- @doc(templates.change, "Ajouter un champ") qui puise dans votre liste.
