---
id: reference.limits
title: Limites et valeurs par défaut
description: Retrouvez chaque chiffre avec lequel Monica travaille, comme la longueur du mot de passe, la durée des liens et le stockage, et qui peut changer chacun.
slug: limites-et-valeurs-par-defaut
section: reference
last_updated: 2026-12-05
---

# Limites et valeurs par défaut

Chaque chiffre avec lequel Monica travaille. **Qui peut le changer** indique s’il est le même partout, ou fixé par la personne qui gère votre Monica, soit sur l’écran de configuration de l’administrateur, soit dans la configuration de l’instance. Quand un écran ou un e-mail indique un chiffre, c’est ce chiffre qui s’applique à vous.

## Connexion

| Quoi | Par défaut | Qui peut le changer |
| --- | --- | --- |
| Longueur du mot de passe | Au moins 8 caractères | Fixe |
| Se souvenir de moi | 30 jours | Administrateur |
| Lien de connexion | Fonctionne une seule fois, pendant 5 minutes | Administrateur, qui peut aussi désactiver les liens |
| Lien pour choisir un nouveau mot de passe | Fonctionne pendant 60 minutes, un nouveau lien par minute | Fixe |
| Lien pour confirmer votre adresse e-mail | Fonctionne pendant 60 minutes | Fixe |
| Mots de passe erronés avant une pause | 5 pour la même adresse depuis le même endroit | Fixe |
| Demandes d’un lien, d’un nouveau mot de passe, d’une confirmation ou d’un code à deux facteurs | 6 par minute | Fixe |
| Codes de secours | 8 codes de 10 caractères, chacun utilisable une fois | Fixe |
| Confirmer que c’est bien vous, avant une modification sensible | Dure 3 heures | Configuration de l’instance |

## La formule gratuite sur monicahq.com

| Quoi | Par défaut | Qui peut le changer |
| --- | --- | --- |
| Coffres | 1 | Administrateur |
| Contacts, dans tous les coffres | 30, sans compter les contacts partiels ni le contact qui vous représente | Administrateur |
| Stockage | 100 Mo | Administrateur |
| Stockage avec l’accès complet | 10 Go | Administrateur |

Une instance que quelqu’un gère sur son propre serveur n’a aucune de ces limites.

## Fichiers et photos

| Quoi | Par défaut | Qui peut le changer |
| --- | --- | --- |
| Un fichier | Jusqu’à 10 Mo | Administrateur |
| La photo d’une personne, ou la vôtre | JPEG, PNG ou WebP, jusqu’à 5 Mo | Fixe |
| Une photo ajoutée à un champ image | Gardée telle qu’envoyée. Un administrateur peut la faire réduire à une taille donnée et enregistrer en WebP | Administrateur |
| Un fichier détaché de sa fiche | Gardé 30 jours avant d’être retiré | Administrateur |

## Rappels et notifications

| Quoi | Par défaut | Qui peut le changer |
| --- | --- | --- |
| Dates planifiées à l’avance | 90 jours | Administrateur |
| Vérification de ce qui est dû | Toutes les 5 minutes | Fixe |
| Tentatives de distribution d’une notification | 3 | Administrateur |
| Échecs avant qu’un canal soit désactivé | 5 de suite | Administrateur |
| Code pour prouver un numéro de téléphone | 6 chiffres, valable 10 minutes, 5 essais, 3 envois | Configuration de l’instance |
| Notifications gardées dans l’application | 12 mois | Administrateur |
| L’intervalle d’un rappel répété | Jusqu’à 99 semaines, mois ou années | Fixe |

## Partage

| Quoi | Par défaut | Qui peut le changer |
| --- | --- | --- |
| Quand un lien de partage cesse de fonctionner | Dans 7 jours, dans 30 jours, dans 3 mois, ou jamais | Fixe |
| Visites d’un lien de partage | Gardées définitivement | Administrateur |

## Scripts, téléphones et assistants

| Quoi | Par défaut | Qui peut le changer |
| --- | --- | --- |
| Requêtes de l’API et de la synchronisation du téléphone | 60 par minute et par personne, partagées | Fixe |
| Requêtes de l’assistant IA | 60 par minute et par personne sur monicahq.com, aucune limite sur une instance gérée par quelqu’un d’autre | Fixe |
| Éléments par page dans l’API | 25, et 100 au maximum | Administrateur |
| Clés API | N’expirent jamais | Fixe |

## Langues

Monica est disponible en 31 langues. Voyez @doc(account.preferences).
