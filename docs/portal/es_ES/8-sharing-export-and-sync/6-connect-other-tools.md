---
id: integrations.overview
title: Conectar Monica con otras herramientas
description: Elija entre la sincronización con el teléfono, la API y un asistente de IA para que otro software llegue a sus registros.
slug: conectar-monica-con-otras-herramientas
section: compartir-exportar-y-sincronizar
last_updated: 2026-12-18
---

# Conectar Monica con otras herramientas

Monica ofrece tres maneras de que otro software llegue a lo que registró. Se distinguen por quién las usa y por lo que pueden hacer. Las guías enlazadas más abajo contienen los detalles; esta página le ayuda a elegir una.

## Su teléfono y su ordenador: CardDAV y CalDAV

Úselo para ver sus contactos de Monica en las aplicaciones de contactos y de calendario que ya usa.

- Los **Contactos** se sincronizan en ambos sentidos. Cada bóveda aparece como una libreta de direcciones. Una persona que añade en su teléfono aparece en Monica, y un cambio en Monica llega a su teléfono.
- Los **Calendarios** son de solo lectura. Cada bóveda ofrece un calendario de sus fechas recurrentes, como los cumpleaños, y una lista de los recordatorios que esperan una respuesta, para las aplicaciones que admiten listas de tareas.

Configúrelo con [CardDAV y CalDAV](/docs/carddav).

## Sus propios scripts: la API

Úsela cuando escriba un programa que lea o cambie sus registros, por ejemplo para importar personas desde otro sistema. La API responde en JSON, y un script inicia sesión con una clave de API que crea en sus ajustes. Una clave llega a los campos marcados como sensibles solo si marca **Permitir que esta clave lea los valores de los campos marcados como sensibles** al crearla, como muestra @doc(security.api-keys).

Lea la [referencia de la API](/docs/api).

## Un asistente de IA: MCP

Úselo para que un asistente como Claude o ChatGPT busque personas, las añada o dé forma a sus plantillas en una conversación. El asistente se conecta con una clave de API, o iniciando sesión en Monica en su nombre. Puede desconectar un asistente desde sus ajustes en cualquier momento.

En monicahq.com, Claude y ChatGPT tienen cada uno un plugin oficial de Monica: abra [el plugin para Claude](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) o [el plugin para ChatGPT](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), conéctelo e inicie sesión en su cuenta de Monica. No hace falta ninguna clave de API. Los plugins solo llegan a monicahq.com. En una instancia que alguien ejecuta en su propio servidor, añada Monica al asistente como conector personalizado, como muestra la guía de MCP.

Siga la [guía de MCP](/docs/mcp).

## Lo que tienen en común las tres

- **Actúan como usted.** Todo lo que hace un teléfono, un script o un asistente se hace en su nombre, con las mismas reglas que las pantallas que usa.
- **Solo llegan a su cuenta.** Una clave o una conexión nunca llega a los registros de nadie más.
- **Tienen límites de peticiones.** La API y CardDAV juntas aceptan 60 peticiones por minuto por persona. En monicahq.com, un asistente tiene su propio límite de 60 peticiones por minuto. Una instancia que alguien ejecuta en su propio servidor no fija ningún límite para los asistentes.

## Cuál elegir

| Usted quiere | Use |
| --- | --- |
| Ver los contactos de Monica en su teléfono | CardDAV |
| Ver los cumpleaños en su aplicación de calendario | CalDAV |
| Importar personas de otro sistema una sola vez | La API |
| Hacer preguntas sobre sus contactos con palabras sencillas | MCP |
| Entregar un contacto a alguien | Ninguna: @doc(export.vcard, "exporte una vCard") o @doc(sharing.create-link, "comparta un enlace") |
