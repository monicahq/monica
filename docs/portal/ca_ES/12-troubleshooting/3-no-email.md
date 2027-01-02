---
id: troubleshoot.no-email
title: No rebo correus electrònics
description: Revisa la carpeta de correu brossa, l’adreça i el registre Correus enviats per saber per què no ha arribat un correu d’inici de sessió, de contrasenya o de recordatori.
slug: no-rebo-correus
section: resolucio-de-problemes
last_updated: 2026-12-20
---

# No rebo correus electrònics

Un correu que esperaves de Monica no ha arribat: un enllaç d’inici de sessió, un enllaç de contrasenya, una confirmació o un recordatori.

## Comprova pel teu costat

1. **Espera un minut.** Els correus poden trigar un moment.
2. **Mira a la carpeta de correu brossa**, i a qualsevol altra carpeta on el teu programa de correu classifiqui els missatges.
3. **Comprova l’adreça.** Obre la configuració i tria **Perfil**. Monica escriu a l’adreça que hi apareix, i només a aquesta.
4. **Torna’l a demanar.** Un enllaç nou substitueix l’antic, així que obre el correu més recent.

## Comprova si Monica l’ha enviat

Si pots iniciar la sessió, obre la configuració, tria **Registres** i mira **Correus enviats**. @doc(account.logs) ho explica.

- **El correu apareix com a Entregat.** El teu proveïdor de correu l’ha acceptat. Torna a mirar a la carpeta de correu brossa, o pregunta al teu proveïdor de correu.
- **Apareix com a Retornat.** No s’ha pogut lliurar. Comprova l’adreça del teu perfil.
- **Apareix com a En camí.** Monica l’ha enviat. Algunes instàncies no saben mai què ha passat després, de manera que això es pot quedar així fins i tot per a un correu que ha arribat.
- **No apareix gens.** No s’ha enviat mai. La secció següent és per a qui gestiona el teu Monica.

## Per a qui gestiona la instància

Quan no surt cap correu, comprova això, per ordre:

1. **Hi ha un treballador de cua en marxa, i serveix les cues `high` i `low`.** Cada correu que envia Monica espera a la cua `high`, tret del missatge de prova d’un canal de notificació, que surt a l’instant, i del resum diari i del correu Mantenir el contacte, que surten de la cua `low`. Sense un treballador que processi aquestes cues, no s’envia res.
2. **Hi ha un servei de correu configurat.** Comprova la configuració de correu de la instància, a l’entorn o a la pantalla de configuració de l’administrador.
3. **El sistema d’enviament de correu no escriu al registre.** Amb el sistema `log`, els correus s’escriuen al registre de l’aplicació en lloc d’enviar-se. Això és útil en una màquina de desenvolupament, i mai és el que vols en ús.

Un correu de recordatori també necessita que el planificador s’executi cada minut, com explica @doc(troubleshoot.reminder-not-received).

A monicahq.com, contacta amb nosaltres si un correu que esperes continua sense arribar.
