---
id: templates.apply-new-version
title: Faire passer un contact à une nouvelle version du modèle
description: Faites passer un contact à une version plus récente du modèle quand vous voulez que sa page affiche les nouvelles sections et les nouveaux champs.
slug: faire-passer-un-contact-a-une-nouvelle-version-du-modele
section: modeles-et-personnalisation
last_updated: 2026-12-20
---

# Faire passer un contact à une nouvelle version du modèle

Quand un modèle a une version plus récente, les contacts qui l’utilisent déjà restent où ils sont jusqu’à ce que vous les fassiez passer. Faites passer un contact quand vous voulez que sa page affiche les nouvelles sections et les nouveaux champs, et laissez-le tel quel sinon. @doc(templates.versions) explique pourquoi.

## Appliquer la nouvelle version

Quand une version plus récente du modèle d’un contact est publiée, sa page indique **La version 2 du modèle Amis est prête**, avec le numéro et le nom de votre modèle, ainsi que la note écrite lors de la publication.

::::steps
:::step title="Lire le bandeau"
Ouvrez la page du contact. Le bandeau explique que rien ne change tant que vous n’appliquez pas la nouvelle version, et que tout ce qui est déjà écrit reste.

::screenshot{label="La page de Rachel Green avec un bandeau indiquant que la version 2 du modèle Contact de base est prête, et un bouton Appliquer la version 2" src="1-contacts.show.webp"}
:::

:::step title="L’appliquer"
Choisissez **Appliquer la version 2**.
:::
::::

Monica dit **Rachel Green est désormais sur la version 2**, et que rien de ce qui était écrit n’a été touché. La page affiche maintenant les sections et les champs de la version 2.

Pour laisser un contact sur sa version, ne faites rien. Le bandeau reste tant que vous n’appliquez pas la nouvelle version.

Chaque contact passe individuellement depuis sa page. Pour faire passer d’un coup tous les contacts encore sur une version plus ancienne, utilisez **Passer à la v2…** dans les statistiques de la liste, comme l’explique @doc(templates.change-many).

## Ce qui arrive à ce que vous avez écrit

- **Avant le passage**, Monica prend un instantané du contact, pour que vous puissiez revenir en arrière.
- **Les réponses aux champs que la version 2 a toujours** restent exactement où elles sont.
- **Les réponses aux champs que la version 2 n’a plus** sont mises de côté, pas supprimées. Elles attendent sous **Réponses à des questions qui ne sont plus posées**, et reviennent d’elles-mêmes si une version ultérieure a de nouveau le champ. Les rappels construits à partir d’une telle date s’arrêtent, et reprennent quand le champ revient.

## Revenir à une version antérieure

::::steps
:::step title="Ouvrir l’historique des versions du contact"
Sur la page du contact, ouvrez le menu à côté de **Modifier le contact** et choisissez **Historique des versions**. Il liste chaque version que le contact a utilisée, marque celle qui est utilisée **En cours**, et indique combien de temps chacune a été utilisée.
:::

:::step title="Revenir"
Sur la version antérieure, choisissez **Revenir**. Monica demande **Revenir à la version 1 ?**, et explique que les réponses des champs que cette version n’a pas sont masquées, pas supprimées.
:::

:::step title="Confirmer"
Choisissez **Revenir** pour revenir en arrière, ou **Rester sur la version 2** pour garder la version actuelle.
:::
::::

Vous ne pouvez revenir qu’à une version publiée, de ce modèle ou d’un autre modèle que le contact a utilisé auparavant et qui est toujours activé. Le changement est consigné dans l’historique des versions, comme tout autre.

Sous l’historique, une ligne indique combien de valeurs écrites sous d’autres versions sont masquées, avec un lien vers **Réponses inutilisées**.

## Pour aller plus loin

- @doc(templates.change, "Modifier le modèle") à nouveau.
- @doc(contacts.edit, "Modifier ce que vous savez") sur le contact dans sa nouvelle version.
