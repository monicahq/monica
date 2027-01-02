---
id: reminders.answer
title: Répondre à un rappel
description: Dites à Monica si vous y avez pensé ou si vous avez oublié quand le jour d’un rappel arrive, et retrouvez ce qui est en retard ou à venir.
slug: repondre-a-un-rappel
section: rappels-et-notifications
last_updated: 2027-01-01
---

# Répondre à un rappel

Quand le jour d’un rappel arrive, dites à Monica si vous avez fait ce dont il s’agissait. Votre réponse clôt cette date, arrête tout ce qui attendait encore d’être envoyé pour elle, et est conservée pour que vous voyiez avec le temps avec qui vous gardez le contact.

## Où attendent les rappels

Chaque date à laquelle tombe un rappel attend votre réponse à trois endroits :

- **Sur la page du contact.** Le panneau **Rappels** de l’onglet **Vue d’ensemble** liste ses dates, sous **Tous**, **En retard**, **Aujourd’hui** et **À venir**.
- **Sur la page des rappels du contact.** Choisissez **Tous les rappels sur Chandler** en bas de ce panneau. Elle ajoute un **Historique** des dates déjà répondues, et montre combien vous en avez retenues et oubliées au cours des 12 derniers mois.
- **Dans le coffre.** Dans la barre latérale du coffre, choisissez **Rappels**. **À venir** liste toutes les dates encore à venir dans le coffre, celles en retard en premier. Sous **Regroupé par**, choisissez **Quand il est envoyé** ou **Contact**.

::screenshot{label="L’écran Rappels du coffre sur l’onglet À venir, avec un rappel en retard au sujet de Chandler Bing montrant J’y ai pensé et J’ai oublié, puis les rappels à venir" src="1-reminders.index.webp"}

Les **Rappels** du coffre ont aussi deux autres onglets. **Envoyés** liste les rappels déjà délivrés, et sur quel canal. **Historique** liste les réponses que vous avez données.

## Demander à un assistant ce qui arrive

Un assistant connecté à Monica peut répondre en une fois à la même question que le tableau de bord du coffre : « De quoi dois-je me souvenir aujourd’hui et cette semaine dans mon coffre Amis ? » Il liste ce qui est en retard, ce qui tombe aujourd’hui et ce qui arrive dans les sept prochains jours, pour chaque contact et chaque groupe du coffre. Demandez une période plus longue, jusqu’à un an, et il regarde plus loin.

Pour ne parler que des anniversaires, dites-le : « C’est l’anniversaire de qui aujourd’hui, et de qui bientôt ? » L’assistant trouve alors aussi les anniversaires pour lesquels personne n’a demandé de rappel, et vous dit quel âge chaque personne atteint quand l’année de naissance est connue. Un anniversaire écrit dans un champ marqué comme sensible reste caché à un assistant.

Lisez @doc(integrations.overview) pour connecter un assistant. Un script peut poser la même question via l’[API](/docs/api).

## Répondre à une date

À la date, choisissez l’une des deux réponses :

- **J’y ai pensé**, si vous avez fait ce dont parlait le rappel. Vous pouvez la choisir dès le jour même.
- **J’ai oublié**, si le jour est passé. Vous pouvez la choisir à partir du lendemain.

Monica affiche **Enregistré comme pensé** ou **Enregistré comme oublié**, et déplace la date dans l’historique.

Une réponse est définitive. Une fois que vous avez répondu pour une date, vous ne pouvez plus la changer, et rien de ce qui attendait d’être envoyé pour cette date ne part. Le rappel lui-même continue : un anniversaire annuel revient l’année suivante, avec une nouvelle date à laquelle répondre.

Une date à laquelle vous ne répondez pas reste sous **En retard**. Elle n’empêche pas les dates suivantes d’arriver.

Un rappel peut aussi créer une tâche chaque fois qu’il tombe, comme l’explique @doc(tasks.overview). La date et la tâche se closent séparément : répondre à la date ne termine pas la tâche, et terminer la tâche ne répond pas à la date.

## Quand un rappel s’arrête

Un rappel peut s’arrêter tout seul, et sa page explique alors pourquoi :

- **Rien n’est envoyé tant que l’enregistrement est supprimé.** Le contact concerné a été supprimé.
- **Ce rappel n’a aucune date à suivre.** Il lisait une date dans un champ, et la date a été effacée. Écrivez de nouveau la date sur le contact, avec **Me rappeler cette date** cochée, pour construire un nouveau rappel.
- **Ce rappel n’a aucun champ à lire.** Le champ qu’il lisait a été retiré du modèle du contact. Remettez le champ, et le rappel repart tout seul.
- **Rien n’est envoyé tant que la tâche est close.** La tâche concernée est terminée ou annulée. Rouvrez la tâche, et les dates encore à venir reviennent.

## Pour aller plus loin

- Lisez @doc(reminders.how-they-work) pour savoir exactement quand un rappel vous parvient.
- @doc(reminders.create, "Créer un autre rappel").
