---
id: export.vcard
title: Exporter un contact en vCard
description: Téléchargez un contact sous forme de fichier .vcf que n’importe quel carnet d’adresses peut importer, pour le remettre une seule fois.
slug: exporter-un-contact-en-vcard
section: partage-export-et-synchronisation
last_updated: 2026-12-20
---

# Exporter un contact en vCard

Une vCard est un petit fichier, qui se termine par `.vcf`, que n’importe quel carnet d’adresses sait lire : l’application de contacts d’un téléphone, un programme de messagerie ou une autre copie de Monica. Exportez-en une quand vous voulez remettre un contact une seule fois, ou garder une copie de quelqu’un avant de le supprimer.

## Exporter un contact

::::steps
:::step title="Ouvrir le contact"
Ouvrez la page de la personne que vous voulez exporter, comme Joey Tribbiani.
:::

:::step title="Exporter"
Ouvrez le menu à côté de **Modifier le contact** et choisissez **Exporter en vCard**. Votre navigateur télécharge un fichier qui porte le nom du contact, comme `joey-tribbiani.vcf`.

::screenshot{label="Le haut de la page de Joey Tribbiani, avec le bouton Modifier le contact et le bouton de menu à côté" src="1-contacts.show.webp"}
:::

:::step title="L’ouvrir ailleurs"
Ouvrez le fichier sur l’appareil ou dans le programme qui doit recevoir le contact. La plupart des carnets d’adresses l’importent aussitôt.
:::
::::

## Ce que contient le fichier

Le fichier contient ce qu’un carnet d’adresses comprend : le nom, le surnom, l’anniversaire et les autres dates annuelles, les adresses e-mail, les numéros de téléphone, les adresses postales, le site web, les catégories et la photo. Tout le reste de ce que vous avez écrit dans Monica, comme les notes, les relations et les événements de vie, reste dans Monica.

:::warning
Le fichier inclut les champs que vous avez marqués comme sensibles. Toute personne qui le reçoit peut les lire. Pour ne partager que certains détails, utilisez plutôt @doc(sharing.create-link, "un lien de partage").
:::

## Plus d’un contact

- **Un groupe.** Sur la page d’un groupe, ouvrez le menu à côté de **Ajouter quelqu’un** et choisissez **Exporter en vCard**. Le fichier contient la fiche du groupe lui-même, puis une fiche pour chaque personne qui en fait partie.
- **Un coffre entier ou tout votre compte.** **Exporter** dans vos paramètres, ou **Exporter ce coffre** dans les paramètres du coffre, prépare un export Monica, un fichier `.json` et non une vCard, que vous pouvez télécharger pendant sept jours.

Pour importer un fichier de contacts, suivez @doc(import.vcard). Pour importer des contacts depuis un téléphone, ou garder en permanence un téléphone et un coffre en phase, configurez [CardDAV et CalDAV](/docs/carddav). Cela fonctionne dans les deux sens.

## Pour aller plus loin

- @doc(integrations.overview, "Connecter Monica à d’autres outils") pour une synchronisation continue.
