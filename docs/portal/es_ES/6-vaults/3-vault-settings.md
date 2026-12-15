---
id: vaults.settings
title: Cambiar el nombre, el color, la plantilla por defecto y las secciones de una bóveda
description: Cambie el nombre de una bóveda, su color y su descripción, elija la plantilla de la que parten los contactos nuevos y elija qué secciones muestra.
slug: ajustes-de-la-boveda
section: bovedas
last_updated: 2026-11-25
---

# Cambiar el nombre, el color, la plantilla por defecto y las secciones de una bóveda

Cada bóveda tiene sus propios ajustes: cómo se llama, su color, la plantilla de la que parten los contactos nuevos y qué secciones muestra.

Estos ajustes están en la pestaña **General**. La pestaña **Papelera**, a su lado, contiene lo que eliminó de la bóveda: @doc(vaults.trash) la explica.

Para abrirlos, vaya a la bóveda y elija **Ajustes de la bóveda** en su barra lateral.

::screenshot{label="La pantalla Ajustes de la bóveda de la bóveda Personal, con Cómo se llama esta bóveda, De qué parte un contacto nuevo, Qué muestra esta bóveda y Eliminar esta bóveda" src="1-vaults.settings.index.webp"}

## Cambiarle el nombre o el color

::::steps
:::step title="Cambie los detalles"
En **Cómo se llama esta bóveda**, cambie el **Nombre**, la **Descripción** o el **Color**.
:::

:::step title="Guarde"
Elija **Guardar los cambios** bajo ese panel.
:::
::::

Monica dice **La bóveda está guardada**. El nombre y el color nuevos aparecen enseguida en el selector de bóvedas y en **Sus bóvedas**. No cambia nada dentro de la bóveda.

## Elegir con qué plantilla empieza un contacto nuevo

Una plantilla decide qué pestañas, secciones y campos tiene la página de un contacto. Cada bóveda tiene una plantilla por defecto para los contactos nuevos, y **Añadir a alguien** la usa salvo que elija otra en el formulario. @doc(concepts.model) explica las plantillas.

::::steps
:::step title="Elija la plantilla"
En **De qué parte un contacto nuevo**, abra **Plantilla por defecto**. La lista agrupa las versiones publicadas de cada una de sus plantillas de contacto y marca la más reciente como **(última)**.
:::

:::step title="Guarde"
Elija **Guardar los cambios** bajo ese panel.
:::
::::

Monica dice **La plantilla está guardada**. Solo los contactos que añada a partir de ahora parten de ella: los contactos que ya están en la bóveda conservan la plantilla con la que se escribieron. Para pasar uno de ellos a otra versión, consulte @doc(contacts.edit).

Solo aparecen en la lista las versiones publicadas. Un borrador en el que todavía trabaja no se ofrece hasta que lo publique.

Si elimina una plantilla que una bóveda usa como la de por defecto, la bóveda se queda sin ninguna. El formulario de un contacto nuevo dice entonces **Esta bóveda no tiene plantilla de la que partir para un contacto nuevo** hasta que elija aquí otra plantilla por defecto.

## Elegir qué secciones muestra la bóveda

La barra lateral de una bóveda tiene tres secciones debajo de **Panel**, **Recordatorios** y **Ajustes de la bóveda**:

| Sección | Qué contiene |
| --- | --- |
| **Personas** | Los contactos de la bóveda, los tipos de registros que inventó y sus grupos |
| **Cosas** | Las pertenencias de la bóveda. Aparece solo cuando su cuenta tiene un tipo de pertenencia |
| **Conocimiento** | Las notas y las listas de la bóveda |

Si nunca usa una de ellas en esta bóveda, puede ocultarla.

::::steps
:::step title="Ajuste los interruptores"
En **Qué muestra esta bóveda**, desactive cada sección que no use. La palabra junto a cada interruptor dice **Visible** u **Oculto**.
:::

:::step title="Guarde"
Elija **Guardar los cambios** bajo ese panel.
:::
::::

Monica dice **La bóveda está guardada**. Las secciones ocultas salen de la barra lateral de esta bóveda, y una sección **Personas** oculta sale también de la búsqueda: las personas de esta bóveda no se encuentran desde su búsqueda ni cuando busca en todas las bóvedas. Las barras laterales de sus otras bóvedas no se ven afectadas.

Ocultar una sección no elimina nada, y nunca es una manera de mantener algo en privado:

- Un contacto, una pertenencia o una nota siguen abriéndose desde un enlace, un recordatorio o un marcador.
- La API y los asistentes que conecte siguen leyendo y cambiando todo lo que hay en la sección.
- Volver a activar el interruptor y guardar devuelve la sección tal como estaba.

## Pasos siguientes

- @doc(vaults.delete, "Elimine una bóveda") que ya no necesite.
- @doc(contacts.add, "Añada a una persona") con la nueva plantilla por defecto.
