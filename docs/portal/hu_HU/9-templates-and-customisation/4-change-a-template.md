---
id: templates.change
title: Módosíts egy sablont
description: Adj hozzá, helyezz át, nevezz át vagy távolíts el oldalakat, szakaszokat és mezőket egy piszkozatban, majd tedd közzé az eredményt új verzióként.
slug: modosits-egy-sablont
section: sablonok-es-testreszabas
last_updated: 2026-11-25
---

# Módosíts egy sablont

Adj hozzá, helyezz át, nevezz át vagy távolíts el egy sablon oldalait, szakaszait és mezőit, majd tedd közzé az eredményt új verzióként. A sablonon már lévő névjegyek megtartják, amit mutatnak, amíg át nem helyezed őket, ahogy a @doc(templates.versions) elmagyarázza.

Nyisd meg a beállításaidat, válaszd a **Sablonok** elemet, majd a sablonnál a **Nyisd ki** gombot, vagy ha már van folyamatban lévő piszkozat, ezt a gombot: **A piszkozat folytatása**.

## Indíts piszkozatot

A közzétett verzió nem módosítható. A szerkesztő ezt mondja: **Ez a verzió közzé van téve, így nem módosítható**, és a vezérlői nem érhetők el.

::screenshot{label="Az Egyszerű névjegy szerkesztője, v1-ként közzétéve, azzal a figyelmeztetéssel, hogy nem módosítható, és az Új verzió létrehozása gombbal" src="1-settings.templateBuilder.index.webp"}

Válaszd az **Új verzió létrehozása** gombot. A Monica ezt mondja: **Elkezdődött egy piszkozat.**, és átmásolja bele a közzétett verziót. A közzétett verzió változatlan, és minden rajta lévő névjegy a régi módon működik. A sablonnak legfeljebb egy piszkozata van: ha van, a piszkozatot ez a gomb nyitja meg: **A piszkozat folytatása**.

Egy piszkozat elvetéséhez válaszd a **Piszkozat törlése**, majd a **Törlés** gombot. Ami közzé volt téve, változatlan marad.

## Oldalak

Az oldal egy lap a névjegy oldalán.

- Az **Oldal hozzáadása** gombbal adj hozzá egyet, és nevezd el egy-két szóval, például `Munka`.
- Az **Ez az oldal** alatt válaszd az **Átnevezés**, az **Átrendezés** (a lapok balra-jobbra mozgatásához) vagy az **Eltávolítás** lehetőséget.

Az oldal csak akkor távolítható el, ha egy szakaszt sem tartalmaz, és a sablonnak mindig marad legalább egy oldala.

## Szakaszok

- A **Szakasz hozzáadása ide: Általános**, amelyben annak a lapnak a neve áll, amelyen vagy, hozzáad egy szakaszt. Válaszd ki a jelét, adj neki nevet, és válaszd a **Hozzáadom** gombot.
- Az **Átnevezés** megváltoztatja a fejlécét ezen a sablonon.
- Az **Áthelyezés ide** egy másik oldalra teszi.
- Húzd a fogantyújánál fogva, hogy megváltoztasd a helyét az oldalon.
- Az **Eltávolítás** leveszi erről a sablonról. Maga a szakasz érintetlen marad, és minden más sablon, amely tartalmazza, változatlan.

Egy szakaszt több sablon is tartalmazhat. Amikor egy megosztott vagy közzétett szakasz egy mezőjét módosítod, a Monica új verziót ad a szakasznak, és a többi sablon pontosan úgy marad, ahogy van.

## Mezők

- A **Mező hozzáadása** megnyit egy oldalt, amely ezt kérdezi: **Hogy hívják?** és **És milyen dolog ez?** Töltsd ki a **Címke** mezőt, válassz típust, és válaszd a **Mező hozzáadása** gombot. A lehetőségeket kínáló típus azt is megkérdezi, melyik értéklistából származnak a lehetőségek, ahogy a @doc(customise.value-lists) elmagyarázza.
- Válassz egy mezőt a beállításai megnyitásához: a **Címke**, a **Súgószöveg** és a **Helykitöltő szöveg** mező, valamint hogy **Kötelező**, **Bizalmas** vagy **Kiemelt**-e. Válaszd ezt: **A mező mentése**.
- Húzd a mezőt a fogantyújánál fogva, hogy a szakaszán belül mozgasd.
- Egy mező törléséhez nyisd meg, és válaszd a **Mező törlése** gombot, majd erősítsd meg. Csak a piszkozatból törlődik. A közzétett verzió megtartja.

A mező típusa a hozzáadás után rögzített. A módosításához távolítsd el a mezőt, és add hozzá azt, amelyet szeretnél.

