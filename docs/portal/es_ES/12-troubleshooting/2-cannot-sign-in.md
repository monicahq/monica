---
id: troubleshoot.cannot-sign-in
title: No puedo iniciar sesión
description: Relacione el mensaje que muestra Monica cuando falla el inicio de sesión con su causa y siga los pasos para volver a entrar en su cuenta.
slug: no-puedo-iniciar-sesion
section: resolucion-de-problemas
last_updated: 2026-09-29
---

# No puedo iniciar sesión

Busque más abajo el mensaje que muestra Monica, o lo que ve.

## Estas credenciales no coinciden con ninguna cuenta.

Monica muestra esto cuando la contraseña es incorrecta, cuando la dirección no la conoce y cuando una cuenta no se puede usar. Dice lo mismo en todos los casos, para que nadie pueda averiguar qué direcciones tienen una cuenta.

1. Compruebe que la dirección no tiene un error de escritura y que es la que usó para registrarse.
2. Escriba de nuevo la contraseña, fijándose en el bloqueo de mayúsculas.
3. Si sigue sin poder entrar, @doc(signin.magic-link, "pida un enlace de inicio de sesión") o @doc(signin.forgot-password, "elija una contraseña nueva").
4. Si no llega ninguno de los dos correos, es posible que quien administra su Monica haya desactivado su cuenta. Pregúntele. En monicahq.com, póngase en contacto con nosotros.

## Demasiados intentos de inicio de sesión. Vuelva a intentarlo en … segundos.

Tras cinco intentos fallidos con la misma dirección desde el mismo lugar, Monica hace una pausa. Espere el tiempo indicado y vuelva a intentarlo, o pida en su lugar un enlace de inicio de sesión.

## Ese enlace ya no funciona. Pida otro.

Un enlace de inicio de sesión funciona una vez, durante unos minutos, y un enlace de contraseña durante una hora. Pida uno nuevo y abra el correo más reciente. Abrir uno anterior después de haber pedido otro no funciona.

## Ese código no es correcto.

En la pantalla **Un paso más**:

- Compruebe que está leyendo el código de Monica en su aplicación de autenticación y que no acaba de cambiar.
- Compruebe que el reloj de su teléfono se ajusta automáticamente. Un reloj desfasado un minuto da códigos incorrectos.
- Si perdió el teléfono, escriba en su lugar uno de sus códigos de recuperación. Consulte @doc(security.recovery-codes).

Si no tiene ni su teléfono ni un código de recuperación, pida ayuda a quien administra su Monica. En monicahq.com, póngase en contacto con nosotros.

## Ha pasado demasiado tiempo. Vuelva a iniciar sesión.

El paso del código esperó demasiado. Empiece de nuevo desde la pantalla de inicio de sesión.

## No hay botón de clave de acceso, o dice que las claves de acceso necesitan una conexión segura

Las claves de acceso solo funcionan con una conexión segura, una dirección que empiece por `https`, y en un navegador que las admita. Inicie sesión de otra manera y pregunte a quien administra su Monica por la conexión segura.

## Falta el botón Continuar con Google

Solo aparecen los servicios que ofrece su Monica. Si se registró con uno y ha desaparecido, quien administra su Monica dejó de ofrecerlo. @doc(signin.forgot-password, "Elija una contraseña") con la dirección de correo electrónico de su cuenta, o pida un enlace de inicio de sesión.

## Una cuenta ya usa esa dirección de correo electrónico.

Intentó iniciar sesión con un servicio cuya dirección ya tiene una cuenta. Inicie sesión como de costumbre y luego conecte el servicio desde sus ajustes de seguridad, como muestra @doc(signin.provider).

## Mi sesión se cierra enseguida

Si inicia sesión y vuelve a la pantalla de inicio de sesión, es posible que su cuenta se haya desactivado. Pregunte a quien administra su Monica. En monicahq.com, póngase en contacto con nosotros.
