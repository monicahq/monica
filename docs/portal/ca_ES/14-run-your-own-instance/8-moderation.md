---
id: admin.moderation
title: Modera les aportacions al mercat
description: Llegeix el que algú ha enviat al mercat, accepta-ho al catàleg o rebutja-ho amb un motiu, i sàpigues què se li diu a l’autor.
slug: modera-les-aportacions-al-mercat
section: executa-la-teva-propia-instancia
last_updated: 2026-12-05
---

# Modera les aportacions al mercat

Res no arriba al mercat de la teva instància abans que un administrador ho hagi llegit. Aquesta pàgina mostra on esperen les aportacions, com acceptar-ne o rebutjar-ne una, i què rep l’autor.

*Per als administradors d’una instància.*

@doc(marketplace.overview, "El mercat") és el catàleg públic de plantilles i seccions que la gent ha construït i ofereix a tota la resta de la instància.

## Ara per ara la cua està buida

La gent encara no pot enviar res. La pantalla on algú comparteix una plantilla diu **Escriure un anunci encara no està obert**, i cap paràmetre de la instància l’obre abans. Mentre no es construeixi la publicació, **Revisió del mercat** mostra **No hi ha res esperant**, i tot el que ve a continuació descriu què faràs quan arribin les aportacions.

El catàleg mateix el reté l’indicador `marketplace`. @doc(admin.flags) explica com s’activa un indicador.

## On esperen les aportacions

A l’espai d’administració, tria **Revisió del mercat**, sota **Per atendre**. El **Resum** també diu quantes aportacions esperen, amb un enllaç anomenat **Obre la moderació**.

La llista conté cada versió que espera una decisió, la més antiga primer. Cada autor envia una versió d’un anunci, així que un anunci que ja és al catàleg torna aquí cada vegada que el seu autor n’envia una versió nova. Una línia dona el nom de l’anunci, l’autor, la categoria, el número de versió, el dia que es va enviar i quant fa que espera.

## Llegeix una aportació

::::steps
:::step title="Obre l’aportació"
Tria **Llegeix-ho** a la seva línia. La part superior de la pantalla repeteix l’autor, la categoria, la versió i el dia que es va enviar.
:::

:::step title="Llegeix què diu l’autor"
**Què diu l’autor** conté el **Resum** i la **Descripció** que la gent llegirà al catàleg. Quan l’autor ha explicat una actualització, **Què ha canviat en aquesta versió** ho mostra.
:::

:::step title="Llegeix què instal·larà la gent"
**Què instal·larà la gent** mostra l’estructura que aquesta versió copia en un compte, exactament com es va enviar. Es mostra com a text estructurat (JSON), no com una previsualització de la plantilla. Comprova que coincideix amb la descripció i que cap camp conté res que no hauria de ser públic.
:::

:::step title="Decideix"
**La teva decisió** conté les dues opcions descrites a continuació.
:::
::::

:::warning
Una decisió és definitiva. Quan una versió s’accepta o es rebutja, la pantalla només diu qui ha decidit, i l’espai d’administració no té cap manera de revertir-ho.
:::

## Accepta-ho al catàleg

Tria **Accepta-ho al catàleg**. Monica ho confirma amb **És al catàleg.**

- La versió passa a ser la que la gent instal·la del catàleg, des d’aquell moment.
- Ningú que tingui una versió anterior no es mou. Una còpia que algú ja ha instal·lat es queda exactament com és.
- L’autor rep un correu amb un títol format pel nom de l’anunci seguit de **és al mercat**. Hi consta la versió que s’ha aprovat i porta un botó, **Mira-ho al mercat**.

## Rebutja-ho

Escriu el motiu a **Per què es rebutja**, i després tria **Rebutja aquesta versió**. El motiu és obligatori, i l’autor el llegeix paraula per paraula, així que escriu el que necessitaria corregir.

Per exemple, Ross Geller envia la versió 2 d’una plantilla anomenada Companys del museu, i un dels camps demana una adreça de casa que la descripció no esmenta mai. Podries escriure: «El camp Adreça de casa no s’esmenta a la descripció. Treu-lo o explica per a què serveix, i envia una versió nova.»

- La versió es queda fora del catàleg.
- Quan una versió anterior del mateix anunci ja és al catàleg, aquella versió anterior hi continua i la gent segueix instal·lant-la.
- L’autor rep un correu que diu que la versió no s’ha acceptat i mostra el teu motiu. També li diu que res del que ha construït no s’ha tocat i que no s’ha eliminat res del seu compte.

L’autor respon a un rebuig enviant una versió nova, que torna a aquesta cua.

## Què es conserva

Les dues decisions s’escriuen al **Registre d’administració**, amb el teu nom, el número de versió i el nom de l’anunci. L’anunci també conserva el nom de l’administrador que ha decidit, que és el que veu un altre administrador quan obre una versió ja decidida.

## Passos següents

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
