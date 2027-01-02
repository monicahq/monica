---
id: tasks.overview
title: Kövesd, mit kell elintézned
description: Tartsd a feladatokat azok mellett az emberek és dolgok mellett, amelyekről szólnak, egy asszisztensen vagy az API-n keresztül, és hagyd, hogy egy emlékeztető hozza létre őket neked.
slug: feladatok
section: szefek
last_updated: 2027-01-01
---

# Kövesd, mit kell elintézned

A feladat egyetlen dolog, amit meg akarsz tenni: asztalt foglalni Monica születésnapjára, visszaküldeni Rossnak a könyvét, felhívni az állatorvost Marcel ügyében. Egy széfben él, azok mellett az emberek és dolgok mellett, amelyekről szól.

:::note
A feladatoknak még nincs saját képernyőjük. A Monicához csatlakoztatott asszisztensen vagy az [API-n](/docs/api) keresztül hozhatod létre és fejezheted be őket. A **Széfek** oldal minden széfben számolja a még elvégzendő feladatokat, a feladatokra vonatkozó emlékeztetők pedig a többi emlékeztetőddel együtt jelennek meg.
:::

## Mit tartalmaz egy feladat

- **Egy címet**, és ha szeretnéd, egy hosszabb leírást.
- **Egy napot**, ameddig el kell készülnie, vagy egyet sem. Időpontja nincs.
- **Miről szól**: ugyanannak a széfnek az emberei, profiljai, csoportjai, tevékenységei, javai, jegyzetei vagy listái. Egy feladat többről is szólhat.
- **Ki végzi el.** Ez te vagy, hacsak nem kérsz senkihez sem rendelt feladatot.
- **Más feladatokat.** Egy feladat megelőzhet egy másikat, vagy egyszerűen kapcsolódhat hozzá. A Monica szól, ha egy feladat egy másikra vár, és így is hagyja, hogy befejezd.

## Kérd meg az asszisztenst

Ha már csatlakoztattál egy asszisztenst, ahogy a @doc(integrations.overview) oldal mutatja, mondd el neki egyszerű szavakkal, mit szeretnél:

- „Vegyél fel egy feladatot, hogy péntekig foglaljak asztalt Monica születésnapjára, és kapcsold Monicához.”
- „Mit kell elintéznem ezen a héten a Friends széfemben?”
- „Lefoglaltam az asztalt. Jelöld késznek.”

## Befejezés, visszavonás vagy törlés

**Fejezd be** a feladatot, ha elkészült. **Vond vissza**, ha feladtad, de szeretnéd, hogy nyoma maradjon. Mindkettő újranyitható.

:::warning
A törölt feladat nem kerül a kukába. Végleg eltűnik, az emlékeztetőivel együtt. Amiről szólt, az megmarad.
:::

## Emlékeztető egy feladatra

Egy feladatnak annyi emlékeztetője lehet, amennyit csak szeretnél, mindegyik a saját napján. A szokásos csatornáidon érnek el, ahogy a @doc(reminders.how-they-work) oldal elmagyarázza. A feladat befejezése vagy visszavonása elnémítja őket. Az újranyitás visszahozza a még hátralévő dátumokat.

## Hagyd, hogy egy emlékeztető hozza létre a feladatot

Egyes emlékeztetők arra kérnek, hogy minden alkalommal tegyél valamit. Tegyük fel, hogy Chandler lakbére minden hónap elsején esedékes: kérd meg az asszisztenst, hogy az emlékeztető hozzon létre feladatot, és minden hónapban találsz egy újat, amely az emlékeztető nevét viseli, aznapra szól, és Chandlerhez tartozik.

Csak az ezután következő dátumok hoznak létre feladatot, és ugyanarra a napra soha nem kettőt. Az emlékeztető módosítása vagy törlése a már létrehozott feladatokat úgy hagyja, ahogy vannak.

Az emlékeztető dátuma és a hozzá tartozó feladat külön zárul le. A feladat befejezése nem válaszol a dátumra, és a @doc(reminders.answer, "dátum megválaszolása") nem fejezi be a feladatot.

A bizalmasnak jelölt mezőt olvasó emlékeztető olyan feladatokat hoz létre, amelyek annyit mondanak, amennyit a mező. Egy asszisztens soha nem látja őket, egy szkript pedig csak olyan API-kulccsal, amely olvashatja a bizalmas mezőket.

## Feladatok egy exportban

Amikor exportálod a fiókodat, a feladatai is vele mennek: az állapotuk, az előzményeik, hogy miről szólnak, a sorrendjük és az emlékeztetőik. A fájl importálása visszahozza őket, néhány kivétellel, amelyeket az import felsorol neked:

- A javakra, jegyzetekre és listákra mutató összekapcsolások kimaradnak, mert az export ezeket még nem viszi magával.
- Ha egy feladat valaki máshoz volt rendelve, az a személy kimarad. Ami hozzád volt rendelve, az a tiéd marad.
- Az egyetlen, már elmúlt napra beállított emlékeztető kimarad.

## Következő lépések

- @doc(integrations.overview, "Csatlakoztass egy asszisztenst vagy egy szkriptet").
- @doc(reminders.create) egy személyről.
