---
id: security.assistants
title: Csatlakoztatott alkalmazások kezelése
description: Nézd meg minden alkalmazást, amelynek engedélyezted a fiókod elérését, a Monica telefonos alkalmazását vagy egy MI-asszisztenst, és válaszd le azokat, amelyeket már nem használsz.
slug: csatlakoztatott-alkalmazasok
section: fiok-es-biztonsag
last_updated: 2026-12-10
---

# Csatlakoztatott alkalmazások kezelése

Egyes alkalmazások úgy érik el a fiókodat, hogy bejelentkezést és jóváhagyást kérnek tőled, nem API-kulccsal: ilyen a Monica telefonos alkalmazása, vagy egy MI-asszisztens, például a Claude vagy a ChatGPT. Minden jóváhagyás egy kapcsolat. Az alkalmazás addig jár el a nevedben, amíg ki nem jelentkezik, 30 napig használatlan nem marad, vagy le nem választod.

Minden alkalmazás ugyanúgy jelentkezik be. A Monica megnyitja a bejelentkezési oldalát, te úgy jelentkezel be, ahogy mindig, majd a Monica ezt kérdezi: **Csatlakozás**, utána az alkalmazás neve, és megmutatja azt a címet, ahová visszaküld. Csak akkor válaszd az **Engedélyezés** gombot, ha te indítottad a csatlakozást, mert az alkalmazás maga adja meg a nevét. A Monica ezt minden csatlakozáskor megkérdezi, még akkor is, ha korábban már engedélyezted.

A telefonos alkalmazás csatlakoztatásához lásd a @doc(security.mobile-app) oldalt. Az [MCP-útmutató](/docs/mcp) elmagyarázza, hogyan csatlakoztass asszisztenst.

## A csatlakoztatott alkalmazások megtekintése

Nyisd meg a beállításaidat, és válaszd a **Biztonság és hozzáférés** pontot. A **Mi jár el a nevedben** alatt nyisd meg a **Csatlakoztatott alkalmazások** részt. Minden kapcsolatot felsorol, a legújabbal kezdve. A telefonod például így jelenik meg: **Pixel 9**, utána a **Monica for mobile**, mit tehet, mikor csatlakozott és mikor használták utoljára. Az asszisztens a saját nevén jelenik meg. Ha semmi nincs csatlakoztatva, ezt látod: **Nincs csatlakoztatott alkalmazás**.

Minden bejelentkezés külön kapcsolat. Két telefon két sor, és egy kétszer csatlakoztatott asszisztens is két sor. Az az alkalmazás, amely API-kulcsot használ, az **API-kulcsok** alatt szerepel. Lásd a @doc(security.api-keys) oldalt.

:::note
Az az asszisztens, amelyet még azelőtt csatlakoztattál, hogy a kapcsolatokat listázni kezdték, egyetlen sorként jelenik meg az összes hozzáféréséhez. Továbbra is működik, és a leválasztása az összes hozzáférését megszünteti.
:::

## Alkalmazás leválasztása

Tedd ezt, ha elveszítesz egy telefont, eladod, vagy már nem használsz egy asszisztenst.

:::warning
Az alkalmazás azonnal elveszíti a hozzáférését, és újra meg kell kérdeznie téged, mielőtt visszatérhetne.
:::

::::steps
:::step title="Indítsd el"
Válaszd a **Leválasztás** gombot az alkalmazáson.
:::

:::step title="Erősítsd meg"
A Monica azt mondja, hogy az alkalmazás azonnal elveszíti a hozzáférését, a többi kapcsolatod pedig változatlan marad. Válaszd a **Leválasztás** gombot. A Monica előbb megkéri, hogy erősítsd meg, te vagy az.
:::
::::

A Monica azt mondja, hogy az alkalmazás le van választva. A többi telefonod, az asszisztenseid és az API-kulcsaid tovább működnek. Ha az alkalmazásból kijelentkezel, ugyanez történik az adott kapcsolattal.

## Amikor egy asszisztens hibát jelez

Ha a Monica egy eszköze meghibásodik, hiányzik, vagy félrevezet egy asszisztenst, az asszisztens jelentést küldhet a Monicád rendszergazdáinak, hogy javíthassák az eszközt. Arra kérik, hogy a saját szavaival írja le a kérésedet, és hagyja ki a neveket, a dátumokat és a széfjeid egyéb részleteit. A jelentés megmondja, melyik fiókból érkezett.

Minden jelentés megjelenik a fiókod naplójában, a hívás pedig az integrációs tevékenységedben.

## Nézd meg, mit tett egy alkalmazás vagy kulcs

Nyisd meg a beállításaidat, válaszd a **Biztonság és hozzáférés** pontot, nyisd meg a **Csatlakoztatott alkalmazások** részt, majd válaszd az **Integrációs tevékenység megtekintése** lehetőséget. Felsorol minden kérést, amelyet egy API-kulcs, egy csatlakoztatott alkalmazás vagy egy asszisztens intézett a fiókodhoz, a legújabbal kezdve, azokat is, amelyeket csak olvasott, és amelyeket a Monica elutasított. Egy kulcs vagy alkalmazás mellett a **Tevékenység** gombot választva csak az ő kéréseit látod.

Minden kérés megmondja, melyik kulcs vagy alkalmazás intézte, mit kért, hogyan végződött, és mennyi ideig tartott. Kinyitva látod azt az internetcímet, ahonnan jött, és az általa végzett módosításokat, amelyek a @doc(account.logs) oldalon is megjelennek. Az eltávolított alkalmazás vagy kulcs itt megtartja a nevét, a **Már nincs csatlakoztatva** jelöléssel.

A Monica csak a kérés által megnevezett rekordok azonosítóit őrzi meg, soha azt, amit elküldtek vagy kaptak. A kéréseket 90 nap után törli, vagy a példányod által beállított időszak után.
