---
id: templates.change-many
title: Nézd meg, hogyan használják a sablonokat a rekordjaid, és módosíts sokat egyszerre
description: Számold meg egy széf személyeit, állatait vagy más rekordjait sablon és verzió szerint, nézd meg, mely mezőket töltik ki, és helyezz át sok rekordot egyszerre másik sablonra.
slug: statisztika-es-sablonvaltasok
section: sablonok-es-testreszabas
last_updated: 2026-11-25
---

# Nézd meg, hogyan használják a sablonokat a rekordjaid, és módosíts sokat egyszerre

Egy széf minden személye, állata vagy más rekordja egy sablont követ, annak egy pontos verzióját. Idővel a széfben a rekordok több sablon és több verzió között oszlanak meg. A **Statisztika** oldal ezt az eloszlást mutatja meg egy pillantásra, megmondja, mely mezőket töltik ki ténylegesen az emberek, és lehetővé teszi, hogy sok rekordot egyetlen döntéssel áthelyezz másik sablonra.

Ha még nem találkoztál a sablonokkal, a @doc(templates.introduction) elmagyarázza, mik ezek, a @doc(templates.versions) pedig azt, miért marad egy rekord azon a verzión, amellyel létrehozták.

## Nyisd meg a statisztikát

A rekordok minden listáján van egy **Statisztika** gomb a hozzáadás gomb mellett: **Valaki hozzáadása** a személyek listáján, **Állat hozzáadása** az állatok listáján, és így tovább minden általad létrehozott rekordfajtánál. Keskeny képernyőn a gomb a lista tetején lévő menübe költözik.

Az oldal az adott fajta minden rekordját megszámolja abban a széfben, amelyben vagy. A listán végzett keresés, szűrő vagy kiválasztott oldal nem változtatja meg az összegeket. A cím alatti sor, például **Családi széf · Nem archivált Állatok**, emlékeztet, mi van megszámolva.

## Mit mutat az oldal

### Áttekintés

A számok felül:

- **A rekordok száma**, például **Állatok 18**. Az archivált rekordok nincsenek benne.
- **Használatban lévő sablonok**: hány sablont követ legalább egy ezek közül a rekordok közül.
- **Régebbi verziókon**: hány rekord követi a sablonjának egy olyan verzióját, amely nem a legutóbb közzétett. Ez a szám rejtve van, ha nulla.
- **Archiválva**, például **Archivált Állatok 2**. Az archivált rekordok itt vannak megszámolva, és sehol máshol.

A személyeknél egy **Hiányos névjegyek** szám is megjelenik. A hiányos névjegyek beleszámítanak az összesbe, külön vannak mutatva, és kimaradnak a mezők kitöltöttségéből, mivel még nincsenek kitöltve.

### Sablonok

Egy sor az adott fajta minden sablonjához:

- a sablon neve, **Alapértelmezett** jelöléssel, ha az adott fajta új rekordjai ebben a széfben ebből indulnak, és **Inaktív** jelöléssel, ha ki van kapcsolva, de néhány rekord még követi;
- hány rekord követi, és az összesből való részesedésük, például **14 állat · 78%**;
- a verziók, amelyeken ezek a rekordok vannak, például **v3 · 11 rekord** és **v2 · 3 rekord**.

Válassz egy verziót, hogy megnyisd az arra a sablonra és arra a verzióra szűrt listát. Válaszd a **Megtekintés: 14 állat** lehetőséget, hogy megnyisd a csak a sablonra szűrt listát. A lista tetején látszanak a szűrők, például **Sablon: Házi kedvenc** és **Verzió: v2**. Egyet úgy távolíthatsz el, hogy kiválasztod, vagy válaszd a **Szűrők törlése** lehetőséget.

Az a sablon, amelyet senki sem követ, szintén megkapja a sorát, **0** értékkel, hogy lásd: elérhető.

### Mezők kitöltöttsége

Válassz egy sablont, és szükség esetén annak egy verzióját. A Monica felsorolja a sablon minden mezőjét, szakaszok szerint csoportosítva, azzal, hány rekord tölti ki, például **Mikrochip száma: 5 / 11 · 45%**.

- A második szám azokat a rekordokat számolja, amelyeknek felkínálják a mezőt. A 3. verzióban hozzáadott mezőt csak a 3. verzión lévő rekordoknak kínálják fel, és a Monica alatta ezt írja: **Elérhető v3 verziótól**.
- Egy rekord mezőnként egyszer számít, még ha több értéket is tartalmaz abban a mezőben.
- A sablonváltás által korábban félretett érték nem számít.
- Válaszd a **Legalacsonyabb kitöltöttség elöl** lehetőséget, hogy a legelhanyagoltabb mezőket lásd legfelül, vagy az **Űrlap szerinti sorrend** lehetőséget, hogy úgy olvasd őket, ahogy az űrlap mutatja.

Ha a kiválasztott sablont senki sem követi, a Monica azt mondja: **Még egy rekord sem használja ezt a sablont.**

## Sok rekord áthelyezése másik sablonra

Egyetlen személy sablonjának módosítását a @doc(contacts.change-template) magyarázza el. Ha sok rekordon ugyanazt a változtatást kell elvégezni, tedd meg a statisztikából.

::::steps
:::step title="Válaszd ki a sablont, amelyet elhagynak"
Annak a sablonnak a **Sablonok** sorában, amelyet a rekordjaid elhagynak, például **Ló**, nyisd meg a menüt, és válaszd a **Sablon váltása…** lehetőséget. A menü csak akkor kínálja fel, ha a sorban vannak rekordok, és másik sablon át tudja venni őket.
:::

