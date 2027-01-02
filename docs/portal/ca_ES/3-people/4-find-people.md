---
id: contacts.list
title: Troba persones en una caixa forta
description: Cerca les persones d’una caixa forta pel nom o el sobrenom, filtra la llista, ordena-la, tria quines columnes mostra i actua sobre diverses persones alhora.
slug: troba-persones-en-una-caixa-forta
section: persones
last_updated: 2026-12-20
---

# Troba persones en una caixa forta

Troba algú ràpidament, i configura la llista de persones com més t’agradi.

La llista viu a cada caixa forta. A la barra lateral de la caixa forta, tria **Persones**. El número al costat compta les persones de la caixa forta.

::screenshot{label="La llista Persones de la caixa forta Personal, amb els filtres Tothom, Preferits i Contactes parcials, el quadre de cerca, una casella per marcar a cada fila, i Chandler Bing, Ross Geller i Rachel Green sota Preferits" src="1-contacts.index.webp"}

## Cerca pel nom

Escriu a **Cerca noms i sobrenoms** i prem Retorn. Unes quantes lletres són suficients: `chan` troba Chandler Bing, i també ho fa `Chan Chan Man`, el seu sobrenom.

La cerca només mira noms i sobrenoms, a la caixa forta on ets. No mira dins de les seccions, així que no trobarà algú per l’adreça de correu ni per la ciutat, i no cerca a les altres caixes fortes.

## Filtra la llista

Els menús sobre la llista trien a qui mostra. Obre’n un i tria el que vols: la llista canvia a l’instant, i el menú repeteix la teva elecció.

- **Mostra** tria entre **Tothom**, **Preferits** i **Contactes parcials**. **Tothom** mostra tots els contactes complets de la caixa forta, amb els preferits primer sota el seu propi encapçalament, i després **Tots els altres**. **Contactes parcials** mostra les persones que coneixes a través d’algú altre i que no vols a la llista principal. @doc(contacts.add) explica els contactes parcials.
- **Estat** tria entre **Vius i difunts**, **Viu/viva** i **Difunt/a**.
- **Categoria** apareix quan algú de la llista té una categoria. Tria una categoria per mostrar les persones que la tenen, i en tria una altra per afegir-la: la llista mostra aleshores les persones que en tenen qualsevol. Torna a triar una categoria escollida per treure-la, o **Qualsevol categoria** per treure-les totes.
- **Grup** apareix quan la caixa forta conté un grup. Funciona com **Categoria**, i mostra les persones que avui són membres del grup. Algú que ha deixat un grup no es mostra.

Els menús restringeixen la llista junts: un grup i una categoria només mostren les persones que són a tots dos. Quan has triat alguna cosa, **Neteja** deixa cada menú com era i conserva la cerca.

La cerca funciona dins dels filtres que has triat. Per trobar un contacte parcial pel nom, tria primer **Contactes parcials**.

Les **Estadístiques** sobre les persones de la caixa forta són al menú al costat d’**Afegeix algú**.

## Ordena la llista

Tria l’encapçalament d’una columna per ordenar-hi: **Nom**, **Sobrenom**, **Darrera conversa** o **Data d’alta**, quan aquestes columnes es mostren. Torna a triar el mateix encapçalament per invertir l’ordre. L’encapçalament pel qual has ordenat es marca amb una fletxa.

Ordenar per **Nom** segueix l’idioma en què llegeixes Monica. La majoria d’idiomes llisten les persones pel cognom. L’islandès, el singalès, el tàmil i el vietnamita les llisten pel nom de pila. El neerlandès, l’alemany, el francès, l’espanyol i el portuguès llisten un cognom com van Gogh o de la Cruz sota la seva primera paraula que no és una paraula petita com van, de o la. El japonès llista algú per la pronunciació del seu nom, quan està escrit en hiragana o katakana. @doc(account.preferences) explica com canviar l’idioma.

Monica recorda el teu filtre i la teva ordenació, i la propera vegada obre la llista de la mateixa manera.

## Tria les columnes

La llista mostra el nom i unes quantes dades al costat. Per defecte són **Correu**, **Número de telèfon** i **Darrera conversa**. Pots triar altres dades, reordenar-les i canviar-ne els encapçalaments.

::::steps
:::step title="Obre l’editor de columnes"
Al costat del quadre de cerca, tria **Personalitza la vista**. S’obre la pantalla **Personalitza la llista de contactes**.

::screenshot{label="La pantalla Personalitza la llista de contactes, amb la columna Nom bloquejada en primer lloc, Correu, Número de telèfon i Darrera conversa marcats, i Plantilla desmarcat" src="2-contactListColumns.edit.webp"}
:::

:::step title="Tria les columnes"
Marca una columna per mostrar-la, i desmarca-la per amagar-la. Tria **Afegeix una columna** per afegir una altra dada, com un aniversari, la data en què es va afegir algú, o qualsevol camp de les teves plantilles.
:::

:::step title="Ordena-les"
Arrossega una columna per la nansa per moure-la, o posa-hi el focus i fes servir les tecles de fletxa. Escriu sobre un encapçalament per canviar-li el nom. **Nom** sempre es manté visible i primer.
:::

:::step title="Desa"
Tria **Desa els canvis**.
:::
::::

Les columnes pertanyen a la caixa forta, així que cada caixa forta pot mostrar dades diferents. Canviar-les mai no canvia les teves plantilles ni el que hi ha escrit a la pàgina de ningú. Per tornar a les columnes amb què Monica va començar, tria **Restableix els valors per defecte**.

## Actua sobre diverses persones alhora

Marca la casella a l’inici d’una fila per seleccionar aquesta persona. La casella de l’encapçalament selecciona tothom de la pàgina, o ningú quan ja estan tots seleccionats. Mentre hi ha algú seleccionat, triar una fila la selecciona en lloc d’obrir-la.

Els filtres i la cerca deixen lloc a una barra que diu quantes persones hi ha seleccionades i què en pots fer:

- **Canvia la categoria** classifica totes les persones seleccionades sota la categoria que triïs, en lloc de les que tenien. **Treu la categoria** els en retira la categoria. Un missatge diu quantes persones han canviat, i **Desfés** restaura les categories com eren. Una persona la plantilla de la qual no té cap camp de categoria es deixa com era, i el missatge ho diu.
- **Esborrar** pregunta primer, anomenant les persones que esborrarà. Tot el que hi ha escrit als seus registres s’esborra amb elles, i no es pot desfer. El contacte que et representa no s’esborra mai, i els altres sí.

Per netejar la selecció, tria la creu al final de la barra, o prem Escape. Canviar el filtre, la cerca, l’ordenació o la pàgina també la neteja. Pots actuar sobre fins a 500 persones alhora.

## Llistes llargues

La llista mostra les persones una pàgina cada vegada. A baix, tria **Carrega’n més** per veure les següents. Quan tothom es mostra, Monica diu que és el final de la llista.

## Passos següents

- @doc(contacts.add, "Afegeix una persona") que encara no és a la llista.
- @doc(contacts.edit, "Canvia el que saps") d’algú que has trobat.
