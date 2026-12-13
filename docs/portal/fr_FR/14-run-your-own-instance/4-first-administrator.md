---
id: admin.first-administrator
title: Vous nommer administrateur
description: Désignez le premier administrateur de votre instance depuis la ligne de commande, puis accordez et retirez l’accès administrateur depuis l’espace d’administration.
slug: vous-nommer-administrateur
section: heberger-votre-propre-instance
last_updated: 2026-12-05
---

# Vous nommer administrateur

Une nouvelle instance n’a aucun administrateur. Cette page vous montre comment désigner le premier depuis la ligne de commande, puis comment donner le même accès à quelqu’un d’autre, ou le retirer.

*Pour les exploitants d’une instance auto-hébergée.*

## Pourquoi une commande est nécessaire

Personne ne devient administrateur en créant un compte, pas même la première personne à en créer un. Tant que vous n’avez pas lancé la commande ci-dessous, l’@doc(admin.overview, "espace d’administration") répond « introuvable » à tout le monde.

La commande ne fonctionne que sur un compte qui existe déjà : vous créez donc le vôtre d’abord, comme n’importe qui.

:::note
La seule exception est le compte d’exemple. Remplir la base de données d’une instance qui n’est pas en production crée Monica Geller et en fait une administratrice.
:::

## Désigner le premier administrateur

::::steps
:::step title="Créer votre compte"
Ouvrez votre instance dans un navigateur et créez un compte. @doc(start.create-account) vous guide pas à pas.
:::

:::step title="Lancer la commande"
Sur le serveur, depuis le dossier où Monica est installée, lancez la commande avec l’adresse utilisée pour créer votre compte :

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` est la seule option. Les majuscules dans l’adresse n’ont pas d’importance.
:::

:::step title="Ouvrir l’espace d’administration"
Rechargez Monica dans votre navigateur. Un bouton **Espace d’administration** apparaît maintenant dans la barre du haut, à côté de **Paramètres du compte**. Choisissez-le.
:::
::::

Quand cela a fonctionné, la commande répond avec votre nom :

```
Monica Geller now administers this instance.
```

Elle refuse dans deux cas, et ne change rien dans l’un comme dans l’autre :

| La commande répond | Ce que cela signifie |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Aucun compte n’a cette adresse. Vérifiez l’orthographe, ou créez d’abord le compte. |
| `Monica Geller already administers this instance.` | Cette personne est déjà administrateur. |

## Donner l’accès administrateur à quelqu’un d’autre

Une fois à l’intérieur, vous n’avez plus besoin de la ligne de commande. La personne doit déjà avoir un compte sur votre instance, car on n’invite personne dans l’espace d’administration depuis l’extérieur.

::::steps
:::step title="Ouvrir la liste des administrateurs"
Dans l’espace d’administration, choisissez **Administrateurs**.
:::

:::step title="Lancer l’attribution"
Sous **Ajouter un administrateur**, choisissez **Accorder l’accès administrateur**.
:::

:::step title="Désigner la personne"
Saisissez l’adresse de son compte dans **Son adresse**, puis choisissez **L’accorder**.
:::
::::

La personne voit le bouton **Espace d’administration** dès sa prochaine page. La liste indique qui a accordé l’accès et quand. Pour le premier administrateur, on lit « désigné depuis la console ».

Avant d’accorder cet accès, sachez ce que vous donnez. Un administrateur peut rechercher n’importe quel compte, le désactiver ou le supprimer, et modifier le comportement de toute l’instance. Il ne peut pas voir ce que contient un coffre. @doc(admin.overview) décrit ces limites.

Si l’adresse n’appartient à personne, le formulaire répond « Personne sur cette instance n’utilise cette adresse. »

## Retirer l’accès administrateur

:::warning
Le retrait prend effet immédiatement. La personne perd tous les écrans de l’espace d’administration, y compris celui qu’elle a déjà ouvert.
:::

Sur l’écran **Administrateurs**, choisissez **Retirer** à côté de la personne, puis **Le retirer**. Son propre compte et tout ce qu’il contient restent comme avant. Vous pourrez lui accorder de nouveau l’accès plus tard.

Deux règles évitent qu’une instance perde son dernier administrateur :

- Vous ne pouvez pas retirer votre propre accès. Votre ligne indique **C’est vous** et n’a pas de bouton. Un autre administrateur doit le faire.
- Tant qu’un seul administrateur figure dans la liste, personne n’a de bouton **Retirer**, et l’écran affiche : « Il y a un seul administrateur sur cette instance, l’accès ne peut donc être retiré à personne. Accordez-le d’abord à une deuxième personne. »

Si vous perdez un jour l’accès au seul compte administrateur, lancez de nouveau la commande pour un autre compte.

## Quand un administrateur est désactivé

Un administrateur dont le compte a été désactivé (voir @doc(admin.accounts)) ne peut pas se connecter, donc il ne peut pas atteindre l’espace d’administration. Il reste dans la liste **Administrateurs**, marqué **Ne peut pas se connecter**. Son accès est conservé, non retiré : il fonctionne de nouveau dès que son compte est réactivé.

Vous ne pouvez pas non plus désactiver votre propre compte, pour la même raison.

Lisez ensuite @doc(admin.overview) pour voir ce que fait chaque zone, puis passez en revue @doc(admin.configuration, "les paramètres de l’instance").
