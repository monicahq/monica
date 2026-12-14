---
id: customise.possession-loans
title: Registre quién tiene una pertenencia
description: Registre una pertenencia prestada a alguien o tomada prestada de alguien, vea quién la tiene ahora y márquela como devuelta.
slug: registre-quien-tiene-una-pertenencia
section: plantillas-y-personalizacion
last_updated: 2026-11-20
---

# Registre quién tiene una pertenencia

Las cosas salen de sus manos sin cambiar de dueño. Una cámara va a casa de un amigo para las vacaciones, un cuadro va a un museo para una exposición, un taladro llega del vecino para un fin de semana. La sección **Préstamos** de una de sus @doc(customise.possessions, "pertenencias") responde a dos preguntas: ¿quién la tiene ahora y cuándo hay que devolverla?

Ross prestó su teclado a Phoebe el 2 de mayo, para un concierto, y ella prometió devolverlo antes del 10. Es un préstamo: prestado a Phoebe, activo, con devolución prevista el 10 de mayo.

Abra una pertenencia y elija **Préstamos** en la lista de sus secciones. El número que aparece al lado indica cuántos préstamos tiene.

## Préstamos y propiedad

Un préstamo nunca cambia quién es el dueño de la pertenencia, así que no añade nada a sus @doc(customise.possession-transactions, "transacciones"). Registra una persona, un sentido y unos días.

- **Prestado** significa que la pertenencia salió de sus manos. **Tomado prestado** significa que llegó a ellas desde otra persona.
- Un préstamo está **Planificado**, **Activa** o **Devuelto**. Una pertenencia tiene como máximo un préstamo activo, ya que no puede estar en dos sitios a la vez.
- La persona es uno de sus contactos de la misma bóveda, así que el préstamo aparece también en su página.

## Ver quién la tiene

Cuando un préstamo está activo, un panel en la parte superior de la sección indica quién ha tenido la pertenencia desde cuándo y cuándo hay que devolverla. Una vez pasado el día de devolución, indica hace cuántos días fue. Sin un préstamo activo, la sección dice que no está prestada a nadie ahora mismo.

A continuación van **Todos los préstamos**, el más reciente primero, con cuántos préstamos hay y cuántos de ellos se prestaron. Cada préstamo indica la persona, un estado, su periodo, su motivo, y el estado en que salió, el estado en que volvió o su día de devolución, y cualquier fianza. El estado dice **Con esa persona ahora** para un préstamo activo, **Atrasado** una vez pasado su día de devolución, **Planificado** o **Devuelto**.

## Préstele la pertenencia a alguien

::::steps
:::step title="Abra el formulario"
En **Préstamos**, elija **Añadir un préstamo**.

::screenshot{label="La página Préstamos del anillo de compromiso, con el botón Añadir un préstamo y el préstamo a Rachel Green en la lista como devuelto" src="1-possessions.loans.index.webp"}
:::

:::step title="Diga en qué sentido va"
Elija **Prestado** o **Tomado prestado** en **Sentido**, y el **Estado**. Un préstamo nuevo empieza como activo.
:::

:::step title="Elija la persona"
Escriba un nombre en **Contacto** y elija a la persona entre sus contactos de esta bóveda. Cuando nadie coincide, elija **Crear** para anotar un contacto nuevo junto con el préstamo. Solo hace falta un nombre de pila; el resto de su página se puede rellenar más tarde.
:::

:::step title="Añada los detalles"
**Comenzó el** viene con la fecha de hoy. Añada el día de **Devolución prevista**, el estado en que salió, una fianza y su moneda, y un **Motivo** si merece la pena recordarlos. Una línea debajo del formulario resume lo que registra el préstamo.

::screenshot{label="El formulario del préstamo, rellenado con el préstamo del anillo de compromiso a Rachel Green, con sus fechas, estados y motivo" src="2-possessions.loans.edit.webp"}
:::

:::step title="Guarde el préstamo"
Elija **Añadir préstamo**.
:::
::::

Un préstamo se rechaza cuando otro préstamo de la misma pertenencia ya está activo. Marque antes ese como devuelto.

## Marcarla como devuelta

Cuando la pertenencia vuelve, elija **Marcar como devuelto** en el panel o en el préstamo. El formulario se abre con el estado en **Devuelto** y **Devuelto el** en hoy. Añada el estado en que volvió y luego elija **Guardar los cambios**.

## Consérvelo en la procedencia

Algunos préstamos forman parte de la historia de una pertenencia: un cuadro mostrado en una exposición, un reloj fotografiado para un libro. Marque **Añadir a la procedencia** y el préstamo registra un cambio de custodia en la @doc(customise.possession-provenance, "procedencia") cuando empieza y otro cuando termina. Editar el préstamo mantiene ambos al día, y desmarcar la casilla los elimina. Los préstamos personales pueden dejarse fuera.

## Editar o eliminar un préstamo

Elija **Editar** en un préstamo para cambiar cualquier dato. Elija **Eliminar** en un préstamo registrado por error.

:::warning
Eliminar un préstamo no se puede deshacer. Sus eventos de procedencia se eliminan con él.
:::

Elija **Eliminar** otra vez para confirmar, o **Conservarla** para dejarlo como estaba. La persona se queda en sus contactos. Eliminar una pertenencia elimina también sus préstamos.

## En la página de la persona

Quien haya tenido o prestado una de sus pertenencias muestra un panel **Préstamos** en su página, y cada préstamo lleva a la pertenencia. Eliminar ese contacto conserva el préstamo, que entonces nombra a un contacto eliminado. Fusionar dos contactos reúne sus préstamos, y deshacer la fusión se los devuelve.

## Desde la API o un asistente

Los préstamos también se pueden enumerar, registrar, cambiar y eliminar mediante la [referencia de la API](/docs/api) y con un asistente conectado, como explica la [guía de MCP](/docs/mcp).
