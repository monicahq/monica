---
id: templates.change-many
title: Voir comment vos fiches utilisent les modèles, et en changer plusieurs à la fois
description: Comptez les personnes, animaux ou autres fiches d’un coffre par modèle et par version, voyez quels champs sont remplis, et déplacez de nombreuses fiches vers un autre modèle en une seule fois.
slug: voir-comment-vos-fiches-utilisent-les-modeles-et-en-changer-plusieurs-a-la-fois
section: modeles-et-personnalisation
last_updated: 2026-11-25
---

# Voir comment vos fiches utilisent les modèles, et en changer plusieurs à la fois

Chaque personne, animal ou autre fiche d’un coffre suit un modèle, et une version précise de celui-ci. Avec le temps, un coffre finit par avoir des fiches réparties sur plusieurs modèles et plusieurs versions. La page **Statistiques** vous montre cette répartition d’un coup d’œil, vous dit quels champs sont réellement remplis, et vous permet de déplacer de nombreuses fiches vers un autre modèle en une seule décision.

Si vous ne connaissez pas encore les modèles, @doc(templates.introduction) explique ce qu’ils sont, et @doc(templates.versions) explique pourquoi une fiche reste sur la version avec laquelle elle a été créée.

## Ouvrir les statistiques

Chaque liste de fiches a un bouton **Statistiques** à côté de son bouton d’ajout : **Ajouter quelqu’un** sur la liste des personnes, **Ajouter un animal** sur la liste des animaux, et ainsi de suite pour chaque type de fiche que vous avez créé. Sur un écran étroit, le bouton passe dans le menu en haut de la liste.

La page compte toutes les fiches de ce type dans le coffre où vous êtes. Une recherche, un filtre ou une page choisie dans la liste ne change pas les chiffres. La ligne sous le titre, par exemple **Coffre familial · Animaux non archivés**, vous rappelle ce qui est compté.

## Ce que montre la page

### Vue d’ensemble

Les chiffres du haut :

- **Le nombre de fiches**, par exemple **Animaux 18**. Les fiches archivées n’y figurent pas.
- **Modèles utilisés** : combien de modèles au moins l’une de ces fiches suit.
- **Sur d’anciennes versions** : combien de fiches suivent une autre version de leur modèle que celle qu’il publie aujourd’hui. Ce chiffre est masqué quand il vaut zéro.
- **Archivés**, par exemple **Animaux archivés 2**. Les fiches archivées sont comptées ici et nulle part ailleurs.

Pour les personnes, un chiffre **Contacts partiels** apparaît aussi. Les contacts partiels comptent dans le total, sont affichés à part, et sont exclus du taux de remplissage des champs, puisqu’ils ne sont pas encore remplis.

### Modèles

Une ligne par modèle de ce type :

- le nom du modèle, marqué **Par défaut** quand les nouvelles fiches de ce type partent de lui dans ce coffre, et **Inactif** quand il est désactivé mais encore suivi par certaines fiches ;
- combien de fiches le suivent, et leur part du total, par exemple **14 animaux · 78%** ;
- les versions sur lesquelles se trouvent ces fiches, par exemple **v3 · 11 fiches** et **v2 · 3 fiches**.

Choisissez une version pour ouvrir la liste filtrée sur ce modèle et cette version. Choisissez **Voir les 14 animaux** pour ouvrir la liste filtrée sur le seul modèle. La liste affiche les filtres en haut, par exemple **Modèle : Animal** et **Version : v2**. Retirez-en un en le choisissant, ou choisissez **Effacer les filtres**.

Un modèle que personne ne suit a tout de même sa ligne, avec **0**, pour que vous voyiez qu’il est proposé.

### Remplissage des champs

Choisissez un modèle, et éventuellement l’une de ses versions. Monica liste chaque champ de ce modèle, regroupé par section, avec le nombre de fiches qui le remplissent, par exemple **Numéro de puce : 5 sur 11 · 45%**.

- Le second nombre compte les fiches auxquelles le champ est proposé. Un champ ajouté dans la version 3 n’est proposé qu’aux fiches sur la version 3, et Monica indique **Disponible à partir de la v3** en dessous.
- Une fiche compte une seule fois par champ, même quand elle y contient plusieurs valeurs.
- Une valeur mise de côté par un changement de modèle antérieur n’est pas comptée.
- Choisissez **Remplissage le plus faible d’abord** pour voir en haut les champs que l’on néglige, ou **Ordre du formulaire** pour les lire comme le formulaire les présente.

Quand personne ne suit le modèle que vous avez choisi, Monica indique **Aucune fiche n’utilise encore ce modèle.**

## Déplacer de nombreuses fiches vers un autre modèle

Changer le modèle d’une seule personne est expliqué dans @doc(contacts.change-template). Quand de nombreuses fiches ont besoin du même changement, faites-le plutôt depuis les statistiques.

::::steps
:::step title="Choisir le modèle à quitter"
Sur la ligne **Modèles** du modèle que vos fiches quittent, par exemple **Cheval**, ouvrez le menu et choisissez **Changer de modèle…**. Le menu ne le propose que lorsque la ligne contient des fiches et qu’un autre modèle peut les accueillir.
:::

