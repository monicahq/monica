---
id: tasks.overview
title: Im Blick behalten, was zu tun ist
description: Bewahren Sie Aufgaben bei den Menschen und Dingen auf, um die es geht, über einen Assistenten oder die API, und lassen Sie sie von einer Erinnerung für Sie erstellen.
slug: aufgaben
section: tresore
last_updated: 2027-01-01
---

# Im Blick behalten, was zu tun ist

Eine Aufgabe ist eine Sache, die Sie vorhaben: einen Tisch für Monicas Geburtstag reservieren, Ross sein Buch zurückschicken, den Tierarzt wegen Marcel anrufen. Sie liegt in einem Tresor, bei den Menschen und Dingen, um die es geht.

:::note
Für Aufgaben gibt es noch keinen Bildschirm. Sie erstellen und erledigen sie über einen mit Monica verbundenen Assistenten oder über die [API](/docs/api). Die Seite **Tresore** zählt die noch offenen Aufgaben in jedem Tresor, und die Erinnerungen zu einer Aufgabe erscheinen bei Ihren anderen Erinnerungen.
:::

## Was eine Aufgabe enthält

- **Einen Titel** und, wenn Sie möchten, eine längere Beschreibung.
- **Einen Tag**, bis zu dem sie erledigt sein soll, oder keinen. Eine Uhrzeit hat sie nicht.
- **Worum es geht**: Personen, Profile, Gruppen, Aktivitäten, Besitz, Notizen oder Listen desselben Tresors. Eine Aufgabe kann mehrere davon betreffen.
- **Wer sie erledigt.** Das sind Sie, es sei denn, Sie bitten um eine Aufgabe, die niemandem zugewiesen ist.
- **Andere Aufgaben.** Eine Aufgabe kann vor einer anderen an der Reihe sein oder einfach mit ihr in Beziehung stehen. Monica sagt Ihnen, wenn eine Aufgabe auf eine andere wartet, und lässt Sie sie trotzdem abschließen.

## Einen Assistenten fragen

Sobald ein Assistent verbunden ist, wie @doc(integrations.overview) zeigt, sagen Sie ihm in einfachen Worten, was Sie möchten:

- „Füge eine Aufgabe hinzu, um bis Freitag einen Tisch für Monicas Geburtstag zu reservieren, zu Monica.“
- „Was muss ich diese Woche in meinem Tresor Freunde erledigen?“
- „Ich habe den Tisch reserviert. Markiere die Aufgabe als erledigt.“

## Abschließen, abbrechen oder löschen

**Schließen** Sie eine Aufgabe ab, sobald sie erledigt ist. **Brechen** Sie sie ab, wenn Sie sie aufgegeben haben und eine Spur davon behalten möchten. Beides lässt sich wieder öffnen.

:::warning
Eine gelöschte Aufgabe kommt nicht in den Papierkorb. Sie ist mit ihren Erinnerungen für immer weg. Das, worum es ging, bleibt.
:::

## An eine Aufgabe erinnert werden

Eine Aufgabe kann so viele Erinnerungen haben, wie Sie möchten, jede an ihrem eigenen Tag. Sie erreichen Sie auf Ihren gewohnten Kanälen, wie @doc(reminders.how-they-work) erklärt. Wenn Sie die Aufgabe abschließen oder abbrechen, verstummen sie. Wenn Sie sie wieder öffnen, kommen die noch bevorstehenden Termine zurück.

## Eine Erinnerung die Aufgabe erstellen lassen

Manche Erinnerungen verlangen jedes Mal etwas von Ihnen, wenn sie fällig sind. Sagen wir, Chandlers Miete ist am Ersten jedes Monats fällig: Bitten Sie einen Assistenten, die Erinnerung eine Aufgabe erstellen zu lassen, und jeden Monat finden Sie eine neue vor, benannt nach der Erinnerung, an diesem Tag fällig und zu Chandler.

Nur die kommenden Termine erstellen eine Aufgabe, und nie zwei für denselben Tag. Wenn Sie die Erinnerung ändern oder löschen, bleiben die bereits erstellten Aufgaben, wie sie sind.

Das Datum der Erinnerung und seine Aufgabe werden getrennt abgeschlossen. Die Aufgabe abzuschließen beantwortet das Datum nicht, und @doc(reminders.answer, "das Datum zu beantworten") schließt die Aufgabe nicht ab.

Eine Erinnerung, die ein als sensibel markiertes Feld liest, erstellt Aufgaben, die so viel verraten wie das Feld. Ein Assistent sieht sie nie, und ein Skript sieht sie nur mit einem API-Schlüssel, der als sensibel markierte Felder lesen darf.

## Aufgaben in einem Export

Wenn Sie Ihr Konto exportieren, gehen seine Aufgaben mit: ihr Stand, ihr Verlauf, worum es geht, ihre Reihenfolge und ihre Erinnerungen. Beim Import der Datei kommen sie zurück, mit ein paar Ausnahmen, die der Import Ihnen auflistet:

- Die Verknüpfungen zu Besitz, Notizen und Listen werden ausgelassen, weil ein Export diese noch nicht enthält.
- Eine andere Person, der eine Aufgabe zugewiesen war, wird ausgelassen. Was Ihnen zugewiesen war, bleibt Ihres.
- Eine Erinnerung für einen einzelnen Tag, der schon vorbei ist, wird ausgelassen.

## Nächste Schritte

- @doc(integrations.overview, "Einen Assistenten oder ein Skript verbinden").
- @doc(reminders.create) zu einer Person.
