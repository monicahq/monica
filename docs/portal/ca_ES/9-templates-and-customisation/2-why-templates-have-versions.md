---
id: templates.versions
title: Per què les plantilles tenen versions
description: Descobreix per què publicar una versió nova d’una plantilla deixa els teus contactes tal com són, i com s’hi posen al dia quan tu ho decideixes.
slug: per-que-les-plantilles-tenen-versions
section: plantilles-i-personalitzacio
last_updated: 2026-09-29
---

# Per què les plantilles tenen versions

Per què canviar una plantilla no canvia els teus contactes, i com s’hi posen al dia quan tu ho vols.

## Una plantilla es publica en versions

Una plantilla és la forma de la pàgina d’un contacte: les seves pestanyes, les seccions de cada pestanya i els camps de cada secció. @doc(concepts.model) explica la idea.

Mai no canvies una plantilla directament. Treballes en un **esborrany**, que cap contacte no fa servir, i quan és a punt el **publiques**. En publicar-lo, aquella versió es congela tal com és. El canvi següent comença un esborrany nou al seu costat, que serà la versió següent quan el publiquis.

Una plantilla té com a màxim un esborrany alhora. La seva **Història de versions** mostra cada versió, quan es va publicar, què conté i què ha canviat respecte de l’anterior.

## Els contactes es queden a la seva versió

Cada contacte apunta a una versió d’una plantilla. Quan publiques la versió 2, els contactes que són a la versió 1 es queden a la versió 1. Les seves pàgines es veuen exactament igual que abans, i res del que has escrit no es mou.

Un contacte nou comença a partir de la versió que la seva caixa forta indica com a predeterminada, i aquesta no canvia quan en publiques una de més nova. Perquè els contactes nous comencin a partir de la versió 2, tria-la a la configuració de la caixa forta, com mostra @doc(vaults.settings). Els contactes que ja has escrit només s’hi posen al dia quan els hi mous, un per un, amb **Aplica la versió 2** a la seva pàgina. @doc(templates.apply-new-version) mostra com fer-ho.

Suposem que publiques una versió 2 de la plantilla d’amics, amb una secció nova, **Com ens vam conèixer**. La Rachel, que vas escriure l’any passat, continua mostrant la versió 1 fins que li apliquis la versió 2. Quan triïs la versió 2 a la configuració de la caixa forta, les persones que afegeixis a partir d’aleshores hi començaran.

## Per què funciona així

Pensem que res no hauria de canviar sota els teus peus. Una plantilla la comparteixen molts contactes, i un canvi hi reorganitzaria totes les pàgines alhora, i potser amagaria alguna cosa que feies servir. Les versions fan que cada canvi sigui deliberat, i et deixen veure’n l’efecte en una persona abans de moure les altres.

## Res del que has escrit es perd

Moure un contacte a una altra versió no esborra mai cap resposta:

- **Abans del canvi**, Monica fa una instantània del contacte, de manera que la seva **Història de versions** pugui mostrar quines versions ha fet servir i tornar-lo a una d’anterior.
- **Una resposta d’un camp que la versió nova ja no té** es deixa a part, no s’esborra. Espera a **Respostes a preguntes que ja no es fan**, i torna per si sola si el camp reapareix. @doc(contacts.edit) mostra on trobar aquestes respostes.

## Passos següents

- @doc(templates.build-your-own, "Crea la teva pròpia plantilla de contacte").
- @doc(templates.apply-new-version, "Mou un contacte a una versió nova").
