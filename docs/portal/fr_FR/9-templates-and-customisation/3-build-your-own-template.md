---
id: templates.build-your-own
title: Créer votre propre modèle de contact
description: Copiez Contact de base, ajoutez une section Notre rencontre, publiez votre modèle et ajoutez un ami avec lui, pas à pas.
slug: creer-votre-propre-modele-de-contact
section: modeles-et-personnalisation
last_updated: 2026-11-20
---

# Créer votre propre modèle de contact

Créez un modèle à vous pour vos amis, avec une section **Notre rencontre**, publiez-le, puis ajoutez quelqu’un avec lui.

**Contact de base**, le modèle avec lequel Monica vous fait démarrer, couvre ce que la plupart des gens veulent garder. Dans ce tutoriel, vous le copiez, vous ajoutez une section sur la façon dont vous avez rencontré chaque ami, avec une ligne de texte et une date, et vous l’utilisez pour Mike Hannigan.

## Ce que vous allez apprendre

Comment un modèle est copié, modifié en brouillon, publié, puis utilisé pour un nouveau contact. @doc(templates.versions) explique pourquoi les modèles fonctionnent par versions, et mérite d’être lu d’abord.

## Avant de commencer

Il ne vous faut rien d’autre que votre compte. Rien dans ce tutoriel ne modifie un contact que vous avez déjà.

## Étape 1 : copier Contact de base et lui donner un nom

Vous travaillez sur une copie, si bien que **Contact de base** et tous les contacts qui l’utilisent restent tels quels. Vous nommez la copie avant de la créer, car son identifiant d’URL, le nom court qui figure dans l’adresse, ne peut plus être changé ensuite.

::::steps
:::step title="Ouvrir vos modèles"
Ouvrez vos paramètres, et sous **Contacts et types** choisissez **Modèles**. **Contact de base** est listé sous **Fourni avec Monica**.
:::

:::step title="La copier"
Sur **Contact de base**, choisissez **Copier**.

::screenshot{label="L’écran des modèles, avec Contact de base et Animal de base sous Fourni avec Monica, chacun avec Copier et Ouvrir" src="1-settings.templates.index.webp"}
:::

:::step title="Nommer la copie"
Dans **Nom**, remplacez **Copie de Contact de base** par `Amis`. L’**Identifiant d’URL** suit pendant que vous tapez et devient `amis`. Choisissez **Créer la copie**.

::screenshot{label="Le formulaire de copie de Contact de base, avec Copie de Contact de base comme nom et copy-of-basic-contact comme identifiant d’URL" src="2-settings.templateCopy.new.webp"}
:::
::::

**Vérifiez votre travail.** Monica dit **Le modèle est copié** et ouvre le générateur de **Amis**, marqué **Brouillon**, avec `amis` dans l’adresse. La copie est listée sous **Vos modèles**.

## Étape 2 : ajouter la section Notre rencontre

::::steps
:::step title="Ouvrir l’onglet Général"
Dans le générateur, choisissez l’onglet **Général**.
:::

:::step title="Ajouter une section"
Choisissez **Ajouter une section à Général**. Choisissez une marque, tapez `Notre rencontre` dans **Nom de la section**, puis choisissez **L’ajouter**.
:::

:::step title="Ajouter une ligne de texte"
Dans **Notre rencontre**, choisissez **Ajouter un champ**. Tapez `Où` dans **Libellé**, choisissez **Texte court**, puis choisissez **Ajouter le champ**.
:::

:::step title="Ajouter une date"
Choisissez à nouveau **Ajouter un champ**. Tapez `Quand` dans **Libellé**, choisissez **Date**, puis choisissez **Ajouter le champ**.

::screenshot{label="La section Notre rencontre dans le générateur du brouillon Amis, avec un champ Où de type texte court et un champ Quand de type date" src="3-settings.templateBuilder.index--draft.webp"}
:::
::::

**Vérifiez votre travail.** **Notre rencontre** figure sur l’onglet **Général** du brouillon, avec ses deux champs. Choisissez un champ pour voir ses réglages dans le panneau à côté, comme **Obligatoire** ou **Sensible**.

## Étape 3 : le publier

Un brouillon est invisible pour vos contacts. Le publier en fait une version qu’ils peuvent utiliser.

::::steps
:::step title="Publier"
Choisissez **Publier cette version**.
:::
::::

**Vérifiez votre travail.** Monica dit **La version 1 est publiée**. Le générateur indique maintenant **Cette version est publiée, elle ne peut donc plus être modifiée** : une modification ultérieure démarre une nouvelle version à côté.

::screenshot{label="L’en-tête du modèle Amis après la publication, avec la version 1 marquée Publiée et un bouton pour créer une nouvelle version" src="4-settings.templateBuilder.index--published.webp"}

## Étape 4 : ajouter Mike avec ce modèle

::::steps
:::step title="Ouvrir le formulaire d’une nouvelle personne"
Dans votre coffre **Personnel**, choisissez **Personnes**, puis **Ajouter quelqu’un**.
:::

:::step title="Choisir le modèle"
Sous **Ce dont part ce contact**, choisissez **Amis** dans **Modèle**. La liste apparaît parce que votre compte a maintenant plus d’un modèle de contact.
:::

:::step title="Saisir le nom"
Tapez `Mike` dans **Prénom** et `Hannigan` dans **Nom**, puis choisissez **Créer le contact**.
:::
::::

**Vérifiez votre travail.** La page de Mike s’ouvre. Sur l’onglet **Général**, **Notre rencontre** attend que vous la remplissiez. Choisissez **Éditer** dans cette section, écrivez `Central Perk` et la date, puis choisissez **Enregistrer cette section**.

::screenshot{label="La section Notre rencontre sur l’onglet Général de Mike Hannigan, avec Central Perk pour le lieu et 6 mars 2003 pour la date" src="5-contacts.show.webp"}

## Ce que vous avez fait

Vous avez copié un modèle, vous l’avez modifié en brouillon, vous l’avez publié, et vous avez donné sa forme à un nouveau contact. **Contact de base**, et chaque contact qui l’utilise, n’ont pas changé.

Si une étape ne correspond pas à ce que vous voyez :

- **Pas de liste Modèle sur le formulaire du nouveau contact.** Elle n’apparaît que si vous avez plus d’un modèle de contact publié. Vérifiez que vous avez publié **Amis** à l’étape 3.
- **Ajouter un champ est refusé.** Le générateur affiche une version publiée. Choisissez **Créer une nouvelle version** pour démarrer d’abord un brouillon.

## Pour aller plus loin

- @doc(templates.change, "Modifier le modèle") à nouveau : votre prochaine modification devient la version 2.
- @doc(templates.apply-new-version, "Faire passer un contact à la version 2") une fois qu’elle est publiée.
- Pour utiliser **Amis** pour chaque nouveau contact d’un coffre, choisissez-le comme modèle par défaut dans @doc(vaults.settings, "les paramètres du coffre").
