---
id: admin.overview
title: Para qué sirve el espacio de administración
description: Comprenda qué puede hacer un administrador en el espacio de administración, qué contiene cada área, qué queda fuera de su alcance y cómo se registra cada acción.
slug: espacio-de-administracion
section: ejecutar-su-propia-instancia
last_updated: 2026-12-20
---

# Para qué sirve el espacio de administración

El espacio de administración es donde cuida de la instancia en su conjunto: las cuentas que contiene, lo que envía la gente, sus ajustes y su registro de decisiones. Esta página explica qué hace cada área y qué no puede hacer nunca un administrador.

*Para los administradores de una instancia.*

## La instancia, no las bóvedas

Cada persona en Monica tiene su propia cuenta, y lo que guarda en ella es solo suyo. Un administrador tiene una capacidad más, añadida a la de su propia cuenta: gobernar la instancia. Es la única capacidad elevada que tiene Monica.

Se entra con el botón **Espacio de administración** de la barra superior y se vuelve a la propia cuenta con **Salir del espacio de administración**. Mientras está dentro, un aviso se lo recuerda: «Está viendo la instancia, no su propia cuenta. Todo lo que cambie aquí se aplica a todas las cuentas de la instancia.»

Para entrar por primera vez, véase @doc(admin.first-administrator).

## Las áreas

El espacio de administración se abre en **Resumen**. Cuenta lo que contiene la instancia desde que se instaló (cuentas, personas, bóvedas, contactos, almacenamiento y correos enviados), cuántos envíos al mercado esperan una decisión, cuánta gente ha iniciado sesión o se ha registrado recientemente y qué ha sido de los correos que envió la instancia: entregados, rebotados, marcados como spam o todavía en camino. **Volver a contar** actualiza las cifras.

Las demás áreas se agrupan según lo que se hace en ellas.

**Por atender** contiene lo que espera una decisión:

- **Revisión del mercado**: las plantillas que la gente envió al @doc(marketplace.overview, "mercado"), que aprueba o rechaza. Véase @doc(admin.moderation).
- **Informes de agentes**: problemas que encontraron los agentes de IA al trabajar en la cuenta de alguien, cada uno con lo que se pidió y la corrección que sugiere el agente.
- **Lista de espera**: las direcciones que dejaron los visitantes para esperar una cuenta mientras el registro está cerrado. Admitir una envía a esa persona un correo con un enlace para crear su cuenta.

**Personas** contiene quién está en la instancia:

- **Cuentas**: buscar una cuenta, cambiar sus límites, desactivarla o eliminarla. Véase @doc(admin.accounts).
- **Administradores**: todas las personas que pueden acceder al espacio de administración, y el lugar donde conceder o retirar ese acceso.

**Instancia** contiene cómo funciona la instancia:

- **Ajustes de la instancia**: lo que gobierna la instancia, que se cambia sin tocar el servidor. Véase @doc(admin.configuration).
- **Motor de búsqueda**: qué motor de búsqueda usa la instancia, si responde y qué contiene cada índice.
- **Facturación**: si la instancia puede cobrar un pago a través de Stripe y lo que ha aportado la facturación. Una instancia autoalojada no cobra ningún pago, así que la pantalla no tiene nada que mostrar allí.
- **Indicadores de funcionalidad**: funcionalidades que aún se están construyendo, activadas para todas las cuentas o para una. Véase @doc(admin.flags).
- **Registro de administradores**: el historial de todo lo que se hace en el espacio de administración.

@doc(admin.other-areas) trata las áreas que no tienen página propia.

## Áreas que aparecen solo cuando se activan

Dos áreas no existen hasta que se activa la funcionalidad que hay detrás. Ambas están desactivadas por defecto.

- **Solicitudes de soporte** aparece en **Por atender** cuando la gente puede escribir a los administradores desde dentro de Monica. Allí lee cada solicitud y la responde. Se activa con `MONICA_SUPPORT_ENABLED`.
- **Comentarios sobre el registro de cambios** aparece cuando la instancia muestra Novedades. Contiene los comentarios y los votos que la gente dejó allí. Se activa con `MONICA_CHANGELOG_ENABLED`, o desde **Ajustes de la instancia**.

Mientras una de ellas está desactivada, sus pantallas responden «no encontrado», incluso a un administrador. @doc(hosting.configuration) enumera ambos ajustes.

## Lo que un administrador no puede hacer nunca

Monica promete a la gente que lo que registra sobre su vida sigue siendo suyo. El espacio de administración está construido en torno a esa promesa.

- Leer lo que hay dentro de una bóveda. Usted ve cómo es una cuenta: quién está en ella, cómo inicia sesión, cuántas bóvedas y contactos tiene, cuánto almacenamiento usa. No ve nunca un contacto, una nota, un campo ni un archivo guardado en una bóveda, y ninguna pantalla enlaza a uno. Lo que sí le llega es lo que una persona decidió enviar: el texto y los archivos de una solicitud de soporte, y un informe de agente, que el agente redacta sin nombres ni detalles de la bóveda.
- Iniciar sesión como otra persona. El espacio de administración no tiene ninguna forma de actuar como otra persona ni de abrir su cuenta.
- Concederse acceso a uno mismo o quitárselo. El acceso lo concede otro administrador o la línea de comandos, y solo otro administrador puede retirarlo.
- Desactivar o eliminar su propia cuenta desde aquí. Así se evita que un administrador se quede fuera por accidente.
- Modificar el historial. Nada del registro de administradores se puede editar ni eliminar.

@doc(concepts.privacy) explica ese mismo límite desde el lado de las personas que usan su instancia.

## Quién puede acceder

Solo un administrador que pueda iniciar sesión. Para todos los demás, cada dirección del espacio de administración responde «no encontrado», como si no existiera: una persona visitante, una persona con una cuenta normal y un administrador cuya cuenta se desactivó.

Algunos cambios le piden antes confirmar que es usted, con su contraseña, una clave de acceso o un enlace enviado por correo, porque afectan a todas las cuentas: cambiar un ajuste de la instancia, activar un indicador para todas las cuentas y reconstruir un índice de búsqueda.

## El registro de administradores

Cada acción realizada en el espacio de administración se escribe en el **Registro de administradores**, la más reciente primero, con quién la hizo y cuándo. Las entradas se agrupan por día. Puede acotar el historial a un administrador, y la página de una cuenta tiene un botón, **Ver el historial de esta cuenta**, que lo acota a esa cuenta.

El registro anota:

- aprobar o rechazar un envío al mercado;
- desactivar, reactivar o eliminar una cuenta, y cambiar su límite de almacenamiento o su acceso de por vida;
- conceder o retirar el acceso de administrador, también desde la línea de comandos;
- cambiar un ajuste de la instancia o restablecerlo, y registrar el bot de Telegram;
- activar o desactivar un indicador, para una cuenta o para todas;
- iniciar la reconstrucción de un índice de búsqueda y volver a leer el catálogo de Stripe;
- responder a una solicitud de soporte, cambiar su estado o dejar una nota en ella;
- revisar, ocultar o responder un comentario en Novedades;
- cambiar el estado de un informe de agente o dejar una nota en él.

Cuando se elimina una cuenta, el registro conserva su número de cuenta y nada más sobre su titular.

:::note
Las entradas las escribe en segundo plano el proceso de la cola. Si una acción nueva no aparece en el registro, compruebe que ese proceso está en marcha.
:::
