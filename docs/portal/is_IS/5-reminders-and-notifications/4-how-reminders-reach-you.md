---
id: reminders.how-they-work
title: Hvernig áminningar berast þér
description: Lærðu hvenær áminning er send, hvers vegna hún heldur sínu eigin tímabelti og hvað getur haldið henni til baka.
slug: hvernig-aminningar-berast-ther
section: aminningar-og-tilkynningar
last_updated: 2026-09-29
---

# Hvernig áminningar berast þér

Nákvæmlega hvenær þú færð að vita, á hvaða rás og hvað getur haldið áminningu til baka.

## Áminning og dagsetningar hennar

Áminning er regla: „Afmælisdagur Chandlers, á hverju ári 8. apríl, klukkan 9:00 að tíma í New York“. Hver dagur sem reglan lendir á er sín eigin dagsetning, sem þú svarar sérstaklega. Áminning sem endurtekur sig hefur margar dagsetningar og áminning sem gerist einu sinni hefur eina.

Monica geymir ekki allar framtíðardagsetningar í einu. Á hverri nóttu skipuleggur hún dagsetningarnar sem lenda á mánuðunum framundan, sjálfgefið 90 daga, og bætir fleirum við eftir því sem tíminn líður. Þess vegna sýnir **Áminningar** hvelfingarinnar næstu mánuði en ekki næstu tíu ár.

Þegar þú breytir áætlun áminningar aflýsir Monica dagsetningunum sem hún skipulagði og skipuleggur nýjar út frá nýju reglunni. Dagsetningar sem þú hefur þegar svarað haldast eins og þær voru.

## Á deginum

Dagsetning er á gjalddaga á sínum staðartíma, í tímabelti áminningarinnar sjálfrar. Á nokkurra mínútna fresti sendir Monica það sem er komið á gjalddaga, einu sinni á hverri rás sem þú kveiktir á. Áminning um 9:00 berst því klukkan 9:00, eða fáeinum mínútum síðar.

Ekkert er sent fyrir daginn. Monica varar þig aldrei við viku fyrir afmælisdag: ef þú vilt tíma til að kaupa gjöf skaltu bæta við annarri áminningu viku fyrr.

## Hvers vegna áminning heldur sínu eigin tímabelti

Hver áminning er stillt á tímabeltið sem þú valdir þegar þú bættir henni við og heldur því. Ef þú flytur frá New York til London berst áminningin um afmælisdag Chandlers samt klukkan 9:00 að tíma í New York, sem er 14:00 í London. Monica gerir þetta svo dagsetning sem er bundin stað reki aldrei til vegna þess að þú ferðaðist eða breyttir stillingu. Breyttu áminningunni til að gefa henni annað belti.

## Þegar rás bregst

Ef rás tekur ekki við tilkynningu reynir Monica aftur, sjálfgefið allt að þrjár tilraunir alls. Ef ekkert kemst í gegn á þeirri rás nokkrum sinnum í röð, sjálfgefið fimm, slekkur Monica á rásinni og sendir þér tölvupóst með efninu **Slökkt hefur verið á Telegram**, eða nafni þeirrar rásar sem brást, og segir hvað kom til baka. Ekkert glatast: lagaðu stillingarnar, kveiktu aftur á rásinni og hún flytur tilkynningar á ný. @doc(notifications.channels) sýnir hvar.

Tölurnar á þessari síðu eru sjálfgefin gildi. Sá sem rekur Monicu sem þú notar getur breytt þeim.

## Kyrrðartími og dagleg samantekt

Monica getur haldið tilkynningum á kyrrðartíma, til dæmis á nóttunni, og sent þær þegar honum lýkur. Hún getur líka sameinað tilkynningar dagsins í eina samantekt, senda á þeirri klukkustund sem þú velur, í stað einna skilaboða fyrir hverja.

Hvort tveggja er stillt í gegnum [API](/docs/api) í dag. Enginn skjár í forritinu breytir því enn.

## Hvað stöðvar áminningu

- **Þú svarar dagsetningunni.** Allt sem bíður þess að vera sent vegna þeirrar dagsetningar er fellt niður. @doc(reminders.answer) útskýrir svör.
- **Þú eyðir áminningunni.** Ekkert meira er sent.
- **Tengiliðnum hefur verið eytt.** Áminningar hans stöðvast með honum.
- **Dagsetningin sem hún las hverfur.** Afmælisáminning stöðvast þegar afmælisdagurinn er hreinsaður og hægt er að búa til nýja þegar þú skrifar dagsetninguna aftur. Hún stöðvast líka þegar reiturinn fer af sniðmáti tengiliðarins og byrjar sjálfkrafa aftur þegar reiturinn kemur aftur.
- **Ekki er kveikt á neinni rás.** Monica heldur áfram að skrá áminningarnar þínar og þú sérð þær aðeins þegar þú opnar forritið.

## Næstu skref

- @doc(notifications.channels, "Veldu hvernig þú færð tilkynningar").
- @doc(reminders.create, "Settu áminningu").
