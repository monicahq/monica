---
id: templates.change-many
title: Mira com els teus registres fan servir les plantilles, i en canvies molts alhora
description: Compta les persones, els animals o altres registres d’una caixa forta per plantilla i versió, mira quins camps s’omplen i passa molts registres a una altra plantilla d’una sola vegada.
slug: estadistiques-i-canvis-de-plantilla
section: plantilles-i-personalitzacio
last_updated: 2026-11-25
---

# Mira com els teus registres fan servir les plantilles, i en canvies molts alhora

Cada persona, animal o altre registre d’una caixa forta segueix una plantilla, i una versió concreta d’aquesta. Amb el temps, una caixa forta acaba amb registres repartits en diverses plantilles i diverses versions. La pàgina **Estadístiques** et mostra aquest repartiment d’un cop d’ull, et diu quins camps omple la gent de debò, i et deixa passar molts registres a una altra plantilla en una sola decisió.

Si encara no coneixes les plantilles, @doc(templates.introduction) explica què són, i @doc(templates.versions) explica per què un registre es queda a la versió amb què es va fer.

## Obrir les estadístiques

Cada llista de registres té un botó **Estadístiques** al costat del botó d’afegir: **Afegeix algú** a la llista de persones, **Afegeix animal** a la llista d’animals, i així per a cada mena de registre que hagis creat. En una pantalla estreta, el botó passa al menú de la part de dalt de la llista.

La pàgina compta tots els registres d’aquesta mena de la caixa forta on ets. Una cerca, un filtre o una pàgina que hagis triat a la llista no canvia les xifres. La línia de sota el títol, com ara **Caixa forta de la família · Animals no arxivats**, et recorda què es compta.

## Què mostra la pàgina

### Resum

Les xifres de dalt:

- **El nombre de registres**, com ara **Animals 18**. Els registres arxivats no hi són.
- **Plantilles en ús**: quantes plantilles segueix com a mínim un d’aquests registres.
- **En versions anteriors**: quants registres segueixen una versió de la seva plantilla diferent de la que publica ara. Aquesta xifra s’amaga quan és zero.
- **Arxivat**, com ara **Animals arxivats 2**. Els registres arxivats es compten aquí i enlloc més.

Per a les persones, també apareix una xifra de **Contactes parcials**. Els contactes parcials compten en el total, es mostren a part, i queden fora dels camps emplenats, ja que encara no s’han omplert.

### Plantilles

Una fila per plantilla d’aquella mena:

- el nom de la plantilla, marcat **Predeterminat** quan els registres nous d’aquella mena comencen amb ella en aquesta caixa forta, i **Inactiu** quan està desactivada però alguns registres encara la segueixen;
- quants registres la segueixen, i la seva part del total, com ara **14 animals · 78 %**;
- les versions en què són aquests registres, com ara **v3 · 11 registres** i **v2 · 3 registres**.

Tria una versió per obrir la llista filtrada per aquesta plantilla i aquesta versió. Tria **Veure 14 animals** per obrir la llista filtrada només per la plantilla. La llista mostra els filtres a dalt, com ara **Plantilla: Mascota** i **Versió: v2**. Treu-ne un triant-lo, o tria **Esborra els filtres**.

Una plantilla que no segueix ningú també té la seva fila, amb **0**, de manera que veus que està disponible.

### Camps emplenats

Tria una plantilla i, si vols, una de les seves versions. Monica llista tots els camps d’aquesta plantilla, agrupats per secció, amb quants registres els omplen, com ara **Número de microxip: 5 de 11 · 45 %**.

- El segon nombre compta els registres a qui s’ofereix el camp. Un camp afegit a la versió 3 només s’ofereix als registres de la versió 3, i Monica diu **Disponible a partir de la v3** a sota.
- Un registre compta una vegada per camp, ni que hi tingui diversos valors.
- Un valor posat a part per un canvi de plantilla anterior no compta.
- Tria **Primer els menys emplenats** per veure a dalt els camps que la gent descuida, o **Ordre del formulari** per llegir-los tal com els mostra el formulari.

Quan ningú no segueix la plantilla que has triat, Monica diu **Cap registre fa servir encara aquesta plantilla.**

## Moure molts registres a una altra plantilla

Canviar la plantilla d’una sola persona s’explica a @doc(contacts.change-template). Quan molts registres necessiten el mateix canvi, fes-ho des de les estadístiques.

::::steps
:::step title="Tria la plantilla que es deixa"
A la fila de **Plantilles** de la plantilla que els teus registres deixen, com ara **Cavall**, obre el menú i tria **Canvia la plantilla…**. El menú només l’ofereix quan la fila té registres i una altra plantilla els pot acollir.
:::

