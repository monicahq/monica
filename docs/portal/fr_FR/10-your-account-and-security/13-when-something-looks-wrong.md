---
id: security.suspicious-activity
title: Un e-mail indique que quelqu’un s’est connecté
description: Retrouvez l’objet d’un e-mail de sécurité de Monica, découvrez ce qu’il signifie, et voyez quoi faire si la connexion n’était pas la vôtre.
slug: un-e-mail-indique-que-quelqu-un-s-est-connecte
section: votre-compte-et-securite
last_updated: 2026-10-29
---

# Un e-mail indique que quelqu’un s’est connecté

Monica vous envoie un e-mail quand quelque chose arrive à l’accès de votre compte. Le plus souvent, c’était vous. Cette page vous aide à le savoir, et dit quoi faire quand ce n’était pas vous. Retrouvez ci-dessous l’objet de l’e-mail que vous avez reçu.

## Tentative de connexion échouée sur votre compte Monica

Quelqu’un a saisi votre adresse et un mauvais mot de passe. Si c’était vous, ignorez-le. Sinon, quelqu’un connaît votre adresse et essaie de deviner : @doc(security.password, "changez votre mot de passe") pour un mot de passe que vous n’utilisez nulle part ailleurs, et @doc(security.two-factor, "activez l’authentification à deux facteurs").

## Vous vous êtes connecté à Monica sans mot de passe

Quelqu’un a utilisé un lien de connexion envoyé à votre adresse. Si ce n’était pas vous, la personne qui l’a fait a peut-être accès à votre messagerie. Sécurisez d’abord votre compte de messagerie, puis changez votre mot de passe Monica.

## Vous vous êtes connecté à Monica avec une clé d’accès

Une clé d’accès a servi à se connecter. Si ce n’était pas vous, retirez les clés d’accès que vous ne reconnaissez pas, comme l’explique @doc(security.passkeys), et changez votre mot de passe.

## Vous vous êtes connecté à Monica avec Google

Le nom du service varie : GitHub, Google, Apple, Microsoft, Facebook, ou un autre service que propose votre Monica. Si ce n’était pas vous, sécurisez votre compte sur ce service, puis déconnectez-le de Monica, comme l’explique @doc(signin.provider).

## Une connexion depuis un nouvel endroit sur votre compte Monica

Une connexion à votre compte a eu lieu depuis une adresse internet que Monica n’avait pas vue lors de votre dernière connexion. Monica compare seulement cette adresse à la précédente : elle ne sait rien de l’appareil ni du pays. Un voyage, un VPN, un nouveau téléphone ou même votre fournisseur d’accès qui change votre adresse peuvent la provoquer, ce n’est donc souvent rien. Si vous ne reconnaissez pas l’heure, changez votre mot de passe.

## Une clé d’accès a été ajoutée à votre compte Monica, ou supprimée

Si vous ne l’avez pas fait, quelqu’un d’autre a peut-être accédé à votre compte. Changez votre mot de passe maintenant, et retirez toute clé d’accès que vous ne reconnaissez pas.

## Un mot de passe a été défini, changé ou supprimé

Les objets des e-mails sont **Un mot de passe a été défini sur votre compte Monica**, **Votre mot de passe Monica a été changé** et **Votre mot de passe Monica a été supprimé**. Si vous ne l’avez pas fait, @doc(signin.forgot-password, "demandez immédiatement un lien pour choisir un nouveau mot de passe"), et vérifiez vos clés d’accès et vos services connectés.

## Google a été déconnecté de votre compte Monica

Un service ne vous connecte plus. Rien d’autre n’a changé. Si vous ne l’avez pas fait, reconnectez-le depuis vos paramètres de sécurité.

## Sécuriser votre compte

Si vous pensez que quelqu’un d’autre a accédé à votre compte :

1. @doc(security.password, "Changez votre mot de passe") pour un mot de passe que vous n’utilisez nulle part ailleurs.
2. Dans **Sécurité et accès**, ouvrez **Appareils** sous **Où vous êtes connecté**, et retirez tout appareil que vous ne reconnaissez pas. Il devra se reconnecter à sa prochaine requête. Pour mettre fin à toutes les sessions sauf celle que vous utilisez, choisissez **Se déconnecter partout ailleurs** et saisissez votre mot de passe.
3. Retirez toute clé d’accès, clé API ou assistant connecté que vous ne reconnaissez pas, au même endroit.
4. @doc(security.two-factor, "Activez l’authentification à deux facteurs").
5. Lisez @doc(account.logs, "votre historique d’activité") pour voir ce qui a été fait.
