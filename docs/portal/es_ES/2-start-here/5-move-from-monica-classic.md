---
id: import.monica-classic
title: Pasar de Monica Classic
description: Exporte sus datos de Monica Classic como un archivo JSON, léalo en Monica, elija la bóveda donde irá y compruebe lo que se importó.
slug: pasar-de-monica-classic
section: empezar-aqui
last_updated: 2026-12-11
---

# Pasar de Monica Classic

Pase a esta versión las personas que anotó en Monica Classic, la versión anterior de Monica.

Monica Classic también se llama Monica 4, y ese es el nombre que usan las pantallas de importación. El traslado tiene dos pasos: exporta sus datos de Monica Classic como un único archivo y después importa ese archivo aquí. No se escribe nada en Monica hasta que haya visto lo que contiene el archivo y haya elegido adónde va, así que puede leer el archivo primero y decidir después.

## Antes de empezar

- **Una cuenta de Monica.** Si todavía no tiene una, siga primero @doc(start.create-account).
- **Acceso a su cuenta de Monica Classic.** Necesita iniciar sesión en ella una vez más, para pedir la exportación.
- **Una bóveda para los datos, o espacio para una nueva.** La importación escribe todo en una sola @doc(concepts.model, "bóveda"), ya sea una que ya tiene o una nueva que ella crea. El plan gratuito limita cuántos contactos y bóvedas contiene una cuenta, como detalla @doc(reference.limits). Si el archivo contiene más contactos de los que permite el plan, o una bóveda nueva lo superaría, Monica se niega a empezar y dice qué límite lo impide.

## Exportar sus datos de Monica Classic

Monica Classic ofrece dos exportaciones. Elija **Export to Json**. La exportación SQL está pensada para quienes ejecutan Monica Classic en su propio servidor, y Monica no puede leerla.

::::steps
:::step title="Abra la pantalla de exportación"
Inicie sesión en Monica Classic, abra **Settings** y elija **Export data**.
:::

:::step title="Pida la exportación JSON"
En **Export to Json**, elija **Export to Json**. Monica Classic dice **Your export has been submitted** y la exportación aparece en **Last exports** como **Submitted**.

::screenshot{label="La pantalla Export data de Monica Classic, con los botones Export to SQL y Export to Json, y una exportación JSON en la lista como Submitted en Last exports" src="1-classic.settings.export.webp"}
:::

:::step title="Espere el correo"
Preparar el archivo tarda unos minutos. Monica Classic le envía un correo cuando está listo.

::screenshot{label="El correo de Monica Classic que dice que la exportación de datos está lista para descargar, con un botón Download export" src="2-classic.email--export-ready.webp"}
:::

:::step title="Descargue el archivo"
Elija **Download export** en el correo, o **Download** junto a la exportación en la pantalla **Export data**. Obtendrá un archivo que termina en `.json`. Guárdelo en un lugar donde lo encuentre.
:::
::::

:::warning
El archivo no está cifrado. Contiene todo lo que hay en su cuenta de Monica Classic, así que cualquiera que lo consiga puede leerlo todo. Elimínelo cuando termine la importación.
:::

## Leer el archivo en Monica

Monica lee primero todo el archivo y le dice lo que contiene. Este paso no escribe nada.

::::steps
:::step title="Abra Importar"
En Monica, abra sus ajustes y elija **Importar**.
:::

:::step title="Elija el archivo"
Elija el archivo `.json` que descargó en **El archivo que se importa** y después elija **Leer este archivo**. Monica le pide primero su contraseña o su clave de acceso, porque el archivo contiene una cuenta entera. El archivo puede pesar hasta 512 MB.
:::

:::step title="Compruebe lo que contiene el archivo"
Se abre la pantalla **Importar desde Monica 4**. En **Lo que contiene el archivo**, Monica cuenta cada tipo de elemento del archivo: contactos, recordatorios, notas, actividades, relaciones, etc. Cuando algo no se va a importar, el recuento lo dice a su lado.

