---
id: admin.other-areas
title: Weitere Bereiche des Verwaltungsbereichs
description: Schlagen Sie nach, wofür die Bereiche Support, Agent-Berichte, Feedback zum Änderungsprotokoll und Abrechnung da sind, was jeden einschaltet und was Sie dort tun können.
slug: weitere-bereiche-des-verwaltungsbereichs
section: eigene-instanz-betreiben
last_updated: 2026-12-06
---

# Weitere Bereiche des Verwaltungsbereichs

Vier Bereiche des Verwaltungsbereichs sind nur auf manchen Instanzen von Bedeutung. Zu jedem sagt diese Seite, wofür er da ist, was ihn einschaltet und was Sie dort tun können.

*Für Administratoren einer Instanz.*

@doc(admin.overview) stellt den Verwaltungsbereich als Ganzes vor. Jede Änderung, die Sie in den folgenden Bereichen vornehmen, wird im **Administratorprotokoll** festgehalten.

## Support-Anfragen

**Wofür:** lesen und beantworten, was Menschen über **Hilfe und Support** senden, im Menü unter ihrem Bild. Nützlich auf jeder Instanz, auf der der Administrator nicht die einzige Person ist, die sie nutzt.

**Eingeschaltet durch:** `MONICA_SUPPORT_ENABLED=true` in der Umgebung. Standardmäßig ist es aus und lässt sich nicht in den **Instanzeinstellungen** ändern. Solange es aus ist, fehlen dieser Bereich und jeder Support-Bildschirm, und bereits geschriebene Anfragen bleiben erhalten. Menschen sehen den Eintrag nur, wenn die Instanz mindestens einen aktiven Administrator hat, damit eine Anfrage nie auf niemanden wartet.

**Was Sie tun können:**

- **Die Warteschlange lesen.** Die Ansichten sind **Zu bearbeiten**, **Wartet auf den Benutzer**, **Gelöst** und **Alle**. Neue Anfragen und Antworten von Menschen, auf die Sie gewartet haben, landen in **Zu bearbeiten**. Sie können suchen und nach **Kategorie**, **GitHub** und **Alter** filtern.
- **Antworten.** Öffnen Sie eine Anfrage und schreiben Sie unter **Antworten**. Die Antwort wird der Person per E-Mail gesendet und in ihren Anfragen angezeigt, mit Ihrem Namen unterzeichnet. **Setzen Sie sie dann auf** wählt den Status, den die Anfrage annimmt, wenn Sie **Antwort senden** wählen.
- **Eine interne Notiz hinterlassen.** Wählen Sie **Interne Notiz**, schreiben Sie und wählen Sie dann **Notiz hinzufügen**. Nur Administratoren sehen sie, und die Person erfährt nie, dass es sie gibt.
- **Den Status ändern.** Wählen Sie unter **Status** einen aus und wählen Sie **Umzug**. Der **Statusverlauf** hält fest, wer sie wann verschoben hat.
- **Ein GitHub-Issue verknüpfen.** Schreiben Sie unter **Verknüpfte GitHub-Issues** das Issue als `owner/repository#number` oder fügen Sie seine Adresse ein und wählen Sie dann **Link**. Es braucht kein GitHub-Konto und kein Token: Monica speichert den Verweis und nimmt nie Kontakt zu GitHub auf. Die Person sieht die verknüpften Issues in ihrer Anfrage. **Verknüpfung entfernen** nimmt eines weg.
- **Anhänge lesen.** Dateien, die die Person gesendet hat, erscheinen unter ihrer Nachricht, und Sie können sie herunterladen. Eine Antwort kann keine Datei enthalten.

**Zu dieser Anfrage** zeigt das Konto, seinen Zugang, seine Sprache, die Version von Monica, wie viel das Konto belegt und wann es sich registriert hat, mit **Dieses Konto öffnen**.

## Agent-Berichte

**Wofür:** lesen, auf welche Probleme ein KI-Assistent bei der Arbeit im Konto einer Person gestoßen ist. Wenn ein Werkzeug von Monica ausfällt, fehlt oder schlecht beschrieben ist, kann der Assistent mit dem Werkzeug `submit-feedback` einen Bericht senden.

**Eingeschaltet durch:** nichts. Der Bereich ist immer da und bleibt leer, bis ein Assistent einen Bericht sendet. Berichte bleiben auf Ihrer Instanz und werden nirgendwohin sonst gesendet, der Bereich ist also überall nützlich, wo Menschen einen Assistenten verbinden.

