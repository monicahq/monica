---
id: admin.accounts
title: Gérer les comptes
description: Retrouvez un compte depuis l’espace d’administration, modifiez sa limite de stockage ou son accès à vie, empêchez son titulaire de se connecter, activez un indicateur pour lui, ou supprimez-le définitivement.
slug: gerer-les-comptes
section: heberger-votre-propre-instance
last_updated: 2026-12-05
---

# Gérer les comptes

Depuis l’espace d’administration, vous pouvez retrouver n’importe quel compte de votre instance et agir dessus. Cette page passe en revue tout ce que vous pouvez faire, et ce que cela change pour la personne à qui appartient le compte.

*Pour les administrateurs d’une instance.*

Vous voyez ce qu’est un compte, jamais ce que contiennent ses coffres. @doc(admin.overview) explique cette frontière. Tout ce que vous faites ici est écrit dans le journal des administrateurs, à votre nom.

## Retrouver un compte

Dans l’espace d’administration, choisissez **Comptes**. La liste montre tous les comptes, du plus récent au plus ancien, 20 par page par défaut. Chaque ligne donne le nom et l’adresse de la personne, le jour de son arrivée, et « désactivé » ou « supprimé » quand c’est le cas.

Saisissez une partie d’une adresse ou d’un nom dans **Adresse ou nom**, puis choisissez **Rechercher**. Vous pouvez affiner encore la liste :

- **État** : les comptes qui peuvent se connecter, les comptes désactivés, ceux dont la personne a été supprimée, ou ceux où il n’y a personne.
- **Inscription** : les 7 derniers jours, les 30 derniers jours ou les 12 derniers mois.
- **Indicateur** : les comptes pour lesquels un indicateur donné est activé.
- **Accès** : la façon dont le compte dispose du produit complet. Ce filtre est absent d’une instance auto-hébergée, qui ne facture personne.

**Vider** ramène la liste complète. Choisissez un nom pour ouvrir le compte.

## Lire la page d’un compte

**Le compte** montre quand il a été créé, combien de coffres et de contacts il contient, et où il fonctionne. **La personne** montre son nom, son adresse et si elle est confirmée, comment elle se connecte, si l’authentification à deux facteurs est activée, et quand elle s’est connectée pour la dernière fois.

Sur une instance qui facture les gens, un panneau **Facturation** ajoute ce que le compte paie. Une instance auto-hébergée ne l’affiche pas.

:::note
Une instance n’est considérée comme auto-hébergée que si `MONICA_SELF_HOSTED` est activé, et il est désactivé par défaut. Tant que vous ne l’activez pas, votre instance mesure le stockage et affiche les écrans de facturation. Voir @doc(hosting.configuration).
:::

Quand le compte est le vôtre, un avis le signale. Vous pouvez modifier votre propre limite de stockage et votre accès à vie, mais vous ne pouvez pas vous désactiver ni vous supprimer depuis ici.

## Modifier la limite de stockage

Sous **Limites et accès**, la ligne **Stockage** montre ce que le compte contient, et sa limite s’il en a une.

::::steps
:::step title="Ouvrir le formulaire"
Choisissez **Modifier la limite**.
:::

:::step title="Saisir la limite"
Saisissez la nouvelle limite dans **Limite en octets**. Laissez vide pour n’avoir aucune limite.
:::

:::step title="Enregistrer"
Choisissez **Enregistrer la limite**.
:::
::::

Une limite inférieure à ce que le compte contient déjà ne supprime rien. Elle refuse le prochain envoi tant que le compte n’est pas repassé sous la limite. @doc(reference.limits) liste les limites avec lesquelles un compte démarre.

Sur une instance auto-hébergée, aucun compte n’est mesuré. La ligne indique « sans limite », et même si le bouton est là, un chiffre que vous enregistrez n’est pas appliqué.

## Accorder ou retirer l’accès à vie

L’accès à vie donne à un compte le produit complet, sans paiement ni facture, comme si l’achat unique avait été fait.

