---
id: troubleshoot.reminder-not-received
title: Een herinnering is niet aangekomen
description: Loop de controles in volgorde door, van de datum en tijdzone van de herinnering tot je kanalen, om te vinden waarom hij niet aankwam.
slug: herinnering-niet-ontvangen
section: problemen-oplossen
last_updated: 2026-09-29
---

# Een herinnering is niet aangekomen

Loop deze controles in volgorde door. Elke controle zegt waar je moet kijken. @doc(reminders.how-they-work) legt het hele pad van een herinnering naar je inbox uit.

## 1. Bestaat de herinnering, en is hij actief?

Open de pagina van het contact en dan **Alle herinneringen over …** onderaan het paneel **Herinneringen**. Open de herinnering.

- **Zijn pagina zegt dat hij is gestopt**, bijvoorbeeld **Er wordt niets verzonden zolang het record verwijderd is** of **Deze herinnering heeft geen datum om te volgen**. Het contact is verwijderd, of de datum die hij las is gewist of van het sjabloon gehaald. @doc(reminders.answer) somt elk geval op en wat je eraan doet.
- **De datum staat er nog niet.** Monica plant de datums van de komende maanden elke nacht. Een herinnering die je net hebt toegevoegd voor een dag ver in de toekomst, toont zijn datum misschien nog niet.

## 2. Is de datum al beantwoord?

Zodra een datum is gemarkeerd als **Ik dacht eraan** of **Ik ben het vergeten**, wordt er voor die datum niets meer verzonden. Kijk in de **Geschiedenis** van de herinnering.

## 3. Was het de juiste dag en tijd?

Een herinnering komt aan op zijn dag, op zijn lokale tijd, in zijn eigen tijdzone, en nooit eerder. Een herinnering die voor 9:00 uur in New York is ingesteld, komt om 15:00 uur aan in Parijs. Open de herinnering met **Bewerken** om zijn **Tijdzone** te zien, zoals @doc(reminders.create) uitlegt.

## 4. Staat een kanaal aan en werkt het?

Open je instellingen en kies **Meldingen**.

- **Elk kanaal staat uit.** Monica legt de herinnering vast maar verstuurt niets. Zet er een aan.
- **Een kanaal zegt dat het is uitgeschakeld.** Er kwam meerdere keren achter elkaar niets door, dus Monica is het niet meer gaan gebruiken en heeft je gemaild. Los de oorzaak op en zet het weer aan. Zie @doc(notifications.channels).
- **Kies Stuur een test** bij een kanaal. Komt de test aan, dan werkt het kanaal.

## 5. Is hij verzonden?

Kies in je instellingen **Logboek** en dan **Verzonden e-mails**. Een herinneringsmail staat er onder de bewoording van de herinnering. Staat hij er, dan zit het probleem tussen Monica en je inbox: zie @doc(troubleshoot.no-email).

Je kunt jezelf ook nu een kopie sturen: kies in de **Herinneringen** van de kluis **Meer** bij de herinnering en dan **Stuur mij een test**.

## 6. Stille uren en een dagelijkse samenvatting

Als je via de API stille uren of een dagelijkse samenvatting hebt ingesteld, kan een herinnering wachten tot de stille uren voorbij zijn, of aankomen in de samenvatting op het uur dat je hebt gekozen.

## Voor wie de instantie beheert

Herinneringen hebben twee dingen nodig die voortdurend draaien:

- **De planner**, elke minuut. Hij plant de datums elke nacht en verstuurt wat aan de beurt is elke vijf minuten.
- **Een wachtrijverwerker** die de wachtrijen `high` en `low` bedient.

Als de planner niet draait, wordt er nooit een herinnering verstuurd, terwijl testberichten wel blijven werken, waardoor het makkelijk te missen is.
