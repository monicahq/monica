---
id: admin.flags
title: Activar y desactivar indicadores
description: Aprenda qué es un indicador y actívelo o desactívelo para todas las cuentas o para una sola, desde el espacio de administración o desde la línea de comandos.
slug: indicadores
section: ejecutar-su-propia-instancia
last_updated: 2026-12-05
---

# Activar y desactivar indicadores

Un indicador mantiene fuera de la vista una funcionalidad que aún se está construyendo hasta que la activa. Esta página explica qué son los indicadores y cómo activar uno para todo el mundo o para una sola cuenta.

*Para los administradores de una instancia.*

## Qué es un indicador

Algunas partes de Monica se publican antes de estar terminadas. Cada una está detrás de un indicador, y un indicador está desactivado hasta que un administrador lo activa. Puede probar una funcionalidad primero en su propia cuenta y dársela después a todo el mundo cuando confíe en ella.

:::note
En una instancia nueva todos los indicadores salvo `mcp-server` están desactivados para todas las cuentas. Las funcionalidades que hay detrás de los demás no existen para nadie en su instancia hasta que las active.
:::

Un indicador trata de la madurez y de nada más. Nunca depende de un plan, y funciona igual en una instancia autoalojada que en cualquier otra.

Los indicadores son temporales. Cuando una funcionalidad está terminada, una nueva versión de Monica se la da a todo el mundo y su indicador desaparece. La lista cambia por tanto de una versión a otra, y puede estar vacía. En el momento de escribir esto contiene nombres como `groups`, `carddav` y `vcard-export`. Tómelos solo como ejemplos.

## Qué ve la gente cuando un indicador está desactivado

Quien tiene el indicador desactivado no ve nada de la funcionalidad: ni entrada de menú, ni botón, ni página. Monica no la muestra en gris.

Desactivar un indicador no elimina nada. Todo lo que la gente hizo con la funcionalidad se conserva, y vuelve cuando el indicador se activa de nuevo.

## Abrir la pantalla Indicadores de funcionalidad

Elija **Espacio de administración** en la barra superior y después **Indicadores de funcionalidad**, en **Instancia**, en la barra lateral.

La pantalla enumera cada indicador por su nombre. Bajo el nombre, una línea como «Activado para 3 de 12 cuentas» indica cuántas cuentas lo tienen. Una insignia dice **Activado para todas las cuentas** o **Desactivado para todas las cuentas**. Si la pantalla dice **No hay ningún indicador declarado**, todas las funcionalidades de su instancia ya están disponibles para todo el mundo.

## Activar un indicador para todas las cuentas

::::steps
:::step title="Elija el indicador"
Junto al indicador, elija **Activar para todas las cuentas**.
:::

:::step title="Lea qué hace"
Una tarjeta dice lo que está a punto de ocurrir. Elija **Activarlo**.
:::

:::step title="Confirme que es usted"
Indique su contraseña, use una clave de acceso si tiene una, o elija **Enviarme un enlace para confirmar**. No se lo vuelven a pedir durante un rato.
:::
::::

La funcionalidad aparece en todas las cuentas desde la siguiente página que abra cada persona. Las cuentas creadas más adelante también la tienen.

Para revertirlo, elija **Desactivar para todas las cuentas** y luego **Desactivarlo**.

:::warning
Desactivar un indicador para todas las cuentas retira la funcionalidad a todo el mundo a la vez, desde la siguiente página que abran. Sus datos se conservan, pero no pueden acceder a ellos hasta que el indicador vuelva a estar activado.
:::

## Activar un indicador para una cuenta

Digamos que Rachel Green pidió probar una funcionalidad antes que nadie.

Abra **Cuentas** en la barra lateral y elija su cuenta (véase @doc(admin.accounts)). En la sección **Indicadores de funcionalidad**, cada indicador muestra **Activada** o **Desactivada** para esta cuenta. Elija **Activar** o **Desactivar**. El cambio es inmediato, y este no pide contraseña.

El enlace **Indicadores de todas las cuentas** de esa sección le devuelve a la pantalla principal.

## Prevalece el último cambio

Un indicador cambiado para una cuenta se aplica solo a esa cuenta, hasta que alguien cambie el indicador para todas las cuentas. Cambiarlo para todas las cuentas sustituye todas las elecciones hechas para una sola cuenta, en cualquier sentido.

Por ejemplo, activa `groups` para Rachel y luego lo desactiva para todas las cuentas. Rachel también lo pierde. Si lo vuelve a activar para ella, solo ella lo tiene.

## Desde la línea de comandos

Dos comandos hacen lo mismo desde un terminal en el servidor. No piden contraseña.

`monica:list-flags` muestra todos los indicadores, si están activados para todas las cuentas y cuántas cuentas lo tienen:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Una instancia real enumera más indicadores que este ejemplo abreviado. Sin ningún indicador, el comando responde `No flag is declared.`

`monica:switch-flag` toma el nombre del indicador, luego `on` o `off`, y después exactamente una de dos opciones: `--email=` con la dirección de la persona a cuya cuenta se refiere, o `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

El comando rechaza un indicador que no existe, una dirección que nadie usa en la instancia, un estado distinto de `on` u `off`, y una llamada con las dos opciones o con ninguna. La dirección se compara sin distinguir mayúsculas.

## El interruptor del servidor MCP

Un indicador es distinto: `mcp-server`. No espera a que lo terminen. Está activado desde el principio y permanece en la lista para siempre. Es su forma de retirar el servidor MCP, que permite a los asistentes de IA acceder a una cuenta (véase @doc(security.assistants)), a una cuenta o a todo el mundo.

Cuando está desactivado para una cuenta, los asistentes ya no pueden acceder a esa cuenta, no se puede conectar ningún asistente nuevo y las páginas sobre el servidor MCP desaparecen. Los asistentes ya conectados se conservan, y la persona lee en sus ajustes de seguridad que el servidor MCP no está disponible por ahora.

## Qué se registra

Cada cambio se escribe en el **Registro de administradores**, con el nombre del indicador y, para una sola cuenta, el nombre de la persona. Un cambio hecho desde la línea de comandos también se escribe allí.

## Pasos siguientes

- @doc(admin.accounts) para abrir una cuenta y ver sus indicadores.
- @doc(admin.configuration) para los ajustes que no son indicadores.
- @doc(admin.overview) para el resto del espacio de administración.
