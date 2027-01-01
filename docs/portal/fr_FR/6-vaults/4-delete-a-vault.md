---
id: vaults.delete
title: Supprimer un coffre
description: Découvrez ce que la suppression d’un coffre emporte avec lui, ce qu’il faut vérifier d’abord, et les étapes pour le supprimer définitivement.
slug: supprimer-un-coffre
section: coffres
last_updated: 2027-01-01
---

# Supprimer un coffre

Supprimez un coffre dont vous n’avez plus besoin, avec tout ce qu’il contient.

:::warning
Supprimer un coffre supprime chaque contact et chaque profil qu’il contient, avec tout ce qui a été écrit à leur sujet. Rien dans Monica ne restaure un coffre : cette action est irréversible.
:::

## Ce qui part avec le coffre

- **Chaque contact du coffre**, avec ses sections, ses relations, ses événements de vie et ses rappels. Leurs rappels s’arrêtent.
- **Chaque profil du coffre**, comme vos animaux.
- **Chaque lien de partage vers ses contacts.** Toute personne qui détient l’un de ces liens ne peut plus l’ouvrir.

Vos autres coffres ne sont pas touchés, pas plus que vos modèles, vos types de relation et d’événement de vie, ou les paramètres de votre compte.

## Avant de le supprimer

Si vous voulez garder quelqu’un, vous pouvez l’enregistrer d’abord. Sur sa page, ouvrez le menu à côté de **Modifier le contact** et choisissez **Exporter en vCard**. Cela enregistre un contact à la fois sous forme de fichier que votre téléphone ou votre carnet d’adresses sait lire.

## Supprimer le coffre

::::steps
:::step title="Ouvrir les paramètres du coffre"
Dans la barre latérale du coffre, choisissez **Paramètres du coffre**.
:::

:::step title="Lancer la suppression"
Dans **Supprimer ce coffre**, choisissez **Supprimer ce coffre**.

::screenshot{label="Le panneau Supprimer ce coffre, qui indique que tout ce qui est rangé dans le coffre est supprimé avec lui et que rien ne restaure un coffre" src="1-vaults.settings.index.webp"}
:::

:::step title="Lire la confirmation"
Monica demande **Supprimer « Travail » ?**, avec le nom de votre coffre, et indique combien de contacts sont supprimés avec lui.
:::

:::step title="Confirmer"
Choisissez **Supprimer le coffre**. Pour arrêter, choisissez **La garder**.
:::
::::

Monica affiche **Le coffre est supprimé** et vous emmène dans votre coffre par défaut, ou vous ramène à **Vos coffres** si vous avez activé la liste des coffres.

## Si c’était votre coffre par défaut

Quand le coffre que vous supprimez est celui par défaut, un autre de vos coffres devient le coffre par défaut, et les nouvelles fiches y vont. La confirmation le dit avant que vous choisissiez.

## Si le bouton est grisé

Tant que la liste des coffres est désactivée, comme c’est le cas pour un nouveau compte, votre coffre par défaut ne peut pas être supprimé, car c’est là que Monica vous emmène quand vous vous connectez. **Supprimer ce coffre** est grisé et le dit. Activez **Afficher la liste des coffres** dans **Préférences**, puis supprimez le coffre. @doc(account.preferences) explique ce réglage.

## Si c’était votre seul coffre

Une fois la liste des coffres activée, vous pouvez supprimer votre dernier coffre. La confirmation vous avertit que votre compte ne contiendra alors plus rien. **Vos coffres** affiche **Aucun coffre pour l’instant**, et **Créer le premier** commence un nouveau coffre, qui devient le coffre par défaut.

## Pour aller plus loin

- @doc(vaults.create, "Créer un coffre") pour recommencer.
- Lisez @doc(concepts.model) pour voir comment les coffres s’articulent avec le reste de Monica.
