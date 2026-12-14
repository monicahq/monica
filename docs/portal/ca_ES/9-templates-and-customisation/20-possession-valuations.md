---
id: customise.possession-valuations
title: Registra què val un bé
description: Registra estimacions de què val un bé, cadascuna amb la seva data, i mira com ha variat el valor al llarg dels anys.
slug: registra-que-val-un-be
section: plantilles-i-personalitzacio
last_updated: 2026-11-20
---

# Registra què val un bé

Una valoració diu què valia un dels teus @doc(customise.possessions, "béns") en un dia determinat, i d’on ve aquesta xifra: una estimació teva, una taxació, una declaració d’assegurança, el resultat d’una subhasta, un anunci comparable o una oferta que has rebut. L’última valoració per data és el que val ara el bé.

La Monica Geller va estimar l’anell de la seva àvia en 1.500 $ el 2019, a partir d’anuncis d’anells semblants. El març del 2026 un joier el va taxar en 2.100 $. Les registra totes dues, i la taxació passa a ser el valor actual de l’anell.

Obre un bé i tria **Valoracions** a la llista de les seves seccions. El nombre que hi ha al costat diu quantes valoracions en té.

## Per què les valoracions no s’editen mai

Cada valoració es conserva exactament tal com la vas registrar, de manera que la llista mostra com ha variat el valor al llarg dels anys. Per corregir una xifra, registra una valoració nova en lloc de canviar la vella. Una valoració amb data anterior a l’actual va a l’historial, i el valor actual es queda on és.

Fes servir una valoració cada cop que algú posi una xifra al bé. El **Valor declarat** que dones en afegir un bé és el que costaria substituir-lo; quan el bé té una valoració, la valoració en pren el lloc a tot arreu on es mostra un valor actual.

## Llegir què val

La part de dalt de la secció torna a llegir el valor:

- **Valor actual**: l’import de la darrera valoració, amb el seu tipus i la data.
- **Canvi respecte a l’anterior**: quant ha pujat o baixat des de la valoració anterior.
- **Assegurat per**: què cobreix el seu @doc(customise.possession-insurance, "registre d’assegurança") actiu. Quan és menys que el valor actual, diu per quant.

Dos imports només es comparen quan són en la mateixa moneda. Mai no es converteix res.

El **Resum** del bé mostra el mateix valor actual, d’on ve i com ha variat, amb un enllaç per registrar-ne un de nou. La secció **Assegurança** també hi compara el valor assegurat.

## Registrar una valoració

::::steps
:::step title="Obre el formulari"
A **Valoracions**, tria **Registra una valoració**. També pots triar **Registra una valoració** al menú que hi ha al costat d’**Edita**, a la part de dalt del bé.

::screenshot{label="La pàgina Valoracions de l’anell de compromís, amb el botó Registra una valoració i el seu historial de tres valoracions" src="1-possessions.valuations.index.webp"}
:::

:::step title="Digues d’on ve la xifra"
Tria un **Tipus**, la **Data** a la qual s’aplica la xifra, i una **Confiança** si saps com de segura és: certa, probable o incerta.
:::

:::step title="Introdueix l’import"
Omple l’**Import** i la seva **Moneda**. Una línia de sota diu què canvia la valoració: si passa a ser el valor actual, i quant el mou.
:::

:::step title="Desa-la"
Afegeix qui va donar la xifra, com, un número de referència, un enllaç on es pugui comprovar, una nota, o un certificat o un anunci, si vols, i després tria **Afegeix una valoració**.
:::
::::

Calen el tipus, la data, l’import i la seva moneda.

## Llegir l’historial

Les valoracions es llisten amb la més recent primer, i la que dona el valor actual porta la marca **Valor actual**. Cadascuna dona el tipus, la data, qui la va donar, l’import i com ha variat respecte de l’anterior, i després la confiança, el mètode, la referència, l’enllaç a la font, la nota i els documents adjunts.

## Esborrar-ne una

Esborra una valoració només quan s’ha registrat per error, com ara una que s’ha introduït dues vegades. Tria **Esborrar**, i l’avís diu en què es converteix el valor actual quan ja no hi sigui.

:::warning
Esborrar una valoració no es pot desfer, i els documents que hi ha adjunts se’n van amb ella.
:::

Torna a triar **Esborrar** per confirmar, o **Conserva-ho** per deixar-ho tal com era. Esborrar un bé n’esborra també les valoracions.

## Des de l’API o d’un assistent

Les valoracions també es poden llistar, registrar i esborrar amb la [referència de l’API](/docs/api) i amb un assistent connectat, tal com explica la [guia MCP](/docs/mcp).
