---
id: templates.change-many
title: Sehen, wie Ihre Datensätze Vorlagen nutzen, und viele auf einmal ändern
description: Zählen Sie die Personen, Tiere oder anderen Datensätze eines Tresors nach Vorlage und Version, sehen Sie, welche Felder ausgefüllt sind, und verschieben Sie viele Datensätze in einem Zug auf eine andere Vorlage.
slug: sehen-wie-ihre-datensaetze-vorlagen-nutzen-und-viele-auf-einmal-aendern
section: vorlagen-und-anpassung
last_updated: 2026-11-25
---

# Sehen, wie Ihre Datensätze Vorlagen nutzen, und viele auf einmal ändern

Jede Person, jedes Tier und jeder andere Datensatz in einem Tresor folgt einer Vorlage, und zwar einer genauen Version davon. Mit der Zeit verteilen sich die Datensätze eines Tresors auf mehrere Vorlagen und mehrere Versionen. Die Seite **Statistik** zeigt Ihnen diese Verteilung auf einen Blick, sagt Ihnen, welche Felder tatsächlich ausgefüllt werden, und lässt Sie viele Datensätze mit einer einzigen Entscheidung auf eine andere Vorlage verschieben.

Wenn Sie Vorlagen noch nicht kennen, erklärt @doc(templates.introduction), was sie sind, und @doc(templates.versions) erklärt, warum ein Datensatz bei der Version bleibt, mit der er angelegt wurde.

## Die Statistik öffnen

Jede Liste von Datensätzen hat neben ihrer Schaltfläche zum Hinzufügen eine Schaltfläche **Statistik**: **Jemanden hinzufügen** in der Liste der Personen, **Tier hinzufügen** in der Liste der Tiere und so weiter für jede Art von Datensatz, die Sie angelegt haben. Auf einem schmalen Bildschirm wandert die Schaltfläche in das Menü oben in der Liste.

Die Seite zählt jeden Datensatz dieser Art in dem Tresor, in dem Sie sich befinden. Eine Suche, ein Filter oder eine Seite, die Sie in der Liste gewählt haben, ändert die Zahlen nicht. Die Zeile unter dem Titel, etwa **Familientresor · Nicht archiviert: Tiere**, erinnert Sie daran, was gezählt wird.

## Was die Seite zeigt

### Überblick

Die Zahlen oben:

- **Die Anzahl der Datensätze**, etwa **Tiere 18**. Archivierte Datensätze sind darin nicht enthalten.
- **Verwendete Vorlagen**: wie viele Vorlagen mindestens einer dieser Datensätze folgt.
- **Mit älteren Versionen**: wie viele Datensätze einer anderen Version ihrer Vorlage folgen als der, die sie jetzt veröffentlicht. Diese Zahl wird ausgeblendet, wenn sie null ist.
- **Archiviert**, etwa **Archivierte Tiere 2**. Archivierte Datensätze werden hier gezählt und nirgendwo sonst.

Bei Personen erscheint zusätzlich eine Zahl **Teilkontakte**. Teilkontakte zählen zur Gesamtzahl, werden gesondert angezeigt und bleiben beim Ausfüllgrad der Felder unberücksichtigt, da sie noch nicht ausgefüllt sind.

### Vorlagen

Eine Zeile je Vorlage dieser Art:

- der Name der Vorlage, markiert mit **Standard**, wenn neue Datensätze dieser Art in diesem Tresor mit ihr beginnen, und mit **Inaktiv**, wenn sie ausgeschaltet ist, aber noch von einigen Datensätzen verwendet wird;
- wie viele Datensätze ihr folgen und ihr Anteil an der Gesamtzahl, etwa **14 Tiere · 78 %**;
- die Versionen, bei denen diese Datensätze stehen, etwa **v3 · 11 Datensätze** und **v2 · 3 Datensätze**.

Wählen Sie eine Version, um die nach dieser Vorlage und dieser Version gefilterte Liste zu öffnen. Wählen Sie **14 Tiere ansehen**, um die allein nach der Vorlage gefilterte Liste zu öffnen. Die Liste zeigt die Filter oben, etwa **Vorlage: Haustier** und **Version: v2**. Entfernen Sie einen, indem Sie ihn wählen, oder wählen Sie **Filter zurücksetzen**.

