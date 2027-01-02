---
id: admin.overview
title: Wofür der Verwaltungsbereich da ist
description: Verstehen Sie, was ein Administrator im Verwaltungsbereich tun kann, was jeder Bereich enthält, was außer Reichweite bleibt und wie jede Aktion festgehalten wird.
slug: verwaltungsbereich
section: eigene-instanz-betreiben
last_updated: 2026-12-20
---

# Wofür der Verwaltungsbereich da ist

Im Verwaltungsbereich kümmern Sie sich um die Instanz als Ganzes: die Konten darauf, was Menschen einreichen, ihre Einstellungen und das Protokoll der Entscheidungen. Diese Seite erklärt, was jeder Bereich bewirkt und was ein Administrator nie tun kann.

*Für Administratoren einer Instanz.*

## Die Instanz, nicht die Tresore

Alle auf Monica haben ein eigenes Konto, und was sie darin festhalten, gehört ihnen allein. Ein Administrator hat zusätzlich zu seinem eigenen Konto eine weitere Befugnis: die Instanz zu verwalten. Es ist die einzige erhöhte Befugnis, die Monica kennt.

Sie gelangen mit der Schaltfläche **Verwaltungsbereich** in der oberen Leiste hinein und mit **Verwaltungsbereich verlassen** zurück zu Ihrem eigenen Konto. Solange Sie drin sind, erinnert Sie ein Banner: „Sie sehen die Instanz, nicht Ihr eigenes Konto. Alles, was Sie hier ändern, gilt für jedes Konto der Instanz.“

Wie Sie zum ersten Mal hineingelangen, steht unter @doc(admin.first-administrator).

## Die Bereiche

Der Verwaltungsbereich öffnet sich auf **Überblick**. Er zählt, was die Instanz seit ihrer Installation enthält (Konten, Personen, Tresore, Kontakte, Speicher und gesendete E-Mails), wie viele Marktplatz-Einreichungen auf eine Entscheidung warten, wie viele Menschen sich zuletzt angemeldet oder registriert haben und was aus den E-Mails wurde, die die Instanz gesendet hat: zugestellt, unzustellbar, als Spam markiert oder noch unterwegs. **Neu zählen** aktualisiert die Zahlen.

Die übrigen Bereiche sind danach gruppiert, was Sie dort tun.

**Zu bearbeiten** enthält, was auf eine Entscheidung wartet:

- **Marktplatz-Prüfung**: die Vorlagen, die Menschen für den @doc(marketplace.overview, "Marktplatz") eingereicht haben und die Sie genehmigen oder ablehnen. Siehe @doc(admin.moderation).
- **Agent-Berichte**: Probleme, auf die KI-Agenten bei der Arbeit im Konto einer Person gestoßen sind, jeweils mit dem, was gefragt wurde, und der Korrektur, die der Agent vorschlägt.
- **Warteliste**: die Adressen, die Besucher hinterlassen haben, um auf ein Konto zu warten, während die Registrierung geschlossen ist. Wer zugelassen wird, bekommt per E-Mail einen Link, um sein Konto zu erstellen.

**Personen** enthält, wer auf der Instanz ist:

- **Konten**: ein Konto nachsehen, seine Limits ändern, es deaktivieren oder löschen. Siehe @doc(admin.accounts).
- **Administratoren**: alle, die den Verwaltungsbereich erreichen können, und der Ort, um diesen Zugriff zu erteilen oder zu entziehen.

**Instanz** enthält, wie die Instanz läuft:

- **Instanzeinstellungen**: was die Instanz steuert, geändert, ohne den Server anzufassen. Siehe @doc(admin.configuration).
- **Suchmaschine**: welche Suchmaschine die Instanz verwendet, ob sie antwortet und was jeder Index enthält.
- **Abrechnung**: ob die Instanz über Stripe eine Zahlung entgegennehmen kann und was die Abrechnung bisher eingebracht hat. Eine selbst gehostete Instanz nimmt keine Zahlungen an, der Bildschirm hat dort also nichts zu zeigen.
- **Funktionsschalter**: Funktionen, die noch entstehen, für jedes Konto oder für eines eingeschaltet. Siehe @doc(admin.flags).
- **Administratorprotokoll**: das Protokoll von allem, was im Verwaltungsbereich getan wurde.

@doc(admin.other-areas) behandelt die Bereiche, die keine eigene Seite haben.

## Bereiche, die nur erscheinen, wenn sie eingeschaltet sind

Zwei Bereiche fehlen, bis die Funktion dahinter eingeschaltet ist. Beide sind standardmäßig aus.

