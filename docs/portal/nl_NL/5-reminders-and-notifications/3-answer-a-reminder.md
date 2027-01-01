---
id: reminders.answer
title: Een herinnering beantwoorden
description: Zeg tegen Monica of je eraan dacht of het vergat wanneer de dag van een herinnering komt, en vind wat te laat is of eraan komt.
slug: herinnering-beantwoorden
section: herinneringen-en-meldingen
last_updated: 2027-01-01
---

# Een herinnering beantwoorden

Als de dag van een herinnering komt, zeg je tegen Monica of je gedaan hebt waar het over ging. Je antwoord sluit die datum af, stopt alles wat nog op verzending wacht en wordt bewaard, zodat je na verloop van tijd kunt zien met wie je contact houdt.

## Waar herinneringen wachten

Elke datum waarop een herinnering valt wacht op je antwoord op drie plaatsen:

- **Op de pagina van het contact.** Het paneel **Herinneringen** van het tabblad **Overzicht** toont hun data, onder **Alle**, **Te laat**, **Vandaag** en **Binnenkort**.
- **Op de herinneringenpagina van het contact.** Kies onderaan dat paneel **Alle herinneringen van Chandler**. Het voegt een **Geschiedenis** toe van de data die al zijn beantwoord, en toont hoeveel ervan je onthield en vergat in de afgelopen 12 maanden.
- **In de kluis.** Kies in de zijbalk van de kluis **Herinneringen**. **Binnenkort** toont elke datum die in de kluis nog komt, met de data die te laat zijn eerst. Kies onder **Gegroepeerd op** voor **Wanneer ze verstuurd wordt** of **Contact**.

::screenshot{label="Het scherm Herinneringen van de kluis op het tabblad Binnenkort, met één herinnering die te laat is over Chandler Bing met Ik dacht eraan en Ik ben het vergeten, daarna de aankomende herinneringen" src="1-reminders.index.webp"}

De **Herinneringen** van de kluis hebben ook twee andere tabbladen. **Verstuurd** toont de herinneringen die al zijn bezorgd, en op welk kanaal. **Geschiedenis** toont de antwoorden die je gaf.

## Een assistent vragen wat eraan komt

Een assistent die met Monica is verbonden kan dezelfde vraag als het overzicht van de kluis in één keer beantwoorden: “Wat moet ik vandaag en deze week onthouden in mijn kluis Vrienden?” Hij toont wat te laat is, wat vandaag valt en wat er de komende zeven dagen aankomt, voor elk contact en elke groep van de kluis. Vraag om een langere periode, tot een jaar, en hij kijkt verder vooruit.

Om alleen naar verjaardagen te vragen, zeg je dat: “Wie is er vandaag jarig, en wie komt er aan?” De assistent vindt dan ook de verjaardagen waarvoor niemand om een herinnering vroeg, en vertelt je welke leeftijd elke persoon wordt als het geboortejaar bekend is. Een verjaardag in een veld dat als gevoelig is gemarkeerd, blijft voor een assistent verborgen.

Lees @doc(integrations.overview) om een assistent te verbinden. Een script kan hetzelfde vragen via de [API](/docs/api).

## Een datum beantwoorden

Kies op de datum een van de twee antwoorden:

- **Ik dacht eraan**, als je deed waar de herinnering over ging. Je kunt het kiezen vanaf de dag zelf.
- **Ik ben het vergeten**, als de dag voorbijging. Je kunt het kiezen vanaf de dag erna.

Monica zegt **Bewaard als eraan gedacht.** of **Bewaard als vergeten.** en verplaatst de datum naar de geschiedenis.

Een antwoord is definitief. Zodra je een datum beantwoordt, kun je het antwoord niet meer wijzigen, en wat nog op verzending wachtte voor die datum gaat niet meer uit. De herinnering zelf gaat door: een jaarlijkse verjaardag komt volgend jaar terug, met een nieuwe datum om te beantwoorden.

Een datum die je onbeantwoord laat, blijft onder **Te laat** staan. Dat houdt de volgende data niet tegen.

Een herinnering kan ook elke keer dat ze komt een taak aanmaken, zoals @doc(tasks.overview) uitlegt. De datum en de taak worden apart afgesloten: de datum beantwoorden voltooit de taak niet, en de taak voltooien beantwoordt de datum niet.

## Als een herinnering stopt

Een herinnering kan vanzelf stoppen, en haar pagina zegt dan waarom:

- **Er wordt niets verzonden zolang het record verwijderd is.** Het contact waar ze over gaat is verwijderd.
- **Deze herinnering heeft geen datum om te volgen.** Ze las een datum uit een veld, en de datum is gewist. Vul de datum opnieuw in bij het contact, met **Herinner mij aan deze datum** aangevinkt, om een nieuwe herinnering te bouwen.
- **Deze herinnering heeft geen veld om te lezen.** Het veld dat ze las is van het sjabloon van het contact gehaald. Zet het veld terug, en de herinnering begint vanzelf opnieuw.
- **Er wordt niets verzonden zolang de taak afgesloten is.** De taak waar ze over gaat is voltooid of geannuleerd. Heropen de taak, en de data die nog komen zijn terug.

## Volgende stappen

- Lees @doc(reminders.how-they-work) om precies te weten wanneer een herinnering je bereikt.
- @doc(reminders.create, "Nog een herinnering instellen").