::screenshot{label="La pantalla Importar desde Monica 4, que dice que el archivo está leído, con Lo que contiene el archivo y el recuento de contactos, recordatorios, llamadas, actividades, direcciones, notas y otros tipos" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Si Monica no puede leer el archivo, dice por qué y no se escribe nada. El motivo más habitual es un archivo que no es una exportación JSON de Monica Classic, como la exportación SQL. Expórtelo de nuevo como JSON y suba el archivo nuevo.

## Por qué algunas cosas no se importarán

En **Por qué algunas cosas no se importarán**, Monica da el motivo y el número de elementos que abarca cada uno. Los dos que verá con más frecuencia son estos:

- **La misma relación, vista desde el otro lado, se importó una sola vez.** Monica Classic anotaba cada relación dos veces, una desde cada persona. Ross es el padre de Emma, y Emma es la hija de Ross: Monica lo anota una vez y se ve en las dos páginas.
- **No se guarda nada de este tipo en una bóveda.** Algunas cosas pertenecían a la cuenta de Monica Classic y no a las personas que contiene, como sus otros usuarios, su historial de cambios y sus reglas de recordatorios. Monica no tiene un lugar para ellas en una bóveda.

Lea esta lista antes de empezar. Si aparece algo que le importa, aún puede conservar el archivo y decidir más tarde.

## Elegir adónde va

::::steps
:::step title="Elija una bóveda"
En **Adónde va el archivo**, en **Bóveda**, deje **Una bóveda nueva** para poner todo en una bóveda propia y póngale un nombre en **Nombre de la bóveda nueva**. O elija una bóveda que ya tenga para añadirle las personas.

::screenshot{label="El panel Adónde va el archivo, con Una bóveda nueva elegida, el nombre Monica 4 para la bóveda nueva, No soy ninguno de ellos elegido en Cuál de estos contactos es usted, el almacenamiento restante y el botón Empezar la importación" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Diga qué contacto es usted"
En **Cuál de estos contactos es usted**, elija el contacto que le representa en Monica Classic, si hay alguno. Ese contacto se une a usted en la bóveda y no se sobrescribe nada de lo que ya anotó sobre usted. De lo contrario, elija **No soy ninguno de ellos**.
:::

:::step title="Empiece la importación"
Elija **Empezar la importación**. Monica muestra su progreso y escribe el archivo en la bóveda. Puede salir de la pantalla: Monica le envía un correo cuando termina.
:::
::::

Cuando su plan permite otra bóveda, una nueva es la opción más segura la primera vez. Todo lo de Monica Classic se queda junto y, si el resultado no es el que quería, puede eliminar esa bóveda sin tocar nada más, como explica @doc(vaults.delete).

Si no quiere continuar, elija **Descartar esta importación** al final de la pantalla. El archivo subido se elimina y no se escribió nada en ninguna bóveda. Un archivo que ni inicia ni descarta se descarta pasados siete días.

:::note
Si importa el mismo archivo dos veces, Monica le avisa de que ya se importó antes. Importarlo otra vez añade una segunda copia de todo lo que contiene.
:::

## Comprobar lo que se importó

Cuando termina la importación, la pantalla dice **La importación ha terminado** y muestra **Lo que se importó**, tipo por tipo, con lo que se importó y lo que se dejó fuera.

::screenshot{label="La pantalla Importar desde Monica 4 terminada, con la tabla Lo que se importó que indica para cada tipo cuántos se importaron y cuántos se dejaron fuera" src="5-settings.accountImports.show--finished.webp"}

En **Lo que se excluyó, y por qué**, Monica enumera las cosas que no se importaron, cada una con su motivo. Por ejemplo, un recordatorio de una fecha única que ya pasó se deja fuera, y también las fotos y los documentos cuando esta Monica no conserva archivos.

Elija **Abrir la bóveda** para ver a sus personas. Puede volver a encontrar la importación en cualquier momento en **Importaciones anteriores**, en la pantalla **Importar**.

Si detiene una importación mientras se ejecuta, con **Detener la importación**, Monica elimina todo lo que había escrito hasta entonces y su cuenta queda como estaba antes de empezar.

## Qué hacer después

- Revise a sus personas en la bóveda, como muestra @doc(contacts.list).
- Si la misma persona ya estaba en Monica, @doc(duplicates.review) la encuentra por usted.
- Lea @doc(concepts.model) para ver cómo están organizadas las personas que trajo.
