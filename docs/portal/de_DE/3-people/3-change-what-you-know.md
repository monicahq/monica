---
id: contacts.edit
title: Ändern, was Sie über jemanden wissen
description: Bearbeiten Sie jeweils einen Abschnitt auf der Seite eines Kontakts, fügen Sie eine zweite Telefonnummer hinzu oder korrigieren Sie einen Namen, und erfahren Sie, wie den Tabn angeordnet sind.
slug: aendern-was-sie-ueber-jemanden-wissen
section: personen
last_updated: 2026-11-25
---

# Ändern, was Sie über jemanden wissen

Füllen Sie einen Abschnitt auf der Seite eines Kontakts aus, fügen Sie eine zweite Telefonnummer hinzu oder korrigieren Sie einen Namen.

Angenommen, Chandler Bing hat ein neues Diensttelefon, und Sie möchten es neben seinem Handy festhalten. Sie öffnen seine Seite, bearbeiten einen Abschnitt und speichern ihn.

## Wie die Seite eines Kontakts angeordnet ist

Die Seite eines Kontakts ist in Tabs unterteilt, die unter seinem Namen stehen:

- **Überblick** steht immer an erster Stelle. Es zeigt seine Chronik, seine engste Familie und seine Erinnerungen.
- Der Tabn in der Mitte stammen aus der Vorlage des Kontakts. Bei **Einfacher Kontakt**, der Vorlage, mit der Monica Sie beginnen lässt, sind es **Allgemein**, **Wege, in Kontakt zu bleiben** und **Informationen**.
- **Beziehungen** steht immer an letzter Stelle. Es listet auf, wie der Kontakt mit anderen Personen verbunden ist.

Jede Tab der Vorlage enthält Abschnitte, etwa **Kontaktdaten** oder **Adressen**, und jeder Abschnitt enthält Felder. Die Zahl neben einem Tab zählt die Einträge, die darauf stehen. @doc(concepts.model) erklärt Vorlagen und warum zwei Kontakte unterschiedliche Tabs zeigen können.

## Einen Abschnitt bearbeiten

Sie bearbeiten jeweils einen Abschnitt. Das Speichern schreibt nur diesen Abschnitt, der Rest der Seite bleibt genau so, wie er war.

::::steps
:::step title="Der Tab öffnen"
Wählen Sie auf Chandlers Seite **Wege, in Kontakt zu bleiben**.
:::

:::step title="Den Abschnitt bearbeiten"
Wählen Sie bei **Kontaktdaten** die Option **Bearbeiten**. Der Abschnitt wechselt in den Bearbeitungsmodus und zeigt in seiner Ecke **Bearbeitung**.
:::

:::step title="Die zweite Telefonnummer hinzufügen"
Wählen Sie unter **Telefone** die Option **Noch eines hinzufügen**. Wählen Sie in der Liste neben der neuen Zeile **Arbeit** und geben Sie dann die Nummer ein.

::screenshot{label="Chandler Bings Abschnitt Kontaktdaten im Bearbeitungsmodus, mit seiner E-Mail-Adresse, seiner Handynummer, jeweils einer Schaltfläche Noch eines hinzufügen darunter und Diesen Abschnitt speichern" src="1-contacts.sections.edit.webp"}
:::

:::step title="Den Abschnitt speichern"
Wählen Sie **Diesen Abschnitt speichern**.
:::
::::

Monica meldet **Gespeichert**, und **Kontaktdaten** listet jetzt beide Nummern auf. Um den Bearbeitungsmodus ohne Speichern zu verlassen, wählen Sie **Abbrechen**.

## Felder mit mehreren Werten

Manche Felder enthalten mehrere Werte, etwa **E-Mails** und **Telefone**. Jeder Wert hat eine eigene Zeile, und die meisten haben eine Bezeichnung, wofür er gedacht ist, etwa **Zuhause**, **Arbeit** oder **Mobil**.

- Wählen Sie **Noch eines hinzufügen**, um eine leere Zeile hinzuzufügen.
- Wählen Sie **Entfernen** bei einer Zeile, um sie herauszunehmen. Monica meldet **Dieser Eintrag verschwindet, wenn Sie den Abschnitt speichern**, und **Behalten** holt die Zeile zurück, wenn Sie es sich anders überlegen.

Ein Feld kann eigene Grenzen setzen, zum Beispiel eine kleinste oder größte Zahl von Zeilen. Wenn Sie eine überschreiten, sagt Monica es und speichert nichts.

## Wenn sich ein Abschnitt nicht speichern lässt

Monica behält, was Sie eingegeben haben, und nennt das Feld, das Aufmerksamkeit braucht:

- **… muss ausgefüllt werden.** Die Vorlage kennzeichnet dieses Feld als erforderlich. Füllen Sie es aus oder wählen Sie **Abbrechen**.
- **Ein anderer Eintrag in diesem Tresor enthält bereits diesen …** Das Feld muss im Tresor einmalig sein, und ein anderer Kontakt hat diesen Wert schon. Prüfen Sie, ob Sie die richtige Person bearbeiten, oder suchen Sie nach einem Duplikat.

