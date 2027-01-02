---
id: account.preferences
title: Vælg sprog, formater og tidszone
description: Angiv det sprog, de tids- og datoformater, de talseparatorer, den tidszone, den liste over bokse og den Kom i gang-guide, Monica bruger for dig på alle enheder.
slug: indstillinger
section: din-konto-og-sikkerhed
last_updated: 2027-01-01
---

# Vælg sprog, formater og tidszone

Åbn dine indstillinger, og vælg **Indstillinger**. Hvert valg gemmes, så snart du vælger det, og følger dig til alle enheder, du logger ind fra.

::screenshot{label="Skærmen Indstillinger, med Sprog, Tidsformat, Datoformat, Talformat, Links og tidszonevælgeren" src="1-settings.preferences.index.webp"}

## Sprog og formater

- **Sprog** er det sprog, Monica vises på. Monica taler 33 sprog. Dine kontakters navne sorteres også, som det sprog sorterer dem.
- **Tidsformat** er **24-timers**, som i 14:00, eller **12-timers**, som i 2:00 PM.
- **Datoformat** bestemmer rækkefølgen af dag, måned og år. Listen viser hvert valg som en eksempeldato, for eksempel 21/09/2026. Det første følger den sædvanlige rækkefølge i dit sprog.
- **Talformat** bestemmer skilletegnene i et tal. Listen viser hvert valg som et eksempel, for eksempel 1,234.56. Det første følger dit sprog.
- **Links** bestemmer, hvad adressen på en boks eller en person skrives med: **Læsbare navne**, for eksempel `/vaults/personal/contacts/rachel-green`, eller **Identifikatorer**, en streng af bogstaver og cifre, der aldrig ændres med et navn. Adresser, du allerede har gemt, virker under begge valg.

Linjen nederst i afsnittet viser klokkeslættet og datoen, som Monica vil skrive dem.

## Gravatar

Gravatar, på gravatar.com, er en gratis tjeneste, hvor folk knytter et billede til deres e-mailadresse. Mange websteder bruger den til at vise et ansigt ved siden af et navn. Hvis Rachel Green har en Gravatar til `rachel@friends.example`, kan ethvert websted, der kender den adresse, vise hendes billede.

Slå **Brug Gravatar til kontakter uden foto** til for at lade Monica gøre det samme. En person, du ikke har givet et foto, vises så med det billede, personen har valgt på Gravatar, i stedet for sine initialer, overalt hvor Monica viser personen: i lister, på personens side, i søgning og på oversigten. Monica prøver personens e-mailadresser i den rækkefølge, siden viser dem, og bruger den første, der har et billede. En person uden Gravatar beholder sine initialer.

Indstillingen er slået fra, indtil du slår den til. Et foto, du uploader, kommer altid først, så når du slår den til, erstatter det aldrig et billede, du har valgt.

### Hvad Gravatar får at vide

Monica spørger Gravatar på dine vegne, fra sin egen server, aldrig fra din browser. Gravatar modtager en forvrænget udgave af e-mailadressen, som den ikke kan gøre tilbage til adressen. Den modtager aldrig selve adressen, personens navn, dit navn eller din IP-adresse, og den får aldrig at vide, at forespørgslen kom fra dig.

Monica gemmer det billede, den modtager, i op til en uge, så Gravatar bliver sjældent spurgt. Billedet bliver kun vist: det gemmes ikke som personens foto, og det er ikke en del af en eksport eller af det, din telefon synkroniserer.

:::note
En e-mailadresse, der er markeret som følsom, sendes aldrig til Gravatar.
:::

## Tidszone

Søg efter den by, du er i, eller dens land, og vælg den på listen. Du kan også klikke på kortet eller vælge **Brug min enhed** for at tage den tidszone, din browser oplyser.

Din tidszone bestemmer, hvordan datoer og klokkeslæt skrives for dig. Den flytter ikke de påmindelser, du allerede har oprettet: hver beholder den tidszone, den blev oprettet med, som @doc(reminders.how-they-work) forklarer.

## Listen over bokse

Når du logger ind, klikker på logoet eller forlader indstillingerne, kommer du direkte til din standardboks. For at åbne en anden boks, brug boksvælgeren øverst på skærmen, som også tilbyder **Ny boks**.

Hvis du har flere bokse og hellere vil vælge en hver gang, så gå til **Bokse** og slå **Vis listen over bokse** til. Monica viser så i stedet **Dine bokse** de steder, med ét kort for hver boks.

Listen er slået fra for en ny konto. Hvis du oprettede din konto før januar 2027, forbliver den slået til, indtil du slår den fra.

Mens listen er slået fra, kan din standardboks ikke slettes, da det er dér, Monica fører dig hen. Knappen **Slet denne boks** er grået ud og siger hvorfor. For at slette den, slå først **Vis listen over bokse** til igen. Dine andre bokse kan stadig slettes. @doc(vaults.delete) forklarer, hvad sletning af en boks fjerner.

Hvis du slet ikke har nogen boks, viser Monica alligevel **Dine bokse**, så du kan oprette din første.

## Kom i gang-guiden

Guiden er et lille panel i hjørnet af hver skærm. Den viser otte trin, fra at tilføje din første kontakt til at tilpasse en kontaktskabelon. Hvert trin fører til den skærm, hvor du udfører det, og bliver hakket af, så snart du har gjort det, i vilkårlig rækkefølge og fra enhver skærm.

Vælg **Minimer guiden** for at gøre den mindre, så den kun viser sin titel og dine fremskridt, eller **Skjul guiden** for at fjerne den. For at få den tilbage, slå **Vis Kom i gang-guiden** til under **Kom i gang-guide**.

Dine fremskridt gemmes, mens guiden er skjult, og det, du gør i mellemtiden, tæller stadig med. Sletter du senere en post, fortrydes dens trin ikke.

Guiden er slået til for en ny konto. Hvis du oprettede din konto før januar 2027, er den slået fra, indtil du slår den til. Monica hakker så de trin af, som den kan se, du allerede har udført.

## Sproget på loginskærmen

Det sprog, du vælger på loginskærmen, gælder for den skærm og resten af det besøg, også selvom der er gemt et andet sprog her. For at ændre det for altid, ændr det her.
