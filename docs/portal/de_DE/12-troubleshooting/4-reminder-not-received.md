---
id: troubleshoot.reminder-not-received
title: Eine Erinnerung ist nicht angekommen
description: Gehen Sie die Prüfungen der Reihe nach durch, vom Datum und der Zeitzone der Erinnerung bis zu Ihren Kanälen, um herauszufinden, warum sie nicht angekommen ist.
slug: eine-erinnerung-ist-nicht-angekommen
section: fehlerbehebung
last_updated: 2026-09-29
---

# Eine Erinnerung ist nicht angekommen

Gehen Sie diese Prüfungen der Reihe nach durch. Jede sagt, wo Sie nachsehen. @doc(reminders.how-they-work) erklärt den ganzen Weg von einer Erinnerung bis in Ihren Posteingang.

## 1. Ist die Erinnerung da und aktiv?

Öffnen Sie die Seite des Kontakts und dann unten im Bereich **Erinnerungen** **Alle Erinnerungen zu …**. Öffnen Sie die Erinnerung.

- **Die Seite der Erinnerung sagt, dass sie angehalten ist**, zum Beispiel **Solange der Datensatz gelöscht ist, wird nichts gesendet** oder **Diese Erinnerung hat kein Datum, nach dem sie sich richten kann**. Ihr Kontakt wurde gelöscht, oder das Datum, dem sie folgte, wurde gelöscht oder aus der Vorlage genommen. @doc(reminders.answer) listet jeden Fall auf und sagt, was zu tun ist.
- **Das Datum ist noch nicht aufgelistet.** Monica plant die Daten der kommenden Monate jede Nacht. Eine Erinnerung, die Sie gerade für einen weit entfernten Tag hinzugefügt haben, zeigt ihr Datum möglicherweise noch nicht.

## 2. Wurde das Datum bereits beantwortet?

Sobald ein Datum mit **Daran gedacht** oder **Vergessen** markiert ist, wird dafür nichts mehr gesendet. Sehen Sie im **Verlauf** der Erinnerung nach.

## 3. War es der richtige Tag und die richtige Uhrzeit?

Eine Erinnerung kommt an ihrem Tag, zu ihrer Ortszeit, in ihrer eigenen Zeitzone und nie früher. Eine Erinnerung für 9:00 Uhr in New York kommt um 15:00 Uhr in Paris an. Öffnen Sie die Erinnerung mit **Bearbeiten**, um ihre **Zeitzone** zu sehen, wie @doc(reminders.create) erklärt.

## 4. Ist ein Kanal eingeschaltet und funktioniert er?

Öffnen Sie Ihre Einstellungen und wählen Sie **Benachrichtigungen**.

- **Jeder Kanal ist aus.** Monica hält die Erinnerung fest, sendet aber nichts. Schalten Sie einen ein.
- **Ein Kanal sagt, er sei ausgeschaltet worden.** Über ihn kam mehrmals hintereinander nichts durch, daher hat Monica ihn nicht mehr verwendet und Ihnen eine E-Mail gesendet. Beheben Sie die Ursache und schalten Sie ihn wieder ein. Siehe @doc(notifications.channels).
- **Wählen Sie bei einem Kanal „Test senden“.** Kommt der Test an, funktioniert der Kanal.

## 5. Wurde sie gesendet?

Wählen Sie in Ihren Einstellungen **Protokoll** und dann **Gesendete E-Mails**. Eine Erinnerungs-E-Mail steht dort unter dem Wortlaut der Erinnerung. Steht sie dort, liegt das Problem zwischen Monica und Ihrem Posteingang: siehe @doc(troubleshoot.no-email).

Sie können sich auch jetzt eine Kopie senden: Wählen Sie in den **Erinnerungen** des Tresors bei der Erinnerung **Mehr** und dann **Mir einen Test senden**.

## 6. Ruhezeiten und eine tägliche Zusammenfassung

Haben Sie über die API Ruhezeiten oder eine tägliche Zusammenfassung festgelegt, kann eine Erinnerung warten, bis die Ruhezeiten enden, oder zur gewählten Stunde in der Zusammenfassung ankommen.

## Für die Person, die die Instanz betreibt

Erinnerungen brauchen zwei Dinge, die ständig laufen:

- **Den Scheduler**, jede Minute. Er plant die Daten jede Nacht und sendet alle fünf Minuten, was fällig ist.
- **Einen Queue-Worker**, der die Queues `high` und `low` bedient.

Läuft der Scheduler nicht, wird nie eine Erinnerung gesendet, und Testnachrichten funktionieren weiterhin, was leicht zu übersehen ist.