Dans la ligne **Accès à vie**, choisissez **Accorder l’accès à vie**, puis **L’accorder**. Il prend effet immédiatement.

Pour le reprendre, choisissez **Retirer l’accès à vie**, puis **Le retirer**. Le compte revient à la formule gratuite. Si l’accès avait été acheté, la commande reste au registre, marquée comme remboursée. Rien n’est supprimé.

Sur une instance auto-hébergée, les limites de la formule gratuite ne s’appliquent à personne : les boutons sont là, mais accorder l’accès ne change rien pour la personne.

## Désactiver un compte

Désactiver empêche une personne d’utiliser Monica sans rien supprimer. Utilisez cette option quand vous devez fermer la porte à quelqu’un et que vous voudrez peut-être le laisser revenir.

:::warning
Désactiver ferme la porte à la personne immédiatement, sur tous ses appareils et par toutes ses clés. Rien n’est supprimé, et vous pouvez annuler à tout moment.
:::

Sous **Désactiver ce compte**, choisissez **Désactiver le compte**, puis **Désactiver cette personne**. À partir de ce moment :

- Elle ne peut plus se connecter, que ce soit avec un mot de passe, un lien envoyé par e-mail, une clé d’accès ou un fournisseur comme Google.
- Une session qu’elle a ouverte s’arrête à son prochain clic, et la renvoie vers la page de connexion.
- Ses @doc(security.api-keys, "clés API") sont refusées. Cela inclut les appareils qui synchronisent les contacts par CardDAV, puisqu’ils utilisent une clé API.
- Ses @doc(security.assistants, "assistants connectés") et @doc(security.mobile-app, "l’application mobile") sont refusés.

Ses coffres, ses contacts, ses clés API et ses connexions restent tous où ils sont. Aucun n’est révoqué.

Pour annuler, ouvrez le compte, choisissez **Réactiver le compte**, puis **Réactiver cette personne**. Elle peut de nouveau se connecter, et ses clés et ses connexions fonctionnent comme avant.

## Activer un indicateur pour un seul compte

La section **Indicateurs de fonctionnalité** de la page d’un compte liste chaque indicateur avec **Activer** ou **Désactiver**. Un indicateur modifié ici ne s’applique qu’à ce compte, jusqu’à ce que quelqu’un l’active pour tous les comptes. @doc(admin.flags) explique à quoi servent les indicateurs.

## Supprimer un compte

Supprimer retire le compte et tout ce qu’il contient : chaque coffre, chaque contact, chaque fichier qu’il a stocké, chaque clé API et chaque session. Sur une instance qui facture les gens, un abonnement en cours est d’abord arrêté, et les jours déjà payés ne sont pas remboursés.

Vous pouvez supprimer n’importe quel compte sauf le vôtre. Pour supprimer le vôtre, voir @doc(account.delete).

:::warning
Supprimer un compte est irréversible. Rien ne peut être récupéré ensuite, ni par vous ni par la personne. Si vous avez seulement besoin de fermer la porte à quelqu’un, désactivez plutôt le compte.
:::

::::steps
:::step title="Ouvrir la confirmation"
Au bas de la page du compte, sous **Supprimer ce compte**, choisissez **Supprimer le compte**.
:::

:::step title="Saisir l’adresse"
Dans **Adresse e-mail**, saisissez l’adresse du compte exactement comme la boîte de dialogue l’affiche, par exemple `rachel.green@fortunata.example`. Les majuscules n’ont pas d’importance. Quand personne ne se trouve sur le compte, la boîte de dialogue demande à la place le **Numéro de compte**.
:::

:::step title="Confirmer"
Choisissez **Supprimer le compte**. Vous revenez à la liste, avec le message « Le compte est supprimé. »
:::
::::

Le journal des administrateurs conserve le numéro du compte et rien d’autre sur la personne à qui il appartenait. Si quelque chose se passe mal, par exemple si Stripe est injoignable pour arrêter l’abonnement, rien n’est supprimé et la boîte de dialogue vous invite à réessayer.