- **Support-Anfragen** erscheint unter **Zu bearbeiten**, wenn Menschen aus Monica heraus an die Administratoren schreiben dürfen. Dort lesen Sie jede Anfrage und antworten darauf. Eingeschaltet wird es mit `MONICA_SUPPORT_ENABLED`.
- **Feedback zum Änderungsprotokoll** erscheint, wenn die Instanz Neuigkeiten anzeigt. Es enthält die Kommentare und Stimmen, die Menschen dort hinterlassen haben. Eingeschaltet wird es mit `MONICA_CHANGELOG_ENABLED` oder in den **Instanzeinstellungen**.

Solange einer von beiden aus ist, antworten seine Bildschirme mit „nicht gefunden“, auch einem Administrator. @doc(hosting.configuration) listet beide Einstellungen auf.

## Was ein Administrator nie tun kann

Monica verspricht den Menschen, dass das, was sie über ihr Leben festhalten, ihnen gehört. Der Verwaltungsbereich ist um dieses Versprechen herum gebaut.

- Lesen, was in einem Tresor liegt. Sie sehen, was ein Konto ist: wer darauf ist, wie die Personen sich anmelden, wie viele Tresore und Kontakte es enthält, wie viel Speicher es belegt. Sie sehen nie einen Kontakt, eine Notiz, ein Feld oder eine Datei aus einem Tresor, und kein Bildschirm verweist auf eines davon. Was Sie erreicht, ist das, was eine Person bewusst gesendet hat: der Text und die Dateien einer Support-Anfrage sowie ein Agent-Bericht, den der Agent ohne Namen oder Einzelheiten aus dem Tresor formuliert.
- Sich als jemand anderes anmelden. Der Verwaltungsbereich bietet keine Möglichkeit, als eine andere Person zu handeln oder ihr Konto zu öffnen.
- Sich selbst Zugriff geben oder nehmen. Der Zugriff kommt von einem anderen Administrator oder von der Kommandozeile, und nur ein anderer Administrator kann ihn entziehen.
- Das eigene Konto von hier aus deaktivieren oder löschen. Das verhindert, dass ein Administrator sich versehentlich aussperrt.
- Das Protokoll ändern. Nichts im Administratorprotokoll lässt sich bearbeiten oder entfernen.

@doc(concepts.privacy) erklärt dieselbe Grenze aus der Sicht der Menschen, die Ihre Instanz nutzen.

## Wer hineinkommt

Nur ein Administrator, der sich anmelden kann. Für alle anderen antwortet jede Adresse des Verwaltungsbereichs mit „nicht gefunden“, als gäbe es sie nicht: für Besucher, für eine Person mit einem gewöhnlichen Konto und für einen Administrator, dessen Konto deaktiviert wurde.

Manche Änderungen verlangen zuerst, dass Sie bestätigen, dass Sie es sind, mit Ihrem Passwort, einem Passkey oder einem per E-Mail gesendeten Link, weil sie jedes Konto betreffen: eine Instanzeinstellung ändern, einen Funktionsschalter für alle Konten umlegen und einen Suchindex neu aufbauen.

## Das Administratorprotokoll

Jede Aktion im Verwaltungsbereich wird im **Administratorprotokoll** festgehalten, die neueste zuerst, mit der Angabe, wer sie wann ausgeführt hat. Die Einträge sind nach Tagen gruppiert. Sie können das Protokoll auf einen Administrator eingrenzen, und die Seite eines Kontos hat eine Schaltfläche, **Protokoll dieses Kontos ansehen**, die es auf dieses Konto eingrenzt.

Das Protokoll hält fest:

- das Genehmigen oder Ablehnen einer Marktplatz-Einreichung;
- das Deaktivieren, Reaktivieren oder Löschen eines Kontos und das Ändern seines Speicherlimits oder lebenslangen Zugangs;
- das Erteilen oder Entziehen von Administratorzugriff, auch von der Kommandozeile aus;
- das Ändern einer Instanzeinstellung oder ihr Zurücksetzen und das Registrieren des Telegram-Bots;
- das Umlegen eines Funktionsschalters, für ein Konto oder für alle Konten;
- das Starten des Neuaufbaus eines Suchindex und das erneute Lesen des Stripe-Katalogs;
- das Antworten auf eine Support-Anfrage, das Ändern ihres Status oder das Hinterlassen einer Notiz dazu;
- das Prüfen, Verbergen oder Beantworten eines Kommentars zu Neuigkeiten;
- das Ändern des Status eines Agent-Berichts oder das Hinterlassen einer Notiz dazu.

Wird ein Konto gelöscht, behält das Protokoll seine Kontonummer und sonst nichts darüber, wem es gehörte.

:::note
Einträge werden im Hintergrund vom Queue-Worker geschrieben. Wenn eine neue Aktion nicht im Protokoll erscheint, prüfen Sie, ob der Worker läuft.
:::
