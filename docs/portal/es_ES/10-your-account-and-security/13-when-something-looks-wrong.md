---
id: security.suspicious-activity
title: Un correo dice que alguien inició sesión
description: Encuentre el asunto de un correo de seguridad de Monica, entienda qué significa y vea qué hacer si el inicio de sesión no fue suyo.
slug: cuando-algo-parece-raro
section: su-cuenta-y-su-seguridad
last_updated: 2026-10-29
---

# Un correo dice que alguien inició sesión

Monica le envía un correo cuando ocurre algo en la forma de entrar a su cuenta. La mayoría de las veces fue usted. Esta página le ayuda a distinguirlo y dice qué hacer cuando no fue así. Busque a continuación el asunto del correo que recibió.

## Intento de inicio de sesión fallido en su cuenta de Monica

Alguien escribió su dirección y una contraseña incorrecta. Si fue usted, ignórelo. Si no, alguien conoce su dirección y está probando: @doc(security.password, "cambie su contraseña") por una que no use en ningún otro sitio y @doc(security.two-factor, "active la autenticación de dos factores").

## Ha iniciado sesión en Monica sin contraseña

Alguien usó un enlace de inicio de sesión enviado a su dirección. Si no fue usted, quien lo hizo puede tener acceso a su buzón. Proteja primero su cuenta de correo y después cambie su contraseña de Monica.

## Ha iniciado sesión en Monica con una clave de acceso

Una clave de acceso inició sesión. Si no fue usted, quite las claves de acceso que no reconozca, como muestra @doc(security.passkeys), y cambie su contraseña.

## Ha iniciado sesión en Monica con Google

El nombre del servicio varía: GitHub, Google, Apple, Microsoft, Facebook u otro servicio que ofrezca su Monica. Si no fue usted, proteja su cuenta en ese servicio y después desconéctelo de Monica, como muestra @doc(signin.provider).

## Un inicio de sesión desde un lugar nuevo en su cuenta de Monica

Se inició sesión en su cuenta desde una dirección de internet que Monica no había visto en su último inicio de sesión. Monica compara solo esa dirección con la anterior: no sabe nada del dispositivo ni del país. Viajar, una VPN, un teléfono nuevo o incluso que su proveedor de internet cambie su dirección pueden causarlo, así que a menudo no es nada. Si no reconoce la hora, cambie su contraseña.

## Se añadió o se eliminó una clave de acceso de su cuenta de Monica

Si no lo hizo usted, otra persona puede haber accedido a su cuenta. Cambie su contraseña ahora y quite cualquier clave de acceso que no reconozca.

## Se estableció, cambió o eliminó una contraseña

Los asuntos son **Se estableció una contraseña en su cuenta de Monica**, **Su contraseña de Monica ha cambiado** y **Su contraseña de Monica fue eliminada**. Si no lo hizo usted, @doc(signin.forgot-password, "pida un enlace para elegir una contraseña nueva") de inmediato y revise sus claves de acceso y sus servicios conectados.

## Google se desconectó de su cuenta de Monica

Un servicio ya no inicia su sesión. Nada más ha cambiado. Si no lo hizo usted, conéctelo de nuevo desde sus ajustes de seguridad.

## Proteja su cuenta

Si cree que otra persona accedió a su cuenta:

1. @doc(security.password, "Cambie su contraseña") por una que no use en ningún otro sitio.
2. En **Seguridad y acceso**, abra **Dispositivos** bajo **Dónde tiene la sesión iniciada** y quite cualquier dispositivo que no reconozca. Se le pedirá que inicie sesión de nuevo en su próxima solicitud. Para cerrar todas las sesiones salvo la que está usando, elija **Cerrar la sesión en todos los demás** y escriba su contraseña.
3. Quite cualquier clave de acceso, clave de API o asistente conectado que no reconozca, en el mismo lugar.
4. @doc(security.two-factor, "Active la autenticación de dos factores").
5. Lea @doc(account.logs, "su registro de actividad") para ver qué se hizo.
