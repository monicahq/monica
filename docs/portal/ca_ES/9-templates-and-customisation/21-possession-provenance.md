---
id: customise.possession-provenance
title: Registra d’on ve un bé
description: Registra on es va fer un bé, qui l’ha tingut o l’ha guardat, i què ho demostra, en l’ordre en què va passar.
slug: registra-d-on-ve-un-be
section: plantilles-i-personalitzacio
last_updated: 2026-11-20
---

# Registra d’on ve un bé

La procedència d’un dels teus @doc(customise.possessions, "béns") és la seva història: on es va fer, qui l’ha tingut, qui l’ha guardat durant un temps i què ho demostra. Cada moment d’aquesta història és un esdeveniment, i els esdeveniments es llegeixen en l’ordre en què van passar.

La Monica Geller guarda l’anell de la seva àvia. Es va fer a Nova York cap al 1940, la seva àvia el va deixar a la seva mare el 1985, i la seva mare li’l va regalar pel casament el 2001. Un joier el va certificar el 2026. Són quatre esdeveniments: un origen, una herència, un regal i una autenticació.

Obre un bé i tria **Procedència** a la llista de les seves seccions. El nombre que hi ha al costat diu quants esdeveniments en té.

## Què hi pertany i què no

La procedència registra qui va tenir el bé i com se sap. No conté diners. Quan un moment va costar alguna cosa, com ara una compra, registra el preu com a @doc(customise.possession-transactions, "transacció") i vincula-hi l’esdeveniment. L’esdeveniment mostra aleshores el total de la transacció, i un preu no s’escriu mai dues vegades.

Fes servir un esdeveniment per a qualsevol cosa que expliqui la història: l’origen, una compra, un regal, una herència, una venda, una estada amb algú altre, una pèrdua i una recuperació, un certificat, una exposició, una menció en un catàleg.

## Llegir la història

La part de dalt de la secció resumeix els esdeveniments:

- **Origen**: on es va fer el bé, llegit del seu esdeveniment d’origen, amb la data i si està verificat.
- **Cadena de propietat**: quants propietaris es coneixen, anomenats per ordre. Provenen del camp **A** dels esdeveniments de propietat.
- **Verificat**: quants esdeveniments tenen un registre que els avala, i quants només es basen en la memòria.

Els esdeveniments segueixen, el més antic primer. Un esdeveniment amb data desconeguda va l’últim. Cadascun dona la data, el tipus, si està verificat, el títol, de qui a qui va passar i on, i la descripció, la referència i l’enllaç a la font quan n’hi ha. Un esdeveniment vinculat també mostra la seva transacció i què va costar; tria-la per obrir **Transaccions**.

Tria **Tots els esdeveniments**, **Propietat**, **Custòdia** o **Autenticitat** damunt de la llista per veure una sola mena cada vegada.

## Afegir un esdeveniment

::::steps
:::step title="Obre el formulari"
A **Procedència**, tria **Afegeix un esdeveniment**.

::screenshot{label="La pàgina Procedència de l’anell de compromís, amb el botó Afegeix un esdeveniment i tres esdeveniments a la llista" src="1-possessions.provenance.index.webp"}
:::

:::step title="Digues què ha passat"
Tria un **Tipus** i, si vols, dona-li un **Títol**. Si el deixes buit, l’esdeveniment pren el nom del seu tipus.
:::

:::step title="Digues quan, amb la precisió que en sàpigues"
Tria una **Precisió de la data**: una data exacta, un mes i un any, un any, al voltant d’un any, o desconeguda. El camp de la data canvia per adaptar-s’hi, i un esdeveniment cap a un any es mostra com «Cap al 1940».

::screenshot{label="El formulari de l’esdeveniment de procedència, omplert amb l’origen de l’anell de compromís, fet a mà a Nova York cap a l’any 2000" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Digues qui i on"
Omple **De**, **A** i **Ubicació**, una descripció de què va passar i com se sap, un número de referència i un enllaç a la font.
:::

:::step title="Vincula’l i desa’l"
Tria una **Transacció vinculada** quan el moment va costar alguna cosa, marca **Aquest esdeveniment s’ha verificat** quan un document, un registre o un expert el confirma, i després tria **Afegeix l’esdeveniment**.
:::
::::

Només calen el tipus i la precisió de la data. La sola memòria familiar continua sense verificar: marca la casella quan un registre ho avali.

## Canviar o esborrar un esdeveniment

Tria **Edita** en un esdeveniment per corregir-lo. Passa al seu lloc nou de la llista quan en canvia la data.

Tria **Esborrar** per eliminar un esdeveniment registrat per error. La transacció a què està vinculat es queda a **Transaccions**.

:::warning
Esborrar un esdeveniment no es pot desfer.
:::

Torna a triar **Esborrar** per confirmar, o **Conserva-ho** per deixar-ho tal com era. Esborrar una transacció conserva els esdeveniments que hi estan vinculats, sense l’enllaç. Esborrar un bé n’esborra també els esdeveniments.

## Des de l’API o d’un assistent

Els esdeveniments també es poden llistar, registrar, canviar i esborrar amb la [referència de l’API](/docs/api) i amb un assistent connectat, tal com explica la [guia MCP](/docs/mcp).
