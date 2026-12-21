---
id: signin.password
title: Iniciar sesión con su contraseña
description: Inicie sesión con su dirección de correo y su contraseña, elija si mantener la sesión abierta y entienda qué dice Monica cuando la rechaza.
slug: iniciar-sesion-con-su-contrasena
section: su-cuenta-y-su-seguridad
last_updated: 2026-12-20
---

# Iniciar sesión con su contraseña

Inicie sesión con la dirección de correo y la contraseña que eligió al crear su cuenta.

::::steps
:::step title="Abra la pantalla de inicio de sesión"
Vaya a su Monica, por ejemplo monicahq.com. Se abre la pantalla **Le damos la bienvenida de nuevo**.

::screenshot{label="El formulario de inicio de sesión, con Dirección de correo, Contraseña, Recordarme durante 30 días, ¿Olvidó su contraseña? y Continuar" src="1-auth.login.new.webp"}
:::

:::step title="Introduzca sus datos"
Escriba su **Dirección de correo** y su **Contraseña**.
:::

:::step title="Elija si mantener la sesión abierta"
**Recordarme durante … días** viene marcada de entrada. Muestra el número de días que su Monica mantiene la sesión abierta, 400 salvo que quien la administra haya elegido otro número. Déjela marcada en un ordenador que solo usted utilice y desmárquela en un ordenador compartido o público.
:::

:::step title="Continúe"
Elija **Continuar**. Si activó la autenticación de dos factores, Monica le pide a continuación un código, como explica @doc(security.two-factor).
:::
::::

## Cuando Monica la rechaza

Monica dice **Estas credenciales no coinciden con ninguna cuenta.** Dice lo mismo tanto si la dirección es desconocida, como si la contraseña es incorrecta o la cuenta no puede usarse. Es deliberado: un mensaje distinto le diría a un extraño qué direcciones tienen una cuenta.

Cada vez que alguien falla la contraseña de una cuenta existente, Monica envía un correo a su titular con el asunto **Intento de inicio de sesión fallido en su cuenta de Monica**. Si fue usted, puede ignorarlo. Si no, consulte @doc(security.suspicious-activity).

Tras cinco intentos fallidos desde el mismo lugar con la misma dirección, Monica deja de aceptar intentos durante un momento y dice **Demasiados intentos de inicio de sesión. Vuelva a intentarlo en … segundos.** Espere y vuelva a intentarlo.

## Otras formas de entrar

- @doc(signin.magic-link) si prefiere no escribir una contraseña.
- @doc(signin.passkey) si añadió una.
- @doc(signin.forgot-password) si ya no la recuerda.
