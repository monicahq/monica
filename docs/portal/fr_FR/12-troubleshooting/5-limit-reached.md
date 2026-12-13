---
id: troubleshoot.limit-reached
title: J’ai atteint une limite
description: Retrouvez la limite que Monica nomme quand elle refuse d’ajouter un coffre, un contact ou un fichier, et voyez ce que vous pouvez faire.
slug: j-ai-atteint-une-limite
section: depannage
last_updated: 2026-09-29
---

# J’ai atteint une limite

Monica refuse d’ajouter quelque chose, et nomme une limite. La plupart des limites relèvent de la formule gratuite sur monicahq.com. Une instance que quelqu’un gère sur son propre serveur n’en a aucune, sauf la taille d’un fichier et le rythme des requêtes. @doc(reference.limits) liste tous les chiffres.

Rien de ce qui se trouve déjà dans votre compte n’est supprimé quand vous atteignez une limite. Monica refuse seulement l’ajout suivant.

## La formule gratuite comprend 1 coffre

Vous avez essayé de créer un deuxième coffre. La formule gratuite sur monicahq.com en comprend un. Obtenez l’accès complet depuis **Facturation** dans vos paramètres, ou gardez tout le monde dans le coffre que vous avez. @doc(vaults.introduction) explique quand un deuxième coffre est utile.

## La formule gratuite comprend 30 contacts dans tous les coffres

Vous avez essayé d’ajouter un contact au-delà de la formule gratuite. Les contacts partiels et le contact qui vous représente ne comptent pas. Vous pouvez :

- obtenir l’accès complet depuis **Facturation** dans vos paramètres ;
- ajouter plutôt quelqu’un comme @doc(contacts.add, "contact partiel"), quand un nom suffit ;
- fusionner les personnes enregistrées en double, comme le montre @doc(duplicates.merge).

## Ce fichier ferait dépasser au compte le stockage autorisé.

Les photos et les fichiers comptent dans le stockage de votre compte : 100 Mo avec la formule gratuite, et plus avec l’accès complet. Retirez les photos ou les fichiers dont vous n’avez plus besoin, ou obtenez l’accès complet.

## Un fichier est trop volumineux

Un seul fichier peut peser jusqu’à 10 Mo par défaut, et la photo d’une personne jusqu’à 5 Mo. Réduisez la taille du fichier avant de le téléverser.

## Trop de requêtes

Un script, un téléphone ou un assistant a envoyé plus de 60 requêtes en une minute en votre nom. L’API et la synchronisation du téléphone partagent ce quota. Attendez une minute, puis ralentissez le script. La [référence de l’API](/docs/api) explique comment espacer les requêtes.

## Quand les chiffres sont différents

La personne qui gère votre Monica peut fixer d’autres limites. Dans ce cas, le message que vous voyez indique le chiffre qui s’applique à vous.
