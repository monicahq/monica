---
id: vaults.settings
title: Canvia el nom, el color, la plantilla predeterminada i les seccions d’una caixa forta
description: Canvia el nom d’una caixa forta, el seu color i la seva descripció, tria la plantilla de la qual parteixen els contactes nous i tria quines seccions mostra.
slug: configuracio-de-la-caixa-forta
section: caixes-fortes
last_updated: 2026-11-25
---

# Canvia el nom, el color, la plantilla predeterminada i les seccions d’una caixa forta

Cada caixa forta té la seva pròpia configuració: com es diu, el seu color, la plantilla de la qual parteixen els contactes nous i quines seccions mostra.

Aquesta configuració és sota la pestanya **General**. La pestanya **Paperera** al costat conté el que has esborrat de la caixa forta: @doc(vaults.trash) ho explica.

Per obrir-la, vés a la caixa forta i tria **Configuració de la caixa forta** a la seva barra lateral.

::screenshot{label="La pantalla Configuració de la caixa forta de la caixa forta Personal, amb Com es diu aquesta caixa forta, De què parteix un contacte nou, Què mostra aquesta caixa forta i Esborra aquesta caixa forta" src="1-vaults.settings.index.webp"}

## Canvia-li el nom o el color

::::steps
:::step title="Canvia els detalls"
A **Com es diu aquesta caixa forta**, canvia el **Nom**, la **Descripció** o el **Color**.
:::

:::step title="Desa"
Tria **Desa els canvis** sota aquest plafó.
:::
::::

Monica diu **S’ha desat la caixa forta.** El nom i el color nous apareixen al selector de caixes fortes i a **Les teves caixes fortes** a l’instant. No canvia res dins de la caixa forta.

## Tria de què parteix un contacte nou

Una plantilla decideix quines pestanyes, seccions i camps conté la pàgina d’un contacte. Cada caixa forta té una plantilla predeterminada per als contactes nous, i **Afegeix algú** la fa servir tret que en triïs una altra al formulari. @doc(concepts.model) explica les plantilles.

::::steps
:::step title="Tria la plantilla"
A **De què parteix un contacte nou**, obre **Plantilla predeterminada**. La llista agrupa les versions publicades de cadascuna de les teves plantilles de contacte, i marca la més nova amb **(última)**.
:::

:::step title="Desa"
Tria **Desa els canvis** sota aquest plafó.
:::
::::

Monica diu **S’ha desat la plantilla.** Només els contactes que afegeixis a partir d’ara en parteixen: els contactes que ja són a la caixa forta conserven la plantilla amb què es van escriure. Per moure’n un a una altra versió, consulta @doc(contacts.edit).

Només les versions publicades apareixen a la llista. Un esborrany en què encara treballes no s’ofereix fins que el publiques.

Si esborres una plantilla que una caixa forta fa servir com a predeterminada, la caixa forta es queda sense. El formulari d’un contacte nou llavors diu **Aquesta caixa forta no té cap plantilla de la qual parteixin els contactes nous.** fins que triïs una altra predeterminada aquí.

## Tria quines seccions mostra la caixa forta

La barra lateral d’una caixa forta té tres seccions sota **Tauler**, **Recordatoris** i **Configuració de la caixa forta**:

| Secció | Què conté |
| --- | --- |
| **Persones** | Els contactes de la caixa forta, els tipus de registres que has inventat i els seus grups |
| **Coses** | Els béns de la caixa forta. Només apareix quan el teu compte té un tipus de bé |
| **Coneixement** | Les notes i les llistes de la caixa forta |

Si no fas servir mai una d’elles en aquesta caixa forta, la pots amagar.

::::steps
:::step title="Gira els interruptors"
A **Què mostra aquesta caixa forta**, desactiva cada secció que no facis servir. La paraula al costat de cada interruptor diu **Visible** o **Amagat**.
:::

:::step title="Desa"
Tria **Desa els canvis** sota aquest plafó.
:::
::::

Monica diu **S’ha desat la caixa forta.** Les seccions amagades surten de la barra lateral d’aquesta caixa forta, i una secció **Persones** amagada també surt de la cerca: les persones d’aquesta caixa forta no es troben des de la seva cerca, ni quan cerques a totes les caixes fortes. Les barres laterals de les teves altres caixes fortes no es veuen afectades.

Amagar una secció no esborra res, i mai no és una manera de mantenir res privat:

- Un contacte, un bé o una nota continuen obrint-se des d’un enllaç, un recordatori o una adreça d’interès.
- L’API i els assistents que connectes continuen llegint i canviant tot el que hi ha a la secció.
- Tornar a activar l’interruptor i desar torna la secció tal com era.

## Passos següents

- @doc(vaults.delete, "Esborra una caixa forta") que ja no necessites.
- @doc(contacts.add, "Afegeix una persona") amb la nova plantilla predeterminada.
