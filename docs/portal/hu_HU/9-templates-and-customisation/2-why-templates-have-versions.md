---
id: templates.versions
title: Miért vannak a sablonoknak verzióik
description: Megtudhatod, miért hagyja változatlanul a névjegyeidet egy új sablonverzió közzététele, és hogyan zárkóznak fel, amikor te úgy döntesz.
slug: miert-vannak-a-sablonoknak-verzioik
section: sablonok-es-testreszabas
last_updated: 2026-09-29
---

# Miért vannak a sablonoknak verzióik

Miért nem változtatja meg a névjegyeidet egy sablon módosítása, és hogyan zárkóznak fel, amikor te szeretnéd.

## A sablonokat verziókban teszik közzé

A sablon a névjegy oldalának alakja: a lapjai, az egyes lapokon lévő szakaszok és az egyes szakaszokban lévő mezők. A @doc(concepts.model) elmagyarázza az elgondolást.

A sablont sosem helyben módosítod. A munkád egy **piszkozat**, amelyet egyetlen névjegy sem használ, és amikor kész, **közzéteszed**. A közzététel pontosan úgy rögzíti az adott verziót, ahogy van. A következő módosítás új piszkozatot indít mellette, amely a közzétételekor a következő verzió lesz.

A sablonnak egyszerre legfeljebb egy piszkozata van. A **Verzióelőzmények** felsorolja az összes verziót, azt, mikor tették közzé, mit tartalmaz, és mi változott az előzőhöz képest.

## A névjegyek a saját verziójukon maradnak

Minden névjegy egy sablon egy verziójára mutat. Amikor közzéteszed a 2. verziót, az 1. verzión lévő névjegyek az 1. verzión maradnak. Az oldalaik pontosan úgy néznek ki, mint korábban, és semmi, amit leírtál, nem mozdul.

Az új névjegy abból a verzióból indul, amelyet a széfje alapértelmezettként megnevez, és ez akkor is ugyanaz marad, ha közzétesz egy újabbat. Hogy az új névjegyek a 2. verzióból induljanak, válaszd azt a széf beállításaiban, ahogy a @doc(vaults.settings) mutatja. A már felvett névjegyek csak akkor zárkóznak fel, ha áthelyezed őket, egyenként, az oldalukon ezzel a gombbal: **A(z) 2. verzió alkalmazása**. A @doc(templates.apply-new-version) megmutatja, hogyan.

Tegyük fel, hogy közzéteszed a barátok sablonod 2. verzióját egy új **Hogyan ismerkedtünk meg** szakasszal. Rachel, akit tavaly vettél fel, az 1. verziót mutatja, amíg nem alkalmazod rá a 2. verziót. Amint a széf beállításaiban a 2. verziót választod, az attól fogva felvett emberek már azon indulnak.

## Miért működik így

Úgy gondoljuk, hogy semmi sem változhat meg a tudtod nélkül. A sablonon sok névjegy osztozik, és egy módosítás egyébként egyszerre rendezné át az összes oldalukat, talán elrejtve valamit, amire számítottál. A verziók minden változtatást szándékossá tesznek, és lehetővé teszik, hogy egy embernél lásd a hatását, mielőtt a többieket áthelyezed.

## Semmi, amit leírtál, nem vész el

Egy névjegy másik verzióra helyezése sosem töröl választ:

- **Az áthelyezés előtt** a Monica pillanatképet készít a névjegyről, így a névjegy **Verzióelőzményei** megmutathatják, mely verziókat használta, és visszaállíthatják egy korábbira.
- **Az olyan mező válasza, amely az új verzióban már nincs meg**, félre van téve, nem törölve. A **Válaszok olyan kérdésekre, amelyeket már nem teszünk fel** alatt vár, és magától visszatér, ha a mező visszakerül. A @doc(contacts.edit) megmutatja, hol találod ezeket a válaszokat.

## Következő lépések

- @doc(templates.build-your-own, "Készítsd el a saját névjegysablonodat").
- @doc(templates.apply-new-version, "Helyezz át egy névjegyet új verzióra").
