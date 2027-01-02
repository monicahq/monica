---
id: admin.configuration
title: Cambiar los ajustes de la instancia desde el espacio de administración
description: Cambie un ajuste de su instancia desde el espacio de administración, devuélvalo al valor del despliegue, lea los avisos y registre el bot de Telegram.
slug: cambiar-los-ajustes-de-la-instancia
section: ejecutar-su-propia-instancia
last_updated: 2026-12-20
---

# Cambiar los ajustes de la instancia desde el espacio de administración

La pantalla **Ajustes de la instancia** le permite cambiar el comportamiento de su instancia sin terminal y sin reiniciar. Esta página muestra cómo cambiar un ajuste, cómo restablecerlo y qué le dice la pantalla por el camino.

*Para los administradores de una instancia.*

Cada ajuste de esta pantalla tiene también una variable de entorno. @doc(hosting.configuration) las enumera todas, con sus valores por defecto. Use la pantalla cuando quiera un cambio ahora, y el entorno cuando quiera dejarlo escrito junto con el resto de su despliegue.

## Abrir la pantalla

Elija **Espacio de administración** en la barra superior y después **Ajustes de la instancia**, en **Instancia**, en la barra lateral. Si no ve **Espacio de administración**, todavía no es administrador: véase @doc(admin.first-administrator).

Los ajustes se ordenan en grupos: **Esta instancia**, **Cuentas**, **Acceso**, **Acceso con un proveedor externo**, **Recordatorios y notificaciones**, **Archivos**, **API**, **Novedades** y **Servicios salientes**. Después vienen el panel **Bot de Telegram** y, cuando contiene algo, **Ya no se usa**.

## Qué muestra cada ajuste

Cada ajuste es una línea, con una frase que dice qué decide y un campo con el valor que obedece ahora su instancia. Junto a ellos:

