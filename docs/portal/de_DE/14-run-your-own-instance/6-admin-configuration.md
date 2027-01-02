---
id: admin.configuration
title: Instanzeinstellungen im Verwaltungsbereich ändern
description: Ändern Sie eine Einstellung Ihrer Instanz im Verwaltungsbereich, setzen Sie sie auf den Wert der Bereitstellung zurück, lesen Sie die Warnungen und registrieren Sie den Telegram-Bot.
slug: instanzeinstellungen-aendern
section: eigene-instanz-betreiben
last_updated: 2026-12-20
---

# Instanzeinstellungen im Verwaltungsbereich ändern

Auf dem Bildschirm **Instanzeinstellungen** ändern Sie, wie sich Ihre Instanz verhält, ohne Terminal und ohne Neustart. Diese Seite zeigt, wie Sie eine Einstellung ändern, wie Sie sie zurücksetzen und was der Bildschirm Ihnen dabei mitteilt.

*Für Administratoren einer Instanz.*

Jede Einstellung auf diesem Bildschirm hat auch eine Umgebungsvariable. @doc(hosting.configuration) listet sie alle mit ihren Standardwerten auf. Nutzen Sie den Bildschirm, wenn Sie eine Änderung sofort wollen, und die Umgebung, wenn Sie sie zusammen mit dem Rest Ihrer Bereitstellung festhalten möchten.

## Den Bildschirm öffnen

Wählen Sie in der oberen Leiste **Verwaltungsbereich**, dann in der Seitenleiste unter **Instanz** die **Instanzeinstellungen**. Wenn Sie **Verwaltungsbereich** nicht sehen, sind Sie noch kein Administrator: siehe @doc(admin.first-administrator).

Die Einstellungen sind in Gruppen sortiert: **Diese Instanz**, **Konten**, **Anmeldung**, **Anmeldung über einen externen Anbieter**, **Erinnerungen und Benachrichtigungen**, **Dateien**, **API**, **Neuigkeiten** und **Ausgehende Dienste**. Darunter folgen der Bereich **Telegram-Bot** und, wenn etwas darin steht, **Nicht mehr verwendet**.

## Was jede Einstellung zeigt

Jede Einstellung ist eine Zeile, mit einem Satz, der sagt, was sie festlegt, und einem Feld mit dem Wert, den Ihre Instanz jetzt befolgt. Daneben stehen:

