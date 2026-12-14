---
id: admin.other-areas
title: A rendszergazdai terület további területei
description: Nézd meg, mire valók a támogatás, az ügynökjelentések, a változásnapló-visszajelzések és a számlázás területei, mi kapcsolja be őket, és mit tehetsz bennük.
slug: tovabbi-rendszergazdai-teruletek
section: sajat-peldany-uzemeltetese
last_updated: 2026-12-06
---

# A rendszergazdai terület további területei

A rendszergazdai terület négy területe csak egyes példányokon számít. Mindegyikhez ez az oldal megmondja, mire való, mi kapcsolja be, és mit tehetsz benne.

*A példány rendszergazdáinak.*

A @doc(admin.overview) a rendszergazdai területet egészében mutatja be. Az alábbi területeken végzett minden módosításod bekerül a **Rendszergazdai napló** bejegyzései közé.

## Támogatási kérések

**Mire való:** annak elolvasása és megválaszolása, amit az emberek a **Súgó és támogatás** oldalról küldenek, a képük alatti menüben. Minden olyan példányon hasznos, amelyet nem csak a rendszergazda használ.

**Mi kapcsolja be:** a `MONICA_SUPPORT_ENABLED=true` a környezetben. Alapértelmezés szerint ki van kapcsolva, és a **Példány beállításai** képernyőről nem módosítható. Amíg ki van kapcsolva, ez a terület és minden támogatási képernyő hiányzik, a már megírt kérések pedig megmaradnak. Az emberek a menüpontot csak akkor látják, ha a példányon van legalább egy aktív rendszergazda, hogy egy kérés soha ne várjon senkire.

**Mit tehetsz:**

- **Olvasd a sort.** A nézetek: **Kezelendő**, **A felhasználóra vár**, **Megoldva** és **Mind**. Az új kérések, és azoknak a válaszai, akikre vártál, a **Kezelendő** nézetbe kerülnek. Kereshetsz, és szűrhetsz **Kategória**, **GitHub** és **Kor** szerint.
- **Válaszolj.** Nyiss meg egy kérést, és írj a **Válasz** alá. A választ e-mailben megkapja a személy, és megjelenik a kéréseinél, a te neveddel aláírva. Az **Ezután helyezd át ide:** azt az állapotot választja, amelyet a kérés felvesz, amikor a **Válasz küldése** lehetőséget választod.
- **Hagyj belső jegyzetet.** Válaszd a **Belső jegyzet** lehetőséget, írj, majd válaszd a **Jegyzet hozzáadása** gombot. Csak a rendszergazdák látják, és a személy soha nem tudja meg, hogy létezik.
- **Módosítsd az állapotot.** Válassz egyet a **Státusz** alatt, és válaszd a **Költözés** gombot. Az **Állapotelőzmények** megőrzi, ki és mikor helyezte át.
- **Kapcsolj hozzá egy GitHub-hibajegyet.** A **Hozzákapcsolt GitHub-hibajegyek** alatt írd le a hibajegyet `owner/repository#number` alakban, vagy illeszd be a címét, majd válaszd a **Hivatkozás** gombot. Nem kell hozzá GitHub-fiók vagy token: a Monica eltárolja a hivatkozást, és soha nem veszi fel a kapcsolatot a GitHubbal. A személy látja a kéréséhez hozzákapcsolt hibajegyeket. A **Leválasztás** levesz egyet.
- **Olvasd a mellékleteket.** A személy által küldött fájlok az üzenete alatt jelennek meg, és letöltheted őket. A válasz nem hordozhat fájlt.

Az **Erről a kérésről** megmutatja a fiókot, a hozzáférését, a nyelvét, a Monica verzióját, mennyit tart a fiók, és mikor regisztrált, az **A fiók megnyitása** hivatkozással.

## Ügynökjelentések

**Mire való:** annak elolvasása, milyen problémával találkozott egy MI-asszisztens valakinek a fiókjában dolgozva. Amikor a Monica egy eszköze meghibásodik, hiányzik, vagy rosszul van leírva, az asszisztens küldhet jelentést a `submit-feedback` eszközzel.

**Mi kapcsolja be:** semmi. A terület mindig ott van, és üres marad, amíg egy asszisztens jelentést nem küld. A jelentések a példányodon maradnak, és sehová máshová nem kerülnek elküldésre, így a terület mindenhol hasznos, ahol az emberek asszisztenst csatlakoztatnak.

