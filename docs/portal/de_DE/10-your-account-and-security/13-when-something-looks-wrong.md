---
id: security.suspicious-activity
title: Eine E-Mail sagt, jemand habe sich angemeldet
description: Finden Sie den Betreff einer Sicherheits-E-Mail von Monica, erfahren Sie, was sie bedeutet, und sehen Sie, was zu tun ist, wenn die Anmeldung nicht von Ihnen kam.
slug: wenn-etwas-verdaechtig-aussieht
section: ihr-konto-und-die-sicherheit
last_updated: 2026-10-29
---

# Eine E-Mail sagt, jemand habe sich angemeldet

Monica schickt Ihnen eine E-Mail, wenn etwas mit dem Weg in Ihr Konto geschieht. Meistens waren Sie es selbst. Diese Seite hilft Ihnen, das zu unterscheiden, und sagt, was zu tun ist, wenn Sie es nicht waren. Suchen Sie unten den Betreff der E-Mail, die Sie erhalten haben.

## Fehlgeschlagener Anmeldeversuch bei Ihrem Monica-Konto

Jemand hat Ihre Adresse und ein falsches Passwort eingegeben. Wenn Sie es waren, ignorieren Sie es. Wenn nicht, kennt jemand Ihre Adresse und rät: @doc(security.password, "Ändern Sie Ihr Passwort") in eines, das Sie nirgendwo sonst verwenden, und @doc(security.two-factor, "schalten Sie die Zwei-Faktor-Authentifizierung ein").

## Sie haben sich ohne Passwort bei Monica angemeldet

Jemand hat einen an Ihre Adresse gesendeten Anmeldelink verwendet. Wenn Sie es nicht waren, hat die Person möglicherweise Zugriff auf Ihr Postfach. Sichern Sie zuerst Ihr E-Mail-Konto und ändern Sie dann Ihr Monica-Passwort.

## Sie haben sich mit einem Passkey bei Monica angemeldet

Ein Passkey hat sich angemeldet. Wenn Sie es nicht waren, entfernen Sie die Passkeys, die Sie nicht kennen, wie @doc(security.passkeys) zeigt, und ändern Sie Ihr Passwort.

## Sie haben sich mit Google bei Monica angemeldet

Der Name des Dienstes wechselt: GitHub, Google, Apple, Microsoft, Facebook oder ein anderer Dienst, den Ihr Monica anbietet. Wenn Sie es nicht waren, sichern Sie Ihr Konto bei diesem Dienst und trennen Sie ihn dann von Monica, wie @doc(signin.provider) zeigt.

## Eine Anmeldung von einem neuen Ort bei Ihrem Monica-Konto

Bei Ihrem Konto hat sich jemand von einer Internetadresse aus angemeldet, die Monica bei Ihrer letzten Anmeldung nicht gesehen hatte. Monica vergleicht nur diese Adresse mit der vorherigen: Es weiß nichts über das Gerät oder das Land. Eine Reise, ein VPN, ein neues Telefon oder sogar ein Wechsel Ihrer Adresse durch Ihren Internetanbieter können das auslösen, deshalb ist es oft nichts. Wenn Sie die Uhrzeit nicht erkennen, ändern Sie Ihr Passwort.

## Ihrem Monica-Konto wurde ein Passkey hinzugefügt oder daraus entfernt

Wenn Sie es nicht getan haben, könnte jemand anderes auf Ihr Konto zugegriffen haben. Ändern Sie jetzt Ihr Passwort und entfernen Sie jeden Passkey, den Sie nicht kennen.

## Ein Passwort wurde festgelegt, geändert oder entfernt

Die Betreffzeilen lauten **Für Ihr Monica-Konto wurde ein Passwort festgelegt**, **Ihr Monica-Passwort wurde geändert** und **Ihr Monica-Passwort wurde entfernt**. Wenn Sie es nicht getan haben, @doc(signin.forgot-password, "fordern Sie sofort einen Link an, um ein neues Passwort zu wählen"), und prüfen Sie Ihre Passkeys und verbundenen Dienste.

## Google wurde von Ihrem Monica-Konto getrennt

Ein Dienst meldet Sie nicht mehr an. Sonst hat sich nichts geändert. Wenn Sie es nicht getan haben, verbinden Sie ihn in Ihren Sicherheitseinstellungen erneut.

## Ihr Konto sichern

Wenn Sie glauben, dass jemand anderes auf Ihr Konto zugegriffen hat:

1. @doc(security.password, "Ändern Sie Ihr Passwort") in eines, das Sie nirgendwo sonst verwenden.
2. Öffnen Sie in **Sicherheit und Zugriff** die **Geräte** unter **Wo Sie angemeldet sind** und entfernen Sie jedes Gerät, das Sie nicht kennen. Es wird bei seiner nächsten Anfrage aufgefordert, sich erneut anzumelden. Um alle Sitzungen außer der, die Sie gerade verwenden, zu beenden, wählen Sie **Überall sonst abmelden** und geben Sie Ihr Passwort ein.
3. Entfernen Sie am selben Ort jeden Passkey, jeden API-Schlüssel und jeden verbundenen Assistenten, den Sie nicht kennen.
4. @doc(security.two-factor, "Schalten Sie die Zwei-Faktor-Authentifizierung ein").
5. Lesen Sie @doc(account.logs, "Ihr Aktivitätsprotokoll"), um zu sehen, was getan wurde.
