---
id: templates.import-export
title: Partager un modèle sous forme de fichier
description: Exportez un modèle ou une section sous forme de fichier et importez-le dans un autre compte ou une autre instance.
slug: partager-un-modele-sous-forme-de-fichier
section: modeles-et-personnalisation
last_updated: 2026-12-20
---

# Partager un modèle sous forme de fichier

Exportez un modèle ou une seule section sous forme de fichier, et importez-le dans un autre compte, sur monicahq.com ou sur n’importe quelle autre instance. Servez-vous-en pour transférer un modèle que vous avez créé vers un nouveau compte, pour le donner à une personne, ou pour garder une copie d’une structure qu’il vous a fallu du temps pour mettre au point.

## Ce que contient un fichier

Un fichier ne contient que la structure : chaque page, section et champ, dans l’ordre où vous les avez disposés, et les listes de valeurs dans lesquelles les champs choisissent. Il ne contient jamais de contacts, de notes, de rappels, de fichiers ni de photos. Un champ appelé **Surnom** est exporté ; les surnoms que vous y avez écrits ne le sont pas.

:::note
Les libellés voyagent, eux. Si vous avez nommé un champ d’après quelqu’un, renommez-le avant que le fichier ne parte.
:::

## Exporter un modèle

Seul un modèle qui a une version publiée peut être exporté.

::::steps
:::step title="Ouvrir l’écran de partage"
Ouvrez le modèle dans vos paramètres, ouvrez le menu de **Créer une nouvelle version**, et choisissez **Partager sur la place de marché**, qui affiche **Exporter le modèle** quand la place de marché n’est pas ouverte sur votre compte. L’écran **Partager Amis**, avec le nom de votre modèle, propose deux façons de partager.
:::

:::step title="Ouvrir le fichier"
Dans **Exporter un fichier**, choisissez **Voir ce qu’il contient** pour lire d’abord le fichier, ou **Exporter le modèle** pour y aller directement.

::screenshot{label="L’écran de partage de Contact de base, avec Exporter un fichier, Publier sur la place de marché et Ce qui ne part jamais, dans les deux cas" src="1-settings.templateShare.index.webp"}
:::

:::step title="Le conserver"
Choisissez **Télécharger le fichier** pour l’enregistrer, ou **Copier dans le presse-papiers**.
:::
::::

Le fichier est un fichier JSON nommé d’après le modèle et sa version, comme `amis-v1.json`.

## Exporter une section

Une section publiée peut voyager seule, pour être ajoutée à un modèle que quelqu’un a déjà. Sur la section dans le générateur, choisissez **Partager cette section**, puis exportez-la de la même façon.

## Importer un modèle

::::steps
:::step title="Ouvrir l’écran d’import"
Dans **Modèles**, choisissez **Importer un fichier**.
:::

:::step title="Coller le fichier"
Ouvrez le fichier `.json` dans un éditeur de texte, copiez-le en entier, et collez-le dans **Le fichier**, accolades extérieures comprises.

::screenshot{label="L’écran d’import d’un modèle, avec la zone pour coller le fichier et le bouton Vérifier ce fichier" src="2-settings.templateImport.new.webp"}
:::

:::step title="Le vérifier"
Choisissez **Vérifier ce fichier**. Monica le lit sans rien importer, et dit soit **Ce fichier peut être importé**, avec le nom qu’il prendra, sa structure et les listes de valeurs qu’il apporte, soit **Ce fichier ne peut pas être importé**, avec la raison.
:::

:::step title="L’importer"
Choisissez **L’importer comme brouillon**.
:::
::::

Monica dit **Le modèle est importé**. Il arrive sous forme de brouillon, et rien n’est proposé à un contact tant que vous ne l’avez pas publié, comme le montre @doc(templates.change). Importer ne touche jamais un contact que vous avez déjà.

## Quand le fichier rencontre ce que vous avez déjà

- **Le nom** est conservé tel quel, même si vous avez déjà un modèle de ce nom. L’identifiant d’URL reçoit un numéro s’il est pris, comme `amis-2`.
- **Une liste de valeurs** que vous avez déjà, sous la même clé, est réutilisée plutôt que créée deux fois.
- **Un type de profil** que vous avez déjà est réutilisé. S’il manque, il est créé.
- **Les sections** sont toujours créées à neuf.

## Importer une section

Une section est importée dans la page d’un brouillon. Ouvrez le brouillon dans le générateur, allez à la page où elle doit se trouver, et choisissez **Importer une section**. Le reste fonctionne comme pour un modèle : collez, vérifiez, puis **La mettre sur cette page**. Elle se place à la fin de la page.

## Pour aller plus loin

- Lisez @doc(marketplace.overview) sur le partage avec tout le monde.
