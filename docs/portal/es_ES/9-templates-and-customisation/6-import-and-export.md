---
id: templates.import-export
title: Compartir una plantilla como un archivo
description: Exporte una plantilla o una sección como un archivo e impórtela en otra cuenta o instancia.
slug: compartir-una-plantilla-como-un-archivo
section: plantillas-y-personalizacion
last_updated: 2026-12-20
---

# Compartir una plantilla como un archivo

Exporte una plantilla o una sola sección como un archivo e impórtela en otra cuenta, en monicahq.com o en cualquier otra instancia. Sirve para llevar una plantilla que construyó a una cuenta nueva, para dársela a una persona, o para conservar una copia de una estructura que le costó acertar.

## Qué contiene un archivo

Un archivo contiene solo la estructura: cada página, sección y campo, en el orden en que los dispuso, y las listas de valores entre las que eligen los campos. Nunca contiene contactos, notas, recordatorios, archivos ni fotos. Un campo llamado **Apodo** se exporta; los apodos que escribió en él, no.

:::note
Las etiquetas sí viajan. Si puso a un campo el nombre de alguien, renómbrelo antes de que el archivo salga.
:::

## Exportar una plantilla

Solo se puede exportar una plantilla que tenga una versión publicada.

::::steps
:::step title="Abra la pantalla para compartir"
Abra la plantilla en sus ajustes, abra el menú de **Crear una nueva versión** y elija **Compartir en el mercado**, que dice **Exportar la plantilla** cuando el mercado no está abierto en su cuenta. La pantalla **Compartir Friends**, con el nombre de su plantilla, ofrece dos formas de compartir.
:::

:::step title="Abra el archivo"
En **Exportar un archivo**, elija **Ver lo que contiene** para leer primero el archivo, o **Exportar la plantilla** para ir directamente a él.

::screenshot{label="La pantalla para compartir de Contacto básico, con Exportar un archivo, Publicar en el mercado y Lo que nunca sale, en cualquier caso" src="1-settings.templateShare.index.webp"}
:::

:::step title="Guárdelo"
Elija **Descargar el archivo** para guardarlo, o **Copiar al portapapeles**.
:::
::::

El archivo es un archivo JSON que lleva el nombre de la plantilla y su versión, como `friends-v1.json`.

## Exportar una sección

Una sección publicada puede viajar sola, para añadirla a una plantilla que alguien ya tiene. En la sección, dentro del constructor, elija **Compartir esta sección** y expórtela del mismo modo.

## Importar una plantilla

::::steps
:::step title="Abra la pantalla de importación"
En **Plantillas**, elija **Importar un archivo**.
:::

:::step title="Pegue el archivo"
Abra el archivo `.json` en un editor de texto, cópielo entero y péguelo en **El archivo**, con las llaves exteriores incluidas.

::screenshot{label="La pantalla Importar una plantilla, con el cuadro para pegar el archivo y el botón Comprobar este archivo" src="2-settings.templateImport.new.webp"}
:::

:::step title="Compruébelo"
Elija **Comprobar este archivo**. Monica lo lee sin importar nada, y dice **Este archivo se puede importar**, con el nombre que tomará, su estructura y las listas de valores que trae, o **Este archivo no se puede importar**, con el motivo.
:::

:::step title="Impórtelo"
Elija **Importarla como borrador**.
:::
::::

Monica dice **La plantilla se ha importado**. Llega como un borrador, y nada se ofrece a un contacto hasta que la publique, como muestra @doc(templates.change). Importar nunca toca un contacto que ya tenga.

## Cuando el archivo encuentra lo que ya tiene

- **El nombre** se conserva tal cual, aunque ya tenga una plantilla con ese nombre. Al slug se le añade un número si está ocupado, como `friends-2`.
- **Una lista de valores** que ya tenga, con la misma clave, se reutiliza en lugar de crearse dos veces.
- **Un tipo de perfil** que ya tenga se reutiliza. Si falta, se crea.
- **Secciones**: se crean siempre nuevas.

## Importar una sección

Una sección se importa en la página de un borrador. Abra el borrador en el constructor, vaya a la página a la que pertenece y elija **Importar una sección**. El resto funciona como con una plantilla: pegar, comprobar y después **Ponerla en esta página**. Queda al final de la página.

## Pasos siguientes

- Lea @doc(marketplace.overview) sobre cómo compartir con todo el mundo.
