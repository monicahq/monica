---
id: customise.possession-insurance
title: Festhalten, wie ein Besitztum versichert ist
description: Erfassen Sie, wer ein Besitztum versichert, für wie viel und bis wann, ein Eintrag je Policenzeitraum.
slug: festhalten-wie-ein-besitztum-versichert-ist
section: vorlagen-und-anpassung
last_updated: 2026-11-20
---

# Festhalten, wie ein Besitztum versichert ist

Ein Versicherungseintrag sagt, wer eines Ihrer @doc(customise.possessions, "Besitztümer") versichert, für wie viel und bis wann. Jeder Eintrag deckt einen Policenzeitraum ab, daher ist die Liste der Einträge der Verlauf der Absicherung des Besitztums.

Monica Geller versichert den Ring ihrer Großmutter über ihre Hausratversicherung für 1.900 $, einzeln aufgeführt, bis zum 1. Januar 2027. Wenn die Police mit einem neuen Wert verlängert wird, fügt sie einen neuen Eintrag hinzu und markiert den alten als abgelaufen.

Öffnen Sie ein Besitztum und wählen Sie in der Liste seiner Abschnitte **Versicherung**, direkt unter **Transaktionen**. Die Zahl daneben sagt, wie viele Einträge es enthält.

## Warum das wichtig ist

Der obere Teil des Abschnitts zeigt den Schutz an:

- **Derzeit versichert**: die Versicherungssumme des aktiven Eintrags, der Versicherer und ob das Besitztum einzeln oder unter dem allgemeinen Hausrat aufgeführt ist.
- **Aktueller Schätzwert**: die letzte @doc(customise.possession-valuations, "Bewertung") des Besitztums oder sein angegebener Wert, solange es keine hat, und wie er sich zur Versicherungssumme verhält.
- **Nächste Verlängerung**: der Tag, an dem der aktive Eintrag endet oder verlängert wird, und wie weit er entfernt ist.

Ist das Besitztum für weniger als diesen Wert versichert, sagt eine Warnung, um wie viel, und schlägt vor, den Versicherer vor der Verlängerung um eine Anpassung der Versicherungssumme zu bitten. Die beiden Werte werden nur verglichen, wenn sie in derselben Währung vorliegen. Nichts wird je umgerechnet.

Der **Überblick** des Besitztums übernimmt seine Zeile **Versichert** aus demselben Eintrag.

## Einen Eintrag hinzufügen

::::steps
:::step title="Das Formular öffnen"
Wählen Sie unter **Versicherung** die Option **Einen Versicherungseintrag hinzufügen**.

::screenshot{label="Die Seite Versicherung des Verlobungsrings, mit der Schaltfläche Einen Versicherungseintrag hinzufügen und der aufgeführten Chubb-Police" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Den Versicherer und den Status benennen"
Schreiben Sie den **Versicherer** und wählen Sie einen **Status**: aktiv, ausstehend, abgelaufen oder gekündigt. Der Status ist der, den Sie wählen; er ändert sich nicht von selbst, wenn das Enddatum verstreicht.
:::

:::step title="Den Wert und die Daten eingeben"
Füllen Sie die **Versicherungssumme** und ihre **Währung** aus, und die **Selbstbeteiligung**, falls es eine gibt. Geben Sie den Tag an, an dem der Zeitraum **Beginnt**, und den Tag, an dem er **Endet oder verlängert sich**, oder lassen Sie das Ende leer bei einer Police ohne Enddatum.

::screenshot{label="Das Formular des Versicherungseintrags, ausgefüllt mit der Chubb-Police des Verlobungsrings, ihrer Versicherungssumme, Währung, Selbstbeteiligung und dem Startdatum" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Speichern"
Haken Sie **Einzeln in der Police aufgeführt** an, wenn die Police dieses Besitztum nennt. Fügen Sie auf Wunsch eine Policennummer, den Umfang des Schutzes, eine Ansprechperson beim Versicherer oder eine Notiz hinzu und wählen Sie dann **Eintrag hinzufügen**.
:::
::::

Der Versicherer, der Status und die Versicherungssumme mit ihrer Währung sind erforderlich.

## Die Liste lesen

Aktive Einträge stehen zuerst, dann ausstehende, abgelaufene und gekündigte, innerhalb jeder Gruppe zuerst der mit dem spätesten Beginn. Jeder Eintrag nennt seinen Versicherer und Status, was er abdeckt, seine Versicherungssumme, seine Policennummer, seinen Zeitraum, seine Selbstbeteiligung, ob er einzeln aufgeführt ist, wen man anrufen kann, seine Notiz sowie wann er hinzugefügt und zuletzt geändert wurde.

## Einen korrigieren oder löschen

Wenn eine Police mit einer neuen Versicherungssumme verlängert wird oder Sie den Versicherer wechseln, fügen Sie einen neuen Eintrag hinzu, statt den alten zu bearbeiten. Wählen Sie **Bearbeiten**, um einen Fehler in einem Eintrag zu korrigieren, ändern Sie, was Sie brauchen, und wählen Sie **Änderungen speichern**. Die anderen Einträge bleiben unberührt.

:::warning
Das Löschen eines Eintrags lässt sich nicht rückgängig machen, und der Verlauf des Schutzes verliert diesen Policenzeitraum.
:::

Wählen Sie **Löschen**, lesen Sie die Warnung und wählen Sie erneut **Löschen**, oder **Behalten**, um alles so zu lassen, wie es war. Das Löschen eines Besitztums löscht seine Versicherungseinträge mit.

## Über die API oder einen Assistenten

Versicherungseinträge lassen sich auch über die [API-Referenz](/docs/api) auflisten, hinzufügen, ändern und löschen, ebenso durch einen Assistenten, der angebunden ist, wie die [MCP-Anleitung](/docs/mcp) es erklärt.