**Mit tartalmaz egy jelentés:** egy fajtát (**Hiba**, **Hiányzó eszköz**, **Nem világos leírás** vagy **Fejlesztés**), egy súlyosságot (**Akadályozza a feladatot**, **Kerülőmegoldást igényel** vagy **Csekély**), a **Mit kért a személy** mezőt (az asszisztens körülírásában, a széfből vett nevek és részletek nélkül), a **Mit próbált az ügynök**, a **Mi ment félre** és egy **Javasolt javítás** mezőt, amelyet még senki nem ellenőrzött. Az a személy, akinek az asszisztens dolgozott, egy sort lát róla a saját naplójában.

**Mit tehetsz:** szűrhetsz állapot, **Fajta** és **Súlyosság** szerint. Egy **Új** jelentést az **Elfogad** vagy az **Elvetés** gombbal lehet továbbvinni, egy elfogadottat a **Megjelölés javítottként** vagy az **Elvetés** gombbal, egy javított vagy elvetett jelentést pedig az **Újranyitás** gombbal. A **Jegyzet hozzáadása** jegyzetet hagy a többi rendszergazdának. A **Másolás Markdown formátumban** az egész jelentést kimásolja, például hogy egy hibajegybe illeszd.

## Változásnapló-visszajelzések

**Mire való:** annak elolvasása, milyen hozzászólásokat és szavazatokat hagynak az emberek az Újdonságokon, a Monicán végzett módosítások listáján.

**Mi kapcsolja be:** a `MONICA_CHANGELOG_ENABLED=true`, alapértelmezés szerint kikapcsolva, vagy ugyanez a beállítás az **Újdonságok** alatt a **Példány beállításai** képernyőn (lásd a @doc(admin.configuration) oldalt). Amíg ki van kapcsolva, az Újdonságok, a hivatkozása és ez a terület hiányzik. A hozzászólások és a szavazatok megmaradnak. A példányodon maradnak, ezért a bekapcsolásnak csak akkor van értelme, ha hallani akarsz a felhasználóitól.

**Mit tehetsz:**

- **Nézd át.** Az új hozzászólások az **Átnézendő** alatt várnak, amíg nem választod a **Megjelölés átnézettként** gombot. A többi nézet: **Privát**, **Rejtett** és **Minden hozzászólás**.
- **Válaszolj.** Egy nyilvános hozzászólásra adott válasz alatta jelenik meg mindenkinek, a te neveddel aláírva és egy **Rendszergazda** jelvénnyel. Egy privát hozzászólásra adott választ e-mailben megkapja a szerzője, és senki más nem látja. A válasz a hozzászólást is átnézettként jelöli.
- **Elrejt.** Az **Elrejtés az Újdonságokból** egy nyilvános hozzászólást levesz az oldalról mindenki számára, kivéve a szerzőjét. A **Megjelenítés újra** visszateszi. A hozzászólás elrejtése átnézettként is megjelöli. Egy privát hozzászólás nem rejthető el, mert senki más nem látja.
- **Olvasd a szavazatokat.** A **Szavazatok** az elmúlt 30 napban közzétett módosításokat listázza, azzal, hányan kedvelik vagy nem kedvelik mindegyik módosítást.

## Számlázás

**Mire való:** annak ellenőrzése, hogy egy hozzáférést áruló példány tud-e fizetést fogadni a Stripe-on keresztül. Ennek a monicahq.com-on van értelme, és egyetlen szokásos, önállóan üzemeltetett példányon sem.

**Mi kapcsolja be:** a terület mindig látszik. Ha a `MONICA_SELF_HOSTED` értéke igaz, amit a környezeti példafájl beállít, a képernyő csak ennyit mond: **Ez a példány nem fogad el fizetést, ezért nincs mit megjeleníteni a Stripe-ról.** Ez az érték a környezetben van beállítva, és a **Példány beállításai** képernyőn csak olvasható. A változó nélkül a Monica úgy viselkedik, mint egy hozzáférést áruló példány.

**Mit mutat egyébként:**

- **Mi van eladásra kínálva.** Minden ajánlat és az összege minden pénznemben, a Stripe-ból olvasva. A példány óránként egyszer újraolvassa ezt a katalógust. A **Katalógus újraolvasása** azonnal újraolvassa, így a Stripe-ban módosított ár várakozás nélkül eljut minden árképernyőre.
- **A Stripe visszaigazolásai.** Hogy a Stripe-nál van-e engedélyezett végpont ehhez a példányhoz, mely visszaigazolásokat nem küldi, és hány érkezett az elmúlt 7 és 30 napban.
- **Mit hoz a számlázás.** Hány fiók rendelkezik teljes hozzáféréssel és milyen alapon, az előfizetések állapota, a visszatérítések és viták az elmúlt 30 napból, és a havi fizetések.

Az **Újraellenőrzés** még egyszer lefuttatja a teljes ellenőrzést.

## Következő lépések

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
