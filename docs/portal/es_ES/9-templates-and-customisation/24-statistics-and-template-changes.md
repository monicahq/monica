---
id: templates.change-many
title: Vea cómo usan las plantillas sus registros y cambie muchos a la vez
description: Cuente las personas, animales u otros registros de una bóveda por plantilla y versión, vea qué campos están rellenados y mueva muchos registros a otra plantilla de una sola vez.
slug: vea-como-usan-las-plantillas-sus-registros-y-cambie-muchos-a-la-vez
section: plantillas-y-personalizacion
last_updated: 2026-11-25
---

# Vea cómo usan las plantillas sus registros y cambie muchos a la vez

Cada persona, animal u otro registro de una bóveda sigue una plantilla, y una versión precisa de ella. Con el tiempo, una bóveda acaba con registros repartidos entre varias plantillas y varias versiones. La página **Estadísticas** le muestra ese reparto de un vistazo, le dice qué campos rellena la gente realmente y le permite mover muchos registros a otra plantilla en una sola decisión.

Si todavía no conoce las plantillas, @doc(templates.introduction) explica qué son, y @doc(templates.versions) explica por qué un registro se queda en la versión con la que se hizo.

## Abrir las estadísticas

Cada lista de registros tiene un botón **Estadísticas** junto a su botón de añadir: **Añadir a alguien** en la lista de personas, **Agregar Animal** en la lista de animales, y así con cada tipo de registro que haya creado. En una pantalla estrecha, el botón pasa al menú de la parte superior de la lista.

La página cuenta todos los registros de ese tipo de la bóveda en la que está. Una búsqueda, un filtro o una página que haya elegido en la lista no cambian las cifras. La línea bajo el título, como **Bóveda Family · No archivados: Animales**, le recuerda qué se cuenta.

## Qué muestra la página

### Resumen

Las cifras de la parte superior:

- **El número de registros**, como **Animales 18**. Los registros archivados no están incluidos.
- **Plantillas en uso**: cuántas plantillas siguen al menos uno de esos registros.
- **En versiones anteriores**: cuántos registros siguen una versión de su plantilla distinta de la que publica ahora. Esta cifra se oculta cuando es cero.
- **Archivados**, como **Archivados: Animales 2**. Los registros archivados se cuentan aquí y en ningún otro sitio.

Para las personas aparece además una cifra de **Contactos parciales**. Los contactos parciales cuentan en el total, se muestran aparte y se dejan fuera de los campos rellenados, porque todavía no están rellenados.

### Plantillas

Una fila por cada plantilla de ese tipo:

- el nombre de la plantilla, marcado como **Por defecto** cuando los registros nuevos de ese tipo empiezan con ella en esta bóveda, e **Inactivo** cuando está desactivada pero todavía la siguen algunos registros;
- cuántos registros la siguen y su proporción del total, como **14 Animales · 78 %**;
- las versiones en que están esos registros, como **v3 · 11 registros** y **v2 · 3 registros**.

Elija una versión para abrir la lista filtrada por esa plantilla y esa versión. Elija **Ver 14 Animales** para abrir la lista filtrada solo por la plantilla. La lista muestra los filtros en la parte superior, como **Plantilla: Pet** y **Versión: v2**. Quite uno eligiéndolo, o elija **Quitar filtros**.

Una plantilla que nadie sigue conserva su fila, con **0**, para que vea que está disponible.

### Campos rellenados

Elija una plantilla y, si quiere, una de sus versiones. Monica enumera cada campo de esa plantilla, agrupado por sección, con cuántos registros lo rellenan, como **Microchip number: 5 de 11 · 45 %**.

- El segundo número cuenta los registros a los que se ofrece el campo. Un campo añadido en la versión 3 solo se ofrece a los registros de la versión 3, y Monica dice **Disponible desde v3** debajo.
- Un registro cuenta una vez por campo, aunque contenga varios valores en él.
- Un valor apartado por un cambio de plantilla anterior no cuenta.
- Elija **Menos rellenados primero** para ver arriba los campos que la gente descuida, u **Orden del formulario** para leerlos como los muestra el formulario.

Cuando nadie sigue la plantilla que eligió, Monica dice **Todavía ningún registro usa esta plantilla.**

## Mover muchos registros a otra plantilla

El cambio de plantilla de una sola persona se explica en @doc(contacts.change-template). Cuando muchos registros necesitan el mismo cambio, hágalo desde las estadísticas.

