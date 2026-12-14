---
id: hosting.monitoring
title: Ihre Instanz mit Sentry überwachen
description: Verbinden Sie Ihr eigenes Monica mit Sentry, um seine Fehler zu sehen, zu zählen, was es tut, und herauszufinden, wo eine langsame Seite ihre Zeit verbringt.
slug: ihre-instanz-mit-sentry-ueberwachen
section: referenz
last_updated: 2026-12-04
---

# Ihre Instanz mit Sentry überwachen

Diese Seite ist für alle, die ihr eigenes Monica betreiben. Wenn Sie Monica auf monicahq.com nutzen, gibt es hier nichts für Sie einzurichten.

[Sentry](https://sentry.io) ist ein Überwachungsdienst. Sobald Ihr Monica die Adresse eines Sentry-Projekts kennt, sendet es dorthin drei Arten von Informationen:

- **Fehler**, jeweils mit dem, was dazu geführt hat, damit Sie von einem Problem erfahren, bevor die Menschen, die Ihre Instanz nutzen, es Ihnen sagen.
- **Messwerte**, Zählungen dessen, was die Instanz tut: wie viele Personen sich diese Woche angemeldet haben, wie viele E-Mails hinausgingen, wie oft ein Assistent ein Werkzeug aufgerufen hat.
- **Profile**, die zeigen, wo eine langsame Seite oder ein langsamer Hintergrundjob seine Zeit verbringt, Funktion für Funktion.

Sie brauchen nichts davon, um Monica zu betreiben. Nutzen Sie es, wenn Sie wissen möchten, dass Ihre Instanz gesund ist, ohne ihre Protokolle zu lesen, oder wenn etwas langsam ist und Sie wissen möchten, warum.

## Ihre Instanz verbinden

Erstellen Sie in Sentry ein Projekt der Art Laravel und kopieren Sie die Adresse, die Sentry ihm gibt (sie beginnt mit `https://` und endet mit einer Zahl). Legen Sie sie dann in der Konfiguration Ihrer Instanz fest:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

Von da an erreichen Fehler und Messwerte Sentry. Lassen Sie die Adresse leer, und nichts verlässt Ihre Instanz.

## Die Einstellungen

| Einstellung | Was sie tut | Standard |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | Die Adresse Ihres Sentry-Projekts. Solange sie leer ist, wird nichts gesendet. | Leer |
| `SENTRY_ENABLE_METRICS` | Sendet die unten genannten Messwerte. Setzen Sie sie auf `false`, um Fehler zu behalten und die Zählungen zu beenden. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | Der Anteil der Anfragen und Jobs, die Sentry von Anfang bis Ende verfolgt, von `0` bis `1`. | Aus |
| `SENTRY_PROFILES_SAMPLE_RATE` | Der Anteil dieser verfolgten Anfragen und Jobs, die zusätzlich profiliert werden, von `0` bis `1`. | Aus |

`0.1` bedeutet einen von zehn. `1` bedeutet alle, was richtig ist, solange Sie es ausprobieren, und bei einer stark genutzten Instanz teuer.

## Was gemessen wird

Jeder Messwert ist eine Zählung. Sentry zeigt, wie oft er im gewählten Zeitraum aufgetreten ist, und lässt Sie die Zählung nach ihren Attributen aufteilen.

| Messwert | Gezählt, wenn | Attribute |
| --- | --- | --- |
| `account.created` | Jemand ein Konto erstellt | `method`: `password`, `passkey` oder `provider` |
| `account.deleted` | Ein Konto gelöscht wird | `requested_by`: `owner` oder `administrator` |
| `sign_in` | Sich eine Person anmeldet oder abgelehnt wird | `method`: `password`, `email_link`, `passkey` oder `provider`. `outcome`: `accepted` oder `refused` |
| `email.sent` | Eine E-Mail hinausgeht | `type`: die Art der E-Mail, etwa `login_failed` oder `new_login`, oder `other` für eine E-Mail, die Monica nicht im Journal des Kontos aufbewahrt |
| `mcp.tool_called` | Ein über MCP verbundener Assistent ein Werkzeug aufruft | `tool`: der Name des Werkzeugs oder `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` oder `error` |
| `data.transferred` | Ein Kontoexport, ein Kontoimport oder ein vCard-Export abgeschlossen wird | `kind`: `account_export`, `account_import` oder `vcard_export`. `outcome`: `succeeded`, `failed` oder `refused` |

Ein paar Einzelheiten machen die Zählungen leichter lesbar:

- Eine Anmeldung mit Zwei-Faktor-Authentifizierung zählt einmal, wenn der zweite Schritt endet.
- Eine App oder ein Assistent, die ihren Schlüssel oder ihre Verbindung verwenden, ist keine Anmeldung und wird deshalb nicht gezählt.
- Der Export einer Gruppe als vCards zählt eins für jede Karte in der Datei.
- Etwas, das wegen eines Fehlers vor dem Abschluss rückgängig gemacht wurde, wird nicht als erledigt gezählt.

Anfragen, Datenbankabfragen und Jobs werden hier nicht gemessen: Ihre Dauern erreichen Sentry ohnehin, sobald Sie einen Anteil für die Verfolgung festlegen.

## Herausfinden, wo eine langsame Seite ihre Zeit verbringt

Das Profilieren braucht zwei Dinge.

Erstens muss die Verfolgung eingeschaltet sein, denn Monica profiliert nur eine Anfrage oder einen Job, dem Sentry bereits folgt. Legen Sie beide Anteile fest:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Mit diesen Werten verfolgt Sentry eine von zehn Anfragen und profiliert jede, der es folgt. Ein Anteil für das Profilieren ohne einen Anteil für die Verfolgung profiliert nichts.

Zweitens braucht PHP die Erweiterung Excimer, die aufzeichnet, was der Code während seiner Ausführung tut. Das Docker-Image von Monica enthält sie bereits. Wenn Sie Monica auf Ihrem eigenen Server installieren, installieren Sie sie mit `pecl install excimer`, aktivieren Sie sie und starten Sie dann PHP neu. Ohne sie funktioniert weiterhin jede Seite, und Sentry erhält einfach kein Profil.

Öffnen Sie in Sentry eine langsame Anfrage unter **Traces**. Ihr Profil ist angehängt und zeigt, welche Funktionen die Zeit gebraucht haben.

:::note
Die Gesundheitsprüfung unter `/up` wird nie verfolgt oder profiliert, sodass ein Überwachungsdienst, der sie jede Minute prüft, Ihr Sentry-Projekt nicht füllt.
:::

## Was Ihre Instanz verlässt

Monica sendet nie den Inhalt eines Adressbuchs an Sentry. Ein Messwert trägt nur die oben aufgeführten Werte, alle aus einer festen Liste gewählt: nie ein Konto, eine Person, einen Tresor, eine E-Mail-Adresse oder irgendetwas, das jemand geschrieben hat. Monica hält außerdem Sentrys Erfassung personenbezogener Informationen, etwa der Adressen der Personen, die Anfragen stellen, ausgeschaltet.

Ein Fehlerbericht enthält dagegen die Stelle im Code, an der er auftrat, und ein Profil enthält die Namen der Funktionen, die liefen.

## Nächste Schritte

- Prüfen Sie die Zahlen, mit denen Monica arbeitet, in @doc(reference.limits).
- Sehen Sie, welche E-Mails Ihre Instanz sendet, in @doc(reference.emails).
