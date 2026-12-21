---
id: contacts.list
title: Find personer i en boks
description: Søg i personerne i en boks efter navn eller kaldenavn, filtrér og sortér listen, vælg, hvilke kolonner den viser, og arbejd på flere personer på én gang.
slug: find-personer
section: mennesker
last_updated: 2026-12-20
---

# Find personer i en boks

Find nogen hurtigt, og indret listen over personer, som du bedst kan lide den.

Listen findes i hver boks. Vælg **Personer** i boksens sidepanel. Tallet ved siden af tæller personerne i boksen.

::screenshot{label="Listen Personer i Privat-boksen, med filtrene Alle, Favoritter og Ufuldstændige kontakter, søgefeltet, et felt at sætte flueben i på hver række og Chandler Bing, Ross Geller og Rachel Green under Favoritter" src="1-contacts.index.webp"}

## Søg efter navn

Skriv i **Søg i navne og kaldenavne**, og tryk derefter på Enter. Få bogstaver er nok: `chan` finder Chandler Bing, og det gør `Chan Chan Man`, hans kaldenavn, også.

Søgningen ser kun på navne og kaldenavne i den boks, du er i. Den ser ikke inde i afsnit, så den finder ikke nogen ud fra e-mailadresse eller by, og den søger ikke i dine andre bokse.

## Filtrér listen

Menuerne over listen vælger, hvem den viser. Åbn en, og vælg, hvad du vil have: listen ændrer sig med det samme, og menuen viser dit valg igen.

- **Vis** vælger mellem **Alle**, **Favoritter** og **Ufuldstændige kontakter**. **Alle** viser hver fuld kontakt i boksen, favoritter først under deres egen overskrift og derefter **Alle andre**. **Ufuldstændige kontakter** viser de mennesker, du kender gennem en anden, og som du holder uden for hovedlisten. @doc(contacts.add) forklarer ufuldstændige kontakter.
- **Status** vælger mellem **I live og afdøde**, **I live** og **Afdød**.
- **Kategori** vises, når nogen på listen har en kategori. Vælg en kategori for at vise de personer, der har den, og vælg en anden for at lægge den til: listen viser så de personer, der har en hvilken som helst af dem. Vælg en valgt kategori igen for at fjerne den, eller **Alle kategorier** for at fjerne dem alle.
- **Gruppe** vises, når boksen rummer en gruppe. Den virker som **Kategori** og viser de personer, der i dag er medlemmer af gruppen. Nogen, der har forladt en gruppe, vises ikke.

Menuerne indsnævrer listen sammen: en gruppe og en kategori viser kun de personer, der er i begge. Når du har valgt noget, sætter **Ryd** alle menuer tilbage, som de var, og beholder din søgning.

Søgningen virker inden for de filtre, du har valgt. For at finde en ufuldstændig kontakt ud fra navn skal du først vælge **Ufuldstændige kontakter**.

**Statistik** om personerne i boksen findes i menuen ved siden af **Tilføj nogen**.

## Sortér listen

Vælg en kolonneoverskrift for at sortere efter den: **Navn**, **Kaldenavn**, **Talte sammen sidst** eller **Dato tilføjet**, når de kolonner vises. Vælg den samme overskrift igen for at vende rækkefølgen. Den overskrift, du sorterede efter, er markeret med en pil.

Sortering efter **Navn** følger det sprog, du læser Monica på. De fleste sprog sorterer personer efter efternavn. Islandsk, singalesisk, tamil og vietnamesisk sorterer dem efter fornavn. Hollandsk, tysk, fransk, spansk og portugisisk sorterer et efternavn som van Gogh eller de la Cruz under dets første ord, der ikke er et lille ord som van, de eller la. Japansk sorterer en person efter udtalen af navnet, når det er skrevet med hiragana eller katakana. @doc(account.preferences) forklarer, hvordan du ændrer sproget.

Monica husker dit filter og din sortering og åbner listen på samme måde næste gang.

## Vælg kolonnerne

Listen viser navnet og nogle få oplysninger ved siden af. Som standard er det **E-mail**, **Telefonnummer** og **Talte sammen sidst**. Du kan vælge andre oplysninger, ændre rækkefølgen og omdøbe deres overskrifter.

::::steps
:::step title="Åbn kolonneeditoren"
Vælg **Tilpas visningen** ved siden af søgefeltet. Skærmen **Tilpas kontaktlisten** åbner.

::screenshot{label="Skærmen Tilpas kontaktlisten, med kolonnen Navn låst først, E-mail, Telefonnummer og Talte sammen sidst med flueben og Skabelon uden flueben" src="2-contactListColumns.edit.webp"}
:::

:::step title="Vælg kolonnerne"
Sæt flueben ved en kolonne for at vise den, og fjern fluebenet for at skjule den. Vælg **Tilføj en kolonne** for at tilføje en anden oplysning, som en fødselsdag, datoen en person blev tilføjet eller et hvilket som helst felt fra dine skabeloner.
:::

:::step title="Arrangér dem"
Træk en kolonne i dens håndtag for at flytte den, eller sæt fokus på håndtaget og brug piletasterne. Skriv over en overskrift for at omdøbe den. **Navn** er altid synlig og først.
:::

:::step title="Gem"
Vælg **Gem ændringer**.
:::
::::

Kolonnerne hører til boksen, så hver boks kan vise forskellige oplysninger. Når du ændrer dem, ændres hverken dine skabeloner eller det, der står på nogens side. For at gå tilbage til de kolonner, Monica startede med, skal du vælge **Nulstil til standard**.

## Arbejd på flere personer på én gang

Sæt flueben i feltet i starten af en række for at vælge den person. Feltet i overskriften vælger alle på siden, eller ingen, når alle allerede er valgt. Mens nogen er valgt, vælger et tryk på en række den i stedet for at åbne den.

Filtrene og søgningen gør plads til en bjælke, der siger, hvor mange personer der er valgt, og hvad du kan gøre med dem:

- **Skift kategori** lægger alle valgte under den kategori, du vælger, i stedet for dem, de havde. **Fjern kategori** tager deres kategori af. En besked siger, hvor mange personer der blev ændret, og **Fortryd** sætter deres kategorier tilbage, som de var. En person, hvis skabelon ikke har noget kategorifelt, bliver, som vedkommende var, og beskeden siger det.
- **Slet** spørger først og nævner de personer, den vil slette. Alt, der er skrevet på deres poster, slettes med dem, og det kan ikke fortrydes. Kontakten, der repræsenterer dig, slettes aldrig, og de andre slettes stadig.

For at rydde valget skal du vælge krydset for enden af bjælken eller trykke på Escape. Hvis du ændrer filteret, søgningen, sorteringen eller siden, ryddes det også. Du kan arbejde på op til 500 personer på én gang.

## Lange lister

Listen viser personer en side ad gangen. Vælg **Vis flere** nederst for at se de næste. Når alle vises, siger Monica, at det er slutningen af listen.

## Næste skridt

- @doc(contacts.add, "Tilføj en person"), som ikke er på listen endnu.
- @doc(contacts.edit, "Ændr, hvad du ved") om en, du fandt.
