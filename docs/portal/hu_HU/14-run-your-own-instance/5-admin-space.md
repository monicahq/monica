---
id: admin.overview
title: Mire való a rendszergazdai terület
description: Értsd meg, mit tehet egy rendszergazda a rendszergazdai területen, mit tartalmaz mindegyik terület, mi marad elérhetetlen, és hogyan kerül feljegyzésre minden művelet.
slug: rendszergazdai-terulet
section: sajat-peldany-uzemeltetese
last_updated: 2026-12-20
---

# Mire való a rendszergazdai terület

A rendszergazdai területen a példányra mint egészre vigyázol: a rajta lévő fiókokra, arra, amit az emberek beküldenek, a beállításaira és a döntéseinek naplójára. Ez az oldal elmagyarázza, mit csinál mindegyik terület, és mit nem tehet soha egy rendszergazda.

*A példány rendszergazdáinak.*

## A példány, nem a széfek

A Monicán mindenkinek saját fiókja van, és amit abban tárol, az egyedül az övé. A rendszergazda a saját fiókja mellett egy további jogkörrel rendelkezik: a példányt irányíthatja. Ez az egyetlen megemelt jogkör a Monicában.

A felső sáv **Rendszergazdai terület** gombjával lépsz be, a saját fiókodba pedig a **Kilépés a rendszergazdai területről** lehetőséggel térsz vissza. Amíg bent vagy, egy sáv emlékeztet: „A példányt nézed, nem a saját fiókodat. Minden itt végzett módosítás a példány összes fiókjára érvényes.”

Az első belépéshez lásd a @doc(admin.first-administrator) oldalt.

## A területek

A rendszergazdai terület az **Áttekintés** oldalon nyílik meg. Megszámolja, mit tart a példány a telepítése óta (fiókokat, embereket, széfeket, névjegyeket, tárhelyet és elküldött e-maileket), hány piactéri beküldés vár döntésre, hányan jelentkeztek be vagy regisztráltak mostanában, és mi lett a példány által küldött e-mailekkel: kézbesítve, visszapattanva, spamnek jelölve vagy még úton. Az **Újraszámolás** frissíti az adatokat.

A többi terület aszerint van csoportosítva, mit csinálsz bennük.

A **Kezelendő** azt tartalmazza, ami döntésre vár:

- **Piactér-felülvizsgálat**: a @doc(marketplace.overview, "piactérre") beküldött sablonok, amelyeket jóváhagysz vagy elutasítasz. Lásd a @doc(admin.moderation) oldalt.
- **Ügynökjelentések**: azok a problémák, amelyekkel MI-ügynökök találkoztak valakinek a fiókjában dolgozva, mindegyik azzal, amit kértek tőlük, és azzal a javítással, amelyet az ügynök javasol.
- **Várólista**: azok a címek, amelyeket a látogatók hagytak hátra, hogy fiókra várjanak, amíg a regisztráció zárva van. Ha beengedsz valakit, ő e-mailben kap egy hivatkozást a fiókja létrehozásához.

Az **Emberek** azt tartalmazza, ki van a példányon:

- **Fiókok**: megkeresel egy fiókot, módosítod a korlátait, kikapcsolod vagy törlöd. Lásd a @doc(admin.accounts) oldalt.
- **Rendszergazdák**: mindenki, aki eléri a rendszergazdai területet, és a hely, ahol ezt a hozzáférést megadhatod vagy visszavonhatod.

A **Példány** azt tartalmazza, hogyan működik a példány:

- **Példány beállításai**: ami a példányt irányítja, a szerver érintése nélkül módosítva. Lásd a @doc(admin.configuration) oldalt.
- **Keresőmotor**: melyik keresőmotort használja a példány, válaszol-e, és mit tartalmaz mindegyik index.
- **Számlázás**: tud-e a példány fizetést fogadni a Stripe-on keresztül, és mit hozott a számlázás. Az önállóan üzemeltetett példány nem fogad fizetést, ezért itt a képernyőn nincs mit mutatni.
- **Funkciókapcsolók**: a még fejlesztés alatt álló képességek, minden fiókra vagy egyetlen fiókra bekapcsolva. Lásd a @doc(admin.flags) oldalt.
- **Rendszergazdai napló**: a rendszergazdai területen végzett minden művelet feljegyzése.

A @doc(admin.other-areas) azokat a területeket tárgyalja, amelyeknek nincs saját oldaluk.

## Csak bekapcsolva megjelenő területek

Két terület hiányzik, amíg a mögöttük lévő képesség nincs bekapcsolva. Mindkettő alapértelmezés szerint ki van kapcsolva.

