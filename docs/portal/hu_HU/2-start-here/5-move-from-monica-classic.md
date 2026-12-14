---
id: import.monica-classic
title: Átköltözés a Monica Classicból
description: Exportáld az adataidat a Monica Classicból JSON-fájlként, olvasd be a Monicába, válaszd ki a széfet, amelybe kerül, és ellenőrizd, mi került át.
slug: atkoltozes-a-monica-classicbol
section: kezdd-itt
last_updated: 2026-12-11
---

# Átköltözés a Monica Classicból

Hozd át a Monica Classicban, a Monica korábbi verziójában rögzített embereket ebbe a verzióba.

A Monica Classicot Monica 4 néven is ismerik, és az importálási képernyők ezt a nevet használják. Az átköltözés két lépésből áll: először egyetlen fájlként exportálod az adataidat a Monica Classicból, majd importálod a fájlt ide. A Monicába semmi nem kerül be, amíg nem láttad, mit tartalmaz a fájl, és nem választottad ki, hová kerüljön, így előbb elolvashatod a fájlt, és utána dönthetsz.

## Mielőtt belekezdesz

- **Egy Monica-fiók.** Ha még nincs, kövesd előbb ezt: @doc(start.create-account).
- **Hozzáférés a Monica Classic fiókodhoz.** Még egyszer be kell jelentkezned oda, hogy kérhesd az exportot.
- **Egy széf az adatoknak, vagy hely egy újnak.** Az importálás mindent egyetlen @doc(concepts.model, "széfbe") ír, vagy egy már meglévőbe, vagy egy újba, amelyet létrehoz. Az ingyenes csomag korlátozza, hány névjegyet és széfet tarthat egy fiók, ahogy a @doc(reference.limits) felsorolja. Ha a fájl több névjegyet tartalmaz, mint amennyit a csomag megenged, vagy egy új széf túllépné a korlátot, a Monica nem indul el, és megmondja, melyik korlát áll az útban.

## Exportáld az adataidat a Monica Classicból

A Monica Classic két exportot kínál. Válaszd az **Exportálás JSON-be** lehetőséget. Az SQL-export azoknak szól, akik a Monica Classicot a saját szerverükön üzemeltetik, és a Monica nem tudja beolvasni.

::::steps
:::step title="Nyisd meg az exportálási képernyőt"
Jelentkezz be a Monica Classicba, nyisd meg a **Beállítások** részt, majd válaszd az **Adatok exportálása** pontot.
:::

:::step title="Kérd a JSON-exportot"
Az **Exportálás JSON-be** alatt válaszd az **Exportálás JSON-be** gombot. A Monica Classic azt írja: **Az exportálás elküldve**, és az export az **Utolsó exportok** alatt jelenik meg **Beküldve** állapotban.

::screenshot{label="A Monica Classic Adatok exportálása képernyője az Exportálás SQL-be és az Exportálás JSON-be gombbal, és egy Beküldve állapotú JSON-exporttal az Utolsó exportok alatt" src="1-classic.settings.export.webp"}
:::

:::step title="Várd meg az e-mailt"
A fájl előkészítése néhány percig tart. A Monica Classic e-mailt küld, amikor elkészült.

::screenshot{label="A Monica Classic e-mailje arról, hogy az adatexport letölthető, egy Export letöltése gombbal" src="2-classic.email--export-ready.webp"}
:::

:::step title="Töltsd le a fájlt"
Válaszd az e-mailben az **Export letöltése** gombot, vagy az **Adatok exportálása** képernyőn az export melletti **Letöltés** gombot. Egy `.json` végződésű fájlt kapsz. Tartsd olyan helyen, ahol megtalálod.
:::
::::

:::warning
A fájl nincs titkosítva. A Monica Classic fiókod teljes tartalmát magában foglalja, ezért bárki, aki hozzájut, mindent elolvashat belőle. Töröld, amint az importálás befejeződött.
:::

## Olvasd be a fájlt a Monicába

A Monica először az egész fájlt beolvassa, és megmondja, mit tartalmaz. Ez a lépés semmit nem ír.

::::steps
:::step title="Nyisd meg az Importálást"
A Monicában nyisd meg a beállításaidat, és válaszd az **Importálás** pontot.
:::

:::step title="Válaszd ki a fájlt"
Az **Az importálandó fájl** mezőben válaszd ki a letöltött `.json` fájlt, majd válaszd **A fájl beolvasása** gombot. A Monica előbb a jelszavadat vagy az azonosítókulcsodat kéri, mert a fájl egy teljes fiókot tartalmaz. A fájl legfeljebb 512 MB lehet.
:::

:::step title="Ellenőrizd, mit tartalmaz a fájl"
Megnyílik az **Importálás a Monica 4-ből** képernyő. Az **Amit a fájl tartalmaz** alatt a Monica megszámolja a fájlban lévő dolgok minden fajtáját: névjegyeket, emlékeztetőket, jegyzeteket, tevékenységeket, kapcsolatokat és így tovább. Ahol valami nem kerül át, a szám mellett ez áll.