Eine Vorlage, der niemand folgt, hat trotzdem ihre Zeile, mit **0**, sodass Sie sehen, dass sie zur Auswahl steht.

### Ausfüllgrad der Felder

Wählen Sie eine Vorlage und gegebenenfalls eine ihrer Versionen. Monica listet jedes Feld dieser Vorlage auf, nach Abschnitten gruppiert, mit der Anzahl der Datensätze, die es ausfüllen, etwa **Chipnummer: 5 von 11 · 45 %**.

- Die zweite Zahl zählt die Datensätze, denen das Feld angeboten wird. Ein in Version 3 hinzugefügtes Feld wird nur den Datensätzen in Version 3 angeboten, und Monica sagt darunter **Verfügbar ab v3**.
- Ein Datensatz zählt je Feld einmal, auch wenn er mehrere Werte darin enthält.
- Ein Wert, der durch einen früheren Vorlagenwechsel beiseitegelegt wurde, zählt nicht.
- Wählen Sie **Niedrigster Ausfüllgrad zuerst**, um die vernachlässigten Felder oben zu sehen, oder **Reihenfolge im Formular**, um sie so zu lesen, wie das Formular sie zeigt.

Wenn niemand der gewählten Vorlage folgt, sagt Monica **Noch kein Datensatz verwendet diese Vorlage.**

## Viele Datensätze auf eine andere Vorlage verschieben

Die Vorlage einer einzelnen Person zu ändern, wird in @doc(contacts.change-template) erklärt. Wenn viele Datensätze dieselbe Änderung brauchen, nehmen Sie sie stattdessen in der Statistik vor.

::::steps
:::step title="Die Vorlage wählen, die verlassen wird"
Öffnen Sie in der Zeile unter **Vorlagen** der Vorlage, die Ihre Datensätze verlassen, etwa **Pferd**, das Menü und wählen Sie **Vorlage ändern…**. Das Menü bietet es nur an, wenn die Zeile Datensätze hat und eine andere Vorlage sie aufnehmen kann.
:::

:::step title="Prüfen, welche Datensätze verschoben werden"
Monica zeigt den Stapel, etwa **Pferd · 4 Tiere · Familientresor**. Er umfasst jeden Datensatz dieser Vorlage in diesem Tresor, der nicht archiviert ist. Um nur die Datensätze einer Version zu nehmen, wählen Sie diese Version über der Anzahl. Wählen Sie **Diese 4 Tiere ansehen**, um sie in der Liste zu sehen.
:::

:::step title="Wählen, wohin sie kommen"
Wählen Sie unter **Verschieben nach** die Vorlage, der die Datensätze folgen sollen. Angeboten wird jede andere Vorlage, die eingeschaltet ist und eine veröffentlichte Version hat. Die Datensätze gehen in die Version, die sie jetzt veröffentlicht. Wählen Sie dann **Vorschau der Änderungen**.
:::

:::step title="Die Vorschau lesen"
Monica berechnet, was das Verschieben bewirken würde, ohne schon etwas zu ändern, wie unten beschrieben. Wählen Sie **Zurück**, um Ihre Auswahl zu ändern.
:::

:::step title="Bestätigen"
Wählen Sie **4 Tiere verschieben**. Die Zahl ist die Anzahl der Datensätze, die laut Vorschau verschoben werden können.
:::
::::

Monica zeigt dann das Ergebnis. Ein großer Stapel braucht einen Moment: Die Seite zeigt, wie weit er ist, und aktualisiert sich selbst. Sie können sie verlassen und später wiederkommen.

### Datensätze auf die neueste Version ihrer Vorlage aktualisieren

Wenn einige Datensätze einer Vorlage bei einer älteren Version stehen, bietet ihre Zeile **Auf v3 aktualisieren…** an, mit der Version, die die Vorlage jetzt veröffentlicht. Es sind dieselben drei Schritte, mit bereits festgelegtem Ziel und nur den Datensätzen in älteren Versionen. Sogar ein Tresor mit nur einer Vorlage kann es nutzen.

