---
id: customise.possession-provenance
title: Enregistrer d’où vient un bien
description: Enregistrez où un bien a été fabriqué, qui l’a possédé ou détenu, et ce qui le prouve, dans l’ordre où cela s’est passé.
slug: enregistrer-d-ou-vient-un-bien
section: modeles-et-personnalisation
last_updated: 2026-11-20
---

# Enregistrer d’où vient un bien

La provenance de l’un de vos @doc(customise.possessions, "biens"), c’est son histoire : où il a été fabriqué, qui l’a possédé, qui l’a détenu un temps, et ce qui le prouve. Chaque moment de cette histoire est un événement, et les événements se lisent dans l’ordre où ils se sont produits.

Monica Geller garde la bague de sa grand-mère. Elle a été fabriquée à New York vers 1940, sa grand-mère l’a léguée à sa mère en 1985, et sa mère la lui a offerte pour son mariage en 2001. Un bijoutier l’a certifiée en 2026. Cela fait quatre événements : une origine, un héritage, un don et une authentification.

Ouvrez un bien et choisissez **Provenance** dans la liste de ses sections. Le nombre à côté indique combien d’événements il contient.

## Ce qui a sa place ici, et ce qui ne l’a pas

La provenance enregistre qui a détenu le bien et comment on le sait. Elle ne contient aucune somme d’argent. Quand un moment a coûté quelque chose, comme un achat, enregistrez le prix sous la forme d’une @doc(customise.possession-transactions, "transaction") et liez l’événement à celle-ci. L’événement affiche alors le total de la transaction, et un prix n’est jamais saisi deux fois.

Utilisez un événement pour tout ce qui raconte l’histoire : l’origine, un achat, un don, un héritage, une vente, un séjour chez quelqu’un d’autre, une perte et une récupération, un certificat, une exposition, une mention dans un catalogue.

## Lire l’histoire

Le haut de la section résume les événements :

- **Origine** : où le bien a été fabriqué, lu dans son événement d’origine, avec sa date et s’il est vérifié.
- **Chaîne de propriété** : combien de propriétaires sont connus, nommés dans l’ordre. Ils viennent du champ **À** des événements de propriété.
- **Vérifié** : combien d’événements s’appuient sur une pièce, et combien ne reposent que sur la mémoire.

Les événements suivent, du plus ancien au plus récent. Un événement dont la date est inconnue vient en dernier. Chacun donne sa date, son type, s’il est vérifié, son titre, de qui et à qui le bien est passé et où, et sa description, sa référence et son lien source quand il y en a. Un événement lié affiche aussi sa transaction et ce qu’elle a coûté ; choisissez-la pour ouvrir **Transactions**.

Choisissez **Tous les événements**, **Propriété**, **Garde** ou **Authenticité** au-dessus de la liste pour voir une seule sorte à la fois.

## Ajouter un événement

::::steps
:::step title="Ouvrir le formulaire"
Dans **Provenance**, choisissez **Ajouter un événement**.

::screenshot{label="La page Provenance de la bague de fiançailles, avec le bouton Ajouter un événement et trois événements dans la liste" src="1-possessions.provenance.index.webp"}
:::

:::step title="Dire ce qui s’est passé"
Choisissez un **Type**, puis donnez-lui un **Titre** si vous le souhaitez. Laissé vide, l’événement prend le nom de son type.
:::

:::step title="Dire quand, aussi précisément que vous le savez"
Choisissez une **Précision de la date** : une date exacte, un mois et une année, une année, vers une année, ou inconnue. Le champ de date s’adapte, et un événement situé vers une année s’affiche « Vers 1940 ».

::screenshot{label="Le formulaire d’événement de provenance, rempli avec l’origine de la bague de fiançailles, réalisée à la main à New York vers l’an 2000" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Dire qui et où"
Remplissez **De la part de**, **À** et **Emplacement**, une description de ce qui s’est passé et de la façon dont on le sait, un numéro de référence et un lien source.
:::

:::step title="Le lier et l’enregistrer"
Choisissez une **Transaction liée** quand ce moment a coûté quelque chose, cochez **Cet événement a été vérifié** quand un document, une pièce ou un expert le confirme, puis choisissez **Ajouter l’événement**.
:::
::::

Seuls le type et la précision de la date sont obligatoires. La seule mémoire familiale reste non vérifiée : cochez la case dès qu’une pièce l’appuie.

## Modifier ou supprimer un événement

Choisissez **Éditer** sur un événement pour le corriger. Il prend sa nouvelle place dans la liste quand sa date change.

Choisissez **Supprimer** pour retirer un événement enregistré par erreur. La transaction à laquelle il est lié reste dans **Transactions**.

:::warning
La suppression d’un événement est définitive.
:::

Choisissez de nouveau **Supprimer** pour confirmer, ou **La garder** pour le laisser tel qu’il était. Supprimer une transaction conserve les événements qui y sont liés, sans le lien. Supprimer un bien supprime ses événements avec lui.

## Depuis l’API ou un assistant

Les événements peuvent aussi être listés, enregistrés, modifiés et supprimés par la [référence de l’API](/docs/api) et par un assistant connecté, comme l’explique le [guide MCP](/docs/mcp).
