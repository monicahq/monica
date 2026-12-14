---
id: customise.possession-loans
title: Enregistrer qui a un bien
description: Enregistrez un bien prêté à quelqu’un ou emprunté à quelqu’un, voyez qui l’a en ce moment, et marquez-le comme rendu.
slug: enregistrer-qui-a-un-bien
section: modeles-et-personnalisation
last_updated: 2026-11-20
---

# Enregistrer qui a un bien

Des choses quittent vos mains sans changer de propriétaire. Un appareil photo part chez un ami pour des vacances, un tableau part dans un musée pour une exposition, une perceuse vient du voisin pour un week-end. La section **Prêts** de l’un de vos @doc(customise.possessions, "biens") répond à deux questions : qui l’a en ce moment, et pour quand doit-il être rendu ?

Ross a prêté son clavier à Phoebe le 2 mai, pour un concert, et elle a promis de le rendre avant le 10. Cela fait un prêt : prêté à Phoebe, actif, à rendre le 10 mai.

Ouvrez un bien et choisissez **Prêts** dans la liste de ses sections. Le nombre à côté indique combien de prêts il compte.

## Prêts et propriété

Un prêt ne change jamais qui possède le bien : il n’ajoute donc rien à ses @doc(customise.possession-transactions, "transactions"). Il enregistre une personne, un sens et quelques dates.

- **Prêté** signifie que le bien a quitté vos mains. **Emprunté** signifie qu’il est venu entre elles depuis quelqu’un d’autre.
- Un prêt est **Prévu**, **Active** ou **Rendu**. Un bien a au plus un prêt actif, puisqu’il ne peut pas être à deux endroits à la fois.
- La personne est l’un de vos contacts du même coffre : le prêt apparaît donc aussi sur sa page.

## Voir qui l’a

Quand un prêt est actif, un panneau en haut de la section dit qui a le bien depuis quand, et pour quand il doit être rendu. Une fois le jour de retour passé, il indique il y a combien de jours. Sans prêt actif, la section dit que le bien n’est prêté à personne pour le moment.

**Tous les prêts** suit, du plus récent au plus ancien, avec le nombre de prêts et combien d’entre eux étaient des prêts consentis. Chaque prêt donne la personne, un statut, sa période, son motif, et l’état dans lequel le bien est parti, l’état dans lequel il est revenu ou son jour de retour, ainsi qu’une éventuelle caution. Le statut affiche **Chez cette personne en ce moment** pour un prêt actif, **En retard** une fois son jour de retour passé, **Prévu** ou **Rendu**.

## Le prêter à quelqu’un

::::steps
:::step title="Ouvrir le formulaire"
Dans **Prêts**, choisissez **Ajouter un prêt**.

::screenshot{label="La page Prêts de la bague de fiançailles, avec le bouton Ajouter un prêt et le prêt à Rachel Green dans la liste, marqué comme rendu" src="1-possessions.loans.index.webp"}
:::

:::step title="Dire dans quel sens il va"
Choisissez **Prêté** ou **Emprunté** sous **Sens**, ainsi que le **Statut**. Un nouveau prêt démarre comme actif.
:::

:::step title="Choisir la personne"
Saisissez un nom sous **Contact** et choisissez la personne parmi vos contacts de ce coffre. Quand personne ne correspond, choisissez **Créer** pour noter un nouveau contact avec le prêt. Seul un prénom est nécessaire ; le reste de sa page pourra être rempli plus tard.
:::

:::step title="Ajouter les détails"
**Date de début** prend la date du jour. Ajoutez le jour de **Retour prévu**, l’état dans lequel le bien est parti, une caution et sa devise, ainsi qu’un **Motif** s’ils méritent d’être retenus. Une ligne sous le formulaire résume ce que le prêt enregistre.

::screenshot{label="Le formulaire de prêt, rempli avec le prêt de la bague de fiançailles à Rachel Green, avec ses dates, ses états et son motif" src="2-possessions.loans.edit.webp"}
:::

:::step title="Enregistrer le prêt"
Choisissez **Ajouter le prêt**.
:::
::::

Un prêt est refusé quand un autre prêt du même bien est déjà actif. Marquez d’abord celui-là comme rendu.

## Le marquer comme rendu

Quand le bien revient, choisissez **Marquer comme rendu** sur le panneau ou sur le prêt. Le formulaire s’ouvre avec le statut réglé sur **Rendu** et **Rendu le** réglé sur la date du jour. Ajoutez l’état dans lequel il est revenu, puis choisissez **Enregistrer les modifications**.

## Le garder dans la provenance

Certains prêts font partie de l’histoire d’un bien : un tableau montré dans une exposition, une montre photographiée pour un livre. Cochez **Ajouter à la provenance** et le prêt enregistre un changement de garde dans la @doc(customise.possession-provenance, "provenance") quand il commence et un autre quand il se termine. Modifier le prêt maintient les deux à jour, et décocher la case les supprime. Les prêts personnels peuvent être laissés de côté.

## Modifier ou supprimer un prêt

Choisissez **Éditer** sur un prêt pour en changer n’importe quel élément. Choisissez **Supprimer** sur un prêt enregistré par erreur.

:::warning
La suppression d’un prêt est définitive. Ses événements de provenance sont supprimés avec lui.
:::

Choisissez de nouveau **Supprimer** pour confirmer, ou **La garder** pour le laisser tel qu’il était. La personne reste dans vos contacts. Supprimer un bien supprime ses prêts avec lui.

## Sur la page de la personne

Quelqu’un qui a eu ou prêté l’un de vos biens affiche sur sa page un panneau **Prêts**, chaque prêt menant au bien. Supprimer ce contact conserve le prêt, qui nomme alors un contact supprimé. Fusionner deux contacts rassemble leurs prêts, et annuler la fusion les leur rend.

## Depuis l’API ou un assistant

Les prêts peuvent aussi être listés, enregistrés, modifiés et supprimés par la [référence de l’API](/docs/api) et par un assistant connecté, comme l’explique le [guide MCP](/docs/mcp).
