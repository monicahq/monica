---
id: customise.possession-insurance
title: Registre cómo está asegurada una pertenencia
description: Registre quién asegura una pertenencia, por cuánto y hasta cuándo, un registro por cada periodo de póliza.
slug: registre-como-esta-asegurada-una-pertenencia
section: plantillas-y-personalizacion
last_updated: 2026-11-20
---

# Registre cómo está asegurada una pertenencia

Un registro de seguro dice quién asegura una de sus @doc(customise.possessions, "pertenencias"), por cuánto y hasta cuándo. Cada registro cubre un periodo de póliza, así que la lista de registros es el historial de cómo estuvo cubierta la pertenencia.

Monica Geller asegura el anillo de su abuela con el seguro de su casa por 1900 $, declarado individualmente, hasta el 1 de enero de 2027. Cuando la póliza se renueva con un valor nuevo, añade un registro nuevo y marca el antiguo como vencido.

Abra una pertenencia y elija **Seguro** en la lista de sus secciones, justo debajo de **Transacciones**. El número que aparece al lado indica cuántos registros contiene.

## Por qué importa

La parte superior de la sección vuelve a leer la cobertura:

- **Asegurada por ahora**: el valor asegurado del registro activo, la aseguradora y si la pertenencia está declarada individualmente o dentro del contenido general de la vivienda.
- **Valor estimado actual**: la última @doc(customise.possession-valuations, "valoración") de la pertenencia, o su valor declarado mientras no tenga ninguna, y cómo se compara con el valor asegurado.
- **Próxima renovación**: el día en que el registro activo termina o se renueva, y cuánto falta.

Cuando la pertenencia está asegurada por menos que ese valor, una advertencia indica por cuánto y sugiere pedir a la aseguradora que actualice el valor asegurado antes de la renovación. Los dos valores solo se comparan cuando están en la misma moneda. Nunca se convierte nada.

El **Resumen** de la pertenencia lee su línea **Asegurado** del mismo registro.

## Añadir un registro

::::steps
:::step title="Abra el formulario"
En **Seguro**, elija **Añadir un registro de seguro**.

::screenshot{label="La página Seguro del anillo de compromiso, con el botón Añadir un registro de seguro y la póliza de Chubb en la lista" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Indique la aseguradora y el estado"
Escriba la **Aseguradora** y elija un **Estado**: activo, pendiente, vencido o cancelado. El estado es el que elige; no cambia solo cuando pasa la fecha de fin.
:::

:::step title="Introduzca el valor y las fechas"
Rellene el **Valor asegurado** y su **Moneda**, y la **Franquicia** si la hay. Añada el día en que el periodo **Empieza** y el día en que **Termina o se renueva**, o deje el fin vacío para una póliza sin fecha de fin.

::screenshot{label="El formulario del registro de seguro, rellenado con la póliza de Chubb del anillo de compromiso, su valor asegurado, la moneda, la franquicia y la fecha de inicio" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Guárdelo"
Marque **Declarada individualmente en la póliza** cuando la póliza nombre esta pertenencia. Si lo desea, añada un número de póliza, lo que cubre, a quién llamar en la aseguradora o una nota, y luego elija **Añadir registro**.
:::
::::

La aseguradora, el estado y el valor asegurado con su moneda son obligatorios.

## Leer la lista

Los registros activos van primero, luego los pendientes, los vencidos y los cancelados, y dentro de cada grupo el de inicio más reciente va antes. Cada registro indica su aseguradora y su estado, lo que cubre, su valor asegurado, su número de póliza, su periodo, su franquicia, si está declarada individualmente, a quién llamar, su nota, y cuándo se añadió y se cambió por última vez.

## Corregir o eliminar uno

Cuando una póliza se renueva con un nuevo valor asegurado, o cambia de aseguradora, añada un registro nuevo en lugar de editar el antiguo. Elija **Editar** para corregir un error en un registro, cambie lo que necesite y elija **Guardar los cambios**. Los demás registros no se tocan.

:::warning
Eliminar un registro no se puede deshacer, y el historial de cobertura pierde ese periodo de póliza.
:::

Elija **Eliminar**, lea la advertencia y luego elija **Eliminar** otra vez, o **Conservarla** para dejarlo como estaba. Eliminar una pertenencia elimina también sus registros de seguro.

## Desde la API o un asistente

Los registros de seguro también se pueden enumerar, añadir, cambiar y eliminar mediante la [referencia de la API](/docs/api) y con un asistente conectado, como explica la [guía de MCP](/docs/mcp).
