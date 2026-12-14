---
id: admin.other-areas
title: Otras áreas del espacio de administración
description: Descubra para qué sirven las áreas de soporte, informes de agentes, comentarios sobre el registro de cambios y facturación, qué activa cada una y qué puede hacer en ellas.
slug: otras-areas-de-administracion
section: ejecutar-su-propia-instancia
last_updated: 2026-12-06
---

# Otras áreas del espacio de administración

Cuatro áreas del espacio de administración solo importan en algunas instancias. De cada una, esta página dice para qué sirve, qué la activa y qué puede hacer en ella.

*Para los administradores de una instancia.*

@doc(admin.overview) presenta el espacio de administración en su conjunto. Todo cambio que haga en las áreas siguientes se escribe en el **Registro de administradores**.

## Solicitudes de soporte

**Para:** leer y responder lo que la gente envía desde **Ayuda y soporte**, en el menú bajo su imagen. Útil en cualquier instancia en la que el administrador no sea la única persona que la usa.

**Se activa con:** `MONICA_SUPPORT_ENABLED=true` en el entorno. Está desactivada por defecto y no se puede cambiar desde **Ajustes de la instancia**. Mientras está desactivada, esta área y todas las pantallas de soporte no existen, y las solicitudes ya escritas se conservan. La gente solo ve la entrada cuando la instancia tiene al menos un administrador activo, para que una solicitud nunca espere a nadie.

**Qué puede hacer:**

- **Leer la cola.** Las vistas son **Por atender**, **Esperando al usuario**, **Resuelta** y **Todas**. Las solicitudes nuevas y las respuestas de las personas a las que esperaba llegan a **Por atender**. Puede buscar y filtrar por **Categoría**, **GitHub** y **Antigüedad**.
- **Responder.** Abra una solicitud y escriba en **Responder**. La respuesta se envía por correo a la persona y se muestra en sus solicitudes, firmada con su nombre. **Luego muévala a** elige el estado que adopta la solicitud cuando elige **Enviar respuesta**.
- **Dejar una nota interna.** Elija **Nota interna**, escriba y luego **Añadir nota**. Solo la ven los administradores, y a la persona nunca se le dice que existe.
- **Cambiar el estado.** Elija uno en **Estado** y elija **Mudanza**. **Historial de estados** conserva quién lo movió y cuándo.
- **Vincular una incidencia de GitHub.** En **Incidencias de GitHub vinculadas**, escriba la incidencia como `owner/repository#number` o pegue su dirección, y elija **Enlace**. No necesita cuenta ni token de GitHub: Monica guarda la referencia y nunca contacta con GitHub. La persona ve las incidencias vinculadas en su solicitud. **Desvincular** quita una.
- **Leer los adjuntos.** Los archivos que envió la persona aparecen bajo su mensaje y puede descargarlos. Una respuesta no puede llevar un archivo.

**Sobre esta solicitud** muestra la cuenta, su acceso, su idioma, la versión de Monica, cuánto contiene la cuenta y cuándo se registró, con **Abrir esta cuenta**.

## Informes de agentes

**Para:** leer los problemas que encontró un asistente de IA al trabajar en la cuenta de alguien. Cuando una herramienta de Monica falla, falta o está mal descrita, el asistente puede enviar un informe con la herramienta `submit-feedback`.

**Se activa con:** nada. El área siempre está ahí y permanece vacía hasta que un asistente envía un informe. Los informes se quedan en su instancia y no se envían a ningún otro sitio, así que el área es útil allí donde la gente conecta un asistente.

**Qué contiene un informe:** un tipo (**Error**, **Herramienta que falta**, **Descripción poco clara** o **Mejora**), una gravedad (**Bloquea la tarea**, **Necesita una solución alternativa** o **Menor**), **Lo que pidió la persona** (parafraseado por el asistente, sin nombres ni detalles de la bóveda), **Lo que intentó el agente**, **Lo que salió mal** y una **Corrección propuesta** que nadie ha comprobado. La persona para la que trabajó el asistente ve una línea al respecto en su propio registro.

**Qué puede hacer:** filtrar por estado, **Tipo** y **Gravedad**. Un informe **Nuevo** se puede mover con **Aceptar** o **Descartar**, uno aceptado con **Marcar como corregido** o **Descartar**, y uno corregido o descartado con **Reabrir**. **Añadir nota** deja una nota para los demás administradores. **Copiar como Markdown** copia el informe entero, por ejemplo para pegarlo en una incidencia.

## Comentarios sobre el registro de cambios

**Para:** leer los comentarios y los votos que la gente deja en Novedades, la lista de cambios hechos en Monica.

**Se activa con:** `MONICA_CHANGELOG_ENABLED=true`, desactivado por defecto, o el mismo ajuste en **Novedades** de **Ajustes de la instancia** (véase @doc(admin.configuration)). Mientras está desactivado, Novedades, su enlace y esta área no existen. Los comentarios y los votos se conservan. Se quedan en su instancia, así que activarlo solo tiene sentido si quiere saber la opinión de las personas que la usan.

**Qué puede hacer:**

- **Revisar.** Los comentarios nuevos esperan en **Por revisar** hasta que elige **Marcar como revisado**. Las demás vistas son **Privado**, **Oculto** y **Todos los comentarios**.
- **Responder.** Una respuesta a un comentario público se muestra bajo él para todo el mundo, firmada con su nombre y con una insignia **Administrador**. Una respuesta a un comentario privado se envía por correo a su autor, y nadie más la ve. Responder también marca el comentario como revisado.
- **Ocultar.** **Ocultar de Novedades** retira un comentario público de la página para todo el mundo salvo para su autor. **Mostrar de nuevo** lo devuelve. Ocultar un comentario también lo marca como revisado. Un comentario privado no se puede ocultar, puesto que nadie más lo ve.
- **Leer los votos.** **Votos** enumera los cambios publicados en los últimos 30 días con cuántas personas valoran bien o mal cada uno.

## Facturación

**Para:** comprobar que una instancia que vende acceso puede cobrar un pago a través de Stripe. Tiene sentido en monicahq.com y en ninguna instancia autoalojada normal.

**Se activa con:** el área se muestra siempre. Cuando `MONICA_SELF_HOSTED` es verdadero, que es lo que establece el archivo de entorno de ejemplo, la pantalla solo dice **Esta instancia no acepta pagos, así que no hay nada que mostrar sobre Stripe.** Ese valor se establece en el entorno y es de solo lectura en **Ajustes de la instancia**. Sin la variable, Monica se comporta como una instancia que vende acceso.

**Qué muestra en caso contrario:**

- **Lo que está a la venta.** Cada oferta y su importe en cada divisa, leídos de Stripe. La instancia vuelve a leer este catálogo una vez por hora. **Volver a leer el catálogo** lo lee de inmediato, de modo que un precio cambiado en Stripe llega a todas las pantallas de precios sin esperar.
- **Confirmaciones de Stripe.** Si Stripe tiene un endpoint activado para esta instancia, qué confirmaciones no envía y cuántas llegaron en los últimos 7 y 30 días.
- **Lo que aporta la facturación.** Cuántas cuentas tienen acceso completo y por qué vía, el estado de las suscripciones, los reembolsos y las disputas de los últimos 30 días, y los pagos por mes.

**Comprobar de nuevo** vuelve a ejecutar toda la comprobación.

## Pasos siguientes

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
