---
id: account.preferences
title: Choisir votre langue, vos formats et votre fuseau horaire
description: Réglez la langue, les formats d’heure et de date, les séparateurs de nombres, le fuseau horaire, la liste des coffres et le guide des premiers pas que Monica utilise pour vous sur chaque appareil.
slug: choisir-votre-langue-vos-formats-et-votre-fuseau-horaire
section: votre-compte-et-securite
last_updated: 2027-01-01
---

# Choisir votre langue, vos formats et votre fuseau horaire

Ouvrez vos paramètres et choisissez **Préférences**. Chaque option s’enregistre dès que vous la choisissez, et vous suit sur tous les appareils depuis lesquels vous vous connectez.

::screenshot{label="L’écran Préférences, avec Langue, Format de l’heure, Format de date, Format des nombres, Liens et le sélecteur de fuseau horaire" src="1-settings.preferences.index.webp"}

## Langue et formats

- **Langue** est la langue dans laquelle Monica s’affiche. Monica parle 33 langues. Les noms de vos contacts sont aussi triés comme le fait cette langue.
- **Format de l’heure** est **24 heures**, comme 14:00, ou **12 heures**, comme 2:00 PM.
- **Format de date** décide de l’ordre du jour, du mois et de l’année. La liste montre chaque choix sous forme de date d’exemple, par exemple 21/09/2026. Le premier suit l’ordre habituel de votre langue.
- **Format des nombres** décide des séparateurs dans un nombre. La liste montre chaque choix sous forme d’exemple, par exemple 1,234.56. Le premier suit votre langue.
- **Liens** décide avec quoi s’écrit l’adresse d’un coffre ou d’une personne : **Noms lisibles**, comme `/vaults/personal/contacts/rachel-green`, ou **Identifiants**, une suite de lettres et de chiffres qui ne change jamais avec un nom. Les adresses que vous avez déjà enregistrées continuent de fonctionner dans les deux cas.

La ligne au bas de la section montre l’heure et la date telles que Monica les écrira.

## Gravatar

Gravatar, sur gravatar.com, est un service gratuit où chacun associe une image à son adresse e-mail. De nombreux sites l’utilisent pour afficher un visage à côté d’un nom. Si Rachel Green a un Gravatar pour `rachel@friends.example`, tout site qui connaît cette adresse peut afficher son image.

Activez **Utiliser Gravatar pour les contacts sans photo** pour que Monica fasse de même. Une personne à qui vous n’avez pas donné de photo apparaît alors avec l’image qu’elle a choisie sur Gravatar, à la place de ses initiales, partout où Monica l’affiche : dans les listes, sur sa page, dans la recherche et sur le tableau de bord. Monica essaie ses adresses e-mail dans l’ordre où sa page les montre, et utilise la première qui a une image. Une personne sans Gravatar garde ses initiales.

Le réglage reste désactivé tant que vous ne l’activez pas. Une photo que vous envoyez passe toujours en premier, donc l’activer ne remplace jamais une image que vous avez choisie.

### Ce que Gravatar apprend

Monica interroge Gravatar en votre nom, depuis son propre serveur, jamais depuis votre navigateur. Gravatar reçoit une forme brouillée de l’adresse e-mail, qu’il ne peut pas retransformer en adresse. Il ne reçoit jamais l’adresse elle-même, le nom de la personne, votre nom ou votre adresse IP, et il n’apprend jamais que la demande vient de vous.

Monica garde l’image reçue pendant une semaine au plus, si bien que Gravatar est rarement interrogé. L’image est seulement affichée : elle n’est pas enregistrée comme photo de la personne, et elle ne fait partie ni d’un export ni de ce que votre téléphone synchronise.

:::note
Une adresse e-mail marquée comme sensible n’est jamais envoyée à Gravatar.
:::

## Fuseau horaire

Cherchez la ville où vous êtes, ou son pays, et choisissez-la dans la liste. Vous pouvez aussi cliquer sur la carte, ou choisir **Utiliser mon appareil** pour prendre le fuseau horaire que signale votre navigateur.

Votre fuseau horaire décide de la façon dont les dates et les heures sont écrites pour vous. Il ne déplace pas les rappels que vous avez déjà définis : chacun garde le fuseau horaire avec lequel il a été créé, comme l’explique @doc(reminders.how-they-work).

## La liste des coffres

Se connecter, cliquer sur le logo et quitter les paramètres vous mènent directement à votre coffre par défaut. Pour ouvrir un autre coffre, utilisez le sélecteur de coffre en haut de l’écran, qui propose aussi **Nouveau coffre**.

Si vous tenez plusieurs coffres et préférez en choisir un à chaque fois, allez dans **Coffres** et activez **Afficher la liste des coffres**. Monica affiche alors **Vos coffres** à ces endroits, avec une carte pour chaque coffre.

La liste est désactivée pour un nouveau compte. Si vous avez créé votre compte avant janvier 2027, elle reste activée jusqu’à ce que vous la désactiviez.

Tant que la liste est désactivée, votre coffre par défaut ne peut pas être supprimé, puisque c’est là que Monica vous emmène. Son bouton **Supprimer ce coffre** est grisé et en dit la raison. Pour le supprimer, réactivez d’abord **Afficher la liste des coffres**. Vos autres coffres peuvent toujours être supprimés. @doc(vaults.delete) explique ce que supprime la suppression d’un coffre.

Si vous n’avez aucun coffre, Monica affiche tout de même **Vos coffres**, pour que vous puissiez créer le premier.

## Le guide des premiers pas

Le guide est un petit panneau dans un coin de chaque écran. Il énumère huit étapes, depuis l’ajout de votre premier contact jusqu’à la personnalisation d’un modèle de contact. Chaque étape mène à l’écran où vous l’accomplissez, et elle est cochée dès que vous l’avez faite, dans n’importe quel ordre et depuis n’importe quel écran.

Choisissez **Réduire le guide** pour le ramener à son titre et à votre progression, ou **Masquer le guide** pour le retirer. Pour le faire revenir, activez **Afficher le guide des premiers pas** dans **Guide des premiers pas**.

Votre progression est conservée tant que le guide est masqué, et ce que vous faites entre-temps compte quand même. Supprimer une fiche par la suite n’annule pas son étape.

Le guide est activé pour un nouveau compte. Si vous avez créé votre compte avant janvier 2027, il est désactivé jusqu’à ce que vous l’activiez. Monica coche alors les étapes dont elle peut constater que vous les avez déjà faites.

## La langue sur l’écran de connexion

La langue que vous choisissez sur l’écran de connexion s’applique à cet écran et au reste de cette visite, même par-dessus celle enregistrée ici. Pour la changer définitivement, changez-la ici.
