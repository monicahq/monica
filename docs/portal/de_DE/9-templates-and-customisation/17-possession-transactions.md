---
id: customise.possession-transactions
title: Festhalten, was den Besitzer gewechselt hat
description: Erfassen Sie jedes Mal, wenn für ein Besitztum Geld oder Eigentum den Besitzer wechselte, und sehen Sie, wie sich sein Erwerb daraus ergibt.
slug: festhalten-was-den-besitzer-gewechselt-hat
section: vorlagen-und-anpassung
last_updated: 2026-11-20
---

# Festhalten, was den Besitzer gewechselt hat

Eine Transaktion ist ein Moment, in dem für eines Ihrer @doc(customise.possessions, "Besitztümer") Geld oder Eigentum den Besitzer wechselte: der Tag, an dem Sie es gekauft haben, der bezahlte Versand, die Erbschaft, die es zu Ihnen brachte, der Verkauf, der es wieder wegnahm.

Monica Geller hat einen Standmixer für 299 $ plus 24 $ Steuer gekauft, 15 $ für den Versand bezahlt und später 40 $ Reparaturgebühr. Als Transaktionen erfasst, sagt ihr die Seite des Besitztums, wann sie es bekommen hat, was es sie gekostet hat und was es seither gekostet hat.

Öffnen Sie ein Besitztum und wählen Sie in der Liste seiner Abschnitte **Transaktionen**. Die Zahl daneben sagt, wie viele es enthält.

## Warum das wichtig ist

Der erste Kauf, Tausch, das erste erhaltene Geschenk oder die erste Erbschaft ist der **Erwerb** des Besitztums. Der obere Teil des Abschnitts zeigt ihn an:

- **Erworben**: der Tag, und wie und von wem.
- **Erwerbspreis**: die Summe dieser Transaktion, in ihrer Währung.
- **Kosten seit**: die Gebühren, Steuern, der Versand und anderes ausgegebenes Geld ab diesem Tag, abzüglich einer Rückerstattung.

Nichts wird auf das Besitztum selbst kopiert, daher korrigiert die Korrektur der Transaktion alle drei. Der **Überblick** des Besitztums liest seine Zeilen **Erworben** und **Von** aus derselben Transaktion.

Beträge werden nie umgerechnet. Kosten in einer anderen Währung als der des Erwerbs bleiben bei **Kosten seit** unberücksichtigt, und die Zeile darunter sagt, wie viele das betrifft.

## Eine Transaktion erfassen

::::steps
:::step title="Das Formular öffnen"
Wählen Sie unter **Transaktionen** die Option **Eine Transaktion hinzufügen**.

::screenshot{label="Die Seite Transaktionen des Verlobungsrings, mit der Schaltfläche Eine Transaktion hinzufügen und dem aufgeführten Kauf bei Tiffany" src="1-possessions.transactions.index.webp"}
:::

:::step title="Sagen, was geschehen ist"
Wählen Sie einen **Typ**. Kauf, Verkauf, Tausch, erhaltenes Geschenk, verschenktes Geschenk und Erbschaft ändern, wem es gehört; Rückerstattung, Gebühr, Steuer, Versand und Sonstiges bewegen nur Geld. Im nächsten Feld tragen Sie einen passenden Namen ein, etwa **Verkäufer** bei einem Kauf.
:::

:::step title="Die Zahlen eingeben"
Füllen Sie **Betrag**, **Steuer**, **Gebühren** und **Versand** aus, soweit Sie sie kennen, und wählen Sie die **Währung**, in der sie angegeben sind. Die Zeile darunter addiert sie beim Tippen. Füllen Sie **Gesamt** nur aus, wenn die tatsächliche Gesamtsumme von dieser Summe abweicht.
:::

:::step title="Speichern"
Fügen Sie auf Wunsch ein Datum, eine Referenznummer, einen Link zur Überprüfung oder eine Notiz hinzu und wählen Sie dann **Transaktion hinzufügen**.
:::
::::

Erforderlich ist nur der Typ, und eine Währung, sobald Sie eine Zahl eingeben. Eine Erbschaft, an die Sie sich ohne Datum oder Preis erinnern, ist trotzdem erfassenswert: Sie zeigt **Datum unbekannt** und zählt als die älteste.

## Die Liste lesen

Die Liste zeigt die neueste Transaktion zuerst. **Eigentumswechsel** zeigt die Käufe, Verkäufe, Geschenke, Tausche und Erbschaften; **Alle Transaktionen** fügt die Gebühren, Steuern, den Versand und die Rückerstattungen hinzu. Jede Transaktion nennt ihre Gesamtsumme und wie sie zustande kam, ihre vier Zahlen, ihre Notiz, ihre Referenz und ihren Link sowie wann sie hinzugefügt und zuletzt geändert wurde. Der Erwerb trägt eine Markierung **Erwerb**.

## Rechnung oder Beleg aufbewahren

Wählen Sie unter **Rechnung oder Beleg** beim Hinzufügen einer Transaktion eine Datei, oder unter **Eine Rechnung oder einen Beleg anhängen** bei einer bereits erfassten Transaktion, und wählen Sie dann **Anhängen**. Jedes Dokument zeigt seinen Namen, seine Art und seine Größe und öffnet sich, wenn Sie es wählen. Ein Dokument zählt zum Speicherplatz Ihres Kontos.

Um eines zu entfernen, wählen Sie daneben **Entfernen** und bestätigen Sie. Das Löschen einer Transaktion entfernt ihre Dokumente mit.

## Eine korrigieren oder löschen

Wählen Sie bei einer Transaktion **Bearbeiten**, um sie im Formular zu öffnen, ändern Sie, was Sie brauchen, und wählen Sie **Änderungen speichern**.

:::warning
Das Löschen einer Transaktion lässt sich nicht rückgängig machen. War sie der Erwerb, tritt der nächstfrühere Kauf, Tausch, das nächste erhaltene Geschenk oder die nächste Erbschaft an ihre Stelle, und die Warnung nennt sie, bevor Sie bestätigen.
:::

Wählen Sie **Löschen**, lesen Sie die Warnung und wählen Sie erneut **Löschen**, oder **Behalten**, um alles so zu lassen, wie es war. Das Löschen eines Besitztums löscht seine Transaktionen mit. Ein @doc(customise.possession-provenance, "Provenienzereignis"), das mit einer gelöschten Transaktion verknüpft ist, bleibt bestehen, ohne die Verknüpfung.

## Vor den Transaktionen erfasste Besitztümer

Ein Besitztum, das früher als gekauft, geschenkt, geerbt oder selbst hergestellt erfasst wurde, enthält nun eine Transaktion, die das aussagt, mit dem Datum, das es trug, und dem Namen der Person, von der es kam. Die Transaktion hat keine Zahlen, da keine erfasst wurden: Bearbeiten Sie sie, um den Preis hinzuzufügen.

## Über die API oder einen Assistenten

Transaktionen lassen sich auch über die [API-Referenz](/docs/api) auflisten, erfassen, ändern und löschen, und ihre Dokumente anhängen und entfernen, ebenso durch einen Assistenten, der angebunden ist, wie die [MCP-Anleitung](/docs/mcp) es erklärt.