:::step title="Ellenőrizd, mely rekordok költöznek"
A Monica megmutatja a köteget, például **Ló · 4 állat · Családi széf**. Ebben a széfben a sablon minden nem archivált rekordját veszi. Ha csak az egy verzión lévő rekordokat akarod, válaszd ki azt a verziót a szám fölött. Válaszd a **Megtekintés: 4 állat** lehetőséget, hogy a listában lásd őket.
:::

:::step title="Válaszd ki, hová kerülnek"
Az **Áthelyezés ide** alatt válaszd ki azt a sablont, amelyet a rekordoknak követniük kell. Minden más, bekapcsolt és közzétett verzióval rendelkező sablon felkínálódik. A rekordok arra a verzióra kerülnek, amelyet most közzétesz. Ezután válaszd a **Változások előnézete** gombot.
:::

:::step title="Olvasd el az előnézetet"
A Monica kiszámolja, mit tenne az áthelyezés, még semmit sem módosítva, az alábbiak szerint. Válaszd a **Vissza** gombot, hogy módosítsd a választásodat.
:::

:::step title="Erősítsd meg"
Válaszd az **Áthelyezés: 4 állat** gombot. A szám az a rekordszám, amelyet az előnézet szerint át lehet helyezni.
:::
::::

A Monica ezután megmutatja az eredményt. Egy nagy köteg eltart egy ideig: az oldal mutatja, hol tart, és magától frissül. Elhagyhatod az oldalt, és később visszatérhetsz.

### Rekordok frissítése a sablonjuk legújabb verziójára

Ha egy sablon néhány rekordja régebbi verzión van, a sora felkínálja a **Frissítés v3 verzióra…** lehetőséget, megnevezve azt a verziót, amelyet a sablon most közzétesz. Ugyanaz a három lépés, a cél már be van állítva, és csak a régebbi verziókon lévő rekordokat veszi. Még az egyetlen sablonnal rendelkező széf is használhatja.

### Mit mond az előnézet

Az előnézet megnevezi az áthelyezést, például **Ló → Házi kedvenc v3**, megmondja, hány rekordot lehet áthelyezni, és megszámolja:

- **Áthelyezésre kész rekordok**;
- **Rekordok félretett vagy visszaállított mezőértékek nélkül**: az oldaluk egyszerűen más alakot ölt;
- **Félretett mezőértékű rekordok**: néhány értékükhöz nincs megfelelő mező az új sablonon;
- **Visszaállított mezőértékű rekordok**: a korábbi váltás által félretett értékek visszatérnek, mert az új sablonnak újra van hozzájuk mezője;
- **Emlékeztetők szüneteltetve** és **Emlékeztetők folytatva**.

Válaszd a **Részletek mezőnként** lehetőséget, hogy lásd az érintett mezőket, és hány rekordot érintenek, például **Istálló neve · 2 állat**.

A **Félretéve** azt jelenti, hogy a Monica megtartja az értéket, de már nem mutatja, mert az oldal már nem kéri. Semmi sem törlődik. A félretett érték magától visszatér, amint a rekord olyan sablont követ, amelyben van hozzá megfelelő mező. Egy személynél ezeket az értékeket a **Nem használt válaszok** alatt olvashatod, ahogy a @doc(contacts.change-template) elmagyarázza.

Ha egy másik sablonváltás már mozgatja a rekordok egy részét, az előnézet felsorolja őket, és megmondja, hány maradt ebben a kötegben. Azok a rekordok kimaradnak.

### Mi történik az áthelyezés alatt

A Monica minden rekordot pontosan úgy helyez át, mint egyetlen névjegyet: a Monica előbb megtartja a jelenlegi állapotát a verziótörténetében, majd minden értéket a megfelelő mezőbe mozgat, félreteszi, aminek nincs helye, és szünetelteti az emlékeztetőket azokon, amiket félretett. Bármely rekordot visszaállíthatsz a verziótörténetéből.

Az a rekord, amely az előnézet után megváltozott, például mert valaki kézzel áthelyezte, kimarad, ahelyett hogy olyanra kerülne, amit senki sem tekintett meg előnézetben. Ugyanígy az a rekord is, amelyet közben archiváltak vagy töröltek. A többiek áthelyeződnek.

### Az eredmény

Az eredmény megmondja, hány rekord lett áthelyezve, kihagyva vagy hibás, például **3 állat áthelyezve · 1 kihagyva**, és megadja az okot minden rekordnál, amely nem került át, például **Ennek a(z) Állat elemnek a sablonja megváltozott az előnézet után.** A statisztika csak a ténylegesen áthelyezett rekordokat számolja.

Válaszd az **Érintett Állatok megtekintése** lehetőséget, hogy megnyisd a listát, amely csak az ezen változtatás által áthelyezett rekordokat mutatja, vagy a **Vissza a statisztikához** lehetőséget. A szűrő a lista fölött jelenik meg, és bármely más szűrőhöz hasonlóan eltávolíthatod.

## Amit nem tehetsz

- Rekordokat egyik széfből a másikba áthelyezni, vagy egy személyt állattá változtatni. A sablonváltás a rekordot ott és olyan fajtájúként hagyja, ahogy van.
- Rekordokat egyenként kiválasztani. Egy köteg egy sablon, vagy egy verziója, egy széfben. Egy rekordfajta több ezer rekordot tartalmazhat, és a köztük való válogatásra való a szűrt lista.
- Rekordokat egy másik sablon régebbi verziójára helyezni. A köteg mindig arra a verzióra kerül, amelyet a sablon most közzétesz.
