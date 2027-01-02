---
id: signin.forgot-password
title: Choisir un nouveau mot de passe quand vous avez oublié l’ancien
description: Demandez un lien par e-mail qui vous permet de choisir un nouveau mot de passe, et découvrez combien de temps le lien dure et ce que fait ensuite Monica.
slug: choisir-un-nouveau-mot-de-passe-quand-vous-avez-oublie-l-ancien
section: votre-compte-et-securite
last_updated: 2026-12-20
---

# Choisir un nouveau mot de passe quand vous avez oublié l’ancien

Demandez un lien par e-mail à Monica, et servez-vous-en pour choisir un nouveau mot de passe.

Si vous voulez seulement entrer, un lien qui vous connecte est plus rapide : consultez @doc(signin.magic-link).

::::steps
:::step title="Demander un lien"
Sur l’écran de connexion, choisissez **Mot de passe oublié ?** Saisissez votre **Adresse e-mail**, puis choisissez **Envoyez-moi un lien**.

::screenshot{label="Le formulaire Mot de passe oublié, avec un champ d’adresse e-mail et le bouton Envoyez-moi un lien" src="1-auth.password.new.webp"}
:::

:::step title="Ouvrir l’e-mail"
Monica indique qu’un lien est en route si l’adresse a un compte. Ouvrez l’e-mail dont l’objet est **Choisissez un nouveau mot de passe pour Monica**, et choisissez **Choisissez un nouveau mot de passe**. Le lien fonctionne pendant une heure.
:::

:::step title="Choisir le nouveau mot de passe"
Saisissez-le dans **Nouveau mot de passe** et de nouveau dans **Confirmer le mot de passe**. Il doit comporter au moins 12 caractères, avec des majuscules et des minuscules, un chiffre et un symbole, et ne doit pas être un mot de passe connu à la suite d’une fuite de données. Choisissez **Changer mon mot de passe**.
:::

:::step title="Se connecter"
Monica affiche **Votre mot de passe est changé. Vous pouvez vous connecter avec.** Connectez-vous avec le nouveau mot de passe.
:::
::::

Monica vous envoie ensuite un e-mail dont l’objet est **Votre mot de passe Monica a été changé**, pour que vous remarquiez si quelqu’un d’autre l’a fait.

## Ce qu’il faut savoir

- **Le message est le même pour tout le monde.** Monica confirme qu’un lien est en route que l’adresse ait un compte ou non, pour que personne ne puisse se servir de cet écran afin de savoir qui est inscrit.
- **Un lien par minute.** En redemandant tout de suite, rien de nouveau n’est envoyé. Attendez une minute.
- **Un ancien lien ne fonctionne plus.** Une fois l’heure écoulée ou le lien utilisé, Monica le refuse. Demandez-en un autre.
- **Vous êtes déconnecté ailleurs.** Changer votre mot de passe vous déconnecte de tous les autres navigateurs où vous étiez connecté. Les applications connectées et les clés API continuent de fonctionner.

Si aucun e-mail n’arrive, regardez dans votre dossier de courrier indésirable, puis redemandez.
