---
id: concepts.privacy
title: Was Monica speichert und wer es sehen kann
description: Erfahren Sie, was Monica über Sie und Ihre Kontakte speichert, was Administratoren sehen und nicht sehen können und was Ihr Konto verlässt.
slug: datenschutz
section: ihr-konto-und-die-sicherheit
last_updated: 2026-11-27
---

# Was Monica speichert und wer es sehen kann

Was über Sie und die Menschen, die Sie festhalten, gespeichert wird, und wer darauf zugreifen kann.

## Ihr Konto gehört Ihnen allein

Ein Konto gehört einer Person. Niemand sonst meldet sich darin an, und niemand tritt Ihren Tresoren bei. Die Menschen, über die Sie schreiben, erfahren nichts davon und haben keinen Zugriff auf das, was Sie geschrieben haben. @doc(concepts.model) erklärt die Idee.

## Was die Administratoren Ihres Monica sehen

Jede Instanz von Monica, monicahq.com eingeschlossen, hat Administratoren, die sich darum kümmern: um ihre Konten, ihren Speicher und ihre Einstellungen. Ihre Bildschirme zeigen, was ein Konto ist, nie, was in seinen Tresoren steht:

- **Sichtbar für sie:** Ihren Namen und Ihre E-Mail-Adresse, wann das Konto erstellt wurde und wann zuletzt eine Anmeldung erfolgte, wie Sie sich anmelden und ob die Zwei-Faktor-Authentifizierung eingeschaltet ist, wie viele Tresore und Kontakte Sie haben und wie viel Speicher Sie verwenden.
- **Über ihre Bildschirme nie sichtbar:** Ihre Kontakte, was Sie über sie geschrieben haben, Ihre Erinnerungen oder Ihre Dateien.

Ein mit Ihrem Konto verbundener Assistent kann den Administratoren auch einen Bericht über ein Werkzeug senden, das nicht funktioniert hat. Er wird gebeten, die Einzelheiten Ihrer Tresore wegzulassen, aber was er schreibt, liegt beim Assistenten. Lesen Sie @doc(security.assistants).

Was ein Administrator mit einem Konto tut, etwa es auszuschalten, wird unter seinem Namen festgehalten. Ein Administrator kann auch ein Konto und alles darin löschen, meist weil die Inhaberin oder der Inhaber den Support darum gebeten hat. Die Aufzeichnung darüber behält die Kontonummer und nichts sonst über Sie.

## Was Ihr Konto verlässt, und nur wenn Sie es wählen

- **Ein Freigabelink** zeigt einen Kontakt, mit dem, was Sie ausgewählt haben, jeder Person, die ihn hat. @doc(sharing.what-a-link-shows) listet genau auf, was.
- **Eine vCard-Datei** enthält einen Kontakt, einschließlich als sensibel markierter Felder. Lesen Sie @doc(export.vcard).
- **Ein API-Schlüssel oder ein verbundener Assistent** handelt in Ihrem Namen, mit Ihrem Zugriff. Lesen Sie @doc(integrations.overview).

## Als sensibel markierte Felder

Ein in einer Vorlage als sensibel markiertes Feld ist auf dem Bildschirm verborgen, bis Sie es einblenden. Es fehlt in Freigabelinks, es sei denn, Sie nehmen es auf, im Adressbuch Ihres Telefons, es sei denn, der Schlüssel erlaubt es, und in den Spalten der Personenliste. Es ist kein Schloss: Jeder, der in Ihrem Konto angemeldet ist, kann es einblenden.

## Wie Geheimnisse aufbewahrt werden

- **Ihr Passwort** wird nur in unkenntlich gemachter Form gespeichert, sodass es nicht zurückgelesen werden kann, auch nicht von einem Administrator.
- **Ihre Zwei-Faktor-Kopplung und Wiederherstellungscodes** werden verschlüsselt gespeichert.
- **Anmeldelinks, Freigabelinks und API-Schlüssel** werden nur in unkenntlich gemachter Form gespeichert. Deshalb zeigt Monica jeden Schlüssel und jeden Freigabelink nur einmal an.

## Was Monica über Sie aufzeichnet

Ihre @doc(account.logs, "Protokolle") halten jede Handlung in Ihrem Konto fest, mit Uhrzeit und Internetadresse, und dazu eine Kopie jeder an Sie gesendeten E-Mail, ohne ihre Links. Sie können sie jederzeit lesen. Sie werden mit Ihrem Konto gelöscht.

## Wer verantwortlich ist

Auf monicahq.com betreiben wir den Dienst, und unsere [Nutzungsbedingungen](https://monicahq.com/terms) und [Datenschutzerklärung](https://monicahq.com/privacy) gelten. Bei einer Instanz, die jemand auf dem eigenen Server betreibt, hält diese Person Ihre Daten und entscheidet, wie sie aufbewahrt und gesichert werden.
