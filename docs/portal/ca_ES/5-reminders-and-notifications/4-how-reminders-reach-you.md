---
id: reminders.how-they-work
title: Com t’arriben els recordatoris
description: Descobreix quan s’envia un recordatori, per què conserva el seu propi fus horari i què el pot retenir.
slug: com-t-arriben-els-recordatoris
section: recordatoris-i-notificacions
last_updated: 2026-09-29
---

# Com t’arriben els recordatoris

Quan exactament t’avisen, per quin canal, i què pot retenir un recordatori.

## Un recordatori i les seves dates

Un recordatori és una regla: «L’aniversari de Chandler, cada any el 8 d’abril, a les 9:00 hora de Nova York». Cada dia en què cau la regla és una data pròpia, que respons per separat. Un recordatori que es repeteix té moltes dates, i un recordatori que passa una sola vegada té una única data.

Monica no guarda totes les dates futures alhora. Cada nit planifica les dates que cauen en els mesos següents, 90 dies de manera predeterminada, i n’afegeix més a mesura que passa el temps. Per això els **Recordatoris** de la caixa forta mostren els pròxims mesos i no els pròxims deu anys.

Quan canvies el calendari d’un recordatori, Monica cancel·la les dates que havia planificat i en planifica de noves a partir de la regla nova. Les dates que ja has respost es queden com eren.

## El mateix dia

Una data venç a la seva hora local, al fus horari propi del recordatori. Cada pocs minuts, Monica envia tot el que ha vençut, una vegada per cada canal que has activat. Un recordatori per a les 9:00 arriba, doncs, a les 9:00, o uns minuts després.

No s’envia res abans del dia. Monica mai no t’avisa una setmana abans d’un aniversari: si vols temps per comprar un regal, afegeix un segon recordatori una setmana abans.

## Per què un recordatori conserva el seu fus horari

Cada recordatori es fixa al fus horari que vas triar quan el vas afegir, i el conserva. Si et mous de Nova York a Londres, el recordatori de l’aniversari de Chandler continua arribant a les 9:00 hora de Nova York, que són les 14:00 a Londres. Monica ho fa així perquè una data lligada a un lloc no es desplaci perquè hagis viatjat o canviat una configuració. Edita el recordatori per donar-li un altre fus horari.

## Quan un canal falla

Si un canal no accepta una notificació, Monica ho torna a provar, fins a tres intents en total de manera predeterminada. Si no passa res per aquell canal diverses vegades seguides, cinc de manera predeterminada, Monica desactiva el canal i t’envia un correu amb l’assumpte **Telegram s’ha desactivat**, o el nom del canal que ha fallat, i explica què ha respost. No es perd res: arregla la configuració, torna a activar el canal, i torna a lliurar notificacions. @doc(notifications.channels) mostra on.

Els nombres d’aquesta pàgina són valors predeterminats. Qui gestiona el Monica que fas servir els pot canviar.

## Hores de silenci i un resum diari

Monica pot retenir les notificacions durant les hores de silenci, com ara la nit, i enviar-les quan s’acaben aquestes hores. També pot plegar les notificacions d’un dia en un sol resum, enviat a l’hora que triïs, en comptes d’un missatge per a cadascuna.

Tots dos es configuren avui amb l’[API](/docs/api). Cap pantalla de l’aplicació els canvia encara.

## Què atura un recordatori

- **Respons la data.** Tot el que encara esperava enviar-se per a aquella data se suprimeix. @doc(reminders.answer) explica les respostes.
- **Esborres el recordatori.** No s’envia res més.
- **S’esborra el contacte.** Els seus recordatoris s’aturen amb ell.
- **La data que llegia desapareix.** Un recordatori d’aniversari s’atura quan s’esborra l’aniversari, i se’n pot construir un de nou quan tornes a escriure la data. També s’atura quan el camp surt de la plantilla del contacte, i torna a començar sol quan el camp torna.
- **Cap canal no està activat.** Monica continua registrant els teus recordatoris, i només els veus quan obres l’aplicació.

## Passos següents

- @doc(notifications.channels, "Tria com t’avisen").
- @doc(reminders.create, "Crea un recordatori").
