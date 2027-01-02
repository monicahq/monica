---
id: customise.possession-types
title: Décrire ce que vous possédez
description: Définissez les types de choses que vous possédez et les détails que porte chaque type, partagés par tous les coffres de votre compte.
slug: decrire-ce-que-vous-possedez
section: modeles-et-personnalisation
last_updated: 2026-12-20
---

# Décrire ce que vous possédez

Un type de bien est une sorte de chose que vous possédez, comme **Livres**, **Voitures** ou **Instruments de musique**. Il dit quels détails porte une chose de ce type : un auteur, un numéro d’immatriculation, un accordage. Les types appartiennent à votre compte, si bien que tous les coffres voient les mêmes.

Ouvrez vos paramètres, et sous **Biens** choisissez **Types de bien**.

## Les types avec lesquels vous commencez

Votre compte arrive avec 25 types déjà écrits, chacun avec des champs adaptés et une icône de son genre : **Livres**, **Bandes dessinées**, **Disques vinyles**, **Pièces de monnaie**, **Vin**, **Voitures**, **Vélos**, **Électroménager**, **Électronique et informatique**, **Meubles**, **Bijoux**, **Instruments de musique**, **Logements** et d’autres. **Autre** n’a aucun champ, pour tout ce qui ne va nulle part ailleurs.

Ils sont écrits dans la langue que vous avez choisie à votre inscription. Ils sont à vous comme n’importe quel type que vous créez : renommez-les, modifiez leurs champs, ou supprimez ceux dont vous n’avez pas besoin. Un type que vous supprimez ne revient pas.

Un type décrit une sorte de chose. L’endroit où les choses sont rangées est la liste distincte des @doc(customise.locations, "emplacements"), et les choses elles-mêmes sont vos @doc(customise.possessions, "biens").

## Ajouter un type

::::steps
:::step title="Le créer"
Choisissez **Nouveau type**. Un type appelé **Type sans nom** s’ouvre.
:::

:::step title="Le nommer"
Dans **Nom**, tapez `Matériel de bureau`, puis quittez le champ. Choisissez une couleur sous **Couleur** et une icône sous **Icône**. Un type sans icône affiche une page blanche.
:::

:::step title="Ajouter ses champs"
Choisissez **Ajouter un champ**. Un champ de texte apparaît ; nommez-le `Numéro de série`. Choisissez à nouveau **Ajouter un champ** pour `État`, réglez son **Type** sur **Choix dans une liste**, et ajoutez les choix `Neuf`, `Utilisé` et `Cassé`.

::screenshot{label="Le type de bien Électronique et informatique, montrant son nom, sa couleur et son icône, et ses groupes de champs avec leurs champs et leurs types" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Chaque modification est enregistrée dès que vous quittez un champ. Il n’y a aucun bouton sur lequel appuyer.

## Grouper des champs

Quand un type a beaucoup de champs, rassemblez-les sous un nom. Choisissez **Ajouter un groupe**, nommez-le `Achat`, puis utilisez le bouton plus du groupe pour y ajouter `Prix` et `Magasin`.

Déplacez un groupe ou un champ avec ses boutons haut et bas. Un champ se déplace parmi les champs de son propre groupe, ou parmi les champs indépendants.

Retirer un groupe garde ses champs. Ils deviennent des champs indépendants, placés après ceux qui s’y trouvent déjà.

## Types de champ

| Type | Contient |
| --- | --- |
| Texte | Quelques mots, comme un numéro de série |
| Nombre | Une quantité, comme une puissance |
| Année | Une année, comme un millésime |
| Date | Un jour, comme la fin d’une garantie |
| Oui ou non | L’une de deux réponses |
| Choix dans une liste | L’un des choix que vous avez écrits |
| Note de un à cinq | Un score |

## Partager ou conserver un type

Choisissez **Exporter en JSON** sur un type pour voir son fichier. Copiez-le ou téléchargez-le. Le fichier contient le nom, la couleur, l’icône, les groupes et les champs, et rien de ce que vous avez écrit sur une chose que vous possédez.

Pour importer un fichier, choisissez **Importer du JSON** sur la liste des types, collez le fichier et choisissez **Vérifier ce fichier**. Monica liste chaque problème qu’elle trouve avant que rien ne soit créé. Un fichier qui peut être importé arrive comme un nouveau type, et les types que vous avez déjà restent tels quels.

## Supprimer un type

En bas d’un type, choisissez **Supprimer ce type**. Ses groupes et ses champs partent avec lui, ainsi que chaque bien de ce type, avec les détails qu’il contenait. Cela ne peut pas être annulé.
