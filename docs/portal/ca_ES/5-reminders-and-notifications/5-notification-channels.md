---
id: notifications.channels
title: Tria com t’avisen
description: Activa o desactiva els canals de l’aplicació, el correu, Telegram i els missatges de text, i envia una prova per veure què arriba.
slug: canals-de-notificacio
section: recordatoris-i-notificacions
last_updated: 2026-10-29
---

# Tria com t’avisen

Un canal és una manera que té Monica d’arribar a tu. Cada recordatori que venç surt una vegada per cada canal que has activat, així que tries els canals una sola vegada, no per a cada recordatori.

Per veure’ls, obre la configuració i tria **Notificacions**.

::screenshot{label="La pantalla de configuració de Notificacions, amb A l’aplicació i Correu activats, cadascun amb un botó Envia una prova i una vista prèvia del que arriba" src="1-settings.notifications.index.webp"}

## Els canals

- **A l’aplicació.** Una targeta llisca a la part inferior dreta de la pàgina on siguis, i s’hi queda fins que la descartes. Només t’arriba mentre fas servir Monica. Està activat des del principi.
- **Correu.** Un correu per notificació, enviat a l’adreça amb què inicies la sessió. Està activat des del principi.
- **Telegram.** Un missatge en una conversa amb el bot de Monica.
- **Missatge de text.** Un missatge de text curt a un número de telèfon que indiques.

Telegram i els missatges de text només apareixen quan qui gestiona el teu Monica els ha configurat. Si no els veus, la teva instància no els ofereix.

Cada canal porta els recordatoris que venen, i el resum diari si n’has demanat un.

## Activa o desactiva un canal

Fes servir l’interruptor al costat del nom del canal. Monica desa el canvi a l’instant.

Quan un canal és l’únic que encara funciona, una nota a sota ho diu, perquè desactivar-lo vol dir que no t’arriba res. Encara el pots desactivar: Monica continua registrant els teus recordatoris, i els veus quan obres l’aplicació.

## Què no atura desactivar el correu

El canal Correu només porta recordatoris i el resum diari. Els correus sobre el teu compte sempre van a l’adreça amb què inicies la sessió, digui el que digui aquesta pantalla: enllaços per iniciar la sessió, canvis de contrasenya, avisos de seguretat, i el correu que diu que Monica ha desactivat un canal.

## Comprova que un canal funciona

Tria **Envia una prova** al canal. Monica diu **Hi ha un missatge de prova en camí.**, i n’envia un només per aquell canal. Si el canal el rebutja, Monica mostra què ha respost.

## Connecta Telegram

::::steps
:::step title="Inicia la connexió"
A **Telegram**, tria **Connecta Telegram**. Telegram obre una conversa amb el bot de Monica.
:::

:::step title="Inicia la conversa"
A Telegram, inicia la conversa amb el bot. El bot diu a Monica on ha d’enviar, així que no cal escriure res.
:::

:::step title="Comprova la connexió"
De tornada a **Notificacions**, Telegram diu **Connectat** i està activat per a tu. Tria **Envia una prova**.
:::
::::

Per enviar a una altra conversa de Telegram més tard, tria **Connecta una altra conversa**.

## Connecta un telèfon per als missatges de text

Un proveïdor de missatges de text accepta qualsevol número, fins i tot un d’erroni, així que Monica et demana que demostris que el número és teu abans d’enviar res.

::::steps
:::step title="Introdueix el número"
A **Missatge de text**, escriu el teu número a **Número de telèfon**, amb el seu prefix de país, com ara `+1 212 555 0120`.
:::

:::step title="Demana un codi"
Tria **Envia’m un codi**. Monica envia per missatge de text un codi de sis xifres al número.
:::

:::step title="Torna a escriure el codi"
A **El codi**, escriu el codi i tria **Confirmar**. De manera predeterminada, el codi funciona durant 10 minuts, i tens cinc intents. Si ha caducat o has esgotat els intents, tria **Envia un altre codi**: el codi nou substitueix l’antic. Pots demanar-ne un cada minut, i tres codis en total per a un mateix número.
:::

:::step title="Activa’l"
Activa el canal i després tria **Envia una prova**.
:::
::::

:::warning
Fes servir un número que sigui només teu. Qualsevol persona que pugui llegir els missatges que hi arriben llegirà tot el que Monica et diu.
:::

## Treu un número o una conversa de Telegram

Quan canvies de telèfon, o deixes de fer servir Telegram, tria **Treu la configuració** sota el canal. Monica et demana que ho confirmis, i després esborra el número o oblida la conversa i desactiva el canal. No s’hi envia res més, ni tan sols una notificació que esperava. Per tornar a fer servir el canal, configura’l des del principi.

Si els missatges de text ja no s’ofereixen al teu compte, l’avís que diu que el teu número es conserva ofereix **Treu el número**.

## Quan Monica desactiva un canal

Si no passa res per un canal diverses vegades seguides, Monica el desactiva i t’envia un correu per dir-t’ho. El canal llavors diu **Desactivat després de deixar de funcionar**, amb el que ha respost. Arregla’n la causa, com ara un número de telèfon que ha canviat, i torna’l a activar. @doc(reminders.how-they-work) explica els reintents.

## Hores de silenci i un resum diari

Retenir les notificacions a la nit, o plegar les notificacions d’un dia en un sol resum, es configura avui amb l’[API](/docs/api). Aquesta pantalla no ho canvia encara.

## Passos següents

- @doc(notifications.inbox, "Llegeix les notificacions a l’aplicació").
- @doc(reminders.create, "Crea un recordatori") per provar els teus canals.
