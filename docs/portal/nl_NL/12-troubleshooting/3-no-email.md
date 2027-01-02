---
id: troubleshoot.no-email
title: Ik ontvang geen e-mails
description: Controleer je spammap, je adres en het logboek Verzonden e-mails om te ontdekken waarom een e-mail over aanmelden, een wachtwoord of een herinnering niet aankwam.
slug: geen-e-mails-ontvangen
section: problemen-oplossen
last_updated: 2026-12-20
---

# Ik ontvang geen e-mails

Een e-mail die je van Monica verwachtte, is niet aangekomen: een aanmeldlink, een wachtwoordlink, een bevestiging of een herinnering.

## Aan jouw kant controleren

1. **Wacht een minuut.** E-mails kunnen even duren.
2. **Kijk in je spammap**, en in elke andere map waarin je mailprogramma berichten sorteert.
3. **Controleer het adres.** Open je instellingen en kies **Profiel**. Monica schrijft naar het adres dat daar staat, en alleen naar dat adres.
4. **Vraag het opnieuw aan.** Een nieuwe link vervangt de oude, dus open de nieuwste e-mail.

## Controleren of Monica hem heeft verstuurd

Als je je kunt aanmelden, open dan je instellingen, kies **Logboek** en kijk bij **Verzonden e-mails**. @doc(account.logs) legt het uit.

- **De e-mail staat als Afgeleverd.** Je e-mailaanbieder heeft hem geaccepteerd. Kijk nog eens in de spam, of vraag het je e-mailaanbieder.
- **Hij staat als Onbestelbaar.** Hij kon niet worden afgeleverd. Controleer het adres in je profiel.
- **Hij staat als Onderweg.** Monica heeft hem verstuurd. Sommige instanties komen nooit te weten wat er daarna gebeurde, dus dit kan zo blijven staan, ook bij een e-mail die is aangekomen.
- **Hij staat er helemaal niet in.** Hij is nooit verstuurd. Het volgende onderdeel is voor wie jouw Monica beheert.

## Voor wie de instantie beheert

Wanneer er helemaal geen e-mail uitgaat, controleer dan dit, in volgorde:

1. **Een wachtrijverwerker draait en bedient de wachtrijen `high` en `low`.** Elke e-mail die Monica verstuurt, wacht in de wachtrij `high`, behalve het testbericht van een meldingskanaal, dat meteen wordt verstuurd, en de dagelijkse samenvatting en de e-mail Contact houden, die uit de wachtrij `low` komen. Zonder verwerker die die wachtrijen afhandelt, wordt er niets verzonden.
2. **Een e-maildienst is geconfigureerd.** Controleer de e-mailinstellingen van de instantie, in de omgeving of op het configuratiescherm van de beheerder.
3. **De mailer schrijft niet naar het logboek.** Met de mailer `log` worden e-mails naar het logboek van de applicatie geschreven in plaats van verstuurd. Dat is handig op een ontwikkelmachine, en nooit wat je wilt in het dagelijks gebruik.

Voor een herinneringsmail moet ook de planner elke minuut draaien, zoals @doc(troubleshoot.reminder-not-received) uitlegt.

Neem op monicahq.com contact met ons op als een e-mail die je verwacht blijft uitblijven.
