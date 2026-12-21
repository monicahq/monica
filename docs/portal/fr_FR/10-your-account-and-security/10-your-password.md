---
id: security.password
title: Changer, définir ou supprimer votre mot de passe
description: Changez votre mot de passe quand vous le connaissez, définissez-en un si votre compte n’en a pas, ou supprimez-le et appuyez-vous sur d’autres façons de vous connecter.
slug: changer-definir-ou-supprimer-votre-mot-de-passe
section: votre-compte-et-securite
last_updated: 2026-12-20
---

# Changer, définir ou supprimer votre mot de passe

Ouvrez vos paramètres et choisissez **Sécurité et accès**. Sous **Connexion**, ouvrez **Mot de passe**. L’écran montre ce qui s’applique à votre compte : un formulaire pour le changer, un formulaire pour en définir un, ou un moyen de le supprimer. Chaque changement demande d’abord de confirmer que c’est bien vous, avec votre mot de passe, une clé d’accès ou un lien que Monica vous envoie par e-mail, puis Monica vous laisse tranquille pendant trois heures par défaut.

Choisissez un mot de passe que vous n’utilisez nulle part ailleurs. Un mot de passe long vaut mieux qu’un mot de passe compliqué.

## Changer votre mot de passe

::::steps
:::step title="Saisir l’actuel"
Saisissez-le dans **Mot de passe actuel**.

::screenshot{label="La section Mot de passe des paramètres de sécurité, avec les champs du mot de passe actuel, du nouveau mot de passe et de sa confirmation, et un bouton Sauvegarder" src="1-settings.security.index.webp"}
:::

:::step title="Saisir le nouveau"
Saisissez-le dans **Nouveau mot de passe** et de nouveau dans **Confirmez le nouveau mot de passe**. Il doit comporter au moins 12 caractères, avec des majuscules et des minuscules, un chiffre et un symbole, et ne doit pas être un mot de passe connu à la suite d’une fuite de données.
:::

:::step title="Enregistrer"
Choisissez **Sauvegarder**.
:::
::::

Monica affiche **Votre mot de passe est changé.** Vous restez connecté, et le nouveau mot de passe est celui que vous saisirez la prochaine fois. Monica vous envoie un e-mail dont l’objet est **Votre mot de passe Monica a été changé**. **Dernière modification** sous le formulaire indique quand vous l’avez changé pour la dernière fois.

Changer votre mot de passe vous déconnecte de tous les autres navigateurs où vous étiez connecté. Les applications connectées et les clés API continuent de fonctionner.

Si vous avez oublié le mot de passe actuel, suivez plutôt @doc(signin.forgot-password).

## Définir un mot de passe

Un compte créé avec un service externe ou une clé d’accès n’a pas de mot de passe. La ligne **Mot de passe** indique alors **Non défini**, et une fois ouverte, **Ce compte n’a pas de mot de passe.** Pour en ajouter un, saisissez-le dans **Nouveau mot de passe** et **Confirmez le nouveau mot de passe**, en suivant les mêmes règles, et choisissez **Définir un mot de passe**.

Monica affiche **Votre mot de passe est défini.** et vous envoie un e-mail dont l’objet est **Un mot de passe a été défini sur votre compte Monica**.

## Supprimer votre mot de passe

Un mot de passe est la seule chose que l’on puisse vous voler par hameçonnage. Si vous vous connectez avec une clé d’accès, ou avec un service externe, vous pouvez vous en passer.

::::steps
:::step title="Commencer"
Choisissez **Supprimer le mot de passe**.
:::

:::step title="Confirmer"
Lisez l’avertissement, puis choisissez de nouveau **Supprimer le mot de passe**. Pour arrêter, choisissez **Garder mon mot de passe**.
:::
::::

Monica affiche **Votre mot de passe est supprimé.** et vous envoie un e-mail dont l’objet est **Votre mot de passe Monica a été supprimé**. Vos clés d’accès, un service connecté et un lien envoyé à votre adresse e-mail vous connectent toujours. Vous pouvez de nouveau définir un mot de passe à tout moment.

L’option n’apparaît que lorsque votre compte a une autre façon d’entrer. Sinon, Monica refuse, par exemple : **Ajoutez d’abord une clé d’accès. Supprimer votre mot de passe sans en avoir une ne laisserait qu’un lien envoyé par e-mail.**
