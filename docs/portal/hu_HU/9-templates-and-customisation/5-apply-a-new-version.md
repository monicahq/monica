---
id: templates.apply-new-version
title: Helyezz át egy névjegyet új sablonverzióra
description: Helyezz át egy névjegyet a sablon újabb verziójára, ha azt szeretnéd, hogy az oldala az új szakaszokat és mezőket mutassa.
slug: helyezz-at-egy-nevjegyet-uj-sablonverziora
section: sablonok-es-testreszabas
last_updated: 2026-12-20
---

# Helyezz át egy névjegyet új sablonverzióra

Amikor a sablonnak van újabb verziója, a rajta lévő névjegyek ott maradnak, ahol vannak, amíg át nem helyezed őket. Akkor helyezz át egy névjegyet, ha azt szeretnéd, hogy az oldala az új szakaszokat és mezőket mutassa, és hagyd, ha nem. A @doc(templates.versions) elmagyarázza, miért.

## Az új verzió alkalmazása

Amikor közzéteszik a névjegy sablonjának újabb verzióját, az oldalán ez áll: **A(z) Barátok sablon 2. verziója elkészült**, a sablonod számával és nevével, valamint a közzétételkor írt megjegyzéssel.

::::steps
:::step title="Olvasd el a szalagot"
Nyisd meg a névjegy oldalát. A szalag elmagyarázza, hogy semmi sem változik, amíg nem alkalmazod az új verziót, és hogy minden, amit már leírtál, megmarad.

::screenshot{label="Rachel Green oldala egy szalaggal, amely szerint az Egyszerű névjegy sablon 2. verziója elkészült, és egy A(z) 2. verzió alkalmazása gombbal" src="1-contacts.show.webp"}
:::

:::step title="Alkalmazd"
Válaszd ezt a gombot: **A(z) 2. verzió alkalmazása**.
:::
::::

A Monica ezt mondja: **Rachel Green mostantól a(z) 2. verzión van.**, és hogy a leírt adatok közül semmihez nem nyúlt. Az oldal most a 2. verzió szakaszait és mezőit mutatja.

Ha egy névjegyet a saját verzióján szeretnél hagyni, ne tegyél semmit. A szalag addig marad, amíg nem alkalmazod az új verziót.

Minden névjegy egyenként lép tovább, a saját oldaláról. Ha az összes régebbi verzión lévő névjegyet egyszerre szeretnéd áthelyezni, használd a **Frissítés v2 verzióra…** lehetőséget a lista statisztikáján, ahogy a @doc(templates.change-many) elmagyarázza.

## Mi történik azzal, amit leírtál

- **Az áthelyezés előtt** a Monica pillanatképet készít a névjegyről, így visszatérhetsz.
- **Azok a válaszok, amelyekhez a 2. verzióban is van mező**, pontosan ott maradnak, ahol vannak.
- **Azok a válaszok, amelyekhez a 2. verzióban már nincs mező**, félre vannak téve, nem törölve. A **Válaszok olyan kérdésekre, amelyeket már nem teszünk fel** alatt várnak, és maguktól visszatérnek, ha egy későbbi verzióban újra megvan a mező. Az ilyen dátumból készült emlékeztetők leállnak, és újra indulnak, amikor a mező visszatér.

## Visszatérés egy korábbi verzióra

::::steps
:::step title="Nyisd meg a névjegy verzióelőzményeit"
A névjegy oldalán nyisd meg a **Névjegy szerkesztése** melletti menüt, és válaszd a **Verzióelőzmények** elemet. Felsorolja a névjegy által használt összes verziót, a használatban lévőt **Folyamatban** jelöléssel látja el, és megmondja, mennyi ideig volt használatban az egyes verziók.
:::

:::step title="Állítsd vissza"
A korábbi verziónál válaszd a **Visszaállítás** gombot. A Monica megkérdezi: **Visszaállítja erre: 1. verzió?**, és elmagyarázza, hogy azok a válaszok, amelyekhez az a verzió nem tartalmaz mezőt, el vannak rejtve, nem törölve.
:::

:::step title="Erősítsd meg"
Válaszd a **Visszaállítás** gombot a visszatéréshez, vagy a **Maradás a(z) 2. verzión** gombot a jelenlegi megtartásához.
:::
::::

Csak közzétett verzióra állíthatsz vissza, ennek a sablonnak vagy egy másik sablonnak a verziójára, amelyet a névjegy korábban használt, és amely még be van kapcsolva. Az áthelyezés bekerül a verzióelőzményekbe, mint bármelyik másik.

Az előzmények alatt egy sor megmondja, hány más verzió alatt leírt érték van elrejtve, és egy hivatkozás vezet a **Nem használt válaszok** oldalra.

## Következő lépések

- @doc(templates.change, "Módosítsd újra a sablont").
- @doc(contacts.edit, "Módosítsd, amit tudsz") a névjegyről az új verzióján.
