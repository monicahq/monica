---
id: reference.limits
title: Grenzen und Standardwerte
description: Schlagen Sie jede Zahl nach, mit der Monica arbeitet, etwa Passwortlänge, Gültigkeit von Links und Speicher, und wer jede ändern kann.
slug: grenzen-und-standardwerte
section: referenz
last_updated: 2026-12-20
---

# Grenzen und Standardwerte

Jede Zahl, mit der Monica arbeitet. **Wer es ändern kann** sagt, ob sie überall gleich ist oder von der Person festgelegt wird, die Ihr Monica betreibt, entweder auf dem Konfigurationsbildschirm des Administrators oder in der Konfiguration der Instanz. Wenn ein Bildschirm oder eine E-Mail eine Zahl nennt, gilt diese Zahl für Sie.

## Anmeldung

| Was | Standard | Wer es ändern kann |
| --- | --- | --- |
| Passwort | Mindestens 12 Zeichen, mit Groß- und Kleinbuchstaben, einer Zahl und einem Sonderzeichen, und keines, das aus einem Datenleck bekannt ist. Mindestens 8 Zeichen bei einer Instanz, die nicht im Produktivbetrieb läuft | Fest |
| Mich merken | 400 Tage | Administrator |
| Anmeldelink | Funktioniert einmal, 5 Minuten lang | Administrator, der Links auch abschalten kann |
| Link, um ein neues Passwort zu wählen | Gilt 60 Minuten, ein neuer Link pro Minute | Fest |
| Link, um Ihre E-Mail-Adresse zu bestätigen | Gilt 60 Minuten | Fest |
| Falsche Passwörter vor einer Pause | 5 für dieselbe Adresse vom selben Ort | Fest |
| Anfragen für einen Link, ein neues Passwort, eine Bestätigung oder einen Zwei-Faktor-Code | 6 pro Minute | Fest |
| Wiederherstellungscodes | 8 Codes mit je 10 Zeichen, jeder einmal | Fest |
| Bestätigen, dass Sie es sind, vor einer sensiblen Änderung | Gilt 3 Stunden | Konfiguration der Instanz |

## Der kostenlose Tarif auf monicahq.com

| Was | Standard | Wer es ändern kann |
| --- | --- | --- |
| Tresore | 1 | Administrator |
| Kontakte, über alle Tresore hinweg | 30, Teilkontakte und der Kontakt, der für Sie steht, nicht mitgezählt | Administrator |
| Speicher | 100 MB | Administrator |
| Speicher mit vollem Zugang | 10 GB | Administrator |

Eine Instanz, die jemand auf dem eigenen Server betreibt, hat keine dieser Grenzen.

## Dateien und Fotos

| Was | Standard | Wer es ändern kann |
| --- | --- | --- |
| Eine Datei | Bis zu 10 MB | Administrator |
| Ein Foto einer Person oder von Ihnen selbst | JPEG, PNG oder WebP, bis zu 5 MB | Fest |
| Ein Foto, das einem Bildfeld hinzugefügt wird | So gespeichert, wie es hochgeladen wurde. Es kann auf eine festgelegte Größe verkleinert und als WebP gespeichert werden | Konfiguration der Instanz |
| Eine Datei, die von ihrem Datensatz gelöst wurde | 30 Tage aufbewahrt, bevor sie entfernt wird | Administrator |

## Erinnerungen und Benachrichtigungen

| Was | Standard | Wer es ändern kann |
| --- | --- | --- |
| Im Voraus geplante Daten | 90 Tage | Administrator |
| Prüfung auf Fälliges | Alle 5 Minuten | Fest |
| Versuche, eine Benachrichtigung zuzustellen | 3 | Administrator |
| Fehlschläge, bevor ein Kanal abgeschaltet wird | 5 hintereinander | Administrator |
| Code, um eine Telefonnummer zu bestätigen | 6 Ziffern, gilt 10 Minuten, 5 Versuche, 3 Sendungen | Konfiguration der Instanz |
| In der App aufbewahrte Benachrichtigungen | 12 Monate | Administrator |
| Der Abstand einer wiederholten Erinnerung | Bis zu 99 Wochen, Monate oder Jahre | Fest |

## Teilen

| Was | Standard | Wer es ändern kann |
| --- | --- | --- |
| Wann ein Freigabelink nicht mehr funktioniert | In 7 Tagen, in 30 Tagen, in 3 Monaten oder nie | Fest |
| Aufrufe eines Freigabelinks | Dauerhaft aufbewahrt | Konfiguration der Instanz |

## Skripte, Telefone und Assistenten

| Was | Standard | Wer es ändern kann |
| --- | --- | --- |
| Anfragen der API und der Telefonsynchronisierung | 60 pro Minute und Person, gemeinsam | Fest |
| Anfragen von KI-Assistenten | 60 pro Minute für jeden API-Schlüssel oder verbundenen Assistenten auf monicahq.com, keine bei einer Instanz, die jemand anderes betreibt | Konfiguration der Instanz |
| Einträge pro Seite in der API | 25, höchstens 100 | Administrator |
| API-Schlüssel | Laufen nie ab | Fest |

## Sprachen

Monica ist in 33 Sprachen verfügbar. Lesen Sie @doc(account.preferences).
