---
id: vaults.delete
title: Széf törlése
description: Tudd meg, mit távolít el egy széf törlése, mit érdemes előtte ellenőrizni, és a lépéseket a végleges törléshez.
slug: szef-torlese
section: szefek
last_updated: 2027-01-01
---

# Széf törlése

Távolíts el egy széfet, amelyre már nincs szükséged, mindennel együtt, ami benne van.

:::warning
Egy széf törlése minden névjegyét és minden profilját törli, mindazzal együtt, ami róluk fel van írva. A Monicában semmi sem állít vissza egy széfet, ezért ez nem vonható vissza.
:::

## Ami a széffel együtt megy

- **Minden benne lévő névjegy**, a szakaszaikkal, kapcsolataikkal, tevékenységeikkel és emlékeztetőikkel. Az emlékeztetőik leállnak.
- **Minden benne lévő profil**, például a háziállataid.
- **A névjegyeihez vezető minden megosztási hivatkozás.** Aki ilyen hivatkozást tart, többé nem tudja megnyitni.

A többi széfed nem érintett, és a sablonjaid, a kapcsolat- és tevékenységtípusaid, valamint a fiókbeállításaid sem.

## Mielőtt törlöd

Ha meg akarsz tartani valakit, előbb mentheted. Az oldalán nyisd meg a **Névjegy szerkesztése** melletti menüt, és válaszd az **Exportálás vCard formátumban** pontot. Ez egyszerre egy névjegyet ment el egy fájlként, amelyet a telefonod vagy a címjegyzéked el tud olvasni.

## A széf törlése

::::steps
:::step title="Nyisd meg a széf beállításait"
A széf oldalsávjában válaszd a **Széf beállításai** pontot.
:::

:::step title="Indítsd el a törlést"
Az **Ennek a széfnek a törlése** részben válaszd az **Ennek a széfnek a törlése** gombot.

::screenshot{label="Az Ennek a széfnek a törlése panel, amely azt mondja, hogy a széfben nyilvántartott minden vele együtt törlődik, és hogy semmi sem állít vissza egy széfet" src="1-vaults.settings.index.webp"}
:::

:::step title="Olvasd el a megerősítést"
A Monica megkérdezi: **Törlöd a(z) „Munka” elemet?**, a széfed nevével, és megmondja, hány névjegy törlődik vele.
:::

:::step title="Erősítsd meg"
Válaszd a **Széf törlése** gombot. A megállításhoz válaszd a **Megtartás** gombot.
:::
::::

A Monica kiírja: **A széf törölve.**, és az alapértelmezett széfedbe visz, vagy vissza **A széfjeid** oldalra, ha bekapcsoltad a széfek listáját.

## Ha ez volt az alapértelmezett széfed

Ha a törölt széf az alapértelmezett, egy másik széfed lesz az alapértelmezett, és az új rekordok oda kerülnek. A megerősítés ezt elmondja, mielőtt választanál.

## Ha a gomb szürke

Amíg a széfek listája ki van kapcsolva, ahogy új fióknál, az alapértelmezett széfed nem törölhető, mert oda visz a Monica, amikor bejelentkezel. Az **Ennek a széfnek a törlése** szürke, és ezt mondja. Kapcsold be **A széfek listájának megjelenítése** beállítást a **Beállítások** között, aztán töröld a széfet. A @doc(account.preferences) elmagyarázza a beállítást.

## Ha ez volt az egyetlen széfed

Ha a széfek listája be van kapcsolva, az utolsó széfedet is törölheted. A megerősítés figyelmeztet, hogy a fiókod ezután semmit sem tartalmaz. **A széfjeid** ezt írja: **Még nincs széf**, és az **Az első létrehozása** új széfet indít, amely az alapértelmezett lesz.

## Következő lépések

- @doc(vaults.create, "Széf létrehozása"), hogy újrakezdd.
- Olvasd el a @doc(concepts.model) oldalt, hogy lásd, hogyan illeszkednek a széfek a Monica többi részéhez.
