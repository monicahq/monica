---
id: vaults.settings
title: Modifier le nom, la couleur, le modèle par défaut et les sections d’un coffre
description: Renommez un coffre, changez sa couleur et sa description, choisissez le modèle dont partent ses nouveaux contacts, et choisissez les sections qu’il affiche.
slug: modifier-le-nom-la-couleur-le-modele-par-defaut-et-les-sections-d-un-coffre
section: coffres
last_updated: 2026-11-25
---

# Modifier le nom, la couleur, le modèle par défaut et les sections d’un coffre

Chaque coffre a ses propres paramètres : son nom, sa couleur, le modèle dont partent ses nouveaux contacts, et les sections qu’il affiche.

Ces paramètres se trouvent sous l’onglet **Général**. L’onglet **Corbeille** à côté contient ce que vous avez supprimé du coffre : @doc(vaults.trash) l’explique.

Pour les ouvrir, allez dans le coffre et choisissez **Paramètres du coffre** dans sa barre latérale.

::screenshot{label="L’écran des paramètres du coffre Personnel, avec Comment ce coffre s’appelle, Ce dont part un nouveau contact, Ce que ce coffre affiche et Supprimer ce coffre" src="1-vaults.settings.index.webp"}

## Le renommer ou changer sa couleur

::::steps
:::step title="Modifier les informations"
Dans **Comment ce coffre s’appelle**, modifiez le **Nom**, la **Description** ou la **Couleur**.
:::

:::step title="Enregistrer"
Choisissez **Enregistrer les modifications** sous ce panneau.
:::
::::

Monica affiche **Le coffre est enregistré.** Le nouveau nom et la nouvelle couleur apparaissent aussitôt dans le sélecteur de coffre et dans **Vos coffres**. Rien ne change à l’intérieur du coffre.

## Choisir ce dont part un nouveau contact

Un modèle décide des onglets, des sections et des champs de la page d’un contact. Chaque coffre a un modèle par défaut pour les nouveaux contacts, et **Ajouter quelqu’un** l’utilise, sauf si vous en choisissez un autre dans le formulaire. @doc(concepts.model) explique les modèles.

::::steps
:::step title="Choisir le modèle"
Dans **Ce dont part un nouveau contact**, ouvrez **Modèle par défaut**. La liste regroupe les versions publiées de chacun de vos modèles de contact, et ajoute **(la plus récente)** à côté de la plus récente.
:::

:::step title="Enregistrer"
Choisissez **Enregistrer les modifications** sous ce panneau.
:::
::::

Monica affiche **Le modèle est enregistré.** Seuls les contacts que vous ajoutez à partir de maintenant en partent : les contacts déjà dans le coffre gardent le modèle sur lequel ils ont été écrits. Pour en passer un à une autre version, voyez @doc(contacts.edit).

Seules les versions publiées apparaissent dans la liste. Un brouillon sur lequel vous travaillez encore n’est pas proposé tant que vous ne l’avez pas publié.

Si vous supprimez un modèle qu’un coffre utilise par défaut, le coffre se retrouve sans modèle par défaut. Le formulaire d’un nouveau contact affiche alors **Ce coffre n’a aucun modèle pour démarrer un nouveau contact** tant que vous n’avez pas choisi un autre modèle par défaut ici.

## Choisir les sections que le coffre affiche

La barre latérale d’un coffre comprend trois sections sous **Tableau de bord**, **Rappels** et **Paramètres du coffre** :

| Section | Ce qu’elle contient |
| --- | --- |
| **Personnes** | Les contacts du coffre, les types de fiches que vous avez inventés, et ses groupes |
| **Objets** | Les biens du coffre. Elle n’apparaît que lorsque votre compte a un type de bien |
| **Connaissances** | Les notes et les listes du coffre |

Si vous n’utilisez jamais l’une d’elles dans ce coffre, vous pouvez la masquer.

::::steps
:::step title="Actionner les interrupteurs"
Dans **Ce que ce coffre affiche**, désactivez chaque section que vous n’utilisez pas. Le mot à côté de chaque interrupteur indique **Affiché** ou **Masqué**.
:::

:::step title="Enregistrer"
Choisissez **Enregistrer les modifications** sous ce panneau.
:::
::::

Monica affiche **Le coffre est enregistré.** Les sections masquées quittent la barre latérale de ce coffre, et une section **Personnes** masquée quitte aussi la recherche : les personnes de ce coffre ne sont trouvées ni par sa recherche, ni quand vous cherchez dans tous les coffres. Les barres latérales de vos autres coffres ne sont pas touchées.

Masquer une section ne supprime rien, et ce n’est jamais un moyen de garder quelque chose privé :

- Un contact, un bien ou une note s’ouvre toujours depuis un lien, un rappel ou un marque-page.
- L’API et les assistants que vous connectez lisent et modifient toujours tout ce qui se trouve dans la section.
- Réactiver l’interrupteur et enregistrer ramène la section comme elle était.

## Pour aller plus loin

- @doc(vaults.delete, "Supprimer un coffre") dont vous n’avez plus besoin.
- @doc(contacts.add, "Ajouter une personne") avec le nouveau modèle par défaut.