- **Umgebungsvariable**: der Name der Variablen, die den Wert liefert, solange ihn hier niemand geändert hat, etwa `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Zurücksetzen**: Diese Schaltfläche gibt es nur, wenn der Wert auf diesem Bildschirm geändert wurde. Eine Einstellung ohne sie läuft weiterhin mit dem Wert der Bereitstellung.
- Ein Satz wie „Diese Instanz wurde mit 5 bereitgestellt. Dieser Wert gilt nicht mehr.“, wenn der hier gespeicherte Wert vom Wert in der Umgebung abweicht.

## Eine Einstellung ändern

Angenommen, Anmeldelinks laufen für die Menschen auf Ihrer Instanz zu schnell ab. Standardmäßig funktioniert ein Link 5 Minuten, und Sie möchten 15.

::::steps
:::step title="Die Einstellung finden"
Suchen Sie unter **Anmeldung** den Eintrag „Wie lange ein Anmeldelink nutzbar bleibt.“
:::

:::step title="Den neuen Wert eingeben"
Ersetzen Sie den Wert durch `15` und wählen Sie dann **Speichern**. Eine Einstellung, die ein- oder ausgeschaltet ist, bietet statt eines Feldes **Ja** und **Nein** an.
:::

:::step title="Bestätigen, dass Sie es sind"
Eine Karte namens **Bestätigen Sie, dass Sie es sind** fragt nach Ihrem Passwort. Sie können auch einen Passkey verwenden, wenn Sie einen haben, oder **Bestätigungslink an mich senden** wählen, um einen Link per E-Mail zu erhalten. Sobald Sie bestätigt haben, speichert Monica die Einstellung. Eine Weile lang werden Sie nicht erneut gefragt.
:::
::::

Die Änderung gilt für jedes Konto. Sie greift ab der nächsten Seite, die jemand öffnet, und die Hintergrundarbeit übernimmt sie innerhalb von etwa einer Minute. Arbeit, die bereits lief, wird mit dem alten Wert beendet.

Monica lehnt einen Wert ab, der keinen Sinn ergibt, und sagt unter dem Feld, warum. Eine Zahl muss eine ganze Zahl von mindestens 1 sein. Die Standardseitengröße der API darf nicht über ihrer größten Seitengröße liegen, und das kostenlose Speicherlimit darf nicht über dem bezahlten liegen.

## Eine Einstellung zurücksetzen

Ein hier gespeicherter Wert hat Vorrang vor der Umgebungsvariablen, solange er gespeichert ist. Das Bearbeiten der Umgebung hat auf diese Einstellung keine Wirkung, bis Sie den gespeicherten Wert entfernen.

Um ihn zu entfernen, wählen Sie **Zurücksetzen**, dann **Zurücksetzen** und bestätigen Sie, dass Sie es sind. Die Instanz kehrt zu dem Wert zurück, den ihre Bereitstellung liefert, und die Schaltfläche **Zurücksetzen** verschwindet.

## Geheimnisse

Ein Geheimnis, etwa das Passwort Ihres Mailservers, wird nie wieder angezeigt. Das Feld bleibt leer, und der Bildschirm sagt nur „Ein Geheimnis ist hinterlegt. Es wird nie wieder angezeigt.“ oder „Es ist kein Geheimnis hinterlegt.“

Um ein Geheimnis zu ersetzen, geben Sie das neue ein, etwa `your-new-secret`, und speichern. Wenn Sie ein leeres Feld speichern, bleibt das Geheimnis unverändert. Um ein hier gespeichertes Geheimnis zu entfernen, wählen Sie **Leeren**, dann **Löschen**. Wenn die Umgebung ein Geheimnis liefert, verwendet die Instanz wieder dieses.

## Einstellungen, die Sie hier nicht ändern können

Eine Einstellung, die Sie nicht ändern können, bleibt mit der Begründung darunter auf dem Bildschirm:

- „Durch die Bereitstellung dieser Instanz festgelegt.“ Die Einstellung beschreibt die Bereitstellung selbst. Ob die Instanz selbst gehostet ist, ist die einzige Einstellung dieser Art, und nur die Umgebung entscheidet darüber.
- „Auf diesem Server nicht verfügbar, weil sein Paket nicht installiert ist.“ Die Einstellung gehört zu etwas, das ein optionales Paket braucht: Telegram, Textnachrichten oder einen der externen Anmeldeanbieter. Installieren Sie zuerst das Paket.

## Warnungen vor einer riskanten Änderung

Einige Änderungen nehmen etwas weg. Bei ihnen zeigt der erste Klick auf **Speichern** eine Warnung, und Sie wählen erneut **Speichern**, um fortzufahren.

| Änderung | Was geschieht |
| --- | --- |
| Anmeldelinks ausschalten | Bereits per E-Mail gesendete Links funktionieren nicht mehr, und wer einen besitzt, braucht eine andere Möglichkeit, sich anzumelden. |
| Die Registrierung öffnen | Jeder, der die Instanz erreicht, kann ein Konto erstellen, bis Sie sie wieder schließen. |
| Erfahrungsberichte ausschalten | Niemand kann mehr einen Erfahrungsbericht teilen oder bearbeiten. |
| Benachrichtigungen weniger Monate aufbewahren | Ältere Benachrichtigungen werden bei der nächsten Bereinigung endgültig entfernt. |
| Nicht zugeordnete Dateien weniger Tage aufbewahren | Dateien, die vor längerer Zeit gelöst wurden, können entfernt werden, und das Wiederherstellen eines Eintrags bringt sie nicht mehr zurück. |
| Das Token oder das Geheimnis des Telegram-Bots ersetzen | Telegram erreicht die Instanz nicht mehr, bis Sie den Bot erneut registrieren. |

Die Telegram-Warnung erscheint nur, solange der Bot registriert und auf dem neuesten Stand ist.

## Der Bereich Telegram-Bot

Menschen verbinden Telegram, indem sie mit einem Bot sprechen, und Telegram gibt nur weiter, was sie sagen, sobald es die Adresse Ihrer Instanz kennt. Der Bereich **Telegram-Bot** teilt Telegram diese Adresse mit.

Der Bereich zeigt, ob der Bot registriert ist und seit wann, und die **An Telegram übermittelte Adresse**. Hat sich seit der Registrierung etwas geändert (die Adresse der Instanz, das Token des Bots oder das Geheimnis), sagt es, dass die Registrierung veraltet ist, und bittet Sie, erneut zu registrieren.

:::note
Telegram braucht das Paket `laravel-notification-channels/telegram`, das das Docker-Image nicht enthält. Ohne es sind die drei Telegram-Einstellungen schreibgeschützt, und die Schaltflächen des Bereichs tun nichts.
:::

1. Speichern Sie unter **Ausgehende Dienste** das Token Ihres Bots.
2. Wählen Sie **Geheimnis erzeugen**. Monica speichert ein neues zufälliges Geheimnis, mit dem Telegram seine Aufrufe belegt. Sie sehen es nie. Wenn eine Registrierung auf dem aktuellen Geheimnis beruht, bittet eine Warnung Sie, **Geheimnis erzeugen** ein zweites Mal zu wählen.
3. Wählen Sie **Bei Telegram registrieren** und bestätigen Sie, dass Sie es sind.

Wenn **Bei Telegram registrieren** nicht verfügbar ist, sagt der Bereich, was fehlt: „Hinterlegen Sie zuerst das Bot-Token.“, „Hinterlegen Sie zuerst das Geheimnis.“ oder dass Telegram nur eine HTTPS-Adresse aufruft, die es aus dem Internet erreichen kann. Ist die Adresse des Bots leer, füllt die Registrierung sie mit dem aus, was Telegram meldet.

**Bei Telegram prüfen** ändert nichts und braucht nur das Token. Es sagt Ihnen, wohin Telegram Nachrichten jetzt sendet (an diese Instanz, woandershin oder nirgendwohin) und ob die letzte Zustellung fehlgeschlagen ist. Das Geheimnis kann es nicht bestätigen, weil Telegram nicht sagt, welches es hält.

## Nicht mehr verwendete Werte

Wenn eine neuere Version von Monica eine Einstellung streicht, bleibt ein dafür gespeicherter Wert gespeichert, und nichts liest ihn mehr. Monica behält ihn und führt ihn unter **Nicht mehr verwendet** mit seinem Namen auf, damit ein Upgrade nie stillschweigend eine Ihrer Entscheidungen entfernt.

Um den Bildschirm aufzuräumen, wählen Sie **Entfernen**, dann **Entfernen** und bestätigen Sie, dass Sie es sind. Das ändert nichts daran, wie sich die Instanz verhält.

## Was festgehalten wird

Jede Änderung, jeder zurückgesetzte Wert, jeder entfernte Wert und jede Registrierung des Bots wird im **Administratorprotokoll** festgehalten. Bei einem Geheimnis sagt das Protokoll, dass es sich geändert hat, und nie, was es enthält.

## Nächste Schritte

- @doc(hosting.configuration) für jede Einstellung und ihren Standardwert.
- @doc(admin.flags), um eine Funktion freizugeben, die noch entsteht.
- @doc(admin.overview) für den Rest des Verwaltungsbereichs.
