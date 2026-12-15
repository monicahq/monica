---
id: customise.possession-locations
title: Festhalten, wo ein Besitztum aufbewahrt wird
description: Erfassen Sie, wo ein Besitztum jetzt aufbewahrt wird, legen Sie es woandershin um und behalten Sie im Blick, wo es überall gewesen ist.
slug: festhalten-wo-ein-besitztum-aufbewahrt-wird
section: vorlagen-und-anpassung
last_updated: 2026-11-20
---

# Festhalten, wo ein Besitztum aufbewahrt wird

Dinge ziehen um. Eine Uhr geht für eine Woche zum Juwelier, ein Gemälde wandert vom Flur ins Arbeitszimmer, eine Kiste mit Briefen kommt ins Lager, solange Sie weg sind. Der Abschnitt **Standorte** eines Ihrer @doc(customise.possessions, "Besitztümer") beantwortet zwei Fragen: Wo ist es jetzt, und wo ist es gewesen?

Der Tischkicker von Chandler und Joey stand ab 1996 in ihrem Wohnzimmer, kam 2004 beim Auszug in die Lagerbox und 2005 in Joeys neue Wohnung zurück. Das sind drei Aufenthalte: einer im Wohnzimmer, einer in der Lagerbox und einer bei Joey, wo der Tisch jetzt steht.

Öffnen Sie ein Besitztum und wählen Sie in der Liste seiner Abschnitte **Standorte**. Die Zahl daneben sagt, wie viele Aufenthalte es hat.

## Aufenthalte und Standorte

Ein Aufenthalt ist ein Ort und die Tage, die das Besitztum dort verbracht hat. Der Ort ist einer Ihrer @doc(customise.locations, "Standorte"), einmal in den Einstellungen eingerichtet und von jedem Besitztum gemeinsam genutzt. **Standorte verwalten** oben im Abschnitt öffnet sie.

Der Aufenthalt ohne Abgangstag ist der offene Aufenthalt: dort, wo sich das Besitztum jetzt befindet. Ein Besitztum hat höchstens einen. Es ist auch der Standort, der in **Gesamter Besitz** und auf der Seite des Besitztums angezeigt wird, sodass sich die beiden nie widersprechen.

## Lesen, wo es ist und wo es gewesen ist

Hat das Besitztum einen offenen Aufenthalt, zeigt **Aktuell aufbewahrt in** den Standort mit den umgebenden Orten, etwa `Central Perk › Back room`, und die Adresse des nächstgelegenen Ortes, der eine hat. Darunter nennt **Seit** den Tag seiner Ankunft, **Dauer dort**, wie lange es schon dort ist, und **Warum es dort ist** den Grund, den Sie angegeben haben.

Ist kein Aufenthalt offen, sagt der Abschnitt, dass das Besitztum gerade nirgendwo aufbewahrt wird.

**Jeder Aufenthalt** folgt, der neueste zuerst, mit der Anzahl der Aufenthalte und an wie vielen Standorten. Jeder Aufenthalt nennt seinen Standort, seinen Zeitraum, wie lange er dauerte, seinen Grund und seine Notiz. Der offene sagt **Jetzt hier**. Wurde zwischen zwei Aufenthalten nichts erfasst, sagt eine Zeile dazwischen, wie lange.

## Anderswohin umlagern

Ein Besitztum umzulagern schließt den Aufenthalt, in dem es jetzt ist, und eröffnet am selben Tag den nächsten.

::::steps
:::step title="Das Formular öffnen"
Wählen Sie unter **Standorte** die Option **Anderswohin umlagern**.

::screenshot{label="Die Seite Standorte des Verlobungsrings, mit der Schaltfläche Anderswohin umlagern und seinem Aufenthalt im Schlafzimmer von Zuhause" src="1-possessions.locationStays.index.webp"}
:::

:::step title="Wählen, wohin es kommt"
Wählen Sie unter **Verschieben nach** einen Standort. Jeder wird mit den Orten angezeigt, in denen er liegt, sodass sich zwei gleich benannte Regale unterscheiden lassen.
:::

:::step title="Sagen, wann und warum"
**Umgelagert am** beginnt mit dem heutigen Tag; ändern Sie ihn, wenn der Umzug früher stattfand. Fügen Sie einen **Grund** und eine **Notiz** hinzu, wenn sie sich zu merken lohnen. Eine Zeile unter dem Formular sagt, welcher Aufenthalt schließt und welcher beginnt.
:::

:::step title="Das Umlagern speichern"
Wählen Sie **Umlagern**.
:::
::::

Ein Umlagern wird abgelehnt, wenn das Besitztum bereits an diesem Standort ist oder wenn sein Tag vor dem Tag liegt, an dem der offene Aufenthalt begann. Korrigieren Sie in diesem zweiten Fall stattdessen den offenen Aufenthalt.

Wenn Sie beim @doc(customise.possessions, "Hinzufügen eines Besitztums") einen Standort wählen, wird sein erster Aufenthalt an dem Tag eröffnet, an dem Sie es hinzufügen. Den Standort im Bearbeitungsformular des Besitztums zu ändern, ist ein Umlagern mit diesem Tagesdatum, und ihn zu leeren, schließt den offenen Aufenthalt an diesem Tag.

## Einen Aufenthalt korrigieren

Die Erinnerung trügt manchmal. Wählen Sie bei einem Aufenthalt **Korrigieren**, um seinen Standort, den Tag der Ankunft, den Tag des Abgangs, seinen Grund oder seine Notiz zu ändern. Lassen Sie **Angekommen** leer, wenn Sie den Tag nicht kennen.

Das Korrigieren eines Aufenthalts ändert nur diesen Aufenthalt. Die Aufenthalte davor und danach behalten ihre Daten, korrigieren Sie sie also auch, wenn sie sich geändert haben. Ein vergangener Aufenthalt behält immer einen Abgangstag. Der offene hat keinen: Lagern Sie das Besitztum um, um ihn zu schließen.

## Einen Aufenthalt löschen

Wählen Sie **Löschen** bei einem versehentlich erfassten Aufenthalt. Sein Zeitraum erscheint dann als nicht erfasst, und der Standort selbst bleibt in Ihren Standorten. Wenn Sie den offenen Aufenthalt löschen, hat das Besitztum keinen aktuellen Standort, bis Sie es umlagern.

:::warning
Das Löschen eines Aufenthalts lässt sich nicht rückgängig machen.
:::

Wählen Sie erneut **Löschen**, um zu bestätigen, oder **Behalten**, um alles so zu lassen, wie es war. Das Löschen eines Besitztums löscht seine Aufenthalte mit.

## Ein Standort mit Verlauf lässt sich nicht löschen

Ein Standort, auf den ein Aufenthalt verweist, ob aktuell oder vergangen, lässt sich nicht aus Ihren Standorten löschen, sodass der Verlauf Ihrer Besitztümer nie versehentlich verloren geht. Die Einstellungen sagen, wie viele Aufenthalte dort sind. Korrigieren oder löschen Sie diese Aufenthalte zuerst.

## Über die API oder einen Assistenten

Aufenthalte lassen sich auch über die [API-Referenz](/docs/api) auflisten, umlagern, korrigieren und löschen, ebenso durch einen Assistenten, der angebunden ist, wie die [MCP-Anleitung](/docs/mcp) es erklärt.
