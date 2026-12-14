---
id: security.assistants
title: Gérer vos applications connectées
description: Voyez toutes les applications que vous avez autorisées à accéder à votre compte, l’application Monica sur un téléphone ou un assistant IA, et déconnectez celles que vous n’utilisez plus.
slug: gerer-vos-applications-connectees
section: votre-compte-et-securite
last_updated: 2026-12-10
---

# Gérer vos applications connectées

Certaines applications accèdent à votre compte en vous demandant de vous connecter et de les approuver, plutôt qu’avec une clé API : l’application Monica sur votre téléphone, ou un assistant IA comme Claude ou ChatGPT. Chaque approbation est une connexion. L’application agit en votre nom jusqu’à ce qu’elle se déconnecte, reste inutilisée pendant 30 jours, ou que vous la déconnectiez.

Toutes les applications se connectent de la même façon. Monica ouvre sa page de connexion, vous vous connectez comme d’habitude, puis Monica demande **Connecter** suivi du nom de l’application, avec l’adresse vers laquelle elle vous renverra. Choisissez **Autoriser** seulement si vous avez lancé la connexion vous-même, car une application se nomme elle-même. Monica pose cette question à chaque connexion d’une application, même une que vous avez déjà autorisée.

Pour connecter l’application de votre téléphone, consultez @doc(security.mobile-app). Le [guide MCP](/docs/mcp) explique comment connecter un assistant.

## Voir vos applications connectées

Ouvrez vos paramètres et choisissez **Sécurité et accès**. Sous **Ce qui agit en votre nom**, ouvrez **Applications connectées**. La liste montre chaque connexion, la plus récente en premier. Votre téléphone, par exemple, apparaît comme **Pixel 9**, suivi de **Monica pour mobile**, de ce qu’il peut faire, de la date de connexion et de la dernière utilisation. Un assistant apparaît sous son propre nom. Quand rien n’est connecté, elle affiche **Aucune application connectée**.

Chaque connexion est distincte. Deux téléphones font deux lignes, et un assistant que vous avez connecté deux fois fait aussi deux lignes. Une application qui utilise plutôt une clé API figure sous **Clés API**. Consultez @doc(security.api-keys).

:::note
Un assistant que vous avez connecté avant que les connexions soient listées apparaît sur une seule ligne pour tout son accès. Il continue de fonctionner, et le déconnecter coupe tout son accès.
:::

## Déconnecter une application

Faites-le quand vous perdez un téléphone, le vendez, ou n’utilisez plus un assistant.

:::warning
L’application perd son accès immédiatement et doit vous le redemander avant de pouvoir revenir.
:::

::::steps
:::step title="Commencer"
Choisissez **Déconnecter** sur l’application.
:::

:::step title="Confirmer"
Monica indique que l’application perd son accès immédiatement et que vos autres connexions restent telles quelles. Choisissez **Déconnecter**. Monica vous demande d’abord de confirmer que c’est bien vous.
:::
::::

Monica indique que l’application est déconnectée. Vos autres téléphones, vos assistants et vos clés API continuent de fonctionner. Se déconnecter depuis l’application produit le même effet pour cette seule connexion.

## Quand un assistant signale un problème

Quand un outil de Monica échoue, est absent ou induit un assistant en erreur, l’assistant peut envoyer un rapport aux administrateurs de votre Monica, pour qu’ils corrigent l’outil. Il lui est demandé de décrire votre demande avec ses propres mots et de laisser de côté les noms, les dates et les autres détails de vos coffres. Le rapport indique de quel compte il provient.

Chaque rapport apparaît dans l’historique de votre compte, et l’appel apparaît dans l’activité de vos intégrations.

## Voir ce qu’une application ou une clé a fait

Ouvrez vos paramètres, choisissez **Sécurité et accès**, ouvrez **Applications connectées**, puis choisissez **Voir l’activité des intégrations**. La liste montre chaque requête qu’une clé API, une application connectée ou un assistant a faite sur votre compte, la plus récente en premier, y compris ce qu’il a seulement lu et ce que Monica a refusé. Choisissez **Activité** à côté d’une clé ou d’une application pour voir ses seules requêtes.

Chaque requête indique quelle clé ou quelle application l’a faite, ce qu’elle demandait, comment elle s’est terminée et combien de temps elle a duré. Dépliez-la pour voir l’adresse internet d’où elle venait et les modifications qu’elle a faites, qui apparaissent aussi dans @doc(account.logs). Une application ou une clé que vous avez retirée garde son nom ici, marqué **Plus connecté**.

Monica ne conserve que les identifiants des fiches nommées par une requête, jamais ce qu’elle a envoyé ou reçu. Les requêtes sont supprimées après 90 jours, ou la durée que fixe votre instance.
