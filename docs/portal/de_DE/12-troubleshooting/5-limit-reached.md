---
id: troubleshoot.limit-reached
title: Ich habe eine Grenze erreicht
description: Finden Sie die Grenze, die Monica nennt, wenn es sich weigert, einen Tresor, einen Kontakt oder eine Datei hinzuzufügen, und sehen Sie, was Sie dagegen tun können.
slug: ich-habe-eine-grenze-erreicht
section: fehlerbehebung
last_updated: 2026-09-29
---

# Ich habe eine Grenze erreicht

Monica weigert sich, etwas hinzuzufügen, und nennt eine Grenze. Die meisten Grenzen gehören zum kostenlosen Tarif auf monicahq.com. Eine Instanz, die jemand auf dem eigenen Server betreibt, hat keine davon, außer der Größe einer einzelnen Datei und dem Tempo der Anfragen. @doc(reference.limits) listet jede Zahl auf.

Nichts, was bereits in Ihrem Konto ist, wird entfernt, wenn Sie eine Grenze erreichen. Monica weigert sich nur, das Nächste hinzuzufügen.

## Der kostenlose Tarif umfasst 1 Tresor

Sie haben versucht, einen zweiten Tresor zu erstellen. Der kostenlose Tarif auf monicahq.com umfasst einen. Holen Sie sich den vollen Zugang unter **Abrechnung** in Ihren Einstellungen, oder behalten Sie alle im Tresor, den Sie haben. @doc(vaults.introduction) erklärt, wann ein zweiter Tresor hilft.

## Der kostenlose Tarif umfasst 30 Kontakte über alle Tresore hinweg

Sie haben versucht, einen Kontakt über den kostenlosen Tarif hinaus hinzuzufügen. Teilkontakte und der Kontakt, der Sie selbst darstellt, zählen nicht. Sie können:

- den vollen Zugang unter **Abrechnung** in Ihren Einstellungen holen;
- jemanden stattdessen als @doc(contacts.add, "Teilkontakt") hinzufügen, wenn ein Name alles ist, was Sie brauchen;
- doppelt erfasste Personen zusammenführen, wie @doc(duplicates.merge) zeigt.

## Diese Datei würde das Konto über den erlaubten Speicherplatz hinausbringen.

Fotos und Dateien zählen zum Speicherplatz Ihres Kontos: 100 MB im kostenlosen Tarif und mehr mit vollem Zugang. Entfernen Sie Fotos oder Dateien, die Sie nicht mehr brauchen, oder holen Sie sich den vollen Zugang.

## Eine Datei ist zu groß

Eine einzelne Datei darf standardmäßig bis zu 10 MB groß sein und das Foto einer Person bis zu 5 MB. Verkleinern Sie die Datei, bevor Sie sie hochladen.

## Zu viele Anfragen

Ein Skript, ein Telefon oder ein Assistent hat in Ihrem Namen mehr als 60 Anfragen in einer Minute gesendet. Die API und die Telefonsynchronisierung teilen sich dieses Kontingent. Warten Sie eine Minute und drosseln Sie dann das Skript. Die [API-Referenz](/docs/api) erklärt, wie Sie das Tempo der Anfragen regeln.

## Wenn die Zahlen anders sind

Die Person, die Ihr Monica betreibt, kann andere Grenzen festlegen. Tut sie das, nennt die Meldung, die Sie sehen, die Zahl, die für Sie gilt.
