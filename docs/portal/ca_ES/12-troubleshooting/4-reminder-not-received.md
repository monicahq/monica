---
id: troubleshoot.reminder-not-received
title: Un recordatori no ha arribat
description: Fes les comprovacions per ordre, de la data i el fus horari del recordatori fins als teus canals, per trobar per què no ha arribat.
slug: un-recordatori-no-ha-arribat
section: resolucio-de-problemes
last_updated: 2026-09-29
---

# Un recordatori no ha arribat

Fes aquestes comprovacions per ordre. Cadascuna diu on mirar. @doc(reminders.how-they-work) explica tot el camí d’un recordatori fins a la teva safata d’entrada.

## 1. El recordatori hi és i està actiu?

Obre la pàgina del contacte i després **Tots els recordatoris sobre …** a la part inferior del quadre **Recordatoris**. Obre el recordatori.

- **La seva pàgina diu que està aturat**, per exemple **No s’envia res mentre el registre estigui esborrat** o **Aquest recordatori no té cap data per seguir**. El seu contacte s’ha esborrat, o la data que llegia s’ha buidat o s’ha tret de la plantilla. @doc(reminders.answer) llista cada cas i què fer.
- **La data encara no apareix a la llista.** Monica planifica cada nit les dates dels propers mesos. Un recordatori que acabes d’afegir per a un dia llunyà pot no mostrar encara la data.

## 2. La data ja s’ha respost?

Quan una data es marca com a **Me’n vaig recordar** o **Me’n vaig oblidar**, ja no s’envia res més per a aquesta data. Mira a l’**Història** del recordatori.

## 3. Era el dia i l’hora correctes?

Un recordatori arriba el seu dia, a la seva hora local, al seu propi fus horari, i mai abans. Un recordatori fixat a les 9:00 a Nova York arriba a les 15:00 a París. Obre el recordatori amb **Edita** per veure’n el **Fus horari**, com explica @doc(reminders.create).

## 4. Hi ha un canal activat i que funciona?

Obre la configuració i tria **Notificacions**.

- **Tots els canals estan desactivats.** Monica registra el recordatori però no envia res. Activa’n un.
- **Un canal diu que s’ha desactivat.** No hi ha arribat res diverses vegades seguides, de manera que Monica ha deixat de fer-lo servir i t’ha enviat un correu. Soluciona’n la causa i torna’l a activar. Consulta @doc(notifications.channels).
- **Tria Envia una prova** en un canal. Si la prova arriba, el canal funciona.

## 5. S’ha enviat?

A la configuració, tria **Registres** i després **Correus enviats**. Un correu de recordatori apareix amb el text del recordatori. Si hi és, el problema és entre Monica i la teva safata d’entrada: consulta @doc(troubleshoot.no-email).

També pots enviar-te’n ara una còpia: als **Recordatoris** de la caixa forta, tria **Més** al recordatori i després **Envia’m una prova**.

## 6. Hores de silenci i resum diari

Si has fixat hores de silenci o un resum diari a través de l’API, un recordatori pot esperar fins que acabin les hores de silenci, o arribar dins del resum a l’hora que has triat.

## Per a qui gestiona la instància

Els recordatoris necessiten que dues coses s’executin tot el temps:

- **El planificador**, cada minut. Planifica les dates cada nit, i envia el que toca cada cinc minuts.
- **Un treballador de cua** que serveixi les cues `high` i `low`.

Si el planificador no s’executa, no s’envia mai cap recordatori, i els missatges de prova continuen funcionant, cosa que fa fàcil no adonar-se’n.
