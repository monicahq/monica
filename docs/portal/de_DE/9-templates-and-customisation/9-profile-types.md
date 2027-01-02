---
id: customise.profile-types
title: Eine Profilart erstellen
description: Erstellen Sie eine Profilart für Dinge, die keine Personen sind, etwa Pflanzen oder Unternehmen, neben den integrierten Tieren.
slug: profilarten
section: vorlagen-und-anpassung
last_updated: 2026-12-20
---

# Eine Profilart erstellen

Ein Profil hält einen Datensatz über etwas fest, das keine Person ist. Monica gibt Ihnen eine Art mit, **Tiere**, und Sie können weitere erstellen, etwa **Pflanzen** oder **Unternehmen**. @doc(profiles.add) erklärt Profile, und @doc(concepts.model), wie sie zu Kontakten passen.

Öffnen Sie Ihre Einstellungen und wählen Sie unter **Kontakte und Typen** die Option **Kontakte und mehr**. **Kontakte** steht zuerst, als **Integriert** gekennzeichnet: Es ist die Art, die jeder Tresor führt, und sie lässt sich nicht löschen.

## Eine Profilart erstellen

::::steps
:::step title="Das Formular öffnen"
Wählen Sie **Profiltyp erstellen**.
:::

:::step title="Benennen"
Tippen Sie in **Name, Singular** `Pflanze` und in **Name, Plural** `Pflanzen`. Der **Slug** wird aus dem Namen gebildet, wenn Sie ihn leer lassen.

::screenshot{label="Das Formular Datensatzart erstellen, mit den Namen im Singular und Plural, dem Slug, den Auswahlfeldern für Symbol und Farbe und dem Kontrollkästchen zur Verfügbarkeit" src="1-settings.entityTypes.new.webp"}
:::

:::step title="Das Aussehen wählen"
Wählen Sie ein **Symbol** und eine **Farbe**. Sie kennzeichnen diese Profilart in der Seitenleiste des Tresors.
:::

:::step title="Erstellen"
Lassen Sie **Neue Datensätze dieser Art können erstellt werden** eingeschaltet und wählen Sie **Art erstellen**.
:::
::::

Monica meldet **Die Art ist erstellt**.

:::note
Eine neue Profilart erscheint in der Seitenleiste jedes Tresors, sobald eine ihrer Vorlagen veröffentlicht ist. Bis dahin hat ein neues Profil nichts, womit es beginnen kann, und die Art bleibt unsichtbar.
:::

Einmal gespeichert, erscheint ein Profil in seiner Liste und öffnet sich auf einer eigenen Seite, auf der Sie es lesen und korrigieren können. @doc(profiles.add) zeigt, wie.

## Neu ordnen, abschalten oder löschen

- **Neu ordnen.** Ziehen Sie eine Zeile, um die Reihenfolge zu ändern, in der die Arten in der Seitenleiste des Tresors erscheinen.
- **Abschalten.** Schalten Sie bei der Art **Neue Datensätze dieser Art können erstellt werden** aus. Niemand kann neue hinzufügen, und die bestehenden Profile bleiben.
- **Löschen.** Wählen Sie **Diese Art löschen** und dann **Art löschen**. Das geht nur, solange kein Profil dieser Art existiert. Sonst sagt Monica **Die Art hält noch Datensätze und bleibt** und schlägt vor, sie stattdessen abzuschalten.

## Nächste Schritte

- @doc(profiles.add, "Einen Datensatz über ein Haustier führen").
