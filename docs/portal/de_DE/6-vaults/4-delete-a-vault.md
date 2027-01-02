---
id: vaults.delete
title: Einen Tresor löschen
description: Erfahren Sie, was das Löschen eines Tresors mit entfernt, was Sie vorher prüfen sollten und mit welchen Schritten Sie ihn endgültig löschen.
slug: tresor-loeschen
section: tresore
last_updated: 2027-01-01
---

# Einen Tresor löschen

Entfernen Sie einen Tresor, den Sie nicht mehr brauchen, mit allem, was darin ist.

:::warning
Das Löschen eines Tresors löscht jeden Kontakt und jedes Profil darin, mit allem, was darüber notiert ist. Nichts in Monica stellt einen Tresor wieder her, deshalb lässt sich das nicht rückgängig machen.
:::

## Was mit dem Tresor verschwindet

- **Jeder Kontakt darin**, mit seinen Abschnitten, Beziehungen, Aktivitäten und Erinnerungen. Deren Erinnerungen enden.
- **Jedes Profil darin**, etwa Ihre Haustiere.
- **Jeder Freigabelink zu seinen Kontakten.** Wer einen dieser Links hat, kann ihn nicht mehr öffnen.

Ihre anderen Tresore sind nicht betroffen, ebenso wenig Ihre Vorlagen, Ihre Beziehungs- und Aktivitätstypen oder Ihre Kontoeinstellungen.

## Bevor Sie ihn löschen

Möchten Sie jemanden behalten, können Sie die Person vorher sichern. Öffnen Sie auf ihrer Seite das Menü neben **Kontakt bearbeiten** und wählen Sie **Als vCard exportieren**. Das speichert jeweils einen Kontakt als Datei, die Ihr Telefon oder Adressbuch lesen kann.

## Den Tresor löschen

::::steps
:::step title="Die Einstellungen des Tresors öffnen"
Wählen Sie in der Seitenleiste des Tresors **Tresoreinstellungen**.
:::

:::step title="Das Löschen beginnen"
Wählen Sie unter **Diesen Tresor löschen** die Option **Diesen Tresor löschen**.

::screenshot{label="Der Bereich „Diesen Tresor löschen“, der sagt, dass alles, was im Tresor abgelegt ist, mit ihm gelöscht wird und dass nichts einen Tresor wiederherstellt" src="1-vaults.settings.index.webp"}
:::

:::step title="Die Bestätigung lesen"
Monica fragt **„Arbeit“ löschen?**, mit dem Namen Ihres Tresors, und sagt, wie viele Kontakte mit ihm gelöscht werden.
:::

:::step title="Bestätigen"
Wählen Sie **Tresor löschen**. Um abzubrechen, wählen Sie **Behalten**.
:::
::::

Monica meldet **Der Tresor ist gelöscht.** und führt Sie zu Ihrem Standardtresor oder zurück zu **Ihre Tresore**, wenn Sie die Tresorliste eingeschaltet haben.

## Wenn es Ihr Standardtresor war

Ist der gelöschte Tresor der Standard, wird einer Ihrer anderen Tresore zum Standard, und neue Datensätze gehen dorthin. Die Bestätigung sagt es, bevor Sie wählen.

## Wenn die Schaltfläche ausgegraut ist

Solange die Tresorliste ausgeschaltet ist, wie bei einem neuen Konto, lässt sich Ihr Standardtresor nicht löschen, denn dorthin bringt Monica Sie bei der Anmeldung. **Diesen Tresor löschen** ist dann ausgegraut und sagt es. Schalten Sie **Tresorliste anzeigen** in den **Einstellungen** ein und löschen Sie dann den Tresor. @doc(account.preferences) erklärt die Einstellung.

## Wenn es Ihr einziger Tresor war

Sobald die Tresorliste eingeschaltet ist, können Sie Ihren letzten Tresor löschen. Die Bestätigung warnt Sie, dass Ihr Konto dann nichts mehr enthält. **Ihre Tresore** sagt **Noch kein Tresor**, und **Den ersten erstellen** beginnt einen neuen Tresor, der zum Standard wird.

## Nächste Schritte

- @doc(vaults.create, "Einen Tresor erstellen"), um neu zu beginnen.
- Lesen Sie @doc(concepts.model), um zu sehen, wie Tresore zum Rest von Monica passen.
