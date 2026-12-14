---
id: admin.moderation
title: Marktplatz-Einreichungen moderieren
description: Lesen Sie, was jemand an den Marktplatz gesendet hat, nehmen Sie es in den Katalog auf oder lehnen Sie es mit einer Begründung ab und wissen Sie, was die Autorin oder der Autor erfährt.
slug: marktplatz-einreichungen-moderieren
section: eigene-instanz-betreiben
last_updated: 2026-12-05
---

# Marktplatz-Einreichungen moderieren

Nichts gelangt in den Marktplatz Ihrer Instanz, bevor ein Administrator es gelesen hat. Diese Seite zeigt, wo Einreichungen warten, wie Sie eine annehmen oder ablehnen und was die Autorin oder der Autor erhält.

*Für Administratoren einer Instanz.*

@doc(marketplace.overview, "Der Marktplatz") ist der öffentliche Katalog der Vorlagen und Abschnitte, die Menschen erstellt haben und allen anderen auf der Instanz anbieten.

## Die Warteschlange ist vorerst leer

Menschen können noch nichts einreichen. Der Bildschirm, auf dem jemand eine Vorlage teilt, sagt **Einen Eintrag zu schreiben ist noch nicht möglich**, und keine Einstellung der Instanz öffnet es früher. Solange das Veröffentlichen nicht umgesetzt ist, zeigt die **Marktplatz-Prüfung** **Nichts wartet**, und alles Folgende beschreibt, was Sie tun werden, sobald Einreichungen eintreffen.

Der Katalog selbst wird vom Funktionsschalter `marketplace` zurückgehalten. @doc(admin.flags) erklärt, wie ein Funktionsschalter eingeschaltet wird.

## Wo Einreichungen warten

Wählen Sie im Verwaltungsbereich unter **Zu bearbeiten** die **Marktplatz-Prüfung**. Der **Überblick** sagt ebenfalls, wie viele Einreichungen warten, mit einem Link namens **Moderation öffnen**.

Die Liste enthält jede Version, die auf eine Entscheidung wartet, die älteste zuerst. Jede Autorin und jeder Autor sendet eine Version eines Eintrags. Ein Eintrag, der bereits im Katalog steht, kommt also hierher zurück, sobald seine Autorin oder sein Autor eine neue Version sendet. Eine Zeile nennt den Namen des Eintrags, die Autorin oder den Autor, die Kategorie, die Versionsnummer, den Tag der Einsendung und wie lange er schon wartet.

## Eine Einreichung lesen

::::steps
:::step title="Die Einreichung öffnen"
Wählen Sie in ihrer Zeile **Lesen**. Der obere Teil des Bildschirms wiederholt die Autorin oder den Autor, die Kategorie, die Version und den Tag der Einreichung.
:::

:::step title="Lesen, was die Autorin oder der Autor sagt"
**Was die Autorin oder der Autor sagt** enthält die **Zusammenfassung** und die **Beschreibung**, die Menschen im Katalog lesen werden. Hat die Autorin oder der Autor ein Update erklärt, zeigt **Was sich in dieser Version geändert hat** es.
:::

:::step title="Lesen, was Leute installieren werden"
**Was Leute installieren werden** zeigt die Struktur, die diese Version in ein Konto kopiert, genau so, wie sie eingereicht wurde. Sie wird als strukturierter Text (JSON) angezeigt, nicht als Vorschau der Vorlage. Prüfen Sie, dass sie zur Beschreibung passt und dass kein Feld etwas enthält, das nicht öffentlich sein sollte.
:::

:::step title="Entscheiden"
**Ihre Entscheidung** enthält die beiden unten beschriebenen Möglichkeiten.
:::
::::

:::warning
Eine Entscheidung ist endgültig. Sobald eine Version angenommen oder abgelehnt ist, sagt der Bildschirm nur noch, wer entschieden hat, und der Verwaltungsbereich bietet keine Möglichkeit, sie rückgängig zu machen.
:::

## In den Katalog aufnehmen

Wählen Sie **In den Katalog aufnehmen**. Monica bestätigt mit **Es ist im Katalog.**

- Die Version wird ab diesem Moment diejenige, die Menschen aus dem Katalog installieren.
- Niemand, der eine frühere Version hat, wird umgestellt. Eine Kopie, die jemand bereits installiert hat, bleibt genau, wie sie ist.
- Die Autorin oder der Autor erhält eine E-Mail, deren Titel aus dem Namen des Eintrags gefolgt von **ist im Marktplatz** besteht. Sie nennt die genehmigte Version und enthält eine Schaltfläche, **Im Marktplatz ansehen**.

## Ablehnen

Schreiben Sie die Begründung bei **Warum es abgelehnt wird** und wählen Sie dann **Diese Version ablehnen**. Die Begründung ist Pflicht, und die Autorin oder der Autor liest sie Wort für Wort, schreiben Sie also, was zu beheben wäre.

Zum Beispiel reicht Ross Geller Version 2 einer Vorlage namens Museum colleagues ein, und ein Feld fragt nach einer Privatadresse, die die Beschreibung nie erwähnt. Sie könnten schreiben: „Das Feld Privatadresse wird in der Beschreibung nicht erwähnt. Entfernen Sie es oder erklären Sie, wozu es dient, und senden Sie dann eine neue Version.“

- Die Version bleibt außerhalb des Katalogs.
- Steht eine frühere Version desselben Eintrags bereits im Katalog, bleibt diese frühere Version dort, und Menschen installieren sie weiterhin.
- Die Autorin oder der Autor erhält eine E-Mail, die sagt, dass die Version nicht angenommen wurde, und Ihre Begründung zeigt. Sie sagt auch, dass nichts, was sie oder er gebaut hat, angetastet und nichts aus ihrem oder seinem Konto entfernt wurde.

Auf eine Ablehnung antwortet die Autorin oder der Autor mit einer neuen Version, die in diese Warteschlange zurückkommt.

## Was festgehalten wird

Beide Entscheidungen werden im **Administratorprotokoll** festgehalten, mit Ihrem Namen, der Versionsnummer und dem Namen des Eintrags. Der Eintrag behält außerdem den Namen des Administrators, der entschieden hat. Das sieht ein anderer Administrator, wenn er eine bereits entschiedene Version öffnet.

## Nächste Schritte

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
