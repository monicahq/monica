---
id: notifications.channels
title: Elegir cómo se le avisa
description: Active o desactive los canales de la aplicación, el correo, Telegram y los mensajes de texto, y envíe una prueba para ver qué llega.
slug: canales-de-notificacion
section: recordatorios-y-notificaciones
last_updated: 2026-10-29
---

# Elegir cómo se le avisa

Un canal es una manera de que Monica le localice. Todo recordatorio que vence sale una vez por cada canal que haya activado, así que elige sus canales una sola vez, no para cada recordatorio.

Para verlos, abra sus ajustes y elija **Notificaciones**.

::screenshot{label="La pantalla de ajustes Notificaciones, con En la aplicación y Correo activados, cada uno con un botón Enviar una prueba y una vista previa de lo que llega" src="1-settings.notifications.index.webp"}

## Los canales

- **En la aplicación.** Una tarjeta se desliza hasta la esquina inferior derecha de la página en la que esté y permanece hasta que la descarte. Solo le llega mientras usa Monica. Está activado desde el principio.
- **Correo.** Un correo por cada notificación, enviado a la dirección con la que inicia sesión. Está activado desde el principio.
- **Telegram.** Un mensaje en una conversación con el bot de Monica.
- **Mensaje de texto.** Un mensaje de texto corto a un número de teléfono que indique.

Telegram y los mensajes de texto aparecen solo cuando quien administra su Monica los ha configurado. Si no los ve, su instancia no los ofrece.

Cada canal lleva los recordatorios que vencen y el resumen diario, si lo ha pedido.

## Activar o desactivar un canal

Use el interruptor junto al nombre del canal. Monica guarda el cambio de inmediato.

Cuando un canal es el único que sigue funcionando, una nota bajo él lo indica, porque desactivarlo significa que no le llega nada en absoluto. Aun así puede desactivarlo: Monica sigue registrando sus recordatorios y usted los ve cuando abre la aplicación.

## Lo que desactivar el correo no detiene

El canal Correo lleva solo los recordatorios y el resumen diario. Los correos sobre su cuenta van siempre a la dirección con la que inicia sesión, diga lo que diga esta pantalla: enlaces de inicio de sesión, cambios de contraseña, avisos de seguridad y el correo que dice que Monica desactivó un canal.

## Comprobar que un canal funciona

Elija **Enviar una prueba** en el canal. Monica dice **Un mensaje de prueba va en camino** y envía uno solo por ese canal. Si el canal lo rechaza, Monica muestra lo que respondió.

## Conectar Telegram

::::steps
:::step title="Inicie la conexión"
En **Telegram**, elija **Conectar Telegram**. Telegram abre una conversación con el bot de Monica.
:::

:::step title="Inicie la conversación"
En Telegram, inicie la conversación con el bot. El bot le dice a Monica adónde enviar, así que no hay nada que escribir.
:::

:::step title="Compruebe la conexión"
De vuelta en **Notificaciones**, Telegram dice **Conectado** y está activado para usted. Elija **Enviar una prueba**.
:::
::::

Para enviar a otra conversación de Telegram más adelante, elija **Conectar otra conversación**.

## Conectar un teléfono para mensajes de texto

Un proveedor de mensajes de texto acepta cualquier número, incluso uno equivocado, así que Monica le pide que demuestre que el número es suyo antes de enviar nada.

::::steps
:::step title="Introduzca el número"
En **Mensaje de texto**, escriba su número en **Número de teléfono**, con su prefijo de país, como `+1 212 555 0120`.
:::

:::step title="Pida un código"
Elija **Envíame un código**. Monica envía por mensaje de texto un código de seis dígitos al número.
:::

:::step title="Escriba el código de vuelta"
En **El código**, escriba el código y elija **Confirmar**. Por defecto, el código sirve durante 10 minutos y tiene cinco intentos. Si caducó o agotó sus intentos, elija **Enviar otro código**: el código nuevo sustituye al anterior. Puede pedirlo una vez por minuto, y tres códigos en total para un mismo número.
:::

:::step title="Actívelo"
Active el canal y después elija **Enviar una prueba**.
:::
::::

:::warning
Use un número que sea solo suyo. Cualquiera que pueda leer los mensajes de ese número leerá todo lo que Monica le diga.
:::

## Quitar un número o una conversación de Telegram

Cuando cambie de teléfono o deje de usar Telegram, elija **Quitar la configuración** bajo el canal. Monica le pide confirmación, borra el número u olvida la conversación y desactiva el canal. No se envía nada más allí, ni siquiera una notificación que estuviera esperando. Para volver a usar el canal, configúrelo desde el principio.

Si los mensajes de texto ya no se ofrecen en su cuenta, el aviso que dice que su número se conserva ofrece **Quitar el número**.

## Cuando Monica desactiva un canal

Si nada llega a su destino por un canal varias veces seguidas, Monica lo desactiva y le envía un correo para decírselo. El canal dice entonces **Desactivado tras dejar de funcionar**, con lo que respondió. Corrija la causa, como un número de teléfono que cambió, y vuelva a activarlo. @doc(reminders.how-they-work) explica los reintentos.

## Horas de silencio y un resumen diario

Retener las notificaciones por la noche, o reunir las notificaciones de un día en un solo resumen, se ajusta hoy mediante la [API](/docs/api). Esta pantalla todavía no las cambia.

## Pasos siguientes

- @doc(notifications.inbox, "Lea las notificaciones en la aplicación").
- @doc(reminders.create, "Cree un recordatorio") para probar sus canales.
