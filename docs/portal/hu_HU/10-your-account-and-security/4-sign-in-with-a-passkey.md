---
id: signin.passkey
title: Bejelentkezés azonosítókulccsal
description: Jelentkezz be ujjlenyomattal, arccal vagy az eszköz zárjával jelszó helyett, és nézd meg, mit próbálj ki, ha az azonosítókulcs kérése nem sikerül.
slug: bejelentkezes-azonositokulccsal
section: fiok-es-biztonsag
last_updated: 2026-09-29
---

# Bejelentkezés azonosítókulccsal

Az azonosítókulcs a telefonoddal, a számítógépeddel vagy egy biztonsági kulccsal jelentkeztet be, ujjlenyomattal, arccal vagy az eszköz saját zárjával. Nincs mit begépelni, és nincs mit ellopni. Előbb hozzá kell adnod egyet, ahogy a @doc(security.passkeys) megmutatja.

::::steps
:::step title="Indítsd el"
A bejelentkezési képernyőn válaszd a **Bejelentkezés azonosítókulccsal** lehetőséget.
:::

:::step title="Erősítsd meg az eszközödön"
A böngésző vagy az eszköz megerősítést kér, ujjlenyomattal, arccal vagy a zárjával. Ha megkérdezi, melyiket használd, válaszd a Monicához tartozó azonosítókulcsot.
:::
::::

Be vagy jelentkezve, és a Monica e-mailt küld neked, amelynek tárgya **Azonosítókulccsal jelentkeztél be ide: Monica**.

Azonosítókulcs után a Monica nem kér kétlépcsős kódot. Az azonosítókulcs már egyszerre két dolgot bizonyít: hogy nálad van az eszköz, és hogy fel tudod oldani.

## Ha nem működik

- **Nincs azonosítókulcs-gomb, vagy az „Az azonosítókulcsokhoz biztonságos kapcsolat kell” üzenet látszik.** Az azonosítókulcsok csak biztonságos kapcsolaton működnek, vagyis olyan címen, amely `https`-sel kezdődik. Kérdezd meg azt, aki a Monicádat üzemelteti.
- **Senki nem lett bejelentkeztetve. A párbeszédablakot bezárták.** Bezártad az eszköz kérését. Válaszd újra a **Bejelentkezés azonosítókulccsal** lehetőséget.
- **Ez az azonosítókulcs itt nem használható.** Az azonosítókulcs másik webhelyhez vagy másik fiókhoz tartozik.
- **Ez nem működött.** Próbáld újra, vagy jelentkezz be a jelszavaddal vagy egy hivatkozással.

Az a böngésző vagy eszköz, amely nem támogatja az azonosítókulcsokat, nem mutatja a gombot. Használj másik belépési módot.
