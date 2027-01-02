---
id: tasks.overview
title: Haltu utan um það sem þú þarft að gera
description: Geymdu verkefni við hlið fólksins og hlutanna sem þau snúast um, í gegnum aðstoðarmann eða API, og láttu áminningu búa þau til fyrir þig.
slug: verkefni
section: hvelfingar
last_updated: 2027-01-01
---

# Haltu utan um það sem þú þarft að gera

Verkefni er eitt atriði sem þú ætlar þér að gera: panta borð fyrir afmæli Monicu, senda Ross bókina hans til baka, hringja í dýralækninn út af Marcel. Það er geymt í hvelfingu, við hlið fólksins og hlutanna sem það snýst um.

:::note
Verkefni hafa ekki skjá enn. Þú býrð þau til og lýkur þeim í gegnum aðstoðarmann sem er tengdur Monica, eða í gegnum [API](/docs/api). Síðan **Hvelfingar** telur verkefnin sem eru ógerð í hverri hvelfingu, og áminningarnar um verkefni birtast með hinum áminningunum þínum.
:::

## Hvað verkefni geymir

- **Titil**, og lengri lýsingu ef þú vilt.
- **Dag** sem því á að vera lokið fyrir, eða engan. Það hefur engan tíma dags.
- **Um hvað það snýst**: fólk, prófíla, hópa, athafnir, eigur, minnispunkta eða lista í sömu hvelfingu. Eitt verkefni getur snúist um fleiri en eitt af þessu.
- **Hver gerir það.** Það ert þú, nema þú biðjir um verkefni sem engum er úthlutað.
- **Önnur verkefni.** Verkefni getur komið á undan öðru, eða einfaldlega haft tengsl við það. Monica lætur þig vita þegar verkefni bíður eftir öðru og leyfir þér samt að ljúka því.

## Spurðu aðstoðarmann

Þegar aðstoðarmaður er tengdur, eins og @doc(integrations.overview) sýnir, segðu honum þá með venjulegum orðum hvað þú vilt:

- „Bættu við verkefni um að panta borð fyrir afmæli Monicu fyrir föstudag, um Monicu.“
- „Hvað þarf ég að gera í þessari viku í hvelfingunni Vinir?“
- „Ég pantaði borðið. Merktu það sem búið.“

## Ljúktu, hættu við eða eyddu

**Ljúktu** verkefni þegar það er búið. **Hættu við** það þegar þú hefur gefið það upp á bátinn og vilt halda skrá um það. Hvort tveggja er hægt að opna aftur.

:::warning
Verkefni sem er eytt fer ekki í ruslafötuna. Það er horfið fyrir fullt og allt, ásamt áminningum sínum. Það sem það snerist um helst.
:::

## Fáðu áminningu um verkefni

Verkefni getur haft eins margar áminningar og þú vilt, hverja á sínum degi. Þær berast þér á venjulegu rásunum þínum, eins og @doc(reminders.how-they-work) útskýrir. Þegar verkefninu er lokið eða hætt við það þagna þær. Þegar það er opnað aftur koma dagsetningarnar sem eru enn framundan aftur.

## Láttu áminningu búa til verkefnið

Sumar áminningar biðja þig að gera eitthvað í hvert sinn sem þær koma. Segjum að leigan hans Chandlers falli í gjalddaga fyrsta hvers mánaðar: biddu aðstoðarmann að láta áminninguna búa til verkefni og í hverjum mánuði finnurðu nýtt, nefnt eftir áminningunni, sem á að ljúka þann dag og snýst um Chandler.

Aðeins dagsetningarnar sem eru framundan búa til verkefni, og aldrei tvö fyrir sama dag. Þótt áminningunni sé breytt eða henni eytt haldast verkefnin sem þegar hafa verið búin til óbreytt.

Dagsetningu áminningarinnar og verkefni hennar er lokað hvoru í sínu lagi. Að ljúka verkefninu svarar ekki dagsetningunni, og @doc(reminders.answer, "svar við dagsetningunni") lýkur ekki verkefninu.

Áminning sem les reit sem er merktur viðkvæmur býr til verkefni sem segja jafn mikið og reiturinn. Aðstoðarmaður sér þau aldrei, og forskrift sér þau aðeins með API-lykli sem hefur leyfi til að lesa viðkvæma reiti.

## Verkefni í útflutningi

Þegar þú flytur aðganginn þinn út fylgja verkefni hans með: staða þeirra, saga, um hvað þau snúast, röð þeirra og áminningar. Þegar skráin er flutt inn koma þau aftur, með fáeinum undantekningum sem innflutningurinn telur upp fyrir þig:

- Tengingum við eigur, minnispunkta og lista er sleppt, því útflutningur inniheldur þær ekki enn.
- Öðrum sem verkefni var úthlutað er sleppt. Það sem þér var úthlutað er áfram þitt.
- Áminningu sem var stillt á einn dag sem þegar er liðinn er sleppt.

## Næstu skref

- @doc(integrations.overview, "Tengdu aðstoðarmann eða forskrift").
- @doc(reminders.create) um manneskju.
