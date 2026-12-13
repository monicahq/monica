---
id: reminders.how-they-work
title: Comment les rappels vous parviennent
description: Découvrez quand un rappel est envoyé, pourquoi il garde son propre fuseau horaire, et ce qui peut le retenir.
slug: comment-les-rappels-vous-parviennent
section: rappels-et-notifications
last_updated: 2026-09-29
---

# Comment les rappels vous parviennent

Quand exactement vous êtes prévenu, sur quel canal, et ce qui peut retenir un rappel.

## Un rappel et ses dates

Un rappel est une règle : « L’anniversaire de Chandler, chaque année le 8 avril, à 9:00 heure de New York ». Chaque jour où tombe la règle est une date à part entière, à laquelle vous répondez séparément. Un rappel qui se répète a beaucoup de dates, et un rappel qui n’a lieu qu’une fois a une seule date.

Monica ne garde pas toutes les dates futures à la fois. Chaque nuit, elle planifie les dates qui tombent dans les mois à venir, 90 jours par défaut, et en ajoute d’autres au fil du temps. C’est pourquoi les **Rappels** du coffre montrent les prochains mois plutôt que les dix prochaines années.

Quand vous changez le calendrier d’un rappel, Monica annule les dates qu’elle avait planifiées et en planifie de nouvelles à partir de la nouvelle règle. Les dates auxquelles vous avez déjà répondu restent telles qu’elles étaient.

## Le jour venu

Une date est due à son heure locale, dans le fuseau horaire propre au rappel. Toutes les quelques minutes, Monica envoie ce qui est arrivé à échéance, une fois sur chaque canal que vous avez activé. Un rappel pour 9:00 arrive donc à 9:00, ou quelques minutes après.

Rien n’est envoyé avant le jour. Monica ne vous prévient jamais une semaine avant un anniversaire : si vous voulez le temps d’acheter un cadeau, ajoutez un second rappel une semaine plus tôt.

## Pourquoi un rappel garde son propre fuseau horaire

Chaque rappel est réglé dans le fuseau horaire que vous avez choisi en l’ajoutant, et le garde. Si vous passez de New York à Londres, le rappel de l’anniversaire de Chandler arrive toujours à 9:00 heure de New York, soit 14:00 à Londres. Monica fonctionne ainsi pour qu’une date liée à un lieu ne dérive jamais parce que vous avez voyagé ou changé un réglage. Modifiez le rappel pour lui donner un autre fuseau.

## Quand un canal échoue

Si un canal n’accepte pas une notification, Monica réessaie, jusqu’à trois tentatives en tout par défaut. Si rien ne passe sur ce canal plusieurs fois de suite, cinq par défaut, Monica désactive le canal et vous envoie un e-mail avec l’objet **Telegram a été désactivé**, ou le nom du canal qui a échoué, en indiquant ce qui est revenu. Rien n’est perdu : corrigez les réglages, réactivez le canal, et il transporte de nouveau les notifications. @doc(notifications.channels) montre où.

Les nombres de cette page sont des valeurs par défaut. La personne qui gère votre Monica peut les modifier.

## Heures calmes et résumé quotidien

Monica peut retenir les notifications pendant des heures calmes, comme la nuit, et les envoyer quand ces heures se terminent. Elle peut aussi regrouper les notifications d’une journée en un seul résumé, envoyé à l’heure que vous choisissez, au lieu d’un message chacune.

Les deux se règlent aujourd’hui via l’[API](/docs/api). Aucun écran de l’application ne permet encore de les modifier.

## Ce qui arrête un rappel

- **Vous répondez à la date.** Tout ce qui attendait d’être envoyé pour cette date est abandonné. @doc(reminders.answer) explique les réponses.
- **Vous supprimez le rappel.** Plus rien n’est envoyé.
- **Le contact est supprimé.** Ses rappels s’arrêtent avec lui.
- **La date lue disparaît.** Un rappel d’anniversaire s’arrête quand l’anniversaire est effacé, et un nouveau peut être construit quand vous écrivez de nouveau la date. Il s’arrête aussi quand le champ quitte le modèle du contact, et repart tout seul quand le champ revient.
- **Aucun canal n’est activé.** Monica continue d’enregistrer vos rappels, et vous ne les voyez que lorsque vous ouvrez l’application.

## Pour aller plus loin

- @doc(notifications.channels, "Choisir comment vous êtes prévenu").
- @doc(reminders.create, "Créer un rappel").
