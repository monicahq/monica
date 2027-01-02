---
id: import.vcard
title: Importer un fichier vCard
description: Importez les contacts d’un fichier .vcf dans un coffre, voyez d’abord ce que contient le fichier, et choisissez ce qui arrive aux personnes que le coffre contient déjà.
slug: importer-un-fichier-vcard
section: partage-export-et-synchronisation
last_updated: 2026-12-20
---

# Importer un fichier vCard

Un fichier vCard, qui se termine par `.vcf`, est ce qu’exporte un téléphone, un fournisseur de messagerie ou une autre application de contacts. Il contient un contact ou plusieurs. Monica le lit, montre ce qu’il contient, et ajoute les contacts à un coffre une fois que vous avez confirmé.

Vous pouvez lancer l’import à deux endroits :

- **Depuis la page Personnes d’un coffre.** Les contacts vont dans ce coffre, et rien ne vous demande où.
- **Depuis l’écran Importer de vos paramètres.** Vous choisissez le coffre, ou vous en nommez un nouveau, une fois le fichier lu.

## Avant de commencer

- **Un moyen de confirmer que c’est vous.** Quand vous choisissez **Lire ce fichier**, Monica vous demande de confirmer que c’est vous, avec votre mot de passe, une clé d’accès ou un lien envoyé à votre adresse e-mail.
- **Un coffre pour les contacts, ou la place pour un nouveau.** La formule gratuite limite le nombre de contacts et de coffres d’un compte, comme le liste @doc(reference.limits). Si le fichier dépasse une limite, Monica refuse de commencer et dit laquelle.

## Importer le fichier dans un coffre

::::steps
:::step title="Ouvrir l’import depuis le coffre"
Ouvrez le coffre, puis **Personnes**. Dans le menu à côté de **Ajouter quelqu’un**, choisissez **Importer un fichier vCard**. L’écran nomme le coffre où iront les contacts.
:::

:::step title="Choisir le fichier"
Choisissez votre fichier `.vcf`, puis **Lire ce fichier**. Rien n’est encore écrit. Monica indique combien de contacts contient le fichier et combien d’e-mails, de numéros de téléphone, d’adresses et de photos ils portent.
:::

:::step title="Démarrer l’import"
Le coffre est affiché et ne peut pas être changé. Choisissez **Démarrer l’import**. Quand il se termine, vous recevez un e-mail et l’écran indique combien de contacts sont arrivés et quelles fiches ont été laissées de côté.
:::
::::

Cette voie ne prend qu’un fichier vCard. Un export de Monica envoyé depuis un coffre est refusé une fois lu, et la raison vous renvoie à l’écran Importer de vos paramètres.

## Importer le fichier depuis les paramètres

::::steps
:::step title="Ouvrir l’écran d’import"
Ouvrez **Paramètres**, puis **Importer**. L’écran liste chaque type de fichier accepté : un export de Monica 4 et un export de Monica, tous deux en `.json`, et un fichier vCard, en `.vcf`.
:::

:::step title="Choisir le fichier"
Choisissez votre fichier `.vcf`, puis **Lire ce fichier**. Rien n’est encore écrit, et Monica liste ce que contient le fichier.
:::

:::step title="Choisir le coffre"
Choisissez un coffre existant, ou nommez-en un nouveau. Un fichier vCard ne demande jamais quel contact est vous, puisqu’il ne nomme personne.
:::

:::step title="Démarrer l’import"
Choisissez **Démarrer l’import**. Quand il se termine, vous recevez un e-mail et l’écran indique combien de contacts sont arrivés et quelles fiches ont été laissées de côté.
:::
::::

## Quand des personnes sont déjà dans le coffre

Chaque contact importé se souvient de l’identifiant de la fiche dont il vient. Quand le coffre contient déjà des contacts créés à partir de fiches de ce fichier, Monica dit combien et pose une seule question pour eux tous :

- **Les laisser de côté.** C’est le choix déjà sélectionné.
- **Les ajouter de nouveau comme nouveaux contacts.** Chaque paire apparaît alors sur l’écran des doublons, où vous pouvez les fusionner.

Un import ajoute seulement des contacts. Il ne modifie jamais un contact que le coffre contient déjà, ne fusionne jamais avec lui et ne le remplace jamais.

## Ce qui est importé

Tous les noms, adresses e-mail, numéros de téléphone, adresses postales, anniversaires et photos intégrées sont importés. Ce pour quoi le modèle de contact n’a pas de champ reste sur la fiche du contact, et le rapport le compte. Une photo donnée sous forme d’adresse web n’est pas téléchargée, et le rapport la compte comme non importée.

Certaines fiches sont laissées de côté, et le rapport liste chacune avec sa position dans le fichier et le nom qu’elle portait :

- une fiche endommagée ou tronquée ;
- une fiche sans nom, organisation, surnom, adresse e-mail ni numéro de téléphone ;
- une fiche de groupe, qui liste d’autres fiches comme membres.

Chaque fiche du fichier est soit importée, soit listée : aucune ne disparaît en silence.

## Annuler un import

Pendant que l’import écrit, choisissez **Arrêter l’import**, puis **L’arrêter et l’annuler**, pour supprimer tout ce qu’il a écrit. Votre compte est laissé comme il était avant le début.

## Pour aller plus loin

- @doc(export.vcard) pour sortir un contact sous forme de fichier.
- @doc(import.monica-classic) pour passer de Monica classic.
