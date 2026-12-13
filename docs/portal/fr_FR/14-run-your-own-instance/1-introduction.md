---
id: hosting.introduction
title: Héberger votre propre instance
description: Découvrez de quoi se compose une instance de Monica, ce qui change quand vous gérez la vôtre, et quelle page lire pour chaque tâche.
slug: heberger-votre-propre-instance
section: heberger-votre-propre-instance
last_updated: 2026-12-06
---

# Héberger votre propre instance

Monica est open source, et vous pouvez en faire tourner une copie sur un serveur à vous. Cette copie s’appelle une instance. Ces pages s’adressent à la personne qui en gère une.

*Pour les exploitants d’une instance auto-hébergée.*

## Le même produit, sans les limites

Une instance que vous gérez est la même Monica que monicahq.com. Aucune fonctionnalité n’est réservée à la version hébergée, et tout ce guide s’applique aux personnes qui utilisent votre instance.

Ce qui change, ce sont les limites. Dès qu’une instance est déclarée auto-hébergée, un compte n’y a plus aucune limite de coffres, de contacts ni de stockage, rien n’est mis en vente, et les assistants IA ne sont pas ralentis. @doc(reference.limits) liste tous les chiffres et indique lesquels vous pouvez modifier.

:::note
Une instance n’est pas auto-hébergée tant que vous ne le dites pas, en réglant `MONICA_SELF_HOSTED` sur `true`. Sans cela, les limites de la formule gratuite de monicahq.com s’appliquent à chaque compte. Voir @doc(hosting.configuration).
:::

## Deux rôles

Ces pages s’adressent à deux personnes, qui sont souvent la même.

- **L’exploitant** gère le serveur : il installe Monica, règle son environnement, la maintient en marche et la sauvegarde.
- **L’administrateur** a un compte sur l’instance et dispose de l’accès administrateur. Il travaille dans l’espace d’administration, à l’intérieur de Monica, et n’a jamais besoin d’un terminal.

Chaque page indique, sous son premier paragraphe, pour lequel des deux elle est écrite.

## De quoi se compose une instance

- **L’application web.** Monica elle-même, écrite en PHP, qui répond dans le navigateur, à l’API et aux téléphones qui se synchronisent avec elle.
- **Une base de données.** SQLite, MySQL, MariaDB ou PostgreSQL. Elle contient tout ce que les gens enregistrent.
- **Un processus de file d’attente.** Un processus qui fait le travail en arrière-plan, comme l’envoi d’un e-mail, pour que personne n’ait à l’attendre devant son écran.
- **Un planificateur.** Un processus qui lance des tâches à heures fixes. Il remet toutes les cinq minutes les notifications qui arrivent à échéance, et fait le ménage chaque nuit.
- **L’envoi d’e-mails.** Monica envoie par e-mail des liens de connexion, des avis de sécurité et des rappels. Tant que vous ne configurez pas de service de messagerie, elle écrit chaque e-mail dans son journal et n’envoie rien.
- **Le stockage des fichiers.** Les fichiers et les photos que les gens joignent, sur le disque du serveur par défaut, ou dans un bucket compatible S3.
- **Un moteur de recherche.** Facultatif. Sans lui, Monica effectue ses recherches dans sa propre base de données.

## La licence

Monica est publiée sous la licence publique générale GNU Affero, version 3 ou ultérieure (`AGPL-3.0-or-later`). Vous pouvez l’exécuter, l’étudier et la modifier. Si vous laissez d’autres personnes utiliser une version que vous avez modifiée, la licence vous demande de leur proposer le code source de vos modifications. Le texte complet se trouve dans le fichier `LICENSE.md` du dépôt.

## Mettre en place votre instance

1. @doc(hosting.configuration). Tous les réglages que vous donnez à Monica par son environnement.
2. @doc(hosting.install). Installez une instance avec Docker Compose ou à partir des sources.

## Administrer votre instance

3. @doc(admin.first-administrator). Personne n’est administrateur tant que vous n’en nommez pas un.
4. @doc(admin.overview). Ce qu’un administrateur peut faire, et ce qu’il ne peut jamais faire.
5. @doc(admin.configuration). Modifier un réglage sans toucher au serveur.
6. @doc(admin.accounts). Stockage, accès, désactivation et suppression.
7. @doc(admin.moderation). Examiner ce que les gens proposent à la place de marché.
8. @doc(admin.flags). Décider qui voit une fonctionnalité encore en construction.
9. @doc(admin.other-areas). Demandes d’assistance, rapports des agents, avis sur les nouveautés et facturation.

:::note
Cette section est encore en cours de rédaction. Elle ne couvre pas encore les e-mails, le stockage des fichiers, les options de connexion, la recherche, les sauvegardes, les mises à jour ni la supervision.
:::
