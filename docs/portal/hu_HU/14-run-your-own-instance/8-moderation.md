---
id: admin.moderation
title: Piactéri beküldések felülvizsgálata
description: Olvasd el, mit küldött be valaki a piactérre, engedd be a katalógusba, vagy utasítsd el indoklással, és tudd meg, mit kap a szerző.
slug: piacteri-bekuldesek-felulvizsgalata
section: sajat-peldany-uzemeltetese
last_updated: 2026-12-05
---

# Piactéri beküldések felülvizsgálata

A példányod piacterére semmi nem kerül be, mielőtt egy rendszergazda el nem olvasta. Ez az oldal megmutatja, hol várnak a beküldések, hogyan fogadhatsz el vagy utasíthatsz el egyet, és mit kap a szerző.

*A példány rendszergazdáinak.*

A @doc(marketplace.overview, "piactér") a sablonok és szakaszok nyilvános katalógusa, amelyeket az emberek építettek, és felajánlanak a példány összes többi felhasználójának.

## A sor egyelőre üres

Az emberek még nem küldhetnek be semmit. A képernyő, ahol valaki megoszt egy sablont, ezt mondja: **A hirdetés írása még nincs nyitva**, és a példány egyetlen beállítása sem nyitja meg korábban. Amíg a közzététel nincs kész, a **Piactér-felülvizsgálat** ezt mutatja: **Semmi nem vár**, és minden alább leírt rész azt mutatja be, mit fogsz tenni, amikor megérkeznek a beküldések.

Magát a katalógust a `marketplace` kapcsoló tartja vissza. A @doc(admin.flags) elmagyarázza, hogyan kapcsolható be egy kapcsoló.

## Hol várnak a beküldések

A rendszergazdai területen válaszd a **Kezelendő** alatt a **Piactér-felülvizsgálat** lehetőséget. Az **Áttekintés** is megmondja, hány beküldés vár, egy **Felülvizsgálat megnyitása** nevű hivatkozással.

A lista minden olyan verziót tartalmaz, amely döntésre vár, a legrégebbivel kezdve. Minden szerző egy hirdetés egy verzióját küldi be, így egy már a katalógusban lévő hirdetés visszakerül ide, valahányszor a szerzője új verziót küld. Egy sor megadja a hirdetés nevét, a szerzőjét, a kategóriáját, a verziószámot, a beküldés napját és azt, mióta vár.

## Olvass el egy beküldést

::::steps
:::step title="Nyisd meg a beküldést"
Válaszd az **Elolvasás** lehetőséget a sorában. A képernyő teteje megismétli a szerzőt, a kategóriát, a verziót és a beküldés napját.
:::

:::step title="Olvasd el, mit mond a szerző"
A **Mit mond a szerző** tartalmazza az **Összefoglaló** és a **Leírás** mezőt, amelyet az emberek a katalógusban olvasni fognak. Ha a szerző elmagyarázta a frissítést, a **Mi változott ebben a verzióban** megmutatja.
:::

:::step title="Olvasd el, mit fognak telepíteni az emberek"
Az **Amit az emberek telepíteni fognak** megmutatja azt a szerkezetet, amelyet ez a verzió egy fiókba másol, pontosan úgy, ahogy beküldték. Strukturált szövegként (JSON) jelenik meg, nem a sablon előnézeteként. Ellenőrizd, hogy megfelel-e a leírásnak, és hogy egyetlen mező sem tartalmaz olyat, aminek nem kellene nyilvánosnak lennie.
:::

:::step title="Dönts"
**A döntésed** tartalmazza az alábbiakban leírt két lehetőséget.
:::
::::

:::warning
A döntés végleges. Amint egy verziót elfogadtak vagy elutasítottak, a képernyő már csak azt mondja, ki döntött, és a rendszergazdai területen nincs mód visszavonni.
:::

## Engedd be a katalógusba

Válaszd a **Beengedés a katalógusba** lehetőséget. A Monica ezzel erősíti meg: **Szerepel a katalógusban.**

- A verzió attól a pillanattól az lesz, amelyet az emberek a katalógusból telepítenek.
- Senkit, akinél egy korábbi verzió van, nem helyez át. Egy már telepített másolat pontosan olyan marad, amilyen.
- A szerző kap egy e-mailt, amelynek tárgya a hirdetés neve, utána pedig a **fent van a piactéren** szöveg. Megnevezi a jóváhagyott verziót, és tartalmaz egy gombot: **Megtekintés a piactéren**.

## Utasítsd el

Írd be az indokot a **Miért utasítjuk el** mezőbe, majd válaszd **Ennek a verziónak az elutasítása** lehetőséget. Az indok kötelező, és a szerző szóról szóra elolvassa, ezért azt írd le, amit javítania kell.

Például Ross Geller beküldi a Múzeumi kollégák nevű sablon 2. verzióját, és az egyik mező lakcímet kér, amelyet a leírás sehol nem említ. Írhatod ezt: „A Lakcím mezőt a leírás nem említi. Távolítsd el, vagy magyarázd el, mire való, majd küldj új verziót.”

- A verzió a katalóguson kívül marad.
- Ha ugyanennek a hirdetésnek egy korábbi verziója már a katalógusban van, az a korábbi verzió ott marad, és az emberek továbbra is telepítik.
- A szerző kap egy e-mailt, amely azt mondja, hogy a verziót nem fogadták el, és megmutatja az indokodat. Azt is közli vele, hogy semmi, amit épített, nem módosult, és semmi nem lett eltávolítva a fiókjából.

A szerző új verzió beküldésével válaszol egy elutasításra, amely visszakerül ebbe a sorba.

## Mi marad meg

Mindkét döntés bekerül a **Rendszergazdai napló** bejegyzései közé, a nevedre, a verziószámmal és a hirdetés nevével. A hirdetés is megőrzi a döntést hozó rendszergazda nevét, ezt látja egy másik rendszergazda, amikor megnyit egy már eldöntött verziót.

## Következő lépések

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
