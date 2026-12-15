---
id: admin.accounts
title: Konten verwalten
description: Finden Sie ein Konto im Verwaltungsbereich, ändern Sie sein Speicherlimit oder seinen lebenslangen Zugang, hindern Sie seinen Inhaber an der Anmeldung, legen Sie einen Funktionsschalter dafür um oder löschen Sie es endgültig.
slug: konten-verwalten
section: eigene-instanz-betreiben
last_updated: 2026-12-05
---

# Konten verwalten

Im Verwaltungsbereich können Sie jedes Konto auf Ihrer Instanz finden und darauf einwirken. Diese Seite geht jede Möglichkeit durch und sagt, was sie für die Person ändert, der das Konto gehört.

*Für Administratoren einer Instanz.*

Sie sehen, was ein Konto ist, nie, was in seinen Tresoren liegt. @doc(admin.overview) erklärt diese Grenze. Alles, was Sie hier tun, wird mit Ihrem Namen im Administratorprotokoll festgehalten.

## Ein Konto finden

Wählen Sie im Verwaltungsbereich **Konten**. Die Liste zeigt jedes Konto, das neueste zuerst, standardmäßig 20 pro Seite. Jede Zeile nennt den Namen und die Adresse der Person, den Tag, an dem sie beigetreten ist, und „deaktiviert“ oder „gelöscht“, wenn das zutrifft.

Geben Sie einen Teil einer Adresse oder eines Namens bei **Adresse oder Name** ein und wählen Sie dann **Nachsehen**. Die Liste lässt sich weiter eingrenzen:

- **Status**: Konten, die sich anmelden können, deaktivierte, solche, deren Person gelöscht wurde, oder solche ohne eine Person.
- **Beigetreten**: die letzten 7 Tage, 30 Tage oder 12 Monate.
- **Funktionsschalter**: Konten, für die ein bestimmter Funktionsschalter eingeschaltet ist.
- **Zugang**: wie das Konto das volle Produkt besitzt. Dieser Filter fehlt auf einer selbst gehosteten Instanz, die niemandem etwas berechnet.

**Leeren** bringt die ganze Liste zurück. Wählen Sie einen Namen, um das Konto zu öffnen.

## Die Seite des Kontos lesen

**Das Konto** zeigt, wann es erstellt wurde, wie viele Tresore und Kontakte es enthält und wo es läuft. **Die Person** zeigt ihren Namen, ihre Adresse und ob sie bestätigt ist, wie sie sich anmeldet, ob die Zwei-Faktor-Authentifizierung eingeschaltet ist und wann sie sich zuletzt angemeldet hat.

Auf einer Instanz, die Menschen etwas berechnet, ergänzt der Bereich **Abrechnung**, wofür das Konto bezahlt. Eine selbst gehostete Instanz zeigt es nicht.

:::note
Eine Instanz gilt nur dann als selbst gehostet, wenn `MONICA_SELF_HOSTED` eingeschaltet ist, und standardmäßig ist es aus. Bis Sie es einschalten, misst Ihre Instanz den Speicher und zeigt die Abrechnungsbildschirme. Siehe @doc(hosting.configuration).
:::

Wenn das Konto Ihr eigenes ist, sagt ein Hinweis es. Sie können Ihr eigenes Speicherlimit und Ihren lebenslangen Zugang ändern, sich von hier aus aber nicht deaktivieren oder löschen.

## Das Speicherlimit ändern

Unter **Limits und Zugang** zeigt die Zeile **Speicher**, wie viel das Konto belegt und, falls es eines hat, sein Limit.

::::steps
:::step title="Das Formular öffnen"
Wählen Sie **Limit ändern**.
:::

:::step title="Das Limit eingeben"
Geben Sie das neue Limit bei **Limit in Bytes** ein. Lassen Sie es leer, wenn es überhaupt kein Limit geben soll.
:::

:::step title="Speichern"
Wählen Sie **Limit speichern**.
:::
::::

Ein Limit unter dem, was das Konto bereits belegt, löscht nichts. Es lehnt den nächsten Upload ab, bis das Konto wieder unter dem Limit liegt. @doc(reference.limits) listet die Limits auf, mit denen ein Konto beginnt.

Auf einer selbst gehosteten Instanz wird kein Konto gemessen. Die Zeile lautet „ohne Grenze“, und obwohl die Schaltfläche da ist, wird eine gespeicherte Zahl nicht angewendet.

## Lebenslangen Zugang erteilen oder entziehen

Lebenslanger Zugang gibt einem Konto das volle Produkt, ohne Zahlung und ohne Rechnung, als wäre der Einmalkauf getätigt worden.

