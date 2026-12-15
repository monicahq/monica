---
id: security.passkeys
title: Ajouter et retirer des clés d’accès
description: Ajoutez une clé d’accès à votre compte, donnez-lui un nom que vous reconnaissez, et retirez-la quand vous n’utilisez plus cet appareil.
slug: ajouter-et-retirer-des-cles-d-acces
section: votre-compte-et-securite
last_updated: 2026-11-01
---

# Ajouter et retirer des clés d’accès

Une clé d’accès est conservée sur votre téléphone, votre ordinateur ou une clé de sécurité, et déverrouillée par votre empreinte, votre visage ou le code PIN de l’appareil. Il n’y a rien à saisir, donc rien à hameçonner. Une fois que vous en avez ajouté une, vous pouvez @doc(signin.passkey, "vous connecter avec").

Les clés d’accès exigent une connexion sécurisée, une adresse commençant par `https`. Sans elle, la ligne **Clés d’accès** de vos paramètres de sécurité affiche **Indisponible**, et une fois ouverte, elle en donne la raison et ne propose rien d’autre.

## Ajouter une clé d’accès

::::steps
:::step title="Ouvrir vos paramètres de sécurité"
Ouvrez vos paramètres et choisissez **Sécurité et accès**.
:::

:::step title="L’ajouter"
Ouvrez **Clés d’accès**, sous **Connexion**, et choisissez **Ajouter une clé d’accès**. Monica vous demande d’abord de confirmer que c’est bien vous.
:::

:::step title="Confirmer sur votre appareil"
Votre navigateur ou votre appareil vous demande de créer la clé d’accès, avec votre empreinte, votre visage ou son verrouillage.
:::
::::

La clé d’accès apparaît dans la liste avec le nom de l’appareil qui la porte, la date de son ajout et celle de sa dernière utilisation. Monica vous envoie un e-mail dont l’objet est **Une clé d’accès a été ajoutée à votre compte Monica**.

Si vous fermez la fenêtre de l’appareil, Monica affiche **Aucune clé d’accès n’a été ajoutée. La demande a été refusée.** Si cet appareil en a déjà une, elle affiche **Cet appareil possède déjà une clé d’accès ici.**

## Renommer une clé d’accès

Choisissez **Renommer** sur la clé d’accès, saisissez un nom que vous reconnaîtrez, par exemple `Ordinateur du travail`, et choisissez **Sauvegarder**.

## Retirer une clé d’accès

Choisissez **Retirer** sur la clé d’accès, puis **Retirer** de nouveau pour confirmer. Cet appareil ne vous connecte plus. Monica vous envoie un e-mail dont l’objet est **Une clé d’accès a été supprimée de votre compte Monica**.

:::warning
Si c’est votre dernière clé d’accès et que votre compte n’a pas de mot de passe, un lien envoyé à votre adresse e-mail devient la seule façon de vous connecter. Monica vous avertit avant que vous la retiriez. Définissez d’abord un mot de passe, comme l’explique @doc(security.password), si vous voulez une autre façon d’entrer.
:::

## Se connecter uniquement avec des clés d’accès

Avec une clé d’accès sur un appareil que vous détenez, vous pouvez supprimer complètement votre mot de passe, et il ne reste plus rien à hameçonner. Consultez @doc(security.password).
