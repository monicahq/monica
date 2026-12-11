---
id: admin.accounts
title: Accounts beheren
description: Zoek een account op in de beheerruimte, wijzig de opslaglimiet of de levenslange toegang, zet de aanmelding van de eigenaar stop, schakel een functievlag voor het account in of verwijder het definitief.
slug: accounts-beheren
section: je-eigen-instantie-draaien
last_updated: 2026-12-05
---

# Accounts beheren

Vanuit de beheerruimte kun je elk account op je instantie vinden en er iets mee doen. Deze pagina loopt alles langs wat je kunt doen en wat het verandert voor de persoon van wie het account is.

*Voor beheerders van een instantie.*

Je ziet wat een account is, nooit wat er in de kluizen staat. @doc(admin.overview) legt die grens uit. Alles wat je hier doet, wordt met jouw naam vastgelegd in het beheerderslogboek.

## Een account zoeken

Kies in de beheerruimte **Accounts**. De lijst toont elk account, het nieuwste eerst, standaard 20 per pagina. Elke rij geeft de naam en het adres van de persoon, de dag waarop die persoon zich aanmeldde, en “gedeactiveerd” of “verwijderd” als dat van toepassing is.

Typ een deel van een adres of een naam in **Adres of naam** en kies dan **Opzoeken**. Je kunt de lijst verder beperken:

- **Status**: accounts waarmee je je kunt aanmelden, gedeactiveerde accounts, accounts waarvan de persoon is verwijderd, of accounts zonder persoon.
- **Lid sinds**: de afgelopen 7 dagen, 30 dagen of 12 maanden.
- **Functievlag**: accounts waarvoor een bepaalde functievlag is ingeschakeld.
- **Toegang**: hoe het account het volledige product heeft. Dit filter ontbreekt op een zelf gehoste instantie, want die factureert niemand.

**Leegmaken** brengt de hele lijst terug. Kies een naam om het account te openen.

## De pagina van het account lezen

**Het account** toont wanneer het is aangemaakt, hoeveel kluizen en contacten het bevat en waar het draait. **De persoon** toont de naam, het adres en of dat is bevestigd, hoe de persoon zich aanmeldt, of tweestapsverificatie aanstaat en wanneer de persoon zich voor het laatst aanmeldde.

Op een instantie die mensen factureert, voegt een paneel **Facturering** toe waarvoor het account betaalt. Een zelf gehoste instantie toont dat niet.

:::note
Een instantie telt alleen als zelf gehost wanneer `MONICA_SELF_HOSTED` aanstaat, en standaard staat die uit. Zolang je die niet inschakelt, meet je instantie de opslag en toont ze de factureringsschermen. Zie @doc(hosting.configuration).
:::

Als het account van jezelf is, staat er een melding die dat zegt. Je kunt je eigen opslaglimiet en levenslange toegang wijzigen, maar je kunt jezelf hier niet deactiveren of verwijderen.

## De opslaglimiet wijzigen

Onder **Limieten en toegang** toont de rij **Opslag** hoeveel het account bevat en wat de limiet is, als er een is.

::::steps
:::step title="Het formulier openen"
Kies **Limiet wijzigen**.
:::

:::step title="De limiet typen"
Typ de nieuwe limiet in **Limiet in bytes**. Laat het veld leeg voor helemaal geen limiet.
:::

:::step title="Opslaan"
Kies **Limiet opslaan**.
:::
::::

Een limiet onder wat het account al bevat, verwijdert niets. Het weigert wel de volgende upload, totdat het account weer onder de limiet zit. @doc(reference.limits) toont de limieten waarmee een account begint.

Op een zelf gehoste instantie wordt geen enkel account gemeten. De rij zegt “geen limiet” en hoewel de knop er staat, wordt een bedrag dat je opslaat niet toegepast.

## Levenslange toegang toekennen of intrekken

Levenslange toegang geeft een account het volledige product, zonder betaling en zonder factuur, alsof de eenmalige aankoop was gedaan.

Kies in de rij **Levenslange toegang** de optie **Levenslange toegang toekennen** en dan **Toekennen**. Het gaat direct in.

