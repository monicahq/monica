---
id: templates.change
title: Eine Vorlage ändern
description: Fügen Sie in einem Entwurf Seiten, Abschnitte und Felder hinzu, verschieben, benennen oder entfernen Sie sie, und veröffentlichen Sie das Ergebnis dann als neue Version.
slug: eine-vorlage-aendern
section: vorlagen-und-anpassung
last_updated: 2026-11-25
---

# Eine Vorlage ändern

Fügen Sie die Seiten, Abschnitte und Felder einer Vorlage hinzu, verschieben, benennen oder entfernen Sie sie, und veröffentlichen Sie das Ergebnis dann als neue Version. Kontakte, die schon auf der Vorlage sind, behalten, was sie zeigen, bis Sie sie umstellen, wie @doc(templates.versions) erklärt.

Öffnen Sie Ihre Einstellungen, wählen Sie **Vorlagen** und dann **Offen** bei der Vorlage, oder **Entwurf fortsetzen**, wenn schon ein Entwurf in Arbeit ist.

## Einen Entwurf beginnen

Eine veröffentlichte Version lässt sich nicht ändern. Der Builder sagt **Diese Version ist veröffentlicht und lässt sich daher nicht mehr ändern**, und seine Bedienelemente sind nicht verfügbar.

::screenshot{label="Der Builder von Einfacher Kontakt, als v1 veröffentlicht, mit dem Hinweis, dass er sich nicht ändern lässt, und der Schaltfläche Eine neue Version erstellen" src="1-settings.templateBuilder.index.webp"}

Wählen Sie **Eine neue Version erstellen**. Monica meldet **Ein Entwurf wurde begonnen** und kopiert die veröffentlichte Version hinein. Die veröffentlichte Version bleibt unverändert, und jeder Kontakt darauf funktioniert wie zuvor. Eine Vorlage hat höchstens einen Entwurf: Wenn einer besteht, öffnet ihn **Entwurf fortsetzen**.

Um einen Entwurf zu verwerfen, wählen Sie **Entwurf löschen** und dann **Löschen**. Was veröffentlicht war, bleibt unverändert.

## Seiten

Eine Seite ist ein Tab auf der Seite des Kontakts.

- Wählen Sie **Seite hinzufügen** und geben Sie ihr einen Namen aus einem oder zwei Wörtern, etwa `Arbeit`.
- Wählen Sie unter **Diese Seite** die Option **Umbenennen**, **Neu ordnen**, um Tabs nach links und rechts zu verschieben, oder **Entfernen**.

Eine Seite lässt sich nur entfernen, wenn sie keinen Abschnitt enthält, und eine Vorlage behält immer mindestens eine Seite.

## Abschnitte

- **Einen Abschnitt zu Allgemein hinzufügen**, mit dem Namen des Tabs, auf dem Sie sind, fügt einen Abschnitt hinzu. Wählen Sie sein Symbol, geben Sie ihm einen Namen und wählen Sie **Hinzufügen**.
- **Umbenennen** ändert seine Überschrift in dieser Vorlage.
- **Verschieben nach** legt ihn auf eine andere Seite.
- Ziehen Sie ihn an seinem Griff, um seinen Platz auf der Seite zu ändern.
- **Entfernen** nimmt ihn aus dieser Vorlage. Der Abschnitt selbst bleibt unangetastet, und jede andere Vorlage, die ihn trägt, bleibt unverändert.

Ein Abschnitt kann von mehr als einer Vorlage getragen werden. Wenn Sie ein Feld in einem geteilten oder veröffentlichten Abschnitt ändern, gibt Monica dem Abschnitt eine neue Version, und die anderen Vorlagen bleiben genau, wie sie sind.

## Felder

- **Ein Feld hinzufügen** öffnet eine Seite, die fragt **Wie heißt es?** und **Und was für eine Art Sache ist es?** Tippen Sie eine **Beschriftung**, wählen Sie einen Typ und wählen Sie **Das Feld hinzufügen**. Ein Typ, der Auswahlmöglichkeiten bietet, fragt außerdem, aus welcher Werteliste die Auswahl stammt, wie @doc(customise.value-lists) erklärt.
- Wählen Sie ein Feld, um seine Einstellungen zu öffnen: seine **Beschriftung**, seinen **Hilfetext** und seinen **Platzhalter** und ob es **Pflichtfeld**, **Vertraulich** oder **Hervorgehoben** ist. Wählen Sie **Feld speichern**.
- Ziehen Sie ein Feld an seinem Griff, um es innerhalb seines Abschnitts zu verschieben.
- Um ein Feld zu löschen, öffnen Sie es, wählen Sie **Feld löschen** und bestätigen Sie. Es wird nur aus dem Entwurf entfernt. Die veröffentlichte Version behält es.

Der Typ eines Felds steht fest, sobald es hinzugefügt ist. Um ihn zu ändern, entfernen Sie das Feld und fügen Sie das gewünschte hinzu.

### Felder in einem wiederholten Block

