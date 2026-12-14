---
id: customise.possession-valuations
title: Registre cuánto vale una pertenencia
description: Registre estimaciones de lo que vale una pertenencia, cada una con su fecha, y vea cómo ha evolucionado su valor con los años.
slug: registre-cuanto-vale-una-pertenencia
section: plantillas-y-personalizacion
last_updated: 2026-11-20
---

# Registre cuánto vale una pertenencia

Una valoración dice cuánto valía una de sus @doc(customise.possessions, "pertenencias") en un día concreto, y de dónde viene esa cifra: su propia estimación, una tasación, una declaración al seguro, el resultado de una subasta, un anuncio comparable o una oferta que recibió. La última valoración por fecha es lo que vale la pertenencia ahora.

Monica Geller estimó el anillo de su abuela en 1500 $ en 2019, a partir de anuncios de anillos parecidos. En marzo de 2026 un joyero lo tasó en 2100 $. Registra ambas, y la tasación pasa a ser el valor actual del anillo.

Abra una pertenencia y elija **Valoraciones** en la lista de sus secciones. El número que aparece al lado indica cuántas valoraciones contiene.

## Por qué las valoraciones nunca se editan

Cada valoración se conserva exactamente como la registró, así que la lista muestra cómo ha evolucionado el valor con los años. Para corregir una cifra, registre una valoración nueva en lugar de cambiar la antigua. Una valoración con fecha anterior a la actual pasa al historial, y el valor actual se queda donde está.

Use una valoración siempre que alguien ponga una cifra a la pertenencia. El **Valor declarado** que da al añadir una pertenencia es lo que costaría reponerla; cuando la pertenencia contiene una valoración, esta ocupa su lugar en todos los sitios donde se muestra un valor actual.

## Leer cuánto vale

La parte superior de la sección vuelve a leer el valor:

- **Valor actual**: el importe de la última valoración, con su tipo y su fecha.
- **Cambio respecto a la anterior**: cuánto subió o bajó desde la valoración anterior.
- **Asegurada por**: lo que cubre su @doc(customise.possession-insurance, "registro de seguro") activo. Cuando es inferior al valor actual, indica por cuánto.

Dos importes solo se comparan cuando están en la misma moneda. Nunca se convierte nada.

El **Resumen** de la pertenencia muestra el mismo valor actual, de dónde viene y cómo cambió, con un enlace para registrar uno nuevo. La sección **Seguro** también compara con él el valor asegurado.

## Registrar una valoración

::::steps
:::step title="Abra el formulario"
En **Valoraciones**, elija **Registrar una valoración**. También puede elegir **Registrar una valoración** en el menú junto a **Editar**, en la parte superior de la pertenencia.

::screenshot{label="La página Valoraciones del anillo de compromiso, con el botón Registrar una valoración y su historial de tres valoraciones" src="1-possessions.valuations.index.webp"}
:::

:::step title="Diga de dónde viene la cifra"
Elija un **Tipo**, la **Fecha** a la que se aplica la cifra y una **Confianza** si sabe lo segura que es: cierta, probable o incierta.
:::

:::step title="Introduzca el importe"
Rellene el **Importe** y su **Moneda**. Una línea debajo indica qué cambia la valoración: si pasa a ser el valor actual y cuánto lo mueve.
:::

:::step title="Guárdela"
Si lo desea, añada quién dio la cifra, cómo, un número de referencia, un enlace donde se pueda comprobar, una nota, o un certificado o un anuncio, y luego elija **Añadir valoración**.
:::
::::

El tipo, la fecha, el importe y su moneda son obligatorios.

## Leer el historial

Las valoraciones se enumeran con la más reciente primero, y la que da el valor actual está marcada con **Valor actual**. Cada una indica su tipo, su fecha, quién la dio, su importe y cómo cambió respecto a la anterior, y luego su confianza, su método, su referencia, su enlace de origen, su nota y los documentos adjuntos.

## Eliminar una

Elimine una valoración solo cuando se registró por error, como una introducida dos veces. Elija **Eliminar** y la advertencia dice en qué se convierte el valor actual cuando ya no esté.

:::warning
Eliminar una valoración no se puede deshacer, y los documentos adjuntos se van con ella.
:::

Elija **Eliminar** otra vez para confirmar, o **Conservarla** para dejarla como estaba. Eliminar una pertenencia elimina también sus valoraciones.

## Desde la API o un asistente

Las valoraciones también se pueden enumerar, registrar y eliminar mediante la [referencia de la API](/docs/api) y con un asistente conectado, como explica la [guía de MCP](/docs/mcp).
