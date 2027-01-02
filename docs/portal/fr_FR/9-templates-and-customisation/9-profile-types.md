---
id: customise.profile-types
title: Créer un type de profil
description: Créez un type de profil pour des choses qui ne sont pas des personnes, comme des plantes ou des entreprises, à côté des animaux intégrés.
slug: creer-un-type-de-profil
section: modeles-et-personnalisation
last_updated: 2026-12-20
---

# Créer un type de profil

Un profil garde la fiche de quelque chose qui n’est pas une personne. Monica vous donne un type pour commencer, **Animaux**, et vous pouvez en créer d’autres, comme **Plantes** ou **Entreprises**. @doc(profiles.add) explique les profils, et @doc(concepts.model) comment ils s’articulent avec les contacts.

Ouvrez vos paramètres, et sous **Contacts et types** choisissez **Contacts et plus**. **Contacts** est listé en premier, marqué **Intégré** : c’est le type que chaque coffre garde, et il ne peut pas être supprimé.

## Créer un type de profil

::::steps
:::step title="Ouvrir le formulaire"
Choisissez **Créer un type de profil**.
:::

:::step title="Le nommer"
Dans **Nom, singulier**, tapez `Plante`, et dans **Nom, pluriel**, tapez `Plantes`. L’**Identifiant d’URL** est fabriqué à partir du nom si vous le laissez vide.

::screenshot{label="Le formulaire de création d’un type de fiche, avec les noms au singulier et au pluriel, l’identifiant d’URL, les sélecteurs d’icône et de couleur, et la case de disponibilité" src="1-settings.entityTypes.new.webp"}
:::

:::step title="Choisir son apparence"
Choisissez une **Icône** et une **Couleur**. Elles repèrent ce type de profil dans la barre latérale du coffre.
:::

:::step title="Le créer"
Laissez **De nouveaux enregistrements de ce type peuvent être créés** activé, et choisissez **Créer le type**.
:::
::::

Monica dit **Le type est créé**.

:::note
Un nouveau type de profil apparaît dans la barre latérale de chaque coffre dès que l’un de ses modèles est publié. Jusque-là, un nouveau profil n’a rien dont partir, si bien que le type reste invisible.
:::

Une fois enregistré, un profil apparaît dans sa liste et s’ouvre sur une page à part, où vous pouvez le lire et le corriger. @doc(profiles.add) montre comment.

## Réordonner, désactiver ou supprimer

- **Réordonner.** Faites glisser une ligne pour changer l’ordre dans lequel les types apparaissent dans la barre latérale du coffre.
- **Désactiver.** Sur le type, désactivez **De nouveaux enregistrements de ce type peuvent être créés**. Personne ne peut en ajouter de nouveaux, et les profils existants restent.
- **Supprimer.** Choisissez **Supprimer ce type**, puis **Supprimer le type**. Cela ne marche que tant qu’aucun profil de ce type n’existe. Sinon Monica dit **Le type contient encore des enregistrements et reste en place**, et suggère de le désactiver à la place.

## Pour aller plus loin

- @doc(profiles.add, "Tenir la fiche d’un animal").
