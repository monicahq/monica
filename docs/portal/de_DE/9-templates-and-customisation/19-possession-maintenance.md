---
id: customise.possession-maintenance
title: Festhalten, welche Arbeiten an einem Besitztum erledigt wurden
description: Erfassen Sie die Arbeiten an einem Besitztum, ein Eintrag je Auftrag, und sehen Sie, wann die nächste fällig ist.
slug: festhalten-welche-arbeiten-an-einem-besitztum-erledigt-wurden
section: vorlagen-und-anpassung
last_updated: 2026-11-20
---

# Festhalten, welche Arbeiten an einem Besitztum erledigt wurden

Ein Wartungseintrag sagt, welche Arbeit an einem Ihrer @doc(customise.possessions, "Besitztümer") ausgeführt wurde, von wem und wann sie wiederholt werden soll. Jeder Eintrag ist ein Auftrag an einem Exemplar: eine Prüfung, eine Reinigung, eine Reparatur, eine Restaurierung. Die Liste der Einträge ist der Verlauf der Pflege des Besitztums.

Rachel Green lässt die Uhr ihrer Großmutter am 12. März 2026 von einem Uhrmacher für 40 $ warten. Sie ging im Zustand **Abgenutzt** hinein und kam **Wie neu** zurück, und der Uhrmacher möchte sie in einem Jahr wiedersehen. Rachel fügt für diesen Auftrag einen Wartungseintrag hinzu. Wenn die Uhr im nächsten Jahr wieder zum Uhrmacher geht, fügt sie einen weiteren hinzu.

Öffnen Sie ein Besitztum und wählen Sie in der Liste seiner Abschnitte **Wartung**, zwischen **Provenienz** und **Leihgaben**. Die Zahl daneben sagt, wie viele Einträge es enthält.

## Was ein Eintrag enthält

- **Typ**: Was für ein Auftrag es war. Wählen Sie eine dieser Möglichkeiten: **Prüfung**, **Reinigung**, **Revision**, **Reparatur**, **Restaurierung**, **Austausch von Teilen**, **Konservierung** oder **Andere**. Jeder Typ hat in der Liste seine eigene Farbe.
- **Titel**: Was getan wurde, in wenigen Worten, etwa `Jahreswartung` oder `Neues Armband`.
- **Durchgeführt von**: Die Person oder die Werkstatt, die den Auftrag ausgeführt hat, als Text geschrieben.
- **Durchgeführt am**: Der Tag, an dem der Auftrag ausgeführt wurde. Er darf nicht in der Zukunft liegen.
- **Kosten** und **Währung**: Was der Auftrag gekostet hat. Zu Kosten gehört ihre Währung, und sie dürfen nicht unter null liegen.
- **Zustand davor** und **Zustand danach**: Der Zustand, in dem sich das Besitztum vor und nach dem Auftrag befand. Zusammen zeigen sie, was der Auftrag verändert hat.
- **Nächste Impfung**: Der Tag, an dem der Auftrag wiederholt werden soll. Er darf nicht vor dem Tag liegen, an dem der Auftrag ausgeführt wurde.
- **Beschreibung**: Was vorgefunden und was getan wurde, so ausführlich, wie Sie möchten.

Die Zustände sind die Ihres Kontos, aufgelistet in der Reihenfolge, die Sie ihnen unter @doc(customise.possession-conditions, "Besitzzustände") gegeben haben. Benennen Sie dort einen Zustand um, und jeder Eintrag zeigt den neuen Namen. Löschen Sie einen, und die Einträge, die ihn nannten, zeigen dafür **Nicht erfasst**.

Die Kosten werden nur am Eintrag festgehalten. Sie zählen nicht zu den @doc(customise.possession-transactions, "Transaktionen") des Besitztums und nicht zu seinem angegebenen Wert und werden nie in eine andere Währung umgerechnet. Wenn das Geld bei den Transaktionen erscheinen soll, erfassen Sie zusätzlich eine Transaktion.

## Einen Eintrag hinzufügen

