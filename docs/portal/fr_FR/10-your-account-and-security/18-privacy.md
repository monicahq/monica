---
id: concepts.privacy
title: Ce que Monica conserve et qui peut le voir
description: Voyez ce que Monica stocke sur vous et vos contacts, ce que les administrateurs peuvent et ne peuvent pas voir, et ce qui sort de votre compte.
slug: ce-que-monica-conserve-et-qui-peut-le-voir
section: votre-compte-et-securite
last_updated: 2026-11-27
---

# Ce que Monica conserve et qui peut le voir

Ce qui est stocké sur vous et sur les personnes que vous enregistrez, et qui peut y accéder.

## Votre compte n’appartient qu’à vous

Un compte contient une seule personne. Personne d’autre ne s’y connecte, et personne ne rejoint vos coffres. Les personnes sur lesquelles vous écrivez n’en sont jamais informées, et n’ont aucun accès à ce que vous avez écrit. @doc(concepts.model) explique l’idée.

## Ce que voit l’administrateur de votre Monica

Chaque instance de Monica, monicahq.com comprise, a des administrateurs qui s’en occupent : ses comptes, son stockage et ses réglages. Leurs écrans montrent ce qu’est un compte, jamais ce que contiennent ses coffres :

- **Ils voient :** votre nom et votre adresse e-mail, la date de création du compte et de sa dernière connexion, la façon dont vous vous connectez et si l’authentification à deux facteurs est activée, le nombre de coffres et de contacts que vous avez, et l’espace de stockage que vous utilisez.
- **Ils ne voient jamais, depuis leurs écrans :** vos contacts, ce que vous avez écrit sur eux, vos rappels ou vos fichiers.

Un assistant connecté à votre compte peut aussi envoyer aux administrateurs un rapport sur un outil qui n’a pas fonctionné. Il lui est demandé de laisser de côté les détails de vos coffres, mais ce qu’il écrit relève de l’assistant. Consultez @doc(security.assistants).

Ce qu’un administrateur fait à un compte, par exemple le désactiver, est enregistré à son nom. Un administrateur peut aussi supprimer un compte et tout ce qu’il contient, le plus souvent parce que son propriétaire l’a demandé à l’assistance. La trace de cette suppression conserve le numéro du compte et rien d’autre sur vous.

## Ce qui sort de votre compte, et seulement quand vous le choisissez

- **Un lien de partage** montre un contact, avec ce que vous avez choisi, à toute personne qui le détient. @doc(sharing.what-a-link-shows) liste précisément quoi.
- **Un fichier vCard** contient un contact, y compris les champs marqués sensibles. Consultez @doc(export.vcard).
- **Une clé API ou un assistant connecté** agit en votre nom, avec votre accès. Consultez @doc(integrations.overview).

## Les champs marqués sensibles

Un champ marqué sensible dans un modèle est masqué à l’écran jusqu’à ce que vous le révéliez. Il est laissé de côté dans les liens de partage sauf si vous l’incluez, laissé de côté dans le carnet d’adresses de votre téléphone sauf si la clé l’autorise, et laissé de côté dans les colonnes de la liste des personnes. Ce n’est pas un verrou : toute personne connectée à votre compte peut le révéler.

## Comment les secrets sont conservés

- **Votre mot de passe** est stocké de façon brouillée, il ne peut donc pas être relu, même par un administrateur.
- **Votre association à deux facteurs et vos codes de secours** sont stockés chiffrés.
- **Les liens de connexion, les liens de partage et les clés API** sont stockés de façon brouillée. C’est pourquoi Monica ne montre chaque clé et chaque lien de partage qu’une seule fois.

## Ce que Monica enregistre sur vous

Votre @doc(account.logs, "historique") garde chaque action sur votre compte, avec son heure et son adresse internet, et une copie de chaque e-mail qui vous a été envoyé, sans ses liens. Vous pouvez le lire à tout moment. Il est supprimé avec votre compte.

## Qui est responsable

Sur monicahq.com, nous gérons le service, et nos [conditions](https://monicahq.com/terms) et notre [politique de confidentialité](https://monicahq.com/privacy) s’appliquent. Sur une instance que quelqu’un gère sur son propre serveur, cette personne détient vos données et décide de la façon dont elles sont conservées et sauvegardées.
