---
id: customise.possession-provenance
title: Festhalten, woher ein Besitztum stammt
description: Erfassen Sie, wo ein Besitztum hergestellt wurde, wem es gehört hat oder wer es verwahrt hat und was es belegt, in der Reihenfolge, in der es geschah.
slug: festhalten-woher-ein-besitztum-stammt
section: vorlagen-und-anpassung
last_updated: 2026-11-20
---

# Festhalten, woher ein Besitztum stammt

Die Provenienz eines Ihrer @doc(customise.possessions, "Besitztümer") ist seine Geschichte: wo es hergestellt wurde, wem es gehört hat, wer es eine Zeit lang verwahrt hat und was das alles belegt. Jeder Moment dieser Geschichte ist ein Ereignis, und die Ereignisse werden in der Reihenfolge gelesen, in der sie geschahen.

Monica Geller bewahrt den Ring ihrer Großmutter auf. Er wurde um 1940 in New York gefertigt, ihre Großmutter hinterließ ihn 1985 ihrer Mutter, und ihre Mutter schenkte ihn ihr 2001 zur Hochzeit. Ein Juwelier hat ihn 2026 beglaubigt. Das sind vier Ereignisse: ein Ursprung, eine Erbschaft, ein Geschenk und eine Echtheitsprüfung.

Öffnen Sie ein Besitztum und wählen Sie in der Liste seiner Abschnitte **Provenienz**. Die Zahl daneben sagt, wie viele Ereignisse es enthält.

## Was hierhin gehört und was nicht

Die Provenienz erfasst, wer das Besitztum hatte und woher man das weiß. Sie enthält kein Geld. Hat ein Moment etwas gekostet, etwa ein Kauf, erfassen Sie den Preis als @doc(customise.possession-transactions, "Transaktion") und verknüpfen Sie das Ereignis damit. Das Ereignis zeigt dann die Gesamtsumme der Transaktion, und ein Preis wird nie zweimal getippt.

Verwenden Sie ein Ereignis für alles, was die Geschichte erzählt: den Ursprung, einen Kauf, ein Geschenk, eine Erbschaft, einen Verkauf, einen Aufenthalt bei jemand anderem, einen Verlust und ein Wiederfinden, ein Zertifikat, eine Ausstellung, eine Erwähnung in einem Katalog.

## Die Geschichte lesen

Der obere Teil des Abschnitts fasst die Ereignisse zusammen:

- **Herkunft**: wo das Besitztum hergestellt wurde, gelesen aus seinem Ursprungsereignis, mit seinem Datum und ob es bestätigt ist.
- **Eigentümerkette**: wie viele Eigentümer bekannt sind, der Reihe nach benannt. Sie stammen aus dem **An** der Eigentumsereignisse.
- **Bestätigt**: wie viele Ereignisse durch einen Nachweis gestützt sind und wie viele allein auf Erinnerung beruhen.

Die Ereignisse folgen, das älteste zuerst. Ein Ereignis mit unbekanntem Datum steht zuletzt. Jedes nennt sein Datum, seinen Typ, ob es bestätigt ist, seinen Titel, von wem und an wen es überging und wo, und gegebenenfalls seine Beschreibung, Referenz und seinen Quelllink. Ein verknüpftes Ereignis zeigt auch seine Transaktion und was sie gekostet hat; wählen Sie sie, um **Transaktionen** zu öffnen.

Wählen Sie über der Liste **Alle Ereignisse**, **Eigentum**, **Obhut** oder **Echtheit**, um jeweils eine Art zu sehen.

## Ein Ereignis hinzufügen

::::steps
:::step title="Das Formular öffnen"
Wählen Sie unter **Provenienz** die Option **Ereignis hinzufügen**.

::screenshot{label="Die Seite Provenienz des Verlobungsrings, mit der Schaltfläche Ereignis hinzufügen und drei aufgeführten Ereignissen" src="1-possessions.provenance.index.webp"}
:::

:::step title="Sagen, was geschehen ist"
Wählen Sie einen **Typ** und geben Sie ihm auf Wunsch einen **Titel**. Bleibt er leer, übernimmt das Ereignis den Namen seines Typs.
:::

:::step title="Sagen, wann, so genau Sie es wissen"
Wählen Sie eine **Genauigkeit des Datums**: ein genaues Datum, Monat und Jahr, ein Jahr, ein ungefähres Jahr oder unbekannt. Das Datumsfeld passt sich an, und ein Ereignis um ein Jahr lautet „Etwa 1940“.

::screenshot{label="Das Formular des Provenienzereignisses, ausgefüllt mit dem Ursprung des Verlobungsrings, von Hand festgelegt in New York um das Jahr 2000" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Sagen, wer und wo"
Füllen Sie **Von**, **An** und **Standort** aus, eine Beschreibung dessen, was geschah und woher man es weiß, eine Referenznummer und einen Quelllink.
:::

:::step title="Verknüpfen und speichern"
Wählen Sie eine **Verknüpfte Transaktion**, wenn der Moment etwas gekostet hat, haken Sie **Dieses Ereignis wurde bestätigt** an, wenn ein Dokument, ein Nachweis oder ein Fachmann es bestätigt, und wählen Sie dann **Ereignis hinzufügen**.
:::
::::

Erforderlich sind nur der Typ und die Genauigkeit des Datums. Reine Familienerinnerung bleibt unbestätigt: Haken Sie das Kästchen an, sobald ein Nachweis sie stützt.

## Ein Ereignis ändern oder löschen

Wählen Sie bei einem Ereignis **Bearbeiten**, um es zu korrigieren. Es rückt an seinen neuen Platz in der Liste, wenn sich sein Datum ändert.

Wählen Sie **Löschen**, um ein versehentlich erfasstes Ereignis zu entfernen. Die Transaktion, mit der es verknüpft ist, bleibt unter **Transaktionen** bestehen.

:::warning
Das Löschen eines Ereignisses lässt sich nicht rückgängig machen.
:::

Wählen Sie erneut **Löschen**, um zu bestätigen, oder **Behalten**, um alles so zu lassen, wie es war. Das Löschen einer Transaktion behält die mit ihr verknüpften Ereignisse, ohne die Verknüpfung. Das Löschen eines Besitztums löscht seine Ereignisse mit.

## Über die API oder einen Assistenten

Ereignisse lassen sich auch über die [API-Referenz](/docs/api) auflisten, erfassen, ändern und löschen, ebenso durch einen Assistenten, der angebunden ist, wie die [MCP-Anleitung](/docs/mcp) es erklärt.
