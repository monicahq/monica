---
id: contacts.change-template
title: Changer le modèle d’un contact
description: Faites passer quelqu’un sur un autre modèle, voyez d’avance ce qu’il advient de tout ce que vous avez écrit sur lui, et revenez en arrière si vous changez d’avis.
slug: changer-le-modele-d-un-contact
section: personnes
last_updated: 2026-11-25
---

# Changer le modèle d’un contact

La page de chaque contact est façonnée par un modèle. Le modèle décide des onglets, des sections et des champs que la page affiche. Vous pouvez faire passer quelqu’un sur un autre modèle à tout moment. Ce que vous avez écrit sur lui n’est jamais supprimé, et cette page explique exactement où va chaque élément.

Si vous n’avez pas encore rencontré les modèles, @doc(templates.introduction) explique ce qu’ils sont et pourquoi deux personnes peuvent avoir des pages différentes.

## Quand changer de modèle

Changez le modèle d’un contact quand sa page ne convient plus à la personne. Par exemple :

- Vous avez ajouté Rachel Green avec **Contact de base**. Elle travaille maintenant avec vous, et vous avez créé un modèle **Collègue** avec un onglet **Travail** pour son bureau, son équipe et son responsable. Passer Rachel sur **Collègue** lui donne cet onglet.
- Vous avez créé quelqu’un avec le mauvais modèle par erreur, et la page pose les mauvaises questions.
- Vous voulez supprimer un modèle, et Monica refuse tant que des personnes l’utilisent encore. Faites-les d’abord passer sur un autre modèle.

Pour déplacer beaucoup de personnes à la fois, par exemple tous ceux qui sont encore sur un ancien modèle, utilisez plutôt la page **Statistiques** de la liste des personnes, comme l’explique @doc(templates.change-many).

Vous n’avez pas besoin de changer de modèle pour corriger une seule réponse ou ajouter un champ à une seule personne. Modifiez plutôt la section, comme l’explique @doc(contacts.edit). Et vous n’en avez pas besoin non plus pour donner à quelqu’un une version plus récente du modèle qu’il utilise déjà : la page du contact vous la propose d’elle-même, comme l’explique @doc(templates.apply-new-version).

## Changer le modèle

Le modèle se choisit sur l’écran **Modifier le contact**, qui contient ce que le modèle ne décide pas à propos d’une personne : sa photo, son nom, et le modèle lui-même.

::::steps
:::step title="Ouvrir Modifier le contact"
Ouvrez la page de Rachel et choisissez **Modifier le contact**.
:::

:::step title="Ouvrir la liste des modèles"
Dans le panneau **Modèle**, ouvrez la liste sous **Modèle utilisé pour Rachel**. Elle montre tous les modèles que vous pouvez utiliser pour les contacts. Un modèle qui a plusieurs versions publiées les liste toutes, la plus récente marquée **Dernière**. Celle que Rachel utilise actuellement est cochée.
:::

:::step title="Choisir le modèle"
Choisissez **Collègue**. Monica ne change encore rien. Une boîte apparaît à la place, qui demande **Faire passer Rachel sur le modèle Collègue ?** et liste exactement ce qui arrivera à la page de Rachel.
:::

:::step title="Lire ce qui va se passer, puis confirmer"
Lisez les listes de la boîte, décrites plus bas. Quand elles vous conviennent, choisissez **Changer de modèle**. Pour tout laisser comme avant, choisissez **Annuler**.
:::
::::

Monica vous ramène à la page de Rachel, qui affiche maintenant les onglets et les sections de **Collègue**, et indique **Rachel utilise maintenant le modèle Collègue.**

Le panneau **Modèle** n’apparaît que s’il y a autre chose à choisir. Si vous n’avez qu’un seul modèle pour les contacts, avec une seule version publiée, il n’y a rien vers quoi passer, et le panneau n’est pas affiché.

## Ce que Monica vous dit avant que vous confirmiez

La boîte qui apparaît quand vous choisissez un modèle commence par **Aucune donnée ne sera perdue.** Puis elle liste, pour Rachel et ce modèle seulement :

- **Informations déplacées vers Réponses inutilisées.** Chaque champ est nommé, avec la section à laquelle il appartient, comme **Allergies** dans **Santé**. Ce sont les réponses pour lesquelles le nouveau modèle n’a pas de place.
- **Informations qui reviennent.** Des réponses mises de côté auparavant et pour lesquelles le nouveau modèle a de nouveau une place.
- **Rappels qui s’arrêtent**, et **rappels qui reprennent**.

Une liste n’apparaît que si elle contient quelque chose. Quand la boîte n’affiche aucune liste, rien n’est déplacé vers Réponses inutilisées.

