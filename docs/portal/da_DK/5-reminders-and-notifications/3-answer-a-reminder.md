---
id: reminders.answer
title: Besvar en påmindelse
description: Fortæl Monica, om du huskede det eller glemte det, når en påmindelses dag kommer, og find, hvad der er forsinket eller på vej.
slug: besvar-en-pamindelse
section: pamindelser-og-notifikationer
last_updated: 2027-01-01
---

# Besvar en påmindelse

Når en påmindelses dag kommer, fortæller du Monica, om du gjorde det, den handlede om. Dit svar lukker den dato, stopper alt, der stadig venter på at blive sendt for den, og gemmes, så du over tid kan se, hvem du holder kontakten med.

## Hvor påmindelser venter

Hver dato, en påmindelse falder på, venter på dit svar tre steder:

- **På kontaktens side.** Panelet **Påmindelser** under fanen **Overblik** viser kontaktens datoer under **Alle**, **Forsinket**, **I dag** og **Kommende**.
- **På kontaktens påmindelsesside.** Vælg **Alle påmindelser om Chandler** nederst i det panel. Den tilføjer en **Historik** over de datoer, der allerede er besvaret, og viser, hvor mange af dem du huskede og glemte i de seneste 12 måneder.
- **I boksen.** Vælg **Påmindelser** i boksens sidepanel. **På vej** viser hver dato, der stadig mangler i boksen, med de forsinkede først. Under **Grupperet efter** vælger du **Hvornår den sendes** eller **Kontakt**.

::screenshot{label="Boksens skærm Påmindelser under fanen På vej, med én forsinket påmindelse om Chandler Bing, der viser Jeg huskede det og Jeg glemte det, derefter de kommende påmindelser" src="1-reminders.index.webp"}

Boksens **Påmindelser** har også to andre faner. **Sendt** viser de påmindelser, der allerede er leveret, og på hvilken kanal. **Historik** viser de svar, du har givet.

## Spørg en assistent, hvad der er på vej

En assistent, der er forbundet med Monica, kan besvare det samme spørgsmål som boksens oversigt i ét hug: »Hvad skal jeg huske i dag og i denne uge i min boks Venner?« Den viser, hvad der er forsinket, hvad der falder i dag, og hvad der kommer inden for de næste syv dage, for hver kontakt og gruppe i boksen. Bed om en længere periode, op til et år, og den ser længere frem.

For kun at spørge om fødselsdage siger du det: »Hvem har fødselsdag i dag, og hvem har snart?« Assistenten finder så også de fødselsdage, ingen har bedt om at blive mindet om, og fortæller dig, hvilken alder hver person fylder, når fødselsåret er kendt. En fødselsdag skrevet i et felt, der er markeret som følsomt, forbliver skjult for en assistent.

Læs @doc(integrations.overview) for at forbinde en assistent. Et script kan spørge om det samme via [API’et](/docs/api).

## Besvar en dato

På datoen vælger du et af de to svar:

- **Jeg huskede det**, hvis du gjorde det, påmindelsen handlede om. Du kan vælge det fra selve dagen.
- **Jeg glemte det**, hvis dagen gik. Du kan vælge det fra dagen efter.

Monica siger **Gemt som husket.** eller **Gemt som glemt.** og flytter datoen til historikken.

Et svar er endeligt. Når du har besvaret en dato, kan du ikke ændre svaret, og intet, der stadig venter på at blive sendt for den dato, går ud. Selve påmindelsen fortsætter: en årlig fødselsdag kommer igen næste år, med en ny dato at besvare.

En dato, du lader være ubesvaret, bliver under **Forsinket**. Den forhindrer ikke de næste datoer i at komme.

En påmindelse kan også oprette en opgave, hver gang den kommer, som @doc(tasks.overview) forklarer. Datoen og opgaven lukkes hver for sig: at besvare datoen fuldfører ikke opgaven, og at fuldføre opgaven besvarer ikke datoen.

## Når en påmindelse stopper

En påmindelse kan stoppe af sig selv, og dens side siger så hvorfor:

- **Intet sendes, mens posten er slettet.** Den kontakt, den handler om, blev slettet.
- **Denne påmindelse har ingen dato at følge.** Den læste en dato fra et felt, og datoen blev ryddet. Skriv datoen igen på kontakten med **Mind mig om denne dato** med flueben for at bygge en ny påmindelse.
- **Denne påmindelse har intet felt at læse.** Det felt, den læste, blev taget af kontaktens skabelon. Sæt feltet tilbage, så starter påmindelsen igen af sig selv.
- **Intet sendes, mens opgaven er lukket.** Genåbn opgaven, så kommer de datoer, der stadig mangler, tilbage.

## Næste skridt

- Læs @doc(reminders.how-they-work) for at vide præcis, hvornår en påmindelse når dig.
- @doc(reminders.create, "Opret endnu en påmindelse").
