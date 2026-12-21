---
id: troubleshoot.no-email
title: Ég fæ ekki tölvupósta
description: Athugaðu ruslpóstmöppuna, heimilisfangið og annálinn Sendir tölvupóstar til að komast að því hvers vegna innskráningar-, lykilorðs- eða áminningarpóstur barst ekki.
slug: eg-fae-ekki-tolvuposta
section: urraedaleit
last_updated: 2026-12-20
---

# Ég fæ ekki tölvupósta

Tölvupóstur sem þú áttir von á frá Monicu barst ekki: innskráningartengill, lykilorðstengill, staðfesting eða áminning.

## Athugaðu þín megin

1. **Bíddu í eina mínútu.** Tölvupóstar geta verið smástund á leiðinni.
2. **Líttu í ruslpóstmöppuna þína**, og í allar aðrar möppur sem póstforritið þitt flokkar skilaboð í.
3. **Athugaðu heimilisfangið.** Opnaðu stillingarnar þínar og veldu **Prófíll**. Monica skrifar á netfangið sem er sýnt þar, og aðeins það.
4. **Biddu aftur.** Nýr tengill kemur í stað þess gamla, svo opnaðu nýjasta tölvupóstinn.

## Athugaðu hvort Monica sendi hann

Ef þú getur skráð þig inn skaltu opna stillingarnar þínar, velja **Annálar** og skoða **Sendir tölvupóstar**. @doc(account.logs) útskýrir það.

- **Tölvupósturinn er skráður sem Afhent.** Póstþjónustan þín tók við honum. Líttu aftur í ruslpóst, eða spurðu póstþjónustuna þína.
- **Hann er skráður sem Skilaði sér ekki.** Ekki var hægt að afhenda hann. Athugaðu netfangið í prófílnum þínum.
- **Hann er skráður sem Á leiðinni.** Monica sendi hann. Sumar uppsetningar fá aldrei að vita hvað gerðist næst, svo þetta getur staðið óbreytt jafnvel fyrir tölvupóst sem barst.
- **Hann er alls ekki skráður.** Hann var aldrei sendur. Næsti hluti er fyrir þann sem rekur Monica þína.

## Fyrir þann sem rekur uppsetninguna

Þegar enginn tölvupóstur fer út skaltu athuga þetta, í þessari röð:

1. **Biðraðarvinnsla er í gangi og þjónar biðröðunum `high` og `low`.** Hver tölvupóstur sem Monica sendir bíður í biðröðinni `high`, nema prufuskilaboð tilkynningarásar, sem fara strax, og daglega samantektin og tölvupósturinn Halda sambandi, sem fara úr biðröðinni `low`. Án vinnslu sem sinnir þessum biðröðum er ekkert sent.
2. **Póstþjónusta er stillt.** Athugaðu póststillingar uppsetningarinnar, í umhverfinu eða á stillingaskjá stjórnandans.
3. **Póstsendirinn skrifar ekki í annálinn.** Með póstsendinum `log` eru tölvupóstar skrifaðir í annál forritsins í stað þess að vera sendir. Það er gagnlegt á þróunarvél og aldrei það sem þú vilt í notkun.

Áminningartölvupóstur þarf líka að tímaáætlarinn keyri á hverri mínútu, eins og @doc(troubleshoot.reminder-not-received) útskýrir.

Á monicahq.com skaltu hafa samband við okkur ef tölvupóstur sem þú átt von á berst ítrekað ekki.
