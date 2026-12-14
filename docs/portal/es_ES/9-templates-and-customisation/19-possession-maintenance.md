---
id: customise.possession-maintenance
title: Registre el trabajo realizado en una pertenencia
description: Registre el trabajo realizado en una pertenencia, un registro por cada tarea, y vea cuándo toca la siguiente.
slug: registre-el-trabajo-realizado-en-una-pertenencia
section: plantillas-y-personalizacion
last_updated: 2026-11-20
---

# Registre el trabajo realizado en una pertenencia

Un registro de mantenimiento dice qué trabajo se hizo en una de sus @doc(customise.possessions, "pertenencias"), quién lo hizo y cuándo debería repetirse. Cada registro es una tarea sobre un ejemplar: una inspección, una limpieza, una reparación, una restauración. La lista de registros es el historial de cómo se ha cuidado la pertenencia.

Rachel Green lleva el reloj de su abuela a un relojero para una revisión el 12 de marzo de 2026 por 40 $. Entró en estado **Desgastado** y salió **Como nuevo**, y el relojero le pide que se lo enseñe de nuevo dentro de un año. Rachel añade un registro de mantenimiento para esa tarea. Cuando lleve el reloj otra vez el año que viene, añadirá otro.

Abra una pertenencia y elija **Mantenimiento** en la lista de sus secciones, entre **Procedencia** y **Préstamos**. El número que aparece al lado indica cuántos registros contiene.

## Qué contiene un registro

- **Tipo**: qué clase de tarea fue. Elija entre **Inspección**, **Limpieza**, **Revisión**, **Reparación**, **Restauración**, **Sustitución de piezas**, **Conservación** u **Otro**. Cada tipo tiene su propio color en la lista.
- **Título**: lo que se hizo, en pocas palabras, como `Annual service` o `New strap`.
- **Realizado por**: la persona o el taller que hizo la tarea, escrito como texto.
- **Realizado el**: el día en que se hizo la tarea. No puede estar en el futuro.
- **Coste** y **Moneda**: lo que costó la tarea. Un coste necesita su moneda y no puede ser inferior a cero.
- **Estado antes** y **Estado después**: el estado en que estaba la pertenencia antes y después de la tarea. Juntos muestran lo que cambió la tarea.
- **Próxima dosis**: el día en que la tarea debería repetirse. No puede ser anterior al día en que se hizo la tarea.
- **Descripción**: lo que se encontró y lo que se hizo, con tanto detalle como quiera.

Los estados son los de su cuenta, enumerados en el orden que les dio en @doc(customise.possession-conditions, "Estados de pertenencia"). Si cambia el nombre de un estado allí, todos los registros muestran el nombre nuevo. Si elimina uno, los registros que lo nombraban muestran **Sin registrar** en ese lado.

El coste se guarda solo en el registro. No se cuenta en las @doc(customise.possession-transactions, "transacciones") de la pertenencia ni en su valor declarado, y nunca se convierte a otra moneda. Si quiere que el dinero aparezca con las transacciones, registre también una transacción.

## Añadir un registro

::::steps
:::step title="Abra el formulario"
En **Mantenimiento**, elija **Registro de mantenimiento**. El formulario **Nuevo registro de mantenimiento** se abre encima de la lista.

::screenshot{label="La página Mantenimiento del anillo de compromiso, con el botón Registro de mantenimiento y la limpieza y revisión de las garras en la lista" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Diga qué se hizo"
Elija un **Tipo**, escriba un **Título** e introduzca el día en **Realizado el**.
:::

:::step title="Añada los detalles que tenga"
Rellene **Realizado por**, el **Coste** y su **Moneda**, el **Estado antes** y el **Estado después**, el día de la **Próxima dosis** y una **Descripción**, si los conoce.

::screenshot{label="El formulario del registro de mantenimiento, rellenado con la limpieza y revisión de las garras del anillo de compromiso, con su coste, los estados y la fecha de la próxima vez" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="Guárdelo"
Elija **Añadir registro**. El registro se une a la lista y el contador junto a **Mantenimiento** lo refleja.
:::
::::

El tipo, el título y el día de realización son obligatorios. Todo lo demás se puede dejar vacío y añadirse más tarde.

## Leer la lista

La tarea más reciente va primero. Cuando dos tareas se hicieron el mismo día, la que añadió en último lugar va antes.

Cada registro indica su tipo, su título, su coste (o **Sin coste**), quién la realizó, el día en que se realizó, el estado antes y después (por ejemplo **Desgastado → Como nuevo**), el día de la próxima vez (o **Sin programar**) y su descripción.

## Cuando una tarea está atrasada

El último registro lleva una marca **Atrasado** cuando su fecha de próxima vez ya ha pasado. Una fecha de próxima vez de hoy no está atrasada hasta mañana.

Solo el último registro puede estar atrasado. Una tarea posterior sustituye la programación de una anterior: si el reloj debía revisarse en febrero y Rachel lo llevó en marzo, la fecha de febrero ya no importa, y solo cuenta la fecha fijada en marzo.

## Corregir o eliminar uno

Cada tarea es su propio registro. Cuando el trabajo se hace de nuevo, añada un registro nuevo en lugar de editar el antiguo, para que el historial quede completo.

Para corregir un error, elija **Editar** en el registro. El formulario **Editar registro de mantenimiento** se abre ya rellenado. Cambie lo que necesite y elija **Guardar los cambios**. El orden de la lista y la marca **Atrasado** siguen el cambio.

:::warning
Eliminar un registro no se puede deshacer, y el historial de mantenimiento pierde esa tarea.
:::

Elija **Eliminar**, lea la advertencia y luego elija **Eliminar** otra vez, o **Conservarla** para dejarlo como estaba. Eliminar una pertenencia elimina también sus registros de mantenimiento.

## Lo que todavía no existe

Todavía no se pueden adjuntar documentos, como una factura o un certificado del taller, a un registro de mantenimiento. Por ahora, escriba en la descripción lo que importe de ellos.

## Desde la API o un asistente

Los registros de mantenimiento también se pueden enumerar, añadir, cambiar y eliminar mediante la [referencia de la API](/docs/api) y con un asistente conectado, como explica la [guía de MCP](/docs/mcp).
