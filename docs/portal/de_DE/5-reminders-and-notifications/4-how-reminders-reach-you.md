---
id: reminders.how-they-work
title: Wie Erinnerungen Sie erreichen
description: Erfahren Sie, wann eine Erinnerung gesendet wird, warum sie ihre eigene Zeitzone behält und was sie zurückhalten kann.
slug: wie-erinnerungen-sie-erreichen
section: erinnerungen-und-benachrichtigungen
last_updated: 2026-09-29
---

# Wie Erinnerungen Sie erreichen

Wann genau Sie Bescheid bekommen, auf welchem Kanal, und was eine Erinnerung zurückhalten kann.

## Eine Erinnerung und ihre Termine

Eine Erinnerung ist eine Regel: „Chandlers Geburtstag, jedes Jahr am 8. April, um 9:00 Uhr New Yorker Zeit“. Jeder Tag, auf den die Regel fällt, ist ein eigener Termin, den Sie einzeln beantworten. Eine Erinnerung, die sich wiederholt, hat viele Termine, und eine, die einmal stattfindet, hat genau einen.

Monica hält nicht jeden künftigen Termin auf einmal vor. Jede Nacht plant sie die Termine, die in den kommenden Monaten liegen, standardmäßig 90 Tage, und fügt mit der Zeit weitere hinzu. Deshalb zeigen die **Erinnerungen** des Tresors die nächsten Monate und nicht die nächsten zehn Jahre.

Ändern Sie den Plan einer Erinnerung, sagt Monica die geplanten Termine ab und plant neue nach der neuen Regel. Termine, die Sie schon beantwortet haben, bleiben, wie sie waren.

## Am Tag

Ein Termin ist zu seiner Ortszeit fällig, in der eigenen Zeitzone der Erinnerung. Alle paar Minuten sendet Monica, was fällig geworden ist, einmal auf jedem Kanal, den Sie eingeschaltet haben. Eine Erinnerung für 9:00 Uhr kommt also um 9:00 Uhr an, oder ein paar Minuten danach.

Es wird nichts vorab gesendet. Monica warnt Sie nie eine Woche vor einem Geburtstag: Wenn Sie Zeit für ein Geschenk wollen, fügen Sie eine zweite Erinnerung eine Woche früher hinzu.

## Warum eine Erinnerung ihre eigene Zeitzone behält

Jede Erinnerung ist in der Zeitzone festgelegt, die Sie beim Hinzufügen gewählt haben, und behält sie. Wenn Sie von New York nach London ziehen, kommt Chandlers Geburtstagserinnerung weiterhin um 9:00 Uhr New Yorker Zeit an, das sind 14:00 Uhr in London. Monica macht das so, damit ein Datum, das an einen Ort gebunden ist, nicht wandert, weil Sie gereist sind oder eine Einstellung geändert haben. Bearbeiten Sie die Erinnerung, um ihr eine andere Zone zu geben.

## Wenn ein Kanal ausfällt

Nimmt ein Kanal eine Benachrichtigung nicht an, versucht es Monica erneut, standardmäßig insgesamt bis zu dreimal. Kommt auf diesem Kanal mehrmals hintereinander nichts durch, standardmäßig fünfmal, schaltet Monica den Kanal ab und schickt Ihnen eine E-Mail mit dem Betreff **Telegram wurde abgeschaltet** oder dem Namen des Kanals, der ausgefallen ist, und sagt, was zurückkam. Nichts geht verloren: Bringen Sie die Einstellungen in Ordnung, schalten Sie den Kanal wieder ein, und er überträgt wieder Benachrichtigungen. @doc(notifications.channels) zeigt, wo.

Die Zahlen auf dieser Seite sind Standardwerte. Wer das von Ihnen genutzte Monica betreibt, kann sie ändern.

## Ruhezeiten und eine tägliche Zusammenfassung

Monica kann Benachrichtigungen während Ruhezeiten zurückhalten, etwa nachts, und sie senden, wenn diese Zeiten enden. Sie kann auch die Benachrichtigungen eines Tages in einer Zusammenfassung bündeln, gesendet zu einer Stunde Ihrer Wahl, statt je eine Nachricht.

Beides wird derzeit über die [API](/docs/api) eingestellt. Noch kein Bildschirm in der App ändert es.

## Was eine Erinnerung stoppt

- **Sie beantworten den Termin.** Alles, was für diesen Termin noch zum Senden bereitsteht, entfällt. @doc(reminders.answer) erklärt Antworten.
- **Sie löschen die Erinnerung.** Es wird nichts mehr gesendet.
- **Der Kontakt ist gelöscht.** Seine Erinnerungen enden mit ihm.
- **Das gelesene Datum verschwindet.** Eine Geburtstagserinnerung stoppt, wenn der Geburtstag gelöscht wird, und eine neue lässt sich erstellen, wenn Sie das Datum wieder eintragen. Sie stoppt auch, wenn das Feld aus der Vorlage des Kontakts verschwindet, und beginnt von selbst wieder, wenn das Feld zurückkommt.
- **Kein Kanal ist eingeschaltet.** Monica hält Ihre Erinnerungen weiter fest, und Sie sehen sie nur, wenn Sie die App öffnen.

## Nächste Schritte

- @doc(notifications.channels, "Wählen, wie Sie benachrichtigt werden").
- @doc(reminders.create, "Eine Erinnerung einrichten").
