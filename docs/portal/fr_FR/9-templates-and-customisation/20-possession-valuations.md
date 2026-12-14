---
id: customise.possession-valuations
title: Enregistrer ce que vaut un bien
description: Enregistrez des estimations de ce que vaut un bien, chacune à sa date, et voyez comment sa valeur a évolué au fil des ans.
slug: enregistrer-ce-que-vaut-un-bien
section: modeles-et-personnalisation
last_updated: 2026-11-20
---

# Enregistrer ce que vaut un bien

Une estimation dit ce que valait l’un de vos @doc(customise.possessions, "biens") un jour donné, et d’où vient ce chiffre : votre propre estimation, une expertise, une déclaration d’assurance, un résultat de vente aux enchères, une annonce comparable ou une offre que vous avez reçue. La dernière estimation par date est ce que vaut le bien aujourd’hui.

Monica Geller a estimé la bague de sa grand-mère à 1 500 $ en 2019, d’après des annonces de bagues similaires. En mars 2026, un bijoutier l’a expertisée à 2 100 $. Elle enregistre les deux, et l’expertise devient la valeur actuelle de la bague.

Ouvrez un bien et choisissez **Estimations** dans la liste de ses sections. Le nombre à côté indique combien il en contient.

## Pourquoi une estimation ne se modifie jamais

Chaque estimation est conservée exactement comme vous l’avez enregistrée, et la liste montre ainsi comment la valeur a évolué au fil des ans. Pour corriger un chiffre, enregistrez une nouvelle estimation plutôt que de modifier l’ancienne. Une estimation datée d’avant l’estimation actuelle va dans l’historique, et la valeur actuelle reste où elle est.

Utilisez une estimation chaque fois que quelqu’un met un chiffre sur le bien. La **Valeur déclarée** que vous indiquez à l’ajout d’un bien est ce qu’il coûterait de le remplacer ; dès que le bien contient une estimation, celle-ci prend sa place partout où une valeur actuelle est affichée.

## Lire ce que cela vaut

Le haut de la section relit la valeur :

- **Valeur actuelle** : le montant de la dernière estimation, avec son type et sa date.
- **Variation par rapport à la précédente** : de combien elle a monté ou baissé depuis l’estimation d’avant.
- **Assuré pour** : ce que couvre sa @doc(customise.possession-insurance, "fiche d’assurance") active. Quand c’est moins que la valeur actuelle, la ligne indique de combien.

Deux montants ne sont comparés que s’ils sont dans la même devise. Rien n’est jamais converti.

La **Vue d’ensemble** du bien affiche la même valeur actuelle, d’où elle vient et comment elle a évolué, avec un lien pour en enregistrer une nouvelle. La section **Assurance** y compare aussi la valeur assurée.

## Enregistrer une estimation

::::steps
:::step title="Ouvrir le formulaire"
Dans **Estimations**, choisissez **Enregistrer une estimation**. Vous pouvez aussi choisir **Enregistrer une estimation** dans le menu à côté de **Éditer**, en haut du bien.

::screenshot{label="La page Estimations de la bague de fiançailles, avec le bouton Enregistrer une estimation et son historique de trois estimations" src="1-possessions.valuations.index.webp"}
:::

:::step title="Dire d’où vient le chiffre"
Choisissez un **Type**, la **Date** à laquelle le chiffre s’applique, et un **Niveau de confiance** si vous savez à quel point il est sûr : certaine, probable ou incertaine.
:::

:::step title="Saisir le montant"
Remplissez le **Montant** et sa **Devise**. Une ligne en dessous dit ce que l’estimation change : si elle devient la valeur actuelle, et de combien elle la fait bouger.
:::

:::step title="L’enregistrer"
Ajoutez si vous le souhaitez qui a donné le chiffre, comment, un numéro de référence, un lien où le vérifier, une note, ou un certificat ou une annonce, puis choisissez **Ajouter une estimation**.
:::
::::

Le type, la date, le montant et sa devise sont obligatoires.

## Lire l’historique

Les estimations sont listées de la plus récente à la plus ancienne, et celle qui donne la valeur actuelle porte la mention **Valeur actuelle**. Chacune donne son type, sa date, qui l’a donnée, son montant et son évolution par rapport à celle d’avant, puis son niveau de confiance, sa méthode, sa référence, son lien source, sa note et les documents qui lui sont attachés.

## En supprimer une

Ne supprimez une estimation que si elle a été enregistrée par erreur, par exemple saisie deux fois. Choisissez **Supprimer**, et l’avertissement dit ce que devient la valeur actuelle une fois l’estimation supprimée.

:::warning
La suppression d’une estimation est définitive, et les documents qui lui sont attachés disparaissent avec elle.
:::

Choisissez de nouveau **Supprimer** pour confirmer, ou **La garder** pour la laisser telle qu’elle était. Supprimer un bien supprime ses estimations avec lui.

## Depuis l’API ou un assistant

Les estimations peuvent aussi être listées, enregistrées et supprimées par la [référence de l’API](/docs/api) et par un assistant connecté, comme l’explique le [guide MCP](/docs/mcp).
