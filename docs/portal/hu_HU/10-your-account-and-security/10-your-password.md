---
id: security.password
title: Jelszó módosítása, beállítása vagy eltávolítása
description: Módosítsd a jelszavadat, ha ismered, állíts be egyet, ha a fiókodnak nincs, vagy távolítsd el, és támaszkodj más bejelentkezési módokra.
slug: jelszo
section: fiok-es-biztonsag
last_updated: 2026-12-20
---

# Jelszó módosítása, beállítása vagy eltávolítása

Nyisd meg a beállításaidat, és válaszd a **Biztonság és hozzáférés** pontot. A **Bejelentkezés** alatt nyisd meg a **Jelszó** részt. Megmutatja, mi vonatkozik a fiókodra: egy űrlapot a módosításhoz, egy űrlapot a beállításhoz, vagy egy módot az eltávolításra. Minden módosításhoz meg kell erősítened, hogy te vagy az, a jelszavaddal, egy azonosítókulccsal vagy egy e-mailben küldött hivatkozással, és ezután a Monica alapértelmezés szerint három órára békén hagy.

Olyat válassz, amelyet sehol máshol nem használsz. A hosszú jelszó jobb, mint a bonyolult.

## A jelszó módosítása

::::steps
:::step title="Add meg a jelenlegit"
Írd be a **Jelenlegi jelszó** mezőbe.

::screenshot{label="A biztonsági beállítások Jelszó szakasza, a jelenlegi, az új és a megerősített jelszó mezőivel és egy Mentés gombbal" src="1-settings.security.index.webp"}
:::

:::step title="Add meg az újat"
Írd be az **Új jelszó** mezőbe, majd még egyszer az **Új jelszó megerősítése** mezőbe. Legalább 12 karakter kell hozzá, kis- és nagybetűkkel, egy számmal és egy szimbólummal, és nem lehet olyan jelszó, amely ismert adatszivárgásból származik.
:::

:::step title="Mentsd el"
Válaszd a **Mentés** gombot.
:::
::::

A Monica ezt mondja: **A jelszavadat megváltoztattuk.** Bejelentkezve maradsz, és legközelebb az új jelszót kell begépelned. A Monica e-mailt küld neked, amelynek tárgya **A(z) Monica jelszavad megváltozott**. Az űrlap alatti **Utoljára módosítva** megmondja, mikor módosítottad utoljára.

A jelszó módosítása kijelentkeztet minden más böngészőben, ahol be voltál jelentkezve. A csatlakoztatott alkalmazások és az API-kulcsok tovább működnek.

Ha elfelejtetted a jelenlegi jelszót, kövesd inkább a @doc(signin.forgot-password) oldalt.

## Jelszó beállítása

A külső szolgáltatóval vagy azonosítókulccsal létrehozott fióknak nincs jelszava. A **Jelszó** sor ilyenkor ezt mondja: **Nincs beállítva**, megnyitva pedig: **Ennek a fióknak nincs jelszava.** Egy hozzáadásához írd be az **Új jelszó** és az **Új jelszó megerősítése** mezőbe, ugyanezen szabályok szerint, és válaszd a **Jelszó beállítása** gombot.

A Monica ezt mondja: **A jelszavadat beállítottuk.**, és e-mailt küld neked, amelynek tárgya **Jelszó lett beállítva a(z) Monica-fiókodon**.

## A jelszó eltávolítása

A jelszó az egyetlen dolog, amit valaki adathalászattal meg tud szerezni tőled. Ha azonosítókulccsal vagy külső szolgáltatóval jelentkezel be, nélkülözheted.

::::steps
:::step title="Indítsd el"
Válaszd a **Jelszó eltávolítása** gombot.
:::

:::step title="Erősítsd meg"
Olvasd el a figyelmeztetést, majd válaszd még egyszer a **Jelszó eltávolítása** gombot. Ha meggondolod magad, válaszd a **Jelszavam megtartása** gombot.
:::
::::

A Monica ezt mondja: **A jelszavadat eltávolítottuk.**, és e-mailt küld neked, amelynek tárgya **A(z) Monica jelszavadat eltávolítottuk**. Az azonosítókulcsaid, egy csatlakoztatott szolgáltatás és az e-mail-címedre küldött hivatkozás továbbra is bejelentkeztetnek. Bármikor beállíthatsz újra jelszót.

A lehetőség csak akkor jelenik meg, ha a fiókodnak van másik belépési módja. Egyébként a Monica elutasítja, például így: **Előbb adj hozzá azonosítókulcsot. A jelszó eltávolítása enélkül csak az e-mailben küldött hivatkozást hagyná meg.**
