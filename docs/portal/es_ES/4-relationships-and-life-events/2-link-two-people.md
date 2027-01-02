---
id: relationships.add
title: Vincular a dos personas
description: Anote cómo se relacionan dos personas para que la página de cada una muestre a la otra, aunque todavía no sepa cómo se llama la otra persona.
slug: vincular-a-dos-personas
section: relaciones-y-actividades
last_updated: 2026-12-20
---

# Vincular a dos personas

Anote cómo se relacionan dos personas, para que la página de cada una muestre a la otra.

Supongamos que quiere anotar que Ross es padre de Emma. Añade la relación una sola vez, desde cualquiera de las dos páginas, y Monica la muestra en ambas: Ross aparece como **padre o madre** de Emma, y Emma como **hijo** de Ross.

## Antes de empezar

Necesita que al menos una de las dos personas esté en Monica. La otra puede estar ya, o puede anotarla desde el propio formulario de la relación. @doc(contacts.add) explica cómo añadir a alguien.

## Añadir una relación

::::steps
:::step title="Abra el formulario"
En la página de Ross, elija la pestaña **Relaciones** y después **Añadir una relación**. En la pestaña **Resumen**, **Añadir** en **Familia cercana** abre el mismo formulario.
:::

:::step title="Elija el tipo"
En **Tipo de relación**, elija **Padre o madre ↔ Hijo**. Los tipos están agrupados por clase, como familia, pareja y amistad.
:::

:::step title="Compruebe quién tiene cada papel"
El formulario pone a Ross en el primer papel, **Padre o madre**, y pregunta quién tiene el segundo, **Hijo**. Si es al revés, elija **Intercambiar los dos papeles**. Los tipos que se leen igual desde ambos lados, como **Hermano** o **Amigo**, no tienen nada que intercambiar.

::screenshot{label="El formulario Añadir una relación para Ross Geller, con Padre o madre ↔ Hijo elegido, Ross como padre, Intercambiar los dos papeles y tres maneras de indicar quién es el hijo" src="1-contacts.relationships.new.webp"}
:::

:::step title="Indique quién es la otra persona"
Elija una de las tres opciones siguientes y rellene lo que le pida.
:::

:::step title="Añada la relación"
Lea la frase que Monica muestra bajo el formulario, como **Ross Geller es padre o madre de Emma Geller Green**, y elija **Añadir la relación**.
:::
::::

Monica dice **La relación queda anotada** y la muestra en la pestaña **Relaciones**. No necesita volver a añadirla desde el lado de Emma: una sola relación se lee desde las dos páginas a la vez.

## Tres maneras de nombrar a la otra persona

- **Elegir a alguien ya anotado.** Busque en la bóveda por nombre y elija a la persona. Úsela siempre que la otra persona ya esté en Monica.
- **Sé cómo se llama.** Escriba un nombre y, si lo sabe, un apellido. Monica anota a la persona por usted.
- **No sé cómo se llama.** Monica registra el papel y nada más, como «un padre o madre sin nombre». Úsela cuando sepa que alguien existe pero no quién es, por ejemplo la abuela de Chandler.

Con las dos últimas opciones, el formulario ofrece también **Crear una ficha de contacto para esta persona**:

- Si la marca, la persona nueva se une a su lista de personas como cualquier otra.
- Si la deja sin marcar, la persona nueva pasa a ser un contacto parcial. Tiene una página propia, pero queda fuera de su lista de personas y del recuento del plan gratuito en monicahq.com. @doc(contacts.add) explica los contactos parciales.

## Relaciones familiares y árbol genealógico

Los padres, los hijos y las parejas aparecen también fuera de la pestaña **Relaciones**. La pestaña **Resumen** muestra la **Familia cercana**, con los padres, los hijos y la pareja actual, y la pestaña **Relaciones** dibuja un **Árbol genealógico** con padres, parejas e hijos. Los amigos, los compañeros de trabajo y las demás relaciones aparecen solo en la lista.

## Si el formulario lo rechaza

- **No hay ningún tipo de relación que elegir.** Su cuenta no tiene tipos de relación. Añada uno primero en los ajustes de su cuenta.
- **Las dos personas tienen que estar en la misma bóveda.** Una relación vincula a dos personas de una misma bóveda. Monica no puede vincular a personas de bóvedas distintas.
- **Nadie puede tener una relación consigo mismo.** Ha elegido a la persona cuya página tiene abierta.
- **Estas dos personas ya están vinculadas de esta manera.** Las dos personas ya tienen una relación actual de este tipo, quizá añadida desde la página de la otra persona. Ábrala en la pestaña **Relaciones** para cambiarla. Una relación que terminó no cuenta, así que puede vincular de nuevo a dos personas después de una pausa.

## Desde la API o un asistente

Todo lo que se hace en esta pantalla puede hacerse también con la [referencia de la API](/docs/api) y con un asistente conectado como explica la [guía de MCP](/docs/mcp). Pídale que añada a la esposa de Kevin, o a un hijo cuyo nombre no conoce, y los registrará como contactos parciales salvo que pida una ficha propia.

## Pasos siguientes

- @doc(relationships.edit, "Anote cuándo terminó una relación"), o cambie su tipo.
- @doc(life-events.record, "Anote algo que ocurrió") a ambas personas.
