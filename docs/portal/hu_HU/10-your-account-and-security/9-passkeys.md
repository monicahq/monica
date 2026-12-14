---
id: security.passkeys
title: Azonosítókulcsok hozzáadása és eltávolítása
description: Adj hozzá azonosítókulcsot a fiókodhoz, nevezd el úgy, hogy felismerd, és távolítsd el, ha már nem használod azt az eszközt.
slug: azonositokulcsok
section: fiok-es-biztonsag
last_updated: 2026-11-01
---

# Azonosítókulcsok hozzáadása és eltávolítása

Az azonosítókulcs a telefonodon, a számítógépeden vagy egy biztonsági kulcson van tárolva, és az ujjlenyomatod, az arcod vagy az eszköz PIN-kódja oldja fel. Nincs mit begépelni, így adathalászattal sem lehet megszerezni. Ha hozzáadtál egyet, @doc(signin.passkey, "bejelentkezhetsz vele").

Az azonosítókulcsokhoz biztonságos kapcsolat kell, vagyis olyan cím, amely `https`-sel kezdődik. Ha nincs, a biztonsági beállítások **Azonosítókulcsok** sora azt írja: **Nem érhető el**, megnyitva pedig megmondja, miért, és semmi mást nem kínál.

## Azonosítókulcs hozzáadása

::::steps
:::step title="Nyisd meg a biztonsági beállításokat"
Nyisd meg a beállításaidat, és válaszd a **Biztonság és hozzáférés** pontot.
:::

:::step title="Add hozzá"
Nyisd meg az **Azonosítókulcsok** részt a **Bejelentkezés** alatt, és válaszd az **Azonosítókulcs hozzáadása** gombot. A Monica előbb megkéri, hogy erősítsd meg, te vagy az.
:::

:::step title="Erősítsd meg az eszközödön"
A böngésző vagy az eszköz kéri, hogy hozd létre az azonosítókulcsot, ujjlenyomattal, arccal vagy a zárjával.
:::
::::

Az azonosítókulcs a listában annak az eszköznek a nevével jelenik meg, amelyen van, mellette azzal, hogy mikor adták hozzá, és mikor használták utoljára. A Monica e-mailt küld neked, amelynek tárgya **Azonosítókulcs került a(z) Monica-fiókodhoz**.

Ha bezárod az eszköz kérését, a Monica ezt mondja: **Nem került hozzáadásra azonosítókulcs. A párbeszédablakot bezárták.** Ha ezen az eszközön már van ilyen, ezt mondja: **Ennek az eszköznek már van itt azonosítókulcsa.**

## Azonosítókulcs átnevezése

Válaszd az **Átnevezés** gombot az azonosítókulcson, írj be egy nevet, amelyet felismersz, például `Munkahelyi laptop`, és válaszd a **Mentés** gombot.

## Azonosítókulcs eltávolítása

Válaszd az **Eltávolítás** gombot az azonosítókulcson, majd megerősítésként még egyszer az **Eltávolítás** gombot. Az az eszköz többé nem jelentkeztet be. A Monica e-mailt küld neked, amelynek tárgya **Azonosítókulcsot távolítottak el a(z) Monica-fiókodból**.

:::warning
Ha ez az utolsó azonosítókulcsod, és a fiókodnak nincs jelszava, az e-mail-címedre küldött hivatkozás lesz az egyetlen bejelentkezési mód. A Monica figyelmeztet, mielőtt eltávolítod. Ha másik belépési módot szeretnél, előbb állíts be jelszót, ahogy a @doc(security.password) megmutatja.
:::

## Bejelentkezés csak azonosítókulccsal

Ha van azonosítókulcsod egy olyan eszközön, amely nálad van, a jelszavadat teljesen eltávolíthatod, így nem marad semmi, amit adathalászattal meg lehetne szerezni. Lásd a @doc(security.password) oldalt.
