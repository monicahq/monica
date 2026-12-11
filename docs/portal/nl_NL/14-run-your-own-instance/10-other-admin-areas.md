---
id: admin.other-areas
title: Andere onderdelen van de beheerruimte
description: Zoek op waarvoor de onderdelen support, agentrapporten, feedback op het wijzigingslogboek en facturering dienen, wat elk onderdeel inschakelt en wat je er kunt doen.
slug: andere-onderdelen-van-de-beheerruimte
section: je-eigen-instantie-draaien
last_updated: 2026-12-06
---

# Andere onderdelen van de beheerruimte

Vier onderdelen van de beheerruimte zijn alleen op sommige instanties van belang. Voor elk onderdeel zegt deze pagina waarvoor het dient, wat het inschakelt en wat je er kunt doen.

*Voor beheerders van een instantie.*

@doc(admin.overview) presenteert de beheerruimte als geheel. Elke wijziging die je in de onderstaande onderdelen aanbrengt, wordt vastgelegd in het **Beheerderslogboek**.

## Supportaanvragen

**Voor:** het lezen en beantwoorden van wat mensen sturen via **Hulp en support**, in het menu onder hun foto. Handig op elke instantie waar de beheerder niet de enige gebruiker is.

**Ingeschakeld door:** `MONICA_SUPPORT_ENABLED=true` in de omgeving. Het staat standaard uit en kan niet worden gewijzigd vanuit **Instantie-instellingen**. Zolang het uit staat, ontbreken dit onderdeel en elk supportscherm, en blijven aanvragen die al zijn geschreven bewaard. Mensen zien het item alleen als de instantie minstens één actieve beheerder heeft, zodat een aanvraag nooit op niemand wacht.

**Wat je kunt doen:**

- **De wachtrij lezen.** De weergaven zijn **Af te handelen**, **Wacht op de gebruiker**, **Opgelost** en **Alle**. Nieuwe aanvragen, en antwoorden van mensen op wie je wachtte, komen in **Af te handelen** terecht. Je kunt zoeken en filteren op **Categorie**, **GitHub** en **Leeftijd**.
- **Antwoorden.** Open een aanvraag en schrijf onder **Antwoorden**. Het antwoord wordt per e-mail naar de persoon gestuurd en getoond bij de aanvragen van die persoon, ondertekend met jouw naam. **Zet het dan op** kiest de status die de aanvraag krijgt wanneer je **Antwoord verzenden** kiest.
- **Een interne notitie achterlaten.** Kies **Interne notitie**, schrijf en kies dan **Notitie toevoegen**. Alleen beheerders zien die notitie en de persoon hoort nooit dat ze bestaat.
- **De status wijzigen.** Kies er een onder **Status** en kies **Verhuizing**. **Statusgeschiedenis** bewaart wie de aanvraag heeft verplaatst en wanneer.
- **Een GitHub-issue koppelen.** Schrijf onder **Gekoppelde GitHub-issues** het issue als `owner/repository#number` of plak het adres, en kies dan **Link**. Je hebt geen GitHub-account of token nodig: Monica slaat de verwijzing op en neemt nooit contact op met GitHub. De persoon ziet de gekoppelde issues bij de aanvraag. **Ontkoppelen** haalt er een weg.
- **Bijlagen lezen.** Bestanden die de persoon heeft gestuurd, staan onder het bericht en je kunt ze downloaden. Een antwoord kan geen bestand bevatten.

**Over dit verzoek** toont het account, de toegang ervan, de taal, de versie van Monica, hoeveel het account bevat en wanneer het zich heeft aangemeld, met **Dit account openen**.

## Agentrapporten

**Voor:** het lezen van de problemen die een AI-assistent tegenkwam tijdens het werken in iemands account. Als een tool van Monica faalt, ontbreekt of slecht is beschreven, kan de assistent met de tool `submit-feedback` een rapport sturen.

**Ingeschakeld door:** niets. Het onderdeel is er altijd en blijft leeg totdat een assistent een rapport stuurt. Rapporten blijven op je instantie en worden nergens anders naartoe gestuurd, dus het onderdeel is nuttig overal waar mensen een assistent verbinden.

