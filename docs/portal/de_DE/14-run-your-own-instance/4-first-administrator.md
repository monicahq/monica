---
id: admin.first-administrator
title: Sich selbst zum Administrator machen
description: Bestimmen Sie den ersten Administrator Ihrer Instanz über die Kommandozeile und erteilen oder entziehen Sie Administratorzugriff danach im Verwaltungsbereich.
slug: sich-selbst-zum-administrator-machen
section: eigene-instanz-betreiben
last_updated: 2026-12-05
---

# Sich selbst zum Administrator machen

Eine neue Instanz hat keinen Administrator. Diese Seite zeigt Ihnen, wie Sie den ersten über die Kommandozeile bestimmen und wie Sie danach jemand anderem denselben Zugriff geben oder ihn zurücknehmen.

*Für Betreiber einer selbst gehosteten Instanz.*

## Warum Sie einen Befehl brauchen

Niemand wird durch Registrierung zum Administrator, nicht einmal die erste Person, die ein Konto erstellt. Bis Sie den folgenden Befehl ausführen, antwortet der @doc(admin.overview, "Verwaltungsbereich") allen mit „nicht gefunden“.

Der Befehl funktioniert nur bei einem Konto, das bereits existiert. Sie erstellen Ihres also zuerst, genauso wie jeder andere.

:::note
Die einzige Ausnahme ist das Beispielkonto. Das Befüllen der Datenbank auf einer Instanz, die nicht im Produktivbetrieb ist, erstellt Monica Geller und macht sie zur Administratorin.
:::

## Den ersten Administrator bestimmen

::::steps
:::step title="Ihr Konto erstellen"
Öffnen Sie Ihre Instanz in einem Browser und registrieren Sie sich. @doc(start.create-account) führt Sie dadurch.
:::

:::step title="Den Befehl ausführen"
Führen Sie auf dem Server im Ordner, in dem Monica installiert ist, den Befehl mit der Adresse aus, mit der Sie sich registriert haben:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` ist die einzige Option. Großbuchstaben in der Adresse spielen keine Rolle.
:::

:::step title="Den Verwaltungsbereich öffnen"
Laden Sie Monica in Ihrem Browser neu. In der oberen Leiste steht nun neben **Kontoeinstellungen** eine Schaltfläche **Verwaltungsbereich**. Wählen Sie sie.
:::
::::

Wenn es geklappt hat, antwortet der Befehl mit Ihrem Namen:

```
Monica Geller now administers this instance.
```

In zwei Fällen lehnt er ab und ändert in keinem etwas:

| Der Befehl antwortet | Was es bedeutet |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Kein Konto hat diese Adresse. Prüfen Sie die Schreibweise oder registrieren Sie sich zuerst. |
| `Monica Geller already administers this instance.` | Diese Person ist bereits Administrator. |

## Jemand anderem Administratorzugriff erteilen

Sobald Sie drin sind, brauchen Sie die Kommandozeile nicht mehr. Die Person muss bereits ein Konto auf Ihrer Instanz haben, denn niemand wird von außen in den Verwaltungsbereich eingeladen.

::::steps
:::step title="Die Liste der Administratoren öffnen"
Wählen Sie im Verwaltungsbereich **Administratoren**.
:::

:::step title="Die Erteilung beginnen"
Wählen Sie unter **Administrator hinzufügen** die Option **Administratorzugriff erteilen**.
:::

:::step title="Die Person benennen"
Geben Sie die Adresse ihres Kontos bei **Ihre Adresse** ein und wählen Sie dann **Erteilen**.
:::
::::

Die Person sieht die Schaltfläche **Verwaltungsbereich** ab ihrer nächsten Seite. Die Liste zeigt, wer den Zugriff erteilt hat und wann. Beim ersten Administrator steht dort „über die Konsole bestimmt“.

Bevor Sie ihn erteilen, sollten Sie wissen, was Sie geben. Ein Administrator kann jedes Konto nachsehen, deaktivieren oder löschen und ändern, wie sich die ganze Instanz verhält. Er kann nicht sehen, was in einem Tresor liegt. @doc(admin.overview) beschreibt die Grenzen.

Gehört die Adresse niemandem, antwortet das Formular: „Niemand auf dieser Instanz benutzt diese Adresse.“

## Administratorzugriff entziehen

:::warning
Der Entzug wirkt sofort. Die Person verliert jeden Bildschirm des Verwaltungsbereichs, auch einen, den sie bereits geöffnet hat.
:::

Wählen Sie auf dem Bildschirm **Administratoren** neben der Person **Entziehen** und dann **Entziehen**. Das Konto der Person und alles darin bleibt, wie es war. Sie können den Zugriff später erneut erteilen.

Zwei Regeln verhindern, dass eine Instanz ihren letzten Administrator verliert:

- Sie können Ihren eigenen Zugriff nicht entziehen. Ihre Zeile zeigt **Das sind Sie** und hat keine Schaltfläche. Ein anderer Administrator muss es tun.
- Solange nur ein Administrator aufgeführt ist, zeigt niemand eine Schaltfläche **Entziehen**, und der Bildschirm sagt: „Auf dieser Instanz gibt es einen Administrator, daher kann der Zugriff niemandem entzogen werden. Erteilen Sie ihn zuerst einer zweiten Person.“

Wenn Sie je den Zugang zum einzigen Administratorkonto verlieren, führen Sie den Befehl für ein anderes Konto erneut aus.

## Wenn ein Administrator deaktiviert wird

Ein Administrator, dessen Konto deaktiviert wurde (siehe @doc(admin.accounts)), kann sich nicht anmelden und deshalb den Verwaltungsbereich nicht erreichen. Er bleibt in der Liste **Administratoren**, markiert mit **Kann sich nicht anmelden**. Sein Zugriff bleibt erhalten, er wird nicht entzogen: Er funktioniert wieder, sobald sein Konto reaktiviert wird.

Auch Ihr eigenes Konto können Sie aus demselben Grund nicht deaktivieren.

Lesen Sie als Nächstes @doc(admin.overview), um zu sehen, was jeder Bereich bewirkt, und prüfen Sie dann @doc(admin.configuration, "die Instanzeinstellungen").
