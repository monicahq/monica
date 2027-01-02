---
id: security.two-factor
title: Kétlépcsős azonosítás bekapcsolása
description: Adj a bejelentkezéshez egy hatjegyű kódot egy hitelesítő alkalmazásból, hogy egy ellopott jelszó önmagában ne nyithassa meg a fiókodat.
slug: ketlepcsos-azonositas
section: fiok-es-biztonsag
last_updated: 2026-12-20
---

# Kétlépcsős azonosítás bekapcsolása

A jelszót ki lehet találni, többször is fel lehet használni, és el lehet lopni. Bekapcsolt kétlépcsős azonosításnál a Monica a telefonodon lévő alkalmazásból is kér egy hatjegyű kódot, amely harmincmásodpercenként változik, és távolról nem szerezhető meg. Aki megtudja a jelszavadat, a telefonod nélkül így sem tud bejelentkezni.

Szükséged van egy hitelesítő alkalmazásra a telefonodon, bármelyik megfelel. A biztonsági kulcs ugyanezt a feladatot látja el kód nélkül, ahogy lejjebb olvasható.

## Bekapcsolás

::::steps
:::step title="Nyisd meg a biztonsági beállításokat"
Nyisd meg a beállításaidat, és válaszd a **Biztonság és hozzáférés** pontot. A **Bejelentkezés** alatt nyisd meg a **Kétlépcsős azonosítás** részt, és a **Hitelesítő alkalmazás** mellett válaszd a **Bekapcsolás** gombot. A Monica előbb megkéri, hogy erősítsd meg, te vagy az.

::screenshot{label="A biztonsági beállítások Kétlépcsős azonosítás szakasza, egy Hitelesítő alkalmazás sorral és a Bekapcsolás gombjával" src="1-settings.security.index.webp"}
:::

:::step title="Párosítsd az alkalmazást"
A hitelesítő alkalmazásban adj hozzá egy fiókot, és irányítsd a kamerát a Monica által mutatott négyzetre. Kamera nélkül írd be a **Nincs kamera? Írd be helyette ezt az alkalmazásba.** alatt látható kulcsot.
:::

:::step title="Bizonyítsd, hogy működik"
Írd be az alkalmazásod által mutatott hat számjegyet a **Hatjegyű kód** mezőbe, majd válaszd a **Bekapcsolás** gombot.
:::

:::step title="Mentsd el a helyreállítási kódokat"
A Monica nyolc helyreállítási kódot mutat. Mentsd el őket most: csak egyszer látszanak. A @doc(security.recovery-codes) elmagyarázza őket.
:::
::::

A fiókodon semmi nem változik, amíg a kódot el nem fogadják, így beállítás közben nem zárhatod ki magad. Ha a Monica ezt mondja: **Ez a kód nem jó.**, ellenőrizd, hogy az alkalmazás a jelenlegi kódot mutatja-e, és próbáld újra.

## Bejelentkezés bekapcsolt azonosítással

A jelszavad, egy bejelentkezési hivatkozás vagy egy külső szolgáltató után a Monica ezt mutatja: **Még egy lépés**. Írd be az alkalmazásod által mutatott kódot a **Hatjegyű kód** mezőbe, és válaszd az **Ellenőrzés** gombot.

A Monica azonosítókulcs után nem kér kódot, mert az azonosítókulcs már egyszerre bizonyítja, hogy nálad van az eszköz, és hogy fel tudod oldani.

Ha elvesztetted a telefonodat, ugyanebbe a mezőbe írd be az egyik helyreállítási kódodat. Mindegyik egyszer működik.

## Biztonsági kulcs használata kód helyett

A biztonsági kulcs olyasmi, amit megérintesz, nem pedig kód, amit begépelsz: egy kis USB- vagy NFC-kulcs, vagy a számítógéped vagy telefonod ujjlenyomat-olvasója vagy képernyőzárja. A jelszavad utáni második lépés, pontosan úgy, mint az alkalmazás, és használhatod az egyiket, a másikat, vagy mindkettőt.

A **Biztonság és hozzáférés** oldalon nyisd meg a **Kétlépcsős azonosítás** részt, és a **Biztonsági kulcsok** mellett válaszd a **Biztonsági kulcs hozzáadása** gombot, majd kövesd, amit a böngésző kér. Az első kulcs, amelyet hozzáadsz, bekapcsolja a kétlépcsős azonosítást, és helyreállítási kódokat ad, ugyanúgy, mint az alkalmazás.

Bejelentkezéskor a **Még egy lépés** képernyő felkínálja a **Biztonsági kulcs vagy azonosítókulcs használata** lehetőséget. Érintsd meg a kulcsodat, vagy oldd fel az eszközödet, amikor a böngésző kéri.

Ha eltávolítod az utolsó kulcsodat, és nincs párosított alkalmazás, a kétlépcsős azonosítás kikapcsol, és a helyreállítási kódjaid megszűnnek működni.

A biztonsági kulcs csak egy lépést ad a jelszavad után. Az azonosítókulcs helyettesíti a jelszót, és önmagában bejelentkeztet: ezt a @doc(security.passkeys) magyarázza el.

## Kikapcsolás

A **Biztonság és hozzáférés** oldalon nyisd meg a **Kétlépcsős azonosítás** részt, válaszd a **Kikapcsolás** gombot, majd erősítsd meg.

:::warning
A kikapcsolás elfelejti az alkalmazással való párosítást és a helyreállítási kódjaidat. A jelszavad megint önmagában bejelentkeztet, hacsak nem adtál hozzá biztonsági kulcsot: akkor továbbra is azt kéri, és a helyreállítási kódjaid is tovább működnek. Az újbóli bekapcsoláshoz az alkalmazást elölről kell párosítanod.
:::

A Monica nem küld e-mailt, amikor a kétlépcsős azonosítást be- vagy kikapcsolod.
