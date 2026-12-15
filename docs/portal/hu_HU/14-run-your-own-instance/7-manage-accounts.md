---
id: admin.accounts
title: Fiókok kezelése
description: Keress meg egy fiókot a rendszergazdai területen, módosítsd a tárhelykorlátját vagy az élethosszig tartó hozzáférését, akadályozd meg, hogy a tulajdonosa bejelentkezzen, kapcsolj át neki egy kapcsolót, vagy töröld véglegesen.
slug: fiokok-kezelese
section: sajat-peldany-uzemeltetese
last_updated: 2026-12-05
---

# Fiókok kezelése

A rendszergazdai területről bármelyik fiókot megkeresheted a példányodon, és műveletet végezhetsz rajta. Ez az oldal sorra veszi, mit tehetsz, és mit változtat az a fiók tulajdonosa számára.

*A példány rendszergazdáinak.*

Azt látod, mi egy fiók, soha nem azt, mi van a széfjeiben. A @doc(admin.overview) elmagyarázza ezt a határt. Minden, amit itt teszel, bekerül a rendszergazdai naplóba, a te neved mellé.

## Keress meg egy fiókot

A rendszergazdai területen válaszd a **Fiókok** lehetőséget. A lista minden fiókot mutat, a legújabbtól kezdve, alapértelmezés szerint oldalanként 20-at. Minden sor megadja a személy nevét és címét, a csatlakozása napját, és a „kikapcsolva” vagy „törölve” jelölést, ha ez érvényes.

Írd be egy cím vagy név egy részét a **Cím vagy név** mezőbe, majd válaszd a **Megkeresés** lehetőséget. A listát tovább szűkítheted:

- **Állapot**: bejelentkezni képes fiókok, kikapcsolt fiókok, olyanok, amelyek személyét törölték, vagy olyanok, amelyeken senki nincs.
- **Regisztráció**: az elmúlt 7 nap, 30 nap vagy 12 hónap.
- **Kapcsoló**: azok a fiókok, amelyekre egy adott kapcsoló be van kapcsolva.
- **Hozzáférés**: hogyan rendelkezik a fiók a teljes termékkel. Ez a szűrő hiányzik az önállóan üzemeltetett példányon, amely senkit nem számláz.

A **Törlés** visszahozza a teljes listát. Egy fiók megnyitásához válaszd ki a nevét.

## Olvasd el a fiók oldalát

**A fiók** megmutatja, mikor jött létre, hány széfet és névjegyet tart, és hol fut. **A személy** megmutatja a nevét, a címét és hogy meg van-e erősítve, hogyan jelentkezik be, be van-e kapcsolva a kétlépcsős hitelesítés, és mikor jelentkezett be utoljára.

Az olyan példányon, amely számláz, egy **Számlázás** panel megmutatja, mit fizet a fiók. Az önállóan üzemeltetett példány nem mutatja.

:::note
Egy példány csak akkor számít önállóan üzemeltetettnek, ha a `MONICA_SELF_HOSTED` be van kapcsolva, és az alapértelmezett érték a kikapcsolt. Amíg nem kapcsolod be, a példányod méri a tárhelyet, és mutatja a számlázási képernyőket. Lásd a @doc(hosting.configuration) oldalt.
:::

Ha a fiók a sajátod, egy üzenet ezt jelzi. A saját tárhelykorlátodat és élethosszig tartó hozzáférésedet módosíthatod, de innen nem kapcsolhatod ki és nem törölheted magad.

## Módosítsd a tárhelykorlátot

A **Korlátok és hozzáférés** alatt a **Tárhely** sor megmutatja, mennyit tart a fiók, és a korlátját, ha van neki.

::::steps
:::step title="Nyisd meg az űrlapot"
Válaszd a **Korlát módosítása** lehetőséget.
:::

:::step title="Írd be a korlátot"
Írd be az új korlátot a **Korlát bájtban** mezőbe. Hagyd üresen, ha egyáltalán nincs korlát.
:::

:::step title="Mentsd el"
Válaszd **A korlát mentése** lehetőséget.
:::
::::

Az a korlát, amely kisebb annál, amit a fiók már tart, nem töröl semmit. Elutasítja a következő feltöltést, amíg a fiók újra a korlát alá nem kerül. A @doc(reference.limits) felsorolja a korlátokat, amelyekkel egy fiók indul.

Az önállóan üzemeltetett példányon egyetlen fiókot sem mérnek. A sor ezt mutatja: „nincs korlát”, és bár a gomb ott van, az elmentett szám nem érvényesül.

## Adj vagy vonj vissza élethosszig tartó hozzáférést

Az élethosszig tartó hozzáférés a teljes terméket adja a fióknak, fizetés és számla nélkül, mintha megtörtént volna az egyszeri vásárlás.

