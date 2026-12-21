---
id: export.vcard
title: Einen Kontakt als vCard exportieren
description: Laden Sie einen Kontakt als .vcf-Datei herunter, die jedes Adressbuch importieren kann, um ihn einmalig weiterzugeben.
slug: einen-kontakt-als-vcard-exportieren
section: teilen-export-und-synchronisierung
last_updated: 2026-12-20
---

# Einen Kontakt als vCard exportieren

Eine vCard ist eine kleine Datei mit der Endung `.vcf`, die jedes Adressbuch lesen kann: die Kontakte-App eines Telefons, ein E-Mail-Programm oder eine andere Kopie von Monica. Exportieren Sie einen Kontakt, wenn Sie ihn einmalig weitergeben oder eine Kopie von jemandem behalten möchten, bevor Sie ihn löschen.

## Einen Kontakt exportieren

::::steps
:::step title="Den Kontakt öffnen"
Öffnen Sie die Seite der Person, die Sie exportieren möchten, etwa Joey Tribbiani.
:::

:::step title="Exportieren"
Öffnen Sie das Menü neben **Kontakt bearbeiten** und wählen Sie **Als vCard exportieren**. Ihr Browser lädt eine nach dem Kontakt benannte Datei herunter, etwa `joey-tribbiani.vcf`.

::screenshot{label="Der obere Teil von Joey Tribbianis Seite mit der Schaltfläche „Kontakt bearbeiten“ und der Menüschaltfläche daneben" src="1-contacts.show.webp"}
:::

:::step title="Anderswo öffnen"
Öffnen Sie die Datei auf dem Gerät oder in dem Programm, das den Kontakt erhalten soll. Die meisten Adressbücher importieren sie sofort.
:::
::::

## Was die Datei enthält

Die Datei enthält, was ein Adressbuch versteht: den Namen, den Spitznamen, den Geburtstag und die anderen jährlichen Daten, die E-Mail-Adressen, die Telefonnummern, die Postadressen, die Website, die Kategorien und das Foto. Alles andere, was Sie in Monica geschrieben haben, etwa Notizen, Beziehungen und Aktivitäten, bleibt in Monica.

:::warning
Die Datei enthält Felder, die Sie als sensibel markiert haben. Wer sie erhält, kann sie lesen. Um nur einige Angaben zu teilen, verwenden Sie stattdessen @doc(sharing.create-link, "einen Freigabelink").
:::

## Mehr als ein Kontakt

- **Eine Gruppe.** Öffnen Sie auf der Seite einer Gruppe das Menü neben **Jemanden hinzufügen** und wählen Sie **Als vCard exportieren**. Die Datei enthält die eigene Karte der Gruppe und dann eine Karte für jede Person darin.
- **Ein ganzer Tresor oder Ihr ganzes Konto.** **Exportieren** in Ihren Einstellungen oder **Diesen Tresor exportieren** in den Einstellungen des Tresors bereitet einen Monica-Export vor, eine `.json`-Datei statt einer vCard, die Sie sieben Tage lang herunterladen können.

Um eine Datei mit Kontakten zu importieren, folgen Sie @doc(import.vcard). Um Kontakte von einem Telefon zu übernehmen oder ein Telefon und einen Tresor dauerhaft abgeglichen zu halten, richten Sie [CardDAV und CalDAV](/docs/carddav) ein. Das funktioniert in beide Richtungen.

## Nächste Schritte

- @doc(integrations.overview, "Monica mit anderen Werkzeugen verbinden") für dauerhafte Synchronisierung.
