---
id: admin.overview
title: À quoi sert l’espace d’administration
description: Comprenez ce qu’un administrateur peut faire dans l’espace d’administration, ce que contient chaque zone, ce qui reste hors de portée, et comment chaque action est enregistrée.
slug: a-quoi-sert-l-espace-d-administration
section: heberger-votre-propre-instance
last_updated: 2026-12-20
---

# À quoi sert l’espace d’administration

L’espace d’administration est l’endroit où vous veillez sur l’instance dans son ensemble : les comptes qu’elle contient, ce que les gens proposent, ses réglages et son registre de décisions. Cette page explique ce que fait chaque zone, et ce qu’un administrateur ne peut jamais faire.

*Pour les administrateurs d’une instance.*

## L’instance, pas les coffres

Chaque personne sur Monica a son propre compte, et ce qu’elle y garde n’appartient qu’à elle. Un administrateur détient une capacité de plus, en plus de son propre compte : gouverner l’instance. C’est la seule capacité élevée que Monica connaisse.

Vous entrez avec le bouton **Espace d’administration** de la barre du haut, et vous revenez à votre propre compte avec **Quitter l’espace d’administration**. Tant que vous êtes à l’intérieur, un bandeau vous le rappelle : « Vous regardez l’instance, pas votre propre compte. Tout ce que vous modifiez ici s’applique à chaque compte de l’instance. »

Pour y entrer la première fois, voir @doc(admin.first-administrator).

## Les zones

L’espace d’administration s’ouvre sur **Vue d’ensemble**. Elle compte ce que l’instance contient depuis son installation (comptes, personnes, coffres, contacts, stockage et e-mails envoyés), combien de propositions à la place de marché attendent une décision, combien de personnes se sont connectées ou ont créé un compte récemment, et ce que sont devenus les e-mails envoyés par l’instance : remis, rejetés, signalés comme indésirables ou encore en cours d’acheminement. **Recompter** actualise les chiffres.

Les autres zones sont regroupées selon ce que vous y faites.

**À traiter** contient ce qui attend une décision :

- **Modération** : les modèles que les gens ont proposés à la @doc(marketplace.overview, "place de marché"), que vous approuvez ou refusez. Voir @doc(admin.moderation).
- **Rapports des agents** : les problèmes que des agents IA ont rencontrés en travaillant dans le compte de quelqu’un, chacun avec ce qui a été demandé et la correction que l’agent propose.
- **Liste d’attente** : les adresses que des visiteurs ont laissées pour attendre un compte pendant que les inscriptions sont fermées. En admettre une envoie à cette personne un lien pour créer son compte.

**Personnes** contient qui se trouve sur l’instance :

- **Comptes** : rechercher un compte, modifier ses limites, le désactiver ou le supprimer. Voir @doc(admin.accounts).
- **Administrateurs** : toutes les personnes qui peuvent accéder à l’espace d’administration, et l’endroit où accorder ou retirer cet accès.

**Instance** contient la façon dont l’instance fonctionne :

- **Paramètres de l’instance** : ce qui gouverne l’instance, modifié sans toucher au serveur. Voir @doc(admin.configuration).
- **Moteur de recherche** : quel moteur de recherche l’instance utilise, s’il répond, et ce que contient chaque index.
- **Facturation** : si l’instance peut encaisser un paiement par Stripe, et ce que la facturation a rapporté. Une instance auto-hébergée n’encaisse aucun paiement : l’écran n’a donc rien à y montrer.
- **Indicateurs de fonctionnalité** : les fonctionnalités encore en construction, activées pour tous les comptes ou pour un seul. Voir @doc(admin.flags).
- **Journal des administrateurs** : le registre de tout ce qui est fait dans l’espace d’administration.

@doc(admin.other-areas) couvre les zones qui n’ont pas de page à elles.

## Zones qui n’apparaissent que si on les active

Deux zones sont absentes tant que la fonctionnalité qui les porte n’est pas activée. Toutes deux sont désactivées par défaut.

