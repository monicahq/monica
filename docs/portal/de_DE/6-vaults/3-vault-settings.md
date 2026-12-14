---
id: vaults.settings
title: Name, Farbe, Standardvorlage und Abschnitte eines Tresors ändern
description: Benennen Sie einen Tresor um, ändern Sie seine Farbe und Beschreibung, wählen Sie die Vorlage, mit der neue Kontakte darin beginnen, und wählen Sie, welche Abschnitte er zeigt.
slug: tresoreinstellungen
section: tresore
last_updated: 2026-11-25
---

# Name, Farbe, Standardvorlage und Abschnitte eines Tresors ändern

Jeder Tresor hat eigene Einstellungen: wie er heißt, seine Farbe, die Vorlage, mit der neue Kontakte darin beginnen, und welche Abschnitte er zeigt.

Diese Einstellungen stehen auf dem Tab **Allgemein**. Der Tab **Papierkorb** daneben enthält, was Sie aus dem Tresor gelöscht haben: @doc(vaults.trash) erklärt ihn.

Um sie zu öffnen, gehen Sie zum Tresor und wählen in seiner Seitenleiste **Tresoreinstellungen**.

::screenshot{label="Der Bildschirm „Tresoreinstellungen“ des Tresors Persönlich, mit „Wie dieser Tresor heißt“, „Womit ein neuer Kontakt beginnt“, „Was dieser Tresor zeigt“ und „Diesen Tresor löschen“" src="1-vaults.settings.index.webp"}

## Ihn umbenennen oder seine Farbe ändern

::::steps
:::step title="Die Angaben ändern"
Ändern Sie unter **Wie dieser Tresor heißt** **Name**, **Beschreibung** oder **Farbe**.
:::

:::step title="Speichern"
Wählen Sie unter diesem Bereich **Änderungen speichern**.
:::
::::

Monica meldet **Der Tresor ist gespeichert.** Der neue Name und die neue Farbe erscheinen sofort im Tresorwechsler und unter **Ihre Tresore**. Im Tresor selbst ändert sich nichts.

## Wählen, womit ein neuer Kontakt beginnt

Eine Vorlage bestimmt, welche Tabs, Abschnitte und Felder die Seite eines Kontakts enthält. Jeder Tresor hat eine Standardvorlage für neue Kontakte, und **Jemanden hinzufügen** nutzt sie, wenn Sie im Formular keine andere wählen. @doc(concepts.model) erklärt Vorlagen.

::::steps
:::step title="Die Vorlage wählen"
Öffnen Sie unter **Womit ein neuer Kontakt beginnt** die Liste **Standardvorlage**. Die Liste gruppiert die veröffentlichten Versionen jeder Ihrer Kontaktvorlagen und markiert die neueste mit **(neueste)**.
:::

:::step title="Speichern"
Wählen Sie unter diesem Bereich **Änderungen speichern**.
:::
::::

Monica meldet **Die Vorlage ist gespeichert.** Nur Kontakte, die Sie ab jetzt hinzufügen, beginnen damit: Kontakte, die schon im Tresor sind, behalten die Vorlage, auf der sie angelegt wurden. Um einen davon auf eine andere Version zu bringen, lesen Sie @doc(contacts.edit).

Nur veröffentlichte Versionen erscheinen in der Liste. Ein Entwurf, an dem Sie noch arbeiten, wird erst angeboten, wenn Sie ihn veröffentlichen.

Löschen Sie eine Vorlage, die ein Tresor als Standard nutzt, bleibt der Tresor ohne Standardvorlage. Das Formular für einen neuen Kontakt sagt dann **Dieser Tresor hat keine Vorlage, mit der neue Kontakte beginnen können.**, bis Sie hier einen anderen Standard wählen.

## Wählen, welche Abschnitte der Tresor zeigt

Die Seitenleiste eines Tresors hat drei Abschnitte unter **Übersicht**, **Erinnerungen** und **Tresoreinstellungen**:

| Abschnitt | Was er enthält |
| --- | --- |
| **Personen** | Die Kontakte des Tresors, die Arten von Datensätzen, die Sie selbst angelegt haben, und seine Gruppen |
| **Dinge** | Die Besitztümer des Tresors. Er erscheint erst, wenn Ihr Konto einen Besitztyp hat |
| **Wissen** | Die Notizen und Listen des Tresors |

Nutzen Sie einen davon in diesem Tresor nie, können Sie ihn ausblenden.

::::steps
:::step title="Die Schalter umlegen"
Schalten Sie unter **Was dieser Tresor zeigt** jeden Abschnitt aus, den Sie nicht nutzen. Das Wort neben jedem Schalter lautet **Angezeigt** oder **Verborgen**.
:::

:::step title="Speichern"
Wählen Sie unter diesem Bereich **Änderungen speichern**.
:::
::::

Monica meldet **Der Tresor ist gespeichert.** Die verborgenen Abschnitte verlassen die Seitenleiste dieses Tresors, und ein verborgener Abschnitt **Personen** verlässt auch die Suche: Die Personen dieses Tresors werden weder über seine Suche gefunden noch bei einer Suche in allen Tresoren. Die Seitenleisten Ihrer anderen Tresore sind nicht betroffen.

Einen Abschnitt auszublenden löscht nichts, und es ist nie ein Weg, etwas privat zu halten:

- Ein Kontakt, ein Besitztum oder eine Notiz öffnet sich weiterhin über einen Link, eine Erinnerung oder ein Lesezeichen.
- Die API und die Assistenten, die Sie verbinden, lesen und ändern weiterhin alles im Abschnitt.
- Schalten Sie ihn wieder ein und speichern Sie, kommt der Abschnitt zurück, wie er war.

## Nächste Schritte

- @doc(vaults.delete, "Einen Tresor löschen"), den Sie nicht mehr brauchen.
- @doc(contacts.add, "Eine Person hinzufügen") mit dem neuen Standard.
