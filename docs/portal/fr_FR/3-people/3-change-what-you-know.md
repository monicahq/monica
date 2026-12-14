---
id: contacts.edit
title: Modifier ce que vous savez de quelqu’un
description: Modifiez une section de la page d’un contact à la fois, ajoutez un second numéro de téléphone ou corrigez un nom, et découvrez comment les onglets sont organisés.
slug: modifier-ce-que-vous-savez-de-quelqu-un
section: personnes
last_updated: 2026-11-25
---

# Modifier ce que vous savez de quelqu’un

Remplissez une section de la page d’un contact, ajoutez un second numéro de téléphone ou corrigez un nom.

Imaginons que Chandler Bing ait un nouveau téléphone professionnel, et que vous vouliez le garder à côté de son mobile. Vous ouvrez sa page, vous modifiez une section et vous l’enregistrez.

## Comment la page d’un contact est organisée

La page d’un contact est divisée en onglets, affichés sous son nom :

- **Vue d’ensemble** est toujours en premier. Elle montre sa chronologie, sa famille proche et ses rappels.
- Les onglets du milieu viennent du modèle du contact. Avec **Contact de base**, le modèle que Monica vous donne pour commencer, ce sont **Général**, **Façons de se connecter** et **Informations**.
- **Relations** est toujours en dernier. Il liste la façon dont le contact est lié à d’autres personnes.

Chaque onglet de modèle contient des sections, comme **Coordonnées** ou **Adresses**, et chaque section contient des champs. Le nombre à côté d’un onglet compte les entrées qui y sont écrites. @doc(concepts.model) explique les modèles, et pourquoi deux contacts peuvent afficher des onglets différents.

## Modifier une section

Vous modifiez une section à la fois. L’enregistrement n’écrit que cette section, le reste de la page reste donc exactement comme il était.

::::steps
:::step title="Ouvrir l’onglet"
Sur la page de Chandler, choisissez **Façons de se connecter**.
:::

:::step title="Modifier la section"
Dans **Coordonnées**, choisissez **Éditer**. La section passe en mode édition et affiche **Modification** dans son coin.
:::

:::step title="Ajouter le second numéro de téléphone"
Sous **Téléphones**, choisissez **En ajouter un autre**. Choisissez **Travail** dans la liste à côté de la nouvelle ligne, puis saisissez le numéro.

::screenshot{label="La section Coordonnées de Chandler Bing en mode édition, avec son adresse e-mail, son numéro de mobile, un bouton En ajouter un autre sous chacun, et Enregistrer cette section" src="1-contacts.sections.edit.webp"}
:::

:::step title="Enregistrer la section"
Choisissez **Enregistrer cette section**.
:::
::::

Monica indique **Enregistré**, et **Coordonnées** liste maintenant les deux numéros. Pour quitter le mode édition sans enregistrer, choisissez **Annuler**.

## Listes de valeurs

Certains champs contiennent plusieurs valeurs, comme **E-mails** et **Téléphones**. Chaque valeur a sa propre ligne, et la plupart ont une étiquette qui dit à quoi elle sert, comme **Domicile**, **Travail** ou **Mobile**.

- Choisissez **En ajouter un autre** pour ajouter une ligne vide.
- Choisissez **Retirer** sur une ligne pour l’enlever. Monica indique **Celui-ci disparaîtra à l’enregistrement de la section**, et **La garder** rétablit la ligne si vous changez d’avis.

Un champ peut fixer ses propres limites, par exemple un nombre minimal ou maximal de lignes. Quand vous en dépassez une, Monica le dit et n’enregistre rien.

## Quand une section refuse de s’enregistrer

Monica garde ce que vous avez saisi et nomme le champ qui demande votre attention :

- **… doit être renseigné.** Le modèle marque ce champ comme obligatoire. Renseignez-le, ou choisissez **Annuler**.
- **Une autre fiche de ce coffre contient déjà ce ….** Le champ doit être unique dans le coffre, et un autre contact a déjà cette valeur. Vérifiez que vous modifiez la bonne personne, ou cherchez un doublon.

