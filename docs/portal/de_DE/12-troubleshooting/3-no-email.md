---
id: troubleshoot.no-email
title: Ich erhalte keine E-Mails
description: Prüfen Sie Ihren Spam-Ordner, Ihre Adresse und das Protokoll „Gesendete E-Mails“, um herauszufinden, warum eine Anmelde-, Passwort- oder Erinnerungs-E-Mail nicht angekommen ist.
slug: ich-erhalte-keine-e-mails
section: fehlerbehebung
last_updated: 2026-12-20
---

# Ich erhalte keine E-Mails

Eine E-Mail, die Sie von Monica erwartet haben, ist nicht angekommen: ein Anmeldelink, ein Passwortlink, eine Bestätigung oder eine Erinnerung.

## Auf Ihrer Seite prüfen

1. **Warten Sie eine Minute.** E-Mails können einen Moment brauchen.
2. **Sehen Sie in Ihrem Spam-Ordner nach** und in jedem anderen Ordner, in den Ihr E-Mail-Programm Nachrichten sortiert.
3. **Prüfen Sie die Adresse.** Öffnen Sie Ihre Einstellungen und wählen Sie **Profil**. Monica schreibt an die dort angezeigte Adresse, und nur an diese.
4. **Fordern Sie erneut an.** Ein neuer Link ersetzt den alten, öffnen Sie also die neueste E-Mail.

## Prüfen, ob Monica sie gesendet hat

Können Sie sich anmelden, öffnen Sie Ihre Einstellungen, wählen Sie **Protokoll** und sehen Sie sich **Gesendete E-Mails** an. @doc(account.logs) erklärt es.

- **Die E-Mail ist als „Zugestellt“ aufgelistet.** Ihr E-Mail-Anbieter hat sie angenommen. Sehen Sie noch einmal im Spam nach oder fragen Sie Ihren E-Mail-Anbieter.
- **Sie ist als „Nicht zustellbar“ aufgelistet.** Sie konnte nicht zugestellt werden. Prüfen Sie die Adresse in Ihrem Profil.
- **Sie ist als „Unterwegs“ aufgelistet.** Monica hat sie gesendet. Manche Instanzen erfahren nie, was danach geschah, daher kann das so bleiben, auch bei einer E-Mail, die angekommen ist.
- **Sie ist gar nicht aufgelistet.** Sie wurde nie gesendet. Der nächste Abschnitt ist für die Person, die Ihr Monica betreibt.

## Für die Person, die die Instanz betreibt

Geht überhaupt keine E-Mail hinaus, prüfen Sie diese Punkte der Reihe nach:

1. **Ein Queue-Worker läuft und bedient die Queues `high` und `low`.** Jede E-Mail, die Monica sendet, wartet in der Queue `high`, außer der Testnachricht eines Benachrichtigungskanals, die sofort gesendet wird, und der täglichen Zusammenfassung und der E-Mail In Kontakt bleiben, die aus der Queue `low` kommen. Ohne einen Worker, der diese Queues abarbeitet, wird nichts gesendet.
2. **Ein Mail-Dienst ist konfiguriert.** Prüfen Sie die Mail-Einstellungen der Instanz, in der Umgebung oder auf dem Konfigurationsbildschirm des Administrators.
3. **Der Mailer schreibt nicht ins Protokoll.** Beim Mailer `log` werden E-Mails ins Anwendungsprotokoll geschrieben, statt gesendet zu werden. Das ist auf einem Entwicklungsrechner nützlich und im Betrieb nie das, was Sie wollen.

Eine Erinnerungs-E-Mail braucht außerdem, dass der Scheduler jede Minute läuft, wie @doc(troubleshoot.reminder-not-received) erklärt.

Auf monicahq.com kontaktieren Sie uns, wenn eine erwartete E-Mail immer wieder ausbleibt.
