---
id: customise.value-lists
title: Die Auswahl einer Liste ändern
description: Fügen Sie die Auswahlmöglichkeiten eines Felds hinzu, benennen Sie sie um oder bieten Sie sie nicht mehr an, etwa Kontaktkategorien und Telefonbezeichnungen.
slug: wertelisten
section: vorlagen-und-anpassung
last_updated: 2026-12-14
---

# Die Auswahl einer Liste ändern

Eine Werteliste enthält die Auswahlmöglichkeiten, die ein Feld bietet. Die **Kategorie** eines Kontakts wählt aus **Kontaktkategorien**, die Bezeichnung einer Telefonnummer aus **Telefonbezeichnungen**, und so weiter. Benennen Sie die Werte in die Worte um, die Sie tatsächlich verwenden, fügen Sie eigene hinzu und bringen Sie sie in die Reihenfolge, in der Sie sie sehen möchten.

Öffnen Sie Ihre Einstellungen und wählen Sie unter **Kontakte und Typen** die Option **Wertelisten**.

::screenshot{label="Der Bildschirm Wertelisten, mit den gelieferten Listen wie Geschlechter, Kontaktkategorien und Telefonbezeichnungen, jeweils mit ihren Werten" src="1-settings.valueLists.index.webp"}

## Einen Wert hinzufügen

Angenommen, Sie möchten eine Kategorie für die Menschen, die Sie aus dem Central Perk kennen. Wählen Sie in **Kontaktkategorien** die Option **Wert hinzufügen**, tippen Sie `Stammgäste im Central Perk` in **Name des Werts** und wählen Sie **Hinzufügen**. Monica meldet **Der Wert ist hinzugefügt**, am Ende der Liste. Ziehen Sie ihn dorthin, wo Sie ihn haben möchten: Die Werte werden in der Reihenfolge angeboten, in die Sie sie gebracht haben.

## Einen Wert umbenennen

Wählen Sie beim Wert **Bearbeiten** und tippen Sie den neuen Namen. Alles, was ihn anbietet, und jeder Kontakt, der ihn schon hat, zeigt sofort den neuen Namen.

## Ihre Lieblingsländer wählen

Das Land einer Adresse wird aus einer Liste aller Länder der Welt gewählt, jedes in Ihrer Sprache benannt. Ihre Liste **Länder** bestimmt, welche zuerst kommen: Das sind Ihre Lieblingsländer, sodass die Länder, die Sie am meisten verwenden, immer einen Tastendruck entfernt sind. Wenn Sie im Feld tippen, wird die Liste eingegrenzt, sodass `jap` Japan findet, ob es ein Lieblingsland ist oder nicht.

Um ein Lieblingsland hinzuzufügen, wählen Sie in **Länder** die Option **Wert hinzufügen**, wählen das Land in **Land** und wählen **Hinzufügen**. Es wird in der Sprache dessen benannt, der es liest, sodass Monica Ihnen Litauen zeigt und jemandem, der auf Französisch liest, Lituanie. Ein Land, das schon in der Liste steht, lässt sich nicht zweimal hinzufügen.

Monica verwendet das Land außerdem, um die Adresse so darzustellen, wie dieses Land sie schreibt: in Frankreich die Postleitzahl vor dem Ort, in den Vereinigten Staaten Ort, Bundesstaat und ZIP-Code in einer Zeile.

Für einen Ort, der kein Land ist, etwa eine Region, die Sie wie eines behandeln möchten, tippen Sie seinen Namen in **Land** und wählen **Hinzufügen** gefolgt von diesem Namen, am Ende der Liste. Er wird genau so gezeigt, wie Sie ihn geschrieben haben, und eine Adresse dort behält ihre Teile in der Reihenfolge, die Sie getippt haben. Das Land einer Adresse funktioniert genauso: Ein Name, der zu keinem Land passt, lässt sich trotzdem festhalten, so wie er geschrieben ist.

:::note
Eine Adresse, die gespeichert wurde, bevor Sie aus allen Ländern wählen konnten, behält das Land, das sie enthält, so angezeigt, wie es geschrieben wurde, bis Sie ein anderes wählen.
:::

## Die Währungen wählen, in denen Sie rechnen

Jeder Betrag, den Sie bei einem @doc(customise.possessions, "Besitztum") festhalten, vom angegebenen Wert bis zur Kaution eines Verleihs, wird in einer Währung erfasst. Ihre Liste **Währungen** bestimmt, welche Ihnen angeboten werden, in ihrer Reihenfolge, sodass die Währungen, die Sie täglich verwenden, oben bleiben und die, die Sie nie verwenden, nicht im Weg sind.

Angenommen, Ross hat bei einer Grabung in Indonesien eine Maske in Rupiah gekauft. Wählen Sie in **Währungen** die Option **Wert hinzufügen**, beginnen Sie in **Währung**, `Rupiah` zu tippen, wählen Sie **Indonesische Rupiah** und wählen Sie **Hinzufügen**. Von da an kann jeder Betrag eines Besitztums darin erfasst werden. Jede Währung, die heute in Gebrauch ist, lässt sich hinzufügen, und jede nur einmal.

Eine Währung wird gewählt statt getippt, weil Monica wissen muss, für welche Währung ein Wert steht: Monica benennt sie in der Sprache dessen, der sie liest, und schreibt Beträge so, wie diese Währung geschrieben wird. Ein Wert, den Sie als Namen getippt haben, bevor Sie eine Währung wählen konnten, sagt das beim Bearbeiten und fragt, für welche Währung er steht. Bis Sie eine wählen, lassen sich Besitztümer nicht darin erfassen.

Wenn Sie bei einer Währung **Nicht mehr anbieten** wählen, wird sie für neue Beträge nicht mehr angeboten. Jeder Betrag, der schon darin erfasst ist, behält sie, und das Bearbeiten dieses Datensatzes bietet sie weiterhin an.

:::note
Beträge werden nie umgerechnet. Ein Tresor mit Euro und Dollar zeigt je eine Summe für jede Währung.
:::

## Einen Wert nicht mehr anbieten

Was Sie tun können, hängt davon ab, ob etwas den Wert verwendet. Jeder Wert sagt **noch nicht benutzt**, **einmal benutzt** oder wie oft er benutzt wird.

- **Ein Wert, den nichts verwendet,** lässt sich löschen. Wählen Sie **Löschen** und dann **Wert löschen**.
- **Ein Wert in Gebrauch** lässt sich nicht löschen, damit nichts bereits Geschriebenes seine Antwort verliert. Wählen Sie stattdessen **Nicht mehr anbieten**. Er wird in neuen Antworten nicht mehr angeboten, und jeder Kontakt, der ihn schon hat, behält ihn. **Wieder anbieten** bringt ihn dorthin zurück, wo er war.

## Eigene Listen

Wählen Sie **Liste hinzufügen**, um eine eigene Liste zu erstellen, etwa dafür, wie Sie jemanden kennengelernt haben. Ein Feld in einer Vorlage kann seine Auswahl dann daraus beziehen, wie @doc(templates.change) zeigt.

Eine Liste, die Sie erstellt haben, lässt sich umbenennen oder löschen, und das Löschen löscht ihre Werte. Prüfen Sie vor dem Löschen, dass kein Feld in Ihren Vorlagen daraus wählt: Monica prüft das nicht für Sie. Die Listen, die mit Ihrem Konto kamen, lassen sich nicht löschen, weil Monica selbst daraus liest.

## Nächste Schritte

- @doc(templates.change, "Ein Feld hinzufügen"), das aus Ihrer Liste wählt.
