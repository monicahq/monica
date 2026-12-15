---
id: admin.flags
title: Funktionsschalter ein- und ausschalten
description: Erfahren Sie, was ein Funktionsschalter ist, und schalten Sie einen für alle Konten oder für ein einzelnes Konto ein oder aus, im Verwaltungsbereich oder über die Kommandozeile.
slug: funktionsschalter
section: eigene-instanz-betreiben
last_updated: 2026-12-05
---

# Funktionsschalter ein- und ausschalten

Ein Funktionsschalter hält eine Funktion, die noch entsteht, außer Sicht, bis Sie ihn einschalten. Diese Seite erklärt, was Funktionsschalter sind und wie Sie einen für alle oder für ein Konto umlegen.

*Für Administratoren einer Instanz.*

## Was ein Funktionsschalter ist

Manche Teile von Monica erscheinen, bevor sie fertig sind. Jeder von ihnen steht hinter einem Funktionsschalter, und ein Funktionsschalter ist ausgeschaltet, bis ein Administrator ihn einschaltet. Sie können eine Funktion zuerst auf Ihrem eigenen Konto ausprobieren und sie dann allen geben, sobald Sie ihr vertrauen.

:::note
Auf einer neuen Instanz ist jeder Funktionsschalter außer `mcp-server` für jedes Konto aus. Die Funktionen hinter den anderen fehlen für alle auf Ihrer Instanz, bis Sie sie einschalten.
:::

Ein Funktionsschalter betrifft nur die Reife und sonst nichts. Er hängt nie von einem Tarif ab und funktioniert auf einer selbst gehosteten Instanz genauso wie überall sonst.

Funktionsschalter sind vorübergehend. Wenn eine Funktion fertig ist, gibt eine neue Version von Monica sie allen, und ihr Funktionsschalter verschwindet. Die Liste ändert sich daher von Version zu Version und kann leer sein. Zum Zeitpunkt des Schreibens enthält sie Namen wie `groups`, `carddav` und `vcard-export`. Verstehen Sie sie nur als Beispiele.

## Was Menschen sehen, wenn ein Funktionsschalter aus ist

Wer einen ausgeschalteten Funktionsschalter hat, sieht nichts von der Funktion: keinen Menüeintrag, keine Schaltfläche, keine Seite. Monica zeigt sie nicht ausgegraut an.

Das Ausschalten eines Funktionsschalters löscht nichts. Alles, was Menschen mit der Funktion erstellt haben, bleibt erhalten und kommt zurück, wenn der Funktionsschalter wieder eingeschaltet wird.

## Den Bildschirm Funktionsschalter öffnen

Wählen Sie in der oberen Leiste **Verwaltungsbereich**, dann in der Seitenleiste unter **Instanz** die **Funktionsschalter**.

Der Bildschirm listet jeden Funktionsschalter mit seinem Namen auf. Unter dem Namen sagt eine Zeile wie „Für 3 von 12 Konten ein“, bei wie vielen Konten er eingeschaltet ist. Ein Abzeichen sagt **Für alle Konten ein** oder **Für alle Konten aus**. Wenn der Bildschirm **Es ist kein Funktionsschalter deklariert** sagt, ist jede Funktion Ihrer Instanz bereits für alle verfügbar.

## Einen Funktionsschalter für alle Konten umlegen

::::steps
:::step title="Den Funktionsschalter wählen"
Wählen Sie neben dem Funktionsschalter **Für alle Konten aktivieren**.
:::

:::step title="Lesen, was er bewirkt"
Eine Karte sagt, was gleich geschieht. Wählen Sie **Aktivieren**.
:::

:::step title="Bestätigen, dass Sie es sind"
Geben Sie Ihr Passwort ein, verwenden Sie einen Passkey, wenn Sie einen haben, oder wählen Sie **Bestätigungslink an mich senden**. Eine Weile lang werden Sie nicht erneut gefragt.
:::
::::

Die Funktion erscheint für jedes Konto ab der nächsten Seite, die jemand öffnet. Später erstellte Konten haben sie ebenfalls.

