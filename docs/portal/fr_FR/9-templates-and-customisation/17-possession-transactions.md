---
id: customise.possession-transactions
title: Enregistrer ce qui a changé de mains
description: Enregistrez chaque fois que de l’argent ou la propriété d’un bien a changé de mains, et voyez comment son acquisition s’en déduit.
slug: enregistrer-ce-qui-a-change-de-mains
section: modeles-et-personnalisation
last_updated: 2026-11-20
---

# Enregistrer ce qui a changé de mains

Une transaction est un moment où de l’argent ou la propriété a changé de mains pour l’un de vos @doc(customise.possessions, "biens") : le jour où vous l’avez acheté, les frais d’expédition que vous avez payés, l’héritage qui vous l’a apporté, la vente qui vous l’a retiré.

Monica Geller a acheté un robot pâtissier 299 $ plus 24 $ de taxe, a payé 15 $ pour le faire expédier, puis a réglé plus tard 40 $ de frais de réparation. Une fois ces montants enregistrés sous forme de transactions, la page du bien lui dit quand elle l’a eu, ce qu’il lui a coûté, et ce qu’il lui a coûté depuis.

Ouvrez un bien et choisissez **Transactions** dans la liste de ses sections. Le nombre à côté indique combien il en contient.

## Pourquoi c’est utile

Le premier achat, échange, don reçu ou héritage est l’**acquisition** du bien. Le haut de la section la relit :

- **Acquisition** : le jour, ainsi que comment et de qui.
- **Prix d’acquisition** : le total de cette transaction, dans sa devise.
- **Coûts depuis** : les frais, taxes, expéditions et autres dépenses à partir de ce jour, moins les remboursements éventuels.

Rien n’est recopié sur le bien lui-même : corriger la transaction corrige donc ces trois informations. La **Vue d’ensemble** du bien lit ses lignes **Acquisition** et **De la part de** dans la même transaction.

Les montants ne sont jamais convertis. Les coûts dans une autre devise que celle de l’acquisition sont laissés de côté dans **Coûts depuis**, et la ligne en dessous indique combien l’ont été.

## Enregistrer une transaction

::::steps
:::step title="Ouvrir le formulaire"
Dans **Transactions**, choisissez **Ajouter une transaction**.

::screenshot{label="La page Transactions de la bague de fiançailles, avec le bouton Ajouter une transaction et l’achat chez Tiffany dans la liste" src="1-possessions.transactions.index.webp"}
:::

:::step title="Dire ce qui s’est passé"
Choisissez un **Type**. Achat, vente, échange, don reçu, don fait et héritage changent la personne qui possède le bien ; remboursement, frais, taxe, expédition et autre ne font que déplacer de l’argent. Le champ suivant prend un nom correspondant, par exemple **Vendeur** pour un achat.
:::

:::step title="Saisir les montants"
Remplissez le **Montant**, la **Taxe**, les **Frais** et l’**Expédition** que vous connaissez, et choisissez la **Devise** dans laquelle ils sont exprimés. La ligne en dessous les additionne pendant la saisie. Ne remplissez **Total** que si le total réel diffère de cette somme.
:::

:::step title="L’enregistrer"
Ajoutez si vous le souhaitez une date, un numéro de référence, un lien où vérifier l’information ou une note, puis choisissez **Ajouter la transaction**.
:::
::::

Seul le type est obligatoire, ainsi qu’une devise dès que vous saisissez un montant. Un héritage dont vous vous souvenez sans date ni prix mérite tout de même d’être enregistré : il affiche **Date inconnue** et compte comme le plus ancien.

## Lire la liste

La liste affiche la transaction la plus récente en premier. **Changements de propriétaire** montre les achats, ventes, dons, échanges et héritages ; **Toutes les transactions** ajoute les frais, taxes, expéditions et remboursements. Chaque transaction donne son total et la façon dont il a été obtenu, ses quatre montants, sa note, sa référence et son lien, ainsi que le moment où elle a été ajoutée et modifiée pour la dernière fois. L’acquisition porte une mention **Acquisition**.

## Garder la facture ou le reçu

Choisissez un fichier sous **Facture ou reçu** pendant que vous ajoutez une transaction, ou sous **Attacher une facture ou un reçu** sur une transaction déjà enregistrée, puis choisissez **Attacher**. Chaque document affiche son nom, sa nature et sa taille, et s’ouvre quand vous le choisissez. Un document compte dans le stockage de votre compte.

Pour en retirer un, choisissez **Retirer** à côté puis confirmez. Supprimer une transaction supprime ses documents avec elle.

## En corriger ou en supprimer une

Choisissez **Éditer** sur une transaction pour l’ouvrir dans le formulaire, changez ce qu’il faut, puis choisissez **Enregistrer les modifications**.

:::warning
La suppression d’une transaction est définitive. Quand il s’agit de l’acquisition, l’achat, l’échange, le don reçu ou l’héritage le plus ancien qui suit prend sa place, et l’avertissement le nomme avant que vous confirmiez.
:::

Choisissez **Supprimer**, lisez l’avertissement, puis choisissez de nouveau **Supprimer**, ou **La garder** pour la laisser telle qu’elle était. Supprimer un bien supprime ses transactions avec lui. Un @doc(customise.possession-provenance, "événement de provenance") lié à une transaction supprimée est conservé, sans le lien.

## Les biens enregistrés avant les transactions

Un bien enregistré auparavant comme acheté, reçu en don, hérité ou fabriqué contient désormais une transaction qui le dit, à la date qu’il portait, avec le nom de la personne dont il vient. Elle n’a aucun montant, puisqu’aucun n’avait été enregistré : modifiez-la pour ajouter le prix.

## Depuis l’API ou un assistant

Les transactions peuvent aussi être listées, enregistrées, modifiées et supprimées, et leurs documents attachés et retirés, par la [référence de l’API](/docs/api) et par un assistant connecté, comme l’explique le [guide MCP](/docs/mcp).
