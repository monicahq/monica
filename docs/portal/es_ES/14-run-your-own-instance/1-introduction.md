---
id: hosting.introduction
title: Ejecutar su propia instancia
description: Descubra de qué se compone una instancia de Monica, qué cambia cuando ejecuta la suya y qué página leer para cada tarea.
slug: ejecutar-su-propia-instancia
section: ejecutar-su-propia-instancia
last_updated: 2026-12-06
---

# Ejecutar su propia instancia

Monica es de código abierto y puede ejecutar una copia en su propio servidor. Esa copia se llama instancia. Estas páginas son para la persona que ejecuta una.

*Para operadores de una instancia autoalojada.*

## El mismo producto, sin los límites

Una instancia que ejecuta es la misma Monica que monicahq.com. Ninguna función se reserva a la versión alojada, y toda esta guía se aplica a las personas que usan su instancia.

Lo que cambia son los límites. Una vez que una instancia se declara autoalojada, una cuenta en ella no tiene límite de bóvedas, contactos ni almacenamiento, no se ofrece nada a la venta y los asistentes de IA no se ralentizan. @doc(reference.limits) enumera todas las cifras e indica cuáles puede cambiar.

:::note
Una instancia no es autoalojada hasta que lo dice, asignando el valor `true` a `MONICA_SELF_HOSTED`. Sin eso, los límites del plan gratuito de monicahq.com se aplican a todas las cuentas. Consulte @doc(hosting.configuration).
:::

## Dos roles

Estas páginas se dirigen a dos personas, que a menudo son la misma.

- **El operador** ejecuta el servidor: instala Monica, configura su entorno, la mantiene en funcionamiento y con copias de seguridad.
- **El administrador** tiene una cuenta en la instancia y posee acceso de administrador. Trabaja en el espacio de administración, dentro de Monica, y nunca necesita una terminal.

Cada página indica bajo su primer párrafo a cuál de los dos está dirigida.

## De qué se compone una instancia

- **La aplicación web.** Monica en sí, escrita en PHP, que responde en el navegador, a la API y a los teléfonos que se sincronizan con ella.
- **Una base de datos.** SQLite, MySQL, MariaDB o PostgreSQL. Contiene todo lo que las personas registran.
- **Un procesador de tareas en cola.** Un proceso que hace trabajo en segundo plano, como enviar un correo, para que nadie lo espere en pantalla.
- **Un planificador.** Un proceso que inicia tareas a horas fijas. Entrega cada cinco minutos las notificaciones pendientes y hace limpieza cada noche.
- **Correo saliente.** Monica envía por correo enlaces de inicio de sesión, avisos de seguridad y recordatorios. Hasta que configure un servicio de correo, escribe cada correo en su registro y no envía nada.
- **Almacenamiento de archivos.** Los archivos y las fotos que las personas adjuntan, en el disco del servidor por defecto, o en un bucket compatible con S3.
- **Un motor de búsqueda.** Opcional. Sin él, Monica busca en su propia base de datos.

## La licencia

Monica se publica bajo la Licencia Pública General de Affero de GNU, versión 3 o posterior (`AGPL-3.0-or-later`). Puede ejecutarla, estudiarla y modificarla. Si permite que otras personas usen una versión que modificó, la licencia le pide que les ofrezca el código fuente de sus cambios. El texto completo está en el archivo `LICENSE.md` del repositorio.

## Configurar su instancia

1. @doc(hosting.configuration). Todos los ajustes que da a Monica a través de su entorno.
2. @doc(hosting.install). Instale una instancia con Docker Compose o desde las fuentes.

## Administrar su instancia

3. @doc(admin.first-administrator). Nadie es administrador hasta que nombra a uno.
4. @doc(admin.overview). Qué puede hacer un administrador y qué no puede hacer nunca.
5. @doc(admin.configuration). Cambie un ajuste sin tocar el servidor.
6. @doc(admin.accounts). Almacenamiento, acceso, desactivación y eliminación.
7. @doc(admin.moderation). Revise lo que las personas envían al mercado.
8. @doc(admin.flags). Decida quién ve una función que todavía se está construyendo.
9. @doc(admin.other-areas). Solicitudes de soporte, informes de agentes, comentarios sobre el registro de cambios y facturación.

:::note
Esta sección todavía se está escribiendo. Aún no cubre el correo, el almacenamiento de archivos, las opciones de inicio de sesión, la búsqueda, las copias de seguridad, las actualizaciones ni la supervisión.
:::