## Modifier le nom

Le nom ne fait partie d’aucune section, parce que chaque contact en a un, quel que soit son modèle.

::::steps
:::step title="Ouvrir Modifier le contact"
Sur la page du contact, choisissez **Modifier le contact**.
:::

:::step title="Corriger le nom"
Sous **Modifier le nom**, corrigez n’importe quelle partie : **Prénom**, **Nom**, **Surnom**, et le reste. **Se lit** décide si le prénom ou le nom de famille vient en premier.

::screenshot{label="Le panneau Modifier le nom de Modifier le contact pour Chandler Bing, avec son prénom, son nom et son surnom remplis" src="2-contacts.edit.webp"}
:::

:::step title="Enregistrer le nom"
Choisissez **Enregistrer le nom**.
:::
::::

Monica indique **Enregistré**, puis **Cette personne s’appelle désormais Chandler Bing**, avec le nouveau nom.

L’adresse de la page d’un contact est construite à partir de son nom, elle change donc avec lui. Un favori pointant vers l’ancienne adresse cesse de fonctionner. Ouvrez le contact depuis **Personnes** et ajoutez plutôt la nouvelle adresse à vos favoris.

## Réponses à des questions qui ne sont plus posées

Un modèle peut changer. Si un champ disparaît de la version du modèle qu’utilise un contact, ce que vous y aviez écrit n’est pas supprimé. Monica le masque, et le conserve.

Pour voir ces réponses, ouvrez le menu à côté de **Modifier le contact**, choisissez **Historique des versions**, puis **Réponses inutilisées**. L’écran, **Réponses à des questions qui ne sont plus posées**, liste chaque réponse masquée et la date à laquelle elle a cessé d’être utilisée. Remettez le champ dans le modèle, et les réponses reviennent d’elles-mêmes sur la page du contact. Faire passer quelqu’un sur un autre modèle met aussi des réponses de côté de la même façon, comme l’explique @doc(contacts.change-template).

## Quand une nouvelle version du modèle est prête

Quand le modèle qu’utilise un contact a une version plus récente, sa page affiche **La version 2 du modèle Contact de base est prête**, avec le numéro et le nom de votre propre modèle. Rien ne change sur la page tant que vous ne choisissez pas **Appliquer la version 2**. L’appliquer change les sections et les champs que le contact affiche, et tout ce qui est déjà écrit est conservé.

## Faire de quelqu’un un contact partiel

Un contact partiel convient à quelqu’un que vous n’avez besoin de connaître qu’à travers une autre personne, comme le conjoint d’un collègue ou l’enfant d’un ami. Pour faire d’un contact complet un contact partiel :

1. Ouvrez sa page et choisissez **Modifier le contact**.
2. Au-dessus de **Supprimer le contact**, choisissez **En faire un contact partiel**.
3. Lisez ce qui change, puis choisissez de nouveau **En faire un contact partiel**.

La personne alors :

- quitte les listes **Tout le monde** et **Favoris**, et apparaît sous **Contacts partiels** ;
- ne compte plus dans la formule gratuite de monicahq.com ;
- quitte les carnets d’adresses et le calendrier des anniversaires que vos téléphones synchronisent, jusqu’à ce qu’elle redevienne un contact complet ;
- conserve tout ce qui a été écrit sur elle, y compris ses relations, ses événements de vie et ses rappels, et reste trouvable par la recherche.

Quand personne n’est lié à elle, la confirmation précise que vous ne la retrouverez que sous **Contacts partiels** ou par la recherche.

Le contact qui vous représente est toujours un contact complet, le bouton reste donc indisponible pour lui. Pour refaire de quelqu’un un contact complet, utilisez le bandeau en haut de sa page. @doc(contacts.add) explique les contacts partiels.

## Pour aller plus loin

- @doc(contacts.photo, "Ajoutez une photo") au contact.
- @doc(contacts.list, "Retrouvez des personnes dans un coffre") quand votre liste s’allonge.
