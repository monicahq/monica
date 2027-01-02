---
id: import.vcard
title: Eine vCard-Datei importieren
description: Holen Sie die Kontakte einer .vcf-Datei in einen Tresor, sehen Sie vorher, was die Datei enthält, und wählen Sie, was mit Personen geschieht, die der Tresor schon hat.
slug: eine-vcard-datei-importieren
section: teilen-export-und-synchronisierung
last_updated: 2026-12-20
---

# Eine vCard-Datei importieren

Eine vCard-Datei mit der Endung `.vcf` ist das, was ein Telefon, ein E-Mail-Anbieter oder eine andere Kontakte-Anwendung exportiert. Sie enthält einen Kontakt oder viele. Monica liest sie, zeigt, was sie enthält, und fügt die Kontakte einem Tresor hinzu, sobald Sie bestätigen.

Sie können den Import an zwei Stellen starten:

- **Von der Seite „Personen“ eines Tresors aus.** Die Kontakte kommen in diesen Tresor, und Sie werden nicht gefragt, wohin.
- **Vom Bildschirm „Importieren“ Ihrer Einstellungen aus.** Sie wählen den Tresor oder nennen einen neuen, sobald die Datei gelesen ist.

## Bevor Sie beginnen

- **Eine Möglichkeit, zu bestätigen, dass Sie es sind.** Wenn Sie **Diese Datei lesen** wählen, bittet Monica Sie zu bestätigen, dass Sie es sind, mit Ihrem Passwort, einem Passkey oder einem Link, der an Ihre E-Mail-Adresse gesendet wird.
- **Ein Tresor für die Kontakte oder Platz für einen neuen.** Der kostenlose Tarif begrenzt, wie viele Kontakte und Tresore ein Konto enthält, wie @doc(reference.limits) auflistet. Würde die Datei eine Grenze überschreiten, weigert sich Monica zu starten und sagt, welche.

## Die Datei in einen Tresor importieren

::::steps
:::step title="Den Import vom Tresor aus öffnen"
Öffnen Sie den Tresor und dann **Personen**. Wählen Sie im Menü neben **Jemanden hinzufügen** **Eine vCard-Datei importieren**. Der Bildschirm nennt den Tresor, in den die Kontakte kommen.
:::

:::step title="Die Datei wählen"
Wählen Sie Ihre `.vcf`-Datei und dann **Diese Datei lesen**. Noch wird nichts geschrieben. Monica listet auf, wie viele Kontakte die Datei enthält und wie viele E-Mail-Adressen, Telefonnummern, Adressen und Fotos sie tragen.
:::

:::step title="Den Import starten"
Der Tresor wird angezeigt und lässt sich nicht ändern. Wählen Sie **Import starten**. Wenn er endet, erhalten Sie eine E-Mail, und der Bildschirm zeigt, wie viele Kontakte übernommen wurden und welche Karten ausgelassen wurden.
:::
::::

Auf diesem Weg wird nur eine vCard-Datei angenommen. Ein Monica-Export, der von einem Tresor aus gesendet wird, wird nach dem Lesen abgelehnt, und der Grund verweist Sie auf den Bildschirm „Importieren“ Ihrer Einstellungen.

## Die Datei aus den Einstellungen importieren

::::steps
:::step title="Den Importbildschirm öffnen"
Öffnen Sie **Einstellungen** und dann **Importieren**. Der Bildschirm listet jede Art von Datei auf, die er annimmt: einen Export von Monica 4 und einen Export von Monica, beide mit der Endung `.json`, und eine vCard-Datei mit der Endung `.vcf`.
:::

:::step title="Die Datei wählen"
Wählen Sie Ihre `.vcf`-Datei und dann **Diese Datei lesen**. Noch wird nichts geschrieben, und Monica listet auf, was die Datei enthält.
:::

:::step title="Den Tresor wählen"
Wählen Sie einen vorhandenen Tresor oder nennen Sie einen neuen. Eine vCard-Datei fragt nie, welcher Kontakt Sie sind, da sie niemanden benennt.
:::

:::step title="Den Import starten"
Wählen Sie **Import starten**. Wenn er endet, erhalten Sie eine E-Mail, und der Bildschirm zeigt, wie viele Kontakte übernommen wurden und welche Karten ausgelassen wurden.
:::
::::

## Wenn Personen schon im Tresor sind

Jeder importierte Kontakt merkt sich die Kennung der Karte, aus der er stammt. Enthält der Tresor bereits Kontakte, die aus Karten dieser Datei erstellt wurden, sagt Monica, wie viele, und fragt einmal für alle:

- **Auslassen.** Diese Auswahl ist voreingestellt.
- **Als neue Kontakte erneut hinzufügen.** Jedes Paar erscheint dann auf dem Bildschirm „Duplikate“, wo Sie sie zusammenführen können.

Ein Import fügt nur Kontakte hinzu. Er ändert nie einen Kontakt, den der Tresor bereits enthält, führt nichts in ihn zusammen und ersetzt ihn nicht.

## Was übernommen wird

Jeder Name, jede E-Mail-Adresse, Telefonnummer, Postadresse, jeder Geburtstag und jedes eingebettete Foto wird übernommen. Was die Kontaktvorlage nicht als Feld vorsieht, bleibt auf der Karte des Kontakts, und der Bericht zählt es. Ein Foto, das als Webadresse angegeben ist, wird nicht heruntergeladen, und der Bericht zählt es als nicht übernommen.

Einige Karten werden ausgelassen, und der Bericht listet jede mit ihrer Position in der Datei und dem Namen auf, den sie trug:

- eine Karte, die beschädigt oder abgeschnitten ist;
- eine Karte ohne Namen, Organisation, Spitznamen, E-Mail-Adresse oder Telefonnummer;
- eine Gruppenkarte, die andere Karten als Mitglieder auflistet.

Jede Karte der Datei wird entweder importiert oder aufgelistet, nichts verschwindet also stillschweigend.

## Einen Import rückgängig machen

Während der Import schreibt, wählen Sie **Import anhalten** und dann **Anhalten und rückgängig machen**, um alles zu entfernen, was er geschrieben hat. Ihr Konto bleibt so, wie es vor dem Start war.

## Nächste Schritte

- @doc(export.vcard), um einen Kontakt als Datei zu exportieren.
- @doc(import.monica-classic), um von Monica Classic umzuziehen.