:::step title="Vérifier quelles fiches sont déplacées"
Monica montre le lot, par exemple **Cheval · 4 animaux · Coffre familial**. Il comprend toutes les fiches de ce modèle dans ce coffre qui ne sont pas archivées. Pour ne prendre que les fiches d’une version, choisissez cette version au-dessus du nombre. Choisissez **Voir ces 4 animaux** pour les voir dans la liste.
:::

:::step title="Choisir où elles vont"
Sous **Déplacer vers**, choisissez le modèle que les fiches doivent suivre. Tous les autres modèles activés et dotés d’une version publiée sont proposés. Les fiches vont vers la version qu’il publie aujourd’hui. Choisissez ensuite **Aperçu des changements**.
:::

:::step title="Lire l’aperçu"
Monica calcule ce que le déplacement ferait, sans rien changer pour l’instant, comme décrit ci-dessous. Choisissez **Retour** pour modifier votre choix.
:::

:::step title="Confirmer"
Choisissez **Déplacer 4 animaux**. Le nombre est celui des fiches que l’aperçu indique pouvoir être déplacées.
:::
::::

Monica affiche ensuite le résultat. Un gros lot prend un moment : la page montre l’avancement et se met à jour toute seule. Vous pouvez la quitter et revenir.

### Mettre à jour les fiches vers la version la plus récente de leur modèle

Quand certaines fiches d’un modèle sont sur une version plus ancienne, sa ligne propose **Mettre à jour vers la v3…**, qui nomme la version que le modèle publie aujourd’hui. Ce sont les trois mêmes étapes, avec la destination déjà réglée et seules les fiches sur des versions plus anciennes prises en compte. Même un coffre qui n’a qu’un seul modèle peut s’en servir.

### Ce que vous dit l’aperçu

L’aperçu nomme le déplacement, par exemple **Cheval → Animal v3**, indique combien de fiches peuvent être déplacées, et compte :

- **Fiches prêtes à être déplacées** ;
- **Fiches sans valeur de champ mise de côté ni restaurée** : leur page change simplement de forme ;
- **Fiches dont des valeurs de champs ont été mises de côté** : certaines de leurs valeurs n’ont aucun champ correspondant dans le nouveau modèle ;
- **Fiches dont les valeurs de champs ont été restaurées** : des valeurs mises de côté par un changement antérieur reviennent, parce que le nouveau modèle a de nouveau un champ pour elles ;
- **Rappels en pause** et **Rappels repris**.

Choisissez **Détail par champ** pour voir chaque champ touché et combien de fiches il concerne, par exemple **Nom de l’écurie · 2 animaux**.

**Mis de côté** signifie que Monica garde la valeur mais ne l’affiche plus, parce que la page ne la demande plus. Rien n’est supprimé. Une valeur mise de côté revient toute seule dès que la fiche suit de nouveau un modèle doté d’un champ correspondant. Pour une personne, vous pouvez lire ces valeurs sous **Réponses inutilisées**, comme l’explique @doc(contacts.change-template).

Si un autre changement de modèle déplace déjà certaines des fiches, l’aperçu les liste et indique combien restent dans ce lot. Ces fiches sont laissées de côté.

### Ce qui se passe pendant le déplacement

Chaque fiche est déplacée exactement comme un contact seul : Monica conserve d’abord son état actuel dans son historique de versions, puis déplace chaque valeur vers le champ correspondant, met de côté ce qui n’a pas de place, et met en pause les rappels de ce qu’elle a mis de côté. Vous pouvez revenir en arrière sur n’importe quelle fiche depuis son historique de versions.

Une fiche modifiée après l’aperçu, par exemple parce que quelqu’un l’a déplacée à la main, est ignorée plutôt que déplacée vers quelque chose que personne n’a prévisualisé. Il en va de même d’une fiche archivée ou supprimée entre-temps. Les autres sont tout de même déplacées.

### Le résultat

Le résultat indique combien de fiches ont été déplacées, ignorées ou ont échoué, par exemple **3 animaux déplacés · 1 ignoré**, et donne la raison pour chaque fiche qui n’a pas été déplacée, par exemple **Le modèle de cet animal a changé après l’aperçu.** Les statistiques ne comptent que les fiches réellement déplacées.

Choisissez **Voir les animaux concernés** pour ouvrir la liste qui ne montre que les fiches déplacées par ce changement, ou **Retour aux statistiques**. Le filtre apparaît au-dessus de la liste, et vous pouvez le retirer comme n’importe quel autre.

## Ce que vous ne pouvez pas faire

- Déplacer des fiches d’un coffre vers un autre, ou transformer une personne en animal. Un changement de modèle laisse la fiche là où elle est, sans changer son type.
- Choisir les fiches une par une. Un lot est un modèle, ou l’une de ses versions, dans un coffre. Un type de fiche peut contenir des milliers de fiches, et c’est la liste filtrée qui sert à choisir parmi elles.
- Déplacer des fiches vers une version plus ancienne d’un autre modèle. Un lot va toujours vers la version que le modèle publie aujourd’hui.
