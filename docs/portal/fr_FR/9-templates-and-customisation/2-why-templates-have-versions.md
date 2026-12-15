---
id: templates.versions
title: Pourquoi les modèles ont des versions
description: Comprenez pourquoi publier une nouvelle version d’un modèle laisse vos contacts tels quels, et comment ils la rejoignent quand vous le décidez.
slug: pourquoi-les-modeles-ont-des-versions
section: modeles-et-personnalisation
last_updated: 2026-09-29
---

# Pourquoi les modèles ont des versions

Pourquoi modifier un modèle ne modifie pas vos contacts, et comment ils rattrapent le modèle quand vous le souhaitez.

## Un modèle est publié par versions

Un modèle est la forme de la page d’un contact : ses onglets, les sections de chaque onglet et les champs de chaque section. @doc(concepts.model) explique l’idée.

Vous ne modifiez jamais un modèle sur place. Vous travaillez sur un **brouillon**, qu’aucun contact n’utilise, et quand il est prêt, vous le **publiez**. Publier fige cette version exactement telle quelle. La modification suivante démarre un nouveau brouillon à côté, qui devient la version suivante quand vous le publiez.

Un modèle a au plus un brouillon à la fois. Son **Historique des versions** liste chaque version, la date de sa publication, ce qu’elle contient et ce qui a changé par rapport à la précédente.

## Les contacts restent sur leur version

Chaque contact pointe vers une version d’un modèle. Quand vous publiez la version 2, les contacts qui sont sur la version 1 restent sur la version 1. Leurs pages ont exactement le même aspect qu’avant, et rien de ce que vous avez écrit ne bouge.

Un nouveau contact part de la version que son coffre désigne comme version par défaut, qui reste la même après la publication d’une version plus récente. Pour que les nouveaux contacts partent de la version 2, choisissez-la dans les paramètres du coffre, comme le montre @doc(vaults.settings). Les contacts déjà créés ne la rattrapent que lorsque vous les y faites passer, un par un, avec **Appliquer la version 2** sur leur page. @doc(templates.apply-new-version) montre comment.

Imaginons que vous publiez une version 2 de votre modèle pour les amis, avec une nouvelle section **Notre rencontre**. Rachel, créée l’an dernier, affiche toujours la version 1 tant que vous ne lui appliquez pas la version 2. Une fois la version 2 choisie dans les paramètres du coffre, les personnes que vous ajoutez à partir de là démarrent dessus.

## Pourquoi cela fonctionne ainsi

Nous pensons que rien ne devrait changer sous vos pieds. Un modèle est partagé par de nombreux contacts, et une modification réorganiserait sinon toutes leurs pages d’un coup, en cachant peut-être quelque chose sur lequel vous comptiez. Les versions rendent chaque changement délibéré, et vous laissent voir son effet sur une personne avant d’y faire passer les autres.

## Rien de ce que vous avez écrit n’est perdu

Faire passer un contact à une autre version ne supprime jamais une réponse :

- **Avant le passage**, Monica prend un instantané du contact, pour que l’**Historique des versions** du contact puisse montrer les versions qu’il a utilisées et le ramener à une version antérieure.
- **Une réponse à un champ que la nouvelle version n’a plus** est mise de côté, pas supprimée. Elle attend sous **Réponses à des questions qui ne sont plus posées**, et revient d’elle-même si le champ revient. @doc(contacts.edit) montre où trouver ces réponses.

## Pour aller plus loin

- @doc(templates.build-your-own, "Créer votre propre modèle de contact").
- @doc(templates.apply-new-version, "Faire passer un contact à une nouvelle version").
