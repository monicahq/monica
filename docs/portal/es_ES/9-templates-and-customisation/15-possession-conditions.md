---
id: customise.possession-conditions
title: Diga en qué estado están sus cosas
description: Defina los estados en que puede estar una pertenencia, del mejor al peor, cada uno con su color.
slug: diga-en-que-estado-estan-sus-cosas
section: plantillas-y-personalizacion
last_updated: 2026-12-20
---

# Diga en qué estado están sus cosas

El estado de una pertenencia dice en qué condiciones está una cosa: **Nuevo**, **Usado**, **Roto**. Un @doc(customise.possession-types, "tipo") dice lo que es una cosa, una @doc(customise.locations, "ubicación") dice dónde está, una @doc(customise.possession-tags, "palabra clave") dice lo que quiere recordar sobre ella y un estado dice cómo ha resistido el paso del tiempo. Los estados pertenecen a su cuenta, así que todas las bóvedas usan la misma lista.

Abra sus ajustes y, en **Pertenencias**, elija **Estados de pertenencia**.

Su cuenta empieza con seis, del mejor al peor: **Nuevo**, **Como nuevo**, **Usado**, **Desgastado**, **Dañado** y **Roto**. Están escritos en el idioma que usó al crear su cuenta, y puede cambiar, mover o eliminar cualquiera de ellos.

Una pertenencia todavía no tiene un estado propio. La lista se ofrece cuando registra el estado antes y después de una @doc(customise.possession-maintenance, "tarea de mantenimiento"), y el estado en que salió y volvió un @doc(customise.possession-loans, "préstamo").

## Añadir un estado

::::steps
:::step title="Póngale nombre"
En **Añadir un estado**, escriba `Mint` en **Nombre**. Un estado admite hasta 50 caracteres.

::screenshot{label="La pantalla Estados de pertenencia, con el formulario Añadir un estado encima de la lista de estados, de Nuevo a Roto" src="1-settings.possessionConditions.index.webp"}
:::

:::step title="Elija su icono y su color"
Elija **Icono** para escoger un glifo, o **Sin icono** para no poner ninguno. Elija **Color** para escoger uno de los ocho colores. La vista previa de abajo muestra cómo se verá el estado.
:::

:::step title="Añádalo"
Elija **Añadir estado** o pulse Intro. El estado se une al final de la lista de **Sus estados**.
:::
::::

Dos estados no pueden compartir nombre, ni siquiera escritos con mayúsculas distintas: si **Usado** está en la lista, `used` se rechaza.

## Ordenar los estados

La lista se lee del mejor al peor, y el orden es suyo. Arrastre un estado por su asa a otro sitio, o use sus botones **Subir** y **Bajar**, que también funcionan con el teclado. Después de un movimiento, el foco se queda en el estado que movió.

## Cambiar o eliminar un estado

Elija **Editar** en un estado para cambiarle el nombre, el icono o el color y luego **Guardar los cambios**. **Cancelar**, o la tecla Escape, lo deja como estaba. El estado conserva su lugar en la lista.

Elija **Eliminar** en un estado y confirme. La eliminación no se puede deshacer, y los estados que le siguen suben para cubrir el hueco. Si elimina los seis, no se vuelven a añadir.

## Desde la API o un asistente

Todo lo que permite esta pantalla también se puede hacer mediante la [referencia de la API](/docs/api) y con un asistente conectado, como explica la [guía de MCP](/docs/mcp).
