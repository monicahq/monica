---
id: hosting.introduction
title: Eigene Instanz betreiben
description: Erfahren Sie, woraus eine Monica-Instanz besteht, was sich ändert, wenn Sie Ihre eigene betreiben, und welche Seite Sie für welche Aufgabe lesen.
slug: eigene-instanz-betreiben
section: eigene-instanz-betreiben
last_updated: 2026-12-06
---

# Eigene Instanz betreiben

Monica ist quelloffen, und Sie können eine Kopie davon auf einem eigenen Server betreiben. Diese Kopie heißt Instanz. Diese Seiten richten sich an die Person, die eine betreibt.

*Für Betreiber einer selbst gehosteten Instanz.*

## Dasselbe Produkt, ohne die Grenzen

Eine Instanz, die Sie betreiben, ist dasselbe Monica wie monicahq.com. Keine Funktion bleibt der gehosteten Version vorbehalten, und dieser ganze Leitfaden gilt für die Menschen, die Ihre Instanz nutzen.

Was sich ändert, sind die Grenzen. Sobald eine Instanz als selbst gehostet erklärt ist, hat ein Konto darauf keine Grenze für Tresore, Kontakte oder Speicher, nichts wird zum Kauf angeboten, und KI-Assistenten werden nicht ausgebremst. @doc(reference.limits) listet jede Zahl auf und sagt, welche Sie ändern können.

:::note
Eine Instanz ist erst selbst gehostet, wenn Sie es sagen, indem Sie `MONICA_SELF_HOSTED` auf `true` setzen. Ohne das gelten für jedes Konto die Grenzen des kostenlosen Tarifs auf monicahq.com. Siehe @doc(hosting.configuration).
:::

## Zwei Rollen

Diese Seiten sprechen zwei Personen an, die oft dieselbe Person sind.

- **Der Betreiber** führt den Server: installiert Monica, legt seine Umgebung fest, hält es am Laufen und sichert es.
- **Der Administrator** hat ein Konto auf der Instanz und besitzt Administratorzugriff. Er arbeitet im Admin-Bereich innerhalb von Monica und braucht nie eine Shell.

Jede Seite sagt unter ihrem ersten Absatz, für wen von beiden sie geschrieben ist.

## Woraus eine Instanz besteht

- **Die Webanwendung.** Monica selbst, in PHP geschrieben, antwortet im Browser, der API und den Telefonen, die sich damit synchronisieren.
- **Eine Datenbank.** SQLite, MySQL, MariaDB oder PostgreSQL. Sie enthält alles, was Menschen festhalten.
- **Ein Queue-Worker.** Ein Prozess, der Arbeit im Hintergrund erledigt, etwa eine E-Mail zu senden, damit niemand auf einem Bildschirm darauf wartet.
- **Ein Scheduler.** Ein Prozess, der Arbeit zu festgelegten Zeiten startet. Er stellt die fälligen Benachrichtigungen alle fünf Minuten zu und räumt jede Nacht auf.
- **Ausgehende E-Mails.** Monica sendet Anmeldelinks, Sicherheitshinweise und Erinnerungen per E-Mail. Bis Sie einen Mailservice einrichten, schreibt es jede E-Mail in sein Protokoll und sendet nichts.
- **Dateispeicher.** Die Dateien und Fotos, die Menschen anhängen, standardmäßig auf der Festplatte des Servers oder in einem S3-kompatiblen Bucket.
- **Eine Suchmaschine.** Optional. Ohne sie durchsucht Monica seine eigene Datenbank.

## Die Lizenz

Monica wird unter der GNU Affero General Public License, Version 3 oder später (`AGPL-3.0-or-later`), veröffentlicht. Sie dürfen es betreiben, untersuchen und ändern. Wenn Sie anderen Menschen eine von Ihnen geänderte Version zur Verfügung stellen, verlangt die Lizenz, dass Sie ihnen den Quellcode Ihrer Änderungen anbieten. Der vollständige Text steht in der Datei `LICENSE.md` des Repositorys.

## Ihre Instanz einrichten

1. @doc(hosting.configuration). Jede Einstellung, die Sie Monica über seine Umgebung mitgeben.
2. @doc(hosting.install). Installieren Sie eine Instanz mit Docker Compose oder aus dem Quellcode.

## Ihre Instanz verwalten

3. @doc(admin.first-administrator). Niemand ist Administrator, bis Sie jemanden bestimmen.
4. @doc(admin.overview). Was ein Administrator tun kann und was nie.
5. @doc(admin.configuration). Ändern Sie eine Einstellung, ohne den Server anzufassen.
6. @doc(admin.accounts). Speicher, Zugriff, Deaktivierung und Löschung.
7. @doc(admin.moderation). Prüfen Sie, was Menschen an den Marktplatz einreichen.
8. @doc(admin.flags). Entscheiden Sie, wer eine Funktion sieht, die noch entsteht.
9. @doc(admin.other-areas). Supportanfragen, Agentenberichte, Rückmeldungen zum Änderungsprotokoll und Abrechnung.

:::note
Dieser Abschnitt wird noch geschrieben. Er behandelt noch nicht E-Mail, Dateispeicher, Anmeldeoptionen, Suche, Backups, Upgrades und Überwachung.
:::
