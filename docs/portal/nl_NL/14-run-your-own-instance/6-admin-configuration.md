---
id: admin.configuration
title: Instellingen van de instantie wijzigen in de beheerruimte
description: Wijzig een instelling van je instantie in de beheerruimte, zet haar terug naar de waarde van de uitrol, lees de waarschuwingen en registreer de Telegram-bot.
slug: instellingen-van-de-instantie-wijzigen
section: je-eigen-instantie-draaien
last_updated: 2026-12-20
---

# Instellingen van de instantie wijzigen in de beheerruimte

Met het scherm **Instantie-instellingen** wijzig je hoe je instantie zich gedraagt, zonder terminal en zonder herstart. Deze pagina laat zien hoe je een instelling wijzigt, hoe je haar terugzet en wat het scherm je onderweg vertelt.

*Voor beheerders van een instantie.*

Elke instelling op dit scherm heeft ook een omgevingsvariabele. @doc(hosting.configuration) noemt ze allemaal, met hun standaardwaarden. Gebruik het scherm als je een wijziging nu wilt, en de omgeving als je haar samen met de rest van je uitrol wilt vastleggen.

## Het scherm openen

Kies **Beheerruimte** in de bovenbalk en daarna **Instantie-instellingen**, onder **Instantie** in de zijbalk. Als je **Beheerruimte** niet ziet, ben je nog geen beheerder: zie @doc(admin.first-administrator).

De instellingen zijn in groepen ingedeeld: **Deze instantie**, **Accounts**, **Aanmelden**, **Aanmelden via een externe aanbieder**, **Herinneringen en meldingen**, **Bestanden**, **API**, **Wat is er nieuw** en **Uitgaande diensten**. Daaronder komen het paneel **Telegram-bot** en, als er iets in staat, **Niet meer in gebruik**.

## Wat elke instelling toont

Elke instelling is één regel, met een zin die zegt wat ze bepaalt en een veld met de waarde die je instantie nu volgt. Daarnaast staat:

