---
id: security.assistants
title: Ihre verbundenen Apps verwalten
description: Sehen Sie jede App, der Sie den Zugriff auf Ihr Konto erlaubt haben, die Monica-App auf einem Telefon oder einen KI-Assistenten, und trennen Sie die, die Sie nicht mehr verwenden.
slug: verbundene-apps
section: ihr-konto-und-die-sicherheit
last_updated: 2026-12-10
---

# Ihre verbundenen Apps verwalten

Manche Apps greifen auf Ihr Konto zu, indem sie Sie bitten, sich anzumelden und sie zu genehmigen, statt mit einem API-Schlüssel: die Monica-App auf Ihrem Telefon oder ein KI-Assistent wie Claude oder ChatGPT. Jede Genehmigung ist eine Verbindung. Die App handelt in Ihrem Namen, bis sie sich abmeldet, 30 Tage lang nicht verwendet wird oder Sie sie trennen.

Jede App meldet sich auf dieselbe Weise an. Monica öffnet ihre Anmeldeseite, Sie melden sich an wie immer, dann zeigt Monica **Verbinden**, gefolgt vom Namen der App, mit der Adresse, zu der es Sie zurückschickt. Wählen Sie **Zulassen** nur, wenn Sie die Verbindung selbst gestartet haben, denn eine App benennt sich selbst. Monica fragt das jedes Mal, wenn sich eine App verbindet, auch bei einer, die Sie schon einmal zugelassen haben.

Wie Sie die App auf Ihrem Telefon verbinden, lesen Sie unter @doc(security.mobile-app). Die [MCP-Anleitung](/docs/mcp) erklärt, wie Sie einen Assistenten verbinden.

## Ihre verbundenen Apps ansehen

Öffnen Sie Ihre Einstellungen und wählen Sie **Sicherheit und Zugriff**. Öffnen Sie unter **Was in Ihrem Namen handelt** **Verbundene Apps**. Sie führen jede Verbindung auf, die neueste zuerst. Ihr Telefon erscheint zum Beispiel als **Pixel 9**, gefolgt von **Monica for mobile**, dem, was es darf, wann es sich verbunden hat und wann es zuletzt verwendet wurde. Ein Assistent erscheint unter seinem eigenen Namen. Wenn nichts verbunden ist, steht dort **Keine App verbunden**.

Jede Anmeldung ist eine eigene Verbindung. Zwei Telefone sind zwei Zeilen, und ein Assistent, den Sie zweimal verbunden haben, sind auch zwei Zeilen. Eine App, die stattdessen einen API-Schlüssel verwendet, steht unter **API-Schlüssel**. Lesen Sie @doc(security.api-keys).

:::note
Ein Assistent, den Sie verbunden haben, bevor Verbindungen aufgelistet wurden, erscheint als eine Zeile für seinen gesamten Zugriff. Er funktioniert weiter, und wenn Sie ihn trennen, endet der gesamte Zugriff.
:::

## Eine App trennen

Tun Sie das, wenn Sie ein Telefon verlieren, verkaufen oder einen Assistenten nicht mehr verwenden.

:::warning
Die App verliert den Zugriff sofort und muss Sie erneut fragen, bevor sie zurückkommen kann.
:::

::::steps
:::step title="Beginnen"
Wählen Sie bei der App **Trennen**.
:::

:::step title="Bestätigen"
Monica sagt, dass die App sofort den Zugriff verliert und Ihre anderen Verbindungen bleiben, wie sie sind. Wählen Sie **Trennen**. Monica bittet Sie zuerst zu bestätigen, dass Sie es sind.
:::
::::

Monica sagt, dass die App getrennt ist. Ihre anderen Telefone, Ihre Assistenten und Ihre API-Schlüssel funktionieren weiter. Sich in der App abzumelden bewirkt dasselbe für diese eine Verbindung.

## Wenn ein Assistent ein Problem meldet

Wenn ein Werkzeug von Monica ausfällt, fehlt oder einen Assistenten in die Irre führt, kann der Assistent einen Bericht an die Administratoren Ihres Monica senden, damit diese das Werkzeug reparieren können. Er wird gebeten, Ihre Anfrage in eigenen Worten zu beschreiben und Namen, Daten und andere Angaben aus Ihren Tresoren wegzulassen. Der Bericht nennt, von welchem Konto er stammt.

Jeder Bericht erscheint in Ihrem Kontoprotokoll, und der Aufruf erscheint in Ihrer Integrationsaktivität.

## Sehen, was eine App oder ein Schlüssel getan hat

Öffnen Sie Ihre Einstellungen, wählen Sie **Sicherheit und Zugriff**, öffnen Sie **Verbundene Apps** und wählen Sie dann **Integrationsaktivität ansehen**. Sie führt jede Anfrage auf, die ein API-Schlüssel, eine verbundene App oder ein Assistent an Ihr Konto gestellt hat, die neueste zuerst, auch das, was nur gelesen wurde, und das, was Monica abgelehnt hat. Wählen Sie **Aktivität** neben einem Schlüssel oder einer App, um nur deren Anfragen zu sehen.

Jede Anfrage nennt, welcher Schlüssel oder welche App sie gestellt hat, was angefragt wurde, wie sie endete und wie lange sie dauerte. Klappen Sie sie auf, um die Internetadresse zu sehen, von der sie kam, und die Änderungen, die sie vorgenommen hat, die auch in @doc(account.logs) erscheinen. Wenn Sie eine App oder einen Schlüssel entfernt haben, bleibt der Name hier erhalten, markiert als **Nicht mehr verbunden**.

Monica speichert nur die Kennungen der Datensätze, die eine Anfrage genannt hat, nie, was sie gesendet oder erhalten hat. Anfragen werden nach 90 Tagen entfernt oder nach dem Zeitraum, den Ihre Instanz festlegt.
