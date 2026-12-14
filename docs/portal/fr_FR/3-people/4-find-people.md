---
id: contacts.list
title: Retrouver des personnes dans un coffre
description: Cherchez les personnes d’un coffre par nom ou surnom, filtrez la liste, triez-la, choisissez ses colonnes et agissez sur plusieurs personnes à la fois.
slug: retrouver-des-personnes-dans-un-coffre
section: personnes
last_updated: 2026-11-25
---

# Retrouver des personnes dans un coffre

Retrouvez rapidement quelqu’un, et réglez la liste des personnes à votre goût.

La liste se trouve dans chaque coffre. Dans la barre latérale du coffre, choisissez **Personnes**. Le nombre à côté compte les personnes du coffre.

::screenshot{label="La liste Personnes du coffre Personnel, avec les filtres Tout le monde, Favoris et Contacts partiels, le champ de recherche, une case à cocher sur chaque ligne, et Chandler Bing, Ross Geller et Rachel Green sous Favoris" src="1-contacts.index.webp"}

## Chercher par nom

Saisissez votre recherche dans **Rechercher un nom ou un surnom**, puis appuyez sur Entrée. Quelques lettres suffisent : `chan` trouve Chandler Bing, et `Chan Chan Man`, son surnom, le trouve aussi.

La recherche ne regarde que les noms et les surnoms, dans le coffre où vous êtes. Elle ne regarde pas à l’intérieur des sections, elle ne trouvera donc pas quelqu’un par son adresse e-mail ou sa ville, et elle ne cherche pas dans vos autres coffres.

## Filtrer la liste

Les boutons au-dessus de la liste choisissent qui elle affiche :

- **Tout le monde** affiche tous les contacts complets du coffre. Les favoris viennent d’abord, sous leur propre titre, puis **Tous les autres**.
- **Favoris** n’affiche que les personnes que vous avez marquées comme favoris.
- **Contacts partiels** affiche les personnes que vous connaissez à travers quelqu’un d’autre et que vous gardez hors de la liste principale. Elles n’apparaissent nulle part ailleurs dans la liste. @doc(contacts.add) explique les contacts partiels.

La recherche s’applique au filtre que vous avez choisi. Pour trouver un contact partiel par son nom, choisissez d’abord **Contacts partiels**.

## Trier la liste

Choisissez un en-tête de colonne pour trier selon celle-ci : **Nom**, **Surnom**, **Dernier échange** ou **Ajouté le**, quand ces colonnes sont affichées. Choisissez le même en-tête de nouveau pour inverser l’ordre. L’en-tête selon lequel vous avez trié est marqué d’une flèche.

Le tri par **Nom** suit la langue dans laquelle vous lisez Monica. La plupart des langues classent les personnes par nom de famille. L’islandais, le cingalais, le tamoul et le vietnamien les classent par prénom. Le néerlandais, l’allemand, le français, l’espagnol et le portugais classent un nom de famille comme van Gogh ou de la Cruz sous son premier mot qui n’est pas une petite particule comme van, de ou la. Le japonais classe quelqu’un selon la prononciation de son nom, quand il est écrit en hiragana ou en katakana. @doc(account.preferences) explique comment changer la langue.

Monica retient votre filtre et votre tri, et ouvre la liste de la même façon la fois suivante.

## Choisir les colonnes

La liste affiche le nom et quelques détails à côté. Par défaut, ce sont **E-mail**, **Numéro de téléphone** et **Dernier échange**. Vous pouvez choisir d’autres détails, les réordonner et renommer leurs en-têtes.

::::steps
:::step title="Ouvrir l’éditeur de colonnes"
À côté du champ de recherche, choisissez **Personnaliser l’affichage**. L’écran **Personnaliser la liste de contacts** s’ouvre.

::screenshot{label="L’écran Personnaliser la liste de contacts, avec la colonne Nom verrouillée en premier, E-mail, Numéro de téléphone et Dernier échange cochées, et Modèle décochée" src="2-contactListColumns.edit.webp"}
:::

:::step title="Choisir les colonnes"
Cochez une colonne pour l’afficher, et décochez-la pour la masquer. Choisissez **Ajouter une colonne** pour ajouter un autre détail, comme un anniversaire, la date d’ajout de quelqu’un, ou n’importe quel champ de vos modèles.
:::

:::step title="Les organiser"
Faites glisser une colonne par sa poignée pour la déplacer, ou placez-vous sur la poignée au clavier et utilisez les flèches. Saisissez par-dessus un en-tête pour le renommer. **Nom** reste toujours visible et en premier.
:::

:::step title="Enregistrer"
Choisissez **Enregistrer les modifications**.
:::
::::

Les colonnes appartiennent au coffre, chaque coffre peut donc afficher des détails différents. Les modifier ne change jamais vos modèles ni ce qui est écrit sur la page de quelqu’un. Pour revenir aux colonnes avec lesquelles Monica a commencé, choisissez **Rétablir les valeurs par défaut**.

## Agir sur plusieurs personnes à la fois

Cochez la case au début d’une ligne pour sélectionner cette personne. La case de l’en-tête sélectionne tout le monde sur la page, ou personne quand tout le monde est déjà sélectionné. Tant que quelqu’un est sélectionné, choisir une ligne la sélectionne au lieu de l’ouvrir.

Les filtres et la recherche font place à une barre indiquant combien de personnes sont sélectionnées et ce que vous pouvez faire avec elles :

- **Changer de catégorie** range toutes les personnes sélectionnées dans la catégorie que vous choisissez, à la place de celles qu’elles avaient. **Retirer la catégorie** enlève leur catégorie. Un message indique combien de personnes ont changé, et **Rétablir** remet leurs catégories comme elles étaient. Une personne dont le modèle n’a pas de champ de catégorie reste comme elle était, et le message le précise.
- **Supprimer** demande d’abord confirmation, en nommant les personnes qu’il va supprimer. Tout ce qui est écrit sur leurs fiches est supprimé avec elles, et il n’y a pas d’annulation. Le contact qui vous représente n’est jamais supprimé, et les autres le sont quand même.

Pour effacer la sélection, choisissez la croix au bout de la barre, ou appuyez sur Échap. Changer le filtre, la recherche, le tri ou la page l’efface aussi. Vous pouvez agir sur 500 personnes au maximum à la fois.

## Longues listes

La liste affiche les personnes une page à la fois. Au bas de la liste, choisissez **Charger plus** pour voir les suivantes. Quand tout le monde est affiché, Monica indique que c’est la fin de la liste.

## Pour aller plus loin

- @doc(contacts.add, "Ajoutez une personne") qui n’est pas encore dans la liste.
- @doc(contacts.edit, "Modifiez ce que vous savez") de quelqu’un que vous avez retrouvé.