::screenshot{label="Az Importálás a Monica 4-ből képernyő, amely szerint a fájl beolvasva, az Amit a fájl tartalmaz alatt a névjegyek, emlékeztetők, hívások, tevékenységek, címek, jegyzetek és más fajták számával" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Ha a Monica nem tudja beolvasni a fájlt, megmondja, miért, és semmi nem íródik. A leggyakoribb ok egy olyan fájl, amely nem a Monica Classic JSON-exportja, például az SQL-export. Exportáld újra JSON-ként, és töltsd fel az új fájlt.

## Miért nem kerül át néhány dolog

A **Miért nem kerül át néhány dolog** alatt a Monica megadja az okot és azt, hány dolgot fed le az adott ok. A két leggyakoribb ez:

- **Ugyanaz a kapcsolat, a másik oldalról nézve, egyszer került át.** A Monica Classic minden kapcsolatot kétszer rögzített, egyszer mindkét személytől. Ross Emma szülője, Emma pedig Ross gyermeke: a Monica ezt egyszer rögzíti, és mindkét oldalon látszik.
- **Ebből a fajtából semmit nem tárol a széf.** Néhány dolog a Monica Classic fiókhoz tartozott, nem az benne lévő emberekhez, például a többi felhasználója, a módosítási előzményei és az emlékeztetőszabályai. A Monicában nincs helyük egy széfben.

Olvasd el ezt a listát, mielőtt elindítod. Ha valami fontos van rajta, a fájlt megtarthatod, és később dönthetsz.

## Válaszd ki, hová kerüljön

::::steps
:::step title="Válassz széfet"
A **Hová kerüljön a fájl** alatt, a **Széf** mezőben hagyd az **Új széf** értéken, hogy minden egy külön széfbe kerüljön, és adj neki nevet az **Az új széf neve** mezőben. Vagy válassz egy meglévő széfet, hogy az embereket ahhoz add hozzá.

::screenshot{label="A Hová kerüljön a fájl panel az Új széf kiválasztásával, az új széf Monica 4 nevével, a Melyik névjegy vagy te ezek közül alatt kiválasztott Egyikük sem én vagyok lehetőséggel, a megmaradt tárhellyel és az Az importálás indítása gombbal" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Mondd meg, melyik névjegy vagy te"
A **Melyik névjegy vagy te ezek közül** mezőben válaszd ki azt a névjegyet, amely a Monica Classicban téged jelképez, ha van ilyen. Ez a névjegy veled együtt kerül a széfbe, és a magadról már rögzítettek közül semmi nem íródik felül. Ha nincs ilyen, válaszd az **Egyikük sem én vagyok** lehetőséget.
:::

:::step title="Indítsd el az importálást"
Válaszd az **Az importálás indítása** gombot. A Monica mutatja az előrehaladást, és beírja a fájlt a széfbe. Elhagyhatod a képernyőt: a Monica e-mailt küld, amikor befejezte.
:::
::::

Ha a csomagod megenged még egy széfet, első alkalommal az új széf a biztonságosabb választás. A Monica Classic minden adata együtt marad, és ha az eredmény nem az, amit szerettél volna, törölheted azt a széfet anélkül, hogy bármi máshoz hozzányúlnál, ahogy a @doc(vaults.delete) elmagyarázza.

Ha nem szeretnéd folytatni, válaszd a képernyő alján az **Az importálás elvetése** gombot. A feltöltött fájl törlődik, és semmi nem íródott egyetlen széfbe sem. Az a fájl, amelyet nem indítasz el és nem is vetsz el, hét nap után magától elvetődik.

:::note
Ha ugyanazt a fájlt kétszer importálod, a Monica figyelmeztet, hogy már importálták. Az újbóli importálás a tartalmának egy második másolatát adja hozzá.
:::

## Ellenőrizd, mi került át

Amikor az importálás befejeződött, a képernyő azt írja: **Az importálás befejeződött**, és megmutatja az **Ami átkerült** részt, fajtánként, azzal, hogy mi került át, és mi maradt ki.

::screenshot{label="A befejezett Importálás a Monica 4-ből képernyő, az Ami átkerült táblázattal, amely fajtánként felsorolja, mennyi került át és mennyi maradt ki" src="5-settings.accountImports.show--finished.webp"}

Az **Ami kimaradt, és miért** alatt a Monica felsorolja az át nem került dolgokat, mindegyiket az okával. Például az egyetlen, már elmúlt dátumra szóló emlékeztető kimarad, és kimaradnak a fényképek és a dokumentumok is, ha ez a Monica nem tárol fájlokat.

Válaszd **A széf megnyitása** gombot, hogy lásd az embereidet. Az importálást bármikor újra megtalálod a **Korábbi importálások** alatt, az **Importálás** képernyőn.

Ha futás közben leállítasz egy importálást az **Az importálás leállítása** gombbal, a Monica eltávolít mindent, amit addig beírt, és a fiókod olyan lesz, mint az indítás előtt.

## Mit tegyél ezután

- Nézd át az embereidet a széfben, ahogy a @doc(contacts.list) mutatja.
- Ha ugyanaz a személy már szerepelt a Monicában, a @doc(duplicates.review) megkeresi neked.
- Olvasd el ezt: @doc(concepts.model), hogy lásd, hogyan van rendezve az áthozott emberek köre.
