---
id: admin.first-administrator
title: Convertirse en administrador
description: Designe al primer administrador de su instancia desde la línea de comandos y conceda o retire después el acceso de administrador desde el espacio de administración.
slug: convertirse-en-administrador
section: ejecutar-su-propia-instancia
last_updated: 2026-12-05
---

# Convertirse en administrador

Una instancia nueva no tiene ningún administrador. Esta página le muestra cómo designar al primero desde la línea de comandos y cómo dar después el mismo acceso a otra persona, o retirárselo.

*Para quienes operan una instancia autoalojada.*

## Por qué hace falta un comando

Nadie se convierte en administrador al registrarse, ni siquiera la primera persona que crea una cuenta. Hasta que ejecute el comando siguiente, el @doc(admin.overview, "espacio de administración") responde «no encontrado» a todo el mundo.

El comando solo funciona con una cuenta que ya existe, así que primero crea usted la suya, igual que cualquier otra persona.

:::note
La única excepción es la cuenta de ejemplo. Cargar datos de ejemplo en una base de datos de una instancia que no está en producción crea a Monica Geller y la convierte en administradora.
:::

## Designar al primer administrador

::::steps
:::step title="Cree su cuenta"
Abra su instancia en un navegador y regístrese. @doc(start.create-account) le guía paso a paso.
:::

:::step title="Ejecute el comando"
En el servidor, desde la carpeta en la que está instalada Monica, ejecute el comando con la dirección con la que se registró:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` es la única opción. Las mayúsculas de la dirección no importan.
:::

:::step title="Abra el espacio de administración"
Recargue Monica en su navegador. Ahora hay un botón **Espacio de administración** en la barra superior, junto a **Ajustes de la cuenta**. Púlselo.
:::
::::

Cuando ha funcionado, el comando responde con su nombre:

```
Monica Geller now administers this instance.
```

Se niega en dos casos y no cambia nada en ninguno de ellos:

| El comando responde | Qué significa |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Ninguna cuenta tiene esa dirección. Compruebe la ortografía o regístrese primero. |
| `Monica Geller already administers this instance.` | Esa persona ya es administradora. |

## Dar acceso de administrador a otra persona

Una vez dentro, ya no necesita la línea de comandos. La persona debe tener ya una cuenta en su instancia, puesto que nadie es invitado al espacio de administración desde fuera.

::::steps
:::step title="Abra la lista de administradores"
En el espacio de administración, elija **Administradores**.
:::

:::step title="Inicie la concesión"
En **Añadir un administrador**, elija **Conceder acceso de administrador**.
:::

:::step title="Nombre a la persona"
Escriba la dirección de su cuenta en **Su dirección** y elija después **Concederlo**.
:::
::::

Verá el botón **Espacio de administración** desde su siguiente página. La lista muestra quién concedió el acceso y cuándo. Para el primer administrador, dice «designado desde la consola».

Antes de concederlo, sepa qué está dando. Un administrador puede buscar cualquier cuenta, desactivarla o eliminarla, y cambiar el comportamiento de toda la instancia. No puede ver lo que hay dentro de una bóveda. @doc(admin.overview) describe los límites.

Si la dirección no pertenece a nadie, el formulario responde «Nadie en esta instancia usa esa dirección.».

## Retirar el acceso de administrador

:::warning
Retirar el acceso surte efecto de inmediato. La persona pierde todas las pantallas del espacio de administración, incluida una que ya tenga abierta.
:::

En la pantalla **Administradores**, elija **Retirar** junto a la persona y después **Retirarlo**. Su propia cuenta y todo lo que contiene quedan como estaban. Puede volver a conceder el acceso más adelante.

Dos reglas impiden que una instancia pierda a su último administrador:

- No puede retirar su propio acceso. Su fila dice **Este es usted** y no lleva ningún botón. Tiene que hacerlo otro administrador.
- Mientras solo figure un administrador, nadie muestra un botón **Retirar**, y la pantalla dice: «Hay un solo administrador en esta instancia, así que el acceso no puede retirarse a nadie. Concédalo primero a una segunda persona.»

Si alguna vez pierde el acceso a la única cuenta de administrador, vuelva a ejecutar el comando para otra cuenta.

## Cuando se desactiva a un administrador

Un administrador cuya cuenta se desactivó (véase @doc(admin.accounts)) no puede iniciar sesión, así que no puede llegar al espacio de administración. Sigue en la lista **Administradores**, marcado como **No puede iniciar sesión**. Su acceso se conserva, no se retira: vuelve a funcionar en cuanto se reactiva su cuenta.

Tampoco puede desactivar su propia cuenta, por la misma razón.

A continuación, lea @doc(admin.overview) para ver qué hace cada área y revise después @doc(admin.configuration, "los ajustes de la instancia").
