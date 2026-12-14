---
id: customise.possession-provenance
title: Registre de dónde viene una pertenencia
description: Registre dónde se fabricó una pertenencia, quién ha sido su dueño o la ha tenido, y qué lo demuestra, en el orden en que ocurrió.
slug: registre-de-donde-viene-una-pertenencia
section: plantillas-y-personalizacion
last_updated: 2026-11-20
---

# Registre de dónde viene una pertenencia

La procedencia de una de sus @doc(customise.possessions, "pertenencias") es su historia: dónde se fabricó, quién ha sido su dueño, quién la tuvo durante un tiempo y qué lo demuestra. Cada momento de esa historia es un evento, y los eventos se leen en el orden en que ocurrieron.

Monica Geller conserva el anillo de su abuela. Se fabricó en Nueva York hacia 1940, su abuela se lo dejó a su madre en 1985 y su madre se lo regaló para su boda en 2001. Un joyero lo certificó en 2026. Son cuatro eventos: un origen, una herencia, un regalo y una autenticación.

Abra una pertenencia y elija **Procedencia** en la lista de sus secciones. El número que aparece al lado indica cuántos eventos contiene.

## Qué cabe aquí y qué no

La procedencia registra quién tuvo la pertenencia y cómo se sabe. No contiene dinero. Cuando un momento costó algo, como una compra, registre el precio como una @doc(customise.possession-transactions, "transacción") y vincule el evento a ella. El evento muestra entonces el total de la transacción, y nunca se escribe un precio dos veces.

Use un evento para todo lo que cuente la historia: el origen, una compra, un regalo, una herencia, una venta, una estancia con otra persona, una pérdida y una recuperación, un certificado, una exposición, una mención en un catálogo.

## Leer la historia

La parte superior de la sección resume los eventos:

- **Origen**: dónde se fabricó la pertenencia, leído de su evento de origen, con su fecha y si está verificado.
- **Cadena de propiedad**: cuántos dueños se conocen, nombrados en orden. Provienen del campo **A** de los eventos de propiedad.
- **Verificado**: cuántos eventos están respaldados por un registro y cuántos descansan solo en la memoria.

A continuación van los eventos, los más antiguos primero. Un evento de fecha desconocida va el último. Cada uno indica su fecha, su tipo, si está verificado, su título, de quién pasó a quién y dónde, y su descripción, referencia y enlace de origen cuando los hay. Un evento vinculado muestra además su transacción y lo que costó; elíjala para abrir **Transacciones**.

Elija **Todos los eventos**, **Propiedad**, **Custodia** o **Autenticidad** encima de la lista para ver una clase cada vez.

## Añadir un evento

::::steps
:::step title="Abra el formulario"
En **Procedencia**, elija **Añadir un evento**.

::screenshot{label="La página Procedencia del anillo de compromiso, con el botón Añadir un evento y tres eventos en la lista" src="1-possessions.provenance.index.webp"}
:::

:::step title="Diga qué ocurrió"
Elija un **Tipo** y, si lo desea, póngale un **Título**. Si se deja vacío, el evento toma el nombre de su tipo.
:::

:::step title="Diga cuándo, con la precisión que conozca"
Elija una **Precisión de la fecha**: una fecha exacta, un mes y un año, un año, alrededor de un año o desconocida. El campo de fecha cambia para corresponderse, y un evento alrededor de un año se lee «Hacia 1940».

::screenshot{label="El formulario del evento de procedencia, rellenado con el origen del anillo de compromiso, engastado a mano en Nueva York hacia el año 2000" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Diga quién y dónde"
Rellene **De parte de**, **A** y **Ubicación**, una descripción de lo que ocurrió y cómo se sabe, un número de referencia y un enlace de origen.
:::

:::step title="Vincúlelo y guárdelo"
Elija una **Transacción vinculada** cuando el momento costó algo, marque **Este evento ha sido verificado** cuando un documento, un registro o un experto lo confirme, y luego elija **Añadir evento**.
:::
::::

Solo el tipo y la precisión de la fecha son obligatorios. La memoria familiar por sí sola queda sin verificar: marque la casilla cuando un registro la respalde.

## Cambiar o eliminar un evento

Elija **Editar** en un evento para corregirlo. Se mueve a su nuevo lugar en la lista cuando cambia su fecha.

Elija **Eliminar** para quitar un evento registrado por error. La transacción a la que está vinculado se queda en **Transacciones**.

:::warning
Eliminar un evento no se puede deshacer.
:::

Elija **Eliminar** otra vez para confirmar, o **Conservarla** para dejarlo como estaba. Eliminar una transacción conserva los eventos vinculados a ella, sin el vínculo. Eliminar una pertenencia elimina también sus eventos.

## Desde la API o un asistente

Los eventos también se pueden enumerar, registrar, cambiar y eliminar mediante la [referencia de la API](/docs/api) y con un asistente conectado, como explica la [guía de MCP](/docs/mcp).