### Was die Vorschau Ihnen sagt

Die Vorschau benennt das Verschieben, etwa **Pferd → Haustier v3**, sagt, wie viele Datensätze verschoben werden können, und zählt:

- **Zum Verschieben bereite Datensätze**;
- **Datensätze ohne beiseitegelegte oder wiederhergestellte Feldwerte**: ihre Seite ändert einfach ihre Gestalt;
- **Datensätze mit beiseitegelegten Feldwerten**: einige ihrer Werte haben in der neuen Vorlage kein passendes Feld;
- **Datensätze mit wiederhergestellten Feldwerten**: durch eine frühere Änderung beiseitegelegte Werte kommen zurück, weil die neue Vorlage wieder ein Feld für sie hat;
- **Erinnerungen pausiert** und **Erinnerungen fortgesetzt**.

Wählen Sie **Details nach Feld**, um jedes betroffene Feld zu sehen und wie viele Datensätze es betrifft, etwa **Stallname · 2 Tiere**.

**Beiseitegelegt** heißt, dass Monica den Wert behält, ihn aber nicht mehr anzeigt, weil die Seite ihn nicht mehr abfragt. Nichts wird gelöscht. Ein beiseitegelegter Wert kommt von selbst zurück, sobald der Datensatz wieder einer Vorlage mit einem passenden Feld folgt. Bei einer Person können Sie diese Werte unter **Unbenutzte Antworten** lesen, wie @doc(contacts.change-template) erklärt.

Wenn bereits ein anderer Vorlagenwechsel einige der Datensätze verschiebt, listet die Vorschau sie auf und sagt, wie viele in diesem Stapel übrig bleiben. Diese Datensätze bleiben unberücksichtigt.

### Was beim Verschieben geschieht

Jeder Datensatz wird genau so verschoben wie ein einzelner Kontakt: Monica bewahrt zuerst seinen aktuellen Stand in seinem Versionsverlauf auf, verschiebt dann jeden Wert in das passende Feld, legt beiseite, was keinen Platz hat, und pausiert die Erinnerungen zu dem, was beiseitegelegt wurde. Sie können jeden Datensatz aus seinem Versionsverlauf zurücksetzen.

Ein Datensatz, der sich nach der Vorschau geändert hat, etwa weil ihn jemand von Hand verschoben hat, wird übersprungen, statt auf etwas verschoben zu werden, das niemand in der Vorschau gesehen hat. Ebenso ein Datensatz, der in der Zwischenzeit archiviert oder gelöscht wurde. Die anderen werden trotzdem verschoben.

### Das Ergebnis

Das Ergebnis sagt, wie viele Datensätze verschoben, übersprungen wurden oder fehlschlugen, etwa **3 Tiere verschoben · 1 übersprungen**, und nennt den Grund für jeden Datensatz, der nicht verschoben wurde, etwa **Die Vorlage dieses Tiers wurde nach der Vorschau geändert.** Die Statistik zählt nur die Datensätze, die tatsächlich verschoben wurden.

Wählen Sie **Betroffene Tiere ansehen**, um die Liste zu öffnen, die nur die durch diese Änderung verschobenen Datensätze zeigt, oder **Zurück zur Statistik**. Der Filter erscheint über der Liste, und Sie können ihn wie jeden anderen entfernen.

## Was Sie nicht tun können

- Datensätze von einem Tresor in einen anderen verschieben oder aus einer Person ein Tier machen. Ein Vorlagenwechsel lässt den Datensatz an seinem Platz und in seiner Art.
- Datensätze einzeln auswählen. Ein Stapel ist eine Vorlage oder eine ihrer Versionen in einem Tresor. Eine Art von Datensatz kann Tausende Datensätze enthalten, und die gefilterte Liste dient dazu, unter ihnen auszuwählen.
- Datensätze auf eine ältere Version einer anderen Vorlage verschieben. Ein Stapel geht immer in die Version, die die Vorlage jetzt veröffentlicht.
