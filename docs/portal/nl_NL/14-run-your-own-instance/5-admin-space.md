---
id: admin.overview
title: Waar de beheerruimte voor dient
description: Begrijp wat een beheerder kan doen in de beheerruimte, wat elk gebied bevat, wat buiten bereik blijft en hoe elke handeling wordt vastgelegd.
slug: beheerruimte
section: je-eigen-instantie-draaien
last_updated: 2026-12-20
---

# Waar de beheerruimte voor dient

In de beheerruimte zorg je voor de instantie als geheel: de accounts erop, wat mensen indienen, de instellingen en het overzicht van beslissingen. Deze pagina legt uit wat elk gebied doet en wat een beheerder nooit kan doen.

*Voor beheerders van een instantie.*

## De instantie, niet de kluizen

Iedereen op Monica heeft een eigen account, en wat iemand daarin bewaart is van die persoon alleen. Een beheerder heeft er bovenop zijn eigen account één extra bevoegdheid: de instantie besturen. Het is de enige verhoogde bevoegdheid die Monica kent.

Je gaat naar binnen met de knop **Beheerruimte** in de bovenbalk en keert terug naar je eigen account met **Beheerruimte verlaten**. Zolang je binnen bent, herinnert een banner je eraan: “Je kijkt naar de instantie, niet naar je eigen account. Alles wat je hier wijzigt, geldt voor elk account van de instantie.”

Zie @doc(admin.first-administrator) om de eerste keer binnen te komen.

## De gebieden

De beheerruimte opent op **Overzicht**. Het telt wat de instantie bevat sinds de installatie (accounts, personen, kluizen, contacten, opslag en verstuurde e-mails), hoeveel inzendingen voor de marktplaats op een beslissing wachten, hoeveel mensen zich onlangs hebben aangemeld of geregistreerd, en wat er is geworden van de e-mails die de instantie verstuurde: afgeleverd, onbestelbaar, als spam gemarkeerd of nog onderweg. **Opnieuw tellen** ververst de cijfers.

De andere gebieden zijn gegroepeerd naar wat je er doet.

**Af te handelen** bevat wat op een beslissing wacht:

- **Marktplaatsbeoordeling**: de sjablonen die mensen hebben ingediend bij de @doc(marketplace.overview, "marktplaats") en die je goedkeurt of afwijst. Zie @doc(admin.moderation).
- **Agentrapporten**: problemen die AI-agents tegenkwamen terwijl ze in iemands account werkten, elk met wat er werd gevraagd en de oplossing die de agent voorstelt.
- **Wachtlijst**: de adressen die bezoekers hebben achtergelaten om op een account te wachten terwijl de registratie gesloten is. Als je er een toelaat, krijgt die persoon een e-mail met een link om het account aan te maken.

**Personen** bevat wie er op de instantie zit:

- **Accounts**: zoek een account op, wijzig de limieten, deactiveer het of verwijder het. Zie @doc(admin.accounts).
- **Beheerders**: iedereen die de beheerruimte kan bereiken, en de plek om die toegang te verlenen of in te trekken.

**Instantie** bevat hoe de instantie draait:

- **Instantie-instellingen**: wat de instantie bestuurt, te wijzigen zonder de server aan te raken. Zie @doc(admin.configuration).
- **Zoekmachine**: welke zoekmachine de instantie gebruikt, of die antwoordt en wat elke index bevat.
- **Facturering**: of de instantie een betaling kan aannemen via Stripe, en wat de facturering heeft opgeleverd. Een zelf gehoste instantie neemt geen betalingen aan, dus het scherm heeft daar niets te tonen.
- **Functievlaggen**: mogelijkheden die nog in ontwikkeling zijn, ingeschakeld voor elk account of voor één account. Zie @doc(admin.flags).
- **Beheerderslogboek**: het overzicht van alles wat in de beheerruimte is gedaan.

@doc(admin.other-areas) behandelt de gebieden die geen eigen pagina hebben.

## Gebieden die alleen verschijnen als ze zijn ingeschakeld

Twee gebieden ontbreken zolang de mogelijkheid erachter uit staat. Beide staan standaard uit.

