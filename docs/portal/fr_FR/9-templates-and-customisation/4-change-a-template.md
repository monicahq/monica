---
id: templates.change
title: Modifier un modèle
description: Ajoutez, déplacez, renommez ou retirez des pages, des sections et des champs dans un brouillon, puis publiez le résultat comme nouvelle version.
slug: modifier-un-modele
section: modeles-et-personnalisation
last_updated: 2026-11-25
---

# Modifier un modèle

Ajoutez, déplacez, renommez ou retirez les pages, les sections et les champs d’un modèle, puis publiez le résultat comme nouvelle version. Les contacts déjà sur le modèle gardent ce qu’ils affichent jusqu’à ce que vous les fassiez passer à la nouvelle version, comme l’explique @doc(templates.versions).

Ouvrez vos paramètres, choisissez **Modèles**, puis **Ouvrir** sur le modèle, ou **Continuer le brouillon** si un brouillon est déjà en cours.

## Démarrer un brouillon

Une version publiée ne peut pas être modifiée. Le générateur indique **Cette version est publiée, elle ne peut donc plus être modifiée**, et ses commandes sont indisponibles.

::screenshot{label="Le générateur de Contact de base, publié en v1, avec l’avis qu’il ne peut pas être modifié et le bouton Créer une nouvelle version" src="1-settings.templateBuilder.index.webp"}

Choisissez **Créer une nouvelle version**. Monica dit **Un brouillon est commencé** et y copie la version publiée. La version publiée reste inchangée, et chaque contact qui l’utilise fonctionne comme avant. Un modèle a au plus un brouillon : s’il en existe un, **Continuer le brouillon** l’ouvre.

Pour abandonner un brouillon, choisissez **Supprimer le brouillon**, puis **Le supprimer**. Ce qui était publié reste inchangé.

## Pages

Une page est un onglet de la page du contact.

- Choisissez **Ajouter une page** et donnez-lui un nom d’un mot ou deux, comme `Travail`.
- Dans **Cette page**, choisissez **Renommer**, **Réordonner** pour déplacer les onglets vers la gauche ou la droite, ou **Retirer**.

Une page ne peut être retirée que si elle ne contient aucune section, et un modèle garde toujours au moins une page.

## Sections

- **Ajouter une section à Général**, avec le nom de l’onglet où vous êtes, ajoute une section. Choisissez sa marque, donnez-lui un nom, puis choisissez **L’ajouter**.
- **Renommer** change son titre sur ce modèle.
- **Déplacer vers** la met sur une autre page.
- Faites-la glisser par sa poignée pour changer sa place sur la page.
- **Retirer** l’enlève de ce modèle. La section elle-même n’est pas touchée, et tous les autres modèles qui la contiennent restent inchangés.

Une section peut être portée par plusieurs modèles. Quand vous modifiez un champ dans une section partagée ou publiée, Monica donne à la section une nouvelle version, et les autres modèles restent exactement comme ils sont.

## Champs

- **Ajouter un champ** ouvre une page qui demande **Comment ça s’appelle ?** et **Et de quel type de chose s’agit-il ?** Saisissez un **Libellé**, choisissez un type, puis choisissez **Ajouter le champ**. Un type qui propose des choix demande aussi dans quelle liste de valeurs les choix sont pris, comme l’explique @doc(customise.value-lists).
- Choisissez un champ pour ouvrir ses réglages : son **Libellé**, son **Texte d’aide** et son **Texte indicatif**, et s’il est **Obligatoire**, **Sensible** ou **Mis en avant**. Choisissez **Enregistrer le champ**.
- Faites glisser un champ par sa poignée pour le déplacer dans sa section.
- Pour supprimer un champ, ouvrez-le et choisissez **Supprimer le champ**, puis confirmez. Il n’est retiré que du brouillon. La version publiée le garde.

Le type d’un champ est fixé une fois qu’il est ajouté. Pour le changer, retirez le champ et ajoutez celui que vous voulez.

### Champs à l’intérieur d’un bloc répété

