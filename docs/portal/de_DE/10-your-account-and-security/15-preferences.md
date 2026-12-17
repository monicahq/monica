---
id: account.preferences
title: Ihre Sprache, Formate und Zeitzone wählen
description: Legen Sie die Sprache, die Zeit- und Datumsformate, die Trennzeichen für Zahlen, die Zeitzone und die Tresorliste fest, die Monica auf jedem Gerät für Sie verwendet.
slug: einstellungen
section: ihr-konto-und-die-sicherheit
last_updated: 2026-12-17
---

# Ihre Sprache, Formate und Zeitzone wählen

Öffnen Sie Ihre Einstellungen und wählen Sie **Einstellungen**. Jede Option wird gespeichert, sobald Sie sie wählen, und folgt Ihnen auf jedes Gerät, auf dem Sie sich anmelden.

::screenshot{label="Der Bildschirm Einstellungen mit Sprache, Zeitformat, Datumsformat, Zahlenformat, Links und der Auswahl der Zeitzone" src="1-settings.preferences.index.webp"}

## Sprache und Formate

- **Sprache** ist die Sprache, in der Monica angezeigt wird. Monica spricht 31 Sprachen. Auch die Namen Ihrer Kontakte werden so sortiert, wie diese Sprache sortiert.
- **Zeitformat** ist **24-Stunden**, wie in 14:00, oder **12-Stunden**, wie in 2:00 PM.
- **Datumsformat** bestimmt die Reihenfolge von Tag, Monat und Jahr. Die Liste zeigt jede Wahl als Beispieldatum, etwa 21.09.2026. Die erste folgt der üblichen Reihenfolge Ihrer Sprache.
- **Zahlenformat** bestimmt die Trennzeichen in einer Zahl. Die Liste zeigt jede Wahl als Beispiel, etwa 1.234,56. Die erste folgt Ihrer Sprache.
- **Links** bestimmt, womit die Adresse eines Tresors oder einer Person geschrieben wird: **Lesbare Namen**, etwa `/vaults/personal/contacts/rachel-green`, oder **Kennungen**, eine Folge aus Buchstaben und Ziffern, die sich nie mit einem Namen ändert. Adressen, die Sie bereits gespeichert haben, funktionieren in beiden Fällen weiter.

Die Zeile am Ende des Abschnitts zeigt die Uhrzeit und das Datum so, wie Monica sie schreiben wird.

## Gravatar

Gravatar, unter gravatar.com, ist ein kostenloser Dienst, bei dem Menschen ihrer E-Mail-Adresse ein Bild zuordnen. Viele Websites nutzen ihn, um neben einem Namen ein Gesicht zu zeigen. Wenn Rachel Green einen Gravatar für `rachel@friends.example` hat, kann jede Website, die diese Adresse kennt, ihr Bild zeigen.

Schalten Sie **Gravatar für Kontakte ohne Foto verwenden** ein, damit Monica dasselbe tut. Eine Person, der Sie kein Foto gegeben haben, erscheint dann mit dem Bild, das sie auf Gravatar gewählt hat, statt mit ihren Initialen, überall dort, wo Monica sie zeigt: in Listen, auf ihrer Seite, in der Suche und in der Übersicht. Monica probiert ihre E-Mail-Adressen in der Reihenfolge, in der ihre Seite sie zeigt, und nimmt die erste, zu der es ein Bild gibt. Eine Person ohne Gravatar behält ihre Initialen.

Die Einstellung ist aus, bis Sie sie einschalten. Ein Foto, das Sie hochladen, hat immer Vorrang, daher ersetzt das Einschalten nie ein Bild, das Sie gewählt haben.

### Was Gravatar erfährt

Monica fragt Gravatar in Ihrem Namen ab, von seinem eigenen Server aus, nie von Ihrem Browser aus. Gravatar erhält eine unkenntlich gemachte Form der E-Mail-Adresse, die es nicht in die Adresse zurückverwandeln kann. Es erhält nie die Adresse selbst, den Namen der Person, Ihren Namen oder Ihre IP-Adresse, und es erfährt nie, dass die Anfrage von Ihnen kam.

Monica behält das erhaltene Bild bis zu einer Woche, sodass Gravatar nur selten gefragt wird. Das Bild wird nur angezeigt: Es wird nicht als Foto der Person gespeichert, und es ist weder Teil eines Exports noch dessen, was Ihr Telefon synchronisiert.

:::note
Eine E-Mail-Adresse, die als vertraulich markiert ist, wird nie an Gravatar gesendet.
:::

## Zeitzone

Suchen Sie nach der Stadt, in der Sie sind, oder ihrem Land und wählen Sie sie aus der Liste. Sie können auch auf die Karte klicken oder **Mein Gerät verwenden** wählen, um die Zeitzone zu übernehmen, die Ihr Browser meldet.

Ihre Zeitzone bestimmt, wie Datum und Uhrzeit für Sie geschrieben werden. Sie verschiebt nicht die Erinnerungen, die Sie bereits festgelegt haben: Jede behält die Zeitzone, mit der sie erstellt wurde, wie @doc(reminders.how-they-work) erklärt.

## Die Tresorliste

Wenn Sie sich anmelden, zeigt Monica **Ihre Tresore**, mit einer Karte für jeden Ihrer Tresore. Wenn Sie alles in einem Tresor aufbewahren, enthält diese Liste eine einzige Karte, die Sie jedes Mal öffnen.

Schalten Sie unter **Tresore** die Option **Tresorliste anzeigen** aus, um sie zu überspringen. Die Anmeldung, ein Klick auf das Logo und das Verlassen der Einstellungen führen Sie dann direkt zu Ihrem Standardtresor. Um einen anderen Tresor zu öffnen, verwenden Sie die Tresorauswahl oben auf dem Bildschirm, die auch **Neuer Tresor** anbietet.

Solange die Liste ausgeschaltet ist, kann Ihr Standardtresor nicht gelöscht werden, da Monica Sie dorthin führt. Seine Schaltfläche **Diesen Tresor löschen** ist ausgegraut und nennt den Grund. Um ihn zu löschen, schalten Sie zuerst **Tresorliste anzeigen** wieder ein. Ihre anderen Tresore können weiterhin gelöscht werden. @doc(vaults.delete) erklärt, was das Löschen eines Tresors entfernt.

Wenn Sie gar keinen Tresor haben, zeigt Monica trotzdem **Ihre Tresore**, damit Sie Ihren ersten anlegen können.

## Die Sprache auf dem Anmeldebildschirm

Die Sprache, die Sie auf dem Anmeldebildschirm wählen, gilt für diesen Bildschirm und den Rest dieses Besuchs und hat Vorrang vor der hier gespeicherten. Um sie dauerhaft zu ändern, ändern Sie sie hier.
