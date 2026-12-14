---
id: customise.possession-transactions
title: Registre lo que cambió de manos
description: Registre cada vez que el dinero o la propiedad cambió de manos para una pertenencia, y vea cómo se lee su adquisición a partir de ellas.
slug: registre-lo-que-cambio-de-manos
section: plantillas-y-personalizacion
last_updated: 2026-11-20
---

# Registre lo que cambió de manos

Una transacción es un momento en que el dinero o la propiedad cambió de manos para una de sus @doc(customise.possessions, "pertenencias"): el día en que la compró, el envío que pagó, la herencia que se la hizo llegar, la venta que se la llevó.

Monica Geller compró una batidora de pie por 299 $ más 24 $ de impuestos, pagó 15 $ por el envío y más tarde pagó 40 $ por una reparación. Registradas como transacciones, la página de la pertenencia le dice cuándo la obtuvo, cuánto le costó y cuánto le ha costado desde entonces.

Abra una pertenencia y elija **Transacciones** en la lista de sus secciones. El número que aparece al lado indica cuántas contiene.

## Por qué importa

La primera compra, permuta, regalo recibido o herencia es la **adquisición** de la pertenencia. La parte superior de la sección la vuelve a leer:

- **Adquisición**: el día, y cómo y de quién.
- **Precio de adquisición**: el total de esa transacción, en su moneda.
- **Costes desde**: las comisiones, los impuestos, el envío y demás dinero gastado a partir de ese día, menos cualquier reembolso.

No se copia nada en la propia pertenencia, así que corregir la transacción corrige los tres datos. El **Resumen** de la pertenencia lee sus líneas **Adquisición** y **De parte de** de la misma transacción.

Los importes nunca se convierten. Los costes en una moneda distinta de la de la adquisición se dejan fuera de **Costes desde**, y la línea de debajo indica cuántos se dejaron fuera.

## Registrar una transacción

::::steps
:::step title="Abra el formulario"
En **Transacciones**, elija **Añadir una transacción**.

::screenshot{label="La página Transacciones del anillo de compromiso, con el botón Añadir una transacción y la compra en Tiffany en la lista" src="1-possessions.transactions.index.webp"}
:::

:::step title="Diga qué ocurrió"
Elija un **Tipo**. Compra, venta, permuta, regalo recibido, regalo hecho y herencia cambian quién es el dueño; reembolso, comisión, impuesto, envío y otro solo mueven dinero. El campo siguiente pide un nombre que corresponda, como **Vendedor** para una compra.
:::

:::step title="Introduzca las cifras"
Rellene el **Importe**, el **Impuesto**, las **Comisiones** y el **Envío** que conozca, y elija la **Moneda** en que están. La línea de abajo los suma mientras escribe. Rellene **Total** solo cuando el total real difiera de esa suma.
:::

:::step title="Guárdela"
Si lo desea, añada una fecha, un número de referencia, un enlace donde se pueda comprobar o una nota, y luego elija **Añadir transacción**.
:::
::::

Solo el tipo es obligatorio, y una moneda en cuanto introduce una cifra. Una herencia recordada sin fecha ni precio merece igualmente registrarse: aparece como **Fecha desconocida** y cuenta como la más antigua.

## Leer la lista

La lista muestra primero la transacción más reciente. **Cambios de propiedad** muestra las compras, ventas, regalos, permutas y herencias; **Todas las transacciones** añade las comisiones, impuestos, envíos y reembolsos. Cada transacción indica su total y cómo se llegó a él, sus cuatro cifras, su nota, su referencia y su enlace, y cuándo se añadió y se cambió por última vez. La adquisición lleva una marca **Adquisición**.

## Conserve la factura o el recibo

Elija un archivo en **Factura o recibo** mientras añade una transacción, o en **Adjuntar una factura o un recibo** en una transacción ya registrada, y luego elija **Adjuntar**. Cada documento muestra su nombre, su clase y su tamaño, y se abre al elegirlo. Un documento cuenta para el almacenamiento de su cuenta.

Para quitar uno, elija **Quitar** a su lado y confirme. Eliminar una transacción elimina también sus documentos.

## Corregir o eliminar una

Elija **Editar** en una transacción para abrirla en el formulario, cambie lo que necesite y elija **Guardar los cambios**.

:::warning
Eliminar una transacción no se puede deshacer. Cuando era la adquisición, la siguiente compra, permuta, regalo recibido o herencia más antigua ocupa su lugar, y la advertencia la nombra antes de que confirme.
:::

Elija **Eliminar**, lea la advertencia y luego elija **Eliminar** otra vez, o **Conservarla** para dejarla como estaba. Eliminar una pertenencia elimina también sus transacciones. Un @doc(customise.possession-provenance, "evento de procedencia") vinculado a una transacción eliminada se conserva, sin el vínculo.

## Pertenencias registradas antes de las transacciones

Una pertenencia registrada antes como comprada, regalada, heredada o fabricada ahora contiene una transacción que lo dice, con la fecha que tenía, y que nombra a la persona de quien vino. No tiene cifras, porque no se registró ninguna: edítela para añadir el precio.

## Desde la API o un asistente

Las transacciones también se pueden enumerar, registrar, cambiar y eliminar, y sus documentos se pueden adjuntar y quitar, mediante la [referencia de la API](/docs/api) y con un asistente conectado, como explica la [guía de MCP](/docs/mcp).
