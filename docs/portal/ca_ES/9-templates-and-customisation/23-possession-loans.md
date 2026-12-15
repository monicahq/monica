---
id: customise.possession-loans
title: Registra qui té un bé
description: Registra un bé deixat a algú o que t’han deixat, mira qui el té ara i marca’l com a retornat.
slug: registra-qui-te-un-be
section: plantilles-i-personalitzacio
last_updated: 2026-11-20
---

# Registra qui té un bé

Les coses surten de les teves mans sense canviar de propietari. Una càmera se’n va de vacances amb un amic, un quadre va a un museu per a una exposició, un trepant arriba del veí per a un cap de setmana. La secció **Préstecs** d’un dels teus @doc(customise.possessions, "béns") respon dues preguntes: qui el té ara i quan s’ha de retornar?

El Ross va deixar el seu teclat a la Phoebe el 2 de maig, per a un concert, i ella va prometre retornar-lo abans del 10. És un préstec: deixat a la Phoebe, actiu, amb retorn previst el 10 de maig.

Obre un bé i tria **Préstecs** a la llista de les seves seccions. El nombre que hi ha al costat diu quants préstecs té.

## Préstecs i propietat

Un préstec no canvia mai qui és el propietari del bé, de manera que no afegeix res a les seves @doc(customise.possession-transactions, "transaccions"). Registra una persona, un sentit i alguns dies.

- **Prestat** vol dir que el bé ha sortit de les teves mans. **Prestat de** vol dir que hi ha entrat, de part d’algú altre.
- Un préstec és **Previst**, **Actiu** o **Retornat**. Un bé té com a molt un préstec actiu, perquè no pot ser en dos llocs alhora.
- La persona és un dels teus contactes de la mateixa caixa forta, de manera que el préstec també apareix a la seva pàgina.

## Veure qui el té

Quan un préstec és actiu, un quadre a la part de dalt de la secció diu qui té el bé des de quan, i quan s’ha de retornar. Quan el dia de retorn ja ha passat, diu fa quants dies. Sense cap préstec actiu, la secció diu que ara mateix no està deixat a ningú.

**Tots els préstecs** segueix, el més recent primer, amb quants préstecs hi ha i quants en vas deixar. Cada préstec dona la persona, un estat, el període, la finalitat, i l’estat en què va sortir, l’estat en què va tornar o el dia de retorn, i qualsevol dipòsit. L’estat diu **Ara el té** per a un préstec actiu, **Vençut** quan el dia de retorn ja ha passat, **Previst** o **Retornat**.

## Deixar-lo a algú

::::steps
:::step title="Obre el formulari"
A **Préstecs**, tria **Afegeix un préstec**.

::screenshot{label="La pàgina Préstecs de l’anell de compromís, amb el botó Afegeix un préstec i el préstec a la Rachel Green a la llista com a retornat" src="1-possessions.loans.index.webp"}
:::

:::step title="Digues en quin sentit va"
Tria **Prestat** o **Prestat de** a **Sentit**, i l’**Estat**. Un préstec nou comença com a actiu.
:::

:::step title="Tria la persona"
Escriu un nom a **Contacte** i tria la persona entre els teus contactes d’aquesta caixa forta. Quan no coincideix ningú, tria **Crear** per anotar un contacte nou amb el préstec. Només cal un nom de pila; la resta de la seva pàgina es pot omplir més tard.
:::

:::step title="Afegeix-hi els detalls"
**Començada el** és avui de manera predeterminada. Afegeix el dia del **Retorn previst**, l’estat en què va sortir, un dipòsit i la seva moneda, i una **Finalitat** si val la pena recordar-la. Una línia sota el formulari resumeix el que registra el préstec.

::screenshot{label="El formulari del préstec, omplert amb el préstec de l’anell de compromís a la Rachel Green, amb les dates, els estats i la finalitat" src="2-possessions.loans.edit.webp"}
:::

:::step title="Desa el préstec"
Tria **Afegeix el préstec**.
:::
::::

Un préstec es rebutja quan un altre préstec del mateix bé ja és actiu. Marca primer aquell com a retornat.

## Marcar-lo com a retornat

Quan el bé torna, tria **Marca com a retornat** al quadre o al préstec. El formulari s’obre amb l’estat en **Retornat** i **Retornat el** en avui. Afegeix l’estat en què ha tornat i tria **Desa els canvis**.

## Conservar-lo a la procedència

Alguns préstecs formen part de la història d’un bé: un quadre mostrat en una exposició, un rellotge fotografiat per a un llibre. Marca **Afegeix a la procedència** i el préstec registra un canvi de custòdia a la @doc(customise.possession-provenance, "procedència") quan comença i un altre quan acaba. Editar el préstec manté tots dos al dia, i desmarcar la casella els elimina. Els préstecs personals es poden deixar fora.

## Editar o esborrar un préstec

Tria **Edita** en un préstec per canviar-ne qualsevol cosa. Tria **Esborrar** en un préstec registrat per error.

:::warning
Esborrar un préstec no es pot desfer. Els seus esdeveniments de procedència s’esborren amb ell.
:::

Torna a triar **Esborrar** per confirmar, o **Conserva-ho** per deixar-ho tal com era. La persona es queda als teus contactes. Esborrar un bé n’esborra també els préstecs.

## A la pàgina de la persona

Algú que ha tingut o ha deixat un dels teus béns mostra un quadre **Préstecs** a la seva pàgina, i cada préstec porta al bé. Esborrar aquest contacte conserva el préstec, que aleshores nomena un contacte esborrat. Fusiona dos contactes n’uneix els préstecs, i desfer la fusió els hi torna.

## Des de l’API o d’un assistent

Els préstecs també es poden llistar, registrar, canviar i esborrar amb la [referència de l’API](/docs/api) i amb un assistent connectat, tal com explica la [guia MCP](/docs/mcp).