Um es zurückzunehmen, wählen Sie **Für alle Konten deaktivieren**, dann **Deaktivieren**.

:::warning
Das Deaktivieren eines Funktionsschalters für alle Konten entfernt die Funktion für alle auf einmal, ab der nächsten Seite, die sie öffnen. Ihre Daten bleiben erhalten, aber sie können sie nicht erreichen, bis der Funktionsschalter wieder eingeschaltet ist.
:::

## Einen Funktionsschalter für ein Konto umlegen

Angenommen, Rachel Green hat darum gebeten, eine Funktion vor allen anderen auszuprobieren.

Öffnen Sie in der Seitenleiste **Konten** und wählen Sie ihr Konto (siehe @doc(admin.accounts)). Im Abschnitt **Funktionsschalter** zeigt jeder Funktionsschalter für dieses Konto **Ein** oder **Aus**. Wählen Sie **Einschalten** oder **Abschalten**. Die Änderung gilt sofort, und diese fragt nicht nach einem Passwort.

Der Link **Funktionsschalter für alle Konten** in diesem Abschnitt führt Sie zum Hauptbildschirm zurück.

## Die letzte Umschaltung gilt

Ein für ein Konto umgelegter Funktionsschalter gilt nur für dieses Konto, bis jemand den Funktionsschalter für alle Konten umlegt. Das Umlegen für alle Konten ersetzt jede für ein einzelnes Konto getroffene Wahl, in beide Richtungen.

Zum Beispiel schalten Sie `groups` für Rachel ein und dann für alle Konten aus. Rachel verliert ihn ebenfalls. Schalten Sie ihn für sie erneut ein, hat nur sie ihn.

## Über die Kommandozeile

Zwei Befehle leisten dasselbe von einem Terminal auf dem Server aus. Sie fragen nicht nach einem Passwort.

`monica:list-flags` zeigt jeden Funktionsschalter, ob er für alle Konten eingeschaltet ist und wie viele Konten ihn haben:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Eine echte Instanz listet mehr Funktionsschalter auf als dieses gekürzte Beispiel. Ohne jeden Funktionsschalter antwortet der Befehl `No flag is declared.`

`monica:switch-flag` nimmt den Namen des Funktionsschalters, dann `on` oder `off`, dann genau eine von zwei Optionen: `--email=` mit der Adresse der Person, deren Konto Sie meinen, oder `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

Der Befehl lehnt einen Funktionsschalter ab, der nicht existiert, eine Adresse, die niemand auf der Instanz benutzt, einen anderen Zustand als `on` oder `off` sowie einen Aufruf mit beiden Optionen oder mit keiner. Bei der Adresse spielt die Groß- und Kleinschreibung keine Rolle.

## Der Schalter des MCP-Servers

Ein Funktionsschalter ist eine Ausnahme: `mcp-server`. Er wartet nicht darauf, fertig zu werden. Er ist von Anfang an eingeschaltet und bleibt dauerhaft in der Liste. Mit ihm können Sie den MCP-Server, über den KI-Assistenten ein Konto erreichen (siehe @doc(security.assistants)), für ein Konto oder für alle zurückziehen.

Wenn er für ein Konto ausgeschaltet ist, können Assistenten dieses Konto nicht mehr erreichen, es kann kein neuer Assistent verbunden werden, und die Seiten über den MCP-Server verschwinden. Die bereits verbundenen Assistenten bleiben erhalten, und die Person liest in ihren Sicherheitseinstellungen, dass der MCP-Server vorerst nicht verfügbar ist.

## Was festgehalten wird

Jedes Umlegen wird im **Administratorprotokoll** festgehalten, mit dem Namen des Funktionsschalters und, bei einem einzelnen Konto, dem Namen der Person. Auch ein über die Kommandozeile vorgenommenes Umlegen wird dort festgehalten.

## Nächste Schritte

- @doc(admin.accounts), um ein Konto zu öffnen und seine Funktionsschalter zu sehen.
- @doc(admin.configuration) für die Einstellungen, die keine Funktionsschalter sind.
- @doc(admin.overview) für den Rest des Verwaltungsbereichs.