::::steps
:::step title="Elija la plantilla que se abandona"
En la fila de **Plantillas** de la plantilla que sus registros abandonan, como **Caballo**, abra el menú y elija **Cambiar plantilla…**. El menú solo lo ofrece cuando la fila tiene registros y otra plantilla puede recibirlos.
:::

:::step title="Compruebe qué registros se mueven"
Monica muestra el lote, como **Caballo · 4 Animales · Bóveda Family**. Toma todos los registros de esa plantilla en esta bóveda que no estén archivados. Para tomar solo los registros de una versión, elija esa versión encima del recuento. Elija **Ver estos 4 Animales** para verlos en la lista.
:::

:::step title="Elija adónde van"
En **Mover a**, elija la plantilla que deben seguir los registros. Se ofrece cualquier otra plantilla que esté activada y tenga una versión publicada. Los registros pasan a la versión que publica ahora. Luego elija **Previsualizar cambios**.
:::

:::step title="Lea la previsualización"
Monica calcula lo que haría el movimiento, sin cambiar nada todavía, como se describe más abajo. Elija **Volver** para cambiar su elección.
:::

:::step title="Confirme"
Elija **Mover 4 Animales**. El número es el de registros que la previsualización dice que se pueden mover.
:::
::::

Monica muestra entonces el resultado. Un lote grande tarda un momento: la página muestra cuánto falta y se actualiza sola. Puede salir y volver después.

### Actualizar los registros a la versión más reciente de su plantilla

Cuando algunos registros de una plantilla están en una versión anterior, su fila ofrece **Actualizar a v3…**, con el nombre de la versión que la plantilla publica ahora. Son los mismos tres pasos, con el destino ya fijado y solo los registros de versiones anteriores incluidos. Incluso una bóveda con una sola plantilla puede usarlo.

### Lo que le dice la previsualización

La previsualización nombra el movimiento, como **Caballo → Pet v3**, dice cuántos registros se pueden mover y cuenta:

- **Registros listos para mover**;
- **Registros sin valores de campo apartados ni restaurados**: su página simplemente cambia de forma;
- **Registros con valores de campo apartados**: algunos de sus valores no tienen un campo correspondiente en la plantilla nueva;
- **Registros con valores de campo restaurados**: los valores apartados por un cambio anterior vuelven, porque la plantilla nueva vuelve a tener un campo para ellos;
- **Recordatorios en pausa** y **Recordatorios reanudados**.

Elija **Detalle por campo** para ver cada campo afectado y a cuántos registros concierne, como **Stable name · 2 Animales**.

**Apartado** significa que Monica conserva el valor pero ya no lo muestra, porque la página ya no lo pide. No se elimina nada. Un valor apartado vuelve solo en cuanto el registro sigue una plantilla con un campo correspondiente. Para una persona, puede leer esos valores en **Respuestas sin usar**, como explica @doc(contacts.change-template).

Si otro cambio de plantilla ya está moviendo algunos de los registros, la previsualización los enumera y dice cuántos quedan en este lote. Esos registros se dejan fuera.

### Qué ocurre durante el movimiento

Cada registro se mueve exactamente como un solo contacto: Monica guarda primero su estado actual en su historial de versiones, luego mueve cada valor al campo correspondiente, aparta lo que no tiene lugar y pone en pausa los recordatorios de lo que apartó. Puede revertir cualquier registro desde su historial de versiones.

Un registro que cambió después de la previsualización, por ejemplo porque alguien lo movió a mano, se omite en lugar de moverse a algo que nadie previsualizó. Lo mismo ocurre con un registro archivado o eliminado entretanto. Los demás se mueven igualmente.

### El resultado

El resultado dice cuántos registros se movieron, se omitieron o fallaron, como **3 Animales movidos · 1 omitido**, y da el motivo de cada registro que no se movió, como **La plantilla de este Animal cambió después de la previsualización.** Las estadísticas cuentan solo los registros que realmente se movieron.

Elija **Ver los Animales afectados** para abrir la lista que muestra solo los registros que movió este cambio, o **Volver a las estadísticas**. El filtro aparece encima de la lista, y puede quitarlo como cualquier otro.

## Lo que no puede hacer

- Mover registros de una bóveda a otra, o convertir a una persona en un animal. Un cambio de plantilla deja el registro donde está y del tipo que es.
- Elegir registros uno por uno. Un lote es una plantilla, o una versión de ella, en una bóveda. Un tipo de registro puede contener miles de registros, y elegir entre ellos es para lo que sirve la lista filtrada.
- Mover registros a una versión anterior de otra plantilla. Un lote va siempre a la versión que la plantilla publica ahora.
