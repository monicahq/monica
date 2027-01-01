---
id: reminders.create
title: Eine Erinnerung einrichten
description: Bitten Sie Monica, Sie an einem Tag und zu einer Uhrzeit Ihrer Wahl auf eine Person hinzuweisen, einmalig oder nach einem Wiederholungsplan.
slug: erinnerung-einrichten
section: erinnerungen-und-benachrichtigungen
last_updated: 2027-01-01
---

# Eine Erinnerung einrichten

Bitten Sie Monica, Sie an einem Tag Ihrer Wahl auf etwas hinzuweisen, das mit einer Person zu tun hat, einmalig oder immer wieder.

Sagen wir, Joey hat nächste Woche ein Vorsprechen, und Sie möchten ihn danach fragen, wie es lief. Sie fügen auf Joeys Seite eine Erinnerung hinzu, und Monica sagt es Ihnen an dem Tag.

Eine Erinnerung, die Sie hier hinzufügen, gehört zu einem Kontakt. Eine Erinnerung zu einer Aufgabe fügt ein Assistent oder ein Skript hinzu, wie @doc(tasks.overview) erklärt. Monica sagt Ihnen am Tag selbst Bescheid, zu der Uhrzeit, die Sie wählen, einmal auf jedem Kanal, den Sie eingeschaltet haben. Sie sendet nie etwas vorab.

## Geburtstage und andere Daten

Für einen Geburtstag brauchen Sie diese Seite nicht. Wenn Sie in einem Abschnitt eines Kontakts ein Datum eintragen, etwa **Geburtstag**, setzen Sie das Häkchen bei **An dieses Datum erinnern**, und Monica erstellt die Erinnerung aus dem Datum selbst. @doc(start.first-contact) zeigt, wie. Eine so erstellte Erinnerung folgt dem Datum: Ändern Sie den Geburtstag, wandert die Erinnerung mit. Dasselbe Kästchen steht unter jedem Datum eines Profils, etwa dem Geburtstag eines Haustiers: @doc(profiles.add) zeigt, wo.

Für alles andere folgen Sie den Schritten unten.

## Eine Erinnerung hinzufügen

::::steps
:::step title="Das Formular öffnen"
Wählen Sie auf Joeys Seite den Tab **Überblick**. Wählen Sie im Bereich **Erinnerungen** die Option **Hinzufügen**. Im Bereich öffnet sich ein kurzes Formular.

Für das vollständige Formular wählen Sie unten im Bereich **Alle Erinnerungen von Joey** und dann **Erinnerung hinzufügen**.
:::

:::step title="Sagen, worum es geht"
Tippen Sie unter **Was sie sagen soll** (im kurzen Formular **Woran sollen wir Sie erinnern?**) `Ask Joey how the audition went` ein. Das ist der Text der Benachrichtigung, die Sie erhalten.

::screenshot{label="Das Formular „Erinnerung hinzufügen“ mit „Was sie sagen soll“, Datum, Lokale Uhrzeit, Wie oft und Zeitzone" src="1-contacts.reminders.new.webp"}
:::

:::step title="Den Tag wählen"
Wählen Sie unter **Datum** den ersten Tag, an dem Sie Bescheid bekommen möchten. Er darf nicht in der Vergangenheit liegen, und wenn Sie heute wählen, muss die gewählte Uhrzeit noch bevorstehen.
:::

:::step title="Wählen, wie oft"
Wählen Sie unter **Wie oft** (im kurzen Formular **Wiederholung**) **Einmal und nicht mehr**, **Jede Woche**, **Jeden Monat** oder **Jedes Jahr**. Bei einer wiederkehrenden Erinnerung legt **Alle** den Abstand fest: **Jeden Monat** mit `3` sagt Ihnen alle drei Monate Bescheid.
:::

:::step title="Die Uhrzeit wählen"
Wählen Sie unter **Lokale Uhrzeit** die Stunde, zu der Sie davon hören möchten. Voreingestellt sind 9:00 Uhr. Wählen Sie im kurzen Formular **Ändern** neben **Benachrichtigungszeit**, um die **Uhrzeit** und die Zeitzone zu sehen.
:::

:::step title="Hinzufügen"
Wählen Sie **Erinnerung hinzufügen**, im kurzen Formular ebenfalls **Erinnerung hinzufügen**.
:::
::::

Monica meldet **Die Erinnerung ist hinzugefügt** und listet sie im Bereich **Erinnerungen** des Kontakts und unter **Erinnerungen** des Tresors auf.

## Zeitzonen

Jede Erinnerung hat ihre eigene Zeitzone, beim Hinzufügen auf Ihre gesetzt. Sie behält diese Zone danach, auch wenn Sie später Ihre eigene Zeitzone ändern oder verreisen. Eine Erinnerung für 9:00 Uhr in New York kommt um 9:00 Uhr in New York an, wo auch immer Sie sind.

Wählen Sie unter **Zeitzone** eine andere Zone, wenn der Tag zu einem anderen Ort gehört, zum Beispiel der Geburtstag einer Freundin auf der anderen Seite der Welt.

## Eine Erinnerung ändern oder löschen

Öffnen Sie auf der Erinnerungsseite des Kontakts das Menü der Erinnerung und wählen Sie **Bearbeiten**. Sie können alles im Formular ändern. Wenn Sie das Datum, die Uhrzeit, die Zeitzone oder die Häufigkeit ändern, werden die noch ausstehenden Termine verworfen und neue nach dem neuen Zeitplan angesetzt. Antworten, die Sie schon gegeben haben, bleiben erhalten.

Eine Erinnerung, die aus einem Datumsfeld erstellt wurde, hat kein eigenes Datum zum Bearbeiten. Ändern Sie stattdessen das Datum im Abschnitt des Kontakts, oder nehmen Sie das Häkchen bei **An dieses Datum erinnern** weg, um sie zu beenden.

:::warning
Das Löschen einer Erinnerung beendet sie. Es wird nichts mehr gesendet, und Termine, die noch auf eine Antwort warten, entfallen. Antworten, die Sie schon gegeben haben, bleiben erhalten. Die Erinnerung wartet 30 Tage im Papierkorb des Tresors, wo sie wiederhergestellt werden kann.
:::

Um sie zu löschen, öffnen Sie das Menü der Erinnerung und wählen **Löschen**, dann **Erinnerung löschen**.

## Vor dem Tag ausprobieren

Um zu sehen, wie eine Erinnerung aussieht, wenn sie ankommt, öffnen Sie die **Erinnerungen** des Tresors, wählen bei der Erinnerung **Mehr**, dann **Mir einen Test senden** und **Senden**. Monica schickt sie Ihnen sofort per E-Mail. Sonst ändert sich nichts, und die echte kommt weiterhin am Tag an.

## Nächste Schritte

- @doc(reminders.answer, "Die Erinnerung beantworten"), wenn der Tag kommt.
- @doc(notifications.channels, "Wählen, wie Sie benachrichtigt werden").