Avant de choisir un modèle, la ligne **Changer de modèle aura des conséquences.** donne les mêmes règles en termes généraux. Choisissez **Lire la suite** pour la déplier.

## Ce qui arrive à chaque type d’information

Changer de modèle change la page, pas ce que vous avez écrit. Voici où va chaque chose.

### Les réponses qui ont une place dans le nouveau modèle

Une réponse passe dans le champ correspondant du nouveau modèle. Un champ correspond quand il pose la même question de la même façon : le même champ, du même type, comme une date pour une date. Monica cherche d’abord dans la même section, puis ailleurs dans le modèle.

L’anniversaire de Rachel, écrit sur **Contact de base**, apparaît dans le champ d’anniversaire de **Collègue** si ce modèle en a un. Son rappel continue de fonctionner, intact.

### Les réponses sans place dans le nouveau modèle

Une réponse sans champ correspondant va dans **Réponses inutilisées**. Elle n’est pas supprimée. Elle n’apparaît plus sur la page, parce que la page ne pose plus cette question, mais Monica la conserve.

Pour voir ces réponses, ouvrez le menu à côté de **Modifier le contact**, choisissez **Historique des versions**, puis **Réponses inutilisées**. L’écran, **Réponses à des questions qui ne sont plus posées**, liste chacune d’elles et la date à laquelle elle a cessé d’être utilisée.

Une réponse inutilisée revient d’elle-même dès que le contact utilise de nouveau un modèle avec un champ correspondant, que vous remettiez la personne sur l’ancien modèle ou que vous ajoutiez le champ au modèle.

Un fichier conservé dans un tel champ, comme une carte numérisée, est gardé avec sa réponse et revient avec elle.

### Rappels

Un rappel sur une date qui va dans **Réponses inutilisées** s’arrête, et dit pourquoi. Il n’envoie rien tant qu’il est arrêté. Il reprend quand la date revient.

Un rappel sur une date qui a une place dans le nouveau modèle continue de fonctionner.

### Ce qui ne change jamais

Certaines choses appartiennent à la personne, pas au modèle, et un changement de modèle n’y touche jamais :

- le nom, et la façon dont il se lit ;
- la photo ;
- les relations, les événements de vie et les groupes ;
- le coffre où se trouve la personne.

### L’historique des versions

Avant de changer quoi que ce soit, Monica garde une copie de la page de Rachel telle qu’elle était, dans son **Historique des versions**. L’historique montre quel modèle et quelle version elle utilisait, et de quand à quand.

## Revenir en arrière

Si le nouveau modèle était une erreur, vous avez deux façons de revenir.

- **Rechoisir l’ancien modèle.** Sur **Modifier le contact**, choisissez le modèle que Rachel utilisait avant. Les réponses qui étaient allées dans **Réponses inutilisées** retrouvent leurs champs, elles reviennent donc, et leurs rappels reprennent.
- **Revenir depuis l’historique des versions.** Ouvrez **Historique des versions** depuis le menu à côté de **Modifier le contact**, trouvez l’entrée du modèle qu’elle utilisait avant, et choisissez **Revenir**. Cela la remet exactement sur cette version.

Dans les deux cas, rien n’est perdu dans l’aller-retour.

Vous ne pouvez revenir qu’à une version encore publiée, d’un modèle encore activé. Quand ce n’est pas le cas, l’historique en donne la raison à côté de l’entrée.

## Par l’API ou un assistant

Des scripts et des assistants IA peuvent faire la même chose, avec les mêmes règles et les mêmes refus.

- La [référence de l’API](/docs/api) décrit comment prévisualiser un changement de modèle et comment l’effectuer, un contact à la fois.
- Un assistant connecté prévisualise le changement, vous dit ce qui va se passer, et demande avant de changer quoi que ce soit. Le [guide MCP](/docs/mcp) explique comment en connecter un, et @doc(security.assistants) comment le gérer.

## Ce que vous ne pouvez pas encore faire

- **Changer le modèle de quelque chose qui n’est pas une personne**, comme un animal. Seuls les contacts peuvent changer de modèle pour l’instant.
- **Changer beaucoup de personnes à la fois.** À l’écran, vous changez une personne à la fois.
- **Choisir un modèle désactivé.** Un modèle désactivé n’est pas proposé. Une personne qui l’utilise déjà le garde jusqu’à ce que vous la fassiez passer sur un autre.

## Pour aller plus loin

- @doc(templates.build-your-own, "Créez votre propre modèle") pour donner aux personnes la page qui leur convient.
- @doc(templates.versions) pour comprendre ce qu’est une version de modèle.
- @doc(reminders.how-they-work) pour voir comment les rappels suivent vos réponses.
