---
id: reminders.answer
title: Eine Erinnerung beantworten
description: Sagen Sie Monica, ob Sie daran gedacht oder es vergessen haben, wenn der Tag einer Erinnerung kommt, und finden Sie, was überfällig ist oder demnächst ansteht.
slug: erinnerung-beantworten
section: erinnerungen-und-benachrichtigungen
last_updated: 2027-01-01
---

# Eine Erinnerung beantworten

Wenn der Tag einer Erinnerung kommt, sagen Sie Monica, ob Sie getan haben, worum es ging. Ihre Antwort schließt dieses Datum ab, stoppt alles, was dafür noch zum Senden bereitsteht, und wird aufbewahrt, sodass Sie mit der Zeit sehen können, mit wem Sie in Kontakt bleiben.

## Wo Erinnerungen warten

Jedes Datum, auf das eine Erinnerung fällt, wartet an drei Stellen auf Ihre Antwort:

- **Auf der Seite des Kontakts.** Der Bereich **Erinnerungen** auf dem Tab **Überblick** listet seine Termine unter **Alle**, **Überfällig**, **Heute** und **Bevorstehend**.
- **Auf der Erinnerungsseite des Kontakts.** Wählen Sie am Ende dieses Bereichs **Alle Erinnerungen von Chandler**. Dort kommt ein **Verlauf** der bereits beantworteten Termine hinzu, und er zeigt, an wie viele davon Sie sich in den letzten 12 Monaten erinnert und wie viele Sie vergessen haben.
- **Im Tresor.** Wählen Sie in der Seitenleiste des Tresors **Erinnerungen**. **Demnächst** listet jeden noch bevorstehenden Termin im Tresor auf, überfällige zuerst. Wählen Sie unter **Gruppiert nach** **Wann sie gesendet wird** oder **Kontakt**.

::screenshot{label="Der Bildschirm „Erinnerungen“ des Tresors auf dem Tab „Demnächst“, mit einer überfälligen Erinnerung zu Chandler Bing mit „Daran gedacht“ und „Vergessen“, dann die bevorstehenden Erinnerungen" src="1-reminders.index.webp"}

Die **Erinnerungen** des Tresors haben außerdem zwei weitere Tabs. **Gesendet** listet die bereits zugestellten Erinnerungen auf, und auf welchem Kanal. **Verlauf** listet die Antworten auf, die Sie gegeben haben.

## Einen Assistenten fragen, was ansteht

Ein mit Monica verbundener Assistent kann dieselbe Frage wie die Übersicht des Tresors in einem Zug beantworten: „Woran muss ich heute und diese Woche in meinem Tresor Freunde denken?“ Er listet auf, was überfällig ist, was heute fällig ist und was in den nächsten sieben Tagen kommt, für jeden Kontakt und jede Gruppe des Tresors. Fragen Sie nach einem längeren Zeitraum, bis zu einem Jahr, und er schaut weiter voraus.

Wenn Sie nur nach Geburtstagen fragen möchten, sagen Sie es: „Wer hat heute Geburtstag, und wer demnächst?“ Der Assistent findet dann auch die Geburtstage, bei denen niemand um eine Erinnerung gebeten hat, und nennt das Alter, das die Person erreicht, wenn das Geburtsjahr bekannt ist. Ein Geburtstag in einem als sensibel markierten Feld bleibt vor einem Assistenten verborgen.

Lesen Sie @doc(integrations.overview), um einen Assistenten zu verbinden. Ein Skript kann dasselbe über die [API](/docs/api) erfragen.

## Ein Datum beantworten

Wählen Sie am Datum eine der beiden Antworten:

- **Daran gedacht**, wenn Sie getan haben, worum es bei der Erinnerung ging. Sie können es schon am Tag selbst wählen.
- **Vergessen**, wenn der Tag vorbeiging. Sie können es ab dem Tag danach wählen.

Monica meldet **Als daran gedacht gespeichert.** oder **Als vergessen gespeichert.** und verschiebt das Datum in den Verlauf.

Eine Antwort ist endgültig. Haben Sie ein Datum beantwortet, lässt sich die Antwort nicht mehr ändern, und nichts, was für dieses Datum noch zum Senden bereitsteht, geht hinaus. Die Erinnerung selbst läuft weiter: Ein jährlicher Geburtstag kommt im nächsten Jahr wieder, mit einem neuen Datum zum Beantworten.

Ein Datum, das Sie unbeantwortet lassen, bleibt unter **Überfällig**. Es hält die nächsten Termine nicht auf.

Eine Erinnerung kann auch jedes Mal, wenn sie fällig ist, eine Aufgabe erstellen, wie @doc(tasks.overview) erklärt. Das Datum und die Aufgabe werden getrennt abgeschlossen: Das Datum zu beantworten schließt die Aufgabe nicht ab, und die Aufgabe abzuschließen beantwortet das Datum nicht.

## Wenn eine Erinnerung stoppt

Eine Erinnerung kann von selbst stoppen, und ihre Seite sagt dann, warum:

- **Solange der Datensatz gelöscht ist, wird nichts gesendet.** Der Kontakt, um den es geht, wurde gelöscht.
- **Diese Erinnerung hat kein Datum, nach dem sie sich richten kann.** Sie las ein Datum aus einem Feld, und das Datum wurde gelöscht. Tragen Sie das Datum beim Kontakt erneut ein, mit gesetztem Häkchen bei **An dieses Datum erinnern**, um eine neue Erinnerung zu erstellen.
- **Diese Erinnerung hat kein Feld, das sie lesen kann.** Das Feld, das sie las, wurde aus der Vorlage des Kontakts genommen. Setzen Sie das Feld wieder ein, und die Erinnerung beginnt von selbst wieder.
- **Solange die Aufgabe geschlossen ist, wird nichts gesendet.** Die Aufgabe, um die es geht, ist abgeschlossen oder abgebrochen. Öffnen Sie die Aufgabe wieder, und die noch bevorstehenden Termine kommen zurück.

## Nächste Schritte

- Lesen Sie @doc(reminders.how-they-work), um genau zu wissen, wann eine Erinnerung Sie erreicht.
- @doc(reminders.create, "Eine weitere Erinnerung einrichten").
