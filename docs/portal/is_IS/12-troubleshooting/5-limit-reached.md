---
id: troubleshoot.limit-reached
title: Ég rakst á takmörk
description: Finndu takmarkið sem Monica nefnir þegar hún neitar að bæta við hvelfingu, tengilið eða skrá, og sjáðu hvað þú getur gert.
slug: eg-rakst-a-takmork
section: urraedaleit
last_updated: 2026-09-29
---

# Ég rakst á takmörk

Monica neitar að bæta einhverju við og nefnir takmark. Flest takmörk tilheyra fríu leiðinni á monicahq.com. Uppsetning sem einhver rekur á eigin þjóni hefur engin þeirra, nema stærð einnar skrár og hraða beiðna. @doc(reference.limits) telur upp allar tölurnar.

Ekkert sem er þegar á aðganginum þínum er fjarlægt þegar þú nærð takmarki. Monica neitar aðeins næstu viðbót.

## Fría leiðin rúmar 1 hvelfingu

Þú reyndir að búa til aðra hvelfingu. Fría leiðin á monicahq.com rúmar eina. Fáðu fullan aðgang undir **Greiðslur** í stillingunum þínum, eða hafðu alla í hvelfingunni sem þú átt. @doc(vaults.introduction) útskýrir hvenær önnur hvelfing hjálpar.

## Fría leiðin rúmar 30 tengiliði í öllum hvelfingum samanlagt

Þú reyndir að bæta við tengilið umfram fríu leiðina. Ófullgerðir tengiliðir og tengiliðurinn sem stendur fyrir þig teljast ekki með. Þú getur:

- fengið fullan aðgang undir **Greiðslur** í stillingunum þínum;
- bætt einhverjum við sem @doc(contacts.add, "ófullgerðum tengilið") í staðinn, þegar nafn er allt sem þú þarft;
- sameinað fólk sem er skráð tvisvar, eins og @doc(duplicates.merge) sýnir.

## This file would take the account past the storage it is allowed.

Myndir og skrár teljast til geymslurýmis aðgangsins þíns: 100 MB í fríu leiðinni, og meira með fullum aðgangi. Fjarlægðu myndir eða skrár sem þú þarft ekki lengur, eða fáðu fullan aðgang.

## Skrá er of stór

Ein skrá getur verið allt að 10 MB sjálfgefið, og mynd af manneskju allt að 5 MB. Minnkaðu skrána áður en þú hleður henni upp.

## Of Margir Beiðnir

Forskrift, sími eða aðstoðarmaður sendi fleiri en 60 beiðnir á einni mínútu fyrir þína hönd. API og símasamstilling deila þessum kvóta. Bíddu í eina mínútu og hægðu síðan á forskriftinni. [API-handbókin](/docs/api) útskýrir hvernig á að stilla hraða beiðna.

## Þegar tölurnar eru aðrar

Sá sem rekur Monica þína getur sett önnur takmörk. Þegar hann gerir það nefna skilaboðin sem þú sérð töluna sem gildir fyrir þig.
