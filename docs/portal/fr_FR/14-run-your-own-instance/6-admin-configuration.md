---
id: admin.configuration
title: Modifier les paramètres de l’instance depuis l’espace d’administration
description: Modifiez un paramètre de votre instance depuis l’espace d’administration, rétablissez la valeur du déploiement, lisez les avertissements et enregistrez le robot Telegram.
slug: modifier-les-parametres-de-l-instance-depuis-l-espace-d-administration
section: heberger-votre-propre-instance
last_updated: 2026-12-20
---

# Modifier les paramètres de l’instance depuis l’espace d’administration

L’écran **Paramètres de l’instance** vous permet de changer le comportement de votre instance sans terminal et sans redémarrage. Cette page montre comment modifier un paramètre, comment le rétablir, et ce que l’écran vous indique en chemin.

*Pour les administrateurs d’une instance.*

Chaque paramètre de cet écran a aussi une variable d’environnement. @doc(hosting.configuration) les liste toutes, avec leur valeur par défaut. Utilisez l’écran quand vous voulez un changement tout de suite, et l’environnement quand vous voulez qu’il soit consigné avec le reste de votre déploiement.

## Ouvrir l’écran

Choisissez **Espace d’administration** dans la barre du haut, puis **Paramètres de l’instance**, sous **Instance** dans la barre latérale. Si vous ne voyez pas **Espace d’administration**, vous n’êtes pas encore administrateur : voir @doc(admin.first-administrator).

Les paramètres sont classés en groupes : **Cette instance**, **Comptes**, **Connexion**, **Connexion via un fournisseur externe**, **Rappels et notifications**, **Fichiers**, **API**, **Nouveautés** et **Services sortants**. Viennent ensuite le panneau **Robot Telegram** et, quand il contient quelque chose, **Plus utilisé**.

## Ce que montre chaque paramètre

Chaque paramètre tient sur une ligne, avec une phrase qui dit ce qu’il décide et un champ qui contient la valeur que votre instance applique maintenant. À côté :

