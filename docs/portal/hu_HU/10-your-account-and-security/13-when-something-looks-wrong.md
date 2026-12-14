---
id: security.suspicious-activity
title: Egy e-mail szerint valaki bejelentkezett
description: Keresd meg a Monica egyik biztonsági e-mailjének tárgyát, tudd meg, mit jelent, és nézd meg, mit tegyél, ha nem te jelentkeztél be.
slug: ha-valami-gyanus
section: fiok-es-biztonsag
last_updated: 2026-10-29
---

# Egy e-mail szerint valaki bejelentkezett

A Monica e-mailt küld neked, ha történik valami a fiókodba vezető úttal. Legtöbbször te voltál. Ez az oldal segít eldönteni, és megmondja, mit tegyél, ha nem. Alább keresd meg a kapott e-mail tárgyát.

## Sikertelen bejelentkezési kísérlet a(z) Monica-fiókodon

Valaki beírta a címedet és egy rossz jelszót. Ha te voltál, hagyd figyelmen kívül. Ha nem, valaki ismeri a címedet, és találgat: @doc(security.password, "módosítsd a jelszavadat") olyanra, amelyet sehol máshol nem használsz, és @doc(security.two-factor, "kapcsold be a kétlépcsős azonosítást").

## Jelszó nélkül jelentkeztél be ide: Monica

Valaki a címedre küldött bejelentkezési hivatkozást használt. Ha nem te voltál, annak, aki ezt tette, hozzáférése lehet a postaládádhoz. Előbb védd meg az e-mail-fiókodat, aztán módosítsd a Monica-jelszavadat.

## Azonosítókulccsal jelentkeztél be ide: Monica

Egy azonosítókulcs bejelentkezett. Ha nem te voltál, távolítsd el azokat az azonosítókulcsokat, amelyeket nem ismersz fel, ahogy a @doc(security.passkeys) megmutatja, és módosítsd a jelszavadat.

## Google segítségével jelentkeztél be ide: Monica

A szolgáltatás neve változik: GitHub, Google, Apple, Microsoft, Facebook, vagy más szolgáltatás, amelyet a Monicád kínál. Ha nem te voltál, védd meg a fiókodat annál a szolgáltatásnál, majd válaszd le a Monicáról, ahogy a @doc(signin.provider) megmutatja.

## Bejelentkezés új helyről a(z) Monica-fiókodba

A fiókodba olyan internetcímről jelentkeztek be, amelyet a Monica az utolsó bejelentkezésednél még nem látott. A Monica csak ezt a címet hasonlítja össze az előzővel: az eszközről vagy az országról nem tud semmit. Utazás, VPN, új telefon, vagy akár az is okozhatja, hogy az internetszolgáltatód megváltoztatta a címedet, ezért gyakran nem jelent semmit. Ha nem ismered fel az időpontot, módosítsd a jelszavadat.

## Azonosítókulcs került hozzáadásra vagy eltávolításra a Monica-fiókodnál

Ha nem te tetted, valaki más hozzáférhetett a fiókodhoz. Azonnal módosítsd a jelszavadat, és távolítsd el azokat az azonosítókulcsokat, amelyeket nem ismersz fel.

## Jelszó lett beállítva, módosítva vagy eltávolítva

A tárgyak: **Jelszó lett beállítva a(z) Monica-fiókodon**, **A(z) Monica jelszavad megváltozott** és **A(z) Monica jelszavadat eltávolítottuk**. Ha nem te tetted, @doc(signin.forgot-password, "kérj azonnal hivatkozást új jelszó választásához"), és ellenőrizd az azonosítókulcsaidat és a csatlakoztatott szolgáltatásokat.

## A(z) Google leválasztva a(z) Monica fiókjáról

Egy szolgáltatás már nem jelentkeztet be. Más nem változott. Ha nem te tetted, csatlakoztasd újra a biztonsági beállításaidban.

## Védd meg a fiókodat

Ha úgy gondolod, hogy valaki más hozzáfért a fiókodhoz:

1. @doc(security.password, "Módosítsd a jelszavadat") olyanra, amelyet sehol máshol nem használsz.
2. A **Biztonság és hozzáférés** oldalon nyisd meg az **Eszközök** részt a **Hol vagy bejelentkezve** alatt, és távolíts el minden eszközt, amelyet nem ismersz fel. A következő kérésénél bejelentkezést kér. Hogy az általad használt kivételével minden munkamenetet befejezz, válaszd a **Kijelentkezés mindenhol máshol** gombot, és írd be a jelszavadat.
3. Ugyanott távolíts el minden azonosítókulcsot, API-kulcsot vagy csatlakoztatott asszisztenst, amelyet nem ismersz fel.
4. @doc(security.two-factor, "Kapcsold be a kétlépcsős azonosítást").
5. Olvasd el @doc(account.logs, "a tevékenységnaplódat"), hogy lásd, mi történt.
