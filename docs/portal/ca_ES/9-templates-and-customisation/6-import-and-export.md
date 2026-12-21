---
id: templates.import-export
title: Comparteix una plantilla com a fitxer
description: Exporta una plantilla o una secció com a fitxer i importa-la a un altre compte o a una altra instància.
slug: comparteix-una-plantilla-com-a-fitxer
section: plantilles-i-personalitzacio
last_updated: 2026-12-20
---

# Comparteix una plantilla com a fitxer

Exporta una plantilla o una sola secció com a fitxer, i importa’l a un altre compte, a monicahq.com o a qualsevol altra instància. Fes-ho servir per portar una plantilla que has fet a un compte nou, per donar-la a una persona, o per guardar una còpia d’una estructura que t’ha costat deixar a punt.

## Què conté un fitxer

Un fitxer només conté l’estructura: cada pàgina, secció i camp, en l’ordre en què els has posat, i les llistes de valors d’on trien els camps. Mai no conté contactes, notes, recordatoris, fitxers ni fotos. Un camp anomenat **Sobrenom** s’exporta; els sobrenoms que hi has escrit, no.

:::note
Les etiquetes sí que viatgen. Si has posat a un camp el nom d’algú, canvia-li el nom abans que el fitxer surti.
:::

## Exporta una plantilla

Només es pot exportar una plantilla que tingui una versió publicada.

::::steps
:::step title="Obre la pantalla de compartició"
Obre la plantilla a la configuració, obre el menú de **Crea una versió nova** i tria **Comparteix al mercat**, que diu **Exporta la plantilla** quan el mercat no és obert al teu compte. La pantalla **Comparteix Amics**, amb el nom de la teva plantilla, ofereix dues maneres de compartir.
:::

:::step title="Obre el fitxer"
A **Exporta un fitxer**, tria **Mira què hi ha a dins** per llegir primer el fitxer, o **Exporta la plantilla** per anar-hi directament.

::screenshot{label="La pantalla Comparteix de Contacte bàsic, amb Exporta un fitxer, Publica al mercat i El que no surt mai, sigui quina sigui la via" src="1-settings.templateShare.index.webp"}
:::

:::step title="Guarda’l"
Tria **Baixa el fitxer** per desar-lo, o **Copia al porta-retalls**.
:::
::::

El fitxer és un fitxer JSON amb el nom de la plantilla i de la seva versió, com ara `amics-v1.json`.

## Exporta una secció

Una secció publicada pot viatjar sola, per afegir-la a una plantilla que algú ja té. A la secció, al constructor, tria **Comparteix aquesta secció** i després exporta-la de la mateixa manera.

## Importa una plantilla

::::steps
:::step title="Obre la pantalla d’importació"
A **Plantilles**, tria **Importa un fitxer**.
:::

:::step title="Enganxa el fitxer"
Obre el fitxer `.json` en un editor de text, copia’l sencer i enganxa’l a **El fitxer**, amb les claus de fora incloses.

::screenshot{label="La pantalla Importa una plantilla, amb el quadre per enganxar el fitxer i el botó Comprova aquest fitxer" src="2-settings.templateImport.new.webp"}
:::

:::step title="Comprova’l"
Tria **Comprova aquest fitxer**. Monica el llegeix sense importar res, i diu **Aquest fitxer es pot importar**, amb el nom que tindrà, la seva estructura i les llistes de valors que porta, o **Aquest fitxer no es pot importar**, amb el motiu.
:::

:::step title="Importa’l"
Tria **Importa-ho com a esborrany**.
:::
::::

Monica diu **S’ha importat la plantilla.** Arriba com a esborrany, i no s’ofereix res a cap contacte fins que la publiquis, com mostra @doc(templates.change). Importar no toca mai cap contacte que ja tinguis.

## Quan el fitxer es troba amb el que ja tens

- **El nom** es conserva tal com és, fins i tot si ja tens una plantilla amb aquest nom. L’identificador rep un número si ja està ocupat, com ara `amics-2`.
- **Una llista de valors** que ja tens, amb la mateixa clau, es reutilitza en lloc de crear-la dues vegades.
- **Un tipus de perfil** que ja tens es reutilitza. Un que falta es crea.
- **Les seccions** sempre es creen de nou.

## Importa una secció

Una secció s’importa a la pàgina d’un esborrany. Obre l’esborrany al constructor, ves a la pàgina a la qual pertany i tria **Importa una secció**. La resta funciona com amb una plantilla: enganxa, comprova, i després **Posa-ho en aquesta pàgina**. Queda al final de la pàgina.

## Passos següents

- Llegeix @doc(marketplace.overview) sobre com compartir amb tothom.
