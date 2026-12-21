---
id: customise.possession-types
title: Beschreiben, was Sie besitzen
description: Richten Sie die Arten von Dingen ein, die Sie besitzen, und die Angaben, die jede Art trägt, geteilt von jedem Tresor Ihres Kontos.
slug: beschreiben-was-sie-besitzen
section: vorlagen-und-anpassung
last_updated: 2026-12-20
---

# Beschreiben, was Sie besitzen

Ein Besitztyp ist eine Art von Ding, das Sie besitzen, etwa **Bücher**, **Autos** oder **Musikinstrumente**. Er legt fest, welche Angaben ein Ding dieser Art trägt: eine Autorin oder einen Autor, ein Kennzeichen, eine Stimmung. Typen gehören zu Ihrem Konto, sodass jeder Tresor dieselben sieht.

Öffnen Sie Ihre Einstellungen und wählen Sie unter **Besitz** die Option **Besitztypen**.

## Die Typen, mit denen Sie beginnen

Ihr Konto kommt mit 25 fertig angelegten Typen, jeweils mit passenden Feldern und einem Symbol seiner Art: **Bücher**, **Comics**, **Schallplatten**, **Münzen**, **Wein**, **Autos**, **Fahrräder**, **Haushaltsgeräte**, **Elektronik und Computer**, **Möbel**, **Schmuck**, **Musikinstrumente**, **Wohnimmobilien** und mehr. **Andere** hat gar kein Feld, für alles, was sonst nirgends passt.

Sie sind in der Sprache geschrieben, die Sie bei der Anmeldung gewählt haben. Sie gehören Ihnen wie jeder Typ, den Sie erstellen: Benennen Sie sie um, ändern Sie ihre Felder oder löschen Sie die, die Sie nicht brauchen. Ein Typ, den Sie löschen, kommt nicht zurück.

Ein Typ beschreibt eine Art von Ding. Wo die Dinge aufbewahrt werden, steht in der eigenen Liste der @doc(customise.locations, "Standorte"), und die Dinge selbst sind Ihr @doc(customise.possessions, "Besitz").

## Einen Typ hinzufügen

::::steps
:::step title="Erstellen"
Wählen Sie **Neuer Typ**. Ein Typ namens **Unbenannter Typ** öffnet sich.
:::

:::step title="Benennen"
Tippen Sie in **Name** `Büroausstattung` und verlassen Sie dann das Feld. Wählen Sie unter **Farbe** eine Farbe und unter **Symbol** ein Symbol. Ein Typ ohne Symbol zeigt eine leere Seite.
:::

:::step title="Felder hinzufügen"
Wählen Sie **Ein Feld hinzufügen**. Ein Textfeld erscheint, nennen Sie es `Seriennummer`. Wählen Sie erneut **Ein Feld hinzufügen** für `Zustand`, stellen Sie seine **Art** auf **Auswahl aus einer Liste** und fügen Sie die Auswahlmöglichkeiten `Neu`, `Gebraucht` und `Defekt` hinzu.

::screenshot{label="Der Besitztyp Elektronik und Computer, mit seinem Namen, seiner Farbe und seinem Symbol und seinen Feldgruppen mit ihren Feldern und Arten" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Jede Änderung wird gespeichert, sobald Sie ein Feld verlassen. Es gibt keine Schaltfläche, die Sie drücken müssen.

## Felder gruppieren

Wenn ein Typ viele Felder hat, fassen Sie sie unter einem Namen zusammen. Wählen Sie **Gruppe hinzufügen**, nennen Sie sie `Kauf` und fügen Sie dann mit der Plus-Schaltfläche der Gruppe `Preis` und `Geschäft` darin hinzu.

Verschieben Sie eine Gruppe oder ein Feld mit den Schaltflächen nach oben und unten. Ein Feld bewegt sich nur unter den Feldern seiner eigenen Gruppe oder unter den eigenständigen Feldern.

Wenn Sie eine Gruppe entfernen, bleiben ihre Felder erhalten. Sie werden zu eigenständigen Feldern, nach den bereits vorhandenen.

## Arten von Feldern

| Art | Enthält |
| --- | --- |
| Text | Ein paar Wörter, etwa eine Seriennummer |
| Zahl | Eine Menge, etwa eine Leistungsangabe |
| Jahr | Ein Jahr, etwa ein Jahrgang |
| Datum | Einen Tag, etwa das Ende einer Garantie |
| Ja oder Nein | Eine von zwei Antworten |
| Auswahl aus einer Liste | Eine der Auswahlmöglichkeiten, die Sie geschrieben haben |
| Bewertung von eins bis fünf | Eine Punktzahl |

## Einen Typ teilen oder sichern

Wählen Sie bei einem Typ **Als JSON exportieren**, um seine Datei zu sehen. Kopieren oder laden Sie sie herunter. Die Datei enthält den Namen, die Farbe, das Symbol, die Gruppen und die Felder, und nichts von dem, was Sie über ein Ding geschrieben haben, das Sie besitzen.

Um eine Datei zu importieren, wählen Sie in der Liste der Typen **JSON importieren**, fügen Sie die Datei ein und wählen Sie **Diese Datei prüfen**. Monica listet jedes Problem auf, das es findet, bevor etwas erstellt wird. Eine Datei, die sich importieren lässt, kommt als neuer Typ an, und die Typen, die Sie schon haben, bleiben, wie sie sind.

## Einen Typ löschen

Wählen Sie unten bei einem Typ **Diese Art löschen**. Seine Gruppen und Felder verschwinden mit ihm, ebenso jedes Besitztum dieses Typs, mit den Angaben, die er enthielt. Das lässt sich nicht rückgängig machen.
