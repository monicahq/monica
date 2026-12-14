---
id: templates.change
title: Canvia una plantilla
description: Afegeix, mou, canvia el nom o treu pàgines, seccions i camps en un esborrany, i publica’n el resultat com a versió nova.
slug: canvia-una-plantilla
section: plantilles-i-personalitzacio
last_updated: 2026-11-25
---

# Canvia una plantilla

Afegeix, mou, canvia el nom o treu les pàgines, les seccions i els camps d’una plantilla, i publica’n el resultat com a versió nova. Els contactes que ja són a la plantilla conserven el que mostren fins que els mous, com explica @doc(templates.versions).

Obre la configuració, tria **Plantilles** i després **Obert** a la plantilla, o **Continua l’esborrany** si ja n’hi ha un en marxa.

## Comença un esborrany

Una versió publicada no es pot canviar. El constructor diu **Aquesta versió està publicada, així que no es pot canviar**, i els seus controls no estan disponibles.

::screenshot{label="El constructor de Contacte bàsic, publicat com a v1, amb l’avís que no es pot canviar i el botó Crea una versió nova" src="1-settings.templateBuilder.index.webp"}

Tria **Crea una versió nova**. Monica diu **S’ha començat un esborrany.** i hi copia la versió publicada. La versió publicada no canvia, i tots els contactes que hi són funcionen com abans. Una plantilla té com a màxim un esborrany: si n’hi ha un, **Continua l’esborrany** l’obre.

Per abandonar un esborrany, tria **Esborra l’esborrany** i després **Esborra-ho**. El que estava publicat no canvia.

## Pàgines

Una pàgina és una pestanya de la pàgina del contacte.

- **Afegeix una pàgina** i dona-li un nom d’una o dues paraules, com ara `Feina`.
- A **Aquesta pàgina**, tria **Canvia el nom**, **Reordena** per moure les pestanyes a l’esquerra i a la dreta, o **Treu**.

Una pàgina només es pot treure quan no conté cap secció, i una plantilla conserva sempre almenys una pàgina.

## Seccions

- **Afegeix una secció a General**, amb el nom de la pestanya on ets, afegeix una secció. Escull-ne la marca, posa-li nom i tria **Afegeix-ho**.
- **Canvia el nom** en canvia el títol en aquesta plantilla.
- **Mou a** la posa en una altra pàgina.
- Arrossega-la per la seva nansa per canviar-ne el lloc a la pàgina.
- **Treu** la treu d’aquesta plantilla. La secció en si no es toca, i totes les altres plantilles que la porten no canvien.

Una secció pot estar en més d’una plantilla. Quan canvies un camp d’una secció compartida o publicada, Monica dona a la secció una versió nova, i les altres plantilles es queden exactament com són.

## Camps

- **Afegeix un camp** obre una pàgina que pregunta **Com es diu?** i **I quina mena de cosa és?** Escriu una **Etiqueta**, tria un tipus i tria **Afegeix el camp**. Un tipus que ofereix opcions també pregunta de quina llista de valors surten, com explica @doc(customise.value-lists).
- Tria un camp per obrir-ne la configuració: la seva **Etiqueta**, el **Text d’ajuda** i el **Text de mostra**, i si és **Obligatori**, **Sensible** o **Destacat**. Tria **Desa el camp**.
- Arrossega un camp per la seva nansa per moure’l dins de la secció.
- Per esborrar un camp, obre’l i tria **Esborra el camp**, i després confirma. Només s’elimina de l’esborrany. La versió publicada el conserva.

El tipus d’un camp es fixa quan s’afegeix. Per canviar-lo, treu el camp i afegeix el que vols.

### Camps dins d’un bloc repetit

Un **Grup repetible** conté camps que es tornen a preguntar a cada entrada, com la persona i el rol de cada cuidador d’un animal. Obre el grup repetible i tria **Afegeix un camp a dins**. Un grup repetible no pot ser dins d’un altre grup repetible.

### Camps sensibles i destacats

- **Sensible** amaga el valor a la pantalla fins que el reveles, i el deixa fora d’un enllaç per compartir tret que hi incloguis els camps sensibles. No és un pany: qualsevol persona que hagi iniciat sessió al teu compte el pot revelar.
- **Destacat** mostra el valor a la capçalera de la pàgina del contacte, a més de a la seva secció.

Monica també fa servir alguns camps per detectar duplicats, com els camps de correu electrònic i de telèfon de **Contacte bàsic**. Ara per ara aquest paràmetre no es pot canviar des del constructor.

## Publica l’esborrany

Tria **Publica aquesta versió**. Monica diu que la versió està publicada, i a partir d’aleshores no es pot canviar.

:::note
Quan una plantilla té diverses pàgines, cada pàgina ha de contenir almenys una secció abans que publiquis. Treu primer una pàgina buida, o afegeix-hi una secció.
:::

Publicar no canvia cap contacte. Per moure contactes a la versió nova, consulta @doc(templates.apply-new-version). Perquè els contactes nous hi comencin, tria-la com a plantilla predeterminada a @doc(vaults.settings, "la configuració de la caixa forta").

## Què descriu una plantilla

Quan crees una plantilla, **Què descriu** indica si és per a contactes o per a un tipus de registre que has creat, com ara **Animals**. Decideix on s’ofereix la plantilla: una plantilla per a contactes només apareix quan algú afegeix un contacte, i una plantilla per a animals només quan algú afegeix un animal.

Aquesta elecció no es pot canviar després, perquè cada registre fet amb la plantilla mostraria llavors camps pensats per a una altra cosa. Si has triat malament, crea una altra plantilla i esborra aquesta mentre no la faci servir res.

## Canvia el nom d’una plantilla o esborra-la

A la plantilla, tria **Edita** per canviar-ne el **Nom** i la **Descripció**. El seu identificador, el nom curt de l’adreça, no canvia mai, així que els enllaços antics continuen funcionant.

Per esborrar una plantilla, tria **Esborra la plantilla** a la mateixa pantalla i confirma. Monica ho rebutja mentre algun contacte encara faci servir una de les seves versions, i diu **La plantilla encara dibuixa registres i es queda.** Mou primer aquests contactes a una altra plantilla, un per un com explica @doc(contacts.change-template), o tots alhora des de les estadístiques de la llista, com explica @doc(templates.change-many). L’identificador d’una plantilla esborrada continua ocupat, de manera que un enllaç antic no pot arribar mai a una altra cosa.

La teva darrera plantilla per a contactes no es pot esborrar, perquè una caixa forta nova hi comença el teu propi contacte. La pantalla ho diu en lloc del botó. Quan esborres una plantilla de la qual una caixa forta comença els seus registres nous, aquesta caixa forta passa a **Contacte bàsic**, o a la plantilla següent que Monica subministra quan Contacte bàsic ja no hi és, i després a una de les teves.

Les pantalles parlen de desactivar una plantilla en lloc d’esborrar-la. Al web encara no hi ha cap control per fer-ho.

## Plantilles subministrades

Les plantilles que Monica subministra, com **Contacte bàsic**, **Animal bàsic** i **Animal**, apareixen a **Ve amb Monica**. Funcionen tal com són, i la llista suggereix copiar-ne una abans de canviar-la. Segueix @doc(templates.build-your-own) per fer-ne una còpia teva.

## Passos següents

- @doc(templates.apply-new-version, "Mou els contactes a la versió nova").
- @doc(templates.import-export, "Comparteix la plantilla com a fitxer").
