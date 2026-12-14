---
id: import.monica-classic
title: Von Monica Classic umziehen
description: Exportieren Sie Ihre Daten aus Monica Classic als JSON-Datei, lesen Sie sie in Monica ein, wählen Sie den Tresor, in den sie kommt, und prüfen Sie, was übernommen wurde.
slug: von-monica-classic-umziehen
section: hier-beginnen
last_updated: 2026-12-11
---

# Von Monica Classic umziehen

Übernehmen Sie die Personen, die Sie in Monica Classic, der früheren Version von Monica, erfasst haben, in diese Version.

Monica Classic heißt auch Monica 4, und diesen Namen verwenden die Importbildschirme. Der Umzug besteht aus zwei Schritten: Sie exportieren Ihre Daten aus Monica Classic als eine Datei und importieren diese Datei dann hier. In Monica wird nichts geschrieben, bevor Sie gesehen haben, was die Datei enthält, und gewählt haben, wohin sie kommt. Sie können die Datei also zuerst lesen und danach entscheiden.

## Bevor Sie beginnen

- **Ein Monica-Konto.** Wenn Sie noch keines haben, folgen Sie zuerst @doc(start.create-account).
- **Zugriff auf Ihr Monica-Classic-Konto.** Sie müssen sich noch einmal dort anmelden, um den Export anzufordern.
- **Ein Tresor für die Daten oder Platz für einen neuen.** Der Import schreibt alles in einen einzigen @doc(concepts.model, "Tresor"), entweder einen, den Sie schon haben, oder einen neuen, den er anlegt. Der kostenlose Tarif begrenzt, wie viele Kontakte und Tresore ein Konto enthält, wie @doc(reference.limits) auflistet. Wenn die Datei mehr Kontakte enthält, als der Tarif erlaubt, oder ein neuer Tresor die Grenze überschreiten würde, startet Monica nicht und nennt die Grenze, die im Weg steht.

## Ihre Daten aus Monica Classic exportieren

Monica Classic bietet zwei Exporte an. Wählen Sie **Als JSON exportieren**. Der SQL-Export ist für Personen gedacht, die Monica Classic auf einem eigenen Server betreiben, und Monica kann ihn nicht lesen.

::::steps
:::step title="Den Exportbildschirm öffnen"
Melden Sie sich bei Monica Classic an, öffnen Sie **Einstellungen** und wählen Sie dann **Daten exportieren**.
:::

:::step title="Den JSON-Export anfordern"
Wählen Sie unter **Als JSON exportieren** die Option **Als JSON exportieren**. Monica Classic meldet **Ihr Export wurde übermittelt**, und der Export erscheint unter **Letzte Exporte** als **Eingereicht**.

::screenshot{label="Der Bildschirm Daten exportieren von Monica Classic, mit den Schaltflächen Als SQL exportieren und Als JSON exportieren und einem JSON-Export, der unter Letzte Exporte als Eingereicht aufgeführt ist" src="1-classic.settings.export.webp"}
:::

:::step title="Auf die E-Mail warten"
Die Vorbereitung der Datei dauert einige Minuten. Monica Classic sendet Ihnen eine E-Mail, wenn sie bereit ist.

::screenshot{label="Die E-Mail von Monica Classic, die meldet, dass der Datenexport zum Herunterladen bereit ist, mit einer Schaltfläche Export herunterladen" src="2-classic.email--export-ready.webp"}
:::

:::step title="Die Datei herunterladen"
Wählen Sie **Export herunterladen** in der E-Mail oder **Herunterladen** neben dem Export auf dem Bildschirm **Daten exportieren**. Sie erhalten eine Datei, die auf `.json` endet. Bewahren Sie sie an einem Ort auf, an dem Sie sie wiederfinden.
:::
::::

:::warning
Die Datei ist nicht verschlüsselt. Sie enthält alles aus Ihrem Monica-Classic-Konto, daher kann jede Person, die sie in die Hände bekommt, alles lesen. Löschen Sie sie, sobald der Import abgeschlossen ist.
:::

## Die Datei in Monica lesen

Monica liest zuerst die ganze Datei und sagt Ihnen, was sie enthält. Dieser Schritt schreibt nichts.

::::steps
:::step title="Importieren öffnen"
Öffnen Sie in Monica Ihre Einstellungen und wählen Sie **Importieren**.
:::

:::step title="Die Datei wählen"
Wählen Sie die heruntergeladene `.json`-Datei bei **Die zu importierende Datei** und dann **Diese Datei lesen**. Monica fragt zuerst nach Ihrem Passwort oder Ihrem Passkey, weil die Datei ein ganzes Konto enthält. Die Datei darf bis zu 512 MB groß sein.
:::

:::step title="Prüfen, was die Datei enthält"
Der Bildschirm **Import aus Monica 4** öffnet sich. Unter **Was die Datei enthält** zählt Monica jede Art von Inhalt in der Datei: Kontakte, Erinnerungen, Notizen, Aktivitäten, Beziehungen und so weiter. Wo etwas nicht übernommen wird, steht das neben der Zahl.

