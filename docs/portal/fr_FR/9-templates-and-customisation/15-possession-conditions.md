---
id: customise.possession-conditions
title: Dire dans quel état sont vos biens
description: Définissez les états possibles d’un bien, du meilleur au pire, chacun avec sa couleur.
slug: dire-dans-quel-etat-sont-vos-biens
section: modeles-et-personnalisation
last_updated: 2026-12-20
---

# Dire dans quel état sont vos biens

Un état de bien dit dans quel état se trouve une chose : **Neuf**, **D’occasion**, **Cassé**. Un @doc(customise.possession-types, "type") dit ce qu’est une chose, un @doc(customise.locations, "emplacement") dit où elle se trouve, un @doc(customise.possession-tags, "mot-clé") dit ce que vous voulez retenir à son sujet, et un état dit comment elle a vieilli. Les états appartiennent à votre compte : tous les coffres utilisent donc la même liste.

Ouvrez vos paramètres, puis, sous **Biens**, choisissez **États de bien**.

Votre compte démarre avec six états, du meilleur au pire : **Neuf**, **Comme neuf**, **D’occasion**, **Usé**, **Endommagé** et **Cassé**. Ils sont écrits dans la langue que vous utilisiez à la création de votre compte, et vous pouvez modifier, déplacer ou supprimer chacun d’eux.

Un bien n’a pas encore d’état qui lui soit propre. La liste est proposée quand vous notez l’état avant et après une @doc(customise.possession-maintenance, "intervention d’entretien"), et l’état dans lequel un @doc(customise.possession-loans, "prêt") est parti et revenu.

## Ajouter un état

::::steps
:::step title="Le nommer"
Sous **Ajouter un état**, saisissez `Impeccable` dans **Nom**. Un état compte au plus 50 caractères.

::screenshot{label="L’écran États de bien, avec le formulaire Ajouter un état au-dessus de la liste des états, de Neuf à Cassé" src="1-settings.possessionConditions.index.webp"}
:::

:::step title="Choisir son icône et sa couleur"
Choisissez **Icône** pour sélectionner un pictogramme, ou **Aucune icône** pour vous en passer. Choisissez **Couleur** pour sélectionner l’une des huit couleurs. L’aperçu en dessous montre l’état tel qu’il apparaîtra.
:::

:::step title="L’ajouter"
Choisissez **Ajouter l’état**, ou appuyez sur Entrée. L’état vient se placer à la fin de la liste sous **Vos états**.
:::
::::

Deux états ne peuvent pas porter le même nom, même écrit avec des majuscules différentes : si **D’occasion** figure dans la liste, `d’occasion` est refusé.

## Les mettre en ordre

La liste se lit du meilleur au pire, et l’ordre vous appartient. Faites glisser un état par sa poignée vers une autre place, ou utilisez ses boutons **Monter** et **Descendre**, qui fonctionnent aussi au clavier. Après un déplacement, la sélection reste sur l’état que vous avez déplacé.

## Modifier ou supprimer un état

Choisissez **Éditer** sur un état pour le renommer, ou pour changer son icône ou sa couleur, puis **Enregistrer les modifications**. **Annuler**, ou la touche Échap, le laisse tel qu’il était. L’état garde sa place dans la liste.

Choisissez **Supprimer** sur un état, puis confirmez. La suppression est définitive, et les états qui suivent remontent pour combler le vide. Si vous supprimez les six, ils ne sont pas rétablis.

## Depuis l’API ou un assistant

Tout ce que permet cet écran peut aussi se faire par la [référence de l’API](/docs/api) et par un assistant connecté, comme l’explique le [guide MCP](/docs/mcp).
