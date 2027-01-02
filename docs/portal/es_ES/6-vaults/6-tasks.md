---
id: tasks.overview
title: Llevar el control de lo que tiene que hacer
description: Guarde las tareas junto a las personas y las cosas de las que tratan, con un asistente o con la API, y deje que un recordatorio las cree por usted.
slug: tareas
section: bovedas
last_updated: 2027-01-01
---

# Llevar el control de lo que tiene que hacer

Una tarea es una cosa que tiene intención de hacer: reservar mesa para el cumpleaños de Monica, devolverle a Ross su libro, llamar al veterinario por Marcel. Vive en una bóveda, junto a las personas y las cosas de las que trata.

:::note
Las tareas todavía no tienen pantalla. Las crea y las completa con un asistente conectado a Monica, o mediante la [API](/docs/api). La página **Cámaras** cuenta las tareas que quedan por hacer en cada bóveda, y los recordatorios sobre una tarea aparecen con sus otros recordatorios.
:::

## Lo que contiene una tarea

- **Un título**, y una descripción más larga si la quiere.
- **Un día** para el que debe estar hecha, o ninguno. No tiene hora.
- **De qué trata**: personas, perfiles, grupos, actividades, pertenencias, notas o listas de la misma bóveda. Una tarea puede tratar de varios de ellos.
- **Quién la hace.** Es usted, salvo que pida una tarea sin asignar a nadie.
- **Otras tareas.** Una tarea puede ir antes que otra, o simplemente estar relacionada con ella. Monica le avisa cuando una tarea espera a otra, y aun así le permite completarla.

## Pedírselo a un asistente

Una vez conectado un asistente, como muestra @doc(integrations.overview), dígale lo que quiere con palabras sencillas:

- «Añade una tarea para reservar mesa para el cumpleaños de Monica antes del viernes, sobre Monica».
- «¿Qué tengo que hacer esta semana en mi bóveda Amigos?».
- «He reservado la mesa. Márcala como hecha».

## Completar, cancelar o eliminar

**Complete** una tarea cuando esté hecha. **Cancélela** cuando haya renunciado a ella y quiera conservar constancia. En ambos casos se puede reabrir.

:::warning
Una tarea eliminada no va a la papelera. Desaparece para siempre, con sus recordatorios. Aquello de lo que trataba se queda.
:::

## Recibir recordatorios de una tarea

Una tarea puede tener tantos recordatorios como quiera, cada uno en un día propio. Le llegan por sus canales habituales, como explica @doc(reminders.how-they-work). Completar o cancelar la tarea los silencia. Reabrirla recupera las fechas que quedan por venir.

## Dejar que un recordatorio cree la tarea

Algunos recordatorios le piden que haga algo cada vez que llegan. Supongamos que el alquiler de Chandler vence el primero de cada mes: pida a un asistente que el recordatorio cree una tarea, y cada mes encontrará una nueva, con el nombre del recordatorio, para ese día y sobre Chandler.

Solo las fechas que quedan por venir crean una tarea, y nunca dos para el mismo día. Cambiar o eliminar el recordatorio deja como están las tareas ya creadas.

La fecha del recordatorio y su tarea se cierran por separado. Completar la tarea no responde a la fecha, y @doc(reminders.answer, "responder a la fecha") no completa la tarea.

Un recordatorio que lee un campo marcado como sensible crea tareas que dicen tanto como dice el campo. Un asistente nunca las ve, y un script solo las ve con una clave de API que tenga permiso para leer los campos sensibles.

## Las tareas en una exportación

Cuando exporta su cuenta, sus tareas van con ella: su estado, su historial, aquello de lo que tratan, su orden y sus recordatorios. Importar el archivo las recupera, con algunas excepciones que la importación le enumera:

- Los vínculos con pertenencias, notas y listas se dejan fuera, porque una exportación todavía no los incluye.
- Cualquier otra persona a la que estuviera asignada una tarea se deja fuera. Lo que estaba asignado a usted sigue siendo suyo.
- Un recordatorio fijado para un solo día que ya ha pasado se deja fuera.

## Pasos siguientes

- @doc(integrations.overview, "Conecte un asistente o un script").
- @doc(reminders.create) sobre una persona.
