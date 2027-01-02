---
id: templates.apply-new-version
title: Einen Kontakt auf eine neue Vorlagenversion umstellen
description: Stellen Sie einen Kontakt auf eine neuere Vorlagenversion um, wenn seine Seite die neuen Abschnitte und Felder zeigen soll.
slug: einen-kontakt-auf-eine-neue-vorlagenversion-umstellen
section: vorlagen-und-anpassung
last_updated: 2026-12-20
---

# Einen Kontakt auf eine neue Vorlagenversion umstellen

Wenn eine Vorlage eine neuere Version hat, bleiben die Kontakte, die schon darauf sind, wo sie sind, bis Sie sie umstellen. Stellen Sie einen Kontakt um, wenn seine Seite die neuen Abschnitte und Felder zeigen soll, und lassen Sie ihn, wo er ist, wenn nicht. @doc(templates.versions) erklärt, warum.

## Die neue Version anwenden

Wenn eine neuere Version der Vorlage eines Kontakts veröffentlicht ist, sagt seine Seite **Version 2 der Vorlage Friends ist bereit**, mit der Nummer und dem Namen Ihrer Vorlage und dem Hinweis, der beim Veröffentlichen geschrieben wurde.

::::steps
:::step title="Den Hinweis lesen"
Öffnen Sie die Seite des Kontakts. Der Hinweis erklärt, dass sich nichts ändert, bis Sie die neue Version anwenden, und dass alles bereits Aufgeschriebene bleibt.

::screenshot{label="Die Seite von Rachel Green mit einem Hinweis, dass Version 2 der Vorlage Einfacher Kontakt bereit ist, und einer Schaltfläche Version 2 anwenden" src="1-contacts.show.webp"}
:::

:::step title="Anwenden"
Wählen Sie **Version 2 anwenden**.
:::
::::

Monica meldet **Rachel Green ist jetzt auf Version 2** und dass nichts von dem Aufgeschriebenen angetastet wurde. Die Seite zeigt nun die Abschnitte und Felder von Version 2.

Um einen Kontakt auf seiner Version zu lassen, tun Sie nichts. Der Hinweis bleibt, bis Sie die neue Version anwenden.

Jeder Kontakt wird einzeln von seiner Seite aus umgestellt. Um alle Kontakte, die noch auf einer älteren Version sind, auf einmal umzustellen, verwenden Sie **Auf v2 aktualisieren…** in der Statistik der Liste, wie @doc(templates.change-many) erklärt.

## Was mit dem geschieht, was Sie geschrieben haben

- **Vor dem Umstellen** macht Monica eine Momentaufnahme des Kontakts, sodass Sie zurückgehen können.
- **Antworten auf Felder, die Version 2 noch hat,** bleiben genau dort, wo sie sind.
- **Antworten auf Felder, die Version 2 nicht mehr hat,** werden beiseitegelegt, nicht gelöscht. Sie warten unter **Antworten auf Fragen, die nicht mehr gestellt werden** und kommen von selbst zurück, wenn eine spätere Version das Feld wieder hat. Erinnerungen, die aus einem solchen Datum entstanden sind, hören auf und beginnen wieder, wenn das Feld zurückkommt.

## Zu einer früheren Version zurückgehen

::::steps
:::step title="Den Versionsverlauf des Kontakts öffnen"
Öffnen Sie auf der Seite des Kontakts das Menü neben **Kontakt bearbeiten** und wählen Sie **Versionsverlauf**. Er listet jede Version auf, die der Kontakt verwendet hat, kennzeichnet die verwendete als **Aktuell** und sagt, wie lange jede in Gebrauch war.
:::

:::step title="Zurücksetzen"
Wählen Sie bei der früheren Version **Zurücksetzen**. Monica fragt **Auf Version 1 zurücksetzen?** und erklärt, dass Antworten in Feldern, die diese Version nicht hat, verborgen, nicht gelöscht werden.
:::

:::step title="Bestätigen"
Wählen Sie **Zurücksetzen**, um zurückzugehen, oder **Bei Version 2 bleiben**, um die aktuelle zu behalten.
:::
::::

Sie können nur auf eine veröffentlichte Version zurücksetzen, von dieser Vorlage oder von einer anderen Vorlage, die der Kontakt zuvor verwendet hat und die noch eingeschaltet ist. Der Wechsel wird im Versionsverlauf festgehalten, wie jeder andere auch.

Unter dem Verlauf sagt eine Zeile, wie viele Werte, die unter anderen Versionen geschrieben wurden, verborgen sind, mit einem Link zu **Unbenutzte Antworten**.

## Nächste Schritte

- @doc(templates.change, "Die Vorlage ändern") noch einmal.
- @doc(contacts.edit, "Ändern, was Sie wissen") über den Kontakt auf seiner neuen Version.
