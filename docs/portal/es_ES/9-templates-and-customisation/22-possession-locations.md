---
id: customise.possession-locations
title: Registre dónde se guarda una pertenencia
description: Registre dónde se guarda ahora una pertenencia, trasládela a otro sitio y siga la pista de todos los lugares donde ha estado.
slug: registre-donde-se-guarda-una-pertenencia
section: plantillas-y-personalizacion
last_updated: 2026-11-20
---

# Registre dónde se guarda una pertenencia

Las cosas se mueven. Un reloj va al joyero una semana, un cuadro sale del recibidor hacia el despacho, una caja de cartas va a un trastero mientras está fuera. La sección **Ubicaciones** de una de sus @doc(customise.possessions, "pertenencias") responde a dos preguntas: ¿dónde está ahora y dónde ha estado?

El futbolín de Chandler y Joey estuvo en su salón desde 1996, pasó al trastero en 2004 cuando se mudaron, y volvió a la casa nueva de Joey en 2005. Son tres estancias: una en el salón, una en el trastero y una en casa de Joey, que es donde está ahora el futbolín.

Abra una pertenencia y elija **Ubicaciones** en la lista de sus secciones. El número que aparece al lado indica cuántas estancias tiene.

## Estancias y ubicaciones

Una estancia es un lugar y los días que la pertenencia pasó allí. El lugar es una de sus @doc(customise.locations, "ubicaciones"), definida una sola vez en los ajustes y compartida por todas las pertenencias. **Gestionar ubicaciones**, en la parte superior de la sección, las abre.

La estancia sin día de salida es la estancia abierta: donde está ahora la pertenencia. Una pertenencia tiene como máximo una. Es también la ubicación que se muestra en **Todas las pertenencias** y en la página de la pertenencia, así que nunca se contradicen.

## Leer dónde está y dónde ha estado

Cuando la pertenencia tiene una estancia abierta, **Guardada ahora en** muestra la ubicación con los lugares que la rodean, como `Central Perk › Back room`, y la dirección del lugar más cercano que tenga una. Debajo, **Desde** indica el día en que llegó, **Tiempo allí** cuánto tiempo lleva allí y **Por qué está allí** el motivo que indicó.

Cuando no hay ninguna estancia abierta, la sección dice que la pertenencia no se guarda en ningún sitio ahora mismo.

A continuación van **Todas las estancias**, la más reciente primero, con cuántas estancias hay y en cuántas ubicaciones. Cada estancia indica su ubicación, su periodo, cuánto duró, su motivo y su nota. La abierta dice **Aquí ahora**. Cuando no se registró nada entre dos estancias, una línea entre ellas dice durante cuánto tiempo.

## Trasladarla a otro sitio

Trasladar una pertenencia cierra la estancia donde está ahora y abre la siguiente, el mismo día.

::::steps
:::step title="Abra el formulario"
En **Ubicaciones**, elija **Trasladar a otro sitio**.

::screenshot{label="La página Ubicaciones del anillo de compromiso, con el botón Trasladar a otro sitio y su estancia en el Dormitorio de Mi casa" src="1-possessions.locationStays.index.webp"}
:::

:::step title="Elija adónde va"
Elija una ubicación en **Mover a**. Cada una se muestra con los lugares en cuyo interior está, de modo que se distinguen dos estantes con el mismo nombre.
:::

:::step title="Diga cuándo y por qué"
**Trasladada el** viene con la fecha de hoy; cámbielo si el traslado ocurrió antes. Añada un **Motivo** y una **Nota** si merece la pena recordarlos. Una línea debajo del formulario indica qué estancia se cierra y cuál se abre.
:::

:::step title="Guarde el traslado"
Elija **Trasladarla**.
:::
::::

Un traslado se rechaza cuando la pertenencia ya está en esa ubicación, y cuando su día es anterior al día en que empezó la estancia abierta. En este segundo caso, corrija en su lugar la estancia abierta.

Elegir una ubicación cuando @doc(customise.possessions, "añade una pertenencia") abre su primera estancia, el día en que la añade. Cambiar la ubicación en el formulario de edición de la pertenencia es un traslado fechado ese día, y vaciarla cierra la estancia abierta ese día.

## Corregir una estancia

La memoria no siempre acierta. Elija **Corregir** en una estancia para cambiar su ubicación, el día de llegada, el día de salida, su motivo o su nota. Deje **Llegada** vacía cuando no sepa el día.

Corregir una estancia cambia solo esa estancia. Las estancias anteriores y posteriores conservan sus fechas, así que corríjalas también si cambiaron. Una estancia pasada siempre conserva un día de salida. La estancia abierta no tiene ninguno: traslade la pertenencia para cerrarla.

## Eliminar una estancia

Elija **Eliminar** en una estancia registrada por error. Su periodo aparece entonces como sin registrar, y la ubicación en sí se queda en sus ubicaciones. Eliminar la estancia abierta deja a la pertenencia sin ubicación actual hasta que la traslade.

:::warning
Eliminar una estancia no se puede deshacer.
:::

Elija **Eliminar** otra vez para confirmar, o **Conservarla** para dejarla como estaba. Eliminar una pertenencia elimina también sus estancias.

## Una ubicación con historial no se puede eliminar

Una ubicación a la que remite cualquier estancia, la actual o una pasada, no se puede eliminar de sus ubicaciones, para que el historial de sus pertenencias nunca se pierda por accidente. Los ajustes indican cuántas estancias hay. Corrija o elimine antes esas estancias.

## Desde la API o un asistente

Las estancias también se pueden enumerar, trasladar, corregir y eliminar mediante la [referencia de la API](/docs/api) y con un asistente conectado, como explica la [guía de MCP](/docs/mcp).
