---
id: admin.first-administrator
title: Nevezd ki magad rendszergazdának
description: Jelöld ki a példányod első rendszergazdáját a parancssorból, majd adj és vonj vissza rendszergazdai hozzáférést a rendszergazdai területről.
slug: nevezd-ki-magad-rendszergazdanak
section: sajat-peldany-uzemeltetese
last_updated: 2026-12-05
---

# Nevezd ki magad rendszergazdának

Egy új példánynak nincs rendszergazdája. Ez az oldal megmutatja, hogyan jelölheted ki az elsőt a parancssorból, és hogyan adhatod ugyanezt a hozzáférést valaki másnak, illetve hogyan veheted vissza később.

*Önállóan üzemeltetett példány üzemeltetőinek.*

## Miért kell hozzá parancs

Senki nem lesz rendszergazda attól, hogy regisztrál, még az első fiókot létrehozó sem. Amíg nem futtatod az alábbi parancsot, a @doc(admin.overview, "rendszergazdai terület") mindenkinek azt válaszolja: „nem található”.

A parancs csak olyan fiókon működik, amely már létezik, ezért a sajátodat előbb létrehozod, ugyanúgy, ahogy bárki más.

:::note
Az egyetlen kivétel a példafiók. Ha egy nem éles példányon feltöltöd az adatbázist mintaadatokkal, az létrehozza Monica Gellert, és rendszergazdává teszi.
:::

## Jelöld ki az első rendszergazdát

::::steps
:::step title="Hozd létre a fiókodat"
Nyisd meg a példányodat egy böngészőben, és regisztrálj. A @doc(start.create-account) végigvezet rajta.
:::

:::step title="Futtasd a parancsot"
A szerveren, abban a mappában, ahová a Monica telepítve van, futtasd a parancsot azzal a címmel, amellyel regisztráltál:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

Az `--email` az egyetlen opció. A cím nagybetűi nem számítanak.
:::

:::step title="Nyisd meg a rendszergazdai területet"
Töltsd újra a Monicát a böngészőben. A felső sávban, a **Fiókbeállítások** mellett most megjelent egy **Rendszergazdai terület** gomb. Válaszd ki.
:::
::::

Ha sikerült, a parancs a nevedet adja vissza:

```
Monica Geller now administers this instance.
```

Két esetben utasítja el, és egyikben sem változtat semmit:

| A parancs válasza | Mit jelent |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Egyetlen fiókhoz sem tartozik ez a cím. Ellenőrizd a helyesírást, vagy előbb regisztrálj. |
| `Monica Geller already administers this instance.` | Ez a személy már rendszergazda. |

## Adj rendszergazdai hozzáférést valaki másnak

Ha egyszer bent vagy, már nincs szükséged a parancssorra. A személynek már rendelkeznie kell fiókkal a példányodon, mert senkit nem hívunk meg kívülről a rendszergazdai területre.

::::steps
:::step title="Nyisd meg a rendszergazdák listáját"
A rendszergazdai területen válaszd a **Rendszergazdák** lehetőséget.
:::

:::step title="Indítsd el a megadást"
A **Rendszergazda hozzáadása** alatt válaszd a **Rendszergazdai hozzáférés megadása** lehetőséget.
:::

:::step title="Nevezd meg a személyt"
Írd be a fiókja címét **A címe** mezőbe, majd válaszd a **Megadás** lehetőséget.
:::
::::

A következő oldaltól látja a **Rendszergazdai terület** gombot. A lista megmutatja, ki adta meg a hozzáférést, és mikor. Az első rendszergazdánál ez áll: „a konzolról kijelölve”.

Mielőtt megadod, tudd, mit adsz. Egy rendszergazda bármelyik fiókot megkeresheti, kikapcsolhatja vagy törölheti, és módosíthatja, hogyan viselkedik az egész példány. Azt nem láthatja, mi van egy széfben. A határait a @doc(admin.overview) írja le.

Ha a címhez senki nem tartozik, az űrlap ezt válaszolja: „Ezen a példányon senki nem használja ezt a címet.”

## Vedd el a rendszergazdai hozzáférést

:::warning
A hozzáférés visszavonása azonnal érvénybe lép. A személy a rendszergazdai terület minden képernyőjét elveszíti, azt is, amelyik már nyitva van nála.
:::

A **Rendszergazdák** képernyőn válaszd a személy melletti **Visszavonás** lehetőséget, majd a **Visszavonom** gombot. A saját fiókja és minden benne lévő úgy marad, ahogy volt. A hozzáférést később újra megadhatod.

Két szabály védi meg a példányt attól, hogy elveszítse az utolsó rendszergazdáját:

- A saját hozzáférésedet nem vonhatod vissza. A te sorodban ez áll: **Ez te vagy**, és nincs mellette gomb. Ezt egy másik rendszergazdának kell megtennie.
- Amíg csak egy rendszergazda szerepel a listán, senkinél nem jelenik meg **Visszavonás** gomb, és a képernyő ezt mondja: „Ezen a példányon egy rendszergazda van, így senkitől nem vonható vissza a hozzáférés. Előbb add meg egy második személynek.”

Ha valaha elveszíted a hozzáférést az egyetlen rendszergazdai fiókhoz, futtasd újra a parancsot egy másik fiókra.

## Ha egy rendszergazdát kikapcsolnak

Az a rendszergazda, akinek a fiókját kikapcsolták (lásd a @doc(admin.accounts) oldalt), nem tud bejelentkezni, ezért nem éri el a rendszergazdai területet. Rajta marad a **Rendszergazdák** listán, **Nem tud bejelentkezni** jelöléssel. A hozzáférése megmarad, nem vonódik vissza: amint a fiókját újra bekapcsolják, megint működik.

A saját fiókodat sem kapcsolhatod ki, ugyanezen okból.

Ezután olvasd el a @doc(admin.overview) oldalt, hogy lásd, melyik terület mit csinál, majd nézd át a @doc(admin.configuration, "példány beállításait").