:::step title="Comprova quins registres es mouen"
Monica mostra el lot, com ara **Cavall · 4 animals · Caixa forta de la família**. Hi entren tots els registres d’aquesta plantilla en aquesta caixa forta que no estan arxivats. Per prendre només els registres d’una versió, tria aquesta versió damunt del recompte. Tria **Veure aquests 4 animals** per veure’ls a la llista.
:::

:::step title="Tria on van"
A **Mou a**, tria la plantilla que han de seguir els registres. S’ofereix qualsevol altra plantilla que estigui activada i tingui una versió publicada. Els registres passen a la versió que publica ara. Després tria **Vista prèvia dels canvis**.
:::

:::step title="Llegeix la vista prèvia"
Monica calcula què faria el trasllat, sense canviar res encara, tal com es descriu més avall. Tria **Enrere** per canviar l’elecció.
:::

:::step title="Confirma"
Tria **Moure 4 animals**. El nombre és el dels registres que la vista prèvia diu que es poden moure.
:::
::::

Monica mostra aleshores el resultat. Un lot gran triga una estona: la pàgina mostra com va i s’actualitza sola. Pots marxar-ne i tornar-hi.

### Actualitzar els registres a la versió més recent de la seva plantilla

Quan alguns registres d’una plantilla són en una versió anterior, la seva fila ofereix **Actualitza a la v3…**, amb el nom de la versió que la plantilla publica ara. Són els mateixos tres passos, amb la destinació ja fixada i només els registres de versions anteriors. Fins i tot una caixa forta amb una sola plantilla ho pot fer servir.

### Què et diu la vista prèvia

La vista prèvia anomena el trasllat, com ara **Cavall → Mascota v3**, diu quants registres es poden moure, i compta:

- **Registres a punt per moure**;
- **Registres sense valors de camp posats a part ni restaurats**: la seva pàgina simplement canvia de forma;
- **Registres amb valors de camp posats a part**: alguns dels seus valors no tenen cap camp corresponent a la plantilla nova;
- **Registres amb valors de camp restaurats**: els valors posats a part per un canvi anterior tornen, perquè la plantilla nova torna a tenir-hi un camp;
- **Recordatoris en pausa** i **Recordatoris represos**.

Tria **Detall per camp** per veure cada camp afectat i quants registres afecta, com ara **Nom de l’estable · 2 animals**.

**Posat a part** vol dir que Monica conserva el valor però ja no el mostra, perquè la pàgina ja no el demana. No s’esborra res. Un valor posat a part torna per si sol tan bon punt el registre segueix una plantilla amb un camp corresponent. Per a una persona, pots llegir aquests valors a **Respostes sense usar**, tal com explica @doc(contacts.change-template).

Si un altre canvi de plantilla ja està movent alguns dels registres, la vista prèvia els llista i diu quants en queden en aquest lot. Aquests registres es deixen fora.

### Què passa durant el trasllat

Cada registre es mou exactament com un contacte sol: Monica en conserva primer l’estat actual a l’historial de versions, després mou cada valor al camp corresponent, posa a part el que no té lloc, i posa en pausa els recordatoris del que ha posat a part. Pots revertir qualsevol registre des del seu historial de versions.

Un registre que ha canviat després de la vista prèvia, per exemple perquè algú l’ha mogut a mà, s’omet en lloc de moure’l a una cosa que ningú no ha previsualitzat. Passa el mateix amb un registre arxivat o esborrat mentrestant. Els altres es mouen igualment.

### El resultat

El resultat diu quants registres s’han mogut, s’han omès o han fallat, com ara **3 animals moguts · 1 omès**, i dona el motiu de cada registre que no s’ha mogut, com ara **La plantilla d’aquest animal ha canviat després de la vista prèvia.** Les estadístiques només compten els registres que s’han mogut de debò.

Tria **Veure els animals afectats** per obrir la llista que mostra només els registres que ha mogut aquest canvi, o **Torna a les estadístiques**. El filtre apareix damunt de la llista, i el pots treure com qualsevol altre.

## Què no pots fer

- Moure registres d’una caixa forta a una altra, o convertir una persona en un animal. Un canvi de plantilla deixa el registre on és i de la mena que és.
- Triar registres un per un. Un lot és una plantilla, o una versió d’aquesta, en una caixa forta. Una mena de registre pot tenir milers de registres, i triar-ne és per al que serveix la llista filtrada.
- Moure registres a una versió anterior d’una altra plantilla. Un lot va sempre a la versió que la plantilla publica ara.
