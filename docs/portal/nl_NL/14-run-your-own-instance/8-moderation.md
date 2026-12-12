---
id: admin.moderation
title: Inzendingen voor de marktplaats modereren
description: Lees wat iemand naar de marktplaats heeft gestuurd, laat het toe in de catalogus of weiger het met een reden, en weet wat de auteur te horen krijgt.
slug: marktplaatsinzendingen-modereren
section: je-eigen-instantie-draaien
last_updated: 2026-12-05
---

# Inzendingen voor de marktplaats modereren

Niets komt op de marktplaats van je instantie voordat een beheerder het heeft gelezen. Deze pagina laat zien waar inzendingen wachten, hoe je er een aanvaardt of weigert en wat de auteur ontvangt.

*Voor beheerders van een instantie.*

@doc(marketplace.overview, "De marktplaats") is de openbare catalogus van sjablonen en secties die mensen hebben gebouwd en aanbieden aan iedereen op de instantie.

## De wachtrij is voorlopig leeg

Mensen kunnen nog niets indienen. Het scherm waar iemand een sjabloon deelt, zegt **Een vermelding schrijven kan nog niet**, en geen enkele instelling van de instantie opent het eerder. Zolang publiceren nog niet is gebouwd, toont **Marktplaatsbeoordeling** **Er staat niets te wachten**, en alles hieronder beschrijft wat je gaat doen zodra er inzendingen binnenkomen.

De catalogus zelf wordt achtergehouden door de functievlag `marketplace`. @doc(admin.flags) legt uit hoe je een functievlag inschakelt.

## Waar inzendingen wachten

Kies in de beheerruimte **Marktplaatsbeoordeling**, onder **Af te handelen**. Het **Overzicht** zegt ook hoeveel inzendingen er wachten, met een link die **Moderatie openen** heet.

De lijst bevat elke versie die op een beslissing wacht, de oudste eerst. Elke auteur stuurt een versie van een vermelding in, dus een vermelding die al in de catalogus staat, komt hier terug wanneer de auteur een nieuwe versie instuurt. Een regel geeft de naam van de vermelding, de auteur, de categorie, het versienummer, de dag waarop de versie is ingestuurd en hoe lang die al wacht.

## Een inzending lezen

::::steps
:::step title="De inzending openen"
Kies **Lees het** op de regel van de inzending. Bovenaan het scherm staan nogmaals de auteur, de categorie, de versie en de dag van indiening.
:::

:::step title="Lezen wat de auteur zegt"
**Wat de auteur zegt** bevat de **Samenvatting** en de **Beschrijving** die mensen in de catalogus gaan lezen. Als de auteur een update heeft toegelicht, toont **Wat er in deze versie is veranderd** dat.
:::

:::step title="Lezen wat mensen zullen installeren"
**Wat mensen zullen installeren** toont de structuur die deze versie in een account kopieert, precies zoals die is ingestuurd. Die wordt getoond als gestructureerde tekst (JSON), niet als voorbeeld van het sjabloon. Controleer of die overeenkomt met de beschrijving en of er geen veld iets bevat wat niet openbaar hoort te zijn.
:::

:::step title="Beslissen"
**Je beslissing** bevat de twee keuzes die hieronder worden beschreven.
:::
::::

:::warning
Een beslissing is definitief. Zodra een versie is aanvaard of geweigerd, zegt het scherm alleen nog wie heeft beslist, en de beheerruimte heeft geen manier om dat terug te draaien.
:::

## Toelaten in de catalogus

Kies **Toelaten in de catalogus**. Monica bevestigt met **Het staat in de catalogus.**

- De versie wordt vanaf dat moment de versie die mensen uit de catalogus installeren.
- Niemand die een eerdere versie heeft, wordt verplaatst. Een kopie die iemand al heeft geïnstalleerd, blijft precies zoals ze is.
- De auteur ontvangt een e-mail met als titel de naam van de vermelding gevolgd door **staat in de marktplaats**. Daarin staat welke versie is goedgekeurd, en er zit een knop in, **Bekijk het in de marktplaats**.

## Weigeren

Schrijf de reden in **Waarom het wordt geweigerd** en kies dan **Deze versie weigeren**. De reden is verplicht en de auteur leest die woord voor woord, dus schrijf op wat de auteur zou moeten herstellen.

Ross Geller dient bijvoorbeeld versie 2 in van een sjabloon met de naam Museum colleagues, en een veld vraagt om een huisadres dat de beschrijving nergens noemt. Je zou kunnen schrijven: “Het veld Huisadres komt niet voor in de beschrijving. Verwijder het of leg uit waarvoor het dient en stuur dan een nieuwe versie in.”

- De versie blijft buiten de catalogus.
- Als een eerdere versie van dezelfde vermelding al in de catalogus staat, blijft die eerdere versie daar staan en blijven mensen die installeren.
- De auteur ontvangt een e-mail die zegt dat de versie niet is aanvaard en die jouw reden toont. De e-mail zegt ook dat niets van wat de auteur heeft gebouwd is aangeraakt en dat er niets uit het account is verwijderd.

De auteur reageert op een weigering door een nieuwe versie in te sturen, die terugkomt in deze wachtrij.

## Wat er wordt bewaard

Beide beslissingen worden vastgelegd in het **Beheerderslogboek**, met jouw naam, het versienummer en de naam van de vermelding. De vermelding bewaart ook de naam van de beheerder die heeft beslist. Dat ziet een andere beheerder wanneer die een versie opent waarover al is beslist.

## Volgende stappen

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
