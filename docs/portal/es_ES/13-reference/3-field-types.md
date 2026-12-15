---
id: reference.field-types
title: Tipos de campo
description: Vea cada clase de campo que puede contener una plantilla, desde el texto corto hasta los correos y los teléfonos, y qué almacena cada una.
slug: tipos-de-campo
section: referencia
last_updated: 2026-12-05
---

# Tipos de campo

Cada clase de campo que puede añadir a una plantilla, con el nombre que muestra el editor. @doc(templates.change) explica cómo añadir uno.

## Campos que contienen una respuesta

| Tipo | Qué contiene | Notas |
| --- | --- | --- |
| **Texto corto** | Una línea de texto, hasta una longitud que fija | |
| **Texto largo** | Varias líneas, para todo lo que necesita un párrafo | |
| **Número** | Un número, con su propio mínimo, su propio máximo y sus decimales | |
| **Duración** | Un lapso de tiempo, escrito en minutos y mostrado en semanas, días, horas y minutos | De un minuto a un año. Algo que se repite, como una visita cada tres meses, es un recordatorio |
| **Sí o no** | Una única casilla de verificación | |
| **URL** | Una dirección web | Se comprueba antes de guardarla |
| **Correo** | Una dirección de correo y para qué sirve, como **Casa** o **Trabajo** | Se comprueba antes de guardarla. Puede identificar a alguien, para detectar duplicados |
| **Teléfono** | Un número de teléfono, almacenado tal como se escribe, y para qué sirve | Puede identificar a alguien, para detectar duplicados |
| **Dirección** | Calle, ciudad, código postal y país en un solo bloque, y para qué sirve | |
| **Desplegable** | Una opción de una lista de valores, en un menú cerrado | Necesita una lista de valores |
| **Botones de opción** | Una opción de una lista de valores, todas visibles a la vez | Necesita una lista de valores. Mejor con menos de cinco opciones |
| **Opción múltiple** | Varias opciones de la misma lista de valores | Necesita una lista de valores |
| **Fecha** | Un día exacto | Puede originar un recordatorio |
| **Fecha recurrente** | Un día que vuelve cada año, como un cumpleaños | El año puede ser desconocido. Puede originar un recordatorio |
| **Relación con un registro** | Una referencia a otro registro, como el cuidador de una mascota | Usted elige a qué clase de registro puede apuntar |
| **Archivo** | Cualquier archivo subido, limitado a los tipos de archivo que acepte | Cuenta para el almacenamiento |
| **Imagen** | Un archivo subido que se muestra como imagen en el registro. Se conserva tal como se subió, salvo que quien gestiona su Monica haya fijado un tamaño: una foto JPEG, PNG o WebP mayor que ese tamaño se reduce entonces a él y se guarda como WebP, sin sus datos EXIF | Cuenta para el almacenamiento |
| **Foto de perfil** | La única foto que se muestra en la parte superior del registro | Cuenta para el almacenamiento |

## Campos que agrupan o dan estructura

| Tipo | Qué hace |
| --- | --- |
| **Repetidor** | Un grupo de campos que se rellena una y otra vez, como varios correos o varios cuidadores. Un repetidor no puede estar dentro de otro repetidor |
| **Título** | Un título dentro de una sección |
| **Separador** | Una línea entre dos grupos de campos |
| **Texto de ayuda** | Una nota para quien rellena la sección |

## Opciones que tiene todo campo

- **Obligatorio**: la sección no se puede guardar sin él.
- **Sensible**: oculto en pantalla hasta que se revela, y se deja fuera de los enlaces para compartir salvo que se incluya. Consulte @doc(concepts.privacy).
- **Destacado**: se muestra en el encabezado del registro, además de en su sección.
- **Texto de ayuda** y **Texto de ejemplo**: orientación que se muestra a quien lo rellena.

El tipo de un campo queda fijado una vez añadido. Para cambiarlo, elimine el campo y añada otro.

## Todavía no disponibles

El editor también enumera tipos marcados como **Más adelante**, que todavía no se pueden elegir: **Etiquetas libres**, **Relación cualificada**, **Dinero**, **Nombre completo**, **Puntuación**, **Texto enriquecido**, **Color**, **Ubicación geográfica** y **Valor calculado**.