- **Supportaanvragen** verschijnt onder **Af te handelen** als mensen de beheerders mogen schrijven vanuit Monica zelf. Je leest daar elke aanvraag en beantwoordt die. Het wordt ingeschakeld met `MONICA_SUPPORT_ENABLED`.
- **Feedback op wijzigingslogboek** verschijnt als de instantie Wat is er nieuw toont. Het bevat de reacties en stemmen die mensen daar hebben achtergelaten. Het wordt ingeschakeld met `MONICA_CHANGELOG_ENABLED`, of via **Instantie-instellingen**.

Zolang een van beide uit staat, antwoorden de schermen ervan “niet gevonden”, ook aan een beheerder. @doc(hosting.configuration) noemt beide instellingen.

## Wat een beheerder nooit kan doen

Monica belooft mensen dat wat ze over hun leven vastleggen van hen blijft. De beheerruimte is rond die belofte gebouwd.

- Lezen wat er in een kluis staat. Je ziet wat een account is: wie erop zit, hoe die personen zich aanmelden, hoeveel kluizen en contacten het bevat en hoeveel opslag het gebruikt. Je ziet nooit een contact, een notitie, een veld of een bestand uit een kluis, en geen enkel scherm verwijst ernaar. Wat je wel bereikt, is wat iemand zelf koos te versturen: de tekst en bestanden van een supportaanvraag, en een agentrapport, dat de agent formuleert zonder namen of details uit de kluis.
- Je aanmelden als iemand anders. De beheerruimte heeft geen manier om als een ander te handelen of diens account te openen.
- Jezelf toegang geven of afnemen. Toegang komt van een andere beheerder of van de opdrachtregel, en alleen een andere beheerder kan haar intrekken.
- Je eigen account hier deactiveren of verwijderen. Zo voorkomt Monica dat een beheerder zichzelf per ongeluk buitensluit.
- Het overzicht wijzigen. Niets in het beheerderslogboek kan worden bewerkt of verwijderd.

@doc(concepts.privacy) legt dezelfde grens uit vanuit de kant van de mensen die je instantie gebruiken.

## Wie erbij kan

Alleen een beheerder die zich kan aanmelden. Voor iedereen anders antwoordt elk adres van de beheerruimte “niet gevonden”, alsof het niet bestond: een bezoeker, iemand met een gewoon account en een beheerder wiens account is gedeactiveerd.

Bij sommige wijzigingen moet je eerst bevestigen dat jij het bent, met je wachtwoord, een passkey of een link die per e-mail is verstuurd, omdat ze elk account raken: een instelling van de instantie wijzigen, een functievlag voor elk account omzetten en een zoekindex opnieuw opbouwen.

## Het beheerderslogboek

Elke handeling in de beheerruimte wordt vastgelegd in het **Beheerderslogboek**, nieuwste bovenaan, met wie het deed en wanneer. De vermeldingen zijn per dag gegroepeerd. Je kunt het overzicht beperken tot één beheerder, en de pagina van een account heeft een knop, **Bekijk het register van dit account**, die het beperkt tot dat account.

Het logboek legt vast:

- een inzending voor de marktplaats goedkeuren of afwijzen;
- een account deactiveren, opnieuw activeren of verwijderen, en de opslaglimiet of levenslange toegang ervan wijzigen;
- beheerderstoegang verlenen of intrekken, ook via de opdrachtregel;
- een instelling van de instantie wijzigen of terugzetten, en de Telegram-bot registreren;
- een functievlag omzetten, voor één account of voor elk account;
- het opnieuw opbouwen van een zoekindex starten, en de Stripe-catalogus opnieuw lezen;
- een supportaanvraag beantwoorden, de status ervan wijzigen of er een notitie bij zetten;
- een reactie op Wat is er nieuw beoordelen, verbergen of beantwoorden;
- de status van een agentrapport wijzigen of er een notitie bij zetten.

Wanneer een account wordt verwijderd, bewaart het logboek het accountnummer en verder niets over van wie het was.

:::note
Vermeldingen worden op de achtergrond geschreven, door de wachtrijverwerker. Als een nieuwe handeling niet in het logboek verschijnt, controleer dan of de verwerker draait.
:::
