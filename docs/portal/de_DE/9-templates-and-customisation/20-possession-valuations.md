---
id: customise.possession-valuations
title: Festhalten, was ein Besitztum wert ist
description: Erfassen Sie Schätzungen dessen, was ein Besitztum wert ist, jeweils mit ihrem Datum, und lesen Sie, wie sich sein Wert über die Jahre entwickelt hat.
slug: festhalten-was-ein-besitztum-wert-ist
section: vorlagen-und-anpassung
last_updated: 2026-11-20
---

# Festhalten, was ein Besitztum wert ist

Eine Bewertung sagt, was eines Ihrer @doc(customise.possessions, "Besitztümer") an einem bestimmten Tag wert war und woher diese Zahl stammt: Ihre eigene Schätzung, ein Gutachten, eine Versicherungserklärung, ein Auktionsergebnis, ein vergleichbares Angebot oder ein Gebot, das Sie erhalten haben. Die nach Datum letzte Bewertung ist das, was das Besitztum jetzt wert ist.

Monica Geller schätzte den Ring ihrer Großmutter 2019 auf 1.500 $, anhand von Angeboten ähnlicher Ringe. Im März 2026 begutachtete ihn ein Juwelier und setzte 2.100 $ an. Sie erfasst beides, und das Gutachten wird zum aktuellen Wert des Rings.

Öffnen Sie ein Besitztum und wählen Sie in der Liste seiner Abschnitte **Bewertungen**. Die Zahl daneben sagt, wie viele Bewertungen es enthält.

## Warum Bewertungen nie bearbeitet werden

Jede Bewertung wird genau so aufbewahrt, wie Sie sie erfasst haben, daher zeigt die Liste, wie sich der Wert über die Jahre entwickelt hat. Um eine Zahl zu korrigieren, erfassen Sie eine neue Bewertung, statt die alte zu ändern. Eine Bewertung mit einem Datum vor der aktuellen kommt in den Verlauf, und der aktuelle Wert bleibt, wo er ist.

Verwenden Sie eine Bewertung immer dann, wenn jemand dem Besitztum eine Zahl gibt. Der **Angegebener Wert**, den Sie beim Hinzufügen eines Besitztums nennen, ist das, was es kosten würde, es zu ersetzen; sobald das Besitztum eine Bewertung enthält, tritt die Bewertung überall dort an seine Stelle, wo ein aktueller Wert angezeigt wird.

## Lesen, was es wert ist

Der obere Teil des Abschnitts zeigt den Wert an:

- **Aktueller Wert**: der Betrag der letzten Bewertung, mit ihrem Typ und Datum.
- **Veränderung gegenüber der vorherigen**: um wie viel er seit der Bewertung davor gestiegen oder gesunken ist.
- **Versichert für**: was sein aktiver @doc(customise.possession-insurance, "Versicherungseintrag") abdeckt. Ist das weniger als der aktuelle Wert, sagt er, um wie viel.

Zwei Beträge werden nur verglichen, wenn sie in derselben Währung vorliegen. Nichts wird je umgerechnet.

Der **Überblick** des Besitztums zeigt denselben aktuellen Wert, woher er stammt und wie er sich verändert hat, mit einem Link, um einen neuen zu erfassen. Der Abschnitt **Versicherung** vergleicht die Versicherungssumme ebenfalls damit.

## Eine Bewertung erfassen

::::steps
:::step title="Das Formular öffnen"
Wählen Sie unter **Bewertungen** die Option **Bewertung erfassen**. Sie können auch im Menü neben **Bearbeiten** oben beim Besitztum **Bewertung erfassen** wählen.

::screenshot{label="Die Seite Bewertungen des Verlobungsrings, mit der Schaltfläche Bewertung erfassen und ihrem Verlauf aus drei Bewertungen" src="1-possessions.valuations.index.webp"}
:::

:::step title="Sagen, woher die Zahl stammt"
Wählen Sie einen **Typ**, das **Datum**, für das die Zahl gilt, und eine **Sicherheit**, wenn Sie wissen, wie sicher sie ist: sicher, wahrscheinlich oder unsicher.
:::

:::step title="Den Betrag eingeben"
Füllen Sie den **Betrag** und seine **Währung** aus. Eine Zeile darunter sagt, was die Bewertung ändert: ob sie zum aktuellen Wert wird und um wie viel sie ihn verschiebt.
:::

:::step title="Speichern"
Fügen Sie auf Wunsch hinzu, wer die Zahl genannt hat, wie, eine Referenznummer, einen Link zur Überprüfung, eine Notiz oder ein Zertifikat oder Angebot und wählen Sie dann **Bewertung hinzufügen**.
:::
::::

Der Typ, das Datum, der Betrag und seine Währung sind erforderlich.

## Den Verlauf lesen

Bewertungen werden mit der neuesten zuerst aufgelistet, und die, die den aktuellen Wert liefert, ist mit **Aktueller Wert** markiert. Jede nennt ihren Typ, ihr Datum, wer sie genannt hat, ihren Betrag und wie er sich gegenüber der davor verändert hat, dann ihre Sicherheit, ihre Methode, ihre Referenz, ihren Quelllink, ihre Notiz und die angehängten Dokumente.

## Eine löschen

Löschen Sie eine Bewertung nur, wenn sie versehentlich erfasst wurde, etwa doppelt eingegeben. Wählen Sie **Löschen**, und die Warnung sagt, was der aktuelle Wert wird, sobald sie weg ist.

:::warning
Das Löschen einer Bewertung lässt sich nicht rückgängig machen, und die ihr angehängten Dokumente gehen mit ihr verloren.
:::

Wählen Sie erneut **Löschen**, um zu bestätigen, oder **Behalten**, um alles so zu lassen, wie es war. Das Löschen eines Besitztums löscht seine Bewertungen mit.

## Über die API oder einen Assistenten

Bewertungen lassen sich auch über die [API-Referenz](/docs/api) auflisten, erfassen und löschen, ebenso durch einen Assistenten, der angebunden ist, wie die [MCP-Anleitung](/docs/mcp) es erklärt.
