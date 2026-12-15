---
id: notifications.channels
title: Wählen, wie Sie benachrichtigt werden
description: Schalten Sie die Kanäle In der App, E-Mail, Telegram und SMS ein oder aus und senden Sie einen Test, um zu sehen, was ankommt.
slug: benachrichtigungskanaele
section: erinnerungen-und-benachrichtigungen
last_updated: 2026-10-29
---

# Wählen, wie Sie benachrichtigt werden

Ein Kanal ist ein Weg, auf dem Monica Sie erreicht. Jede fällige Erinnerung geht einmal auf jedem Kanal hinaus, den Sie einschalten, Sie wählen Ihre Kanäle also einmal und nicht für jede Erinnerung.

Um sie zu sehen, öffnen Sie Ihre Einstellungen und wählen **Benachrichtigungen**.

::screenshot{label="Der Einstellungsbildschirm „Benachrichtigungen“, mit „In der App“ und E-Mail beide eingeschaltet, jeweils mit einer Schaltfläche „Test senden“ und einer Vorschau dessen, was ankommt" src="1-settings.notifications.index.webp"}

## Die Kanäle

- **In der App.** Unten rechts auf der Seite, auf der Sie gerade sind, schiebt sich eine Karte ein und bleibt, bis Sie sie wegklicken. Sie erreicht Sie nur, während Sie Monica nutzen. Er ist von Anfang an eingeschaltet.
- **E-Mail.** Eine E-Mail pro Benachrichtigung, gesendet an die Adresse, mit der Sie sich anmelden. Er ist von Anfang an eingeschaltet.
- **Telegram.** Eine Nachricht in einer Unterhaltung mit dem Bot von Monica.
- **SMS.** Eine kurze Textnachricht an eine Telefonnummer, die Sie angeben.

Telegram und SMS erscheinen nur, wenn die Person, die Ihr Monica betreibt, sie eingerichtet hat. Sehen Sie sie nicht, bietet Ihre Instanz sie nicht an.

Jeder Kanal überträgt die fälligen Erinnerungen und die tägliche Zusammenfassung, wenn Sie eine verlangt haben.

## Einen Kanal ein- oder ausschalten

Nutzen Sie den Schalter neben dem Namen des Kanals. Monica speichert die Änderung sofort.

Ist ein Kanal der einzige, der noch funktioniert, sagt ein Hinweis darunter das, denn ihn auszuschalten bedeutet, dass Sie gar nichts mehr erreicht. Sie können ihn trotzdem ausschalten: Monica hält Ihre Erinnerungen weiter fest, und Sie sehen sie, wenn Sie die App öffnen.

## Was das Ausschalten von E-Mail nicht stoppt

Der Kanal E-Mail überträgt nur Erinnerungen und die tägliche Zusammenfassung. E-Mails zu Ihrem Konto gehen immer an die Adresse, mit der Sie sich anmelden, ganz gleich, was dieser Bildschirm anzeigt: Anmeldelinks, Passwortänderungen, Sicherheitswarnungen und die E-Mail, die sagt, dass Monica einen Kanal abgeschaltet hat.

## Prüfen, dass ein Kanal funktioniert

Wählen Sie beim Kanal **Test senden**. Monica meldet **Eine Testnachricht ist unterwegs.** und sendet eine, nur auf diesem Kanal. Lehnt der Kanal sie ab, zeigt Monica, was zurückkam.

## Telegram verbinden

::::steps
:::step title="Die Verbindung beginnen"
Wählen Sie unter **Telegram** **Telegram verbinden**. Telegram öffnet eine Unterhaltung mit dem Bot von Monica.
:::

:::step title="Die Unterhaltung beginnen"
Beginnen Sie in Telegram die Unterhaltung mit dem Bot. Der Bot sagt Monica, wohin sie senden soll, Sie müssen also nichts eintippen.
:::

:::step title="Die Verbindung prüfen"
Zurück in **Benachrichtigungen** steht bei Telegram **Verbunden**, und es ist für Sie eingeschaltet. Wählen Sie **Test senden**.
:::
::::

Um später an eine andere Telegram-Unterhaltung zu senden, wählen Sie **Eine andere Unterhaltung verbinden**.

## Ein Telefon für SMS verbinden

Ein SMS-Anbieter nimmt jede Nummer an, auch eine falsche. Deshalb bittet Monica Sie zu beweisen, dass die Nummer Ihre ist, bevor sie etwas sendet.

::::steps
:::step title="Die Nummer eingeben"
Geben Sie unter **SMS** bei **Telefonnummer** Ihre Nummer ein, mit Landesvorwahl, etwa `+1 212 555 0120`.
:::

:::step title="Einen Code anfordern"
Wählen Sie **Schick mir einen Code**. Monica schickt einen sechsstelligen Code per SMS an die Nummer.
:::

:::step title="Den Code eingeben"
Geben Sie unter **Der Code** den Code ein und wählen Sie dann **Bestätigen**. Standardmäßig gilt der Code 10 Minuten, und Sie haben fünf Versuche. Ist er abgelaufen oder haben Sie Ihre Versuche verbraucht, wählen Sie **Neuen Code senden**: Der neue Code ersetzt den alten. Sie können einmal pro Minute einen anfordern, und insgesamt drei Codes für eine Nummer.
:::

:::step title="Einschalten"
Schalten Sie den Kanal ein und wählen Sie dann **Test senden**.
:::
::::

:::warning
Nutzen Sie eine Nummer, die nur Ihnen gehört. Wer die Nachrichten darauf lesen kann, liest alles, was Monica Ihnen sagt.
:::

## Eine Nummer oder eine Telegram-Unterhaltung entfernen

Wenn Sie das Telefon wechseln oder Telegram nicht mehr nutzen, wählen Sie unter dem Kanal **Einrichtung entfernen**. Monica bittet Sie zu bestätigen, löscht dann die Nummer oder vergisst die Unterhaltung und schaltet den Kanal ab. Dorthin wird nichts mehr gesendet, auch keine Benachrichtigung, die noch wartete. Um den Kanal wieder zu nutzen, richten Sie ihn von vorn ein.

Wird SMS in Ihrem Konto nicht mehr angeboten, bietet der Hinweis, der sagt, dass Ihre Nummer aufbewahrt wird, **Nummer entfernen** an.

## Wenn Monica einen Kanal abschaltet

Kommt auf einem Kanal mehrmals hintereinander nichts durch, schaltet Monica ihn ab und schickt Ihnen eine E-Mail dazu. Der Kanal sagt dann **Abgeschaltet, nachdem er nicht mehr funktionierte**, mit dem, was zurückkam. Beheben Sie die Ursache, etwa eine Telefonnummer, die sich geändert hat, und schalten Sie ihn wieder ein. @doc(reminders.how-they-work) erklärt die Wiederholungsversuche.

## Ruhezeiten und eine tägliche Zusammenfassung

Benachrichtigungen nachts zurückzuhalten oder die Benachrichtigungen eines Tages in einer Zusammenfassung zu bündeln wird derzeit über die [API](/docs/api) eingestellt. Dieser Bildschirm ändert es noch nicht.

## Nächste Schritte

- @doc(notifications.inbox, "Benachrichtigungen in der App lesen").
- @doc(reminders.create, "Eine Erinnerung einrichten"), um Ihre Kanäle auszuprobieren.