- **Demandes d’assistance** apparaît sous **À traiter** quand les gens peuvent écrire aux administrateurs depuis Monica. Vous y lisez chaque demande et vous y répondez. Elle s’active avec `MONICA_SUPPORT_ENABLED`.
- **Avis sur les nouveautés** apparaît quand l’instance affiche Nouveautés. Cette zone contient les commentaires et les votes que les gens y ont laissés. Elle s’active avec `MONICA_CHANGELOG_ENABLED`, ou depuis **Paramètres de l’instance**.

Tant que l’une d’elles est désactivée, ses écrans répondent « introuvable », même à un administrateur. @doc(hosting.configuration) liste les deux réglages.

## Ce qu’un administrateur ne peut jamais faire

Monica promet aux gens que ce qu’ils enregistrent sur leur vie leur appartient. L’espace d’administration est construit autour de cette promesse.

- Lire ce qui se trouve dans un coffre. Vous voyez ce qu’est un compte : qui s’y trouve, comment les personnes se connectent, combien de coffres et de contacts il contient, quel stockage il utilise. Vous ne voyez jamais un contact, une note, un champ ni un fichier gardé dans un coffre, et aucun écran n’y mène. Ce qui vous parvient, c’est ce qu’une personne a choisi d’envoyer : le texte et les fichiers d’une demande d’assistance, et un rapport d’agent, que l’agent rédige sans noms ni détails issus du coffre.
- Se connecter à la place de quelqu’un d’autre. L’espace d’administration n’a aucun moyen d’agir en tant qu’une autre personne ni d’ouvrir son compte.
- Vous donner l’accès, ou vous le retirer. L’accès vient d’un autre administrateur ou de la ligne de commande, et seul un autre administrateur peut le retirer.
- Désactiver ou supprimer votre propre compte depuis ici. Cela évite qu’un administrateur se retrouve bloqué par accident.
- Modifier le registre. Rien dans le journal des administrateurs ne peut être modifié ni supprimé.

@doc(concepts.privacy) explique la même frontière du point de vue des personnes qui utilisent votre instance.

## Qui peut y accéder

Seulement un administrateur qui peut se connecter. Pour tous les autres, chaque adresse de l’espace d’administration répond « introuvable », comme si elle n’existait pas : un visiteur, une personne avec un compte ordinaire, et un administrateur dont le compte a été désactivé.

Certaines modifications vous demandent d’abord de confirmer que c’est bien vous, avec votre mot de passe, une clé d’accès ou un lien envoyé par e-mail, parce qu’elles touchent tous les comptes : modifier un paramètre de l’instance, activer un indicateur pour tous les comptes, et reconstruire un index de recherche.

## Le journal des administrateurs

Chaque action effectuée dans l’espace d’administration est écrite dans le **Journal des administrateurs**, la plus récente en premier, avec qui l’a faite et quand. Les entrées sont regroupées par jour. Vous pouvez restreindre le registre à un administrateur, et la page d’un compte a un bouton, **Voir l’historique de ce compte**, qui le restreint à ce compte.

Le journal enregistre :

- l’approbation ou le refus d’une proposition à la place de marché ;
- la désactivation, la réactivation ou la suppression d’un compte, et la modification de sa limite de stockage ou de son accès à vie ;
- l’attribution ou le retrait de l’accès administrateur, y compris depuis la ligne de commande ;
- la modification d’un paramètre de l’instance ou son rétablissement, et l’enregistrement du robot Telegram ;
- l’activation ou la désactivation d’un indicateur, pour un compte ou pour tous les comptes ;
- le lancement de la reconstruction d’un index de recherche, et une nouvelle lecture du catalogue Stripe ;
- la réponse à une demande d’assistance, la modification de son statut, ou une note laissée dessus ;
- l’examen, le masquage ou la réponse à un commentaire dans Nouveautés ;
- la modification du statut d’un rapport d’agent, ou une note laissée dessus.

Quand un compte est supprimé, le journal conserve son numéro de compte et rien d’autre sur la personne à qui il appartenait.

:::note
Les entrées sont écrites en arrière-plan, par le processus de file d’attente. Si une nouvelle action n’apparaît pas dans le journal, vérifiez que ce processus tourne.
:::
