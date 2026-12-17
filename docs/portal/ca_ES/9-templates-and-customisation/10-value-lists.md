---
id: customise.value-lists
title: Canvia les opcions que ofereix una llista
description: Afegeix, canvia el nom o retira les opcions que ofereix un camp, com les categories de contacte i les etiquetes de telèfon.
slug: canvia-les-opcions-que-ofereix-una-llista
section: plantilles-i-personalitzacio
last_updated: 2026-12-14
---

# Canvia les opcions que ofereix una llista

Una llista de valors conté les opcions que ofereix un camp. La **Categoria** d’un contacte tria d’entre les **Categories de contacte**, l’etiqueta d’un número de telèfon d’entre les **Etiquetes de telèfon**, i així successivament. Canvia el nom dels valors per les paraules que fas servir de debò, afegeix-ne de propis i posa’ls en l’ordre en què els vols veure.

Obre la configuració i, a **Contactes i tipus**, tria **Llistes de valors**.

::screenshot{label="La pantalla Llistes de valors, amb les llistes subministrades com ara Gèneres, Categories de contacte i Etiquetes de telèfon, cadascuna amb els seus valors" src="1-settings.valueLists.index.webp"}

## Afegeix un valor

Suposem que vols una categoria per a les persones que coneixes del Central Perk. A **Categories de contacte**, tria **Afegeix un valor**, escriu `Habituals del Central Perk` a **Nom del valor** i tria **Afegir**. Monica diu **S’ha afegit el valor.**, al final de la llista. Arrossega’l on vulguis: els valors s’ofereixen en l’ordre en què els poses.

## Canvia el nom d’un valor

Tria **Edita** en el valor i escriu-hi el nom nou. Tot el que l’ofereix, i cada contacte que ja el té, mostra el nom nou a l’instant.

## Tria els teus països preferits

El país d’una adreça es tria d’una llista de tots els països del món, cadascun amb el nom en el teu idioma. La teva llista de **Països** decideix quins van primer: són els teus preferits, de manera que els països que més fas servir sempre són a un tecleig de distància. Escriure al quadre redueix la llista, així que `jap` troba el Japó tant si és un preferit com si no.

Per afegir un preferit, tria **Afegeix un valor** a **Països**, tria el país a **País** i tria **Afegir**. Es nomena en l’idioma de qui el llegeix, així que Monica et mostra Lituània a tu i Lituanie a qui llegeix en francès. Un país que ja és a la llista no es pot afegir dues vegades.

Monica també fa servir el país per disposar l’adreça tal com aquell país l’escriu: el codi postal abans de la població a França, la població, l’estat i el codi ZIP en una sola línia als Estats Units.

Per a un lloc que no és un país, com una regió que vols tractar com a tal, escriu-ne el nom a **País** i tria **Afegir** seguit d’aquest nom, al final de la llista. Es mostra exactament com l’has escrit, i una adreça d’allà conserva les parts en l’ordre en què les has escrit. El país d’una adreça funciona igual: un nom que no coincideix amb cap país es pot registrar igualment, tal com està escrit.

:::note
Una adreça desada abans que poguessis triar d’entre tots els països conserva el país que té, mostrat tal com es va escriure, fins que n’triïs un altre.
:::

## Tria les monedes en què comptes

Cada import que registres en un @doc(customise.possessions, "bé"), des del seu valor declarat fins a la fiança d’un préstec, es compta en una moneda. La teva llista de **Monedes** decideix quines t’ofereixen, en el seu ordre, de manera que les monedes que fas servir cada dia es queden a dalt i les que no fas servir mai no destorben.

Suposem que el Ross va comprar una màscara en rupies en una excavació a Indonèsia. A **Monedes**, tria **Afegeix un valor**, comença a escriure `rupia` a **Moneda**, tria **Rupia indonèsia** i tria **Afegir**. A partir d’aleshores, cada import d’un bé es pot comptar en aquesta moneda. Es pot afegir qualsevol moneda en ús actualment, i cadascuna només una vegada.

Una moneda es tria en lloc d’escriure-la perquè Monica ha de saber quina moneda representa un valor: la nomena en l’idioma de qui la llegeix i escriu els imports tal com s’escriu aquella moneda. Un valor que havies escrit com a nom abans de poder triar una moneda ho diu quan l’edites, i pregunta quina moneda representa. Mentre no en triïs una, no es poden comptar béns en aquell valor.

Triar **Deixa d’oferir** en una moneda la deixa fora dels imports nous. Cada import ja comptat en ella la conserva, i editar aquest registre encara l’ofereix.

:::note
Els imports no es converteixen mai. Una caixa forta amb euros i dòlars mostra un total de cadascun.
:::

## Retira un valor

El que pots fer depèn de si hi ha res que faci servir el valor. Cada valor diu **encara no s’ha fet servir**, **fet servir una vegada**, o quantes vegades es fa servir.

- **Un valor que no fa servir res** es pot esborrar. Tria **Esborrar** i després **Esborra el valor**.
- **Un valor en ús** no es pot esborrar, perquè res del que ja està escrit perdi la seva resposta. Tria **Deixa d’oferir** en lloc d’això. Deixa d’oferir-se en respostes noves, i cada contacte que ja el té el conserva. **Torna a oferir** el torna on era.

## Llistes pròpies

Tria **Afegeix una llista** per fer una llista pròpia, com ara la de com vas conèixer algú. Un camp d’una plantilla pot triar-ne llavors les opcions d’aquesta llista, com mostra @doc(templates.change).

Una llista que has fet es pot reanomenar o esborrar, i esborrar-la n’esborra els valors. Abans d’esborrar-ne una, comprova que cap camp de les teves plantilles tria d’aquesta llista: Monica no ho comprova per tu. Les llistes que venien amb el teu compte no es poden esborrar, perquè la mateixa Monica hi llegeix.

## Passos següents

- @doc(templates.change, "Afegeix un camp") que triï d’una llista teva.
