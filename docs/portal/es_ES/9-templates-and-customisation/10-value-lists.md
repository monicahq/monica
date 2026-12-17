---
id: customise.value-lists
title: Cambiar las opciones que ofrece una lista
description: Añada, renombre o retire las opciones que ofrece un campo, como las categorías de contacto y las etiquetas de teléfono.
slug: cambiar-las-opciones-que-ofrece-una-lista
section: plantillas-y-personalizacion
last_updated: 2026-12-14
---

# Cambiar las opciones que ofrece una lista

Una lista de valores contiene las opciones que ofrece un campo. La **Categoría** de un contacto elige entre **Categorías de contacto**, la etiqueta del número de teléfono entre **Etiquetas de teléfono**, y así sucesivamente. Renombre los valores con las palabras que de verdad usa, añada los suyos y póngalos en el orden en que quiera verlos.

Abra sus ajustes y, en **Contactos y tipos**, elija **Listas de valores**.

::screenshot{label="La pantalla Listas de valores, con las listas incluidas, como Géneros, Categorías de contacto y Etiquetas de teléfono, cada una con sus valores" src="1-settings.valueLists.index.webp"}

## Añadir un valor

Digamos que quiere una categoría para la gente que conoce del Central Perk. En **Categorías de contacto**, elija **Añadir un valor**, escriba `Central Perk regulars` en **Nombre del valor** y elija **Añadir**. Monica dice **Se ha añadido el valor**, al final de la lista. Arrástrelo hasta donde lo quiera: los valores se ofrecen en el orden en que los ponga.

## Renombrar un valor

Elija **Editar** en el valor y escriba el nuevo nombre. Todo lo que lo ofrece, y todo contacto que ya lo tiene, muestra enseguida el nuevo nombre.

## Elegir sus países favoritos

El país de una dirección se elige de una lista de todos los países del mundo, cada uno con su nombre en el idioma que usa. Su lista de **Países** decide cuáles van primero: son sus favoritos, de modo que los países que más usa están siempre a una tecla de distancia. Escribir en el cuadro reduce la lista, así que `jap` encuentra Japón sea o no favorito.

Para añadir un favorito, elija **Añadir un valor** en **Países**, escoja el país en **País** y elija **Añadir**. Se nombra en el idioma de quien lo lee, así que Monica le muestra Lituania a usted y Lituanie a alguien que lee en francés. Un país que ya está en la lista no se puede añadir dos veces.

Monica también usa el país para disponer la dirección como la escribe ese país: el código postal antes de la población en Francia, la población, el estado y el código ZIP en una sola línea en Estados Unidos.

Para un lugar que no es un país, como una región que quiere tratar como tal, escriba su nombre en **País** y elija **Añadir** seguido de ese nombre, al final de la lista. Se muestra exactamente como lo escribió, y una dirección allí conserva sus partes en el orden en que las escribió. El país de una dirección funciona igual: un nombre que no coincide con ningún país se puede registrar igualmente, tal como está escrito.

:::note
Una dirección guardada antes de que se pudiera elegir entre todos los países conserva el país que contiene, mostrado tal como se escribió, hasta que elija otro.
:::

## Elegir las monedas en que cuenta

Cada importe que registra en una @doc(customise.possessions, "pertenencia"), desde su valor declarado hasta la fianza de un préstamo, se cuenta en una moneda. Su lista de **Monedas** decide cuáles se le ofrecen, en su orden, de modo que las monedas que usa a diario se quedan arriba y las que nunca usa no estorban.

Digamos que Ross compró una máscara en rupias durante una excavación en Indonesia. En **Monedas**, elija **Añadir un valor**, empiece a escribir `rupiah` en **Moneda**, escoja **Indonesian Rupiah** y elija **Añadir**. A partir de entonces, cualquier importe de una pertenencia se puede contar en ella. Se puede añadir cualquier moneda en uso hoy, y cada una solo una vez.

Una moneda se elige en lugar de escribirse porque Monica tiene que saber qué moneda representa un valor: la nombra en el idioma de quien lee y escribe los importes como se escribe esa moneda. Un valor que escribió como nombre antes de poder elegir una moneda lo indica cuando lo edita, y pregunta qué moneda representa. Hasta que elija una, las pertenencias no se pueden contar en ella.

Elegir **Dejar de ofrecer** en una moneda la mantiene fuera de los importes nuevos. Todo importe ya contado en ella la conserva, y editar ese registro sigue ofreciéndola.

:::note
Los importes nunca se convierten. Una bóveda con euros y dólares muestra un total de cada uno.
:::

## Retirar un valor

Lo que puede hacer depende de si algo usa el valor. Cada valor dice **aún sin usar**, **usado una vez**, o cuántas veces se usa.

- **Un valor que nada usa** se puede eliminar. Elija **Eliminar** y después **Eliminar el valor**.
- **Un valor en uso** no se puede eliminar, para que nada de lo ya escrito pierda su respuesta. Elija **Dejar de ofrecer** en su lugar. Deja de ofrecerse en respuestas nuevas, y todo contacto que ya lo tiene lo conserva. **Volver a ofrecer** lo devuelve donde estaba.

## Listas propias

Elija **Añadir una lista** para hacer una lista propia, como la de cómo conoció a alguien. Un campo de una plantilla puede entonces elegir sus opciones de ella, como muestra @doc(templates.change).

Una lista que hizo se puede renombrar o eliminar, y eliminarla elimina sus valores. Antes de eliminar una, compruebe que ningún campo de sus plantillas elige de ella: Monica no lo comprueba por usted. Las listas que vinieron con su cuenta no se pueden eliminar, porque la propia Monica lee de ellas.

## Pasos siguientes

- @doc(templates.change, "Añada un campo") que elija de su lista.
