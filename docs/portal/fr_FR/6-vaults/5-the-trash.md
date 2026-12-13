---
id: vaults.trash
title: Restaurer ce que vous avez supprimé
description: Retrouvez dans sa corbeille ce que vous avez supprimé d’un coffre, récupérez-le avec tout ce qui est parti avec lui, ou supprimez-le définitivement avant la fin des 30 jours.
slug: restaurer-ce-que-vous-avez-supprime
section: coffres
last_updated: 2026-11-25
---

# Restaurer ce que vous avez supprimé

Quand vous supprimez quelque chose d’un coffre, cela ne disparaît pas tout de suite. Cela attend 30 jours dans la corbeille du coffre, au cas où vous changeriez d’avis, puis c’est supprimé définitivement.

## Ce qui va à la corbeille

Les personnes, les animaux et les autres fiches que vous gardez, les groupes, les relations, les événements de vie, les rappels, les appartenances à un groupe, les notes d’un groupe et les fichiers gardés avec un groupe.

Supprimer certaines choses en emporte d’autres avec elles :

- **La suppression d’une personne** envoie aussi à la corbeille ses relations, ses appartenances à des groupes, ses rappels et les événements de vie auxquels personne d’autre n’a pris part.
- **La suppression d’un groupe** envoie aussi à la corbeille ses appartenances, ses notes, ses fichiers et ses rappels. Les personnes du groupe restent.

Ce qui est parti avec quelque chose revient avec lui.

## Ouvrir la corbeille

::::steps
:::step title="Ouvrir les paramètres du coffre"
Dans la barre latérale du coffre, choisissez **Paramètres du coffre**.
:::

:::step title="Choisir l’onglet Corbeille"
L’onglet indique combien de choses y attendent.
:::
::::

La suppression la plus récente vient en premier. Chaque ligne indique ce qui a été supprimé, à quoi cela appartenait, quand cela a été supprimé et combien de jours cela attend encore. Survolez le nombre de jours, ou placez-vous dessus au clavier, pour voir la date de suppression définitive. Le nombre s’affiche comme un avertissement lorsqu’il reste trois jours ou moins.

**Afficher** permet de regarder un seul type de choses à la fois. Sous **Tout**, un événement de vie supprimé avec une personne n’est pas listé à part, car il revient avec cette personne. Choisissez **Événements de vie** pour le voir.

## Restaurer quelque chose

Choisissez **Restaurer** sur sa ligne. Cela retourne là où c’était, et Monica indique ce qui est revenu avec. Une personne que vous restaurez retrouve les rappels que sa suppression avait arrêtés. Un lien de partage qui a été révoqué quand elle a été supprimée reste révoqué.

### Quand Restaurer est grisé

Certaines choses attendent que d’autres reviennent d’abord, et la ligne dit lesquelles :

- Un événement de vie ou un rappel supprimé avec une personne attend cette personne. Restaurez plutôt la personne.
- Une relation attend que les deux personnes soient revenues.
- Une appartenance, une note ou un fichier attend que son groupe soit revenu.
- Une fiche dont vous avez supprimé le type dans les paramètres du compte ne peut pas revenir.

## Supprimer définitivement quelque chose

Choisissez **Supprimer définitivement** sur sa ligne, puis confirmez. Tout ce qui a été supprimé avec cela part aussi. Cette action est irréversible.

Pour tout effacer d’un coup, choisissez **Vider la corbeille**. La confirmation compte ce qui sera supprimé.

:::warning
Ce qui est supprimé définitivement ne peut pas être restauré, ni par vous ni par nous. Un fichier supprimé définitivement est retiré de votre stockage dès que plus rien d’autre ne l’utilise.
:::

## Depuis l’API ou un assistant

Tout ce que fait l’onglet Corbeille peut se faire par l’API et par un assistant connecté à Monica : lister la corbeille, restaurer quelque chose, le supprimer définitivement et vider la corbeille.

## Pour aller plus loin

- @doc(vaults.settings, "Modifier les paramètres d’un coffre").
- @doc(vaults.delete) pour supprimer un coffre entier, ce qui ne passe pas par la corbeille.
