---
id: admin.flags
title: Kapcsolók be- és kikapcsolása
description: Ismerd meg, mi az a kapcsoló, és kapcsolj be vagy ki egyet minden fiókra vagy egyetlen fiókra, a rendszergazdai területről vagy a parancssorból.
slug: kapcsolok
section: sajat-peldany-uzemeltetese
last_updated: 2026-12-05
---

# Kapcsolók be- és kikapcsolása

Egy kapcsoló addig tartja elrejtve a még fejlesztés alatt álló képességet, amíg be nem kapcsolod. Ez az oldal elmagyarázza, mik a kapcsolók, és hogyan kapcsolhatsz át egyet mindenkire vagy egyetlen fiókra.

*A példány rendszergazdáinak.*

## Mi az a kapcsoló

A Monica egyes részei azelőtt megjelennek, hogy elkészülnének. Mindegyik mögött egy kapcsoló áll, és a kapcsoló ki van kapcsolva, amíg egy rendszergazda be nem kapcsolja. Egy képességet kipróbálhatsz először a saját fiókodon, majd mindenkinek odaadhatod, ha megbízol benne.

:::note
Egy új példányon az `mcp-server` kivételével minden kapcsoló ki van kapcsolva minden fiókra. A többi mögötti képességek a példányodon mindenki számára hiányoznak, amíg be nem kapcsolod őket.
:::

A kapcsoló csak a készenlétről szól, semmi másról. Soha nem függ csomagtól, és az önállóan üzemeltetett példányon ugyanúgy működik, mint bárhol máshol.

A kapcsolók ideiglenesek. Amikor egy képesség elkészül, a Monica egy új verziója mindenkinek odaadja, és a kapcsolója eltűnik. A lista ezért verzióról verzióra változik, és üres is lehet. Az írás idején olyan neveket tartalmaz, mint a `groups`, a `carddav` és a `vcard-export`. Vedd őket pusztán példának.

## Mit látnak az emberek, ha egy kapcsoló ki van kapcsolva

Akinek a kapcsolója ki van kapcsolva, annak semmi nem látszik a képességből: nincs menüpont, nincs gomb, nincs oldal. A Monica nem mutatja szürkén.

A kapcsoló kikapcsolása nem töröl semmit. Amit az emberek a képességgel készítettek, megmarad, és visszatér, amikor a kapcsolót újra bekapcsolod.

## Nyisd meg a Funkciókapcsolók képernyőt

Válaszd a felső sávban a **Rendszergazdai terület** lehetőséget, majd az oldalsávban a **Példány** alatt a **Funkciókapcsolók** pontot.

A képernyő minden kapcsolót a nevén sorol fel. A név alatt egy ilyen sor, például „Bekapcsolva 3 / 12 fióknál”, megmondja, hány fióknál van meg. Egy jelvény azt mondja: **Bekapcsolva minden fióknál** vagy **Kikapcsolva minden fióknál**. Ha a képernyő azt mondja: **Nincs deklarált kapcsoló**, a példányod minden képessége már mindenki számára elérhető.

## Kapcsolj át egy kapcsolót minden fiókra

::::steps
:::step title="Válaszd ki a kapcsolót"
A kapcsoló mellett válaszd a **Bekapcsolás minden fiókra** lehetőséget.
:::

:::step title="Olvasd el, mit csinál"
Egy kártya megmondja, mi fog történni. Válaszd a **Bekapcsolás** gombot.
:::

:::step title="Erősítsd meg, hogy te vagy az"
Add meg a jelszavadat, használj azonosítókulcsot, ha van, vagy válaszd a **Küldj egy megerősítő hivatkozást** lehetőséget. Egy ideig nem kérdez újra.
:::
::::

A képesség minden fióknál megjelenik, attól az oldaltól kezdve, amelyet az adott személy megnyit. A később létrehozott fiókoknál is megvan.

A visszavonásához válaszd a **Kikapcsolás minden fiókra** lehetőséget, majd a **Kikapcsolás** gombot.

