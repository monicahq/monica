---
id: reminders.create
title: Crear un recordatorio
description: Pida a Monica que le avise sobre una persona el día y a la hora que elija, una sola vez o con una periodicidad.
slug: crear-un-recordatorio
section: recordatorios-y-notificaciones
last_updated: 2027-01-01
---

# Crear un recordatorio

Pida a Monica que le avise de algo relacionado con una persona, el día que elija, una sola vez o una y otra vez.

Supongamos que Joey tiene una audición la semana que viene y quiere acordarse de preguntarle cómo le fue. Añade un recordatorio en la página de Joey y Monica se lo recuerda ese día.

Un recordatorio que añade aquí pertenece a un contacto. Los recordatorios sobre una tarea los añade un asistente o un script, como explica @doc(tasks.overview). Monica le avisa el propio día, a la hora que elija, una vez por cada canal que haya activado. Nunca envía nada antes de ese día.

## Cumpleaños y otras fechas

No necesita esta página para un cumpleaños. Cuando escribe una fecha en una sección de un contacto, como **Cumpleaños**, marque **Recordarme esta fecha** y Monica construye el recordatorio a partir de la propia fecha. @doc(start.first-contact) muestra cómo. Un recordatorio construido así sigue a la fecha: si cambia el cumpleaños, el recordatorio se mueve con él. La misma casilla está bajo cada fecha de un perfil, como el cumpleaños de una mascota: @doc(profiles.add) muestra dónde.

Siga los pasos de abajo para todo lo demás.

## Añadir un recordatorio

::::steps
:::step title="Abra el formulario"
En la página de Joey, elija la pestaña **Resumen**. En el panel **Recordatorios**, elija **Añadir**. Se abre un formulario corto en el panel.

Para el formulario completo, elija **Todos los recordatorios de Joey** al final del panel y después **Añadir un recordatorio**.
:::

:::step title="Diga de qué trata"
En **Lo que debe decir** (**¿Qué quiere que le recordemos?** en el formulario corto), escriba `Ask Joey how the audition went`. Es el texto de la notificación que recibe.

::screenshot{label="El formulario Añadir un recordatorio, con Lo que debe decir, Fecha, Hora local, Con qué frecuencia y Zona horaria" src="1-contacts.reminders.new.webp"}
:::

:::step title="Elija el día"
En **Fecha**, elija el primer día en que quiere que le avisen. No puede estar en el pasado, y si elige hoy, la hora que elija tiene que ser todavía futura.
:::

:::step title="Elija la frecuencia"
En **Con qué frecuencia** (**Repetir** en el formulario corto), elija **Una sola vez**, **Cada semana**, **Cada mes** o **Cada año**. Para un recordatorio periódico, **Cada** fija el intervalo: **Cada mes** con `3` le avisa cada tres meses.
:::

:::step title="Elija la hora"
En **Hora local**, elija la hora a la que quiere que se lo recuerden. Por defecto son las 9:00. En el formulario corto, elija **Cambiar** junto a **Hora del aviso** para ver la **Hora** y la zona horaria.
:::

:::step title="Añádalo"
Elija **Añadir el recordatorio**, o **Añadir recordatorio** en el formulario corto.
:::
::::

Monica dice **El recordatorio está añadido** y lo muestra en el panel **Recordatorios** del contacto y en los **Recordatorios** de la bóveda.

## Zonas horarias

Cada recordatorio tiene su propia zona horaria, que se fija con la suya cuando lo añade. La conserva después, aunque más tarde cambie su propia zona horaria o viaje. Un recordatorio para las 9:00 en Nueva York llega a las 9:00 en Nueva York, esté donde esté.

Elija otra zona en **Zona horaria** cuando el día pertenezca a otro lugar, por ejemplo el cumpleaños de un amigo en la otra punta del mundo.

## Cambiar o eliminar un recordatorio

En la página de recordatorios del contacto, abra el menú del recordatorio y elija **Editar**. Puede cambiar cualquier cosa del formulario. Cambiar la fecha, la hora, la zona horaria o la frecuencia cancela las fechas que quedan por venir y planifica otras nuevas a partir del nuevo calendario. Las respuestas que ya dio se conservan.

Un recordatorio construido a partir de un campo de fecha no tiene una fecha propia que editar. Cambie en su lugar la fecha en la sección del contacto, o desmarque **Recordarme esta fecha** para detenerlo.

:::warning
Eliminar un recordatorio lo detiene. No se envía nada más y las fechas que esperan una respuesta se descartan. Las respuestas que ya dio se conservan. El recordatorio espera 30 días en la papelera de la bóveda, donde se puede restaurar.
:::

Para eliminarlo, abra el menú del recordatorio y elija **Eliminar**, y después **Eliminar el recordatorio**.

## Probarlo antes del día

Para ver qué aspecto tiene un recordatorio cuando llega, abra los **Recordatorios** de la bóveda, elija **Más** en el recordatorio y después **Enviarme una prueba** y **Enviarlo**. Monica se lo envía por correo de inmediato. No cambia nada más, y el recordatorio de verdad sigue llegando el día indicado.

## Pasos siguientes

- @doc(reminders.answer, "Responda al recordatorio") cuando llegue el día.
- @doc(notifications.channels, "Elija cómo se le avisa").