::::steps
:::step title="Das Formular öffnen"
Wählen Sie unter **Wartung** die Option **Wartungseintrag**. Das Formular **Neuer Wartungseintrag** öffnet sich über der Liste.

::screenshot{label="Die Seite Wartung des Verlobungsrings, mit der Schaltfläche Wartungseintrag und der aufgeführten Reinigung und Krappenprüfung" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Sagen, was getan wurde"
Wählen Sie einen **Typ**, schreiben Sie einen **Titel** und geben Sie unter **Durchgeführt am** den Tag ein.
:::

:::step title="Die Einzelheiten hinzufügen, die Sie haben"
Füllen Sie **Durchgeführt von**, die **Kosten** und ihre **Währung**, den **Zustand davor** und den **Zustand danach**, den Tag bei **Nächste Impfung**, und eine **Beschreibung** aus, soweit Sie sie kennen.

::screenshot{label="Das Formular des Wartungseintrags, ausgefüllt mit der Reinigung und Krappenprüfung des Verlobungsrings, mit Kosten, Zuständen und dem nächsten Fälligkeitsdatum" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="Speichern"
Wählen Sie **Eintrag hinzufügen**. Der Eintrag erscheint in der Liste, und die Zahl neben **Wartung** zieht nach.
:::
::::

Der Typ, der Titel und der Tag der Durchführung sind erforderlich. Alles andere können Sie leer lassen und später ergänzen.

## Die Liste lesen

Der letzte Auftrag steht zuerst. Wurden zwei Aufträge am selben Tag ausgeführt, steht der zuerst, den Sie zuletzt hinzugefügt haben.

Jeder Eintrag nennt seinen Typ, seinen Titel, seine Kosten (oder **Keine Kosten**), wer ihn ausgeführt hat, den Tag der Ausführung, den Zustand davor und danach (zum Beispiel **Abgenutzt → Wie neu**), den Tag, an dem er als Nächstes fällig ist (oder **Nicht geplant**), und seine Beschreibung.

## Wenn ein Auftrag überfällig ist

Der letzte Eintrag trägt die Markierung **Überfällig**, wenn sein Fälligkeitsdatum verstrichen ist. Ein Fälligkeitsdatum von heute ist erst morgen überfällig.

Nur der letzte Eintrag kann überfällig sein. Ein späterer Auftrag ersetzt den Zeitplan eines früheren: War die Uhr im Februar zur Wartung fällig und Rachel hat sie im März warten lassen, spielt das Februardatum keine Rolle mehr, und nur das im März festgelegte Datum zählt.

## Einen korrigieren oder löschen

Jeder Auftrag ist ein eigener Eintrag. Wenn die Arbeit erneut ausgeführt wird, fügen Sie einen neuen Eintrag hinzu, statt den alten zu bearbeiten, damit der Verlauf vollständig bleibt.

Um einen Fehler zu korrigieren, wählen Sie bei dem Eintrag **Bearbeiten**. Das Formular **Wartungseintrag bearbeiten** öffnet sich ausgefüllt. Ändern Sie, was Sie brauchen, und wählen Sie **Änderungen speichern**. Die Reihenfolge der Liste und die Markierung **Überfällig** folgen der Änderung.

:::warning
Das Löschen eines Eintrags lässt sich nicht rückgängig machen, und der Wartungsverlauf verliert diesen Auftrag.
:::

Wählen Sie **Löschen**, lesen Sie die Warnung und wählen Sie erneut **Löschen**, oder **Behalten**, um alles so zu lassen, wie es war. Das Löschen eines Besitztums löscht seine Wartungseinträge mit.

## Was es noch nicht gibt

Dokumente, etwa eine Rechnung oder ein Zertifikat der Werkstatt, lassen sich einem Wartungseintrag noch nicht anhängen. Schreiben Sie vorerst das Wichtige daraus in die Beschreibung.

## Über die API oder einen Assistenten

Wartungseinträge lassen sich auch über die [API-Referenz](/docs/api) auflisten, hinzufügen, ändern und löschen, ebenso durch einen Assistenten, der angebunden ist, wie die [MCP-Anleitung](/docs/mcp) es erklärt.
