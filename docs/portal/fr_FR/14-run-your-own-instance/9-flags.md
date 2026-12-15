---
id: admin.flags
title: Activer et désactiver les indicateurs
description: Découvrez ce qu’est un indicateur, et activez-en ou désactivez-en un pour tous les comptes ou pour un seul compte, depuis l’espace d’administration ou depuis la ligne de commande.
slug: activer-et-desactiver-les-indicateurs
section: heberger-votre-propre-instance
last_updated: 2026-12-05
---

# Activer et désactiver les indicateurs

Un indicateur garde hors de vue une fonctionnalité encore en construction, jusqu’à ce que vous l’activiez. Cette page explique ce que sont les indicateurs, et comment en activer un pour tout le monde ou pour un seul compte.

*Pour les administrateurs d’une instance.*

## Ce qu’est un indicateur

Certaines parties de Monica sont livrées avant d’être terminées. Chacune se trouve derrière un indicateur, et un indicateur est désactivé tant qu’un administrateur ne l’active pas. Vous pouvez essayer une fonctionnalité d’abord sur votre propre compte, puis la donner à tout le monde quand vous lui faites confiance.

:::note
Sur une nouvelle instance, tous les indicateurs sauf `mcp-server` sont désactivés pour tous les comptes. Les fonctionnalités qui se trouvent derrière les autres sont absentes pour tout le monde sur votre instance, jusqu’à ce que vous les activiez.
:::

Un indicateur ne concerne que l’état de préparation, rien d’autre. Il ne dépend jamais d’une formule, et il fonctionne de la même façon sur une instance auto-hébergée que partout ailleurs.

Les indicateurs sont temporaires. Quand une fonctionnalité est terminée, une nouvelle version de Monica la donne à tout le monde et son indicateur disparaît. La liste change donc d’une version à l’autre, et elle peut être vide. Au moment de la rédaction, elle contient des noms comme `groups`, `carddav` et `vcard-export`. Prenez-les comme de simples exemples.

## Ce que voient les gens quand un indicateur est désactivé

Quelqu’un dont l’indicateur est désactivé ne voit rien de la fonctionnalité : ni entrée de menu, ni bouton, ni page. Monica ne l’affiche pas grisée.

Désactiver un indicateur ne supprime rien. Tout ce que les gens ont fait avec la fonctionnalité est conservé, et revient quand l’indicateur est réactivé.

## Ouvrir l’écran Indicateurs de fonctionnalité

Choisissez **Espace d’administration** dans la barre du haut, puis **Indicateurs de fonctionnalité**, sous **Instance** dans la barre latérale.

L’écran liste chaque indicateur par son nom. Sous le nom, une ligne comme « Activé pour 3 sur 12 comptes » indique combien de comptes l’ont. Un badge indique **Activé pour tous les comptes** ou **Désactivé pour tous les comptes**. Si l’écran affiche **Aucun indicateur n’est déclaré**, toutes les fonctionnalités de votre instance sont déjà disponibles pour tout le monde.

## Activer un indicateur pour tous les comptes

::::steps
:::step title="Choisir l’indicateur"
À côté de l’indicateur, choisissez **Activer pour tous les comptes**.
:::

:::step title="Lire ce que cela fait"
Une carte indique ce qui est sur le point de se produire. Choisissez **L’activer**.
:::

:::step title="Confirmer que c’est vous"
Donnez votre mot de passe, utilisez une clé d’accès si vous en avez une, ou choisissez **Envoyez-moi un lien de confirmation**. On ne vous le redemande pas pendant un petit moment.
:::
::::

La fonctionnalité apparaît pour tous les comptes dès la prochaine page que chaque personne ouvre. Les comptes créés plus tard l’ont aussi.

Pour revenir en arrière, choisissez **Désactiver pour tous les comptes**, puis **Le désactiver**.

:::warning
Désactiver un indicateur pour tous les comptes retire la fonctionnalité à tout le monde en même temps, dès la prochaine page qu’ils ouvrent. Leurs données sont conservées, mais ils ne peuvent plus y accéder tant que l’indicateur n’est pas réactivé.
:::

## Activer un indicateur pour un seul compte

Imaginons que Rachel Green ait demandé à essayer une fonctionnalité avant tout le monde.

Ouvrez **Comptes** dans la barre latérale et choisissez son compte (voir @doc(admin.accounts)). Dans la section **Indicateurs de fonctionnalité**, chaque indicateur affiche **Activée** ou **Désactivée** pour ce compte. Choisissez **Activer** ou **Désactiver**. Le changement est immédiat, et celui-ci ne demande aucun mot de passe.

Le lien **Indicateurs pour tous les comptes** de cette section vous ramène à l’écran principal.

## Le dernier changement l’emporte

Un indicateur modifié pour un compte ne s’applique qu’à ce compte, jusqu’à ce que quelqu’un modifie l’indicateur pour tous les comptes. Le faire pour tous les comptes remplace tous les choix faits pour un seul compte, dans un sens comme dans l’autre.

Par exemple, vous activez `groups` pour Rachel, puis vous le désactivez pour tous les comptes. Rachel le perd aussi. Activez-le de nouveau pour elle, et elle seule l’a.

## Depuis la ligne de commande

Deux commandes font la même chose depuis un terminal sur le serveur. Elles ne demandent aucun mot de passe.

`monica:list-flags` montre chaque indicateur, s’il est activé pour tous les comptes, et combien de comptes l’ont :

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Une vraie instance liste plus d’indicateurs que cet exemple raccourci. Sans aucun indicateur, la commande répond `No flag is declared.`

`monica:switch-flag` prend le nom de l’indicateur, puis `on` ou `off`, puis exactement une des deux options : `--email=` avec l’adresse de la personne dont vous visez le compte, ou `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

La commande refuse un indicateur qui n’existe pas, une adresse que personne n’utilise sur l’instance, un état autre que `on` ou `off`, et un appel avec les deux options ou aucune. L’adresse est reconnue quelles que soient ses majuscules.

## Le réglage du serveur MCP

Un indicateur est différent : `mcp-server`. Il n’attend pas d’être terminé. Il est activé dès le départ et reste définitivement dans la liste. C’est votre moyen de retirer le serveur MCP, qui permet aux assistants IA d’accéder à un compte (voir @doc(security.assistants)), pour un compte ou pour tout le monde.

Quand il est désactivé pour un compte, les assistants ne peuvent plus accéder à ce compte, aucun nouvel assistant ne peut être connecté, et les pages sur le serveur MCP disparaissent. Les assistants déjà connectés sont conservés, et la personne lit dans ses paramètres de sécurité que le serveur MCP est indisponible pour le moment.

## Ce qui est enregistré

Chaque changement est écrit dans le **Journal des administrateurs**, avec le nom de l’indicateur et, pour un seul compte, le nom de la personne. Un changement fait depuis la ligne de commande y est écrit aussi.

## Pour aller plus loin

- @doc(admin.accounts) pour ouvrir un compte et voir ses indicateurs.
- @doc(admin.configuration) pour les paramètres qui ne sont pas des indicateurs.
- @doc(admin.overview) pour le reste de l’espace d’administration.
