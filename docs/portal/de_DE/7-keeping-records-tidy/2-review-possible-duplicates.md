---
id: duplicates.review
title: Mögliche Duplikate prüfen
description: Sehen Sie, welche Kontakte Monica als möglicherweise dieselbe Person vorschlägt und warum, und markieren Sie die Paare, bei denen das nicht stimmt.
slug: moegliche-duplikate-pruefen
section: aufzeichnungen-in-ordnung-halten
last_updated: 2026-12-20
---

# Mögliche Duplikate prüfen

Monica sucht in einem Tresor nach Personen, die dieselbe Person sein könnten, und listet sie auf, damit Sie entscheiden. Monica macht nur Vorschläge: Nichts wird zusammengeführt, solange Sie es nicht wollen.

## Wie Monica sie findet

Monica schlägt ein Paar vor, wenn:

- **Die Namen sich ähneln.** Zwei Kontakte, deren Namen fast gleich lauten, etwa „Phoebe Buffay“ und „Phoebe Bufay“.
- **Sie eine Angabe teilen, die jemanden kennzeichnet.** Zwei Kontakte mit derselben E-Mail-Adresse oder derselben Telefonnummer, egal wie sie heißen.

Zu jedem Paar steht, warum es vorgeschlagen wurde, zum Beispiel **ihre Namen ähneln sich** oder **sie teilen phoebe.buffay@smellycat.example**.

Der Kontakt, der Sie selbst darstellt, wird nie vorgeschlagen.

Monica sucht im Hintergrund, zu drei Zeitpunkten: kurz nachdem Sie einen Kontakt hinzugefügt oder seinen Namen geändert haben, jede Nacht im ganzen Tresor und wann immer Sie darum bitten. Die nächtliche Suche bemerkt auch eine Vorlage, die gerade ein kennzeichnendes Feld bekommen hat. Solange ein Import in einen Tresor schreibt, wartet Monica und durchsucht diesen Tresor einmal, wenn der Import endet.

## Die Liste öffnen

::::steps
:::step title="Die Personen des Tresors öffnen"
Wählen Sie in der Seitenleiste des Tresors **Personen**.
:::

:::step title="Die Duplikate öffnen"
Öffnen Sie das Menü neben **Jemanden hinzufügen** und wählen Sie **Duplikate verwalten**. Der Bildschirm **Personen, die dieselbe Person sein könnten** listet unter **Mögliche Duplikate** jedes Paar auf.

::screenshot{label="Der Bildschirm „Personen, die dieselbe Person sein könnten“, der Joey Tribbiani und Joseph Tribbiani als mögliches Duplikat mit einer Schaltfläche „Vergleichen“ auflistet" src="1-vaults.duplicates.index.webp"}
:::
::::

Gibt es kein Paar zu prüfen, steht auf dem Bildschirm **Nichts sieht doppelt aus**.

## Jetzt noch einmal suchen

Um nicht bis zur Nacht zu warten, wählen Sie **Nach Duplikaten suchen**. Monica meldet **Es wird nach Duplikaten gesucht.** Die Suche läuft im Hintergrund. Kehren Sie also in einem Moment zum Bildschirm zurück, um zu sehen, was sie gefunden hat. Während eines Imports in den Tresor meldet Monica stattdessen **Die Suche wartet auf den Import.** und sucht von selbst, sobald der Import beendet ist.

## Über ein Paar entscheiden

Wählen Sie für jedes Paar eine von zwei Aktionen:

- **Vergleichen**, wenn es dieselbe Person sein könnte. Monica öffnet die beiden Einträge nebeneinander, bereit zum Zusammenführen. @doc(duplicates.merge) erklärt den Rest.
- **Zwei verschiedene Personen**, wenn nicht. Phoebe und ihre Zwillingsschwester Ursula haben denselben Nachnamen und dasselbe Gesicht, sind aber zwei Personen.

:::note
**Zwei verschiedene Personen** ist endgültig. Monica meldet **Dieses Paar wird nicht wieder gemeldet**, und diese beiden Personen werden einander nie wieder vorgeschlagen.
:::

## Nächste Schritte

- @doc(duplicates.merge, "Zwei Kontakte zusammenführen"), die dieselbe Person sind.
