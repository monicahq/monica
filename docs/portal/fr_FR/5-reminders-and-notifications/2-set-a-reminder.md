---
id: reminders.create
title: Créer un rappel
description: Demandez à Monica de vous prévenir au sujet d’une personne, un jour et à une heure de votre choix, une seule fois ou selon un calendrier répété.
slug: creer-un-rappel
section: rappels-et-notifications
last_updated: 2027-01-01
---

# Créer un rappel

Demandez à Monica de vous prévenir de quelque chose qui concerne une personne, un jour de votre choix, une seule fois ou encore et encore.

Imaginons que Joey ait une audition la semaine prochaine, et que vous vouliez penser à lui demander comment elle s’est passée. Vous ajoutez un rappel sur la page de Joey, et Monica vous prévient le jour venu.

Un rappel que vous ajoutez ici appartient à un contact. Un rappel au sujet d’une tâche est ajouté par un assistant ou un script, comme l’explique @doc(tasks.overview). Monica vous prévient le jour même, à l’heure que vous choisissez, une fois sur chaque canal que vous avez activé. Elle n’envoie jamais rien avant ce jour.

## Anniversaires et autres dates

Vous n’avez pas besoin de cette page pour un anniversaire. Quand vous écrivez une date dans une section d’un contact, comme **Anniversaire**, cochez **Me rappeler cette date**, et Monica construit le rappel à partir de la date elle-même. @doc(start.first-contact) montre comment. Un rappel construit ainsi suit la date : changez l’anniversaire, et le rappel se déplace avec lui. La même case figure sous chaque date d’un profil, comme l’anniversaire d’un animal : @doc(profiles.add) indique où.

Utilisez les étapes ci-dessous pour tout le reste.

## Ajouter un rappel

::::steps
:::step title="Ouvrir le formulaire"
Sur la page de Joey, choisissez l’onglet **Vue d’ensemble**. Dans le panneau **Rappels**, choisissez **Ajouter**. Un court formulaire s’ouvre dans le panneau.

Pour le formulaire complet, choisissez **Tous les rappels sur Joey** en bas du panneau, puis **Ajouter un rappel**.
:::

:::step title="Dire de quoi il s’agit"
Dans **Ce qu’il doit dire** (**Que faut-il vous rappeler ?** dans le court formulaire), saisissez `Demander à Joey comment s’est passée l’audition`. C’est le texte de la notification que vous recevez.

::screenshot{label="Le formulaire Ajouter un rappel, avec Ce qu’il doit dire, Date, Heure locale, À quelle fréquence et Fuseau horaire" src="1-contacts.reminders.new.webp"}
:::

:::step title="Choisir le jour"
Dans **Date**, choisissez le premier jour où vous voulez être prévenu. Il ne peut pas être dans le passé, et si vous choisissez aujourd’hui, l’heure que vous indiquez doit encore être à venir.
:::

:::step title="Choisir la fréquence"
Dans **À quelle fréquence** (**Répétition** dans le court formulaire), choisissez **Une seule fois**, **Chaque semaine**, **Chaque mois** ou **Chaque année**. Pour un rappel répété, **Tous les** règle l’écart : **Chaque mois** avec `3` vous prévient tous les trois mois.
:::

:::step title="Choisir l’heure"
Dans **Heure locale**, choisissez l’heure à laquelle vous voulez être prévenu. Par défaut, c’est 9:00. Dans le court formulaire, choisissez **Modifier** à côté de **Heure de notification** pour voir l’**Heure** et le fuseau horaire.
:::

:::step title="L’ajouter"
Choisissez **Ajouter le rappel**, ou **Ajouter le rappel** dans le court formulaire.
:::
::::

Monica affiche **Le rappel est ajouté**, et le liste dans le panneau **Rappels** du contact et dans les **Rappels** du coffre.

## Fuseaux horaires

Chaque rappel a son propre fuseau horaire, réglé sur le vôtre quand vous l’ajoutez. Il le garde ensuite, même si vous changez plus tard de fuseau horaire ou si vous voyagez. Un rappel pour 9:00 à New York arrive à 9:00 à New York, où que vous soyez.

Choisissez un autre fuseau dans **Fuseau horaire** quand le jour dépend d’un autre endroit, par exemple l’anniversaire d’un ami à l’autre bout du monde.

## Modifier ou supprimer un rappel

Sur la page des rappels du contact, ouvrez le menu du rappel et choisissez **Éditer**. Vous pouvez tout modifier dans le formulaire. Changer la date, l’heure, le fuseau horaire ou la fréquence annule les dates à venir et en planifie de nouvelles à partir du nouveau calendrier. Les réponses déjà données sont conservées.

Un rappel construit à partir d’un champ de date n’a pas de date propre à modifier. Changez plutôt la date dans la section du contact, ou décochez **Me rappeler cette date** pour l’arrêter.

:::warning
Supprimer un rappel l’arrête. Plus rien n’est envoyé, et les dates qui attendent encore une réponse sont abandonnées. Les réponses déjà données sont conservées. Le rappel attend 30 jours dans la corbeille du coffre, où il peut être restauré.
:::

Pour le supprimer, ouvrez le menu du rappel et choisissez **Supprimer**, puis **Supprimer le rappel**.

## L’essayer avant le jour J

Pour voir à quoi ressemble un rappel quand il arrive, ouvrez les **Rappels** du coffre, choisissez **Plus** sur le rappel, puis **M’envoyer un test** et **L’envoyer**. Monica vous l’envoie aussitôt par e-mail. Rien d’autre ne change, et le vrai rappel arrive toujours le jour venu.

## Pour aller plus loin

- @doc(reminders.answer, "Répondre au rappel") quand le jour arrive.
- @doc(notifications.channels, "Choisir comment vous êtes prévenu").
