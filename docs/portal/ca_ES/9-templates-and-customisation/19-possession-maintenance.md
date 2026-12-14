---
id: customise.possession-maintenance
title: Registra la feina feta en un bé
description: Registra la feina feta en un bé, un registre per tasca, i mira quan toca la pròxima.
slug: registra-la-feina-feta-en-un-be
section: plantilles-i-personalitzacio
last_updated: 2026-11-20
---

# Registra la feina feta en un bé

Un registre de manteniment diu quina feina s’ha fet en un dels teus @doc(customise.possessions, "béns"), qui l’ha feta i quan s’ha de tornar a fer. Cada registre és una tasca en un exemplar: una inspecció, una neteja, una reparació, una restauració. La llista de registres és l’historial de com s’ha cuidat el bé.

La Rachel Green porta el rellotge de la seva àvia a revisar a un rellotger el 12 de març del 2026 per 40 $. Hi va entrar **Gastat** i en va sortir **Com nou**, i el rellotger demana tornar-lo a veure d’aquí a un any. La Rachel afegeix un sol registre de manteniment per a aquesta tasca. Quan el rellotge hi torni l’any vinent, n’afegirà un altre.

Obre un bé i tria **Manteniment** a la llista de les seves seccions, entre **Procedència** i **Préstecs**. El nombre que hi ha al costat diu quants registres en té.

## Què conté un registre

- **Tipus**: quina mena de tasca va ser. Tria entre **Inspecció**, **Neteja**, **Revisió**, **Reparació**, **Restauració**, **Substitució de peces**, **Conservació** o **Altre**. Cada tipus té el seu propi color a la llista.
- **Títol**: què es va fer, en poques paraules, com ara `Revisió anual` o `Corretja nova`.
- **Realitzat per**: la persona o el taller que va fer la tasca, escrit com a text.
- **Realitzat el**: el dia que es va fer la tasca. No pot ser en el futur.
- **Cost** i **Moneda**: què va costar la tasca. Un cost necessita la seva moneda, i no pot ser inferior a zero.
- **Estat abans** i **Estat després**: l’estat en què era el bé abans i després de la tasca. Junts mostren què ha canviat la tasca.
- **Pròxim venciment**: el dia que s’ha de tornar a fer la tasca. No pot ser anterior al dia que es va fer.
- **Descripció**: què es va trobar i què es va fer, amb tot el detall que vulguis.

Els estats són els del teu compte, llistats en l’ordre que els vas donar a @doc(customise.possession-conditions, "Estats de bé"). Canvia el nom d’un estat allà i tots els registres mostren el nom nou. Esborra’n un i els registres que el nomenaven mostren **No registrat** d’aquell costat.

El cost es conserva només al registre. No es compta a les @doc(customise.possession-transactions, "transaccions") del bé, ni en el seu valor declarat, i mai es converteix a una altra moneda. Si vols que els diners surtin amb les transaccions, registra també una transacció.

## Afegir un registre

::::steps
:::step title="Obre el formulari"
A **Manteniment**, tria **Registre de manteniment**. El formulari **Nou registre de manteniment** s’obre damunt de la llista.

::screenshot{label="La pàgina Manteniment de l’anell de compromís, amb el botó Registre de manteniment i la neteja i la revisió dels grapons a la llista" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Digues què s’ha fet"
Tria un **Tipus**, escriu un **Títol** i introdueix el dia que es va fer a **Realitzat el**.
:::

:::step title="Afegeix els detalls que tinguis"
Omple **Realitzat per**, el **Cost** i la seva **Moneda**, l’**Estat abans** i l’**Estat després**, el dia del **Pròxim venciment** i una **Descripció**, si els coneixes.

::screenshot{label="El formulari del registre de manteniment, omplert amb la neteja i la revisió dels grapons de l’anell de compromís, amb el cost, els estats i la data del pròxim venciment" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="Desa-ho"
Tria **Afegeix el registre**. El registre s’afegeix a la llista i el recompte que hi ha al costat de **Manteniment** s’hi adapta.
:::
::::

Calen el tipus, el títol i el dia en què es va realitzar. Tota la resta es pot deixar buida i afegir més tard.

## Llegir la llista

La tasca més recent va primer. Quan dues tasques es van fer el mateix dia, la que has afegit en últim lloc va primer.

Cada registre dona el tipus, el títol, el cost (o **Sense cost**), qui la va fer, el dia que es va fer, l’estat abans i després (per exemple **Gastat → Com nou**), el dia del pròxim venciment (o **Sense programar**) i la descripció.

## Quan una tasca està vençuda

El darrer registre porta una marca **Vençut** quan la data del pròxim venciment ha passat. Una data de pròxim venciment d’avui no està vençuda fins demà.

Només el darrer registre pot estar vençut. Una tasca posterior substitueix la programació d’una d’anterior: si el rellotge havia de revisar-se al febrer i la Rachel el va fer revisar al març, la data del febrer ja no importa, i només compta la data fixada al març.

## Corregir-lo o esborrar-lo

Cada tasca és el seu propi registre. Quan la feina es torna a fer, afegeix un registre nou en lloc d’editar el vell, perquè l’historial es mantingui sencer.

Per corregir un error, tria **Edita** en el registre. El formulari **Edita el registre de manteniment** s’obre omplert. Canvia el que calgui i tria **Desa els canvis**. L’ordre de la llista i la marca **Vençut** segueixen el canvi.

:::warning
Esborrar un registre no es pot desfer, i l’historial de manteniment perd aquesta tasca.
:::

Tria **Esborrar**, llegeix l’avís i torna a triar **Esborrar**, o **Conserva-ho** per deixar-ho tal com era. Esborrar un bé n’esborra també els registres de manteniment.

## Què encara no hi és

Encara no es poden adjuntar documents a un registre de manteniment, com ara una factura o un certificat del taller. De moment, escriu a la descripció el que n’hi hagi d’important.

## Des de l’API o d’un assistent

Els registres de manteniment també es poden llistar, afegir, canviar i esborrar amb la [referència de l’API](/docs/api) i amb un assistent connectat, tal com explica la [guia MCP](/docs/mcp).
