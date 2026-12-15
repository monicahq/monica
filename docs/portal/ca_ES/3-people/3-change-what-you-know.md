---
id: contacts.edit
title: Canvia el que saps d’algú
description: Edita una secció de la pàgina d’un contacte cada vegada, afegeix un segon número de telèfon o corregeix un nom, i aprèn com s’organitzen les pestanyes.
slug: canvia-el-que-saps-dalgu
section: persones
last_updated: 2026-11-25
---

# Canvia el que saps d’algú

Omple una secció de la pàgina d’un contacte, afegeix un segon número de telèfon o corregeix un nom.

Imagina que Chandler Bing té un telèfon nou de la feina, i el vols guardar al costat del mòbil. Obres la seva pàgina, edites una secció i la deses.

## Com s’organitza la pàgina d’un contacte

La pàgina d’un contacte es divideix en pestanyes, que es mostren sota el seu nom:

- **Resum** sempre és la primera. Mostra la cronologia, la família propera i els recordatoris.
- Les pestanyes del mig vénen de la plantilla del contacte. Amb **Contacte bàsic**, la plantilla que Monica et dona de sèrie, són **General**, **Maneres de contactar** i **Informació**.
- **Relacions** sempre és l’última. Llista com es relaciona el contacte amb altres persones.

Cada pestanya de plantilla conté seccions, com **Dades de contacte** o **Adreces**, i cada secció conté camps. El número al costat d’una pestanya compta les entrades escrites en aquesta pestanya. @doc(concepts.model) explica les plantilles, i per què dos contactes poden mostrar pestanyes diferents.

## Edita una secció

Edites una secció cada vegada. Desar escriu només aquesta secció, així que la resta de la pàgina es queda exactament com era.

::::steps
:::step title="Obre la pestanya"
A la pàgina de Chandler, tria **Maneres de contactar**.
:::

:::step title="Edita la secció"
A **Dades de contacte**, tria **Edita**. La secció passa al mode d’edició i mostra **S’està editant** a la cantonada.
:::

:::step title="Afegeix el segon número de telèfon"
Sota **Telèfons**, tria **Afegeix-ne un altre**. Tria **Feina** a la llista al costat de la línia nova i després escriu el número.

::screenshot{label="La secció Dades de contacte de Chandler Bing en mode d’edició, amb l’adreça de correu, el número de mòbil, un botó Afegeix-ne un altre sota cadascun i Desa aquesta secció" src="1-contacts.sections.edit.webp"}
:::

:::step title="Desa la secció"
Tria **Desa aquesta secció**.
:::
::::

Monica diu **Desat.**, i **Dades de contacte** ara llista els dos números. Per sortir del mode d’edició sense desar, tria **Cancel·la**.

## Llistes de valors

Alguns camps contenen diversos valors, com **Correus** i **Telèfons**. Cada valor té la seva pròpia línia, i la majoria tenen una etiqueta que diu per a què serveix, com **Casa**, **Feina** o **Mòbil**.

- Tria **Afegeix-ne un altre** per afegir una línia buida.
- Tria **Treu** en una línia per eliminar-la. Monica diu **Aquest marxa quan deses la secció.**, i **Conserva-ho** recupera la línia si canvies d’idea.

Un camp pot fixar els seus propis límits, per exemple un nombre mínim o màxim de línies. Quan en superes un, Monica ho diu i no desa res.

## Quan una secció es nega a desar-se

Monica conserva el que has escrit i anomena el camp que necessita atenció:

- **… s’ha d’omplir.** La plantilla marca aquest camp com a obligatori. Omple’l, o tria **Cancel·la**.
- **Un altre registre d’aquesta caixa forta ja té aquest ….** El camp ha de ser únic a la caixa forta, i un altre contacte ja té aquest valor. Comprova si edites la persona correcta, o busca un duplicat.

## Canvia el nom

El nom no forma part de cap secció, perquè tots els contactes en tenen un sigui quina sigui la plantilla.

::::steps
:::step title="Obre Edita el contacte"
A la pàgina del contacte, tria **Edita el contacte**.
:::

:::step title="Corregeix el nom"
Sota **Canvia el nom**, corregeix qualsevol part: **Nom**, **Cognom**, **Sobrenom** i la resta. **Es llegeix com** decideix si el nom de pila o el cognom va primer.

::screenshot{label="El plafó Canvia el nom d’Edita el contacte per a Chandler Bing, amb el nom, el cognom i el sobrenom omplerts" src="2-contacts.edit.webp"}
:::

:::step title="Desa el nom"
Tria **Desa el nom**.
:::
::::

Monica diu **Desat.**, i després **Ara es diu Chandler Bing**, amb el nom nou.

L’adreça de la pàgina d’un contacte es construeix a partir del seu nom, així que canvia amb el nom. Un marcador de l’adreça antiga deixa de funcionar. Obre el contacte des de **Persones** i marca l’adreça nova.

## Respostes a preguntes que ja no es fan

Una plantilla pot canviar. Si un camp desapareix de la versió de la plantilla que fa servir un contacte, el que hi havies escrit no s’esborra. Monica ho amaga, i ho conserva.

Per veure aquestes respostes, obre el menú al costat d’**Edita el contacte**, tria **Història de versions** i després **Respostes sense usar**. La pantalla, **Respostes a preguntes que ja no es fan**, llista cada resposta amagada i quan va deixar de fer-se servir. Torna a posar el camp a la plantilla, i les respostes tornen soles a la pàgina del contacte. Moure algú a una altra plantilla aparta les respostes de la mateixa manera, com explica @doc(contacts.change-template).

## Quan una versió nova de la plantilla és a punt

Quan la plantilla que fa servir un contacte té una versió més nova, la seva pàgina mostra **La versió 2 de la plantilla Contacte bàsic està a punt**, amb el número i el nom de la teva pròpia plantilla. No canvia res a la pàgina fins que triïs **Aplica la versió 2**. Aplicar-la canvia quines seccions i camps mostra el contacte, i tot el que ja hi ha escrit es queda.

## Fes d’algú un contacte parcial

Un contacte parcial és per a algú que només necessites conèixer a través d’una altra persona, com la parella d’un company de feina o el fill d’un amic. Per fer parcial un contacte complet:

1. Obre la seva pàgina i tria **Edita el contacte**.
2. Sobre **Esborra el contacte**, tria **Fes-ne un contacte parcial**.
3. Llegeix què canvia i torna a triar **Fes-ne un contacte parcial**.

Aleshores la persona:

- surt de les llistes **Tothom** i **Preferits**, i apareix a **Contactes parcials**;
- ja no compta per al pla gratuït de monicahq.com;
- surt de les llibretes d’adreces i del calendari d’aniversaris que sincronitzen els teus telèfons, fins que torni a ser un contacte complet;
- conserva tot el que s’ha escrit sobre ella, incloses les relacions, les activitats i els recordatoris, i la cerca la continua trobant.

Quan ningú no hi està vinculat, la confirmació diu que només la trobaràs a **Contactes parcials** o amb la cerca.

El contacte que et representa sempre és un contacte complet, així que el botó no està disponible en aquest cas. Per tornar a fer complet un contacte, fes servir la banda a la part superior de la seva pàgina. @doc(contacts.add) explica els contactes parcials.

## Passos següents

- @doc(contacts.photo, "Afegeix una foto") al contacte.
- @doc(contacts.list, "Troba persones en una caixa forta") quan la llista creixi.
