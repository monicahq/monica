---
id: troubleshoot.no-email
title: No recibo correos
description: Compruebe su carpeta de spam, su dirección y el historial Correos enviados para saber por qué no llegó un correo de inicio de sesión, de contraseña o de recordatorio.
slug: no-recibo-correos
section: resolucion-de-problemas
last_updated: 2026-12-20
---

# No recibo correos

Un correo que esperaba de Monica no llegó: un enlace de inicio de sesión, un enlace de contraseña, una confirmación o un recordatorio.

## Compruebe desde su lado

1. **Espere un minuto.** Los correos pueden tardar un momento.
2. **Mire en su carpeta de spam**, y en cualquier otra carpeta en la que su programa de correo clasifique los mensajes.
3. **Compruebe la dirección.** Abra sus ajustes y elija **Perfil**. Monica escribe a la dirección que se muestra ahí, y solo a esa.
4. **Pídalo de nuevo.** Un enlace nuevo sustituye al anterior, así que abra el correo más reciente.

## Compruebe si Monica lo envió

Si puede iniciar sesión, abra sus ajustes, elija **Historial** y mire **Correos enviados**. @doc(account.logs) lo explica.

- **El correo figura como Entregado.** Su proveedor de correo lo aceptó. Mire de nuevo en el spam o pregunte a su proveedor de correo.
- **Figura como Rebotado.** No se pudo entregar. Compruebe la dirección de su perfil.
- **Figura como En camino.** Monica lo envió. Algunas instancias nunca llegan a saber qué pasó después, así que esto puede quedarse así incluso con un correo que llegó.
- **No figura en absoluto.** Nunca se envió. La siguiente sección es para quien administra su Monica.

## Para quien administra la instancia

Cuando no sale ningún correo, compruebe esto, por orden:

1. **Hay un worker de cola en ejecución y atiende las colas `high` y `low`.** Todos los correos que envía Monica esperan en la cola `high`, salvo el mensaje de prueba de un canal de notificación, que sale al instante, y el resumen diario y el correo Mantener el contacto, que salen de la cola `low`. Sin un worker que procese esas colas, no se envía nada.
2. **Hay un servicio de correo configurado.** Compruebe los ajustes de correo de la instancia, en el entorno o en la pantalla de configuración del administrador.
3. **El mailer no escribe en el registro.** Con el mailer `log`, los correos se escriben en el registro de la aplicación en lugar de enviarse. Es útil en una máquina de desarrollo, y nunca es lo que se quiere en uso.

Un correo de recordatorio necesita además que el planificador se ejecute cada minuto, como explica @doc(troubleshoot.reminder-not-received).

En monicahq.com, póngase en contacto con nosotros si un correo que espera sigue sin llegar.
