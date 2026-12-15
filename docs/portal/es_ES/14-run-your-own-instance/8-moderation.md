---
id: admin.moderation
title: Moderar los envíos al mercado
description: Lea lo que alguien envió al mercado, acéptelo en el catálogo o rechácelo con un motivo, y sepa qué se le dice al autor.
slug: moderar-los-envios-al-mercado
section: ejecutar-su-propia-instancia
last_updated: 2026-12-05
---

# Moderar los envíos al mercado

Nada llega al mercado de su instancia antes de que un administrador lo haya leído. Esta página muestra dónde esperan los envíos, cómo aceptar o rechazar uno y qué recibe el autor.

*Para los administradores de una instancia.*

@doc(marketplace.overview, "El mercado") es el catálogo público de plantillas y secciones que la gente creó y ofrece a todas las demás personas de la instancia.

## Por ahora la cola está vacía

La gente todavía no puede enviar nada. La pantalla donde alguien comparte una plantilla dice **Escribir una publicación aún no está abierto**, y ningún ajuste de la instancia lo abre antes. Hasta que se construya la publicación, **Revisión del mercado** muestra **Nada está esperando**, y todo lo que sigue describe lo que hará cuando lleguen envíos.

El propio catálogo está retenido por el indicador `marketplace`. @doc(admin.flags) explica cómo se activa un indicador.

## Dónde esperan los envíos

En el espacio de administración, elija **Revisión del mercado**, en **Por atender**. El **Resumen** también indica cuántos envíos esperan, con un enlace llamado **Abrir moderación**.

La lista contiene todas las versiones que esperan una decisión, la más antigua primero. Cada autor envía una versión de una publicación, así que una publicación que ya está en el catálogo vuelve aquí cada vez que su autor envía una versión nueva. Una línea indica el nombre de la publicación, su autor, su categoría, el número de versión, el día en que se envió y cuánto lleva esperando.

## Leer un envío

::::steps
:::step title="Abra el envío"
Elija **Leerlo** en su línea. La parte superior de la pantalla repite el autor, la categoría, la versión y el día en que se envió.
:::

:::step title="Lea lo que dice el autor"
**Qué dice el autor** contiene el **Resumen** y la **Descripción** que leerá la gente en el catálogo. Cuando el autor explicó una actualización, **Qué cambió en esta versión** la muestra.
:::

:::step title="Lea lo que instalará la gente"
**Qué instalará la gente** muestra la estructura que esta versión copia en una cuenta, exactamente como se envió. Se muestra como texto estructurado (JSON), no como una vista previa de la plantilla. Compruebe que coincide con la descripción y que ningún campo contiene algo que no deba ser público.
:::

:::step title="Decida"
**Su decisión** contiene las dos opciones que se describen a continuación.
:::
::::

:::warning
Una decisión es definitiva. Una vez que una versión se acepta o se rechaza, la pantalla solo dice quién decidió, y el espacio de administración no tiene ninguna forma de revertirlo.
:::

## Aceptarlo en el catálogo

Elija **Aceptarlo en el catálogo**. Monica lo confirma con **Está en el catálogo.**

- La versión pasa a ser la que la gente instala desde el catálogo, desde ese momento.
- No se mueve a nadie que tenga una versión anterior. Una copia que alguien ya instaló queda exactamente como está.
- El autor recibe un correo cuyo título es el nombre de la publicación seguido de **está en el mercado**. Nombra la versión que se aprobó y lleva un botón, **Verlo en el mercado**.

## Rechazarlo

Escriba el motivo en **Por qué se rechaza** y elija después **Rechazar esta versión**. El motivo es obligatorio y el autor lo lee palabra por palabra, así que escriba lo que necesitaría corregir.

Por ejemplo, Ross Geller envía la versión 2 de una plantilla llamada Museum colleagues, y un campo pide una dirección particular que la descripción nunca menciona. Podría escribir: «El campo Home address no se menciona en la descripción. Elimínelo o explique para qué sirve y envíe después una versión nueva.»

- La versión queda fuera del catálogo.
- Cuando una versión anterior de la misma publicación ya está en el catálogo, esa versión anterior se queda allí y la gente sigue instalándola.
- El autor recibe un correo que dice que la versión no se aceptó y muestra su motivo. También le dice que no se tocó nada de lo que creó y que no se eliminó nada de su cuenta.

El autor responde a un rechazo enviando una versión nueva, que vuelve a esta cola.

## Qué se conserva

Ambas decisiones se escriben en el **Registro de administradores**, con su nombre, el número de versión y el nombre de la publicación. La publicación también conserva el nombre del administrador que decidió, que es lo que ve otro administrador cuando abre una versión que ya está decidida.

## Pasos siguientes

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