### Mezők egy ismétlődő blokkban

Az **Ismétlődő csoport** olyan mezőket tartalmaz, amelyekre minden bejegyzésnél újra rákérdez, például egy házi kedvenc gondozóinak személyére és szerepére. Nyisd meg az ismétlődő csoportot, és válaszd a **Mező hozzáadása belülre** gombot. Az ismétlődő csoport nem lehet egy másik ismétlődő csoportban.

### Bizalmas és kiemelt mezők

- A **Bizalmas** a képernyőn elrejti az értéket, amíg meg nem jeleníted, és kihagyja a megosztási hivatkozásból, hacsak nem foglalod bele a bizalmas mezőket. Ez nem védelmi zár: a fiókodba bejelentkezett bárki megjelenítheti.
- A **Kiemelt** az értéket a szakaszában mutatott helyen túl a névjegy oldalának fejlécében is mutatja.

A Monica néhány mezőt a duplikátumok felismerésére is használ, például az **Egyszerű névjegy** e-mail- és telefonmezőit. Ez a beállítás ma nem módosítható a szerkesztőből.

## Tedd közzé a piszkozatot

Válaszd az **Ennek a verziónak a közzététele** gombot. A Monica közli, hogy a verzió közzé van téve, és attól kezdve nem módosítható.

:::note
Ha a sablonnak több oldala van, a közzététel előtt minden oldalnak tartalmaznia kell legalább egy szakaszt. Előbb távolítsd el az üres oldalt, vagy adj hozzá egy szakaszt.
:::

A közzététel egyetlen névjegyet sem módosít. A névjegyek új verzióra helyezéséhez lásd a @doc(templates.apply-new-version) oldalt. Hogy az új névjegyek abból induljanak, válaszd alapértelmezett sablonnak a @doc(vaults.settings, "a széf beállításaiban").

## Mit ír le a sablon

Sablon létrehozásakor a **Mit ír le** megmondja, hogy névjegyekhez való-e, vagy egy általad létrehozott rekordfajtához, például az **Állatok** elemhez. Ez dönti el, hol kínálódik fel a sablon: a névjegyekhez való sablon csak névjegy hozzáadásakor jelenik meg, az állatokhoz való pedig csak állat hozzáadásakor.

Ez a választás utólag nem módosítható, mert a sablonnal készült összes rekord olyan mezőket mutatna, amelyek másra készültek. Ha rosszat választottál, hozz létre egy másik sablont, és töröld ezt, amíg semmi sem használja.

## Nevezz át egy sablont, vagy töröld

A sablonnál válaszd a **Szerkesztés** gombot a **Név** és a **Leírás** módosításához. Az azonosítója, a címében szereplő rövid név, sosem változik, így a régi hivatkozások továbbra is működnek.

Egy sablon törléséhez válaszd a **Sablon törlése** gombot ugyanazon a képernyőn, majd erősítsd meg. A Monica elutasítja, amíg bármelyik névjegy a sablon valamelyik verzióját használja, és ezt mondja: **A sablon még jelenít meg rekordokat, és megmarad.** Előbb helyezd át ezeket a névjegyeket egy másik sablonra, egyenként, ahogy a @doc(contacts.change-template) elmagyarázza, vagy egyszerre a lista statisztikáiból, ahogy a @doc(templates.change-many) elmagyarázza. A törölt sablon azonosítója foglalt marad, így egy régi hivatkozás sosem érhet el valami mást.

A névjegyekhez tartozó utolsó sablonod nem törölhető, mert egy új széf ebből indítja a saját névjegyedet. A képernyő ezt a gomb helyett mondja el. Amikor olyan sablont törölsz, amelyből egy széf az új rekordjait indítja, az a széf az **Egyszerű névjegyre** vált, vagy ha az **Egyszerű névjegy** már nincs meg, a Monica következő mellékelt sablonjára, majd a saját sablonjaid egyikére.

A képernyők említik, hogy a törlés helyett ki lehet kapcsolni egy sablont. Ehhez a weben még nincs vezérlő.

## Mellékelt sablonok

A Monica által mellékelt sablonok, például az **Egyszerű névjegy**, az **Egyszerű állat** és az **Állat**, **A Monicával érkezik** alatt szerepelnek. Úgy, ahogy vannak, működnek, és a lista azt javasolja, hogy módosítás előtt másolj le egyet. Kövesd a @doc(templates.build-your-own) oldalt, hogy saját másolatot készíts.

## Következő lépések

- @doc(templates.apply-new-version, "Helyezd át a névjegyeket az új verzióra").
- @doc(templates.import-export, "Oszd meg a sablont fájlként").
