---
id: security.api-keys
title: Créer une clé API
description: Créez une clé qui permet à un script, à un assistant IA ou au carnet d’adresses de votre téléphone d’agir en votre nom, et découvrez pourquoi Monica ne la montre qu’une fois.
slug: creer-une-cle-api
section: votre-compte-et-securite
last_updated: 2026-11-20
---

# Créer une clé API

Une clé API permet à un script, à un assistant IA ou à l’application de contacts de votre téléphone d’agir en votre nom, avec exactement l’accès que vous avez. @doc(integrations.overview) explique lesquels vous sont nécessaires.

## Créer une clé

::::steps
:::step title="Ouvrir vos paramètres de sécurité"
Ouvrez vos paramètres, choisissez **Sécurité et accès**, ouvrez **Clés API** sous **Ce qui agit en votre nom**, et choisissez **Créer une clé**.

::screenshot{label="La section Clés API des paramètres de sécurité, avec un bouton Créer une clé et aucune clé pour l’instant" src="1-settings.security.index.webp"}
:::

:::step title="Lui donner un nom"
Dans **Nom**, saisissez quelque chose que vous reconnaîtrez dans un an, par exemple `Carnet d’adresses du téléphone` ou le nom du script.
:::

:::step title="Dire ce qui l’utilisera"
Dans **Ce qui utilisera cette clé**, choisissez **Script personnel** ou **Assistant IA**. Cela sert seulement à distinguer vos clés dans la liste et dans votre historique. Cela ne change rien à ce que la clé peut atteindre.
:::

:::step title="Décider pour les champs sensibles"
Laissez **Autoriser cette clé à lire les valeurs des champs marqués sensibles** désactivé, sauf si un appareil en a besoin. Un carnet d’adresses sur un téléphone peut être lu par les autres applications qui s’y trouvent.
:::

:::step title="La créer"
Choisissez **Créer une clé**. Monica vous demande d’abord de confirmer que c’est bien vous.
:::
::::

:::warning
Copiez la clé maintenant, avec **Copier dans le presse-papiers**. C’est la seule fois où Monica peut la montrer : elle n’en garde qu’une version brouillée. Si vous la perdez, révoquez-la et créez-en une autre.
:::

Une clé n’expire jamais d’elle-même. La liste indique quand chaque clé a été créée et utilisée pour la dernière fois.

## L’utiliser sur votre téléphone

Ouvrez **Applications de contacts et de calendrier**, après **Clés API**, pour voir l’adresse. Dans l’application de contacts de votre téléphone ou de votre ordinateur, utilisez cette adresse, votre adresse e-mail, et une clé API comme mot de passe. Le mot de passe de votre compte n’y fonctionne pas. [CardDAV et CalDAV](/docs/carddav) détaille la marche à suivre pour chaque appareil.

Pour les scripts, la [référence de l’API](/docs/api) explique comment envoyer la clé.

## Révoquer une clé

Choisissez **Révoquer** sur la clé, puis confirmez. Tout ce qui l’utilisait cesse de fonctionner immédiatement, et la clé ne peut pas être récupérée.
