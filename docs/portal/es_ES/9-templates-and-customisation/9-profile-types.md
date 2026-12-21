---
id: customise.profile-types
title: Crear un tipo de perfil
description: Cree un tipo de perfil para cosas que no son personas, como plantas o empresas, junto a los Animales integrados.
slug: crear-un-tipo-de-perfil
section: plantillas-y-personalizacion
last_updated: 2026-12-20
---

# Crear un tipo de perfil

Un perfil guarda un registro de algo que no es una persona. Monica le da un tipo para empezar, **Animales**, y usted puede crear otros, como **Plantas** o **Empresas**. @doc(profiles.add) explica los perfiles, y @doc(concepts.model) cómo encajan con los contactos.

Abra sus ajustes y, en **Contactos y tipos**, elija **Contactos y más**. **Contactos** aparece primero, marcado como **Integrado**: es el tipo que toda bóveda conserva, y no se puede eliminar.

## Crear un tipo de perfil

::::steps
:::step title="Abra el formulario"
Elija **Crear un tipo de perfil**.
:::

:::step title="Póngale nombre"
En **Nombre, singular**, escriba `Plant` y, en **Nombre, plural**, escriba `Plants`. El **Slug** se genera a partir del nombre si lo deja vacío.

::screenshot{label="El formulario Crear un tipo de registro, con los nombres en singular y plural, el slug, los selectores de icono y color, y la casilla de disponibilidad" src="1-settings.entityTypes.new.webp"}
:::

:::step title="Elija su aspecto"
Escoja un **Icono** y un **Color**. Marcan este tipo de perfil en la barra lateral de la bóveda.
:::

:::step title="Créelo"
Deje activada la opción **Se pueden crear nuevos registros de este tipo** y elija **Crear el tipo**.
:::
::::

Monica dice **Se ha creado el tipo**.

:::note
Un nuevo tipo de perfil aparece en la barra lateral de todas las bóvedas cuando se publica una de sus plantillas. Hasta entonces, un perfil nuevo no tiene de qué partir, así que el tipo queda fuera de la vista.
:::

Una vez guardado, un perfil aparece en su lista y se abre en una página propia, donde puede leerlo y corregirlo. @doc(profiles.add) muestra cómo.

## Ordenar, desactivar o eliminar

- **Ordenar.** Arrastre una fila para cambiar el orden en que los tipos aparecen en la barra lateral de la bóveda.
- **Desactivar.** En el tipo, desactive **Se pueden crear nuevos registros de este tipo**. Nadie podrá añadir nuevos, y los perfiles existentes se quedan.
- **Eliminar.** Elija **Eliminar este tipo** y después **Eliminar el tipo**. Esto solo funciona mientras no exista ningún perfil de ese tipo. Si no, Monica dice **El tipo aún tiene registros y se queda**, y sugiere desactivarlo.

## Pasos siguientes

- @doc(profiles.add, "Guarde un registro de una mascota").
