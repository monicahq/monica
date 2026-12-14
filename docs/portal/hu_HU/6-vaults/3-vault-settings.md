---
id: vaults.settings
title: Széf nevének, színének, alapértelmezett sablonjának és szakaszainak módosítása
description: Nevezz át egy széfet, módosítsd a színét és a leírását, válaszd ki a sablont, amelyből az új névjegyek indulnak, és válaszd ki, mely szakaszokat mutassa.
slug: szef-beallitasai
section: szefek
last_updated: 2026-11-25
---

# Széf nevének, színének, alapértelmezett sablonjának és szakaszainak módosítása

Minden széfnek saját beállításai vannak: hogy hívják, milyen színű, melyik sablonból indulnak az új névjegyek benne, és mely szakaszokat mutatja.

Ezek a beállítások az **Általános** fül alatt vannak. Mellette a **Kuka** fül azt tartalmazza, amit töröltél a széfből: a @doc(vaults.trash) elmagyarázza.

Megnyitásukhoz menj a széfhez, és válaszd az oldalsávjában a **Széf beállításai** pontot.

::screenshot{label="A Személyes széf Széf beállításai képernyője a Hogy hívják ezt a széfet, a Miből indul egy új névjegy, a Mit mutat ez a széf és a Ennek a széfnek a törlése résszel" src="1-vaults.settings.index.webp"}

## Nevezd át vagy módosítsd a színét

::::steps
:::step title="Módosítsd az adatokat"
A **Hogy hívják ezt a széfet** részben módosítsd a **Név**, a **Leírás** vagy a **Szín** mezőt.
:::

:::step title="Mentsd el"
Válaszd a **Módosítások mentése** gombot a panel alatt.
:::
::::

A Monica kiírja: **A széf mentve.** Az új név és szín azonnal megjelenik a széfváltóban és **A széfjeid** között. A széfben semmi sem változik.

## Válaszd ki, miből induljon egy új névjegy

A sablon dönti el, milyen füleket, szakaszokat és mezőket tartalmaz egy névjegy oldala. Minden széfnek van egy alapértelmezett sablonja az új névjegyekhez, és a **Valaki hozzáadása** ezt használja, hacsak nem választasz másikat az űrlapon. A @doc(concepts.model) elmagyarázza a sablonokat.

::::steps
:::step title="Válaszd ki a sablont"
A **Miből indul egy új névjegy** részben nyisd meg az **Alapértelmezett sablon** listát. A lista csoportosítja a névjegysablonjaid közzétett verzióit, és a legújabbat **(legutóbbi)** jelöléssel látja el.
:::

:::step title="Mentsd el"
Válaszd a **Módosítások mentése** gombot a panel alatt.
:::
::::

A Monica kiírja: **A sablon mentve.** Csak a mostantól hozzáadott névjegyek indulnak belőle: a széfben már lévő névjegyek megtartják azt a sablont, amelyen íródtak. Hogy egyiküket másik verzióra helyezd, lásd a @doc(contacts.edit) oldalt.

Csak a közzétett verziók jelennek meg a listában. A piszkozat, amelyen még dolgozol, nem szerepel a listában, amíg nem teszed közzé.

Ha törölsz egy sablont, amelyet egy széf alapértelmezettként használ, a széf alapértelmezett nélkül marad. Az új névjegy űrlapja ekkor ezt írja: **Ennek a széfnek nincs sablonja, amelyből az új névjegyek indulhatnak**, amíg itt másik alapértelmezettet nem választasz.

## Válaszd ki, mely szakaszokat mutassa a széf

A széf oldalsávjának három szakasza van az **Áttekintés**, az **Emlékeztetők** és a **Széf beállításai** alatt:

| Szakasz | Mit tartalmaz |
| --- | --- |
| **Emberek** | A széf névjegyei, az általad létrehozott rekordfajták és a csoportjai |
| **Tárgyak** | A széf vagyontárgyai. Csak akkor jelenik meg, ha a fiókodban van javaktípus |
| **Tudástár** | A széf jegyzetei és listái |

Ha ebben a széfben soha nem használod valamelyiket, elrejtheted.

::::steps
:::step title="Állítsd át a kapcsolókat"
A **Mit mutat ez a széf** részben kapcsold ki az egyes szakaszokat, amelyeket nem használsz. Az egyes kapcsolók melletti szó **Látható** vagy **Rejtett**.
:::

:::step title="Mentsd el"
Válaszd a **Módosítások mentése** gombot a panel alatt.
:::
::::

A Monica kiírja: **A széf mentve.** A rejtett szakaszok kikerülnek ennek a széfnek az oldalsávjából, és a rejtett **Emberek** szakasz a keresésből is kikerül: ennek a széfnek az emberei nem találhatók meg a keresésében, és akkor sem, amikor minden széfben keresel. A többi széfed oldalsávját ez nem érinti.

Egy szakasz elrejtése semmit sem töröl, és soha nem mód arra, hogy valamit titokban tarts:

- Egy névjegy, egy vagyontárgy vagy egy jegyzet továbbra is megnyílik hivatkozásból, emlékeztetőből vagy könyvjelzőből.
- Az API és a csatlakoztatott asszisztensek továbbra is olvasnak és módosítanak mindent a szakaszban.
- A kapcsoló visszakapcsolása és mentése úgy hozza vissza a szakaszt, ahogy volt.

## Következő lépések

- @doc(vaults.delete, "Töröld a széfet"), amelyre már nincs szükséged.
- @doc(contacts.add, "Adj hozzá egy embert") az új alapértelmezettel.
