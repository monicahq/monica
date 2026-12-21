---
id: templates.apply-new-version
title: Mover un contacto a una nueva versión de la plantilla
description: Mueva un contacto a una versión más reciente de la plantilla cuando quiera que su página muestre las secciones y campos nuevos.
slug: mover-un-contacto-a-una-nueva-version-de-la-plantilla
section: plantillas-y-personalizacion
last_updated: 2026-12-20
---

# Mover un contacto a una nueva versión de la plantilla

Cuando una plantilla tiene una versión más reciente, los contactos que ya la usan se quedan donde están hasta que los mueva. Mueva un contacto cuando quiera que su página muestre las secciones y campos nuevos, y déjelo cuando no. @doc(templates.versions) explica por qué.

## Aplicar la nueva versión

Cuando se publica una versión más reciente de la plantilla de un contacto, su página dice **La versión 2 de la plantilla Friends está lista**, con el número y el nombre de su plantilla, y la nota escrita al publicarla.

::::steps
:::step title="Lea el aviso"
Abra la página del contacto. El aviso explica que nada cambia hasta que aplique la nueva versión, y que todo lo ya escrito se conserva.

::screenshot{label="La página de Rachel Green con un aviso que dice que la versión 2 de la plantilla Contacto básico está lista, y un botón Aplicar la versión 2" src="1-contacts.show.webp"}
:::

:::step title="Aplíquela"
Elija **Aplicar la versión 2**.
:::
::::

Monica dice **Rachel Green ya está en la versión 2**, y que no se ha tocado nada de lo escrito. La página muestra ahora las secciones y campos de la versión 2.

Para dejar un contacto en su versión, no haga nada. El aviso permanece hasta que aplique la nueva versión.

Cada contacto se mueve por su cuenta desde su página. Para mover a la vez todos los contactos que siguen en una versión más antigua, use **Actualizar a v2…** en las estadísticas de la lista, como explica @doc(templates.change-many).

## Qué pasa con lo que escribió

- **Antes del cambio**, Monica toma una instantánea del contacto, para que pueda volver atrás.
- **Las respuestas de campos que la versión 2 sigue teniendo** se quedan exactamente donde están.
- **Las respuestas de campos que la versión 2 ya no tiene** se apartan, no se borran. Esperan en **Respuestas a preguntas que ya no se hacen**, y vuelven por sí solas si una versión posterior vuelve a tener el campo. Los recordatorios creados a partir de una fecha así se detienen, y se reanudan cuando el campo vuelve.

## Volver a una versión anterior

::::steps
:::step title="Abra el historial de versiones del contacto"
En la página del contacto, abra el menú junto a **Editar contacto** y elija **Historial de versiones**. Enumera cada versión que el contacto ha usado, marca la que está en uso como **Actual** e indica cuánto tiempo estuvo en uso cada una.
:::

:::step title="Vuelva"
En la versión anterior, elija **Volver**. Monica pregunta **¿Volver a la versión 1?** y explica que las respuestas de campos que esa versión no tiene se ocultan, no se borran.
:::

:::step title="Confirme"
Elija **Volver** para regresar, o **Quedarse en la versión 2** para mantener la actual.
:::
::::

Solo puede volver a una versión publicada, de esta plantilla o de otra plantilla que el contacto usó antes y que sigue activada. El cambio queda registrado en el historial de versiones, como cualquier otro.

Bajo el historial, una línea indica cuántos valores escritos con otras versiones están ocultos, con un enlace a **Respuestas sin usar**.

## Pasos siguientes

- @doc(templates.change, "Cambie la plantilla") otra vez.
- @doc(contacts.edit, "Cambie lo que sabe") sobre el contacto en su nueva versión.
