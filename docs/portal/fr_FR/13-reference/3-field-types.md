---
id: reference.field-types
title: Types de champs
description: Voyez tous les types de champs qu’un modèle peut contenir, du texte court aux e-mails et aux numéros de téléphone, et ce que chacun enregistre.
slug: types-de-champs
section: reference
last_updated: 2026-12-05
---

# Types de champs

Tous les types de champs que vous pouvez ajouter à un modèle, sous le nom que l’éditeur montre. @doc(templates.change) explique comment en ajouter un.

## Les champs qui contiennent une réponse

| Type | Ce qu’il contient | Remarques |
| --- | --- | --- |
| **Texte court** | Une ligne de texte, jusqu’à une longueur que vous fixez | |
| **Texte long** | Plusieurs lignes, pour tout ce qui demande un paragraphe | |
| **Nombre** | Un nombre, avec son propre minimum, son propre maximum et ses décimales | |
| **Durée** | Une durée, saisie en minutes et affichée en semaines, jours, heures et minutes | D’une minute à un an. Ce qui revient, comme une visite tous les trois mois, est un rappel |
| **Oui ou non** | Une seule case à cocher | |
| **URL** | Une adresse web | Vérifiée avant d’être enregistrée |
| **E-mail** | Une adresse e-mail, et à quoi elle sert, comme **Domicile** ou **Travail** | Vérifiée avant d’être enregistrée. Peut identifier quelqu’un, pour repérer les doublons |
| **Téléphone** | Un numéro de téléphone, enregistré tel qu’il est écrit, et à quoi il sert | Peut identifier quelqu’un, pour repérer les doublons |
| **Adresse** | Rue, ville, code postal et pays dans un seul bloc, et à quoi elle sert | |
| **Liste déroulante** | Une option d’une liste de valeurs, dans un menu fermé | Demande une liste de valeurs |
| **Boutons radio** | Une option d’une liste de valeurs, toutes visibles à la fois | Demande une liste de valeurs. Idéal sous cinq options |
| **Choix multiple** | Plusieurs options de la même liste de valeurs | Demande une liste de valeurs |
| **Date** | Un jour précis | Peut déclencher un rappel |
| **Date récurrente** | Un jour qui revient chaque année, comme un anniversaire | L’année peut être inconnue. Peut déclencher un rappel |
| **Relation vers un enregistrement** | Un pointeur vers une autre fiche, comme la personne qui s’occupe d’un animal | Vous choisissez vers quel type de fiche il peut pointer |
| **Fichier** | N’importe quel envoi, limité aux types de fichiers que vous acceptez | Compte dans le stockage |
| **Image** | Un envoi affiché comme une image sur la fiche. Elle est gardée telle qu’envoyée, sauf si la personne qui gère votre Monica a fixé une taille : une photo JPEG, PNG ou WebP plus grande est alors réduite à cette taille et enregistrée en WebP, sans ses données EXIF | Compte dans le stockage |
| **Photo de profil** | La photo unique affichée en haut de la fiche | Compte dans le stockage |

## Les champs qui regroupent ou mettent en page

| Type | Ce qu’il fait |
| --- | --- |
| **Répéteur** | Un groupe de champs rempli encore et encore, comme plusieurs e-mails ou plusieurs personnes qui s’occupent d’un animal. Un répéteur ne peut pas se trouver dans un autre répéteur |
| **Titre** | Un titre à l’intérieur d’une section |
| **Séparateur** | Une ligne entre deux groupes de champs |
| **Texte d’aide** | Une note pour la personne qui remplit la section |

## Les options que tous les champs ont

- **Obligatoire** : la section ne peut pas être enregistrée sans lui.
- **Sensible** : masqué à l’écran jusqu’à ce qu’il soit révélé, et laissé de côté dans les liens de partage sauf s’il y est inclus. Voyez @doc(concepts.privacy).
- **Mis en avant** : affiché dans l’en-tête de la fiche, en plus de sa section.
- **Texte d’aide** et **Texte indicatif** : des indications montrées à la personne qui le remplit.

Le type d’un champ est figé une fois ajouté. Pour le changer, retirez le champ et ajoutez-en un autre.

## Pas encore disponibles

L’éditeur liste aussi des types marqués **Plus tard**, qui ne peuvent pas encore être choisis : **Étiquettes libres**, **Relation qualifiée**, **Montant**, **Nom complet**, **Évaluation**, **Texte enrichi**, **Couleur**, **Position géographique** et **Valeur calculée**.
