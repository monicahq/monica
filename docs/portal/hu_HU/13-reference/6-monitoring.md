---
id: hosting.monitoring
title: A példányod figyelése Sentryvel
description: Csatlakoztasd a saját Monicádat a Sentryhez, hogy lásd a hibáit, megszámold, mit csinál, és megtudd, hol tölti az idejét egy lassú oldal.
slug: figyeles
section: referencia
last_updated: 2026-12-04
---

# A példányod figyelése Sentryvel

Ez az oldal annak szól, aki a saját Monicáját üzemelteti. Ha a monicahq.com oldalon használod a Monicát, itt nincs mit beállítanod.

A [Sentry](https://sentry.io) figyelőszolgáltatás. Amint a Monicád ismeri egy Sentry-projekt címét, háromféle információt küld oda:

- **Hibák**, mindegyik azzal, mi vezetett hozzá, így előbb értesülsz egy problémáról, mint hogy a példányodat használók szólnának.
- **Mérések**, számlálók arról, mit csinál a példány: hányan jelentkeztek be ezen a héten, hány e-mail ment ki, milyen gyakran hívott egy asszisztens egy eszközt.
- **Profilok**, amelyek megmutatják, hol tölti az idejét egy lassú oldal vagy egy lassú háttérfeladat, függvényenként.

Ebből semmire nincs szükséged a Monica üzemeltetéséhez. Akkor használd, ha úgy szeretnéd tudni, hogy a példányod egészséges, hogy nem kell végigolvasnod a naplóit, vagy ha valami lassú, és tudni akarod, miért.

## A példány csatlakoztatása

Hozz létre egy projektet a Sentryben, Laravel típusút, és másold ki a címet, amelyet a Sentry ad neki (`https://`-sel kezdődik, és számmal végződik). Aztán add meg a példányod konfigurációjában:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

Ettől kezdve a hibák és a mérések eljutnak a Sentryhez. Hagyd üresen a címet, és semmi nem hagyja el a példányodat.

## A beállítások

| Beállítás | Mit csinál | Alapérték |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | A Sentry-projekted címe. Amíg üres, semmi nem megy ki. | Üres |
| `SENTRY_ENABLE_METRICS` | Elküldi az alábbi méréseket. Állítsd `false` értékre, hogy a hibák megmaradjanak, a számlálók pedig leálljanak. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | A kérések és feladatok azon hányada, amelyeket a Sentry elejétől végéig követ, `0` és `1` között. | Ki |
| `SENTRY_PROFILES_SAMPLE_RATE` | A követett kérések és feladatok azon hányada, amelyeket profiloznak is, `0` és `1` között. | Ki |

A `0.1` tízből egyet jelent. Az `1` mindet, ami akkor helyes, amíg kipróbálod, és költséges egy forgalmas példányon.

## Mit mér

Minden mérés egy számláló. A Sentry megmutatja, hányszor történt meg az általad választott időszakban, és lehetővé teszi, hogy a számlálót az attribútumai szerint bontsd.

| Mérés | Mikor számolja | Attribútumok |
| --- | --- | --- |
| `account.created` | Valaki fiókot hoz létre | `method`: `password`, `passkey` vagy `provider` |
| `account.deleted` | Egy fiókot törölnek | `requested_by`: `owner` vagy `administrator` |
| `sign_in` | Egy személy bejelentkezik, vagy elutasítják | `method`: `password`, `email_link`, `passkey` vagy `provider`. `outcome`: `accepted` vagy `refused` |
| `email.sent` | Egy e-mail kimegy | `type`: az e-mail fajtája, például `login_failed` vagy `new_login`, vagy `other` egy olyan e-mailnél, amelyet a Monica nem őriz a fiók naplójában |
| `mcp.tool_called` | Egy MCP-n át csatlakoztatott asszisztens meghív egy eszközt | `tool`: az eszköz neve, vagy `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` vagy `error` |
| `data.transferred` | Egy fiókexport, egy fiókimport vagy egy vCard-export befejeződik | `kind`: `account_export`, `account_import` vagy `vcard_export`. `outcome`: `succeeded`, `failed` vagy `refused` |

Néhány részlet megkönnyíti a számlálók olvasását:

- A kétlépcsős azonosítással történő bejelentkezést egyszer számolja, amikor a második lépés véget ér.
- Az az alkalmazás vagy asszisztens, amely a kulcsát vagy a kapcsolatát használja, nem számít bejelentkezésnek, ezért nem számolja.
- Egy csoport vCard-ként való exportálása minden kártyát egynek számol a fájlban.
- Ami hiba miatt visszavonódott, mielőtt befejeződött volna, azt nem számolja késznek.

A kéréseket, az adatbázis-lekérdezéseket és a feladatokat itt nem méri: az időtartamuk már eljut a Sentryhez, amint beállítasz követési hányadot.

## Hol tölti az idejét egy lassú oldal

A profilozáshoz két dolog kell.

Először be kell kapcsolni a követést, mert a Monica csak olyan kérést vagy feladatot profiloz, amelyet a Sentry már követ. Állítsd be mindkét hányadot:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Ezekkel az értékekkel a Sentry tízből egy kérést követ, és mindegyiket profilozza, amelyet követ. A követési hányad nélküli profilozási hányad semmit nem profiloz.

Másodszor a PHP-nek kell az Excimer bővítmény, amely rögzíti, mit csinál a kód futás közben. A Monica Docker-képe már tartalmazza. Ha a Monicát a saját szervereden telepíted, telepítsd a `pecl install excimer` paranccsal, engedélyezd, majd indítsd újra a PHP-t. Nélküle minden oldal továbbra is működik, a Sentry pedig egyszerűen nem kap profilt.

A Sentryben nyiss meg egy lassú kérést a **Traces** alatt. A profilja hozzá van csatolva, és megmutatja, mely függvények vitték el az időt.

:::note
Az `/up` címen lévő állapotellenőrzést soha nem követik és nem profilozzák, így egy figyelőszolgáltatás, amely percenként ellenőrzi, nem tölti meg a Sentry-projektedet.
:::

## Mi hagyja el a példányodat

A Monica soha nem küldi el egy címjegyzék tartalmát a Sentrynek. Egy mérés csak a fent felsorolt értékeket hordozza, mindegyiket egy rögzített listából választva: soha egy fiókot, egy személyt, egy széfet, egy e-mail-címet, vagy bármit, amit valaki írt. A Monica a Sentry személyes adatgyűjtését is kikapcsolva tartja, például a kéréseket küldők címeinek gyűjtését.

A hibajelentés tartalmazza a kód azon helyét, ahol történt, a profil pedig a lefutott függvények nevét.

## Következő lépések

- Nézd meg a számokat, amelyekkel a Monica dolgozik, a @doc(reference.limits) oldalon.
- Nézd meg, mely e-maileket küldi a példányod, a @doc(reference.emails) oldalon.
