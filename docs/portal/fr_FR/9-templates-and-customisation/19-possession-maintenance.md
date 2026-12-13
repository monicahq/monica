---
id: customise.possession-maintenance
title: Enregistrer les travaux effectués sur un bien
description: Enregistrez les travaux effectués sur un bien, une fiche par intervention, et voyez quand la prochaine est prévue.
slug: enregistrer-les-travaux-effectues-sur-un-bien
section: modeles-et-personnalisation
last_updated: 2026-11-20
---

# Enregistrer les travaux effectués sur un bien

Une fiche d’entretien dit quels travaux ont été effectués sur l’un de vos @doc(customise.possessions, "biens"), par qui, et quand il faudra les refaire. Chaque fiche correspond à une intervention sur un exemplaire : une inspection, un nettoyage, une réparation, une restauration. La liste des fiches est l’historique des soins apportés au bien.

Rachel Green fait réviser la montre de sa grand-mère par un horloger le 12 mars 2026, pour 40 $. Elle est arrivée **Usé** et repartie **Comme neuf**, et l’horloger demande à la revoir dans un an. Rachel ajoute une fiche d’entretien pour cette intervention. Quand la montre y retournera l’année prochaine, elle en ajoutera une autre.

Ouvrez un bien et choisissez **Entretien** dans la liste de ses sections, entre **Provenance** et **Prêts**. Le nombre à côté indique combien de fiches il contient.

## Ce que contient une fiche

- **Type** : le genre d’intervention. Choisissez **Inspection**, **Nettoyage**, **Révision**, **Réparation**, **Restauration**, **Remplacement de pièce**, **Conservation** ou **Autre**. Chaque type a sa propre couleur dans la liste.
- **Titre** : ce qui a été fait, en quelques mots, par exemple `Révision annuelle` ou `Nouveau bracelet`.
- **Effectué par** : la personne ou l’atelier qui a fait l’intervention, écrit sous forme de texte.
- **Effectué le** : le jour où l’intervention a été faite. Il ne peut pas être dans le futur.
- **Coût** et **Devise** : ce que l’intervention a coûté. Un coût demande sa devise, et ne peut pas être inférieur à zéro.
- **État avant** et **État après** : l’état dans lequel se trouvait le bien avant et après l’intervention. Ensemble, ils montrent ce que l’intervention a changé.
- **Prochaine dose** : le jour où l’intervention devra être refaite. Il ne peut pas précéder le jour où elle a été faite.
- **Description** : ce qui a été constaté et ce qui a été fait, avec autant de détails que vous le souhaitez.

Les états sont ceux de votre compte, listés dans l’ordre que vous leur avez donné dans @doc(customise.possession-conditions, "États de bien"). Renommez un état à cet endroit et toutes les fiches affichent le nouveau nom. Supprimez-en un et les fiches qui le nommaient affichent **Non renseigné** de ce côté.

Le coût n’est conservé que sur la fiche. Il n’est compté ni dans les @doc(customise.possession-transactions, "transactions") du bien, ni dans sa valeur déclarée, et il n’est jamais converti dans une autre devise. Si vous voulez que l’argent apparaisse avec les transactions, enregistrez aussi une transaction.

## Ajouter une fiche

::::steps
:::step title="Ouvrir le formulaire"
Dans **Entretien**, choisissez **Fiche d’entretien**. Le formulaire **Nouvelle fiche d’entretien** s’ouvre au-dessus de la liste.

::screenshot{label="La page Entretien de la bague de fiançailles, avec le bouton Fiche d’entretien et le nettoyage avec contrôle des griffes dans la liste" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Dire ce qui a été fait"
Choisissez un **Type**, écrivez un **Titre**, et saisissez le jour dans **Effectué le**.
:::

:::step title="Ajouter les détails que vous avez"
Remplissez **Effectué par**, le **Coût** et sa **Devise**, l’**État avant** et l’**État après**, le jour de **Prochaine dose**, et une **Description**, si vous les connaissez.

::screenshot{label="Le formulaire de fiche d’entretien, rempli avec le nettoyage et le contrôle des griffes de la bague de fiançailles, avec son coût, ses états et sa prochaine échéance" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="L’enregistrer"
Choisissez **Ajouter une fiche**. La fiche rejoint la liste et le nombre à côté de **Entretien** se met à jour.
:::
::::

Le type, le titre et le jour de l’intervention sont obligatoires. Tout le reste peut être laissé vide et ajouté plus tard.

## Lire la liste

L’intervention la plus récente vient en premier. Quand deux interventions ont été faites le même jour, celle que vous avez ajoutée en dernier vient en premier.

Chaque fiche donne son type, son titre, son coût (ou **Aucun coût**), la personne qui l’a effectuée, le jour où elle l’a été, l’état avant et après (par exemple **Usé → Comme neuf**), le jour de sa prochaine échéance (ou **Non planifié**), et sa description.

## Quand une intervention est en retard

La fiche la plus récente porte une mention **En retard** quand sa date de prochaine échéance est passée. Une échéance fixée à aujourd’hui n’est pas en retard avant demain.

Seule la fiche la plus récente peut être en retard. Une intervention plus récente remplace le calendrier d’une plus ancienne : si la montre devait être révisée en février et que Rachel l’a fait réviser en mars, la date de février n’a plus d’importance, et seule compte la date fixée en mars.

## En corriger ou en supprimer une

Chaque intervention a sa propre fiche. Quand les travaux sont refaits, ajoutez une nouvelle fiche plutôt que de modifier l’ancienne, afin que l’historique reste complet.

Pour corriger une erreur, choisissez **Éditer** sur la fiche. Le formulaire **Éditer la fiche d’entretien** s’ouvre rempli. Changez ce qu’il faut et choisissez **Enregistrer les modifications**. L’ordre de la liste et la mention **En retard** suivent le changement.

:::warning
La suppression d’une fiche est définitive, et l’historique d’entretien perd cette intervention.
:::

Choisissez **Supprimer**, lisez l’avertissement, puis choisissez de nouveau **Supprimer**, ou **La garder** pour la laisser telle qu’elle était. Supprimer un bien supprime ses fiches d’entretien avec lui.

## Ce qui n’existe pas encore

Les documents, comme une facture ou un certificat de l’atelier, ne peuvent pas encore être attachés à une fiche d’entretien. Pour l’instant, écrivez dans la description ce qui compte dans ces documents.

## Depuis l’API ou un assistant

Les fiches d’entretien peuvent aussi être listées, ajoutées, modifiées et supprimées par la [référence de l’API](/docs/api) et par un assistant connecté, comme l’explique le [guide MCP](/docs/mcp).
