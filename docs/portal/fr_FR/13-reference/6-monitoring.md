---
id: hosting.monitoring
title: Surveiller votre instance avec Sentry
description: Connectez votre propre Monica à Sentry pour voir ses erreurs, compter ce qu’elle fait et trouver où une page lente passe son temps.
slug: surveiller-votre-instance-avec-sentry
section: reference
last_updated: 2026-12-04
---

# Surveiller votre instance avec Sentry

Cette page s’adresse à la personne qui gère sa propre Monica. Si vous utilisez Monica sur monicahq.com, il n’y a rien à configurer ici pour vous.

[Sentry](https://sentry.io) est un service de surveillance. Dès que votre Monica connaît l’adresse d’un projet Sentry, elle y envoie trois sortes d’informations :

- **Les erreurs**, chacune avec ce qui l’a provoquée, pour que vous soyez au courant d’un problème avant que les personnes qui utilisent votre instance vous le disent.
- **Les mesures**, des décomptes de ce que fait l’instance : combien de personnes se sont connectées cette semaine, combien d’e-mails sont partis, combien de fois un assistant a appelé un outil.
- **Les profils**, qui montrent où une page lente ou une tâche lente en arrière-plan passe son temps, fonction par fonction.

Vous n’avez besoin de rien de tout cela pour gérer Monica. Utilisez-le quand vous voulez savoir que votre instance est en bonne santé sans lire ses journaux, ou quand quelque chose est lent et que vous voulez savoir pourquoi.

## Connecter votre instance

Créez un projet dans Sentry, de type Laravel, et copiez l’adresse que Sentry lui donne (elle commence par `https://` et se termine par un nombre). Puis définissez-la dans la configuration de votre instance :

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

À partir de là, les erreurs et les mesures arrivent dans Sentry. Laissez l’adresse vide et rien ne quitte votre instance.

## Les paramètres

| Paramètre | Ce qu’il fait | Par défaut |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | L’adresse de votre projet Sentry. Rien n’est envoyé tant qu’elle est vide. | Vide |
| `SENTRY_ENABLE_METRICS` | Envoie les mesures ci-dessous. Mettez-le à `false` pour garder les erreurs et arrêter les décomptes. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | La part des requêtes et des tâches que Sentry suit du début à la fin, de `0` à `1`. | Désactivé |
| `SENTRY_PROFILES_SAMPLE_RATE` | La part de ces requêtes et tâches suivies qui sont aussi profilées, de `0` à `1`. | Désactivé |

`0.1` signifie une sur dix. `1` signifie toutes, ce qui convient pendant que vous essayez, et coûte cher sur une instance très sollicitée.

## Ce qui est mesuré

Chaque mesure est un décompte. Sentry montre combien de fois cela s’est produit sur la période que vous choisissez, et permet de répartir le décompte selon ses attributs.

| Mesure | Comptée quand | Attributs |
| --- | --- | --- |
| `account.created` | Quelqu’un crée un compte | `method` : `password`, `passkey` ou `provider` |
| `account.deleted` | Un compte est supprimé | `requested_by` : `owner` ou `administrator` |
| `sign_in` | Une personne se connecte, ou est refusée | `method` : `password`, `email_link`, `passkey` ou `provider`. `outcome` : `accepted` ou `refused` |
| `email.sent` | Un e-mail part | `type` : le type d’e-mail, comme `login_failed` ou `new_login`, ou `other` pour un e-mail que Monica ne garde pas dans l’historique du compte |
| `mcp.tool_called` | Un assistant connecté par MCP appelle un outil | `tool` : le nom de l’outil, ou `unknown`. `outcome` : `succeeded`, `refused`, `invalid_parameters` ou `error` |
| `data.transferred` | Un export de compte, un import de compte ou un export vCard se termine | `kind` : `account_export`, `account_import` ou `vcard_export`. `outcome` : `succeeded`, `failed` ou `refused` |

Quelques précisions rendent les décomptes plus faciles à lire :

- Une connexion avec authentification à deux facteurs compte une fois, quand la deuxième étape se termine.
- Une application ou un assistant qui utilise sa clé ou sa connexion n’est pas une connexion, donc il n’est pas compté.
- Exporter un groupe en vCard compte un pour chaque fiche du fichier.
- Ce qui a été annulé avant la fin, à cause d’une erreur, n’est pas compté comme fait.

Les requêtes, les requêtes de base de données et les tâches ne sont pas mesurées ici : leurs durées arrivent déjà dans Sentry dès que vous fixez une part de traçage.

## Trouver où une page lente passe son temps

Le profilage demande deux choses.

D’abord, le traçage doit être activé, car Monica ne profile qu’une requête ou une tâche que Sentry suit déjà. Définissez les deux parts :

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Avec ces valeurs, Sentry suit une requête sur dix, et profile chacune de celles qu’il suit. Une part de profilage sans part de traçage ne profile rien.

Ensuite, PHP a besoin de l’extension Excimer, qui enregistre ce que fait le code pendant qu’il s’exécute. L’image Docker de Monica l’inclut déjà. Si vous installez Monica sur votre propre serveur, installez-la avec `pecl install excimer` et activez-la, puis redémarrez PHP. Sans elle, chaque page fonctionne toujours, et Sentry ne reçoit simplement aucun profil.

Dans Sentry, ouvrez une requête lente sous **Traces**. Son profil y est attaché, et montre quelles fonctions ont pris le temps.

:::note
Le contrôle d’état à l’adresse `/up` n’est jamais suivi ni profilé, si bien qu’un service de surveillance qui le vérifie chaque minute ne remplit pas votre projet Sentry.
:::

## Ce qui quitte votre instance

Monica n’envoie jamais le contenu d’un carnet d’adresses à Sentry. Une mesure ne porte que les valeurs listées ci-dessus, toutes choisies dans une liste fixe : jamais un compte, une personne, un coffre, une adresse e-mail, ni rien de ce que quelqu’un a écrit. Monica garde aussi désactivée la collecte d’informations personnelles de Sentry, comme les adresses des personnes qui font les requêtes.

Un rapport d’erreur inclut bien l’endroit du code où elle s’est produite, et un profil inclut les noms des fonctions exécutées.

## Pour aller plus loin

- Consultez les chiffres avec lesquels Monica travaille dans @doc(reference.limits).
- Voyez quels e-mails votre instance envoie dans @doc(reference.emails).
