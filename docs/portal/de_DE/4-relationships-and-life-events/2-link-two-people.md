---
id: relationships.add
title: Zwei Personen verknüpfen
description: Halten Sie fest, wie zwei Personen zusammenhängen, damit jede Seite die andere zeigt, auch wenn Sie den Namen der anderen Person noch nicht kennen.
slug: zwei-personen-verknuepfen
section: beziehungen-und-aktivitaeten
last_updated: 2026-12-20
---

# Zwei Personen verknüpfen

Halten Sie fest, wie zwei Personen zusammenhängen, damit die Seite jeder Person die andere zeigt.

Sie möchten zum Beispiel notieren, dass Ross ein Elternteil von Emma ist. Sie fügen die Beziehung einmal hinzu, von einer der beiden Seiten aus, und Monica zeigt sie auf beiden: Ross erscheint bei Emma als **Elternteil**, und Emma bei Ross als **Kind**.

## Bevor Sie beginnen

Mindestens eine der beiden Personen muss in Monica sein. Die andere kann schon da sein, oder Sie legen sie direkt im Formular der Beziehung an. @doc(contacts.add) erklärt, wie Sie jemanden hinzufügen.

## Eine Beziehung hinzufügen

::::steps
:::step title="Das Formular öffnen"
Wählen Sie auf Ross’ Seite den Tab **Beziehungen** und dann **Beziehung hinzufügen**. Auf dem Tab **Überblick** öffnet **Hinzufügen** unter **Engste Familie** dasselbe Formular.
:::

:::step title="Den Typ wählen"
Wählen Sie unter **Beziehungsart** den Typ **Elternteil ↔ Kind**. Die Typen sind nach Kategorie gruppiert, etwa Familie, Liebesbeziehung und Freundschaft.
:::

:::step title="Prüfen, wer welche Rolle hat"
Das Formular setzt Ross in die erste Rolle, **Elternteil**, und fragt, wer die zweite Rolle hat, **Kind**. Ist es umgekehrt, wählen Sie **Die beiden Rollen tauschen**. Typen, die von beiden Seiten gleich klingen, wie **Geschwister** oder **Befreundete Person**, haben nichts zu tauschen.

::screenshot{label="Das Formular „Beziehung hinzufügen“ für Ross Geller, mit gewähltem Typ Elternteil ↔ Kind, Ross als Elternteil, „Die beiden Rollen tauschen“ und drei Möglichkeiten, die andere Person anzugeben" src="1-contacts.relationships.new.webp"}
:::

:::step title="Angeben, wer die andere Person ist"
Wählen Sie eine der drei Möglichkeiten unten und füllen Sie aus, was sie verlangt.
:::

:::step title="Die Beziehung hinzufügen"
Lesen Sie den Satz, den Monica unter dem Formular zeigt, etwa **Ross Geller ist Elternteil von Emma Geller Green**, und wählen Sie dann **Beziehung hinzufügen**.
:::
::::

Monica meldet **Die Beziehung ist festgehalten** und zeigt sie auf dem Tab **Beziehungen**. Sie müssen sie nicht noch einmal von Emmas Seite aus hinzufügen: Eine Beziehung wird auf beiden Seiten zugleich gelesen.

## Drei Möglichkeiten, die andere Person anzugeben

- **Jemanden wählen, der schon notiert ist.** Suchen Sie im Tresor nach dem Namen und wählen Sie die Person aus. Nutzen Sie das immer, wenn die andere Person schon in Monica ist.
- **Ich kenne den Namen.** Geben Sie einen Vornamen ein, und einen Nachnamen, wenn Sie ihn kennen. Monica legt die Person für Sie an.
- **Ich kenne den Namen nicht.** Monica hält nur die Rolle fest, etwa „ein Elternteil ohne Namen“. Nutzen Sie das, wenn Sie wissen, dass es jemanden gibt, aber nicht wer es ist, zum Beispiel bei Chandlers Großmutter.

Bei den letzten beiden Möglichkeiten bietet das Formular zusätzlich **Einen Kontakt für diese Person anlegen** an:

- Ist es angehakt, gehört die neue Person wie alle anderen zu Ihrer Liste der Personen.
- Bleibt es aus, wird die neue Person ein Teilkontakt. Sie hat eine eigene Seite, bleibt aber außerhalb Ihrer Liste der Personen und außerhalb der Zählung des kostenlosen Tarifs auf monicahq.com. @doc(contacts.add) erklärt Teilkontakte.

## Familienbeziehungen und der Stammbaum

Eltern, Kinder und Partner erscheinen auch außerhalb des Tabs **Beziehungen**. Der Tab **Überblick** zeigt die **Engste Familie** mit den Eltern, den Kindern und dem aktuellen Partner, und der Tab **Beziehungen** zeichnet einen **Stammbaum** mit Eltern, Partnern und Kindern. Freunde, Kollegen und andere Beziehungen erscheinen nur in der Liste.

## Wenn das Formular Sie nicht weiterlässt

- **Es gibt keine Beziehungsart zur Auswahl.** Ihr Konto hat keine Beziehungsarten. Fügen Sie zuerst in Ihren Kontoeinstellungen eine hinzu.
- **Beide Personen müssen im selben Tresor sein.** Eine Beziehung verknüpft zwei Personen eines Tresors. Monica kann keine Personen über Tresore hinweg verknüpfen.
- **Niemand kann eine Beziehung zu sich selbst haben.** Sie haben die Person gewählt, auf deren Seite Sie gerade sind.
- **Diese beiden Personen sind auf diese Weise bereits verknüpft.** Die beiden Personen haben schon eine aktuelle Beziehung dieses Typs, vielleicht von der Seite der anderen Person aus hinzugefügt. Öffnen Sie sie auf dem Tab **Beziehungen**, um sie zu ändern. Eine beendete Beziehung zählt nicht, Sie können zwei Personen also nach einer Pause erneut verknüpfen.

## Über die API oder einen Assistenten

Alles auf diesem Bildschirm lässt sich auch über die [API-Referenz](/docs/api) erledigen und durch einen Assistenten, der so verbunden ist, wie die [MCP-Anleitung](/docs/mcp) es erklärt. Bitten Sie ihn, Kevins Ehefrau hinzuzufügen oder ein Kind, dessen Namen Sie nicht kennen, und er legt sie als Teilkontakte an, es sei denn, Sie verlangen einen eigenen Kontakt für sie.

## Nächste Schritte

- @doc(relationships.edit, "Festhalten, wann eine Beziehung endete") oder ihren Typ ändern.
- @doc(life-events.record, "Festhalten, was passiert ist") für beide Personen.