**Wat een rapport bevat:** een soort (**Bug**, **Ontbrekende tool**, **Onduidelijke beschrijving** of **Verbetering**), een ernst (**Blokkeert de taak**, **Vraagt om een tijdelijke oplossing** of **Klein**), **Wat de persoon vroeg** (door de assistent in eigen woorden weergegeven, zonder namen of details uit de kluis), **Wat de agent probeerde**, **Wat er misging** en een **Voorgestelde oplossing** die niemand heeft gecontroleerd. De persoon voor wie de assistent werkte, ziet er één regel over in het eigen logboek.

**Wat je kunt doen:** filter op status, **Soort** en **Ernst**. Een **Nieuw** rapport kun je verplaatsen met **Aanvaarden** of **Sluiten**, een aanvaard rapport met **Markeren als opgelost** of **Sluiten**, en een opgelost of gesloten rapport met **Heropenen**. **Notitie toevoegen** laat een notitie achter voor de andere beheerders. **Kopiëren als Markdown** kopieert het hele rapport, bijvoorbeeld om het in een issue te plakken.

## Feedback op het wijzigingslogboek

**Voor:** het lezen van de reacties en stemmen die mensen achterlaten bij Wat is er nieuw, de lijst met wijzigingen die in Monica zijn aangebracht.

**Ingeschakeld door:** `MONICA_CHANGELOG_ENABLED=true`, standaard uit, of dezelfde instelling onder **Wat is er nieuw** in **Instantie-instellingen** (zie @doc(admin.configuration)). Zolang het uit staat, ontbreken Wat is er nieuw, de link ernaar en dit onderdeel. Reacties en stemmen blijven bewaard. Ze blijven op je instantie, dus inschakelen heeft alleen zin als je wilt horen van de mensen die de instantie gebruiken.

**Wat je kunt doen:**

- **Beoordelen.** Nieuwe reacties wachten onder **Te beoordelen** totdat je **Markeren als beoordeeld** kiest. De andere weergaven zijn **Privé**, **Verborgen** en **Alle reacties**.
- **Antwoorden.** Een antwoord op een openbare reactie wordt voor iedereen eronder getoond, ondertekend met jouw naam en een badge **Beheerder**. Een antwoord op een privéreactie wordt per e-mail naar de auteur gestuurd en niemand anders ziet het. Antwoorden markeert de reactie ook als beoordeeld.
- **Verbergen.** **Verbergen voor Wat is er nieuw** haalt een openbare reactie van de pagina voor iedereen behalve de auteur. **Weer tonen** zet haar terug. Een reactie verbergen markeert haar ook als beoordeeld. Een privéreactie kan niet worden verborgen, omdat niemand anders haar ziet.
- **De stemmen lezen.** **Stemmen** toont de wijzigingen die in de afgelopen 30 dagen zijn gepubliceerd, met hoeveel mensen ze leuk of niet leuk vinden.

## Facturering

**Voor:** controleren of een instantie die toegang verkoopt, via Stripe een betaling kan aannemen. Dit heeft zin op monicahq.com en op geen enkele gewone zelf gehoste instantie.

**Ingeschakeld door:** het onderdeel wordt altijd getoond. Als `MONICA_SELF_HOSTED` waar is, wat het voorbeeldbestand voor de omgeving instelt, zegt het scherm alleen **Deze instantie neemt geen betalingen aan, dus er is niets te tonen over Stripe.** Die waarde wordt in de omgeving ingesteld en is alleen leesbaar in **Instantie-instellingen**. Zonder de variabele gedraagt Monica zich als een instantie die toegang verkoopt.

**Wat het anders toont:**

- **Wat in de verkoop is.** Elk aanbod en het bedrag ervan in elke valuta, gelezen uit Stripe. De instantie leest deze catalogus elk uur opnieuw. **Catalogus opnieuw lezen** leest haar direct, zodat een prijs die in Stripe is gewijzigd elk prijsscherm bereikt zonder te wachten.
- **Bevestigingen van Stripe.** Of Stripe een ingeschakeld eindpunt voor deze instantie heeft, welke bevestigingen het niet stuurt en hoeveel er in de afgelopen 7 en 30 dagen zijn binnengekomen.
- **Wat facturatie oplevert.** Hoeveel accounts volledige toegang hebben en via welke weg, de stand van abonnementen, terugbetalingen en geschillen van de afgelopen 30 dagen, en betalingen per maand.

**Opnieuw controleren** voert de hele controle nog een keer uit.

## Volgende stappen

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