- A **Támogatási kérések** a **Kezelendő** alatt jelenik meg, ha az emberek a Monicán belülről írhatnak a rendszergazdáknak. Itt olvasod el és válaszolod meg az egyes kéréseket. A `MONICA_SUPPORT_ENABLED` kapcsolja be.
- A **Változásnapló-visszajelzések** akkor jelenik meg, ha a példány mutatja az Újdonságokat. Itt vannak a hozzászólások és a szavazatok, amelyeket az emberek ott hagytak. A `MONICA_CHANGELOG_ENABLED` kapcsolja be, vagy a **Példány beállításai** képernyőről.

Amíg az egyik ki van kapcsolva, a képernyői „nem található” választ adnak, még egy rendszergazdának is. A @doc(hosting.configuration) mindkét beállítást felsorolja.

## Amit egy rendszergazda soha nem tehet

A Monica megígéri az embereknek, hogy az, amit az életükről rögzítenek, az övék marad. A rendszergazdai terület ezen ígéret köré épül.

- Elolvasni, mi van egy széfben. Azt látod, mi egy fiók: ki van rajta, hogyan jelentkeznek be, hány széfet és névjegyet tart, mennyi tárhelyet használ. Soha nem látsz egy széfben tárolt névjegyet, jegyzetet, mezőt vagy fájlt, és egyetlen képernyő sem hivatkozik ilyenre. Ami eljut hozzád, az az, amit egy személy elküldeni választott: egy támogatási kérés szövege és fájljai, és egy ügynökjelentés, amelyet az ügynök a széfből vett nevek és részletek nélkül fogalmaz meg.
- Bejelentkezni valaki más nevében. A rendszergazdai területen nincs mód arra, hogy egy másik személy nevében lépj fel, vagy megnyisd a fiókját.
- Magadnak hozzáférést adni, vagy elvenni magadtól. A hozzáférés egy másik rendszergazdától vagy a parancssorból jön, és csak egy másik rendszergazda vonhatja vissza.
- Innen kikapcsolni vagy törölni a saját fiókodat. Ez megakadályozza, hogy egy rendszergazda véletlenül kizárja magát.
- Módosítani a naplót. A rendszergazdai naplóban semmi nem szerkeszthető vagy távolítható el.

A @doc(concepts.privacy) ugyanezt a határt a példányodat használó emberek oldaláról magyarázza el.

## Ki érheti el

Csak egy olyan rendszergazda, aki be tud jelentkezni. Mindenki másnak a rendszergazdai terület minden címe „nem található” választ ad, mintha nem is létezne: egy látogatónak, egy hétköznapi fiókkal rendelkező személynek, és egy rendszergazdának, akinek a fiókját kikapcsolták.

Néhány módosítás kéri, hogy előbb erősítsd meg, hogy te vagy az, jelszóval, azonosítókulccsal vagy e-mailben küldött hivatkozással, mert minden fiókot érintenek: egy példánybeállítás módosítása, egy kapcsoló bekapcsolása minden fiókra, és egy keresési index újraépítése.

## A rendszergazdai napló

A rendszergazdai területen végzett minden művelet bekerül a **Rendszergazdai napló** bejegyzései közé, a legújabbtól kezdve, azzal, hogy ki és mikor végezte. A bejegyzések napok szerint vannak csoportosítva. A naplót leszűkítheted egy rendszergazdára, és egy fiók oldalán van egy gomb, **A fiók naplójának megtekintése**, amely arra a fiókra szűkíti le.

A napló feljegyzi:

- egy piactéri beküldés jóváhagyását vagy elutasítását;
- egy fiók kikapcsolását, újra bekapcsolását vagy törlését, valamint a tárhelykorlátjának vagy élethosszig tartó hozzáférésének módosítását;
- a rendszergazdai hozzáférés megadását vagy visszavonását, a parancssorból is;
- egy példánybeállítás módosítását vagy visszaállítását, és a Telegram-bot regisztrálását;
- egy kapcsoló átállítását, egy fiókra vagy minden fiókra;
- egy keresési index újraépítésének indítását, és a Stripe-katalógus újraolvasását;
- egy támogatási kérésre adott választ, az állapotának módosítását, vagy egy jegyzet hagyását rajta;
- az Újdonságok egy hozzászólásának átnézését, elrejtését vagy megválaszolását;
- egy ügynökjelentés állapotának módosítását, vagy egy jegyzet hagyását rajta.

Amikor egy fiókot törölnek, a napló megőrzi a fiók számát, és semmi mást arról, kié volt.

:::note
A bejegyzéseket a háttérben írja a sorfeldolgozó. Ha egy új művelet nem jelenik meg a naplóban, ellenőrizd, hogy a feldolgozó fut-e.
:::
