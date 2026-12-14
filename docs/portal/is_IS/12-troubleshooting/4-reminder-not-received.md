---
id: troubleshoot.reminder-not-received
title: Áminning barst ekki
description: Farðu í gegnum athuganirnar í röð, frá dagsetningu áminningarinnar og tímabelti til rásanna þinna, til að finna hvers vegna hún barst ekki.
slug: aminning-barst-ekki
section: urraedaleit
last_updated: 2026-09-29
---

# Áminning barst ekki

Farðu í gegnum þessar athuganir í röð. Hver þeirra segir hvar á að líta. @doc(reminders.how-they-work) útskýrir alla leiðina frá áminningu til pósthólfsins þíns.

## 1. Er áminningin til og virk?

Opnaðu síðu tengiliðarins og síðan **Allar áminningar um …** neðst í spjaldinu **Áminningar**. Opnaðu áminninguna.

- **Síðan hennar segir að hún sé stöðvuð**, til dæmis **Ekkert er sent á meðan færslan er eydd** eða **Þessi áminning hefur enga dagsetningu til að fylgja**. Tengiliðnum hennar var eytt, eða dagsetningin sem hún las var hreinsuð eða tekin af sniðmátinu. @doc(reminders.answer) telur upp hvert tilvik og hvað á að gera.
- **Dagsetningin er ekki skráð enn.** Monica skipuleggur dagsetningar næstu mánaða á hverri nóttu. Áminning sem þú varst að bæta við fyrir dag langt fram í tímann sýnir kannski ekki dagsetningu sína enn.

## 2. Var dagsetningunni þegar svarað?

Þegar dagsetning er merkt **Ég mundi** eða **Ég gleymdi** er ekkert meira sent fyrir hana. Líttu í **Saga** áminningarinnar.

## 3. Var það réttur dagur og tími?

Áminning berst á deginum sínum, á staðartíma sínum, í sínu eigin tímabelti, og aldrei fyrr. Áminning sem er stillt á 9:00 í New York berst klukkan 15:00 í París. Opnaðu áminninguna með **Breyta** til að sjá **Tímabelti** hennar, eins og @doc(reminders.create) útskýrir.

## 4. Er rás virk og í lagi?

Opnaðu stillingarnar þínar og veldu **Tilkynningar**.

- **Allar rásir eru slökktar.** Monica skráir áminninguna en sendir ekkert. Kveiktu á einni.
- **Rás segir að slökkt hafi verið á henni.** Ekkert komst í gegnum hana nokkrum sinnum í röð, svo Monica hætti að nota hana og sendi þér tölvupóst. Lagaðu orsökina og kveiktu aftur á henni. Sjá @doc(notifications.channels).
- **Veldu Senda prófun** á rás. Ef prófunin berst virkar rásin.

## 5. Fór hún út?

Í stillingunum þínum skaltu velja **Annálar** og síðan **Sendir tölvupóstar**. Áminningartölvupóstur er skráður undir orðalagi áminningarinnar. Ef hann er þar liggur vandinn á milli Monica og pósthólfsins þíns: sjá @doc(troubleshoot.no-email).

Þú getur líka látið senda þér afrit núna: í **Áminningar** hvelfingarinnar skaltu velja **Meira** á áminningunni og síðan **Senda mér prófun**.

## 6. Kyrrðartímar og daglegt yfirlit

Ef þú stilltir kyrrðartíma eða daglegt yfirlit í gegnum API getur áminning beðið þar til kyrrðartímanum lýkur, eða borist inni í yfirlitinu á klukkustundinni sem þú valdir.

## Fyrir þann sem rekur uppsetninguna

Áminningar þurfa tvennt í gangi allan tímann:

- **Tímaáætlarann**, á hverri mínútu. Hann skipuleggur dagsetningarnar á hverri nóttu og sendir það sem er á tíma á fimm mínútna fresti.
- **Biðraðarvinnslu** sem þjónar biðröðunum `high` og `low`.

Ef tímaáætlarinn keyrir ekki er engin áminning send, og prufuskilaboð virka samt, sem gerir auðvelt að missa af því.
