---
id: troubleshoot.no-email
title: Nem kapok e-maileket
description: Ellenőrizd a levélszemét mappát, a címedet és az Elküldött e-mailek naplót, hogy kiderüljön, miért nem érkezett meg egy bejelentkezési, jelszó- vagy emlékeztető e-mail.
slug: nem-kapok-e-maileket
section: hibaelharitas
last_updated: 2026-12-20
---

# Nem kapok e-maileket

Egy e-mail, amelyet a Monicától vártál, nem érkezett meg: bejelentkezési hivatkozás, jelszóhivatkozás, megerősítés vagy emlékeztető.

## Ellenőrizd a saját oldaladon

1. **Várj egy percet.** Az e-mailek egy kis időt igénybe vehetnek.
2. **Nézd meg a levélszemét mappát**, és bármely más mappát, amelybe a levelezőprogramod az üzeneteket rendezi.
3. **Ellenőrizd a címet.** Nyisd meg a beállításaidat, és válaszd a **Profil** lehetőséget. A Monica az ott látható címre ír, és csak arra.
4. **Kérj újra.** Az új hivatkozás felváltja a régit, ezért a legújabb e-mailt nyisd meg.

## Nézd meg, elküldte-e a Monica

Ha be tudsz jelentkezni, nyisd meg a beállításaidat, válaszd a **Naplók** lehetőséget, és nézd meg az **Elküldött e-mailek** részt. A @doc(account.logs) elmagyarázza.

- **Az e-mail Kézbesítve állapotban szerepel.** A levelezőszolgáltatód elfogadta. Nézd meg újra a levélszemétben, vagy kérdezd a levelezőszolgáltatódat.
- **Visszapattant állapotban szerepel.** Nem lehetett kézbesíteni. Ellenőrizd a címet a profilodban.
- **Úton állapotban szerepel.** A Monica elküldte. Egyes példányok soha nem tudják meg, mi történt ezután, ezért ez még egy megérkezett e-mailnél is így maradhat.
- **Egyáltalán nem szerepel.** Soha nem lett elküldve. A következő rész annak szól, aki a Monicádat üzemelteti.

## Annak, aki a példányt üzemelteti

Ha egyáltalán nem megy ki e-mail, ellenőrizd ezeket, sorrendben:

1. **Fut egy sorfeldolgozó, és a `high` és a `low` sort szolgálja ki.** Minden e-mail, amelyet a Monica küld, a `high` soron vár, kivéve egy értesítési csatorna tesztüzenetét, amely azonnal kimegy, valamint a napi összefoglalót és a Kapcsolattartás e-mailt, amelyek a `low` sorból mennek ki. Ha semmi nem dolgozza fel ezeket a sorokat, semmi nem megy ki.
2. **Be van állítva egy levelezőszolgáltatás.** Ellenőrizd a példány levelezési beállításait, a környezetben vagy a rendszergazdai konfigurációs képernyőn.
3. **A levélküldő nem a naplóba ír.** A `log` levélküldővel az e-mailek elküldés helyett az alkalmazásnaplóba íródnak. Ez fejlesztői gépen hasznos, éles használatban soha nem az, amit akarsz.

Egy emlékeztető e-mailhez az is kell, hogy az ütemező percenként fusson, ahogy a @doc(troubleshoot.reminder-not-received) elmagyarázza.

A monicahq.com-on lépj velünk kapcsolatba, ha egy várt e-mail folyamatosan elmarad.
