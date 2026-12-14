---
id: security.assistants
title: Gestionar sus aplicaciones conectadas
description: Vea todas las aplicaciones a las que permitió acceder a su cuenta, la aplicación de Monica en un teléfono o un asistente de IA, y desconecte las que ya no use.
slug: aplicaciones-conectadas
section: su-cuenta-y-su-seguridad
last_updated: 2026-12-10
---

# Gestionar sus aplicaciones conectadas

Algunas aplicaciones acceden a su cuenta pidiéndole que inicie sesión y las apruebe, en lugar de usar una clave de API: la aplicación de Monica en su teléfono o un asistente de IA como Claude o ChatGPT. Cada aprobación es una conexión. La aplicación actúa en su nombre hasta que cierra la sesión, pasa 30 días sin usarse o usted la desconecta.

Todas las aplicaciones inician sesión de la misma manera. Monica abre su página de inicio de sesión, inicia sesión como siempre y después Monica pregunta **Conectar** seguido del nombre de la aplicación, con la dirección a la que le devolverá. Elija **Permitir** solo si inició usted mismo la conexión, ya que una aplicación se nombra a sí misma. Monica lo pregunta cada vez que una aplicación se conecta, incluso una que permitió antes.

Para conectar la aplicación de su teléfono, consulte @doc(security.mobile-app). La [guía de MCP](/docs/mcp) explica cómo conectar un asistente.

## Vea sus aplicaciones conectadas

Abra sus ajustes y elija **Seguridad y acceso**. Bajo **Qué actúa en su nombre**, abra **Aplicaciones conectadas**. Muestra cada conexión, la más reciente primero. Su teléfono, por ejemplo, aparece como **Pixel 9**, seguido de **Monica for mobile**, lo que puede hacer, cuándo se conectó y cuándo se usó por última vez. Un asistente aparece con su propio nombre. Cuando no hay nada conectado, dice **Ninguna aplicación conectada**.

Cada inicio de sesión es una conexión distinta. Dos teléfonos son dos líneas, y un asistente que conectó dos veces también aparece en dos líneas. Una aplicación que usa una clave de API aparece en cambio en **Claves de API**. Consulte @doc(security.api-keys).

:::note
Un asistente que conectó antes de que se listaran las conexiones aparece como una sola línea para todo su acceso. Sigue funcionando, y al desconectarlo se corta todo.
:::

## Desconecte una aplicación

Hágalo cuando pierda un teléfono, lo venda o ya no use un asistente.

:::warning
La aplicación pierde el acceso de inmediato y tiene que pedírselo de nuevo antes de poder volver.
:::

::::steps
:::step title="Empiece"
Elija **Desconectar** en la aplicación.
:::

:::step title="Confirme"
Monica dice que la aplicación pierde el acceso de inmediato y que sus otras conexiones se quedan como están. Elija **Desconectar**. Monica le pide antes que confirme que es usted.
:::
::::

Monica dice que la aplicación está desconectada. Sus otros teléfonos, sus asistentes y sus claves de API siguen funcionando. Cerrar la sesión desde la aplicación hace lo mismo con esa conexión.

## Cuando un asistente informa de un problema

Cuando una herramienta de Monica falla, falta o induce a error a un asistente, el asistente puede enviar un informe a los administradores de su Monica para que arreglen la herramienta. Se le pide que describa su solicitud con sus propias palabras y que omita nombres, fechas y otros detalles de sus bóvedas. El informe indica de qué cuenta procede.

Cada informe aparece en el registro de su cuenta, y la llamada aparece en la actividad de sus integraciones.

## Vea qué hizo una aplicación o una clave

Abra sus ajustes, elija **Seguridad y acceso**, abra **Aplicaciones conectadas** y elija **Ver actividad de integraciones**. Muestra cada solicitud que una clave de API, una aplicación conectada o un asistente hizo a su cuenta, la más reciente primero, incluido lo que solo leyó y lo que Monica rechazó. Elija **Actividad** junto a una clave o una aplicación para ver solo sus solicitudes.

Cada solicitud indica qué clave o aplicación la hizo, qué pidió, cómo terminó y cuánto tardó. Despliéguela para ver la dirección de internet de la que procedía y los cambios que hizo, que también aparecen en @doc(account.logs). Una aplicación o una clave que eliminó conserva aquí su nombre, marcada como **Ya no está conectada**.

Monica conserva solo los identificadores de los registros que nombró una solicitud, nunca lo que envió o recibió. Las solicitudes se eliminan después de 90 días, o del plazo que fije su instancia.
