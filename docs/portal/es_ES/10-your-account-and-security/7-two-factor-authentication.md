---
id: security.two-factor
title: Activar la autenticación de dos factores
description: Añada a su inicio de sesión un código de seis dígitos de una aplicación de autenticación, para que una contraseña robada no baste para abrir su cuenta.
slug: autenticacion-de-dos-factores
section: su-cuenta-y-su-seguridad
last_updated: 2026-12-20
---

# Activar la autenticación de dos factores

Una contraseña puede adivinarse, reutilizarse o robarse. Con la autenticación de dos factores activada, Monica pide además un código de seis dígitos de una aplicación de su teléfono, un código que cambia cada treinta segundos y que no se puede obtener a distancia. Quien averigüe su contraseña no podrá iniciar sesión sin su teléfono.

Necesita una aplicación de autenticación en su teléfono; sirve cualquiera. Una llave de seguridad hace el mismo trabajo sin código, como se explica más abajo.

## Actívela

::::steps
:::step title="Abra sus ajustes de seguridad"
Abra sus ajustes y elija **Seguridad y acceso**. Bajo **Acceso**, abra **Autenticación de dos factores** y, junto a **Aplicación de autenticación**, elija **Activar**. Monica le pide antes que confirme que es usted.

::screenshot{label="La sección Autenticación de dos factores de los ajustes de seguridad, con una fila Aplicación de autenticación y su botón Activar" src="1-settings.security.index.webp"}
:::

:::step title="Vincule su aplicación"
En su aplicación de autenticación, añada una cuenta y apunte la cámara al cuadrado que muestra Monica. Sin cámara, escriba la clave que aparece bajo **¿Sin cámara? Escriba esto en la aplicación.**
:::

:::step title="Compruebe que funciona"
Escriba los seis dígitos que muestra su aplicación en **Código de seis dígitos** y elija **Activar**.
:::

:::step title="Guarde sus códigos de recuperación"
Monica muestra ocho códigos de recuperación. Guárdelos ahora: solo se muestran una vez. @doc(security.recovery-codes) los explica.
:::
::::

Nada cambia en su cuenta hasta que se acepta el código, así que no puede quedarse fuera mientras lo configura. Si Monica dice **Ese código no es correcto**, compruebe que la aplicación muestra el código actual e inténtelo de nuevo.

## Iniciar sesión con ella activada

Después de su contraseña, de un enlace de inicio de sesión o de un servicio externo, Monica muestra **Un paso más**. Escriba el código que muestra su aplicación en **Código de seis dígitos** y elija **Verificar**.

Monica no pide ningún código después de una clave de acceso, porque una clave de acceso ya demuestra que tiene el dispositivo y que puede desbloquearlo.

Si perdió su teléfono, escriba en ese mismo campo uno de sus códigos de recuperación. Cada uno funciona una sola vez.

## Usar una llave de seguridad en lugar de un código

Una llave de seguridad es algo que toca en lugar de un código que escribe: una pequeña llave USB o NFC, o el lector de huellas o el bloqueo de pantalla de su ordenador o su teléfono. Es un segundo paso después de su contraseña, igual que la aplicación, y puede usar una, la otra o ambas.

En **Seguridad y acceso**, abra **Autenticación de dos factores** y, junto a **Llaves de seguridad**, elija **Añadir una llave de seguridad** y siga lo que le pida su navegador. La primera llave que añada activa la autenticación de dos factores y le da códigos de recuperación, igual que la aplicación.

Al iniciar sesión, **Un paso más** ofrece **Usar una llave de seguridad o una clave de acceso**. Toque su llave, o desbloquee su dispositivo, cuando se lo pida su navegador.

Si quita su última llave y no hay ninguna aplicación vinculada, la autenticación de dos factores se desactiva y sus códigos de recuperación dejan de funcionar.

Una llave de seguridad solo añade un paso después de su contraseña. Una clave de acceso sustituye a la contraseña e inicia su sesión por sí sola: @doc(security.passkeys) lo explica.

## Desactivarla

En **Seguridad y acceso**, abra **Autenticación de dos factores**, elija **Desactivar** y confirme.

:::warning
Al desactivarla se olvida la vinculación con su aplicación y se pierden sus códigos de recuperación. Su contraseña sola vuelve a iniciar su sesión, salvo que haya añadido una llave de seguridad: seguirá pidiendo esa llave, y sus códigos de recuperación seguirán funcionando. Para volver a activarla, tiene que vincular de nuevo su aplicación desde el principio.
:::

Monica no envía ningún correo cuando activa o desactiva la autenticación de dos factores.
