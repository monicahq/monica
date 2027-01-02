---
id: export.vcard
title: Névjegy exportálása vCardként
description: Töltsd le egy névjegyet .vcf fájlként, amelyet bármely címjegyzék importálni tud, hogy egyszeri alkalommal átadd.
slug: nevjegy-exportalasa-vcardkent
section: megosztas-exportalas-es-szinkronizalas
last_updated: 2026-12-20
---

# Névjegy exportálása vCardként

A vCard egy kis fájl, `.vcf` kiterjesztéssel, amelyet bármely címjegyzék el tud olvasni: a telefon névjegy-alkalmazása, egy levelezőprogram vagy a Monica egy másik példánya. Akkor exportálj, ha egyszeri alkalommal át akarsz adni egy névjegyet, vagy meg akarod tartani valakinek a másolatát, mielőtt törölnéd.

## Névjegy exportálása

::::steps
:::step title="Nyisd meg a névjegyet"
Nyisd meg annak az embernek az oldalát, akit exportálni szeretnél, például Joey Tribbianiét.
:::

:::step title="Exportálj"
Nyisd meg a **Névjegy szerkesztése** melletti menüt, és válaszd az **Exportálás vCard formátumban** lehetőséget. A böngésződ letölt egy fájlt, amely a névjegyről kapja a nevét, például `joey-tribbiani.vcf`.

::screenshot{label="Joey Tribbiani oldalának teteje a Névjegy szerkesztése gombbal és a mellette lévő menügombbal" src="1-contacts.show.webp"}
:::

:::step title="Nyisd meg máshol"
Nyisd meg a fájlt azon az eszközön vagy abban a programban, amelynek a névjegyet kapnia kell. A legtöbb címjegyzék rögtön importálja.
:::
::::

## Mit tartalmaz a fájl

A fájl azt tartalmazza, amit egy címjegyzék megért: a nevet, a becenevet, a születésnapot és a többi éves dátumot, az e-mail-címeket, a telefonszámokat, a postai címeket, a weboldalt, a kategóriákat és a fotót. Minden más, amit a Monicában írtál, például jegyzetek, kapcsolatok és tevékenységek, a Monicában marad.

:::warning
A fájl tartalmazza a bizalmasnak jelölt mezőket is. Bárki, aki megkapja, elolvashatja őket. Ha csak néhány adatot akarsz megosztani, használj inkább @doc(sharing.create-link, "megosztási hivatkozást").
:::

## Több névjegy

- **Egy csoport.** A csoport oldalán nyisd meg a **Valaki hozzáadása** melletti menüt, és válaszd az **Exportálás vCard formátumban** lehetőséget. A fájl a csoport saját névjegykártyáját tartalmazza, utána pedig egy kártyát a csoport minden tagjáról.
- **Egy teljes széf vagy a teljes fiókod.** A beállításaidban az **Exportálás**, vagy a széf beállításaiban **A széf exportálása** egy Monica-exportot készít elő, egy `.json` fájlt vCard helyett, amelyet hét napig letölthetsz.

Egy névjegyfájl behozatalához kövesd a @doc(import.vcard) oldalt. Ha telefonról hoznál be névjegyeket, vagy folyamatosan szinkronban akarod tartani a telefont és egy széfet, állítsd be a [CardDAV-ot és a CalDAV-ot](/docs/carddav). Mindkét irányban működik.

## Következő lépések

- @doc(integrations.overview, "Kapcsold össze a Monicát más eszközökkel") a folyamatos szinkronizáláshoz.
