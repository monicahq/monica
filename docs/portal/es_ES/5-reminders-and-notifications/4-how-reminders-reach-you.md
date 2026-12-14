---
id: reminders.how-they-work
title: Cómo le llegan los recordatorios
description: Descubra cuándo se envía un recordatorio, por qué conserva su propia zona horaria y qué puede retenerlo.
slug: como-le-llegan-los-recordatorios
section: recordatorios-y-notificaciones
last_updated: 2026-09-29
---

# Cómo le llegan los recordatorios

Cuándo exactamente se le avisa, por qué canal y qué puede retener un recordatorio.

## Un recordatorio y sus fechas

Un recordatorio es una regla: «El cumpleaños de Chandler, cada año el 8 de abril, a las 9:00 hora de Nueva York». Cada día en que cae la regla es una fecha propia, a la que responde por separado. Un recordatorio que se repite tiene muchas fechas, y uno que ocurre una sola vez tiene una única fecha.

Monica no guarda todas las fechas futuras a la vez. Cada noche planifica las fechas que caen en los meses siguientes, 90 días por defecto, y añade más a medida que pasa el tiempo. Por eso los **Recordatorios** de la bóveda muestran los próximos meses y no los próximos diez años.

Cuando cambia el calendario de un recordatorio, Monica cancela las fechas que había planificado y planifica otras nuevas a partir de la regla nueva. Las fechas a las que ya respondió se quedan como estaban.

## El propio día

Una fecha vence a su hora local, en la zona horaria propia del recordatorio. Cada pocos minutos, Monica envía lo que ha vencido, una vez por cada canal que haya activado. Un recordatorio para las 9:00 llega, por tanto, a las 9:00 o unos minutos después.

No se envía nada antes del día. Monica nunca le avisa con una semana de antelación de un cumpleaños: si quiere tiempo para comprar un regalo, añada un segundo recordatorio una semana antes.

## Por qué un recordatorio conserva su propia zona horaria

Cada recordatorio se fija en la zona horaria que eligió al añadirlo y la conserva. Si se traslada de Nueva York a Londres, el recordatorio del cumpleaños de Chandler sigue llegando a las 9:00 hora de Nueva York, que son las 14:00 en Londres. Monica lo hace así para que una fecha ligada a un lugar nunca se desplace porque viaje o cambie un ajuste. Edite el recordatorio para darle otra zona.

## Cuando un canal falla

Si un canal no acepta una notificación, Monica lo intenta de nuevo, hasta tres intentos en total por defecto. Si nada llega a su destino por ese canal varias veces seguidas, cinco por defecto, Monica desactiva el canal y le envía un correo con el asunto **Telegram se ha desactivado**, o el nombre del canal que falló, y le dice qué respondió. No se pierde nada: corrija los ajustes, vuelva a activar el canal y vuelve a enviar notificaciones. @doc(notifications.channels) muestra dónde.

Las cifras de esta página son valores por defecto. Quien administra la instancia de Monica que usa puede cambiarlas.

## Horas de silencio y un resumen diario

Monica puede retener las notificaciones durante unas horas de silencio, como la noche, y enviarlas cuando esas horas terminan. También puede reunir las notificaciones de un día en un solo resumen, enviado a la hora que elija, en lugar de un mensaje por cada una.

Ambas cosas se ajustan hoy mediante la [API](/docs/api). Todavía no hay ninguna pantalla en la aplicación que las cambie.

## Qué detiene un recordatorio

- **Usted responde a la fecha.** Se descarta todo lo que quedaba por enviar para esa fecha. @doc(reminders.answer) explica las respuestas.
- **Usted elimina el recordatorio.** No se envía nada más.
- **El contacto está eliminado.** Sus recordatorios se detienen con él.
- **La fecha que leía desaparece.** Un recordatorio de cumpleaños se detiene cuando se borra el cumpleaños, y se puede construir uno nuevo cuando vuelve a escribir la fecha. También se detiene cuando el campo sale de la plantilla del contacto, y empieza de nuevo por sí solo cuando el campo vuelve.
- **Ningún canal está activado.** Monica sigue registrando sus recordatorios y usted los ve solo cuando abre la aplicación.

## Pasos siguientes

- @doc(notifications.channels, "Elija cómo se le avisa").
- @doc(reminders.create, "Cree un recordatorio").
