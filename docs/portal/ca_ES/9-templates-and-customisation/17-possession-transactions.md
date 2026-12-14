---
id: customise.possession-transactions
title: Registra què ha canviat de mans
description: Registra cada cop que han canviat de mans els diners o la propietat d’un bé, i mira com se’n llegeix l’adquisició.
slug: registra-que-ha-canviat-de-mans
section: plantilles-i-personalitzacio
last_updated: 2026-11-20
---

# Registra què ha canviat de mans

Una transacció és un moment en què han canviat de mans els diners o la propietat d’un dels teus @doc(customise.possessions, "béns"): el dia que el vas comprar, l’enviament que vas pagar, l’herència que te’l va fer arribar, la venda que se’l va endur.

La Monica Geller va comprar una batedora amb base per 299 $ més 24 $ d’impostos, va pagar 15 $ perquè l’enviessin, i més tard va pagar 40 $ per una reparació. Registrat com a transaccions, la pàgina del bé li diu quan el va aconseguir, què li va costar i què li ha costat des de llavors.

Obre un bé i tria **Transaccions** a la llista de les seves seccions. El nombre que hi ha al costat diu quantes en té.

## Per què és important

La primera compra, intercanvi, regal rebut o herència és l’**adquisició** del bé. La part de dalt de la secció la torna a llegir:

- **Adquisició**: el dia, i com i de part de qui.
- **Preu d’adquisició**: el total d’aquesta transacció, en la seva moneda.
- **Costos des de**: les comissions, els impostos, l’enviament i els altres diners gastats a partir d’aquell dia, menys qualsevol reemborsament.

No es copia res al bé mateix, de manera que corregir la transacció corregeix les tres coses. El **Resum** del bé llegeix les línies **Adquisició** i **De part de** de la mateixa transacció.

Els imports mai es converteixen. Els costos en una moneda diferent de la de l’adquisició queden fora de **Costos des de**, i la línia de sota diu quants n’han quedat fora.

## Registrar una transacció

::::steps
:::step title="Obre el formulari"
A **Transaccions**, tria **Afegeix una transacció**.

::screenshot{label="La pàgina Transaccions de l’anell de compromís, amb el botó Afegeix una transacció i la compra a Tiffany a la llista" src="1-possessions.transactions.index.webp"}
:::

:::step title="Digues què ha passat"
Tria un **Tipus**. La compra, la venda, l’intercanvi, el regal rebut, el regal fet i l’herència canvien qui n’és el propietari; el reemborsament, les comissions, els impostos, l’enviament i altres només mouen diners. El camp següent pren un nom que hi correspongui, com ara **Venedor** per a una compra.
:::

:::step title="Introdueix les xifres"
Omple l’**Import**, l’**Impost**, les **Comissions** i l’**Enviament** que coneguis, i tria la **Moneda** en què són. La línia de sota els suma mentre escrius. Omple **Total** només quan el total real difereixi d’aquesta suma.
:::

:::step title="Desa-la"
Afegeix una data, un número de referència, un enllaç on es pugui comprovar o una nota, si vols, i després tria **Afegeix la transacció**.
:::
::::

Només cal el tipus, i una moneda un cop introdueixes una xifra. Val la pena registrar una herència que es recorda sense data ni preu: es mostra com a **Data desconeguda** i compta com la més antiga.

## Llegir la llista

La llista mostra primer la transacció més recent. **Canvis de propietat** mostra les compres, vendes, regals, intercanvis i herències; **Totes les transaccions** hi afegeix les comissions, els impostos, l’enviament i els reemborsaments. Cada transacció dona el total i com s’hi ha arribat, les seves quatre xifres, la nota, la referència i l’enllaç, i quan es va afegir i es va canviar per última vegada. L’adquisició porta una marca **Adquisició**.

## Conservar la factura o el rebut

Tria un fitxer a **Factura o rebut** mentre afegeixes una transacció, o a **Adjunta una factura o un rebut** en una transacció ja registrada, i després tria **Adjuntar**. Cada document mostra el nom, el tipus i la mida, i s’obre quan el tries. Un document compta per a l’emmagatzematge del teu compte.

Per treure’n un, tria **Treu** al seu costat i confirma. Esborrar una transacció n’elimina també els documents.

## Corregir-la o esborrar-la

Tria **Edita** en una transacció per obrir-la al formulari, canvia el que calgui i tria **Desa els canvis**.

:::warning
Esborrar una transacció no es pot desfer. Quan era l’adquisició, la compra, l’intercanvi, el regal rebut o l’herència més antiga següent en pren el lloc, i l’avís la nomena abans que confirmis.
:::

Tria **Esborrar**, llegeix l’avís i torna a triar **Esborrar**, o **Conserva-ho** per deixar-ho tal com era. Esborrar un bé n’esborra també les transaccions. Un @doc(customise.possession-provenance, "esdeveniment de procedència") vinculat a una transacció esborrada es queda, sense l’enllaç.

## Béns registrats abans de les transaccions

Un bé registrat abans com a comprat, regalat, heretat o fet ara té una transacció que ho diu, amb la data que portava i el nom de la persona de qui venia. No té xifres, perquè no se’n va registrar cap: edita-la per afegir-hi el preu.

## Des de l’API o d’un assistent

Les transaccions també es poden llistar, registrar, canviar i esborrar, i se’n poden adjuntar i treure els documents, amb la [referència de l’API](/docs/api) i amb un assistent connectat, tal com explica la [guia MCP](/docs/mcp).
