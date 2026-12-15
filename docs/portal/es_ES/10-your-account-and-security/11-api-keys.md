---
id: security.api-keys
title: Crear una clave de API
description: Cree una clave que permita a un script, a un asistente de IA o a la libreta de direcciones de su teléfono actuar en su nombre, y vea por qué Monica la muestra solo una vez.
slug: claves-de-api
section: su-cuenta-y-su-seguridad
last_updated: 2026-11-20
---

# Crear una clave de API

Una clave de API permite a un script, a un asistente de IA o a la aplicación de contactos de su teléfono actuar en su nombre, con exactamente el acceso que tiene. @doc(integrations.overview) explica cuál de ellos necesita.

## Cree una clave

::::steps
:::step title="Abra sus ajustes de seguridad"
Abra sus ajustes, elija **Seguridad y acceso**, abra **Claves de API** bajo **Qué actúa en su nombre** y elija **Crear una clave**.

::screenshot{label="La sección Claves de API de los ajustes de seguridad, con un botón Crear una clave y ninguna clave todavía" src="1-settings.security.index.webp"}
:::

:::step title="Dele un nombre"
En **Nombre**, escriba algo que reconozca dentro de un año, como `Phone address book` o el nombre del script.
:::

:::step title="Indique qué la usará"
En **Qué usará esta clave**, elija **Script personal** o **Asistente de IA**. Esto solo sirve para distinguir sus claves en la lista y en sus registros. No cambia nada de aquello a lo que la clave tiene acceso.
:::

:::step title="Decida sobre los campos sensibles"
Deje desactivado **Permitir que esta clave lea los valores de los campos marcados como sensibles** a menos que un dispositivo los necesite. Una libreta de direcciones en un teléfono puede ser leída por las demás aplicaciones que hay en él.
:::

:::step title="Créela"
Elija **Crear una clave**. Monica le pide antes que confirme que es usted.
:::
::::

:::warning
Copie la clave ahora, con **Copiar al portapapeles**. Es la única vez que Monica puede mostrarla: solo conserva una versión codificada. Si la pierde, revóquela y cree otra.
:::

Una clave nunca caduca por sí sola. La lista muestra cuándo se creó cada clave y cuándo se usó por última vez.

## Úsela en su teléfono

Abra **Aplicaciones de contactos y de calendario**, después de **Claves de API**, para ver la dirección. En la aplicación de contactos de su teléfono o de su ordenador, use esa dirección, su dirección de correo y una clave de API como contraseña. La contraseña de su cuenta no funciona ahí. [CardDAV y CalDAV](/docs/carddav) explica el proceso en cada dispositivo.

Para los scripts, la [referencia de la API](/docs/api) explica cómo enviar la clave.

## Revoque una clave

Elija **Revocar** en la clave y confirme. Cualquier cosa que aún la use deja de funcionar de inmediato, y la clave no se puede recuperar.
