---
id: export.markdown
title: Einen Kontakt als Markdown exportieren
description: Laden Sie alles, was Sie über einen Kontakt festgehalten haben, als Textdokument herunter oder kopieren Sie es, um es aufzubewahren oder einem KI-Assistenten zu geben.
slug: einen-kontakt-als-markdown-exportieren
section: teilen-export-und-synchronisierung
last_updated: 2026-11-20
---

# Einen Kontakt als Markdown exportieren

Markdown ist reiner Text mit ein paar Zeichen für Überschriften und Listen, daher liest er sich so, wie er ist, und jeder KI-Assistent versteht ihn. Exportieren Sie einen Kontakt auf diese Weise, wenn Sie einen Assistenten nach jemandem fragen möchten, etwa was Sie Jim zum Geburtstag schenken könnten, oder wenn Sie eine lesbare Kopie von allem behalten möchten, was Sie über ihn geschrieben haben.

## Einen Kontakt herunterladen oder kopieren

::::steps
:::step title="Den Kontakt öffnen"
Öffnen Sie die Seite der Person, die Sie exportieren möchten, etwa Pam Beesly.
:::

:::step title="Die Datei herunterladen"
Öffnen Sie das Menü neben **Kontakt bearbeiten** und wählen Sie **Als Markdown exportieren**. Ihr Browser lädt eine nach dem Kontakt benannte Datei herunter, etwa `pam-beesly.md`.

::screenshot{label="Der obere Teil von Phoebe Buffays Seite mit der Schaltfläche „Kontakt bearbeiten“ und der Menüschaltfläche daneben" src="1-contacts.show.webp"}
:::

:::step title="Oder den Text kopieren"
Wählen Sie stattdessen **Als Markdown kopieren**. Derselbe Text landet in Ihrer Zwischenablage, bereit zum Einfügen in ein Gespräch mit einem Assistenten. Die Seite meldet **Kopiert**, sobald er dort ist.
:::
::::

## Was das Dokument enthält

Das Dokument enthält alles, was die Kontaktseite zeigt, in derselben Reihenfolge:

- den Namen, den Spitznamen und die anderen Schreibweisen des Namens;
- jedes Feld mit einem Wert, unter der Seite und dem Abschnitt, zu dem es gehört;
- die Beziehungen, nach Kategorie;
- die Aktivitäten, die neueste zuerst, mit den anderen, die dabei waren;
- die Gruppen, die aktiven Erinnerungen und die Leihgaben.

Ein Teil ohne Inhalt wird weggelassen. Überschriften werden in Ihrer Sprache geschrieben, und was Sie geschrieben haben, bleibt genau so, wie Sie es geschrieben haben. Das Dokument wird erstellt, wenn Sie es verlangen, und nie gespeichert.

:::warning
Das Dokument enthält Felder, die Sie als sensibel markiert haben. Jeder und alles, dem Sie es geben, kann sie lesen, auch das Unternehmen hinter einem Assistenten. Entfernen Sie, was Sie nicht teilen möchten, bevor Sie es einfügen.
:::

## Aus einem Programm oder von einem Assistenten

Dasselbe Dokument ist über die API und den MCP-Server verfügbar, sodass ein verbundener Assistent einen ganzen Kontakt in einem Schritt lesen kann. Über die API und MCP sind sensible Werte nur enthalten, wenn der Schlüssel den Bereich für sensible Felder trägt. Siehe die [API-Referenz](/docs/api) und den [MCP-Server](/docs/mcp).

Jeder Export, ob heruntergeladen, kopiert oder abgerufen, wird in Ihr Kontoprotokoll geschrieben.

## Nächste Schritte

- @doc(export.vcard, "Den Kontakt als vCard exportieren"), um ihn stattdessen in ein Adressbuch zu übernehmen.
- @doc(integrations.overview, "Monica mit anderen Werkzeugen verbinden"), damit ein Assistent Ihre Tresore direkt lesen kann.
