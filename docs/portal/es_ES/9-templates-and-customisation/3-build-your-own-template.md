---
id: templates.build-your-own
title: Cree su propia plantilla de contacto
description: Copie Contacto básico, añada una sección Cómo nos conocimos, publique su plantilla y añada a un amigo con ella, paso a paso.
slug: cree-su-propia-plantilla-de-contacto
section: plantillas-y-personalizacion
last_updated: 2026-11-20
---

# Cree su propia plantilla de contacto

Haga una plantilla propia para sus amigos, con una sección **Cómo nos conocimos**, publíquela y añada a alguien con ella.

**Contacto básico**, la plantilla que Monica le ofrece al empezar, cubre lo que la mayoría de la gente quiere guardar. En este tutorial la copia, añade una sección sobre cómo conoció a cada amigo, con una línea de texto y una fecha, y la usa para Mike Hannigan.

## Qué aprenderá

Cómo se copia una plantilla, se cambia como borrador, se publica y se usa para un contacto nuevo. @doc(templates.versions) explica por qué las plantillas funcionan por versiones, y conviene leerlo antes.

## Antes de empezar

No necesita más que su cuenta. Nada de este tutorial cambia un contacto que ya tenga.

## Paso 1: copiar Contacto básico y darle nombre

Trabaja sobre una copia, así que **Contacto básico** y todos los contactos que lo usan se quedan como están. Le da nombre a la copia antes de crearla, porque su slug, el nombre corto de la dirección, no se puede cambiar después.

::::steps
:::step title="Abra sus plantillas"
Abra sus ajustes y, en **Contactos y tipos**, elija **Plantillas**. **Contacto básico** aparece en **Incluida con Monica**.
:::

:::step title="Cópiela"
En **Contacto básico**, elija **Copiar**.

::screenshot{label="La pantalla de plantillas, con Contacto básico y Animal básico en Incluida con Monica, cada una con Copiar y Abrir" src="1-settings.templates.index.webp"}
:::

:::step title="Póngale nombre a la copia"
En **Nombre**, sustituya **Copia de Contacto básico** por `Friends`. El **Slug** se completa a medida que escribe y pasa a ser `friends`. Elija **Crear la copia**.

::screenshot{label="El formulario para copiar Contacto básico, con Copia de Contacto básico como nombre y copy-of-basic-contact como slug" src="2-settings.templateCopy.new.webp"}
:::
::::

**Compruebe el resultado.** Monica dice **La plantilla se ha copiado** y abre el constructor de **Friends**, marcado como **Borrador**, con `friends` en la dirección. La copia aparece en **Sus plantillas**.

## Paso 2: añadir la sección Cómo nos conocimos

::::steps
:::step title="Abra la pestaña General"
En el constructor, elija la pestaña **General**.
:::

:::step title="Añada una sección"
Elija **Añadir una sección a General**. Escoja un símbolo para ella, escriba `How we met` en **Nombre de la sección** y elija **Añadirla**.
:::

:::step title="Añada una línea de texto"
En **Cómo nos conocimos**, elija **Añadir un campo**. Escriba `Where` en **Etiqueta**, elija **Texto corto** y elija **Añadir el campo**.
:::

:::step title="Añada una fecha"
Elija **Añadir un campo** otra vez. Escriba `When` en **Etiqueta**, elija **Fecha** y elija **Añadir el campo**.

::screenshot{label="La sección Cómo nos conocimos en el constructor del borrador de Friends, con un campo Where de texto corto y un campo When de fecha" src="3-settings.templateBuilder.index--draft.webp"}
:::
::::

**Compruebe el resultado.** **Cómo nos conocimos** está en la pestaña **General** del borrador, con sus dos campos. Elija un campo para ver sus ajustes en el panel contiguo, como **Obligatorio** o **Sensible**.

## Paso 3: publicarla

Un borrador es invisible para sus contactos. Publicarlo lo convierte en una versión que pueden usar.

::::steps
:::step title="Publique"
Elija **Publicar esta versión**.
:::
::::

**Compruebe el resultado.** Monica dice **La versión 1 está publicada**. Ahora el constructor dice **Esta versión está publicada, así que no se puede cambiar**: un cambio posterior empieza una nueva versión a su lado.

::screenshot{label="La cabecera de la plantilla Friends tras publicarla, con la versión 1 marcada como publicada y un botón para crear una nueva versión" src="4-settings.templateBuilder.index--published.webp"}

## Paso 4: añadir a Mike con ella

::::steps
:::step title="Abra el formulario de una persona nueva"
En su bóveda **Personal**, elija **Personas** y después **Añadir a alguien**.
:::

:::step title="Elija la plantilla"
En **De qué parte este contacto**, elija **Friends** en **Plantilla**. La lista aparece porque su cuenta ya tiene más de una plantilla de contacto.
:::

:::step title="Escriba el nombre"
Escriba `Mike` en **Nombre** y `Hannigan` en **Apellido**, y elija **Crear el contacto**.
:::
::::

**Compruebe el resultado.** Se abre la página de Mike. En la pestaña **General**, **Cómo nos conocimos** le espera para que la rellene. Elija **Editar** en ella, escriba `Central Perk` y la fecha, y elija **Guardar esta sección**.

::screenshot{label="La sección Cómo nos conocimos en la pestaña General de Mike Hannigan, con Central Perk como lugar y el 6 de marzo de 2003 como fecha" src="5-contacts.show.webp"}

## Lo que ha hecho

Ha copiado una plantilla, la ha cambiado como borrador, la ha publicado y ha dado su forma a un contacto nuevo. **Contacto básico**, y todos los contactos que lo usan, no han cambiado.

Si un paso no coincide con lo que ve:

- **No hay lista Plantilla en el formulario de contacto nuevo.** Solo aparece cuando tiene más de una plantilla de contacto publicada. Compruebe que publicó **Friends** en el paso 3.
- **Añadir un campo se rechaza.** El constructor muestra una versión publicada. Elija **Crear una nueva versión** para empezar antes un borrador.

## Pasos siguientes

- @doc(templates.change, "Cambie la plantilla") otra vez: su próximo cambio será la versión 2.
- @doc(templates.apply-new-version, "Mueva un contacto a la versión 2") cuando la publique.
- Para usar **Friends** en todos los contactos nuevos de una bóveda, elíjala como plantilla por defecto en @doc(vaults.settings, "los ajustes de la bóveda").
