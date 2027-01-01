---
id: tasks.overview
title: Suivre ce que vous avez à faire
description: Gardez vos tâches près des personnes et des choses qu’elles concernent, par un assistant ou par l’API, et laissez un rappel les créer pour vous.
slug: taches
section: coffres
last_updated: 2027-01-01
---

# Suivre ce que vous avez à faire

Une tâche est une chose que vous comptez faire : réserver une table pour l’anniversaire de Monica, rendre son livre à Ross, appeler le vétérinaire au sujet de Marcel. Elle vit dans un coffre, près des personnes et des choses qu’elle concerne.

:::note
Les tâches n’ont pas encore d’écran. Vous les créez et les terminez par un assistant connecté à Monica, ou par l’[API](/docs/api). La page **Coffres** compte les tâches qui restent à faire dans chaque coffre, et les rappels au sujet d’une tâche apparaissent avec vos autres rappels.
:::

## Ce que contient une tâche

- **Un titre**, et une description plus longue si vous le souhaitez.
- **Un jour** avant lequel elle doit être faite, ou aucun. Elle n’a pas d’heure.
- **Ce qu’elle concerne** : des personnes, des profils, des groupes, des événements de vie, des biens, des notes ou des listes du même coffre. Une même tâche peut en concerner plusieurs.
- **Qui s’en charge.** C’est vous, sauf si vous demandez une tâche attribuée à personne.
- **D’autres tâches.** Une tâche peut venir avant une autre, ou simplement y être liée. Monica vous dit quand une tâche en attend une autre, et vous laisse quand même la terminer.

## Demander à un assistant

Une fois un assistant connecté, comme le montre @doc(integrations.overview), dites-lui ce que vous voulez avec des mots simples :

- « Ajoute une tâche pour réserver d’ici vendredi une table pour l’anniversaire de Monica, au sujet de Monica. »
- « Qu’est-ce que j’ai à faire cette semaine dans mon coffre Amis ? »
- « J’ai réservé la table. Marque la tâche comme faite. »

## Terminer, annuler ou supprimer

**Terminez** une tâche une fois qu’elle est faite. **Annulez**-la quand vous y renoncez et voulez en garder une trace. Dans les deux cas, elle peut être rouverte.

:::warning
Une tâche supprimée ne va pas dans la corbeille. Elle disparaît définitivement, avec ses rappels. Ce qu’elle concernait reste.
:::

## Recevoir un rappel pour une tâche

Une tâche peut avoir autant de rappels que vous voulez, chacun à son propre jour. Ils vous parviennent sur vos canaux habituels, comme l’explique @doc(reminders.how-they-work). Terminer ou annuler la tâche les fait taire. La rouvrir ramène les dates encore à venir.

## Laisser un rappel créer la tâche

Certains rappels vous demandent de faire quelque chose à chaque fois qu’ils tombent. Imaginons que le loyer de Chandler soit à payer le premier de chaque mois : demandez à un assistant que le rappel crée une tâche, et chaque mois vous en trouvez une nouvelle, qui porte le nom du rappel, à faire ce jour-là et au sujet de Chandler.

Seules les dates à venir créent une tâche, et jamais deux pour le même jour. Modifier ou supprimer le rappel laisse telles quelles les tâches déjà créées.

La date du rappel et sa tâche se closent séparément. Terminer la tâche ne répond pas à la date, et @doc(reminders.answer, "répondre à la date") ne termine pas la tâche.

Un rappel qui lit un champ marqué comme sensible crée des tâches qui en disent autant que ce champ. Un assistant ne les voit jamais, et un script ne les voit qu’avec une clé API autorisée à lire les champs sensibles.

## Les tâches dans un export

Quand vous exportez votre compte, ses tâches partent avec lui : leur état, leur historique, ce qu’elles concernent, leur ordre et leurs rappels. Importer le fichier les ramène, à quelques exceptions près que l’import vous indique :

- Les liens vers les biens, les notes et les listes sont laissés de côté, car un export ne les contient pas encore.
- Une autre personne à qui une tâche était attribuée est laissée de côté. Ce qui vous était attribué reste à vous.
- Un rappel fixé à un seul jour déjà passé est laissé de côté.

## Pour aller plus loin

- @doc(integrations.overview, "Connecter un assistant ou un script").
- @doc(reminders.create) au sujet d’une personne.
