---
id: relationships.add
title: Relier deux personnes
description: Notez comment deux personnes sont liées pour que chaque page montre l’autre, même si vous ne connaissez pas encore le nom de l’autre personne.
slug: relier-deux-personnes
section: relations-et-evenements-de-vie
last_updated: 2026-12-20
---

# Relier deux personnes

Notez comment deux personnes sont liées, pour que chacune de leurs pages montre l’autre.

Imaginons que vous vouliez noter que Ross est le parent d’Emma. Vous ajoutez la relation une seule fois, depuis l’une ou l’autre page, et Monica l’affiche sur les deux : Ross apparaît comme **parent** d’Emma, et Emma comme **enfant** de Ross.

## Avant de commencer

Il faut qu’au moins l’une des deux personnes soit dans Monica. L’autre peut déjà y être, ou vous pouvez la noter depuis le formulaire de relation lui-même. @doc(contacts.add) explique comment ajouter quelqu’un.

## Ajouter une relation

::::steps
:::step title="Ouvrir le formulaire"
Sur la page de Ross, choisissez l’onglet **Relations**, puis **Ajouter une relation**. Dans l’onglet **Vue d’ensemble**, **Ajouter** dans **Famille proche** ouvre le même formulaire.
:::

:::step title="Choisir le type"
Dans **Type de relation**, choisissez **Parent ↔ Enfant**. Les types sont regroupés par genre, par exemple famille, amoureux et amitié.
:::

:::step title="Vérifier qui tient quel rôle"
Le formulaire place Ross dans le premier rôle, **Parent**, et demande qui tient le second, **Enfant**. Si c’est l’inverse, choisissez **Intervertir les deux rôles**. Les types qui se lisent de la même façon des deux côtés, comme **Frère ou sœur** ou **Ami**, n’ont rien à intervertir.

::screenshot{label="Le formulaire Ajouter une relation pour Ross Geller, avec Parent ↔ Enfant choisi, Ross comme parent, Intervertir les deux rôles, et trois façons de dire qui est l’enfant" src="1-contacts.relationships.new.webp"}
:::

:::step title="Dire qui est l’autre personne"
Choisissez l’une des trois options ci-dessous, puis remplissez ce qu’elle demande.
:::

:::step title="Ajouter la relation"
Lisez la phrase que Monica affiche sous le formulaire, par exemple **Ross Geller est le parent d’Emma Geller Green**, puis choisissez **Ajouter la relation**.
:::
::::

Monica affiche **La relation est enregistrée** et la montre dans l’onglet **Relations**. Inutile de l’ajouter de nouveau du côté d’Emma : une seule relation se lit depuis les deux pages à la fois.

## Trois façons de nommer l’autre personne

- **Choisir quelqu’un déjà noté.** Cherchez la personne par son nom dans le coffre et choisissez-la. Utilisez cette option dès que l’autre personne est déjà dans Monica.
- **Je connais son nom.** Saisissez un prénom, et un nom de famille si vous le connaissez. Monica enregistre la personne pour vous.
- **Je ne connais pas son nom.** Monica enregistre le rôle et rien d’autre, par exemple « un parent sans nom ». Utilisez cette option quand vous savez que quelqu’un existe sans savoir qui, par exemple la grand-mère de Chandler.

Avec les deux dernières options, le formulaire propose aussi **Créer une fiche de contact pour cette personne** :

- Si vous cochez la case, la nouvelle personne rejoint votre liste de personnes comme n’importe qui d’autre.
- Si vous la laissez décochée, la nouvelle personne devient un contact partiel. Elle a sa propre page, mais ne figure pas dans votre liste de personnes, ni dans le décompte de la formule gratuite sur monicahq.com. @doc(contacts.add) explique les contacts partiels.

## Relations familiales et arbre généalogique

Les parents, les enfants et les partenaires apparaissent aussi en dehors de l’onglet **Relations**. L’onglet **Vue d’ensemble** montre la **Famille proche**, avec les parents, les enfants et le partenaire actuel, et l’onglet **Relations** dessine un **Arbre généalogique** des parents, des partenaires et des enfants. Les amis, les collègues et les autres relations apparaissent seulement dans la liste.

## Si le formulaire refuse

- **Il n’y a aucun type de relation à choisir.** Votre compte n’a aucun type de relation. Ajoutez-en un d’abord dans les paramètres de votre compte.
- **Les deux personnes doivent être dans le même coffre.** Une relation relie deux personnes d’un même coffre. Monica ne peut pas relier des personnes de coffres différents.
- **Une personne ne peut pas être en relation avec elle-même.** Vous avez choisi la personne dont vous consultez la page.
- **Ces deux personnes sont déjà liées de cette façon.** Les deux personnes ont déjà une relation en cours de ce type, peut-être ajoutée depuis la page de l’autre personne. Ouvrez-la dans l’onglet **Relations** pour la modifier. Une relation terminée ne compte pas : vous pouvez donc relier de nouveau deux personnes après une rupture.

## Depuis l’API ou un assistant

Tout ce qui se fait sur cet écran peut aussi se faire via la [référence de l’API](/docs/api) et par un assistant connecté comme l’explique le [guide MCP](/docs/mcp). Demandez-lui d’ajouter la femme de Kevin, ou un enfant dont vous ne connaissez pas le nom : il les enregistre comme contacts partiels, sauf si vous demandez une fiche à part entière.

## Pour aller plus loin

- @doc(relationships.edit, "Noter la fin d’une relation"), ou changer son type.
- @doc(life-events.record, "Noter ce qui s’est passé") pour les deux personnes.
