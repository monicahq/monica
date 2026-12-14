---
id: templates.versions
title: Por qué las plantillas tienen versiones
description: Descubra por qué publicar una nueva versión de una plantilla deja sus contactos como están, y cómo se ponen al día cuando lo decide.
slug: por-que-las-plantillas-tienen-versiones
section: plantillas-y-personalizacion
last_updated: 2026-09-29
---

# Por qué las plantillas tienen versiones

Por qué cambiar una plantilla no cambia sus contactos, y cómo se ponen al día cuando quiere.

## Una plantilla se publica en versiones

Una plantilla es la forma de la página de un contacto: sus pestañas, las secciones de cada pestaña y los campos de cada sección. @doc(concepts.model) explica la idea.

Nunca se cambia una plantilla directamente. Se trabaja en un **borrador**, que ningún contacto usa, y cuando está listo se **publica**. Publicar congela esa versión tal como está. El siguiente cambio empieza un nuevo borrador a su lado, que será la siguiente versión cuando lo publique.

Una plantilla tiene como máximo un borrador a la vez. Su **Historial de versiones** enumera cada versión, cuándo se publicó, qué contiene y qué cambió respecto a la anterior.

## Los contactos se quedan en su versión

Cada contacto apunta a una versión de una plantilla. Cuando publica la versión 2, los contactos que están en la versión 1 siguen en la versión 1. Sus páginas se ven exactamente igual y nada de lo que escribió se mueve.

Un contacto nuevo parte de la versión que su bóveda indica como la de por defecto, y esta no cambia al publicar una versión más reciente. Para que los contactos nuevos partan de la versión 2, elíjala en los ajustes de la bóveda, como muestra @doc(vaults.settings). Los contactos ya escritos solo se ponen al día cuando los mueve, uno por uno, con **Aplicar la versión 2** en su página. @doc(templates.apply-new-version) explica cómo.

Imaginemos que publica una versión 2 de su plantilla de amigos, con una sección nueva **Cómo nos conocimos**. Rachel, escrita el año pasado, sigue mostrando la versión 1 hasta que le aplique la versión 2. Cuando elija la versión 2 en los ajustes de la bóveda, las personas que añada a partir de entonces partirán de ella.

## Por qué funciona así

Creemos que nada debería cambiar bajo sus pies. Una plantilla la comparten muchos contactos, y un cambio en ella reorganizaría todas sus páginas a la vez, quizá ocultando algo con lo que contaba. Las versiones hacen que cada cambio sea deliberado, y le permiten ver su efecto en una persona antes de mover a las demás.

## Nada de lo que escribió se pierde

Mover un contacto a otra versión nunca borra una respuesta:

- **Antes del cambio**, Monica toma una instantánea del contacto, de modo que el **Historial de versiones** del contacto pueda mostrar qué versiones usó y devolverlo a una anterior.
- **Una respuesta de un campo que la nueva versión ya no tiene** se aparta, no se borra. Espera en **Respuestas a preguntas que ya no se hacen**, y vuelve por sí sola si el campo regresa. @doc(contacts.edit) muestra dónde encontrar estas respuestas.

## Pasos siguientes

- @doc(templates.build-your-own, "Cree su propia plantilla de contacto").
- @doc(templates.apply-new-version, "Mueva un contacto a una nueva versión").