Om de toegang terug te nemen, kies je **Levenslange toegang intrekken** en dan **Intrekken**. Het account gaat terug naar het gratis pakket. Als de toegang was gekocht, blijft de bestelling in het dossier staan, gemarkeerd als terugbetaald. Er wordt niets verwijderd.

Op een zelf gehoste instantie gelden de limieten van het gratis pakket voor niemand, dus de knoppen staan er wel, maar toekennen verandert niets voor de persoon.

## Een account deactiveren

Deactiveren zorgt dat een persoon Monica niet meer kan gebruiken, zonder iets te verwijderen. Gebruik het als je iemand buiten moet sluiten en diegene misschien weer toegang wilt geven.

:::warning
Deactiveren sluit de persoon direct buiten, op elk apparaat en via elke sleutel. Er wordt niets verwijderd en je kunt het op elk moment ongedaan maken.
:::

Kies onder **Dit account deactiveren** de optie **Account deactiveren** en dan **Deze persoon deactiveren**. Vanaf dat moment:

- Kan de persoon zich niet aanmelden, niet met een wachtwoord, niet met een link per e-mail, niet met een passkey en niet via een aanbieder zoals Google.
- Stopt een sessie die de persoon open heeft staan bij de eerstvolgende klik en wordt de persoon naar de aanmeldpagina gestuurd.
- Worden de @doc(security.api-keys, "API-sleutels") van de persoon geweigerd. Dat geldt ook voor apparaten die contacten synchroniseren via CardDAV, omdat die een API-sleutel gebruiken.
- Worden de @doc(security.assistants, "verbonden assistenten") en @doc(security.mobile-app, "de mobiele app") van de persoon geweigerd.

De kluizen, contacten, API-sleutels en verbindingen van de persoon blijven allemaal staan waar ze staan. Er wordt niets ingetrokken.

Om het ongedaan te maken, open je het account, kies je **Account heractiveren** en dan **Deze persoon heractiveren**. De persoon kan zich weer aanmelden en de sleutels en verbindingen werken weer als voorheen.

## Een functievlag voor één account inschakelen

De sectie **Functievlaggen** op de pagina van het account toont elke functievlag met **Inschakelen** of **Uitschakelen**. Een functievlag die je hier omzet, geldt alleen voor dit account, totdat iemand de functievlag voor alle accounts omzet. @doc(admin.flags) legt uit waar functievlaggen voor dienen.

## Een account verwijderen

Verwijderen haalt het account en alles erin weg: elke kluis, elk contact, elk bestand dat het opsloeg, elke API-sleutel en elke sessie. Op een instantie die mensen factureert wordt een lopend abonnement eerst stopgezet. De dagen die al zijn betaald, worden niet terugbetaald.

Je kunt elk account verwijderen, behalve je eigen account. Om je eigen account te verwijderen, zie @doc(account.delete).

:::warning
Een account verwijderen kan niet ongedaan worden gemaakt. Daarna kan niets worden hersteld, niet door jou en niet door de persoon. Als je iemand alleen buiten wilt sluiten, deactiveer het account dan in plaats daarvan.
:::

::::steps
:::step title="De bevestiging openen"
Kies onderaan de pagina van het account, onder **Dit account verwijderen**, de optie **Account verwijderen**.
:::

:::step title="Het adres typen"
Typ in **E-mailadres** het adres van het account precies zoals het dialoogvenster het toont, bijvoorbeeld `rachel.green@fortunata.example`. Hoofdletters maken niet uit. Als er niemand op het account staat, vraagt het dialoogvenster in plaats daarvan om het **Accountnummer**.
:::

:::step title="Bevestigen"
Kies **Het account verwijderen**. Je gaat terug naar de lijst, met het bericht “Het account is verwijderd.”
:::
::::

Het beheerderslogboek bewaart het nummer van het account en verder niets over van wie het was. Als er iets misgaat, bijvoorbeeld doordat Stripe niet bereikbaar is om het abonnement stop te zetten, wordt er niets verwijderd en zegt het dialoogvenster dat je het opnieuw moet proberen.