- **Variable d’environnement** : le nom de la variable qui fournit la valeur quand personne ne l’a modifiée ici, comme `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Rétablir** : ce bouton n’est là que si la valeur a été modifiée sur cet écran. Un paramètre qui n’en a pas fonctionne encore avec la valeur du déploiement.
- Une phrase comme « Cette instance a été déployée avec 5. Cette valeur n’est plus celle qui s’applique. », quand la valeur enregistrée ici diffère de celle de l’environnement.

## Modifier un paramètre

Imaginons que les liens de connexion expirent trop vite pour les personnes de votre instance. Par défaut, un lien fonctionne pendant 5 minutes, et vous en voulez 15.

::::steps
:::step title="Trouver le paramètre"
Sous **Connexion**, trouvez « Combien de temps un lien de connexion reste utilisable. »
:::

:::step title="Saisir la nouvelle valeur"
Remplacez la valeur par `15`, puis choisissez **Sauvegarder**. Un paramètre qui est activé ou désactivé propose **Oui** et **Non** à la place d’un champ.
:::

:::step title="Confirmer que c’est vous"
Une carte intitulée **Confirmez que c’est bien vous** demande votre mot de passe. Vous pouvez aussi utiliser une clé d’accès si vous en avez une, ou choisir **Envoyez-moi un lien de confirmation** pour recevoir un lien par e-mail. Une fois que vous avez confirmé, Monica enregistre le paramètre. On ne vous le redemande pas pendant un petit moment.
:::
::::

Le changement s’applique à tous les comptes. Il fait foi dès la prochaine page que quiconque ouvre, et le travail en arrière-plan en tient compte en une minute environ. Le travail déjà en cours se termine avec l’ancienne valeur.

Monica refuse une valeur qui n’a pas de sens, et en donne la raison sous le champ. Un nombre doit être un entier d’au moins 1. La taille de page par défaut de l’API ne peut pas dépasser sa plus grande page, et la limite de stockage gratuit ne peut pas dépasser celle de la formule payante.

## Rétablir un paramètre

Une valeur enregistrée ici l’emporte sur la variable d’environnement tant qu’elle est conservée. Modifier l’environnement n’a aucun effet sur ce paramètre tant que vous n’avez pas supprimé la valeur enregistrée.

Pour la supprimer, choisissez **Rétablir**, puis **Le rétablir**, et confirmez que c’est bien vous. L’instance revient à la valeur que lui fournit son déploiement, et le bouton **Rétablir** disparaît.

## Secrets

Un secret, comme le mot de passe de votre serveur de messagerie, n’est jamais réaffiché. Le champ reste vide, et l’écran dit seulement « Un secret est enregistré. Il n’est jamais réaffiché. » ou « Aucun secret n’est enregistré. »

Pour remplacer un secret, saisissez le nouveau, par exemple `your-new-secret`, et enregistrez. Enregistrer un champ vide conserve le secret tel quel. Pour abandonner un secret enregistré ici, choisissez **Vider**, puis **L’effacer**. Si l’environnement fournit un secret, l’instance utilise de nouveau celui-là.

## Paramètres que vous ne pouvez pas modifier ici

Un paramètre que vous ne pouvez pas modifier reste affiché, avec la raison en dessous :

- « Fixé par le déploiement de cette instance. » Le paramètre décrit le déploiement lui-même. Savoir si l’instance est auto-hébergée est le seul paramètre de ce genre, et seul l’environnement en décide.
- « Indisponible sur ce serveur, car son paquet n’est pas installé. » Le paramètre dépend d’un élément qui nécessite un paquet facultatif : Telegram, les SMS, ou l’un des fournisseurs de connexion externes. Installez d’abord le paquet.

## Avertissements avant une modification risquée

Quelques modifications font perdre quelque chose. Pour celles-là, le premier clic sur **Sauvegarder** affiche un avertissement, et vous choisissez **Sauvegarder** une seconde fois pour continuer.

| Modification | Ce qui se passe |
| --- | --- |
| Désactiver les liens de connexion | Les liens déjà envoyés par e-mail cessent de fonctionner, et quiconque en détient un a besoin d’un autre moyen d’entrer. |
| Ouvrir les inscriptions | Toute personne qui atteint l’instance peut créer un compte jusqu’à ce que vous les fermiez de nouveau. |
| Désactiver les témoignages | Plus personne ne peut proposer ni modifier un témoignage. |
| Conserver les notifications moins de mois | Les notifications plus anciennes sont supprimées au prochain nettoyage, définitivement. |
| Conserver les fichiers non rattachés moins de jours | Les fichiers détachés depuis plus longtemps peuvent être supprimés, et restaurer une fiche ne les ramène plus. |
| Remplacer le jeton ou le secret du robot Telegram | Telegram n’atteint plus l’instance tant que vous n’avez pas enregistré le robot de nouveau. |

L’avertissement de Telegram ne s’affiche que lorsque le robot est enregistré et à jour.

## Le panneau du robot Telegram

Les gens connectent Telegram en parlant à un robot, et Telegram ne transmet ce qu’ils disent qu’une fois qu’il connaît l’adresse de votre instance. Le panneau **Robot Telegram** donne cette adresse à Telegram.

Le panneau indique si le robot est enregistré et depuis quand, ainsi que l’**Adresse transmise à Telegram**. Si quelque chose a changé depuis l’enregistrement (l’adresse de l’instance, le jeton du robot ou le secret), il dit que l’enregistrement n’est plus à jour et vous demande de l’enregistrer de nouveau.

:::note
Telegram a besoin du paquet `laravel-notification-channels/telegram`, que l’image Docker ne contient pas. Sans lui, les trois paramètres Telegram sont en lecture seule et les boutons du panneau ne font rien.
:::

1. Sous **Services sortants**, enregistrez le jeton de votre robot.
2. Choisissez **Générer un secret**. Monica enregistre un nouveau secret aléatoire, que Telegram utilise pour prouver ses appels. Vous ne le voyez jamais. Si un enregistrement s’appuie sur le secret actuel, un avertissement vous demande de choisir **Générer un secret** une seconde fois.
3. Choisissez **Enregistrer auprès de Telegram** et confirmez que c’est bien vous.

Quand **Enregistrer auprès de Telegram** n’est pas disponible, le panneau dit ce qui manque : « Renseignez d’abord le jeton du robot. », « Renseignez d’abord le secret. », ou que Telegram n’appelle qu’une adresse HTTPS qu’il peut joindre depuis internet. Si l’adresse du robot est vide, l’enregistrement la remplit à partir de ce que Telegram indique.

**Vérifier auprès de Telegram** ne change rien et n’a besoin que du jeton. Il vous dit où Telegram envoie les messages actuellement (vers cette instance, ailleurs, ou nulle part) et si la dernière remise a échoué. Il ne peut pas confirmer le secret, car Telegram ne dit pas lequel il détient.

## Valeurs qui ne sont plus utilisées

Quand une version plus récente de Monica abandonne un paramètre, une valeur que vous aviez enregistrée pour lui reste conservée, et plus rien ne la lit. Monica la garde et la liste sous **Plus utilisé** avec son nom, pour qu’une mise à jour ne supprime jamais en silence une de vos décisions.

Pour ranger l’écran, choisissez **Retirer**, puis **Le retirer**, et confirmez que c’est bien vous. Cela ne change rien au fonctionnement de l’instance.

## Ce qui est enregistré

Chaque modification, chaque valeur rétablie, chaque valeur retirée et chaque enregistrement du robot sont écrits dans le **Journal des administrateurs**. Pour un secret, le journal indique qu’il a changé, et jamais ce qu’il contient.

## Pour aller plus loin

- @doc(hosting.configuration) pour tous les réglages et leur valeur par défaut.
- @doc(admin.flags) pour activer une fonctionnalité encore en construction.
- @doc(admin.overview) pour le reste de l’espace d’administration.
