---
id: signin.forgot-password
title: Válassz új jelszót, ha elfelejtetted a régit
description: Kérj e-mailben hivatkozást, amellyel új jelszót választhatsz, és tudd meg, meddig érvényes a hivatkozás, és mit tesz ezután a Monica.
slug: elfelejtett-jelszo
section: fiok-es-biztonsag
last_updated: 2026-12-20
---

# Válassz új jelszót, ha elfelejtetted a régit

Kérj a Monicától e-mailben egy hivatkozást, és használd új jelszó választásához.

Ha csak be szeretnél jutni, gyorsabb egy olyan hivatkozás, amely bejelentkeztet: lásd a @doc(signin.magic-link) oldalt.

::::steps
:::step title="Kérj hivatkozást"
A bejelentkezési képernyőn válaszd az **Elfelejtetted a jelszavad?** lehetőséget. Írd be a címedet az **E-mail-cím** mezőbe, majd válaszd a **Küldj nekem egy hivatkozást** gombot.

::screenshot{label="Az Elfelejtetted a jelszavad? űrlap egy e-mail-cím mezővel és a Küldj nekem egy hivatkozást gombbal" src="1-auth.password.new.webp"}
:::

:::step title="Nyisd meg az e-mailt"
A Monica azt mondja, hogy úton van egy hivatkozás, ha a címhez tartozik fiók. Nyisd meg az e-mailt, amelynek tárgya **Válassz új jelszót ide: Monica**, és válaszd a **Válassz új jelszót** gombot. A hivatkozás egy óráig érvényes.
:::

:::step title="Válaszd ki az új jelszót"
Írd be az **Új jelszó** mezőbe, majd még egyszer a **Jelszó megerősítése** mezőbe. Legalább 12 karakter kell hozzá, kis- és nagybetűkkel, egy számmal és egy szimbólummal, és nem lehet olyan jelszó, amely ismert adatszivárgásból származik. Válaszd a **Jelszavam módosítása** gombot.
:::

:::step title="Jelentkezz be"
A Monica ezt mondja: **A jelszavadat megváltoztattuk. Mostantól ezzel jelentkezhetsz be.** Jelentkezz be az új jelszóval.
:::
::::

A Monica ezután e-mailt küld neked, amelynek tárgya **A(z) Monica jelszavad megváltozott**, hogy észrevedd, ha valaki más tette.

## Amit érdemes tudni

- **Az üzenet mindenkinek ugyanaz.** A Monica akkor is megerősíti, hogy úton van egy hivatkozás, ha a címhez nem tartozik fiók, így ezzel a képernyővel senki nem tudhatja meg, ki van regisztrálva.
- **Percenként egy hivatkozás.** Ha azonnal újra kérsz, nem megy ki újabb. Várj egy percet.
- **A régi hivatkozás megszűnik működni.** Ha letelt az egy óra, vagy már felhasználtad, a Monica elutasítja a hivatkozást. Kérj egy újat.
- **Máshol ki leszel jelentkeztetve.** A jelszó módosítása kijelentkeztet minden más böngészőben, ahol be voltál jelentkezve. A csatlakoztatott alkalmazások és az API-kulcsok tovább működnek.

Ha nem érkezik e-mail, nézd meg a levélszemét mappát, majd kérj újra.