Ein **Wiederholungsfeld** enthält Felder, nach denen für jeden Eintrag erneut gefragt wird, etwa nach der Person und der Rolle jeder Betreuungsperson eines Haustiers. Öffnen Sie das Wiederholungsfeld und wählen Sie **Ein Feld darin hinzufügen**. Ein Wiederholungsfeld kann nicht in einem anderen Wiederholungsfeld stehen.

### Vertrauliche und hervorgehobene Felder

- **Vertraulich** verbirgt den Wert auf dem Bildschirm, bis Sie ihn einblenden, und lässt ihn aus einem Freigabelink heraus, es sei denn, Sie schließen vertrauliche Felder ein. Das ist keine Sperre: Jeder, der in Ihrem Konto angemeldet ist, kann ihn einblenden.
- **Hervorgehoben** zeigt den Wert im Kopf der Seite des Kontakts, zusätzlich zu seinem Abschnitt.

Monica verwendet außerdem einige Felder, um Duplikate zu erkennen, etwa die Felder für E-Mail und Telefon von **Einfacher Kontakt**. Diese Einstellung lässt sich heute nicht im Builder ändern.

## Den Entwurf veröffentlichen

Wählen Sie **Diese Version veröffentlichen**. Monica meldet, dass die Version veröffentlicht ist, und sie lässt sich von da an nicht mehr ändern.

:::note
Wenn eine Vorlage mehrere Seiten hat, muss jede Seite vor dem Veröffentlichen mindestens einen Abschnitt enthalten. Entfernen Sie zuerst eine leere Seite oder fügen Sie ihr einen Abschnitt hinzu.
:::

Das Veröffentlichen ändert keinen Kontakt. Wie Sie Kontakte auf die neue Version umstellen, steht in @doc(templates.apply-new-version). Damit neue Kontakte mit ihr beginnen, wählen Sie sie als Standardvorlage in @doc(vaults.settings, "den Einstellungen des Tresors").

## Was eine Vorlage beschreibt

Wenn Sie eine Vorlage erstellen, sagt **Was sie beschreibt**, ob sie für Kontakte gilt oder für eine Art Datensatz, die Sie angelegt haben, etwa **Tiere**. Das bestimmt, wo die Vorlage angeboten wird: Eine Vorlage für Kontakte erscheint nur, wenn jemand einen Kontakt hinzufügt, und eine Vorlage für Tiere nur, wenn jemand ein Tier hinzufügt.

Diese Wahl lässt sich später nicht ändern, weil jeder mit der Vorlage erstellte Datensatz sonst Felder zeigen würde, die für etwas anderes gedacht sind. Wenn Sie die falsche gewählt haben, erstellen Sie eine andere Vorlage und löschen Sie diese, solange nichts sie verwendet.

## Eine Vorlage umbenennen oder löschen

Wählen Sie bei der Vorlage **Bearbeiten**, um **Name** und **Beschreibung** der Vorlage zu ändern. Ihr Slug, der kurze Name in ihrer Adresse, ändert sich nie, sodass alte Links weiter funktionieren.

Um eine Vorlage zu löschen, wählen Sie auf demselben Bildschirm **Vorlage löschen** und bestätigen Sie. Monica lehnt ab, solange noch ein Kontakt eine ihrer Versionen verwendet, und sagt **Die Vorlage stellt noch Datensätze dar und bleibt**. Stellen Sie diese Kontakte zuerst auf eine andere Vorlage um, einen nach dem anderen, wie @doc(contacts.change-template) erklärt, oder alle auf einmal über die Statistik der Liste, wie @doc(templates.change-many) erklärt. Der Slug einer gelöschten Vorlage bleibt belegt, sodass ein alter Link nie etwas anderes erreichen kann.

Ihre letzte Vorlage für Kontakte lässt sich nicht löschen, weil ein neuer Tresor Ihren eigenen Kontakt mit ihr beginnt. Der Bildschirm sagt das anstelle der Schaltfläche. Wenn Sie eine Vorlage löschen, mit der ein Tresor seine neuen Datensätze beginnt, wechselt dieser Tresor zu **Einfacher Kontakt**, oder, wenn Einfacher Kontakt nicht mehr da ist, zur nächsten von Monica gelieferten Vorlage und dann zu einer Ihrer eigenen.

Die Bildschirme erwähnen, eine Vorlage abzuschalten statt zu löschen. Dafür gibt es im Web noch kein Bedienelement.

## Gelieferte Vorlagen

Die Vorlagen, die Monica mitliefert, etwa **Einfacher Kontakt**, **Einfaches Tier** und **Tier**, stehen unter **Mit Monica geliefert**. Sie funktionieren so, wie sie sind, und die Liste empfiehlt, eine zu kopieren, bevor Sie sie ändern. Folgen Sie @doc(templates.build-your-own), um eine eigene Kopie zu erstellen.

## Nächste Schritte

- @doc(templates.apply-new-version, "Kontakte auf die neue Version umstellen").
- @doc(templates.import-export, "Die Vorlage als Datei teilen").
