---
id: customise.possession-locations
title: Registra on es guarda un bé
description: Registra on es guarda un bé ara, trasllada’l a un altre lloc i porta el compte de tots els llocs on ha estat.
slug: registra-on-es-guarda-un-be
section: plantilles-i-personalitzacio
last_updated: 2026-11-20
---

# Registra on es guarda un bé

Les coses es mouen. Un rellotge va al joier una setmana, un quadre surt del rebedor cap al despatx, una caixa de cartes va a un traster mentre ets fora. La secció **Ubicacions** d’un dels teus @doc(customise.possessions, "béns") respon dues preguntes: on és ara i on ha estat?

La taula de futbolí del Chandler i el Joey va ser a la seva sala d’estar des del 1996, va anar al traster el 2004 quan es van mudar, i va tornar a casa nova del Joey el 2005. Són tres estades: una a la sala d’estar, una al traster i una a casa del Joey, que és on és ara la taula.

Obre un bé i tria **Ubicacions** a la llista de les seves seccions. El nombre que hi ha al costat diu quantes estades té.

## Estades i ubicacions

Una estada és un lloc i els dies que el bé hi ha passat. El lloc és una de les teves @doc(customise.locations, "ubicacions"), definida una sola vegada a la configuració i compartida per tots els béns. **Gestiona les ubicacions**, a la part de dalt de la secció, les obre.

L’estada de la qual no consta cap dia de sortida és l’estada oberta: on és ara el bé. Un bé en té com a molt una. També és la ubicació que es mostra a **Tots els béns** i a la pàgina del bé, de manera que les dues coses no es contradiuen mai.

## Llegir on és i on ha estat

Quan el bé té una estada oberta, **Conservat ara a** mostra la ubicació amb els llocs que l’envolten, per exemple `Central Perk › Sala del fons`, i l’adreça del lloc més proper que en té. A sota, **Des del** dona el dia que hi va arribar, **Temps allà** quant de temps fa que hi és, i **Per què hi és** el motiu que has donat.

Quan no hi ha cap estada oberta, la secció diu que el bé no es guarda enlloc ara mateix.

**Totes les estades** segueix, la més recent primer, amb quantes estades hi ha i en quantes ubicacions. Cada estada dona la ubicació, el període, quant de temps va durar, el motiu i la nota. L’oberta diu **Aquí ara**. Quan no s’ha registrat res entre dues estades, una línia entre elles diu durant quant de temps.

## Traslladar-lo a un altre lloc

Traslladar un bé tanca l’estada on és ara i n’obre la següent, el mateix dia.

::::steps
:::step title="Obre el formulari"
A **Ubicacions**, tria **Trasllada a un altre lloc**.

::screenshot{label="La pàgina Ubicacions de l’anell de compromís, amb el botó Trasllada a un altre lloc i la seva estada al dormitori de Casa" src="1-possessions.locationStays.index.webp"}
:::

:::step title="Tria on va"
Tria una ubicació a **Mou a**. Cadascuna es mostra amb els llocs on és, de manera que dos prestatges amb el mateix nom es distingeixen.
:::

:::step title="Digues quan i per què"
**Traslladat el** comença amb la data d’avui; canvia-la si el trasllat va ser abans. Afegeix un **Motiu** i una **Nota** si val la pena recordar-los. Una línia sota el formulari diu quina estada es tanca i quina s’obre.
:::

:::step title="Desa el trasllat"
Tria **Trasllada’l**.
:::
::::

Un trasllat es rebutja quan el bé ja és en aquesta ubicació, i quan el seu dia és anterior al dia en què va començar l’estada oberta. En aquest segon cas, corregeix l’estada oberta.

Triar una ubicació quan @doc(customise.possessions, "afegeixes un bé") n’obre la primera estada, el dia que l’afegeixes. Canviar la ubicació al formulari d’edició del bé és un trasllat amb data d’aquell dia, i buidar-la tanca l’estada oberta aquell dia.

## Corregir una estada

La memòria no sempre encerta. Tria **Corregeix** en una estada per canviar-ne la ubicació, el dia d’arribada, el dia de sortida, el motiu o la nota. Deixa **Arribada** buit quan no en sàpigues el dia.

Corregir una estada canvia només aquesta estada. Les estades d’abans i d’després conserven les dates, així que corregeix-les també si han canviat. Una estada passada conserva sempre un dia de sortida. L’oberta no en té: trasllada el bé per tancar-la.

## Esborrar una estada

Tria **Esborrar** en una estada registrada per error. El seu període es mostra aleshores com a no registrat, i la ubicació mateixa es queda a les teves ubicacions. Esborrar l’estada oberta deixa el bé sense ubicació actual fins que el traslladis.

:::warning
Esborrar una estada no es pot desfer.
:::

Torna a triar **Esborrar** per confirmar, o **Conserva-ho** per deixar-ho tal com era. Esborrar un bé n’esborra també les estades.

## Una ubicació amb historial no es pot esborrar

Una ubicació a la qual es refereix qualsevol estada, l’actual o una de passada, no es pot esborrar de les teves ubicacions, de manera que l’historial dels teus béns no es perd mai per accident. La configuració diu quantes estades hi ha. Corregeix o esborra primer aquestes estades.

## Des de l’API o d’un assistent

Les estades també es poden llistar, traslladar, corregir i esborrar amb la [referència de l’API](/docs/api) i amb un assistent connectat, tal com explica la [guia MCP](/docs/mcp).