- **Omgevingsvariabele**: de naam van de variabele die de waarde levert als niemand haar hier heeft gewijzigd, zoals `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Terugzetten**: deze knop staat er alleen als de waarde op dit scherm is gewijzigd. Een instelling zonder deze knop draait nog op de waarde van de uitrol.
- Een zin als “Deze instantie is uitgerold met 5. Die waarde geldt niet meer.”, wanneer de hier opgeslagen waarde afwijkt van die in de omgeving.

## Een instelling wijzigen

Stel dat aanmeldlinks te snel verlopen voor de mensen op je instantie. Standaard werkt een link 5 minuten en jij wilt 15 minuten.

::::steps
:::step title="Zoek de instelling"
Zoek onder **Aanmelden** naar “Hoe lang een aanmeldlink bruikbaar blijft.”
:::

:::step title="Typ de nieuwe waarde"
Vervang de waarde door `15` en kies daarna **Opslaan**. Een instelling die aan of uit staat, biedt **Ja** en **Nee** in plaats van een veld.
:::

:::step title="Bevestig dat jij het bent"
Een kaart met de naam **Bevestig dat jij het bent** vraagt om je wachtwoord. Je kunt ook een passkey gebruiken als je er een hebt, of **Stuur me een link om te bevestigen** kiezen om een link per e-mail te ontvangen. Zodra je hebt bevestigd, slaat Monica de instelling op. Je wordt een tijdje niet opnieuw om bevestiging gevraagd.
:::
::::

De wijziging geldt voor elk account. Ze gaat in vanaf de volgende pagina die iemand opent, en werk op de achtergrond neemt haar binnen ongeveer een minuut over. Werk dat al liep, wordt afgerond met de oude waarde.

Monica weigert een waarde die nergens op slaat en zegt onder het veld waarom. Een getal moet een geheel getal van minstens 1 zijn. De standaard paginagrootte van de API mag niet hoger zijn dan de grootste pagina, en de gratis opslaglimiet mag niet hoger zijn dan de betaalde.

## Een instelling terugzetten

Een hier opgeslagen waarde wint van de omgevingsvariabele zolang ze is opgeslagen. De omgeving bewerken heeft geen effect op die instelling totdat je de opgeslagen waarde verwijdert.

Om haar te verwijderen kies je **Terugzetten**, daarna **Terugzetten**, en bevestig je dat jij het bent. De instantie gaat terug naar de waarde die haar uitrol levert, en de knop **Terugzetten** verdwijnt.

## Geheimen

Een geheim, zoals het wachtwoord van je e-mailserver, wordt nooit opnieuw getoond. Het veld blijft leeg, en het scherm zegt alleen “Er is een geheim ingesteld. Het wordt nooit opnieuw getoond.” of “Er is geen geheim ingesteld.”

Om een geheim te vervangen typ je het nieuwe, zoals `your-new-secret`, en sla je op. Een leeg veld opslaan laat het geheim zoals het is. Om een hier opgeslagen geheim te laten vallen kies je **Leegmaken**, daarna **Wissen**. Als de omgeving een geheim levert, gebruikt de instantie dat weer.

## Instellingen die je hier niet kunt wijzigen

Een instelling die je niet kunt wijzigen, blijft op het scherm staan, met de reden eronder:

- “Vastgelegd door de uitrol van deze instantie.” De instelling beschrijft de uitrol zelf. Of de instantie zelf gehost is, is de enige instelling van deze soort, en alleen de omgeving beslist erover.
- “Niet beschikbaar op deze server, omdat het pakket niet geïnstalleerd is.” De instelling hoort bij iets wat een optioneel pakket nodig heeft: Telegram, sms-berichten of een van de externe aanmeldaanbieders. Installeer eerst het pakket.

## Waarschuwingen vóór een riskante wijziging

Een paar wijzigingen nemen iets weg. Bij die wijzigingen toont de eerste klik op **Opslaan** een waarschuwing, en kies je opnieuw **Opslaan** om door te gaan.

| Wijziging | Wat er gebeurt |
| --- | --- |
| Aanmeldlinks uitschakelen | Links die al per e-mail zijn verstuurd, werken niet meer, en wie er een heeft, heeft een andere manier nodig om binnen te komen. |
| Registratie openen | Iedereen die de instantie bereikt, kan een account aanmaken totdat je de registratie weer sluit. |
| Testimonials uitschakelen | Niemand kan nog een testimonial delen of bewerken. |
| Meldingen minder maanden bewaren | Oudere meldingen worden bij de volgende opruiming voorgoed verwijderd. |
| Losse bestanden minder dagen bewaren | Bestanden die langer geleden zijn losgekoppeld, kunnen worden verwijderd, en een record herstellen brengt ze niet meer terug. |
| Het token of geheim van de Telegram-bot vervangen | Telegram bereikt de instantie niet meer totdat je de bot opnieuw registreert. |

De Telegram-waarschuwing verschijnt alleen zolang de bot is geregistreerd en actueel is.

## Het paneel Telegram-bot

Mensen verbinden Telegram door met een bot te praten, en Telegram geeft pas door wat ze zeggen zodra het het adres van je instantie kent. Het paneel **Telegram-bot** vertelt Telegram dat adres.

Het paneel toont of de bot is geregistreerd en sinds wanneer, en het **Adres doorgegeven aan Telegram**. Als er sinds de registratie iets is veranderd (het adres van de instantie, het token van de bot of het geheim), meldt het paneel dat de registratie verouderd is en vraagt het je opnieuw te registreren.

:::note
Telegram heeft het pakket `laravel-notification-channels/telegram` nodig, dat het Docker-image niet bevat. Zonder dat pakket zijn de drie Telegram-instellingen alleen-lezen en doen de knoppen van het paneel niets.
:::

1. Sla onder **Uitgaande diensten** het token van je bot op.
2. Kies **Geheim genereren**. Monica slaat een nieuw willekeurig geheim op, waarmee Telegram zijn aanroepen bewijst. Je ziet het nooit. Als een registratie op het huidige geheim steunt, vraagt een waarschuwing je een tweede keer **Geheim genereren** te kiezen.
3. Kies **Registreren bij Telegram** en bevestig dat jij het bent.

Als **Registreren bij Telegram** niet beschikbaar is, zegt het paneel wat er ontbreekt: “Stel eerst het token van de bot in.”, “Stel eerst het geheim in.”, of dat Telegram alleen een HTTPS-adres aanroept dat het vanaf internet kan bereiken. Als het adres van de bot leeg is, vult het registreren dat in met wat Telegram meldt.

**Controleren bij Telegram** wijzigt niets en heeft alleen het token nodig. Het vertelt je waar Telegram nu berichten naartoe stuurt (naar deze instantie, ergens anders of nergens) en of de laatste aflevering is mislukt. Het kan het geheim niet bevestigen, omdat Telegram niet zegt welk geheim het heeft.

## Waarden die niet meer in gebruik zijn

Wanneer een nieuwere versie van Monica een instelling laat vallen, blijft een waarde die je ervoor hebt opgeslagen bewaard, en leest niets haar nog. Monica bewaart haar en toont haar onder **Niet meer in gebruik** met haar naam, zodat een upgrade nooit stilzwijgend een van je beslissingen verwijdert.

Om het scherm op te ruimen kies je **Verwijderen**, daarna **Eraf halen**, en bevestig je dat jij het bent. Dit verandert niets aan hoe de instantie zich gedraagt.

## Wat er wordt vastgelegd

Elke wijziging, elke teruggezette waarde, elke verwijderde waarde en elke registratie van de bot wordt vastgelegd in het **Beheerderslogboek**. Bij een geheim zegt het logboek dat het is gewijzigd en nooit wat het bevat.

## Volgende stappen

- @doc(hosting.configuration) voor elke instelling en haar standaardwaarde.
- @doc(admin.flags) om een mogelijkheid vrij te geven die nog in ontwikkeling is.
- @doc(admin.overview) voor de rest van de beheerruimte.
