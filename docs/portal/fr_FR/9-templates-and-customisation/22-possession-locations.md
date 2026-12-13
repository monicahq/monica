---
id: customise.possession-locations
title: Enregistrer où un bien est rangé
description: Enregistrez où un bien est rangé aujourd’hui, déplacez-le ailleurs, et gardez la trace de tous les endroits où il est passé.
slug: enregistrer-ou-un-bien-est-range
section: modeles-et-personnalisation
last_updated: 2026-11-20
---

# Enregistrer où un bien est rangé

Les choses bougent. Une montre part une semaine chez le bijoutier, un tableau quitte l’entrée pour le bureau, une boîte de lettres part en garde-meuble pendant votre absence. La section **Emplacements** de l’un de vos @doc(customise.possessions, "biens") répond à deux questions : où est-il maintenant, et où est-il passé ?

Le baby-foot de Chandler et Joey est resté dans leur salon à partir de 1996, est parti dans le garde-meuble en 2004 quand ils ont déménagé, et est revenu chez Joey, dans son nouveau logement, en 2005. Cela fait trois séjours : un dans le salon, un dans le garde-meuble, et un chez Joey, où se trouve le baby-foot aujourd’hui.

Ouvrez un bien et choisissez **Emplacements** dans la liste de ses sections. Le nombre à côté indique combien de séjours il compte.

## Séjours et emplacements

Un séjour est un endroit et les jours que le bien y a passés. L’endroit est l’un de vos @doc(customise.locations, "emplacements"), créés une fois dans les paramètres et partagés par tous les biens. **Gérer les emplacements**, en haut de la section, les ouvre.

Le séjour sans jour de départ est le séjour en cours : l’endroit où se trouve le bien maintenant. Un bien en a au plus un. C’est aussi l’emplacement affiché dans **Tous les biens** et sur la page du bien : les deux ne se contredisent donc jamais.

## Lire où il est et où il est passé

Quand le bien a un séjour en cours, **Conservé actuellement dans** affiche l’emplacement avec ceux qui l’entourent, par exemple `Central Perk › Arrière-salle`, ainsi que l’adresse de l’endroit le plus proche qui en a une. En dessous, **Depuis** donne le jour où il est arrivé, **Durée sur place** depuis combien de temps il s’y trouve, et **Pourquoi il s’y trouve** la raison que vous avez donnée.

Quand aucun séjour n’est en cours, la section indique que le bien n’est rangé nulle part pour le moment.

**Tous les séjours** suit, du plus récent au plus ancien, avec le nombre de séjours et le nombre d’emplacements concernés. Chaque séjour donne son emplacement, sa période, sa durée, son motif et sa note. Celui en cours indique **Ici actuellement**. Quand rien n’a été enregistré entre deux séjours, une ligne entre eux dit pendant combien de temps.

## Le déplacer ailleurs

Déplacer un bien clôt le séjour en cours et ouvre le suivant, le même jour.

::::steps
:::step title="Ouvrir le formulaire"
Dans **Emplacements**, choisissez **Déplacer ailleurs**.

::screenshot{label="La page Emplacements de la bague de fiançailles, avec le bouton Déplacer ailleurs et son séjour dans la Chambre de Maison" src="1-possessions.locationStays.index.webp"}
:::

:::step title="Choisir où il va"
Choisissez un emplacement sous **Déplacer vers**. Chacun est affiché avec ceux dans lesquels il se trouve, ce qui permet de distinguer deux étagères portant le même nom.
:::

:::step title="Dire quand et pourquoi"
**Déplacé le** prend la date du jour ; changez-la si le déplacement a eu lieu plus tôt. Ajoutez un **Motif** et une **Note** s’ils méritent d’être retenus. Une ligne sous le formulaire dit quel séjour se clôt et lequel s’ouvre.
:::

:::step title="Enregistrer le déplacement"
Choisissez **Le déplacer**.
:::
::::

Un déplacement est refusé quand le bien se trouve déjà à cet emplacement, et quand son jour précède le jour où le séjour en cours a commencé. Dans ce second cas, corrigez plutôt le séjour en cours.

Choisir un emplacement quand vous @doc(customise.possessions, "ajoutez un bien") ouvre son premier séjour, le jour où vous l’ajoutez. Changer l’emplacement dans le formulaire d’édition du bien est un déplacement daté de ce jour-là, et le vider clôt le séjour en cours ce jour-là.

## Corriger un séjour

La mémoire n’est pas toujours exacte. Choisissez **Corriger** sur un séjour pour changer son emplacement, le jour d’arrivée, le jour de départ, son motif ou sa note. Laissez **Arrivée** vide quand vous ne connaissez pas le jour.

Corriger un séjour ne change que ce séjour. Les séjours qui précèdent et qui suivent gardent leurs dates : corrigez-les aussi si elles ont changé. Un séjour passé garde toujours un jour de départ. Le séjour en cours n’en a pas : déplacez le bien pour le clore.

## Supprimer un séjour

Choisissez **Supprimer** sur un séjour enregistré par erreur. Sa période apparaît alors comme non renseignée, et l’emplacement lui-même reste dans vos emplacements. Supprimer le séjour en cours laisse le bien sans emplacement actuel jusqu’à ce que vous le déplaciez.

:::warning
La suppression d’un séjour est définitive.
:::

Choisissez de nouveau **Supprimer** pour confirmer, ou **La garder** pour le laisser tel qu’il était. Supprimer un bien supprime ses séjours avec lui.

## Un emplacement qui a un historique ne peut pas être supprimé

Un emplacement auquel se rapporte un séjour, actuel ou passé, ne peut pas être supprimé de vos emplacements : l’historique de vos biens n’est donc jamais perdu par accident. Les paramètres indiquent combien de séjours s’y trouvent. Corrigez ou supprimez d’abord ces séjours.

## Depuis l’API ou un assistant

Les séjours peuvent aussi être listés, déplacés, corrigés et supprimés par la [référence de l’API](/docs/api) et par un assistant connecté, comme l’explique le [guide MCP](/docs/mcp).
