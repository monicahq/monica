---
id: integrations.overview
title: Monica mit anderen Werkzeugen verbinden
description: Wählen Sie zwischen Telefonsynchronisierung, der API und einem KI-Assistenten, damit andere Software Ihre Einträge erreicht.
slug: monica-mit-anderen-werkzeugen-verbinden
section: teilen-export-und-synchronisierung
last_updated: 2026-12-18
---

# Monica mit anderen Werkzeugen verbinden

Monica bietet drei Wege, auf denen andere Software erreicht, was Sie festgehalten haben. Sie unterscheiden sich darin, wer sie nutzt und was sie können. Die unten verlinkten Anleitungen enthalten die Einzelheiten. Diese Seite hilft Ihnen bei der Wahl.

## Ihr Telefon und Ihr Computer: CardDAV und CalDAV

Nutzen Sie dies, um Ihre Monica-Kontakte in den Kontakte- und Kalender-Apps zu sehen, die Sie ohnehin verwenden.

- **Kontakte** werden in beide Richtungen synchronisiert. Jeder Tresor erscheint als Adressbuch. Eine Person, die Sie auf dem Telefon hinzufügen, erscheint in Monica, und eine Änderung in Monica erreicht Ihr Telefon.
- **Kalender** sind schreibgeschützt. Jeder Tresor bietet einen Kalender seiner wiederkehrenden Daten, etwa Geburtstage, und eine Liste der Erinnerungen, die auf eine Antwort warten, für Apps, die Aufgabenlisten unterstützen.

Richten Sie es mit [CardDAV und CalDAV](/docs/carddav) ein.

## Ihre eigenen Skripte: die API

Nutzen Sie dies, wenn Sie ein Programm schreiben, das Ihre Einträge liest oder ändert, zum Beispiel um Personen aus einem anderen System zu importieren. Die API antwortet in JSON, und ein Skript meldet sich mit einem API-Schlüssel an, den Sie in Ihren Einstellungen erstellen. Ein Schlüssel erreicht als sensibel markierte Felder nur, wenn Sie beim Erstellen **Diesem Schlüssel erlauben, die Werte als sensibel markierter Felder zu lesen** anhaken, wie @doc(security.api-keys) zeigt.

Lesen Sie die [API-Referenz](/docs/api).

## Ein KI-Assistent: MCP

Nutzen Sie dies, damit ein Assistent wie Claude oder ChatGPT in einem Gespräch Personen nachschlägt, hinzufügt oder Ihre Vorlagen gestaltet. Der Assistent verbindet sich über einen API-Schlüssel oder indem er sich in Ihrem Namen bei Monica anmeldet. Sie können einen Assistenten jederzeit in Ihren Einstellungen trennen.

Auf monicahq.com haben Claude und ChatGPT jeweils ein offizielles Monica-Plugin: Öffnen Sie [das Plugin für Claude](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) oder [das Plugin für ChatGPT](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), verbinden Sie es und melden Sie sich in Ihrem Monica-Konto an. Ein API-Schlüssel ist nicht nötig. Die Plugins erreichen nur monicahq.com. Fügen Sie Monica auf einer Instanz, die jemand auf dem eigenen Server betreibt, dem Assistenten als benutzerdefinierten Connector hinzu, wie die MCP-Anleitung zeigt.

Folgen Sie der [MCP-Anleitung](/docs/mcp).

## Was alle drei gemeinsam haben

- **Sie handeln als Sie.** Alles, was ein Telefon, ein Skript oder ein Assistent tut, geschieht in Ihrem Namen, mit denselben Regeln wie auf den Bildschirmen, die Sie nutzen.
- **Sie erreichen nur Ihr Konto.** Ein Schlüssel oder eine Verbindung erreicht nie die Einträge anderer.
- **Sie haben Anfragegrenzen.** Die API und CardDAV zusammen nehmen 60 Anfragen pro Minute und Person an. Auf monicahq.com hat ein Assistent eine eigene Grenze von 60 Anfragen pro Minute. Eine Instanz, die jemand auf dem eigenen Server betreibt, setzt keine Grenze für Assistenten.

## Welchen Weg wählen

| Sie möchten | Nutzen Sie |
| --- | --- |
| Monica-Kontakte auf Ihrem Telefon sehen | CardDAV |
| Geburtstage in Ihrer Kalender-App sehen | CalDAV |
| Personen einmalig aus einem anderen System importieren | Die API |
| Fragen zu Ihren Kontakten in normalen Worten stellen | MCP |
| Einen Kontakt an jemanden weitergeben | Keinen davon: @doc(export.vcard, "eine vCard exportieren") oder @doc(sharing.create-link, "einen Link teilen") |
