---
id: admin.accounts
title: Gestionar cuentas
description: Encuentre una cuenta desde el espacio de administración, cambie su límite de almacenamiento o su acceso de por vida, impida que su titular inicie sesión, active un indicador para ella o elimínela definitivamente.
slug: gestionar-cuentas
section: ejecutar-su-propia-instancia
last_updated: 2026-12-05
---

# Gestionar cuentas

Desde el espacio de administración puede encontrar cualquier cuenta de su instancia y actuar sobre ella. Esta página repasa cada cosa que puede hacer y qué cambia para la persona a la que pertenece la cuenta.

*Para los administradores de una instancia.*

Usted ve cómo es una cuenta, nunca lo que hay dentro de sus bóvedas. @doc(admin.overview) explica ese límite. Todo lo que haga aquí se escribe en el registro de administradores, a su nombre.

## Encontrar una cuenta

En el espacio de administración, elija **Cuentas**. La lista muestra todas las cuentas, la más reciente primero, 20 por página por defecto. Cada fila indica el nombre y la dirección de la persona, el día en que se registró y «desactivado» o «eliminado» cuando corresponde.

Escriba parte de una dirección o de un nombre en **Dirección o nombre** y elija **Buscar**. Puede acotar más la lista:

- **Estado**: cuentas que pueden iniciar sesión, desactivadas, aquellas cuya persona se eliminó o aquellas en las que no hay nadie.
- **Registro**: los últimos 7 días, 30 días o 12 meses.
- **Indicador**: las cuentas para las que está activado un indicador determinado.
- **Acceso**: cómo tiene la cuenta el producto completo. Este filtro no existe en una instancia autoalojada, que no cobra a nadie.

**Vaciar** devuelve la lista completa. Elija un nombre para abrir la cuenta.

## Leer la página de la cuenta

**La cuenta** muestra cuándo se creó, cuántas bóvedas y contactos contiene y dónde se ejecuta. **La persona** muestra su nombre, su dirección y si está confirmada, cómo inicia sesión, si la autenticación de dos factores está activada y cuándo inició sesión por última vez.

En una instancia que cobra a la gente, un panel **Facturación** añade lo que paga la cuenta. Una instancia autoalojada no lo muestra.

:::note
Una instancia solo cuenta como autoalojada cuando `MONICA_SELF_HOSTED` está activado, y por defecto está desactivado. Hasta que lo active, su instancia mide el almacenamiento y muestra las pantallas de facturación. Véase @doc(hosting.configuration).
:::

Cuando la cuenta es la suya, un aviso lo indica. Puede cambiar su propio límite de almacenamiento y su acceso de por vida, pero no puede desactivarse ni eliminarse desde aquí.

## Cambiar el límite de almacenamiento

En **Límites y acceso**, la fila **Almacenamiento** muestra cuánto contiene la cuenta y su límite, si lo tiene.

::::steps
:::step title="Abra el formulario"
Elija **Cambiar el límite**.
:::

:::step title="Escriba el límite"
Escriba el nuevo límite en **Límite en bytes**. Déjelo vacío para no tener ningún límite.
:::

:::step title="Guarde"
Elija **Guardar el límite**.
:::
::::

Un límite inferior a lo que la cuenta ya contiene no elimina nada. Rechaza la siguiente subida hasta que la cuenta vuelva a estar por debajo del límite. @doc(reference.limits) enumera los límites con los que empieza una cuenta.

En una instancia autoalojada ninguna cuenta se mide. La fila dice «sin límite» y, aunque el botón está ahí, una cifra que guarde no se aplica.

## Conceder o retirar el acceso de por vida

El acceso de por vida da a una cuenta el producto completo, sin pago y sin factura, como si se hubiera hecho la compra única.

En la fila **Acceso de por vida**, elija **Conceder acceso de por vida** y luego **Concederlo**. Surte efecto de inmediato.

Para quitarlo, elija **Retirar el acceso de por vida** y luego **Retirarlo**. La cuenta vuelve al plan gratuito. Si el acceso se había comprado, el pedido permanece en el historial, marcado como reembolsado. No se elimina nada.

En una instancia autoalojada los límites del plan gratuito no se aplican a nadie, así que los botones están ahí, pero conceder no cambia nada para la persona.

## Desactivar una cuenta

Desactivar impide que una persona use Monica sin eliminar nada. Úselo cuando necesite dejar fuera a alguien y quizá quiera volver a dejarle entrar.

:::warning
Desactivar deja fuera a la persona de inmediato, en todos los dispositivos y con todas las claves. No se elimina nada y puede deshacerlo en cualquier momento.
:::

En **Desactivar esta cuenta**, elija **Desactivar la cuenta** y luego **Desactivarle**. A partir de ese momento:

- No puede iniciar sesión, ni con una contraseña, ni con un enlace enviado por correo, ni con una clave de acceso, ni con un proveedor como Google.
- Una sesión que tenga abierta se detiene en su siguiente clic y la envía a la página de inicio de sesión.
- Sus @doc(security.api-keys, "claves de API") se rechazan. Esto incluye los dispositivos que sincronizan contactos por CardDAV, puesto que usan una clave de API.
- Sus @doc(security.assistants, "asistentes conectados") y @doc(security.mobile-app, "la aplicación móvil") se rechazan.

Sus bóvedas, contactos, claves de API y conexiones permanecen donde están. Ninguno se revoca.

Para deshacerlo, abra la cuenta y elija **Reactivar la cuenta** y luego **Reactivarle**. Puede volver a iniciar sesión, y sus claves y conexiones funcionan como antes.

## Activar un indicador para una cuenta

La sección **Indicadores de funcionalidad** de la página de la cuenta enumera todos los indicadores con **Activar** o **Desactivar**. Un indicador cambiado aquí se aplica solo a esta cuenta, hasta que alguien lo cambie para todas las cuentas. @doc(admin.flags) explica para qué sirven los indicadores.

## Eliminar una cuenta

Eliminar borra la cuenta y todo lo que contiene: cada bóveda, cada contacto, cada archivo que guardó, cada clave de API y cada sesión. En una instancia que cobra a la gente, una suscripción en curso se detiene primero, y los días ya pagados no se reembolsan.

Puede eliminar cualquier cuenta menos la suya. Para eliminar la suya, véase @doc(account.delete).

:::warning
Eliminar una cuenta no se puede deshacer. Después no se puede recuperar nada, ni usted ni la persona. Si solo necesita dejar fuera a alguien, desactive la cuenta en su lugar.
:::

::::steps
:::step title="Abra la confirmación"
Al pie de la página de la cuenta, en **Eliminar esta cuenta**, elija **Eliminar cuenta**.
:::

:::step title="Escriba la dirección"
En **Dirección de correo**, escriba la dirección de la cuenta exactamente como la muestra el cuadro de diálogo, por ejemplo `rachel.green@fortunata.example`. Las mayúsculas no importan. Cuando no hay nadie en la cuenta, el cuadro de diálogo pide en su lugar el **Número de cuenta**.
:::

:::step title="Confirme"
Elija **Eliminar la cuenta**. Vuelve a la lista, con el mensaje «La cuenta se ha eliminado.»
:::
::::

El registro de administradores conserva el número de la cuenta y nada más sobre su titular. Si algo sale mal, por ejemplo si no se puede contactar con Stripe para detener la suscripción, no se elimina nada y el cuadro de diálogo le dice que lo intente de nuevo.
