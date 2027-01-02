---
id: signin.password
title: Bejelentkezés jelszóval
description: Jelentkezz be az e-mail-címeddel és a jelszavaddal, válaszd ki, hogy bejelentkezve maradj-e, és értsd meg, mit mond a Monica, ha elutasít.
slug: bejelentkezes-jelszoval
section: fiok-es-biztonsag
last_updated: 2026-12-20
---

# Bejelentkezés jelszóval

Jelentkezz be azzal az e-mail-címmel és jelszóval, amelyet a fiókod létrehozásakor választottál.

::::steps
:::step title="Nyisd meg a bejelentkezési képernyőt"
Nyisd meg a saját Monicádat, például a monicahq.com oldalt. Megnyílik az **Üdv újra itt** képernyő.

::screenshot{label="A bejelentkezési űrlap az E-mail-cím, a Jelszó, az Emlékezz rám 30 napig, az Elfelejtetted a jelszavad? és a Folytatni gombbal" src="1-auth.login.new.webp"}
:::

:::step title="Add meg az adataidat"
Írd be az e-mail-címedet az **E-mail-cím**, a jelszavadat a **Jelszó** mezőbe.
:::

:::step title="Válaszd ki, hogy bejelentkezve maradsz-e"
Az **Emlékezz rám … napig** négyzet alapból be van jelölve. Megmutatja, hány napig tart bejelentkezve a Monicád, 400 napig, hacsak az üzemeltetője nem választott más számot. Hagyd bejelölve olyan számítógépen, amelyet kizárólag te használsz, közös vagy nyilvános számítógépen pedig szüntesd meg a jelölést.
:::

:::step title="Folytasd"
Válaszd a **Folytatni** gombot. Ha bekapcsoltad a kétlépcsős azonosítást, a Monica ezután kódot kér, ahogy a @doc(security.two-factor) leírja.
:::
::::

## Amikor a Monica elutasít

A Monica ezt mondja: **Ezek az adatok nem egyeznek a nyilvántartásunkkal.** Ugyanezt mondja akkor is, ha a cím ismeretlen, ha rossz a jelszó, és ha a fiók nem használható. Ez szándékos: másik üzenet elárulná egy idegennek, hogy mely címekhez tartozik fiók.

Minden alkalommal, amikor valaki rossz jelszót ad meg egy létező fiókhoz, a Monica e-mailt küld a tulajdonosának, amelynek tárgya **Sikertelen bejelentkezési kísérlet a(z) Monica-fiókodon**. Ha te voltál, nyugodtan figyelmen kívül hagyhatod. Ha nem, nézd meg a @doc(security.suspicious-activity) oldalt.

Öt sikertelen kísérlet után ugyanarról a helyről ugyanarra a címre a Monica egy időre nem fogad el újabb próbálkozást, és ezt mondja: **Túl sok bejelentkezési kísérlet. Próbáld újra … másodperc múlva.** Várj, majd próbáld újra.

## Más belépési módok

- @doc(signin.magic-link), ha inkább nem gépelnél jelszót.
- @doc(signin.passkey), ha hozzáadtál ilyet.
- @doc(signin.forgot-password), ha már nem emlékszel rá.
