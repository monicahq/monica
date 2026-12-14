---
id: templates.change
title: Cambiar una plantilla
description: Añada, mueva, renombre o quite páginas, secciones y campos en un borrador, y publique el resultado como una nueva versión.
slug: cambiar-una-plantilla
section: plantillas-y-personalizacion
last_updated: 2026-11-25
---

# Cambiar una plantilla

Añada, mueva, renombre o quite las páginas, secciones y campos de una plantilla, y publique el resultado como una nueva versión. Los contactos que ya usan la plantilla conservan lo que muestran hasta que los mueva, como explica @doc(templates.versions).

Abra sus ajustes, elija **Plantillas** y después **Abrir** en la plantilla, o **Seguir con el borrador** si ya hay un borrador en marcha.

## Empezar un borrador

Una versión publicada no se puede cambiar. El constructor dice **Esta versión está publicada, así que no se puede cambiar**, y sus controles no están disponibles.

::screenshot{label="El constructor de Contacto básico, publicado como v1, con el aviso de que no se puede cambiar y el botón Crear una nueva versión" src="1-settings.templateBuilder.index.webp"}

Elija **Crear una nueva versión**. Monica dice **Se ha empezado un borrador** y copia en él la versión publicada. La versión publicada no cambia, y todos los contactos que la usan funcionan como antes. Una plantilla tiene como máximo un borrador: si existe uno, **Seguir con el borrador** lo abre.

Para abandonar un borrador, elija **Eliminar el borrador** y después **Eliminarlo**. Lo que estaba publicado no cambia.

## Páginas

Una página es una pestaña de la página del contacto.

- **Añadir una página** y darle un nombre de una o dos palabras, como `Work`.
- En **Esta página**, elija **Renombrar**, **Reordenar** para mover las pestañas a izquierda y derecha, o **Quitar**.

Una página solo se puede quitar cuando no contiene ninguna sección, y una plantilla conserva siempre al menos una página.

## Secciones

- **Añadir una sección a General**, con el nombre de la pestaña en la que está, añade una sección. Escoja un símbolo, póngale un nombre y elija **Añadirla**.
- **Renombrar** cambia su título en esta plantilla.
- **Mover a** la pone en otra página.
- Arrástrela por su asa para cambiar su lugar en la página.
- **Quitar** la retira de esta plantilla. La sección en sí no se toca, y las demás plantillas que la incluyen no cambian.

Una sección puede estar en más de una plantilla. Cuando cambia un campo de una sección compartida o publicada, Monica le da a la sección una versión nueva, y las demás plantillas se quedan exactamente como están.

## Campos

- **Añadir un campo** abre una página que pregunta **¿Cómo se llama?** y **¿Y qué tipo de cosa es?** Escriba una **Etiqueta**, escoja un tipo y elija **Añadir el campo**. Un tipo que ofrece opciones también pregunta de qué lista de valores salen, como explica @doc(customise.value-lists).
- Elija un campo para abrir sus ajustes: su **Etiqueta**, **Texto de ayuda** y **Texto de ejemplo**, y si es **Obligatorio**, **Sensible** o **Destacado**. Elija **Guardar el campo**.
- Arrastre un campo por su asa para moverlo dentro de su sección.
- Para eliminar un campo, ábralo y elija **Eliminar el campo**, y confirme. Se quita solo del borrador. La versión publicada lo conserva.

El tipo de un campo queda fijado una vez añadido. Para cambiarlo, quite el campo y añada el que quiera.

### Campos dentro de un bloque repetido

Un **Repetidor** contiene campos que se preguntan de nuevo en cada entrada, como la persona y el papel de cada cuidador de una mascota. Abra el repetidor y elija **Añadir un campo dentro**. Un repetidor no puede estar dentro de otro repetidor.

### Campos sensibles y destacados

- **Sensible** oculta el valor en pantalla hasta que lo muestre, y lo deja fuera de un enlace para compartir salvo que incluya los campos sensibles. No es un candado: cualquiera que haya iniciado sesión en su cuenta puede mostrarlo.
- **Destacado** muestra el valor en la cabecera de la página del contacto, además de en su sección.

Monica también usa algunos campos para detectar duplicados, como los campos de correo y de teléfono de **Contacto básico**. Este ajuste no se puede cambiar hoy desde el constructor.

## Publicar el borrador

Elija **Publicar esta versión**. Monica dice que la versión está publicada, y a partir de entonces no se puede cambiar.

:::note
Cuando una plantilla tiene varias páginas, cada página debe contener al menos una sección antes de publicar. Quite antes una página vacía, o añádale una sección.
:::

Publicar no cambia ningún contacto. Para mover contactos a la nueva versión, consulte @doc(templates.apply-new-version). Para que los contactos nuevos partan de ella, elíjala como plantilla por defecto en @doc(vaults.settings, "los ajustes de la bóveda").

## Qué describe una plantilla

Cuando crea una plantilla, **Qué describe** indica si es para contactos o para una clase de registro que creó, como **Animales**. Decide dónde se ofrece la plantilla: una plantilla para contactos aparece solo cuando alguien añade un contacto, y una plantilla para animales solo cuando alguien añade un animal.

Esta elección no se puede cambiar después, porque todos los registros hechos con la plantilla mostrarían entonces campos pensados para otra cosa. Si escogió mal, cree otra plantilla y elimine esta mientras nada la use.

## Renombrar o eliminar una plantilla

En la plantilla, elija **Editar** para cambiar su **Nombre** y su **Descripción**. Su slug, el nombre corto de su dirección, nunca cambia, así que los enlaces antiguos siguen funcionando.

Para eliminar una plantilla, elija **Eliminar la plantilla** en la misma pantalla y confirme. Monica la rechaza mientras algún contacto siga usando una de sus versiones, y dice **La plantilla aún se usa en registros y se queda**. Mueva antes esos contactos a otra plantilla, uno por uno como explica @doc(contacts.change-template), o todos a la vez desde las estadísticas de la lista, como explica @doc(templates.change-many). El slug de una plantilla eliminada sigue ocupado, así que un enlace antiguo nunca puede llevar a otra cosa.

Su última plantilla para contactos no se puede eliminar, porque una bóveda nueva empieza su propio contacto a partir de ella. La pantalla lo dice en lugar del botón. Cuando elimina una plantilla de la que una bóveda parte para sus registros nuevos, esa bóveda pasa a **Contacto básico**, o a la siguiente plantilla que Monica incluyó cuando Contacto básico ya no está, y después a una de las suyas.

Las pantallas mencionan desactivar una plantilla en lugar de eliminarla. Todavía no hay un control para eso en la web.

## Plantillas incluidas

Las plantillas que Monica incluye, como **Contacto básico**, **Animal básico** y **Animal**, aparecen en **Incluida con Monica**. Funcionan tal como están, y la lista sugiere copiar una antes de cambiarla. Siga @doc(templates.build-your-own) para hacer una copia propia.

## Pasos siguientes

- @doc(templates.apply-new-version, "Mueva los contactos a la nueva versión").
- @doc(templates.import-export, "Comparta la plantilla como un archivo").
