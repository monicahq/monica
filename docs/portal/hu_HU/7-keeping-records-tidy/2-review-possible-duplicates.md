---
id: duplicates.review
title: Lehetséges duplikátumok áttekintése
description: Nézd meg, a Monica mely névjegyeket tartja ugyanannak a személynek, miért javasolta őket, és jelöld meg azokat a párokat, amelyek nem azok.
slug: lehetseges-duplikatumok-attekintese
section: rendezett-nyilvantartas
last_updated: 2026-12-20
---

# Lehetséges duplikátumok áttekintése

A Monica megkeresi egy széfben azokat az embereket, akik ugyanaz a személy lehetnek, és felsorolja őket, hogy te dönthess. Csak javasol: addig semmi sem vonódik össze, amíg te nem akarod.

## Hogyan találja meg őket a Monica

A Monica akkor javasol egy párt, ha:

- **A nevük hasonló.** Két névjegy, amelynek a neve szinte ugyanúgy hangzik, például „Phoebe Buffay” és „Phoebe Bufay”.
- **Van közös adatuk, amely azonosít valakit.** Két névjegy, amelynek ugyanaz az e-mail-címe vagy ugyanaz a telefonszáma, bármi is a nevük.

Minden pár megmondja, miért javasolta a Monica, például: **a nevük hasonló** vagy **közös az e-mail-címük: phoebe.buffay@smellycat.example**.

Azt a névjegyet, amely téged jelent, a Monica soha nem javasolja.

A Monica a háttérben keres, három alkalommal: nem sokkal egy névjegy hozzáadása vagy nevének módosítása után, minden éjjel a teljes széfben, és valahányszor megkéred rá. Az éjszakai keresés veszi észre azt is, ha egy sablon éppen kapott egy azonosító mezőt. Amíg egy importálás ír egy széfbe, a Monica vár, és az importálás végén egyszer átkeresi azt a széfet.

## A lista megnyitása

::::steps
:::step title="Nyisd meg a széf embereit"
A széf oldalsávjában válaszd az **Emberek** lehetőséget.
:::

:::step title="Nyisd meg a duplikátumokat"
Nyisd meg a **Valaki hozzáadása** melletti menüt, majd válaszd a **Duplikátumok kezelése** lehetőséget. Az **Emberek, akik ugyanaz a személy lehetnek** képernyő a **Lehetséges duplikátumok** alatt felsorol minden párt.

::screenshot{label="Az Emberek, akik ugyanaz a személy lehetnek képernyő, amely Joey Tribbianit és Joseph Tribbianit lehetséges duplikátumként mutatja egy Összehasonlítás gombbal" src="1-vaults.duplicates.index.webp"}
:::
::::

Ha nincs átnézendő pár, a képernyő ezt írja: **Semmi sem tűnik duplán**.

## Keresés azonnal

Ha nem akarsz éjszakáig várni a kereséssel, válaszd a **Duplikátumok keresése** lehetőséget. A Monica ezt írja: **Duplikátumok keresése folyamatban.** A keresés a háttérben fut, ezért egy pillanat múlva térj vissza a képernyőre, hogy lásd, mit talált. Ha éppen importálás zajlik a széfbe, a Monica ezt írja helyette: **A keresés megvárja az importálást.**, és az importálás befejezése után magától keres.

## Döntés egy párról

Minden párnál két művelet közül választhatsz:

- **Összehasonlítás**, ha lehet, hogy ugyanaz a személy. A Monica egymás mellett megnyitja a két rekordot, készen az összevonásra. A többit a @doc(duplicates.merge) magyarázza el.
- **Két különböző ember**, ha nem azok. Phoebe és az ikertestvére, Ursula ugyanazt a vezetéknevet viseli, és ugyanolyan az arcuk, mégis két ember.

:::note
A **Két különböző ember** végleges. A Monica ezt mondja: **Ez a pár nem kerül újra szóba.**, és soha többé nem javasolja egymásnak ezt a két embert.
:::

## Következő lépések

- @doc(duplicates.merge, "Vonj össze két névjegyet"), ha ugyanaz a személy.
