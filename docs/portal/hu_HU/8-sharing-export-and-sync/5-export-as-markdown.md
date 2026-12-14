---
id: export.markdown
title: Névjegy exportálása Markdownként
description: Töltsd le vagy másold ki szöveges dokumentumként mindazt, amit egy névjegyről rögzítettél, hogy megőrizd, vagy átadd egy MI-asszisztensnek.
slug: nevjegy-exportalasa-markdownkent
section: megosztas-exportalas-es-szinkronizalas
last_updated: 2026-11-20
---

# Névjegy exportálása Markdownként

A Markdown egyszerű szöveg néhány jellel a címsorokhoz és listákhoz, így úgy is jól olvasható, ahogy van, és bármely MI-asszisztens megérti. Így exportálj egy névjegyet, ha kérdezni szeretnél egy asszisztenstől valakiről, például hogy mit vegyél Jimnek a születésnapjára, vagy ha olvasható másolatot akarsz megőrizni mindarról, amit róla írtál.

## Névjegy letöltése vagy kimásolása

::::steps
:::step title="Nyisd meg a névjegyet"
Nyisd meg annak az embernek az oldalát, akit exportálni szeretnél, például Pam Beesly-ét.
:::

:::step title="Töltsd le a fájlt"
Nyisd meg a **Névjegy szerkesztése** melletti menüt, és válaszd az **Exportálás Markdown formátumban** lehetőséget. A böngésződ letölt egy fájlt, amely a névjegyről kapja a nevét, például `pam-beesly.md`.

::screenshot{label="Phoebe Buffay oldalának teteje a Névjegy szerkesztése gombbal és a mellette lévő menügombbal" src="1-contacts.show.webp"}
:::

:::step title="Vagy másold ki a szöveget"
Válaszd inkább a **Másolás Markdown formátumban** lehetőséget. Ugyanez a szöveg a vágólapra kerül, készen arra, hogy beillesszd egy asszisztenssel folytatott beszélgetésbe. Az oldal ezt írja, amint ott van: **Másolva**.
:::
::::

## Mit tartalmaz a dokumentum

A dokumentum mindent tartalmaz, amit a névjegy oldala mutat, ugyanabban a sorrendben:

- a nevet, a becenevet és a név többi írásmódját;
- minden mezőt, amely tartalmaz értéket, az oldal és a szakasz alatt, amelyhez tartozik;
- a kapcsolatokat, kategóriák szerint;
- a tevékenységeket, a legújabbal kezdve, azzal, hogy kik voltak még ott;
- a csoportokat, az aktív emlékeztetőket és a kölcsönöket.

Az üres részek kimaradnak. A címsorok a te nyelveden íródnak, és amit te írtál, az pontosan úgy marad, ahogy írtad. A dokumentum akkor készül el, amikor kéred, és soha nincs eltárolva.

:::warning
A dokumentum tartalmazza a bizalmasnak jelölt mezőket is. Bárki vagy bármi, akinek vagy aminek átadod, elolvashatja őket, az asszisztens mögötti vállalatot is beleértve. Töröld belőle, amit nem akarsz megosztani, mielőtt beillesztenéd.
:::

## Programból vagy asszisztensből

Ugyanez a dokumentum elérhető az API-n és az MCP-kiszolgálón keresztül, így egy csatlakoztatott asszisztens egyetlen lépésben elolvashat egy teljes névjegyet. Az API-n és az MCP-n keresztül a bizalmas értékek csak akkor szerepelnek, ha a kulcs rendelkezik a bizalmas mezők hatókörével. Lásd az [API-referenciát](/docs/api) és az [MCP-kiszolgálót](/docs/mcp).

Minden exportálás, akár letöltöttél, kimásoltál vagy lekértél, bekerül a fiókod naplójába.

## Következő lépések

- @doc(export.vcard, "Exportáld a névjegyet vCardként"), hogy inkább egy címjegyzékbe kerüljön.
- @doc(integrations.overview, "Kapcsold össze a Monicát más eszközökkel"), hogy egy asszisztens közvetlenül olvashassa a széfjeidet.