Az **Élethosszig tartó hozzáférés** sorban válaszd az **Élethosszig tartó hozzáférés megadása** lehetőséget, majd a **Megadás** gombot. Azonnal érvénybe lép.

A visszavonásához válaszd az **Élethosszig tartó hozzáférés visszavonása** lehetőséget, majd a **Visszavonom** gombot. A fiók visszakerül az ingyenes csomagra. Ha a hozzáférést megvásárolták, a rendelés a nyilvántartásban marad, visszatérítettként jelölve. Semmi nem törlődik.

Az önállóan üzemeltetett példányon az ingyenes csomag korlátai senkire nem vonatkoznak, így a gombok ott vannak, de a megadás semmit nem változtat a személy számára.

## Kapcsolj ki egy fiókot

A kikapcsolás megakadályozza, hogy egy személy használja a Monicát, anélkül hogy bármit törölne. Akkor használd, ha valakit ki kell zárnod, és lehet, hogy később visszaengednéd.

:::warning
A kikapcsolás azonnal kizárja a személyt, minden eszközön és minden kulcson keresztül. Semmi nem törlődik, és bármikor visszavonhatod.
:::

Az **Ennek a fióknak a kikapcsolása** alatt válaszd a **Fiók kikapcsolása** lehetőséget, majd **A felhasználó kikapcsolása** gombot. Ettől a pillanattól:

- Nem tud bejelentkezni, sem jelszóval, sem e-mailben küldött hivatkozással, sem azonosítókulccsal, sem külső szolgáltatóval, például a Google-lel.
- A nyitva lévő munkamenete a következő kattintásnál leáll, és a bejelentkezési oldalra irányítja.
- Az @doc(security.api-keys, "API-kulcsait") elutasítja a rendszer. Ez azokat az eszközöket is érinti, amelyek CardDAV-on szinkronizálják a névjegyeket, mert azok API-kulcsot használnak.
- A @doc(security.assistants, "csatlakoztatott asszisztenseit") és a @doc(security.mobile-app, "mobilalkalmazást") is elutasítja a rendszer.

A széfjei, névjegyei, API-kulcsai és kapcsolatai mind a helyükön maradnak. Egyiket sem vonják vissza.

A visszavonáshoz nyisd meg a fiókot, válaszd a **Fiók újraaktiválása** lehetőséget, majd **A felhasználó újraaktiválása** gombot. Újra be tud jelentkezni, a kulcsai és kapcsolatai pedig a korábbiak szerint működnek.

## Kapcsolj át egy kapcsolót egy fiókra

A fiók oldalának **Funkciókapcsolók** szakasza minden kapcsolót felsorol a **Bekapcsolás** vagy **Kikapcsolás** lehetőséggel. Az itt átkapcsolt kapcsoló csak erre a fiókra érvényes, amíg valaki át nem kapcsolja minden fiókra. A @doc(admin.flags) elmagyarázza, mire valók a kapcsolók.

## Törölj egy fiókot

A törlés eltávolítja a fiókot és mindent, ami benne van: minden széfet, minden névjegyet, minden általa tárolt fájlt, minden API-kulcsot és minden munkamenetet. Az olyan példányon, amely számláz, a futó előfizetés előbb megáll, és a már kifizetett napokat nem téríti vissza.

Bármelyik fiókot törölheted, kivéve a sajátodat. A tiéd törléséhez lásd a @doc(account.delete) oldalt.

:::warning
A fiók törlése nem vonható vissza. Utána semmi nem állítható helyre, sem általad, sem a személy által. Ha csak ki kell zárnod valakit, inkább kapcsold ki a fiókot.
:::

::::steps
:::step title="Nyisd meg a megerősítést"
A fiók oldalának alján, az **Ennek a fióknak a törlése** alatt válaszd a **Fiók törlése** lehetőséget.
:::

:::step title="Írd be a címet"
Az **E-mail-cím** mezőbe írd be a fiók címét pontosan úgy, ahogy a párbeszédablak mutatja, például `rachel.green@fortunata.example`. A nagybetűk nem számítanak. Ha senki nincs a fiókon, a párbeszédablak helyette a **Fiók száma** értéket kéri.
:::

:::step title="Erősítsd meg"
Válaszd **A fiók törlése** lehetőséget. Visszakerülsz a listához, ezzel az üzenettel: „A fiók törölve lett.”
:::
::::

A rendszergazdai napló megőrzi a fiók számát, és semmi mást arról, kié volt. Ha valami elromlik, például a Stripe nem érhető el az előfizetés leállításához, semmi nem törlődik, és a párbeszédablak azt mondja, hogy próbáld újra.
