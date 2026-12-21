---
id: templates.import-export
title: Eine Vorlage als Datei teilen
description: Exportieren Sie eine Vorlage oder einen einzelnen Abschnitt als Datei und importieren Sie sie in ein anderes Konto oder eine andere Instanz.
slug: eine-vorlage-als-datei-teilen
section: vorlagen-und-anpassung
last_updated: 2026-12-20
---

# Eine Vorlage als Datei teilen

Exportieren Sie eine Vorlage oder einen einzelnen Abschnitt als Datei und importieren Sie sie in ein anderes Konto, auf monicahq.com oder auf einer anderen Instanz. So bringen Sie eine selbst gebaute Vorlage in ein neues Konto, geben sie einer Person weiter oder bewahren eine Kopie einer Struktur auf, deren Ausarbeitung Sie einige Zeit gekostet hat.

## Was eine Datei enthält

Eine Datei enthält nur die Struktur: jede Seite, jeden Abschnitt und jedes Feld in der Reihenfolge, die Sie festgelegt haben, und die Wertelisten, aus denen die Felder wählen. Sie enthält nie Kontakte, Notizen, Erinnerungen, Dateien oder Fotos. Ein Feld namens **Spitzname** wird exportiert, die Spitznamen, die Sie darin geschrieben haben, nicht.

:::note
Beschriftungen wandern mit. Wenn Sie ein Feld nach jemandem benannt haben, benennen Sie es um, bevor Sie die Datei weitergeben.
:::

## Eine Vorlage exportieren

Nur eine Vorlage mit einer veröffentlichten Version lässt sich exportieren.

::::steps
:::step title="Den Bildschirm zum Teilen öffnen"
Öffnen Sie die Vorlage in Ihren Einstellungen, öffnen Sie das Menü von **Eine neue Version erstellen** und wählen Sie **Auf dem Marktplatz teilen**, was **Die Vorlage exportieren** heißt, wenn der Marktplatz auf Ihrem Konto nicht geöffnet ist. Der Bildschirm **Friends teilen**, mit dem Namen Ihrer Vorlage, bietet zwei Wege zum Teilen an.
:::

:::step title="Die Datei öffnen"
Wählen Sie in **Eine Datei exportieren** die Option **Ansehen, was darin steht**, um die Datei zuerst zu lesen, oder **Die Vorlage exportieren**, um direkt dorthin zu gehen.

::screenshot{label="Der Bildschirm Teilen von Einfacher Kontakt, mit Eine Datei exportieren, Auf dem Marktplatz veröffentlichen und Was in beiden Fällen nie hinausgeht" src="1-settings.templateShare.index.webp"}
:::

:::step title="Aufbewahren"
Wählen Sie **Die Datei herunterladen**, um sie zu speichern, oder **In die Zwischenablage kopieren**.
:::
::::

Die Datei ist eine JSON-Datei, benannt nach der Vorlage und ihrer Version, etwa `friends-v1.json`.

## Einen Abschnitt exportieren

Ein veröffentlichter Abschnitt kann allein wandern, um in eine Vorlage eingefügt zu werden, die jemand schon hat. Wählen Sie beim Abschnitt im Builder **Diesen Abschnitt teilen** und exportieren Sie ihn dann auf dieselbe Weise.

## Eine Vorlage importieren

::::steps
:::step title="Den Bildschirm zum Importieren öffnen"
Wählen Sie in **Vorlagen** die Option **Eine Datei importieren**.
:::

:::step title="Die Datei einfügen"
Öffnen Sie die `.json`-Datei in einem Texteditor, kopieren Sie den gesamten Inhalt und fügen Sie ihn in **Die Datei** ein, einschließlich der äußeren geschweiften Klammern.

::screenshot{label="Der Bildschirm Eine Vorlage importieren, mit dem Feld zum Einfügen der Datei und der Schaltfläche Diese Datei prüfen" src="2-settings.templateImport.new.webp"}
:::

:::step title="Prüfen"
Wählen Sie **Diese Datei prüfen**. Monica liest sie, ohne etwas zu importieren, und sagt entweder **Diese Datei kann importiert werden**, mit dem Namen, den sie annehmen wird, ihrer Struktur und den Wertelisten, die sie mitbringt, oder **Diese Datei kann nicht importiert werden**, mit dem Grund.
:::

:::step title="Importieren"
Wählen Sie **Als Entwurf importieren**.
:::
::::

Monica meldet **Die Vorlage ist importiert**. Sie kommt als Entwurf an, und keinem Kontakt wird etwas angeboten, bis Sie sie veröffentlichen, wie @doc(templates.change) zeigt. Das Importieren verändert nie einen Kontakt, den Sie schon haben.

## Wenn die Datei auf Vorhandenes trifft

- **Der Name** bleibt, wie er ist, auch wenn Sie schon eine Vorlage mit diesem Namen haben. Der Slug bekommt eine Nummer angehängt, wenn er vergeben ist, etwa `friends-2`.
- **Eine Werteliste**, die Sie schon unter demselben Schlüssel haben, wird wiederverwendet, statt doppelt angelegt zu werden.
- **Eine Profilart**, die Sie schon haben, wird wiederverwendet. Eine fehlende wird angelegt.
- **Abschnitte** werden immer neu angelegt.

## Einen Abschnitt importieren

Ein Abschnitt wird in die Seite eines Entwurfs importiert. Öffnen Sie den Entwurf im Builder, gehen Sie zu der Seite, auf die er gehört, und wählen Sie **Einen Abschnitt importieren**. Der Rest funktioniert wie bei einer Vorlage: einfügen, prüfen, dann **Auf diese Seite legen**. Er landet am Ende der Seite.

## Nächste Schritte

- Lesen Sie @doc(marketplace.overview) über das Teilen mit allen.
