---
id: templates.versions
title: Warum Vorlagen Versionen haben
description: Erfahren Sie, warum eine neue Vorlagenversion Ihre Kontakte unverändert lässt und wie sie nachziehen, wenn Sie es wollen.
slug: warum-vorlagen-versionen-haben
section: vorlagen-und-anpassung
last_updated: 2026-09-29
---

# Warum Vorlagen Versionen haben

Warum eine Änderung an einer Vorlage Ihre Kontakte nicht verändert und wie sie nachziehen, wenn Sie es wollen.

## Eine Vorlage wird in Versionen veröffentlicht

Eine Vorlage ist die Form der Seite eines Kontakts: ihre Tabs, die Abschnitte auf jedem Tab und die Felder in jedem Abschnitt. @doc(concepts.model) erklärt die Idee.

Sie ändern eine Vorlage nie direkt. Sie arbeiten an einem **Entwurf**, den kein Kontakt verwendet, und wenn er fertig ist, **veröffentlichen** Sie ihn. Das Veröffentlichen friert diese Version genau so ein, wie sie ist. Die nächste Änderung beginnt einen neuen Entwurf daneben, der mit dem Veröffentlichen zur nächsten Version wird.

Eine Vorlage hat höchstens einen Entwurf zur selben Zeit. Der **Versionsverlauf** einer Vorlage listet jede Version auf, wann sie veröffentlicht wurde, was sie enthält und was sich gegenüber der vorherigen geändert hat.

## Kontakte bleiben auf ihrer Version

Jeder Kontakt verweist auf eine Version einer Vorlage. Wenn Sie Version 2 veröffentlichen, bleiben die Kontakte auf Version 1 auf Version 1. Ihre Seiten sehen genau so aus wie zuvor, und nichts von dem, was Sie geschrieben haben, wandert.

Ein neuer Kontakt beginnt mit der Version, die sein Tresor als Standard nennt, und die bleibt auch nach der Veröffentlichung einer neueren dieselbe. Damit neue Kontakte mit Version 2 beginnen, wählen Sie sie in den Einstellungen des Tresors, wie @doc(vaults.settings) zeigt. Bereits angelegte Kontakte ziehen erst nach, wenn Sie sie umstellen, einen nach dem anderen, mit **Version 2 anwenden** auf ihrer Seite. @doc(templates.apply-new-version) zeigt, wie das geht.

Angenommen, Sie veröffentlichen eine Version 2 Ihrer Vorlage für Freunde, mit einem neuen Abschnitt **Wie wir uns kennengelernt haben**. Rachel, die Sie im letzten Jahr angelegt haben, zeigt weiterhin Version 1, bis Sie Version 2 auf sie anwenden. Sobald Sie in den Einstellungen des Tresors Version 2 wählen, beginnen die Personen, die Sie ab dann hinzufügen, damit.

## Warum es so funktioniert

Wir finden, dass sich nichts ohne Ihr Zutun ändern sollte. Eine Vorlage wird von vielen Kontakten geteilt, und eine Änderung daran würde sonst alle ihre Seiten auf einmal umordnen und vielleicht etwas verbergen, worauf Sie sich verlassen haben. Versionen machen jede Änderung bewusst und lassen Sie ihre Wirkung an einer Person sehen, bevor Sie die anderen umstellen.

## Nichts von dem, was Sie geschrieben haben, geht verloren

Wenn Sie einen Kontakt auf eine andere Version umstellen, wird nie eine Antwort gelöscht:

- **Vor dem Umstellen** macht Monica eine Momentaufnahme des Kontakts, sodass der **Versionsverlauf** des Kontakts zeigen kann, welche Versionen er verwendet hat, und ihn auf eine frühere zurücksetzen kann.
- **Eine Antwort auf ein Feld, das die neue Version nicht mehr hat,** wird beiseitegelegt, nicht gelöscht. Sie wartet unter **Antworten auf Fragen, die nicht mehr gestellt werden** und kommt von selbst zurück, wenn das Feld wiederkehrt. @doc(contacts.edit) zeigt, wo Sie diese Antworten finden.

## Nächste Schritte

- @doc(templates.build-your-own, "Eigene Kontaktvorlage erstellen").
- @doc(templates.apply-new-version, "Einen Kontakt auf eine neue Version umstellen").
