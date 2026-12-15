---
id: export.markdown
title: Exportar un contacto como Markdown
description: Descargue o copie como documento de texto todo lo que registró sobre un contacto, para conservarlo o entregarlo a un asistente de IA.
slug: exportar-un-contacto-como-markdown
section: compartir-exportar-y-sincronizar
last_updated: 2026-11-20
---

# Exportar un contacto como Markdown

Markdown es texto sin formato con unas pocas marcas para títulos y listas, de modo que se lee bien tal cual y cualquier asistente de IA lo entiende. Exporte un contacto así cuando quiera preguntarle a un asistente sobre alguien, por ejemplo qué regalarle a Jim por su cumpleaños, o para conservar una copia legible de todo lo que escribió sobre esa persona.

## Descargar o copiar un contacto

::::steps
:::step title="Abra el contacto"
Abra la página de la persona que quiere exportar, como Pam Beesly.
:::

:::step title="Descargue el archivo"
Abra el menú junto a **Editar contacto** y elija **Exportar como Markdown**. Su navegador descarga un archivo con el nombre del contacto, como `pam-beesly.md`.

::screenshot{label="La parte superior de la página de Phoebe Buffay, con el botón Editar contacto y el botón de menú a su lado" src="1-contacts.show.webp"}
:::

:::step title="O copie el texto"
Elija en su lugar **Copiar como Markdown**. El mismo texto se pone en el portapapeles, listo para pegarlo en una conversación con un asistente. La página dice **Copiado** cuando ya está ahí.
:::
::::

## Qué contiene el documento

El documento contiene todo lo que muestra la página del contacto, en el mismo orden:

- el nombre, el apodo y las demás formas de escribir el nombre;
- cada campo que tiene un valor, bajo la página y la sección a la que pertenece;
- las relaciones, por categoría;
- las actividades, las más recientes primero, con quién más estaba;
- los grupos, los recordatorios activos y los préstamos.

Una parte sin contenido se omite. Los títulos se escriben en su idioma, y lo que escribió se queda exactamente como lo escribió. El documento se genera cuando lo pide y nunca se almacena.

:::warning
El documento incluye los campos que marcó como sensibles. Cualquier persona o cosa a la que se lo entregue puede leerlos, incluida la empresa que está detrás de un asistente. Elimine lo que no quiera compartir antes de pegarlo.
:::

## Desde un programa o un asistente

El mismo documento está disponible a través de la API y del servidor MCP, de modo que un asistente que haya conectado puede leer un contacto entero en un solo paso. Por la API y por MCP, los valores sensibles solo se incluyen cuando la clave tiene el alcance de campos sensibles. Consulte la [referencia de la API](/docs/api) y el [servidor MCP](/docs/mcp).

Toda exportación, ya sea descargada, copiada u obtenida, se anota en el diario de su cuenta.

## Pasos siguientes

- @doc(export.vcard, "Exporte el contacto como vCard") si prefiere ponerlo en una libreta de direcciones.
- @doc(integrations.overview, "Conecte Monica con otras herramientas") para que un asistente lea sus bóvedas directamente.
