---
id: security.two-factor
title: Die Zwei-Faktor-Authentifizierung einschalten
description: Fügen Sie Ihrer Anmeldung einen sechsstelligen Code aus einer Authentifizierungs-App hinzu, damit ein gestohlenes Passwort allein Ihr Konto nicht öffnen kann.
slug: zwei-faktor-authentifizierung
section: ihr-konto-und-die-sicherheit
last_updated: 2026-12-20
---

# Die Zwei-Faktor-Authentifizierung einschalten

Ein Passwort kann erraten, mehrfach verwendet oder gestohlen werden. Ist die Zwei-Faktor-Authentifizierung eingeschaltet, verlangt Monica zusätzlich einen sechsstelligen Code aus einer App auf Ihrem Telefon, einen Code, der sich alle dreißig Sekunden ändert und sich nicht aus der Ferne abgreifen lässt. Wer Ihr Passwort erfährt, kann sich trotzdem nicht ohne Ihr Telefon anmelden.

Sie brauchen eine Authentifizierungs-App auf Ihrem Telefon, jede App genügt. Ein Sicherheitsschlüssel erfüllt dieselbe Aufgabe ohne Code, wie weiter unten erklärt.

## Einschalten

::::steps
:::step title="Ihre Sicherheitseinstellungen öffnen"
Öffnen Sie Ihre Einstellungen und wählen Sie **Sicherheit und Zugriff**. Öffnen Sie unter **Anmeldung** die **Zwei-Faktor-Authentifizierung** und wählen Sie neben **Authentifizierungs-App** die Option **Einschalten**. Monica bittet Sie zuerst zu bestätigen, dass Sie es sind.

::screenshot{label="Der Abschnitt Zwei-Faktor-Authentifizierung der Sicherheitseinstellungen mit einer Zeile Authentifizierungs-App und ihrer Schaltfläche Einschalten" src="1-settings.security.index.webp"}
:::

:::step title="Ihre App koppeln"
Fügen Sie in Ihrer Authentifizierungs-App ein Konto hinzu und richten Sie die Kamera auf das Quadrat, das Monica anzeigt. Ohne Kamera geben Sie den Schlüssel ein, der unter **Keine Kamera? Geben Sie dies stattdessen in die App ein.** steht.
:::

:::step title="Prüfen, ob es funktioniert hat"
Geben Sie die sechs Ziffern, die Ihre App anzeigt, in **Sechsstelliger Code** ein und wählen Sie dann **Einschalten**.
:::

:::step title="Ihre Wiederherstellungscodes speichern"
Monica zeigt acht Wiederherstellungscodes. Speichern Sie sie jetzt: Sie werden nur einmal angezeigt. @doc(security.recovery-codes) erklärt sie.
:::
::::

An Ihrem Konto ändert sich nichts, bis der Code akzeptiert ist, Sie können sich bei der Einrichtung also nicht aussperren. Wenn Monica **Dieser Code stimmt nicht** sagt, prüfen Sie, ob die App den aktuellen Code anzeigt, und versuchen Sie es erneut.

## Anmelden, wenn sie eingeschaltet ist

Nach Ihrem Passwort, einem Anmeldelink oder einem externen Dienst zeigt Monica **Noch ein Schritt**. Geben Sie den Code, den Ihre App anzeigt, in **Sechsstelliger Code** ein und wählen Sie **Bestätigen**.

Nach einem Passkey fragt Monica nicht nach einem Code, weil ein Passkey bereits beides belegt: dass Sie das Gerät besitzen und dass Sie es entsperren können.

Wenn Sie Ihr Telefon verloren haben, geben Sie stattdessen einen Ihrer Wiederherstellungscodes in dasselbe Feld ein. Jeder funktioniert einmal.

## Einen Sicherheitsschlüssel statt eines Codes verwenden

Ein Sicherheitsschlüssel ist etwas, das Sie berühren, statt einen Code einzutippen: ein kleiner USB- oder NFC-Schlüssel oder der Fingerabdruckleser oder die Bildschirmsperre Ihres Computers oder Telefons. Er ist ein zweiter Schritt nach Ihrem Passwort, genau wie die App, und Sie können das eine, das andere oder beides nutzen.

Öffnen Sie auf **Sicherheit und Zugriff** die **Zwei-Faktor-Authentifizierung**, wählen Sie neben **Sicherheitsschlüssel** die Option **Sicherheitsschlüssel hinzufügen** und folgen Sie dann den Anweisungen Ihres Browsers. Der erste Schlüssel, den Sie hinzufügen, schaltet die Zwei-Faktor-Authentifizierung ein und gibt Ihnen Wiederherstellungscodes, genauso wie die App.

Bei der Anmeldung bietet **Noch ein Schritt** die Option **Sicherheitsschlüssel oder Passkey verwenden** an. Berühren Sie Ihren Schlüssel oder entsperren Sie Ihr Gerät, wenn Ihr Browser danach fragt.

Wenn Sie Ihren letzten Schlüssel entfernen und keine App gekoppelt ist, schaltet sich die Zwei-Faktor-Authentifizierung aus, und Ihre Wiederherstellungscodes funktionieren nicht mehr.

Ein Sicherheitsschlüssel fügt nur einen Schritt nach Ihrem Passwort hinzu. Ein Passkey ersetzt das Passwort und meldet Sie von allein an: @doc(security.passkeys) erklärt ihn.

## Ausschalten

Öffnen Sie auf **Sicherheit und Zugriff** die **Zwei-Faktor-Authentifizierung**, wählen Sie **Ausschalten** und bestätigen Sie dann.

:::warning
Beim Ausschalten werden die Kopplung mit Ihrer App und Ihre Wiederherstellungscodes verworfen. Ihr Passwort allein meldet Sie dann wieder an, es sei denn, Sie haben einen Sicherheitsschlüssel hinzugefügt: Er wird weiter verlangt, und Ihre Wiederherstellungscodes funktionieren weiter. Um sie erneut einzuschalten, koppeln Sie Ihre App von vorn.
:::

Monica schickt keine E-Mail, wenn Sie die Zwei-Faktor-Authentifizierung ein- oder ausschalten.
