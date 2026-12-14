---
id: troubleshoot.reminder-not-received
title: No llegó un recordatorio
description: Repase las comprobaciones por orden, desde la fecha y la zona horaria del recordatorio hasta sus canales, para saber por qué no llegó.
slug: no-llego-un-recordatorio
section: resolucion-de-problemas
last_updated: 2026-09-29
---

# No llegó un recordatorio

Repase estas comprobaciones por orden. Cada una dice dónde mirar. @doc(reminders.how-they-work) explica todo el camino desde un recordatorio hasta su bandeja de entrada.

## 1. ¿Existe el recordatorio y está activo?

Abra la página del contacto y luego **Todos los recordatorios sobre …** al final del panel **Recordatorios**. Abra el recordatorio.

- **Su página dice que está detenido**, por ejemplo **No se envía nada mientras el registro esté eliminado** o **Este recordatorio no tiene ninguna fecha que seguir**. Se eliminó su contacto, o se borró la fecha que leía o se quitó de la plantilla. @doc(reminders.answer) enumera cada caso y qué hacer.
- **La fecha todavía no figura.** Monica planifica cada noche las fechas de los meses siguientes. Un recordatorio que acaba de añadir para un día lejano puede no mostrar todavía su fecha.

## 2. ¿Ya se respondió a la fecha?

Cuando una fecha se marca como **Me acordé** u **Olvidé**, ya no se envía nada más para ella. Mire el **Historial** del recordatorio.

## 3. ¿Era el día y la hora correctos?

Un recordatorio llega en su día, a su hora local, en su propia zona horaria, y nunca antes. Un recordatorio fijado a las 9:00 en Nueva York llega a las 15:00 en París. Abra el recordatorio con **Editar** para ver su **Zona horaria**, como explica @doc(reminders.create).

## 4. ¿Hay un canal activado y funcionando?

Abra sus ajustes y elija **Notificaciones**.

- **Todos los canales están desactivados.** Monica registra el recordatorio pero no envía nada. Active uno.
- **Un canal dice que se desactivó.** No llegó nada a través de él varias veces seguidas, así que Monica dejó de usarlo y le envió un correo. Corrija la causa y vuelva a activarlo. Consulte @doc(notifications.channels).
- **Elija Enviar una prueba** en un canal. Si la prueba llega, el canal funciona.

## 5. ¿Salió?

En sus ajustes, elija **Historial** y luego **Correos enviados**. Un correo de recordatorio figura con el texto del recordatorio. Si está ahí, el problema está entre Monica y su bandeja de entrada: consulte @doc(troubleshoot.no-email).

También puede enviarse ahora una copia: en los **Recordatorios** de la bóveda, elija **Más** en el recordatorio y luego **Enviarme una prueba**.

## 6. Horas de silencio y resumen diario

Si fijó horas de silencio o un resumen diario mediante la API, un recordatorio puede esperar hasta que terminen las horas de silencio, o llegar dentro del resumen a la hora que eligió.

## Para quien administra la instancia

Los recordatorios necesitan que dos cosas estén en marcha todo el tiempo:

- **El planificador**, cada minuto. Planifica las fechas cada noche y envía lo que vence cada cinco minutos.
- **Un worker de cola** que atienda las colas `high` y `low`.

Si el planificador no se ejecuta, nunca se envía ningún recordatorio, y los mensajes de prueba siguen funcionando, lo que hace fácil no darse cuenta.
