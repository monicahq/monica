---
id: contacts.edit
title: Cambiar lo que sabe de alguien
description: Edite una sección de la página de un contacto cada vez, añada un segundo número de teléfono o corrija un nombre, y aprenda cómo se organizan las pestañas.
slug: cambiar-lo-que-sabe-de-alguien
section: personas
last_updated: 2026-11-25
---

# Cambiar lo que sabe de alguien

Rellene una sección de la página de un contacto, añada un segundo número de teléfono o corrija un nombre.

Digamos que Chandler Bing tiene un teléfono de trabajo nuevo y quiere guardarlo junto a su móvil. Abre su página, edita una sección y la guarda.

## Cómo está organizada la página de un contacto

La página de un contacto se divide en pestañas, que aparecen bajo su nombre:

- **Resumen** es siempre la primera. Muestra su cronología, su familia más cercana y sus recordatorios.
- Las pestañas intermedias vienen de la plantilla del contacto. Con **Contacto básico**, la plantilla que Monica le da al principio, son **General**, **Formas de contactar** e **Información**.
- **Relaciones** es siempre la última. Enumera cómo está conectado el contacto con otras personas.

Cada pestaña de la plantilla contiene secciones, como **Datos de contacto** o **Direcciones**, y cada sección contiene campos. El número junto a una pestaña cuenta las entradas escritas en ella. @doc(concepts.model) explica las plantillas y por qué dos contactos pueden mostrar pestañas distintas.

## Editar una sección

Se edita una sección cada vez. Al guardar solo se escribe esa sección, así que el resto de la página queda exactamente como estaba.

::::steps
:::step title="Abra la pestaña"
En la página de Chandler, elija **Formas de contactar**.
:::

:::step title="Edite la sección"
En **Datos de contacto**, elija **Editar**. La sección pasa al modo de edición y muestra **Editando** en una esquina.
:::

:::step title="Añada el segundo número de teléfono"
En **Teléfonos**, elija **Añadir otro**. Elija **Trabajo** en la lista junto a la línea nueva y escriba el número.

::screenshot{label="La sección Datos de contacto de Chandler Bing en modo de edición, con su dirección de correo, su número de móvil, un botón Añadir otro debajo de cada uno y Guardar esta sección" src="1-contacts.sections.edit.webp"}
:::

:::step title="Guarde la sección"
Elija **Guardar esta sección**.
:::
::::

Monica dice **Guardado** y **Datos de contacto** muestra ahora los dos números. Para salir del modo de edición sin guardar, elija **Cancelar**.

## Listas de valores

Algunos campos contienen varios valores, como **Correos** y **Teléfonos**. Cada valor tiene su propia línea, y la mayoría tienen una etiqueta que dice para qué sirve, como **Casa**, **Trabajo** o **Móvil**.

- Elija **Añadir otro** para añadir una línea vacía.
- Elija **Quitar** en una línea para eliminarla. Monica dice **Este desaparecerá cuando guarde la sección**, y **Conservarla** recupera la línea si cambia de opinión.

Un campo puede fijar sus propios límites, por ejemplo un número mínimo o máximo de líneas. Cuando se supera uno, Monica lo dice y no guarda nada.

## Cuando una sección no se guarda

Monica conserva lo que escribió y nombra el campo que necesita atención:

- **… tiene que rellenarse.** La plantilla marca este campo como obligatorio. Rellénelo o elija **Cancelar**.
- **Otro registro de esta bóveda ya contiene este ….** El campo debe ser único en la bóveda y otro contacto ya tiene este valor. Compruebe si está editando a la persona correcta o busque un duplicado.

## Cambiar el nombre

El nombre no forma parte de ninguna sección, porque todo contacto tiene uno sea cual sea su plantilla.

::::steps
:::step title="Abra Editar contacto"
En la página del contacto, elija **Editar contacto**.
:::

:::step title="Corrija el nombre"
En **Cambiar el nombre**, corrija cualquier parte: **Nombre**, **Apellido**, **Apodo** y el resto. **Se lee** decide si va primero el nombre de pila o el apellido.

::screenshot{label="El panel Cambiar el nombre de Editar contacto para Chandler Bing, con su nombre, su apellido y su apodo rellenados" src="2-contacts.edit.webp"}
:::

:::step title="Guarde el nombre"
Elija **Guardar el nombre**.
:::
::::

Monica dice **Guardado** y después **Ahora se llama Chandler Bing**, con el nombre nuevo.

La dirección de la página de un contacto se construye a partir de su nombre, así que cambia con él. Un marcador de la dirección anterior deja de funcionar. Abra el contacto desde **Personas** y guarde como marcador la dirección nueva.

## Respuestas a preguntas que ya no se hacen

Una plantilla puede cambiar. Si un campo desaparece de la versión de la plantilla que usa un contacto, lo que escribió en él no se elimina. Monica lo oculta y lo conserva.

Para ver estas respuestas, abra el menú junto a **Editar contacto**, elija **Historial de versiones** y después **Respuestas sin usar**. La pantalla, **Respuestas a preguntas que ya no se hacen**, enumera cada respuesta oculta y cuándo dejó de usarse. Vuelva a poner el campo en la plantilla y las respuestas regresan solas a la página del contacto. Pasar a alguien a otra plantilla aparta las respuestas del mismo modo, como explica @doc(contacts.change-template).

## Cuando hay una versión nueva de la plantilla

Cuando la plantilla que usa un contacto tiene una versión más reciente, su página muestra **La versión 2 de la plantilla Contacto básico está lista**, con el número y el nombre de su propia plantilla. No cambia nada en la página hasta que elija **Aplicar la versión 2**. Aplicarla cambia las secciones y los campos que muestra el contacto, y todo lo que ya estaba anotado se conserva.

## Convertir a alguien en contacto parcial

Un contacto parcial sirve para alguien a quien solo necesita conocer a través de otra persona, como la pareja de un colega o el hijo de un amigo. Para convertir en parcial un contacto completo:

1. Abra su página y elija **Editar contacto**.
2. Encima de **Eliminar contacto**, elija **Convertir en contacto parcial**.
3. Lea lo que cambia y elija **Convertir en contacto parcial** otra vez.

La persona entonces:

- sale de las listas **Todos** y **Favoritos**, y aparece en **Contactos parciales**;
- deja de contar para el plan gratuito de monicahq.com;
- sale de las libretas de direcciones y del calendario de cumpleaños que sincronizan sus teléfonos, hasta que vuelva a ser un contacto completo;
- conserva todo lo escrito sobre ella, incluidas sus relaciones, actividades y recordatorios, y la búsqueda sigue encontrándola.

Cuando nadie está vinculado con ella, la confirmación dice que solo la encontrará en **Contactos parciales** o mediante la búsqueda.

El contacto que le representa a usted es siempre un contacto completo, así que el botón no está disponible en él. Para volver a convertir a alguien en contacto completo, use la banda de la parte superior de su página. @doc(contacts.add) explica los contactos parciales.

## Pasos siguientes

- @doc(contacts.photo, "Añada una foto") al contacto.
- @doc(contacts.list, "Encuentre personas en una bóveda") cuando su lista crezca.
