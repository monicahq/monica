---
id: customise.possession-types
title: Describir las cosas que posee
description: Configure las clases de cosas que posee y los detalles que lleva cada clase, compartidos por todas las bóvedas de su cuenta.
slug: describir-las-cosas-que-posee
section: plantillas-y-personalizacion
last_updated: 2026-12-20
---

# Describir las cosas que posee

Un tipo de pertenencia es una clase de cosa que posee, como **Libros**, **Coches** o **Instrumentos musicales**. Dice qué detalles lleva una cosa de esa clase: un autor, un número de matrícula, una afinación. Los tipos pertenecen a su cuenta, así que todas las bóvedas ven los mismos.

Abra sus ajustes y, en **Pertenencias**, elija **Tipos de pertenencia**.

## Los tipos con los que empieza

Su cuenta viene con 25 tipos ya escritos, cada uno con campos que le convienen y un icono de su clase: **Libros**, **Cómics**, **Discos de vinilo**, **Monedas**, **Vino**, **Coches**, **Bicicletas**, **Electrodomésticos**, **Electrónica e informática**, **Muebles**, **Joyería**, **Instrumentos musicales**, **Viviendas** y más. **Otro** no tiene ningún campo, para lo que no encaja en ningún otro sitio.

Están escritos en el idioma que eligió al registrarse. Son suyos como cualquier tipo que cree: renómbrelos, cambie sus campos o elimine los que no necesite. Un tipo que elimina no vuelve.

Un tipo describe una clase de cosa. Dónde se guardan las cosas es la lista aparte de @doc(customise.locations, "ubicaciones"), y las cosas en sí son sus @doc(customise.possessions, "pertenencias").

## Añadir un tipo

::::steps
:::step title="Créelo"
Elija **Nuevo tipo**. Se abre un tipo llamado **Tipo sin nombre**.
:::

:::step title="Póngale nombre"
En **Nombre**, escriba `Office equipment` y salga del campo. Escoja un color en **Color** y un icono en **Icono**. Un tipo sin icono muestra una página en blanco.
:::

:::step title="Añada sus campos"
Elija **Añadir un campo**. Aparece un campo de texto; llámelo `Serial number`. Elija **Añadir un campo** otra vez para `Condition`, ponga su **Tipo** en **Opción de una lista** y añada las opciones `New`, `Used` y `Broken`.

::screenshot{label="El tipo de pertenencia Electrónica e informática, con su nombre, color e icono, y sus grupos de campos con sus campos y tipos" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Cada cambio se guarda en cuanto sale de un campo. No hay ningún botón que pulsar.

## Agrupar campos

Cuando un tipo tiene muchos campos, reúnalos bajo un nombre. Elija **Añadir un grupo**, llámelo `Purchase` y use el botón más del grupo para añadir `Price` y `Shop` dentro.

Mueva un grupo o un campo con sus botones de subir y bajar. Un campo se mueve entre los campos de su propio grupo, o entre los campos sueltos.

Quitar un grupo conserva sus campos. Pasan a ser campos sueltos, detrás de los que ya había.

## Tipos de campo

| Tipo | Contiene |
| --- | --- |
| Texto | Unas pocas palabras, como un número de serie |
| Número | Una cantidad, como una potencia |
| Año | Un año, como una añada |
| Fecha | Un día, como el final de una garantía |
| Sí o no | Una de dos respuestas |
| Opción de una lista | Una de las opciones que escribió |
| Valoración de uno a cinco | Una puntuación |

## Compartir un tipo o guardar una copia de seguridad

Elija **Exportar como JSON** en un tipo para ver su archivo. Cópielo o descárguelo. El archivo contiene el nombre, el color, el icono, los grupos y los campos, y nada de lo que escribió sobre una cosa que posee.

Para traer un archivo, elija **Importar JSON** en la lista de tipos, pegue el archivo y elija **Comprobar este archivo**. Monica enumera todos los problemas que encuentra antes de crear nada. Un archivo que se puede importar llega como un tipo nuevo, y los tipos que ya tiene se quedan como están.

## Eliminar un tipo

Al final de un tipo, elija **Eliminar este tipo**. Sus grupos y campos se van con él, y también toda pertenencia de ese tipo, con los detalles que guardaba. Esto no se puede deshacer.