- **Variable de entorno**: el nombre de la variable que aporta el valor cuando nadie lo ha cambiado aquí, como `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Restablecer**: este botón solo está cuando el valor se cambió en esta pantalla. Un ajuste sin él sigue funcionando con el valor del despliegue.
- Una frase como «Esta instancia se desplegó con 5. Ese valor ya no es el que rige.», cuando el valor guardado aquí difiere del del entorno.

## Cambiar un ajuste

Digamos que los enlaces de acceso caducan demasiado deprisa para las personas de su instancia. Por defecto un enlace funciona 5 minutos, y usted quiere 15.

::::steps
:::step title="Busque el ajuste"
En **Acceso**, busque «Cuánto tiempo sigue siendo válido un enlace de acceso.»
:::

:::step title="Escriba el nuevo valor"
Sustituya el valor por `15` y elija **Guardar**. Un ajuste que se activa o se desactiva ofrece **Sí** y **No** en lugar de un campo.
:::

:::step title="Confirme que es usted"
Una tarjeta llamada **Confirme que es usted** le pide su contraseña. También puede usar una clave de acceso si tiene una, o elegir **Enviarme un enlace para confirmar** para recibir un enlace por correo. Cuando haya confirmado, Monica guarda el ajuste. No se lo vuelven a pedir durante un rato.
:::
::::

El cambio se aplica a todas las cuentas. Rige desde la siguiente página que abra cualquiera, y el trabajo en segundo plano lo recoge en aproximadamente un minuto. El trabajo que ya estaba en marcha termina con el valor anterior.

Monica rechaza un valor que no tiene sentido y dice por qué bajo el campo. Un número debe ser un número entero de al menos 1. El tamaño de página por defecto de la API no puede ser superior a su página más grande, y el límite de almacenamiento gratuito no puede ser superior al de pago.

## Restablecer un ajuste

Un valor guardado aquí prevalece sobre la variable de entorno mientras siga guardado. Editar el entorno no tiene efecto sobre ese ajuste hasta que elimine el valor guardado.

Para eliminarlo, elija **Restablecer**, luego **Restablecerlo**, y confirme que es usted. La instancia vuelve al valor que aporta su despliegue y el botón **Restablecer** desaparece.

## Secretos

Un secreto, como la contraseña de su servidor de correo, nunca se vuelve a mostrar. El campo queda vacío y la pantalla solo dice «Hay un secreto guardado. Nunca se vuelve a mostrar.» o «No hay ningún secreto guardado.»

Para sustituir un secreto, escriba el nuevo, como `your-new-secret`, y guarde. Guardar un campo vacío deja el secreto como está. Para quitar un secreto guardado aquí, elija **Vaciar** y luego **Borrarlo**. Si el entorno aporta un secreto, la instancia vuelve a usar ese.

## Ajustes que no se pueden cambiar aquí

Un ajuste que no se puede cambiar permanece en la pantalla, con el motivo debajo:

- «Fijado por el despliegue de esta instancia.» El ajuste describe el propio despliegue. Si la instancia es autoalojada es el único ajuste de este tipo, y solo lo decide el entorno.
- «No disponible en este servidor, porque su paquete no está instalado.» El ajuste pertenece a algo que necesita un paquete opcional: Telegram, los mensajes de texto o uno de los proveedores externos de inicio de sesión. Instale primero el paquete.

## Avisos antes de un cambio arriesgado

Algunos cambios quitan algo. Para ellos, el primer clic en **Guardar** muestra un aviso, y usted elige **Guardar** otra vez para seguir adelante.

| Cambio | Qué ocurre |
| --- | --- |
| Desactivar los enlaces de acceso | Los enlaces ya enviados por correo dejan de funcionar, y quien tenga uno necesita otra forma de entrar. |
| Abrir el registro | Cualquiera que llegue a la instancia puede crear una cuenta hasta que lo cierre de nuevo. |
| Desactivar los testimonios | Nadie podrá ya compartir ni editar un testimonio. |
| Conservar las notificaciones menos meses | Las notificaciones más antiguas se eliminan en la siguiente limpieza, definitivamente. |
| Conservar los archivos sin vincular menos días | Los archivos desvinculados hace más tiempo pueden eliminarse, y restaurar un registro ya no los recupera. |
| Sustituir el token o el secreto del bot de Telegram | Telegram deja de llegar a la instancia hasta que vuelva a registrar el bot. |

El aviso de Telegram solo aparece mientras el bot está registrado y al día.

## El panel del bot de Telegram

La gente conecta Telegram hablando con un bot, y Telegram solo transmite lo que dicen cuando conoce la dirección de su instancia. El panel **Bot de Telegram** le dice a Telegram esa dirección.

El panel muestra si el bot está registrado y desde cuándo, y la **Dirección dada a Telegram**. Si algo cambió desde el registro (la dirección de la instancia, el token del bot o el secreto), dice que el registro está desactualizado y le pide que vuelva a registrar.

:::note
Telegram necesita el paquete `laravel-notification-channels/telegram`, que la imagen de Docker no incluye. Sin él, los tres ajustes de Telegram son de solo lectura y los botones del panel no hacen nada.
:::

1. En **Servicios salientes**, guarde el token de su bot.
2. Elija **Generar un secreto**. Monica guarda un nuevo secreto aleatorio, que Telegram usa para demostrar sus llamadas. Usted nunca lo ve. Si un registro depende del secreto actual, un aviso le pide elegir **Generar un secreto** una segunda vez.
3. Elija **Registrar en Telegram** y confirme que es usted.

Cuando **Registrar en Telegram** no está disponible, el panel dice qué falta: «Guarde primero el token del bot.», «Guarde primero el secreto.», o que Telegram solo llama a una dirección HTTPS a la que pueda llegar desde internet. Si la dirección del bot está vacía, registrar la rellena con lo que informa Telegram.

**Comprobar con Telegram** no cambia nada y solo necesita el token. Le dice adónde envía ahora Telegram los mensajes (a esta instancia, a otro sitio o a ninguno) y si la última entrega falló. No puede confirmar el secreto, porque Telegram no dice cuál tiene.

## Valores que ya no se usan

Cuando una versión más reciente de Monica elimina un ajuste, un valor que guardó para él sigue almacenado, y nada lo lee ya. Monica lo conserva y lo enumera en **Ya no se usa** por su nombre, para que una actualización nunca elimine en silencio una de sus decisiones.

Para ordenar la pantalla, elija **Quitar**, luego **Quitarla**, y confirme que es usted. Esto no cambia nada en el comportamiento de la instancia.

## Qué se registra

Cada cambio, cada valor restablecido, cada valor eliminado y cada registro del bot se escribe en el **Registro de administradores**. En el caso de un secreto, el registro dice que cambió y nunca qué contiene.

## Pasos siguientes

- @doc(hosting.configuration) para consultar cada ajuste y su valor por defecto.
- @doc(admin.flags) para publicar una funcionalidad que aún se está construyendo.
- @doc(admin.overview) para el resto del espacio de administración.
