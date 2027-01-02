---
id: account.preferences
title: Válaszd ki a nyelvedet, a formátumokat és az időzónát
description: Állítsd be a nyelvet, az idő- és dátumformátumot, a számok elválasztóit, az időzónát, a széfek listáját és az első lépések útmutatóját, amelyet a Monica minden eszközödön használ.
slug: beallitasok
section: fiok-es-biztonsag
last_updated: 2027-01-01
---

# Válaszd ki a nyelvedet, a formátumokat és az időzónát

Nyisd meg a beállításaidat, és válaszd a **Beállítások** pontot. Minden opció mentődik, amint kiválasztod, és elkísér minden eszközre, amelyről bejelentkezel.

::screenshot{label="A Beállítások képernyő a Nyelv, az Időformátum, a Dátumformátum, a Számformátum, a Hivatkozások és az időzóna-választó elemmel" src="1-settings.preferences.index.webp"}

## Nyelv és formátumok

- A **Nyelv** az a nyelv, amelyen a Monica megjelenik. A Monica 33 nyelven érhető el. A névjegyeid nevei is úgy vannak rendezve, ahogy az a nyelv rendez.
- Az **Időformátum** lehet **24 órás**, mint a 14:00, vagy **12 órás**, mint a 2:00 PM.
- A **Dátumformátum** a nap, a hónap és az év sorrendjét adja meg. A lista minden választást egy példadátummal mutat, például 2026. 09. 21. Az első a nyelved szokásos sorrendjét követi.
- A **Számformátum** a számok elválasztóit adja meg. A lista minden választást egy példával mutat, például 1 234,56. Az első a nyelvedet követi.
- A **Hivatkozások** azt adja meg, mivel íródik egy széf vagy egy személy címe: **Olvasható nevek**, például `/vaults/personal/contacts/rachel-green`, vagy **Azonosítók**, betűkből és számjegyekből álló sor, amely a névvel együtt soha nem változik. A már elmentett címek mindkét esetben tovább működnek.

A szakasz alján lévő sor megmutatja az időt és a dátumot úgy, ahogy a Monica írni fogja.

## Gravatar

A Gravatar, a gravatar.com oldalon, egy ingyenes szolgáltatás, ahol az emberek képet kapcsolnak az e-mail-címükhöz. Sok weboldal arra használja, hogy egy név mellett arcot mutasson. Ha Rachel Greennek van Gravatarja a `rachel@friends.example` címhez, bármely oldal, amely ismeri ezt a címet, meg tudja mutatni a képét.

Kapcsold be a **Gravatar használata a fénykép nélküli névjegyeknél** beállítást, hogy a Monica is így tegyen. Az a személy, akinek nem adtál fényképet, ekkor a monogramja helyett a Gravataron választott képével jelenik meg mindenhol, ahol a Monica megjeleníti: a listákban, a saját oldalán, a keresésben és az áttekintésen. A Monica a személy e-mail-címeit abban a sorrendben próbálja végig, ahogy az oldala mutatja őket, és az első olyat használja, amelyhez kép tartozik. Akinek nincs Gravatarja, az megtartja a monogramját.

A beállítás ki van kapcsolva, amíg be nem kapcsolod. Az általad feltöltött fénykép mindig elsőbbséget élvez, így a bekapcsolás soha nem cseréli le az általad választott képet.

### Mit tud meg a Gravatar

A Monica a nevedben kérdezi le a Gravatart, a saját szerveréről, soha nem a böngésződből. A Gravatar az e-mail-cím összekevert formáját kapja meg, amelyből nem tudja visszaállítani a címet. Soha nem kapja meg magát a címet, a személy nevét, a nevedet vagy az IP-címedet, és soha nem tudja meg, hogy a kérés tőled jött.

A Monica a kapott képet legfeljebb egy hétig megőrzi, így a Gravatart ritkán kérdezi le. A kép csak megjelenik: nem mentődik el a személy fényképeként, és nem része az exportnak vagy annak, amit a telefonod szinkronizál.

:::note
A bizalmasként megjelölt e-mail-címet a Monica soha nem küldi el a Gravatarnak.
:::

## Időzóna

Keresd meg a várost, ahol vagy, vagy az országát, és válaszd ki a listából. Kattinthatsz a térképre is, vagy válaszd **Az eszközöm használata** lehetőséget, hogy a böngésződ által jelentett időzónát vegye át.

Az időzónád határozza meg, hogyan íródnak neked a dátumok és az időpontok. Nem mozgatja el a már beállított emlékeztetőket: mindegyik megtartja azt az időzónát, amellyel létrehozták, ahogy a @doc(reminders.how-they-work) elmagyarázza.

## A széfek listája

A bejelentkezés, a logóra kattintás és a beállításokból való kilépés egyenesen az alapértelmezett széfedbe visz. Másik széf megnyitásához használd a képernyő tetején lévő széfváltót, amely az **Új széf** lehetőséget is kínálja.

Ha több széfed van, és inkább minden alkalommal választanál közülük, menj a **Széfek** részhez, és kapcsold be ezt: **A széfek listájának megjelenítése**. A Monica ekkor ezeken a helyeken **A széfjeid** képernyőt mutatja, minden széfhez egy kártyával.

Új fióknál a lista ki van kapcsolva. Ha a fiókodat 2027 januárja előtt hoztad létre, bekapcsolva marad, amíg ki nem kapcsolod.

Amíg a lista ki van kapcsolva, az alapértelmezett széfed nem törölhető, mert oda visz a Monica. A gomb, **Ennek a széfnek a törlése**, szürkítve van, és megmondja, miért. A törléséhez előbb kapcsold vissza ezt: **A széfek listájának megjelenítése**. A többi széfed törölhető. A @doc(vaults.delete) elmagyarázza, mit távolít el egy széf törlése.

Ha egyáltalán nincs széfed, a Monica akkor is megmutatja **A széfjeid** képernyőt, hogy létrehozhasd az elsőt.

## Az első lépések útmutatója

Az útmutató egy kis panel minden képernyő sarkában. Nyolc lépést sorol fel, az első névjegy hozzáadásától egy névjegysablon testreszabásáig. Minden lépés arra a képernyőre visz, ahol elvégezheted, és amint elvégezted, kipipálódik, bármilyen sorrendben és bármelyik képernyőről.

Válaszd **Az útmutató kicsinyítése** lehetőséget, hogy csak a címe és a haladásod maradjon, vagy **Az útmutató elrejtése** lehetőséget, hogy eltüntesd. A visszahozásához kapcsold be **Az első lépések útmutatójának megjelenítése** beállítást az **Első lépések útmutatója** részben.

A haladásod megmarad, amíg az útmutató rejtve van, és amit közben teszel, az is számít. Ha később törölsz egy rekordot, a hozzá tartozó lépés nem vonódik vissza.

Új fióknál az útmutató be van kapcsolva. Ha a fiókodat 2027 januárja előtt hoztad létre, ki van kapcsolva, amíg be nem kapcsolod. A Monica ekkor kipipálja azokat a lépéseket, amelyekről meg tudja állapítani, hogy már elvégezted őket.

## A bejelentkezési képernyő nyelve

A nyelv, amelyet a bejelentkezési képernyőn választasz, arra a képernyőre és a látogatás hátralévő részére vonatkozik, az itt elmentettet is felülírva. Végleges módosításhoz itt változtasd meg.
