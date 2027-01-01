---
id: reminders.answer
title: Responder a un recordatorio
description: Diga a Monica si se acordó o lo olvidó cuando llega el día de un recordatorio, y encuentre lo que está atrasado o próximo.
slug: responder-a-un-recordatorio
section: recordatorios-y-notificaciones
last_updated: 2027-01-01
---

# Responder a un recordatorio

Cuando llega el día de un recordatorio, diga a Monica si hizo aquello de lo que trataba. Su respuesta cierra esa fecha, detiene todo lo que quedaba por enviar para ella y se conserva para que pueda ver con el tiempo con quién mantiene el contacto.

## Dónde esperan los recordatorios

Cada fecha en la que cae un recordatorio espera su respuesta en tres lugares:

- **En la página del contacto.** El panel **Recordatorios** de la pestaña **Resumen** enumera sus fechas, bajo **Todas**, **Atrasado**, **Hoy** y **Próximos**.
- **En la página de recordatorios del contacto.** Elija **Todos los recordatorios de Chandler** al final de ese panel. Añade un **Historial** de las fechas ya respondidas y muestra cuántas de ellas recordó y cuántas olvidó en los últimos 12 meses.
- **En la bóveda.** En la barra lateral de la bóveda, elija **Recordatorios**. **Próximos** enumera todas las fechas que quedan por venir en la bóveda, con las atrasadas primero. Bajo **Agrupado por**, elija **Cuándo se envía** o **Contacto**.

::screenshot{label="La pantalla Recordatorios de la bóveda en la pestaña Próximos, con un recordatorio atrasado sobre Chandler Bing que muestra Me acordé y Olvidé, y después los recordatorios próximos" src="1-reminders.index.webp"}

Los **Recordatorios** de la bóveda tienen también otras dos pestañas. **Enviados** enumera los recordatorios ya entregados y por qué canal. **Historial** enumera las respuestas que dio.

## Preguntar a un asistente qué se acerca

Un asistente conectado a Monica puede responder de una vez a la misma pregunta que el panel de la bóveda: «¿Qué tengo que recordar hoy y esta semana en mi bóveda Amigos?». Enumera lo que está atrasado, lo que cae hoy y lo que llega en los próximos siete días, de todos los contactos y grupos de la bóveda. Pídale un periodo más largo, hasta un año, y mirará más lejos.

Para preguntar solo por cumpleaños, dígalo: «¿De quién es el cumpleaños hoy y de quién se acerca?». El asistente encuentra entonces también los cumpleaños para los que nadie pidió un recordatorio y le dice qué edad cumple cada persona cuando se conoce el año de nacimiento. Un cumpleaños escrito en un campo marcado como sensible permanece oculto para un asistente.

Lea @doc(integrations.overview) para conectar un asistente. Un script puede preguntar lo mismo mediante la [API](/docs/api).

## Responder a una fecha

En la fecha, elija una de las dos respuestas:

- **Me acordé**, si hizo aquello de lo que trataba el recordatorio. Puede elegirla desde el propio día.
- **Olvidé**, si el día pasó. Puede elegirla a partir del día siguiente.

Monica dice **Guardado como recordado** o **Guardado como olvidado** y pasa la fecha al historial.

Una respuesta es definitiva. Una vez que responde a una fecha, no puede cambiar la respuesta, y no se envía nada de lo que quedaba por enviar para esa fecha. El recordatorio en sí continúa: un cumpleaños anual vuelve el año que viene, con una fecha nueva a la que responder.

Una fecha que deja sin responder permanece en **Atrasado**. No impide que lleguen las fechas siguientes.

Un recordatorio también puede crear una tarea cada vez que llega, como explica @doc(tasks.overview). La fecha y la tarea se cierran por separado: responder a la fecha no completa la tarea, y completar la tarea no responde a la fecha.

## Cuando un recordatorio se detiene

Un recordatorio puede detenerse por sí solo, y su página dice entonces por qué:

- **No se envía nada mientras el registro esté eliminado.** El contacto del que trata se eliminó.
- **Este recordatorio no tiene ninguna fecha que seguir.** Leía una fecha de un campo y la fecha se borró. Escriba la fecha de nuevo en el contacto, con **Recordarme esta fecha** marcada, para construir un recordatorio nuevo.
- **Este recordatorio no tiene ningún campo que leer.** El campo que leía se quitó de la plantilla del contacto. Vuelva a poner el campo y el recordatorio empieza de nuevo por sí solo.
- **No se envía nada mientras la tarea esté cerrada.** Reabra la tarea y volverán las fechas que quedan por venir.

## Pasos siguientes

- Lea @doc(reminders.how-they-work) para saber exactamente cuándo le llega un recordatorio.
- @doc(reminders.create, "Cree otro recordatorio").
