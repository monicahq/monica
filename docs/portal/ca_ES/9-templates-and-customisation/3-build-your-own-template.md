---
id: templates.build-your-own
title: Crea la teva pròpia plantilla de contacte
description: Copia Contacte bàsic, afegeix una secció Com ens vam conèixer, publica la plantilla i afegeix-hi un amic, pas a pas.
slug: crea-la-teva-propia-plantilla-de-contacte
section: plantilles-i-personalitzacio
last_updated: 2026-11-20
---

# Crea la teva pròpia plantilla de contacte

Fes una plantilla teva per als teus amics, amb una secció **Com ens vam conèixer**, publica-la i afegeix-hi algú.

**Contacte bàsic**, la plantilla amb què Monica et fa començar, cobreix el que la majoria de la gent vol guardar. En aquest tutorial la copies, hi afegeixes una secció sobre com vas conèixer cada amic, amb una línia de text i una data, i la fas servir per al Mike Hannigan.

## Què aprendràs

Com es copia una plantilla, es canvia com a esborrany, es publica i després es fa servir per a un contacte nou. @doc(templates.versions) explica per què les plantilles funcionen en versions, i val la pena llegir-ho primer.

## Abans de començar

No necessites res més que el teu compte. Res d’aquest tutorial no canvia cap contacte que ja tinguis.

## Pas 1: Copia Contacte bàsic i posa-li nom

Treballes en una còpia, així que **Contacte bàsic** i tots els contactes que el fan servir es queden com són. Poses nom a la còpia abans de fer-la, perquè el seu identificador, el nom curt de l’adreça, no es pot canviar després.

::::steps
:::step title="Obre les teves plantilles"
Obre la configuració i, a **Contactes i tipus**, tria **Plantilles**. **Contacte bàsic** apareix a **Ve amb Monica**.
:::

:::step title="Copia-la"
A **Contacte bàsic**, tria **Copia**.

::screenshot{label="La pantalla Plantilles, amb Contacte bàsic i Animal bàsic a Ve amb Monica, cadascun amb Copia i Obert" src="1-settings.templates.index.webp"}
:::

:::step title="Posa nom a la còpia"
A **Nom**, canvia **Còpia de Contacte bàsic** per `Amics`. L’**Identificador** es completa mentre escrius i passa a ser `amics`. Tria **Fes la còpia**.

::screenshot{label="El formulari per copiar Contacte bàsic, amb Còpia de Contacte bàsic com a nom i copia-de-contacte-basic com a identificador" src="2-settings.templateCopy.new.webp"}
:::
::::

**Comprova la feina.** Monica diu **S’ha copiat la plantilla.** i obre el constructor d’**Amics**, marcat com a **Esborrany**, amb `amics` a l’adreça. La còpia apareix a **Les teves plantilles**.

## Pas 2: Afegeix la secció Com ens vam conèixer

::::steps
:::step title="Obre la pestanya General"
Al constructor, tria la pestanya **General**.
:::

:::step title="Afegeix una secció"
Tria **Afegeix una secció a General**. Escull-hi una marca, escriu `Com ens vam conèixer` a **Nom de la secció** i tria **Afegeix-ho**.
:::

:::step title="Afegeix una línia de text"
A **Com ens vam conèixer**, tria **Afegeix un camp**. Escriu `On` a **Etiqueta**, tria **Text curt** i tria **Afegeix el camp**.
:::

:::step title="Afegeix una data"
Torna a triar **Afegeix un camp**. Escriu `Quan` a **Etiqueta**, tria **Data** i tria **Afegeix el camp**.

::screenshot{label="La secció Com ens vam conèixer al constructor de l’esborrany d’Amics, amb un camp On de text curt i un camp Quan de data" src="3-settings.templateBuilder.index--draft.webp"}
:::
::::

**Comprova la feina.** **Com ens vam conèixer** és a la pestanya **General** de l’esborrany, amb els seus dos camps. Tria un camp per veure’n la configuració al tauler del costat, com ara **Obligatori** o **Sensible**.

## Pas 3: Publica-la

Un esborrany és invisible per als teus contactes. Publicar-lo en fa una versió que poden fer servir.

::::steps
:::step title="Publica"
Tria **Publica aquesta versió**.
:::
::::

**Comprova la feina.** Monica diu **La versió 1 està publicada.** Ara el constructor diu **Aquesta versió està publicada, així que no es pot canviar**: un canvi posterior comença una versió nova al seu costat.

::screenshot{label="La capçalera de la plantilla Amics després de publicar-la, amb la versió 1 marcada com a publicada i un botó per crear una versió nova" src="4-settings.templateBuilder.index--published.webp"}

## Pas 4: Afegeix el Mike amb ella

::::steps
:::step title="Obre el formulari d’una persona nova"
A la teva caixa forta **Personal**, tria **Persones** i després **Afegeix algú**.
:::

:::step title="Tria la plantilla"
A **De què parteix aquest contacte**, tria **Amics** a **Plantilla**. La llista apareix perquè el teu compte ja té més d’una plantilla de contacte.
:::

:::step title="Escriu el nom"
Escriu `Mike` a **Nom** i `Hannigan` a **Cognom**, i tria **Crea el contacte**.
:::
::::

**Comprova la feina.** S’obre la pàgina del Mike. A la pestanya **General**, **Com ens vam conèixer** t’espera perquè l’omplis. A la secció, tria **Edita**, escriu `Central Perk` i la data, i tria **Desa aquesta secció**.

::screenshot{label="La secció Com ens vam conèixer a la pestanya General del Mike Hannigan, amb Central Perk com a lloc i 6 de març de 2003 com a data" src="5-contacts.show.webp"}

## Què has fet

Has copiat una plantilla, l’has canviada com a esborrany, l’has publicada i has donat forma a un contacte nou. **Contacte bàsic**, i tots els contactes que hi ha, no han canviat.

Si un pas no coincideix amb el que veus:

- **No hi ha la llista Plantilla al formulari del contacte nou.** Només apareix quan tens més d’una plantilla de contacte publicada. Comprova que has publicat **Amics** al pas 3.
- **Es rebutja afegir un camp.** El constructor mostra una versió publicada. Tria **Crea una versió nova** per començar primer un esborrany.

## Passos següents

- @doc(templates.change, "Canvia la plantilla") una altra vegada: el teu proper canvi serà la versió 2.
- @doc(templates.apply-new-version, "Mou un contacte a la versió 2") quan la publiquis.
- Per fer servir **Amics** per a tots els contactes nous d’una caixa forta, tria-la com a plantilla predeterminada a @doc(vaults.settings, "la configuració de la caixa forta").
