---
id: security.passkeys
title: Añadir y quitar claves de acceso
description: Añada una clave de acceso a su cuenta, dele un nombre que reconozca y quítela cuando ya no use ese dispositivo.
slug: claves-de-acceso
section: su-cuenta-y-su-seguridad
last_updated: 2026-11-01
---

# Añadir y quitar claves de acceso

Una clave de acceso se guarda en su teléfono, su ordenador o una llave de seguridad, y se desbloquea con su huella, su rostro o el PIN del dispositivo. No hay nada que escribir, así que nadie puede robarla mediante phishing. Cuando añada una, podrá @doc(signin.passkey, "iniciar sesión con ella").

Las claves de acceso necesitan una conexión segura, una dirección que empieza por `https`. Sin ella, la línea **Claves de acceso** de sus ajustes de seguridad dice **No disponible** y, una vez abierta, explica por qué y no ofrece nada más.

## Añada una clave de acceso

::::steps
:::step title="Abra sus ajustes de seguridad"
Abra sus ajustes y elija **Seguridad y acceso**.
:::

:::step title="Añádala"
Abra **Claves de acceso**, bajo **Acceso**, y elija **Añadir una clave de acceso**. Monica le pide antes que confirme que es usted.
:::

:::step title="Confirme en su dispositivo"
Su navegador o su dispositivo le pide que cree la clave de acceso, con su huella, su rostro o su bloqueo.
:::
::::

La clave de acceso aparece en la lista con el nombre del dispositivo en el que está, y cuándo se añadió y se usó por última vez. Monica le envía un correo con el asunto **Se añadió una clave de acceso a su cuenta de Monica**.

Si cierra la solicitud del dispositivo, Monica dice **No se añadió ninguna clave de acceso. Se descartó la solicitud.** Si este dispositivo ya tiene una, dice **Este dispositivo ya tiene una clave de acceso aquí.**

## Cambie el nombre de una clave de acceso

Elija **Renombrar** en la clave de acceso, escriba un nombre que reconozca, como `Work laptop`, y elija **Guardar**.

## Quite una clave de acceso

Elija **Quitar** en la clave de acceso y después **Quitar** de nuevo para confirmar. Ese dispositivo deja de iniciar su sesión. Monica le envía un correo con el asunto **Se eliminó una clave de acceso de su cuenta de Monica**.

:::warning
Si es su última clave de acceso y su cuenta no tiene contraseña, un enlace enviado a su dirección de correo pasa a ser la única forma de iniciar sesión. Monica le avisa antes de quitarla. Establezca primero una contraseña, como muestra @doc(security.password), si quiere otra forma de entrar.
:::

## Iniciar sesión solo con claves de acceso

Con una clave de acceso en un dispositivo que tenga, puede eliminar su contraseña por completo, de modo que no quede nada que robar mediante phishing. Consulte @doc(security.password).