## Den Namen ändern

Der Name gehört zu keinem Abschnitt, weil jeder Kontakt einen hat, gleich welche Vorlage er nutzt.

::::steps
:::step title="Kontakt bearbeiten öffnen"
Wählen Sie auf der Seite des Kontakts **Kontakt bearbeiten**.
:::

:::step title="Den Namen korrigieren"
Korrigieren Sie unter **Namen ändern** jeden Teil davon: **Vorname**, **Nachname**, **Spitzname** und die übrigen. **Liest sich als** bestimmt, ob der Vorname oder der Familienname zuerst kommt.

::screenshot{label="Der Bereich Namen ändern von Kontakt bearbeiten für Chandler Bing, mit ausgefülltem Vornamen, Nachnamen und Spitznamen" src="2-contacts.edit.webp"}
:::

:::step title="Den Namen speichern"
Wählen Sie **Namen speichern**.
:::
::::

Monica meldet **Gespeichert** und dann **Diese Person heißt jetzt Chandler Bing**, mit dem neuen Namen.

Die Adresse der Seite eines Kontakts wird aus seinem Namen gebildet und ändert sich daher mit dem Namen. Ein Lesezeichen auf die alte Adresse funktioniert dann nicht mehr. Öffnen Sie den Kontakt über **Personen** und setzen Sie stattdessen ein Lesezeichen auf die neue Adresse.

## Antworten auf Fragen, die nicht mehr gestellt werden

Eine Vorlage kann sich ändern. Wenn ein Feld aus der Version der Vorlage verschwindet, die ein Kontakt nutzt, wird das, was Sie darin geschrieben haben, nicht gelöscht. Monica blendet es aus und bewahrt es auf.

Um diese Antworten zu sehen, öffnen Sie das Menü neben **Kontakt bearbeiten**, wählen **Versionsverlauf** und dann **Unbenutzte Antworten**. Der Bildschirm **Antworten auf Fragen, die nicht mehr gestellt werden** listet jede ausgeblendete Antwort auf und wann sie nicht mehr verwendet wurde. Setzen Sie das Feld zurück in die Vorlage, und die Antworten erscheinen von selbst wieder auf der Seite des Kontakts. Wenn Sie jemanden auf eine andere Vorlage umstellen, werden Antworten auf dieselbe Weise beiseitegelegt, wie @doc(contacts.change-template) erklärt.

## Wenn eine neue Version der Vorlage bereit ist

Wenn die Vorlage, die ein Kontakt nutzt, eine neuere Version hat, zeigt seine Seite **Version 2 der Vorlage Einfacher Kontakt ist bereit**, mit der Nummer und dem Namen Ihrer eigenen Vorlage. Auf der Seite ändert sich nichts, bis Sie **Version 2 anwenden** wählen. Das Anwenden ändert, welche Abschnitte und Felder der Kontakt zeigt, und alles bereits Notierte bleibt erhalten.

## Jemanden zum Teilkontakt machen

Ein Teilkontakt ist für jemanden, den Sie nur über eine andere Person kennen müssen, etwa den Partner eines Kollegen oder das Kind eines Freundes. So machen Sie einen vollständigen Kontakt zum Teilkontakt:

1. Öffnen Sie die Seite der Person und wählen Sie **Kontakt bearbeiten**.
2. Wählen Sie oberhalb von **Kontakt löschen** die Option **Zum unvollständigen Kontakt machen**.
3. Lesen Sie, was sich ändert, und wählen Sie dann erneut **Zum unvollständigen Kontakt machen**.

Die Person:

- verschwindet aus den Listen **Alle** und **Favoriten** und erscheint unter **Teilkontakte**;
- zählt nicht mehr zum kostenlosen Tarif auf monicahq.com;
- verlässt die Adressbücher und den Geburtstagskalender, die Ihre Telefone synchronisieren, bis sie wieder ein vollständiger Kontakt ist;
- behält alles, was über sie geschrieben wurde, einschließlich ihrer Beziehungen, Aktivitäten und Erinnerungen, und wird weiterhin von der Suche gefunden.

Wenn niemand mit ihr verknüpft ist, sagt die Bestätigung, dass Sie sie nur noch unter **Teilkontakte** oder über die Suche finden.

Der Kontakt, der Sie selbst darstellt, ist immer ein vollständiger Kontakt, deshalb bleibt die Schaltfläche dort gesperrt. Um jemanden wieder zum vollständigen Kontakt zu machen, nutzen Sie die Leiste oben auf seiner Seite. @doc(contacts.add) erklärt Teilkontakte.

## Nächste Schritte

- @doc(contacts.photo, "Fügen Sie dem Kontakt ein Foto hinzu").
- @doc(contacts.list, "Finden Sie Personen in einem Tresor"), sobald Ihre Liste wächst.
