---
id: customise.possession-insurance
title: Enregistrer comment un bien est assuré
description: Enregistrez qui assure un bien, pour combien et jusqu’à quand, une fiche par période de contrat.
slug: enregistrer-comment-un-bien-est-assure
section: modeles-et-personnalisation
last_updated: 2026-11-20
---

# Enregistrer comment un bien est assuré

Une fiche d’assurance dit qui assure l’un de vos @doc(customise.possessions, "biens"), pour combien, et jusqu’à quand. Chaque fiche couvre une période de contrat : la liste des fiches est donc l’historique de la couverture du bien.

Monica Geller assure la bague de sa grand-mère avec son assurance habitation, pour 1 900 $, déclarée individuellement, jusqu’au 1er janvier 2027. Quand le contrat est renouvelé avec une nouvelle valeur, elle ajoute une nouvelle fiche et marque l’ancienne comme expirée.

Ouvrez un bien et choisissez **Assurance** dans la liste de ses sections, juste sous **Transactions**. Le nombre à côté indique combien de fiches il contient.

## Pourquoi c’est utile

Le haut de la section relit la couverture :

- **Assuré pour l’instant** : la valeur assurée de la fiche active, l’assureur, et si le bien est déclaré individuellement ou fait partie du contenu général du logement.
- **Valeur estimée actuelle** : la dernière @doc(customise.possession-valuations, "estimation") du bien, ou sa valeur déclarée tant qu’il n’en a aucune, et comment elle se compare à la valeur assurée.
- **Prochain renouvellement** : le jour où la fiche active se termine ou est renouvelée, et dans combien de temps.

Quand le bien est assuré pour moins que cette valeur, un avertissement indique de combien et suggère de demander à l’assureur de mettre à jour la valeur assurée avant le renouvellement. Les deux valeurs ne sont comparées que si elles sont dans la même devise. Rien n’est jamais converti.

La **Vue d’ensemble** du bien lit sa ligne **Assuré** dans la même fiche.

## Ajouter une fiche

::::steps
:::step title="Ouvrir le formulaire"
Dans **Assurance**, choisissez **Ajouter une fiche d’assurance**.

::screenshot{label="La page Assurance de la bague de fiançailles, avec le bouton Ajouter une fiche d’assurance et le contrat Chubb dans la liste" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Nommer l’assureur et le statut"
Écrivez l’**Assureur** et choisissez un **Statut** : actif, en attente, expiré ou annulé. Le statut est celui que vous choisissez ; il ne change pas tout seul quand la date de fin passe.
:::

:::step title="Saisir la valeur et les dates"
Remplissez la **Valeur assurée** et sa **Devise**, ainsi que la **Franchise** s’il y en a une. Indiquez le jour de **Début** de la période et le jour de **Fin ou renouvellement**, ou laissez la fin vide pour un contrat sans date de fin.

::screenshot{label="Le formulaire de fiche d’assurance, rempli avec le contrat Chubb de la bague de fiançailles, sa valeur assurée, sa devise, sa franchise et sa date de début" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="L’enregistrer"
Cochez **Déclaré individuellement sur le contrat** quand le contrat nomme ce bien. Ajoutez si vous le souhaitez un numéro de contrat, ce qu’il couvre, la personne à appeler chez l’assureur ou une note, puis choisissez **Ajouter une fiche**.
:::
::::

L’assureur, le statut et la valeur assurée avec sa devise sont obligatoires.

## Lire la liste

Les fiches actives viennent en premier, puis celles en attente, expirées et annulées, la plus récente d’abord dans chaque groupe d’après sa date de début. Chaque fiche donne son assureur et son statut, ce qu’elle couvre, sa valeur assurée, son numéro de contrat, sa période, sa franchise, si le bien est déclaré individuellement, la personne à appeler, sa note, ainsi que le moment où elle a été ajoutée et modifiée pour la dernière fois.

## En corriger ou en supprimer une

Quand un contrat est renouvelé avec une nouvelle valeur assurée, ou que vous changez d’assureur, ajoutez une nouvelle fiche plutôt que de modifier l’ancienne. Choisissez **Éditer** pour corriger une erreur dans une fiche, changez ce qu’il faut, puis choisissez **Enregistrer les modifications**. Les autres fiches ne sont pas touchées.

:::warning
La suppression d’une fiche est définitive, et l’historique de la couverture perd cette période de contrat.
:::

Choisissez **Supprimer**, lisez l’avertissement, puis choisissez de nouveau **Supprimer**, ou **La garder** pour la laisser telle qu’elle était. Supprimer un bien supprime ses fiches d’assurance avec lui.

## Depuis l’API ou un assistant

Les fiches d’assurance peuvent aussi être listées, ajoutées, modifiées et supprimées par la [référence de l’API](/docs/api) et par un assistant connecté, comme l’explique le [guide MCP](/docs/mcp).
