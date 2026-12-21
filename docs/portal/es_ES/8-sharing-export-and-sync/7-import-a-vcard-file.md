---
id: import.vcard
title: Importar un archivo vCard
description: Traiga a una bóveda los contactos de un archivo .vcf, vea primero qué contiene el archivo y elija qué pasa con las personas que la bóveda ya tiene.
slug: importar-un-archivo-vcard
section: compartir-exportar-y-sincronizar
last_updated: 2026-12-20
---

# Importar un archivo vCard

Un archivo vCard, con extensión `.vcf`, es lo que exporta un teléfono, un proveedor de correo u otra aplicación de contactos. Contiene un contacto o muchos. Monica lo lee, muestra lo que contiene y añade los contactos a una bóveda cuando confirma.

Puede iniciar la importación en dos lugares:

- **Desde la página Personas de una bóveda.** Los contactos van a esa bóveda y no se le pregunta dónde.
- **Desde la pantalla Importar de sus ajustes.** Usted elige la bóveda, o nombra una nueva, una vez leído el archivo.

## Antes de empezar

- **Una forma de confirmar que es usted.** Cuando elige **Leer este archivo**, Monica le pide que confirme que es usted, con su contraseña, una clave de acceso o un enlace enviado a su dirección de correo electrónico.
- **Una bóveda para los contactos, o sitio para una nueva.** El plan gratuito limita cuántos contactos y bóvedas tiene una cuenta, como enumera @doc(reference.limits). Si el archivo superara un límite, Monica se niega a empezar y dice cuál.

## Importar el archivo a una bóveda

::::steps
:::step title="Abra la importación desde la bóveda"
Abra la bóveda y luego **Personas**. En el menú junto a **Añadir a alguien**, elija **Importar un archivo vCard**. La pantalla nombra la bóveda a la que irán los contactos.
:::

:::step title="Elija el archivo"
Elija su archivo `.vcf` y seleccione **Leer este archivo**. Todavía no se escribe nada. Monica indica cuántos contactos contiene el archivo y cuántos correos, teléfonos, direcciones y fotos llevan.
:::

:::step title="Empiece la importación"
Se muestra la bóveda y no se puede cambiar. Seleccione **Empezar la importación**. Cuando termina, recibe un correo y la pantalla muestra cuántos contactos han llegado y qué tarjetas se dejaron fuera.
:::
::::

Esta vía solo acepta un archivo vCard. Una exportación de Monica enviada desde una bóveda se rechaza una vez leída, y el motivo le lleva a la pantalla Importar de sus ajustes.

## Importar el archivo desde los ajustes

::::steps
:::step title="Abra la pantalla de importación"
Abra **Ajustes** y luego **Importar**. La pantalla enumera cada tipo de archivo que acepta: una exportación de Monica 4 y una exportación de Monica, ambas con extensión `.json`, y un archivo vCard, con extensión `.vcf`.
:::

:::step title="Elija el archivo"
Elija su archivo `.vcf` y seleccione **Leer este archivo**. Todavía no se escribe nada y Monica indica lo que contiene el archivo.
:::

:::step title="Elija la bóveda"
Elija una bóveda existente, o nombre una nueva. Un archivo vCard nunca pregunta cuál de los contactos es usted, porque no nombra a nadie.
:::

:::step title="Empiece la importación"
Seleccione **Empezar la importación**. Cuando termina, recibe un correo y la pantalla muestra cuántos contactos han llegado y qué tarjetas se dejaron fuera.
:::
::::

## Cuando ya hay personas en la bóveda

Cada contacto importado recuerda el identificador de la tarjeta de la que procede. Cuando la bóveda ya contiene contactos creados a partir de tarjetas de este archivo, Monica dice cuántos y pregunta una sola vez por todos ellos:

- **Dejarlos fuera.** Es la opción ya seleccionada.
- **Añadirlos de nuevo como contactos nuevos.** Cada pareja aparece entonces en la pantalla Duplicados, donde puede fusionarlos.

Una importación solo añade contactos. Nunca cambia, fusiona ni reemplaza un contacto que la bóveda ya tiene.

## Qué se importa

Pasan todos los nombres, direcciones de correo electrónico, números de teléfono, direcciones postales, cumpleaños y fotos incrustadas. Lo que la plantilla del contacto no tiene campo para guardar se queda en la tarjeta del contacto, y el informe lo cuenta. Una foto dada como dirección web no se descarga, y el informe la cuenta como no traída.

Algunas tarjetas se dejan fuera, y el informe enumera cada una con su posición en el archivo y el nombre que llevaba:

- una tarjeta dañada o cortada;
- una tarjeta sin nombre, organización, apodo, dirección de correo electrónico ni teléfono;
- una tarjeta de grupo, que enumera otras tarjetas como miembros.

Cada tarjeta del archivo o se importa o se enumera, de modo que ninguna desaparece en silencio.

## Deshacer una importación

Mientras la importación está escribiendo, seleccione **Detener la importación** y después **Detenerla y deshacerla** para eliminar todo lo que escribió. Su cuenta queda como estaba antes de empezar.

## Pasos siguientes

- @doc(export.vcard) para sacar un contacto como archivo.
- @doc(import.monica-classic) para pasar de Monica Classic.
