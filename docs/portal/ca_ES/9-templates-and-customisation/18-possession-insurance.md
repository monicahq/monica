---
id: customise.possession-insurance
title: Registra com s’assegura un bé
description: Registra qui assegura un bé, per quant i fins quan, un registre per període de pòlissa.
slug: registra-com-s-assegura-un-be
section: plantilles-i-personalitzacio
last_updated: 2026-11-20
---

# Registra com s’assegura un bé

Un registre d’assegurança diu qui assegura un dels teus @doc(customise.possessions, "béns"), per quant i fins quan. Cada registre cobreix un període de pòlissa, de manera que la llista de registres és l’historial de com ha estat cobert el bé.

La Monica Geller assegura l’anell de la seva àvia amb l’assegurança de la llar per 1.900 $, inclòs individualment, fins a l’1 de gener del 2027. Quan la pòlissa es renova amb un valor nou, afegeix un registre nou i marca el vell com a caducat.

Obre un bé i tria **Assegurança** a la llista de les seves seccions, just sota **Transaccions**. El nombre que hi ha al costat diu quants registres en té.

## Per què és important

La part de dalt de la secció torna a llegir la cobertura:

- **Assegurat ara**: el valor assegurat del registre actiu, l’asseguradora, i si el bé està inclòs individualment o dins del contingut general de la llar.
- **Valor estimat actual**: la darrera @doc(customise.possession-valuations, "valoració") del bé, o el seu valor declarat mentre no en té cap, i com es compara amb el valor assegurat.
- **Propera renovació**: el dia que acaba o es renova el registre actiu, i quant falta.

Quan el bé està assegurat per menys d’aquest valor, un avís diu per quant i suggereix demanar a l’asseguradora que actualitzi el valor assegurat abans de la renovació. Els dos valors només es comparen quan són en la mateixa moneda. Mai no es converteix res.

El **Resum** del bé llegeix la línia **Assegurat** del mateix registre.

## Afegir un registre

::::steps
:::step title="Obre el formulari"
A **Assegurança**, tria **Afegeix un registre d’assegurança**.

::screenshot{label="La pàgina Assegurança de l’anell de compromís, amb el botó Afegeix un registre d’assegurança i la pòlissa de Chubb a la llista" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Indica l’asseguradora i l’estat"
Escriu l’**Asseguradora** i tria un **Estat**: actiu, pendent, caducat o cancel·lat. L’estat és el que tries; no canvia sol quan passa la data de finalització.
:::

:::step title="Introdueix el valor i les dates"
Omple el **Valor assegurat** i la seva **Moneda**, i la **Franquícia** si n’hi ha. Afegeix el dia que el període **Comença** i el dia que **Acaba o es renova**, o deixa la fi buida per a una pòlissa sense data de finalització.

::screenshot{label="El formulari del registre d’assegurança, omplert amb la pòlissa de Chubb de l’anell de compromís, el seu valor assegurat, la moneda, la franquícia i la data d’inici" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Desa-ho"
Marca **Inclòs individualment a la pòlissa** quan la pòlissa anomena aquest bé. Afegeix un número de pòlissa, què cobreix, a qui cal trucar a l’asseguradora o una nota, si vols, i després tria **Afegeix el registre**.
:::
::::

Calen l’asseguradora, l’estat i el valor assegurat amb la seva moneda.

## Llegir la llista

Els registres actius van primer, després els pendents, els caducats i els cancel·lats, i dins de cada grup el que va començar més tard va primer. Cada registre dona l’asseguradora i l’estat, què cobreix, el valor assegurat, el número de pòlissa, el període, la franquícia, si està inclòs individualment, a qui cal trucar, la nota, i quan es va afegir i es va canviar per última vegada.

## Corregir-lo o esborrar-lo

Quan una pòlissa es renova amb un valor assegurat nou, o canvies d’asseguradora, afegeix un registre nou en lloc d’editar el vell. Tria **Edita** per corregir un error d’un registre, canvia el que calgui i tria **Desa els canvis**. Els altres registres no es toquen.

:::warning
Esborrar un registre no es pot desfer, i l’historial de la cobertura perd aquest període de pòlissa.
:::

Tria **Esborrar**, llegeix l’avís i torna a triar **Esborrar**, o **Conserva-ho** per deixar-ho tal com era. Esborrar un bé n’esborra també els registres d’assegurança.

## Des de l’API o d’un assistent

Els registres d’assegurança també es poden llistar, afegir, canviar i esborrar amb la [referència de l’API](/docs/api) i amb un assistent connectat, tal com explica la [guia MCP](/docs/mcp).
