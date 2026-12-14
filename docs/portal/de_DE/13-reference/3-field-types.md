---
id: reference.field-types
title: Feldarten
description: Sehen Sie jede Art von Feld, die eine Vorlage enthalten kann, vom kurzen Text bis zu E-Mails und Telefonnummern, und was jede speichert.
slug: feldarten
section: referenz
last_updated: 2026-12-05
---

# Feldarten

Jede Art von Feld, die Sie einer Vorlage hinzufügen können, unter dem Namen, den der Editor zeigt. @doc(templates.change) erklärt, wie Sie eines hinzufügen.

## Felder, die eine Antwort enthalten

| Art | Was es enthält | Hinweise |
| --- | --- | --- |
| **Kurzer Text** | Eine Textzeile, bis zu einer Länge, die Sie festlegen | |
| **Langer Text** | Mehrere Zeilen, für alles, was einen Absatz braucht | |
| **Zahl** | Eine Zahl, mit eigenem Minimum, Maximum und eigenen Dezimalstellen | |
| **Dauer** | Eine Zeitspanne, in Minuten eingegeben und in Wochen, Tagen, Stunden und Minuten angezeigt | Von einer Minute bis zu einem Jahr. Etwas, das wiederkehrt, etwa ein Besuch alle drei Monate, ist eine Erinnerung |
| **Ja oder nein** | Ein einzelnes Kontrollkästchen | |
| **URL** | Eine Webadresse | Wird vor dem Speichern geprüft |
| **E-Mail** | Eine E-Mail-Adresse und wofür sie dient, etwa **Zuhause** oder **Arbeit** | Wird vor dem Speichern geprüft. Kann jemanden identifizieren, um Duplikate zu erkennen |
| **Telefon** | Eine Telefonnummer, so gespeichert, wie sie geschrieben wurde, und wofür sie dient | Kann jemanden identifizieren, um Duplikate zu erkennen |
| **Adresse** | Straße, Ort, Postleitzahl und Land in einem Block und wofür sie dient | |
| **Auswahlliste** | Eine Option aus einer Werteliste, in einem geschlossenen Menü | Braucht eine Werteliste |
| **Optionsfelder** | Eine Option aus einer Werteliste, alle auf einmal sichtbar | Braucht eine Werteliste. Am besten bei weniger als fünf Optionen |
| **Mehrfachauswahl** | Mehrere Optionen aus derselben Werteliste | Braucht eine Werteliste |
| **Datum** | Ein genauer Tag | Kann eine Erinnerung auslösen |
| **Wiederkehrendes Datum** | Ein Tag, der jedes Jahr wiederkehrt, etwa ein Geburtstag | Das Jahr darf unbekannt sein. Kann eine Erinnerung auslösen |
| **Beziehung zu einem Datensatz** | Ein Verweis auf einen anderen Datensatz, etwa die Betreuungsperson eines Haustiers | Sie wählen, auf welche Art von Datensatz er verweisen darf |
| **Datei** | Jeder Upload, begrenzt auf die Dateitypen, die Sie akzeptieren | Wird auf den Speicher angerechnet |
| **Bild** | Ein Upload, der als Bild im Datensatz angezeigt wird. Er wird so gespeichert, wie er hochgeladen wurde, es sei denn, die Person, die Ihr Monica betreibt, hat eine Größe festgelegt: Ein JPEG-, PNG- oder WebP-Foto, das größer ist, wird dann darauf verkleinert und als WebP gespeichert, ohne seine EXIF-Daten | Wird auf den Speicher angerechnet |
| **Profilfoto** | Das einzelne Foto, das oben im Datensatz angezeigt wird | Wird auf den Speicher angerechnet |

## Felder, die gruppieren oder gliedern

| Art | Was es tut |
| --- | --- |
| **Wiederholungsfeld** | Eine Gruppe von Feldern, die immer wieder ausgefüllt wird, etwa mehrere E-Mails oder mehrere Betreuungspersonen. Ein Wiederholungsfeld kann nicht in einem anderen Wiederholungsfeld stehen |
| **Überschrift** | Ein Titel innerhalb eines Abschnitts |
| **Trennlinie** | Eine Linie zwischen zwei Gruppen von Feldern |
| **Hilfetext** | Ein Hinweis für alle, die den Abschnitt ausfüllen |

## Optionen, die jedes Feld hat

- **Pflichtfeld**: Der Abschnitt kann ohne es nicht gespeichert werden.
- **Vertraulich**: Auf dem Bildschirm verborgen, bis es eingeblendet wird, und aus Freigabelinks ausgelassen, es sei denn, es wird aufgenommen. Lesen Sie @doc(concepts.privacy).
- **Hervorgehoben**: Im Kopf des Datensatzes angezeigt, zusätzlich zu seinem Abschnitt.
- **Hilfetext** und **Platzhalter**: Hinweise für alle, die es ausfüllen.

Die Art eines Feldes steht fest, sobald es hinzugefügt wurde. Um sie zu ändern, entfernen Sie das Feld und fügen Sie ein anderes hinzu.

## Noch nicht verfügbar

Der Editor führt auch Arten auf, die mit **Später** markiert sind und noch nicht gewählt werden können: **Freie Schlagwörter**, **Qualifizierte Beziehung**, **Geldbetrag**, **Vollständiger Name**, **Bewertung**, **Formatierter Text**, **Farbe**, **Geografischer Ort** und **Berechneter Wert**.