:::warning
Egy kapcsoló kikapcsolása minden fiókra mindenkitől egyszerre elveszi a képességet, a következő megnyitott oldaltól kezdve. Az adataik megmaradnak, de nem érik el őket, amíg a kapcsolót újra be nem kapcsolják.
:::

## Kapcsolj át egy kapcsolót egy fiókra

Tegyük fel, hogy Rachel Green azt kérte, hogy mindenki más előtt kipróbálhasson egy képességet.

Nyisd meg a **Fiókok** pontot az oldalsávban, és válaszd ki az ő fiókját (lásd a @doc(admin.accounts) oldalt). A **Funkciókapcsolók** szakaszban minden kapcsoló **Be** vagy **Ki** állapotot mutat erre a fiókra. Válaszd a **Bekapcsolás** vagy a **Kikapcsolás** lehetőséget. A módosítás azonnali, és ez nem kér jelszót.

A szakasz **Kapcsolók minden fiókhoz** hivatkozása visszavisz a fő képernyőre.

## Az utolsó átkapcsolás számít

Egy egyetlen fiókra átkapcsolt kapcsoló csak arra a fiókra érvényes, amíg valaki át nem kapcsolja minden fiókra. A minden fiókra való átkapcsolás felülírja az egyes fiókokra külön hozott összes döntést, bármelyik irányban.

Például bekapcsolod a `groups` kapcsolót Rachelnek, majd kikapcsolod minden fiókra. Rachel is elveszíti. Kapcsold be neki újra, és csak neki lesz meg.

## A parancssorból

Két parancs ugyanezt teszi a szerver terminálján. Nem kérnek jelszót.

A `monica:list-flags` megmutatja minden kapcsolót, hogy minden fiókra be van-e kapcsolva, és hány fióknál van meg:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Egy valódi példány több kapcsolót listáz ennél a lerövidített példánynál. Ha egyáltalán nincs kapcsoló, a parancs ezt válaszolja: `No flag is declared.`

A `monica:switch-flag` a kapcsoló nevét várja, majd az `on` vagy `off` értéket, majd pontosan a két opció egyikét: az `--email=` opciót annak a személynek a címével, akinek a fiókjára gondolsz, vagy az `--every-account` opciót.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

A parancs elutasítja a nem létező kapcsolót, a címet, amelyet senki nem használ a példányon, az `on` vagy `off` helyett más állapotot, és a hívást, amelyben mindkét opció szerepel, vagy egyik sem. A címet a nagybetűitől függetlenül párosítja.

## Az MCP-kiszolgáló kapcsolója

Egy kapcsoló más: az `mcp-server`. Nem arra vár, hogy elkészüljön. Az elejétől be van kapcsolva, és véglegesen a listán marad. Ez az utad ahhoz, hogy visszavond az MCP-kiszolgálót, amely az MI-asszisztenseknek hozzáférést ad egy fiókhoz (lásd a @doc(security.assistants) oldalt), egyetlen fiókról vagy mindenkiről.

Ha egy fiókra ki van kapcsolva, az asszisztensek többé nem érik el azt a fiókot, új asszisztens nem csatlakoztatható, és az MCP-kiszolgálóról szóló oldalak eltűnnek. A már csatlakoztatott asszisztensek megmaradnak, és a személy a biztonsági beállításaiban azt olvassa, hogy az MCP-kiszolgáló egyelőre nem érhető el.

## Mi kerül feljegyzésre

Minden átkapcsolás bekerül a **Rendszergazdai napló** bejegyzései közé, a kapcsoló nevével, egyetlen fióknál pedig a személy nevével. A parancssorból végzett átkapcsolás is bekerül.

## Következő lépések

- @doc(admin.accounts) egy fiók megnyitásához és a kapcsolóinak megtekintéséhez.
- @doc(admin.configuration) azokhoz a beállításokhoz, amelyek nem kapcsolók.
- @doc(admin.overview) a rendszergazdai terület többi részéhez.