**Was ein Bericht enthält:** eine Art (**Fehler**, **Fehlendes Werkzeug**, **Unklare Beschreibung** oder **Verbesserung**), einen Schweregrad (**Blockiert die Aufgabe**, **Erfordert eine Umgehungslösung** oder **Gering**), **Was die Person gefragt hat** (vom Assistenten umschrieben, ohne Namen oder Einzelheiten aus dem Tresor), **Was der Agent versucht hat**, **Was schiefgegangen ist** und **Vorgeschlagener Fix**, eine Lösung, die niemand geprüft hat. Die Person, für die der Assistent gearbeitet hat, sieht dazu eine Zeile in ihrem eigenen Protokoll.

**Was Sie tun können:** nach Status, **Art** und **Schweregrad** filtern. Ein Bericht mit dem Status **Neu** lässt sich mit **Akzeptieren** oder **Verwerfen** verschieben, ein akzeptierter mit **Als behoben markieren** oder **Verwerfen** und ein behobener oder verworfener mit **Wieder öffnen**. **Notiz hinzufügen** hinterlässt eine Notiz für die anderen Administratoren. **Als Markdown kopieren** kopiert den ganzen Bericht, zum Beispiel, um ihn in ein Issue einzufügen.

## Feedback zum Änderungsprotokoll

**Wofür:** die Kommentare und Stimmen lesen, die Menschen zu Neuigkeiten hinterlassen, der Liste der Änderungen an Monica.

**Eingeschaltet durch:** `MONICA_CHANGELOG_ENABLED=true`, standardmäßig aus, oder dieselbe Einstellung unter **Neuigkeiten** in den **Instanzeinstellungen** (siehe @doc(admin.configuration)). Solange sie aus ist, fehlen Neuigkeiten, ihr Link und dieser Bereich. Kommentare und Stimmen bleiben erhalten. Sie bleiben auf Ihrer Instanz, das Einschalten ist also nur sinnvoll, wenn Sie von den Menschen hören möchten, die sie nutzen.

**Was Sie tun können:**

- **Prüfen.** Neue Kommentare warten unter **Zu prüfen**, bis Sie **Als geprüft markieren** wählen. Die anderen Ansichten sind **Privat**, **Verborgen** und **Alle Kommentare**.
- **Antworten.** Eine Antwort auf einen öffentlichen Kommentar wird für alle darunter angezeigt, mit Ihrem Namen unterzeichnet und mit einem Abzeichen **Administrator**. Eine Antwort auf einen privaten Kommentar wird per E-Mail an seine Autorin oder seinen Autor gesendet, und niemand sonst sieht sie. Das Antworten markiert den Kommentar außerdem als geprüft.
- **Verbergen.** **In Neuigkeiten verbergen** nimmt einen öffentlichen Kommentar für alle außer seiner Autorin oder seinem Autor von der Seite. **Wieder anzeigen** stellt ihn zurück. Das Verbergen eines Kommentars markiert ihn ebenfalls als geprüft. Ein privater Kommentar lässt sich nicht verbergen, da niemand sonst ihn sieht.
- **Die Stimmen lesen.** **Stimmen** listet die in den letzten 30 Tagen veröffentlichten Änderungen auf, mit der Zahl derer, denen sie gefallen oder missfallen.

## Abrechnung

**Wofür:** prüfen, ob eine Instanz, die Zugang verkauft, über Stripe eine Zahlung entgegennehmen kann. Das ist auf monicahq.com sinnvoll und auf keiner gewöhnlichen selbst gehosteten Instanz.

**Eingeschaltet durch:** Der Bereich wird immer angezeigt. Wenn `MONICA_SELF_HOSTED` true ist, was die Beispiel-Umgebungsdatei setzt, sagt der Bildschirm nur **Diese Instanz nimmt keine Zahlungen an, daher gibt es nichts zu Stripe anzuzeigen.** Dieser Wert wird in der Umgebung gesetzt und ist in den **Instanzeinstellungen** schreibgeschützt. Ohne die Variable verhält sich Monica wie eine Instanz, die Zugang verkauft.

**Was er sonst zeigt:**

- **Was verkauft wird.** Jedes Angebot und sein Betrag in jeder Währung, aus Stripe gelesen. Die Instanz liest diesen Katalog einmal pro Stunde neu. **Katalog erneut lesen** liest ihn sofort, sodass ein in Stripe geänderter Preis jeden Preisbildschirm erreicht, ohne zu warten.
- **Bestätigungen von Stripe.** Ob Stripe einen aktivierten Endpunkt für diese Instanz hält, welche Bestätigungen es nicht sendet und wie viele in den letzten 7 und 30 Tagen eingetroffen sind.
- **Was die Abrechnung einbringt.** Wie viele Konten vollen Zugang haben und worüber, den Stand von Abonnements, Erstattungen und Streitfällen der letzten 30 Tage sowie Zahlungen nach Monat.

**Erneut prüfen** führt die gesamte Prüfung noch einmal aus.

## Nächste Schritte

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