Wählen Sie in der Zeile **Lebenslanger Zugang** die Option **Lebenslangen Zugang erteilen**, dann **Erteilen**. Er gilt sofort.

Um ihn zurückzunehmen, wählen Sie **Lebenslangen Zugang entziehen**, dann **Entziehen**. Das Konto kehrt zum kostenlosen Tarif zurück. Wurde der Zugang gekauft, bleibt die Bestellung im Protokoll, als erstattet markiert. Nichts wird gelöscht.

Auf einer selbst gehosteten Instanz gelten die Grenzen des kostenlosen Tarifs für niemanden, die Schaltflächen sind also da, aber das Erteilen ändert für die Person nichts.

## Ein Konto deaktivieren

Das Deaktivieren hindert eine Person daran, Monica zu nutzen, ohne etwas zu löschen. Nutzen Sie es, wenn Sie jemanden aussperren müssen und ihn vielleicht wieder hineinlassen möchten.

:::warning
Das Deaktivieren sperrt die Person sofort aus, auf jedem Gerät und mit jedem Schlüssel. Nichts wird gelöscht, und Sie können es jederzeit rückgängig machen.
:::

Wählen Sie unter **Dieses Konto deaktivieren** die Option **Konto deaktivieren**, dann **Person deaktivieren**. Ab diesem Moment gilt:

- Die Person kann sich nicht anmelden, weder mit einem Passwort, einem per E-Mail gesendeten Link, einem Passkey noch über einen Anbieter wie Google.
- Eine Sitzung, die sie geöffnet hat, endet bei ihrem nächsten Klick und leitet sie zur Anmeldeseite.
- Ihre @doc(security.api-keys, "API-Schlüssel") werden abgelehnt. Das schließt Geräte ein, die Kontakte über CardDAV synchronisieren, da sie einen API-Schlüssel verwenden.
- Ihre @doc(security.assistants, "verbundenen Assistenten") und @doc(security.mobile-app, "die mobile App") werden abgelehnt.

Ihre Tresore, Kontakte, API-Schlüssel und Verbindungen bleiben alle, wo sie sind. Keiner davon wird widerrufen.

Um es rückgängig zu machen, öffnen Sie das Konto, wählen **Konto reaktivieren** und dann **Person reaktivieren**. Die Person kann sich wieder anmelden, und ihre Schlüssel und Verbindungen funktionieren wie zuvor.

## Einen Funktionsschalter für ein Konto umlegen

Der Abschnitt **Funktionsschalter** auf der Seite des Kontos listet jeden Funktionsschalter mit **Einschalten** oder **Abschalten** auf. Ein hier umgelegter Funktionsschalter gilt nur für dieses Konto, bis jemand ihn für alle Konten umlegt. @doc(admin.flags) erklärt, wofür Funktionsschalter da sind.

## Ein Konto löschen

Das Löschen entfernt das Konto und alles darin: jeden Tresor, jeden Kontakt, jede gespeicherte Datei, jeden API-Schlüssel und jede Sitzung. Auf einer Instanz, die Menschen etwas berechnet, wird zuerst ein laufendes Abonnement beendet, und die bereits bezahlten Tage werden nicht erstattet.

Sie können jedes Konto außer Ihrem eigenen löschen. Wie Sie Ihres löschen, steht unter @doc(account.delete).

:::warning
Das Löschen eines Kontos lässt sich nicht rückgängig machen. Danach kann nichts mehr wiederhergestellt werden, weder von Ihnen noch von der Person. Wenn Sie jemanden nur aussperren müssen, deaktivieren Sie stattdessen das Konto.
:::

::::steps
:::step title="Die Bestätigung öffnen"
Wählen Sie am Ende der Seite des Kontos unter **Dieses Konto löschen** die Option **Konto löschen**.
:::

:::step title="Die Adresse eingeben"
Geben Sie bei **E-Mail-Adresse** die Adresse des Kontos genau so ein, wie der Dialog sie zeigt, zum Beispiel `rachel.green@fortunata.example`. Großbuchstaben spielen keine Rolle. Ist niemand auf dem Konto, fragt der Dialog stattdessen nach der **Kontonummer**.
:::

:::step title="Bestätigen"
Wählen Sie **Das Konto löschen**. Sie kehren zur Liste zurück, mit der Meldung „Das Konto ist gelöscht.“
:::
::::

Das Administratorprotokoll behält die Nummer des Kontos und sonst nichts darüber, wem es gehörte. Geht etwas schief, zum Beispiel weil Stripe nicht erreichbar ist, um das Abonnement zu beenden, wird nichts gelöscht, und der Dialog fordert Sie auf, es erneut zu versuchen.