Un **Répéteur** contient des champs qui sont demandés de nouveau pour chaque entrée, comme la personne et le rôle de chacune des personnes qui s’occupent d’un animal. Ouvrez le répéteur et choisissez **Ajouter un champ à l’intérieur**. Un répéteur ne peut pas se trouver à l’intérieur d’un autre répéteur.

### Champs sensibles et mis en avant

- **Sensible** masque la valeur à l’écran jusqu’à ce que vous la révéliez, et l’exclut d’un lien de partage sauf si vous incluez les champs sensibles. Ce n’est pas un verrou : toute personne connectée à votre compte peut la révéler.
- **Mis en avant** affiche la valeur dans l’en-tête de la page du contact, en plus de sa section.

Monica utilise aussi certains champs pour repérer les doublons, comme les champs e-mail et téléphone de **Contact de base**. Ce réglage ne peut pas être modifié depuis le générateur pour le moment.

## Publier le brouillon

Choisissez **Publier cette version**. Monica dit que la version est publiée, et elle ne peut plus être modifiée à partir de là.

:::note
Quand un modèle a plusieurs pages, chaque page doit contenir au moins une section avant la publication. Retirez d’abord une page vide, ou ajoutez-lui une section.
:::

Publier ne change aucun contact. Pour faire passer des contacts à la nouvelle version, voyez @doc(templates.apply-new-version). Pour que les nouveaux contacts partent d’elle, choisissez-la comme modèle par défaut dans @doc(vaults.settings, "les paramètres du coffre").

## Ce qu’un modèle décrit

Quand vous créez un modèle, **Ce qu’il décrit** indique s’il est destiné aux contacts ou à un type de fiche que vous avez créé, comme **Animaux**. Cela décide où le modèle est proposé : un modèle pour les contacts n’apparaît que lorsque quelqu’un ajoute un contact, et un modèle pour les animaux seulement lorsque quelqu’un ajoute un animal.

Ce choix ne peut pas être changé plus tard, car chaque fiche créée avec le modèle afficherait alors des champs prévus pour autre chose. Si vous avez choisi le mauvais, créez un autre modèle, et supprimez celui-ci tant que rien ne l’utilise.

## Renommer un modèle ou le supprimer

Sur le modèle, choisissez **Éditer** pour changer son **Nom** et sa **Description**. Son identifiant d’URL, le nom court qui figure dans son adresse, ne change jamais, si bien que les anciens liens continuent de fonctionner.

Pour supprimer un modèle, choisissez **Supprimer le modèle** sur le même écran, puis confirmez. Monica refuse tant qu’un contact utilise encore l’une de ses versions, et dit **Le modèle affiche encore des enregistrements et reste**. Faites d’abord passer ces contacts à un autre modèle, un par un comme l’explique @doc(contacts.change-template), ou tous à la fois depuis les statistiques de la liste, comme l’explique @doc(templates.change-many). L’identifiant d’URL d’un modèle supprimé reste pris, pour qu’un ancien lien ne puisse jamais mener à autre chose.

Votre dernier modèle pour les contacts ne peut pas être supprimé, car un nouveau coffre part de lui pour votre propre contact. L’écran le dit à la place du bouton. Quand vous supprimez un modèle à partir duquel un coffre crée ses nouvelles fiches, ce coffre passe à **Contact de base**, ou au modèle suivant fourni par Monica quand Contact de base n’existe plus, puis à l’un des vôtres.

Les écrans parlent de désactiver un modèle plutôt que de le supprimer. Il n’existe pas encore de commande pour cela sur le web.

## Modèles fournis

Les modèles que Monica fournit, comme **Contact de base**, **Animal de base** et **Animal**, sont listés sous **Fourni avec Monica**. Ils fonctionnent tels quels, et la liste suggère d’en copier un avant de le modifier. Suivez @doc(templates.build-your-own) pour en faire une copie à vous.

## Pour aller plus loin

- @doc(templates.apply-new-version, "Faire passer des contacts à la nouvelle version").
- @doc(templates.import-export, "Partager le modèle sous forme de fichier").