::screenshot{label="Der Bildschirm Import aus Monica 4, der meldet, dass die Datei gelesen ist, mit Was die Datei enthält und der Anzahl von Kontakten, Erinnerungen, Anrufen, Aktivitäten, Adressen, Notizen und weiteren Arten" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Wenn Monica die Datei nicht lesen kann, sagt es, warum, und es wird nichts geschrieben. Der häufigste Grund ist eine Datei, die kein JSON-Export von Monica Classic ist, etwa der SQL-Export. Exportieren Sie erneut als JSON und laden Sie die neue Datei hoch.

## Warum manches nicht übernommen wird

Unter **Warum manches nicht übernommen wird** nennt Monica den Grund und die Anzahl der Dinge, die er betrifft. Die zwei, die Sie am häufigsten sehen, sind diese:

- **Dieselbe Beziehung, von der anderen Seite gesehen, wurde einmal übernommen.** Monica Classic hat jede Beziehung zweimal erfasst, einmal von jeder Person aus. Ross ist Emmas Elternteil, und Emma ist Ross’ Kind: Monica erfasst das einmal, und es erscheint auf beiden Seiten.
- **Nichts dieser Art wird in einem Tresor aufbewahrt.** Manches gehörte zum Monica-Classic-Konto statt zu den Personen darin, etwa seine anderen Nutzer, sein Änderungsverlauf und seine Erinnerungsregeln. Monica hat dafür in einem Tresor keinen Platz.

Lesen Sie diese Liste, bevor Sie beginnen. Wenn etwas aufgeführt ist, das Ihnen wichtig ist, können Sie die Datei trotzdem behalten und später entscheiden.

## Wählen, wohin sie kommt

::::steps
:::step title="Einen Tresor wählen"
Lassen Sie unter **Wohin die Datei kommt** bei **Tresor** die Option **Ein neuer Tresor** stehen, um alles in einen eigenen Tresor zu legen, und geben Sie ihm bei **Name des neuen Tresors** einen Namen. Oder wählen Sie einen Tresor, den Sie schon haben, um die Personen dort hinzuzufügen.

::screenshot{label="Der Bereich Wohin die Datei kommt, mit gewähltem Ein neuer Tresor, dem Namen Monica 4 für den neuen Tresor, Ich bin keiner davon gewählt unter Welcher dieser Kontakte Sie sind, dem verbleibenden Speicher und der Schaltfläche Import starten" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Sagen, welcher Kontakt Sie sind"
Wählen Sie bei **Welcher dieser Kontakte Sie sind** den Kontakt, der Sie in Monica Classic darstellt, falls es einen gibt. Dieser Kontakt gesellt sich im Tresor zu Ihnen, und nichts, was Sie bereits über sich festgehalten haben, wird überschrieben. Wählen Sie andernfalls **Ich bin keiner davon**.
:::

:::step title="Den Import starten"
Wählen Sie **Import starten**. Monica zeigt den Fortschritt und schreibt die Datei in den Tresor. Sie können den Bildschirm verlassen: Monica sendet Ihnen eine E-Mail, wenn es fertig ist.
:::
::::

Wenn Ihr Tarif einen weiteren Tresor erlaubt, ist ein neuer beim ersten Mal die sicherere Wahl. Alles aus Monica Classic bleibt beisammen, und wenn das Ergebnis nicht Ihren Wünschen entspricht, können Sie diesen Tresor löschen, ohne etwas anderes anzutasten, wie @doc(vaults.delete) erklärt.

Wenn Sie nicht weitermachen möchten, wählen Sie unten auf dem Bildschirm **Diesen Import verwerfen**. Die hochgeladene Datei wird gelöscht, und in keinen Tresor wurde etwas geschrieben. Eine Datei, die Sie weder starten noch verwerfen, wird nach sieben Tagen verworfen.

:::note
Wenn Sie dieselbe Datei zweimal importieren, warnt Monica Sie, dass sie schon einmal importiert wurde. Ein erneuter Import fügt alles, was sie enthält, ein zweites Mal hinzu.
:::

## Prüfen, was übernommen wurde

Wenn der Import abgeschlossen ist, meldet der Bildschirm **Der Import ist abgeschlossen** und zeigt **Was übernommen wurde**, Art für Art, mit dem, was übernommen wurde, und dem, was ausgelassen wurde.

::screenshot{label="Der abgeschlossene Bildschirm Import aus Monica 4, mit der Tabelle Was übernommen wurde, die für jede Art zeigt, wie viele übernommen und wie viele ausgelassen wurden" src="5-settings.accountImports.show--finished.webp"}

Unter **Was ausgelassen wurde und warum** führt Monica auf, was nicht übernommen wurde, jeweils mit seinem Grund. Eine Erinnerung für ein einzelnes Datum, das schon vorbei ist, wird zum Beispiel ausgelassen, ebenso Fotos und Dokumente, wenn dieses Monica keine Dateien aufbewahrt.

Wählen Sie **Tresor öffnen**, um Ihre Personen zu sehen. Den Import finden Sie jederzeit wieder unter **Frühere Importe** auf dem Bildschirm **Importieren**.

Wenn Sie einen Import, der gerade läuft, mit **Import anhalten** stoppen, entfernt Monica alles, was es bis dahin geschrieben hat, und Ihr Konto ist wieder so wie vor dem Start.

## Wie es weitergeht

- Sehen Sie sich Ihre Personen im Tresor an, wie @doc(contacts.list) zeigt.
- Wenn dieselbe Person schon in Monica war, findet @doc(duplicates.review) sie für Sie.
- Lesen Sie @doc(concepts.model), um zu sehen, wie die Personen, die Sie übernommen haben, geordnet sind.
