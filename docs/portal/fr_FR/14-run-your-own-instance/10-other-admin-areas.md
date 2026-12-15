---
id: admin.other-areas
title: Autres zones de l’espace d’administration
description: Découvrez à quoi servent les zones d’assistance, de rapports des agents, d’avis sur les nouveautés et de facturation, ce qui active chacune, et ce que vous pouvez y faire.
slug: autres-zones-de-l-espace-d-administration
section: heberger-votre-propre-instance
last_updated: 2026-12-06
---

# Autres zones de l’espace d’administration

Quatre zones de l’espace d’administration ne comptent que sur certaines instances. Pour chacune, cette page dit à quoi elle sert, ce qui l’active et ce que vous pouvez y faire.

*Pour les administrateurs d’une instance.*

@doc(admin.overview) présente l’espace d’administration dans son ensemble. Chaque modification que vous faites dans les zones ci-dessous est écrite dans le **Journal des administrateurs**.

## Demandes d’assistance

**Pour :** lire et traiter ce que les gens envoient depuis **Aide et assistance**, dans le menu sous leur photo. Utile sur toute instance où l’administrateur n’est pas la seule personne à l’utiliser.

**Activée par :** `MONICA_SUPPORT_ENABLED=true` dans l’environnement. Elle est désactivée par défaut et ne peut pas être modifiée depuis **Paramètres de l’instance**. Tant qu’elle est désactivée, cette zone et tous les écrans d’assistance sont absents, et les demandes déjà écrites sont conservées. Les gens ne voient cette entrée que si l’instance compte au moins un administrateur actif, afin qu’une demande n’attende jamais personne.

**Ce que vous pouvez faire :**

- **Lire la file.** Les vues sont **À traiter**, **En attente de l’utilisateur**, **Résolue** et **Tous**. Les nouvelles demandes, et les réponses des personnes que vous attendiez, arrivent dans **À traiter**. Vous pouvez rechercher, et filtrer par **Catégorie**, **GitHub** et **Ancienneté**.
- **Répondre.** Ouvrez une demande et écrivez sous **Répondre**. La réponse est envoyée par e-mail à la personne et affichée dans ses demandes, signée de votre nom. **Puis passez-la à** choisit le statut que prend la demande quand vous choisissez **Envoyer la réponse**.
- **Laisser une note interne.** Choisissez **Note interne**, écrivez, puis **Ajouter une note**. Seuls les administrateurs la voient, et la personne n’est jamais informée qu’elle existe.
- **Modifier le statut.** Choisissez-en un sous **Statut** et choisissez **Déplacer**. **Historique des statuts** conserve qui l’a changé et quand.
- **Lier une issue GitHub.** Sous **Issues GitHub liées**, écrivez l’issue sous la forme `owner/repository#number` ou collez son adresse, puis choisissez **Lien**. Aucun compte ni jeton GitHub n’est nécessaire : Monica enregistre la référence et ne contacte jamais GitHub. La personne voit les issues liées sur sa demande. **Dissocier** en retire une.
- **Lire les pièces jointes.** Les fichiers envoyés par la personne apparaissent sous son message, et vous pouvez les télécharger. Une réponse ne peut pas contenir de fichier.

**À propos de cette demande** montre le compte, son accès, sa langue, la version de Monica, ce que le compte contient et quand il s’est inscrit, avec **Ouvrir ce compte**.

## Rapports des agents

**Pour :** lire les problèmes qu’un assistant IA a rencontrés en travaillant dans le compte de quelqu’un. Quand un outil de Monica échoue, est absent ou est mal décrit, l’assistant peut envoyer un rapport avec l’outil `submit-feedback`.

**Activée par :** rien. La zone est toujours là, et reste vide tant qu’un assistant n’envoie pas de rapport. Les rapports restent sur votre instance et ne sont envoyés nulle part ailleurs : la zone est donc utile partout où les gens connectent un assistant.

