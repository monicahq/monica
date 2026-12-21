---
id: export.vcard
title: Exportar un contacto como vCard
description: Descargue un contacto como archivo .vcf que cualquier libreta de direcciones puede importar, para entregarlo una sola vez.
slug: exportar-un-contacto-como-vcard
section: compartir-exportar-y-sincronizar
last_updated: 2026-12-20
---

# Exportar un contacto como vCard

Una vCard es un archivo pequeño, con extensión `.vcf`, que puede leer cualquier libreta de direcciones: la aplicación de contactos de un teléfono, un programa de correo u otra copia de Monica. Expórtela cuando quiera entregar un contacto una sola vez, o conservar una copia de alguien antes de eliminarlo.

## Exportar un contacto

::::steps
:::step title="Abra el contacto"
Abra la página de la persona que quiere exportar, como Joey Tribbiani.
:::

:::step title="Exporte"
Abra el menú junto a **Editar contacto** y elija **Exportar como vCard**. Su navegador descarga un archivo con el nombre del contacto, como `joey-tribbiani.vcf`.

::screenshot{label="La parte superior de la página de Joey Tribbiani, con el botón Editar contacto y el botón de menú a su lado" src="1-contacts.show.webp"}
:::

:::step title="Ábralo en otro sitio"
Abra el archivo en el dispositivo o en el programa que deba recibir el contacto. La mayoría de las libretas de direcciones lo importan de inmediato.
:::
::::

## Qué contiene el archivo

El archivo contiene lo que entiende una libreta de direcciones: el nombre, el apodo, el cumpleaños y las demás fechas anuales, las direcciones de correo electrónico, los números de teléfono, las direcciones postales, el sitio web, las categorías y la foto. Todo lo demás que escribió en Monica, como las notas, las relaciones y las actividades, se queda en Monica.

:::warning
El archivo incluye los campos que marcó como sensibles. Cualquiera que lo reciba puede leerlos. Para compartir solo algunos datos, use en su lugar @doc(sharing.create-link, "un enlace para compartir").
:::

## Más de un contacto

- **Un grupo.** En la página de un grupo, abra el menú junto a **Añadir a alguien** y elija **Exportar como vCard**. El archivo contiene la tarjeta del propio grupo y después una tarjeta por cada persona que hay en él.
- **Una bóveda entera o toda su cuenta.** **Exportar** en sus ajustes, o **Exportar esta bóveda** en los ajustes de la bóveda, prepara una exportación de Monica, un archivo `.json` y no una vCard, que puede descargar durante siete días.

Para traer un archivo de contactos, siga @doc(import.vcard). Para traer contactos desde un teléfono, o mantener un teléfono y una bóveda sincronizados todo el tiempo, configure [CardDAV y CalDAV](/docs/carddav). Funciona en ambos sentidos.

## Pasos siguientes

- @doc(integrations.overview, "Conecte Monica con otras herramientas") para una sincronización continua.