**Ce que contient un rapport :** un type (**Bogue**, **Outil manquant**, **Description peu claire** ou **Amélioration**), une gravité (**Bloque la tâche**, **Demande un contournement** ou **Mineure**), **Ce que la personne a demandé** (reformulé par l’assistant, sans noms ni détails issus du coffre), **Ce que l’agent a essayé**, **Ce qui n’a pas marché** et une **Correction proposée** que personne n’a vérifiée. La personne pour qui l’assistant travaillait voit une ligne à ce sujet dans son propre historique.

**Ce que vous pouvez faire :** filtrer par statut, **Type** et **Gravité**. Un rapport **Nouveau** peut passer par **Accepter** ou **Écarter**, un rapport accepté par **Marquer comme corrigé** ou **Écarter**, et un rapport corrigé ou écarté par **Rouvrir**. **Ajouter une note** laisse une note aux autres administrateurs. **Copier en Markdown** copie tout le rapport, par exemple pour le coller dans une issue.

## Avis sur les nouveautés

**Pour :** lire les commentaires et les votes que les gens laissent sur Nouveautés, la liste des changements apportés à Monica.

**Activée par :** `MONICA_CHANGELOG_ENABLED=true`, désactivé par défaut, ou le même paramètre sous **Nouveautés** dans **Paramètres de l’instance** (voir @doc(admin.configuration)). Tant qu’il est désactivé, Nouveautés, son lien et cette zone sont absents. Les commentaires et les votes sont conservés. Ils restent sur votre instance : l’activer n’a donc de sens que si vous voulez entendre les personnes qui l’utilisent.

**Ce que vous pouvez faire :**

- **Examiner.** Les nouveaux commentaires attendent sous **À examiner** jusqu’à ce que vous choisissiez **Marquer comme examiné**. Les autres vues sont **Privé**, **Masqué** et **Tous les commentaires**.
- **Répondre.** Une réponse à un commentaire public s’affiche sous lui pour tout le monde, signée de votre nom et accompagnée d’un badge **Administrateur**. Une réponse à un commentaire privé est envoyée par e-mail à son auteur, et personne d’autre ne la voit. Répondre marque aussi le commentaire comme examiné.
- **Masquer.** **Masquer de Nouveautés** retire un commentaire public de la page pour tout le monde sauf son auteur. **Afficher de nouveau** le remet. Masquer un commentaire le marque aussi comme examiné. Un commentaire privé ne peut pas être masqué, puisque personne d’autre ne le voit.
- **Lire les votes.** **Votes** liste les changements publiés au cours des 30 derniers jours, avec le nombre de personnes qui aiment ou n’aiment pas chacun d’eux.

## Facturation

**Pour :** vérifier qu’une instance qui vend l’accès peut encaisser un paiement par Stripe. Cela n’a de sens que sur monicahq.com, et sur aucune instance auto-hébergée ordinaire.

**Activée par :** la zone est toujours affichée. Quand `MONICA_SELF_HOSTED` est vrai, ce que règle le fichier d’environnement d’exemple, l’écran dit seulement **Cette instance n’accepte aucun paiement, il n’y a donc rien à afficher sur Stripe.** Cette valeur est réglée dans l’environnement et est en lecture seule dans **Paramètres de l’instance**. Sans la variable, Monica se comporte comme une instance qui vend l’accès.

**Ce qu’elle montre autrement :**

- **Ce qui est en vente.** Chaque offre et son montant dans chaque devise, lus depuis Stripe. L’instance relit ce catalogue une fois par heure. **Relire le catalogue** le relit tout de suite : un prix modifié dans Stripe atteint ainsi tous les écrans de tarifs sans attendre.
- **Confirmations de Stripe.** Si Stripe détient un point d’accès activé pour cette instance, quelles confirmations il n’envoie pas, et combien sont arrivées au cours des 7 et 30 derniers jours.
- **Ce que rapporte la facturation.** Combien de comptes ont l’accès complet et par quel moyen, l’état des abonnements, des remboursements et des litiges des 30 derniers jours, et les paiements par mois.

**Vérifier à nouveau** relance toute la vérification.

## Pour aller plus loin

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
