---
id: hosting.monitoring
title: Monitorizar su instancia con Sentry
description: Conecte su propia Monica a Sentry para ver sus errores, contar lo que hace y encontrar dónde pasa el tiempo una página lenta.
slug: monitorizacion
section: referencia
last_updated: 2026-12-04
---

# Monitorizar su instancia con Sentry

Esta página es para quien gestiona su propia Monica. Si usa Monica en monicahq.com, aquí no hay nada que configurar.

[Sentry](https://sentry.io) es un servicio de monitorización. Cuando su Monica conoce la dirección de un proyecto de Sentry, le envía tres tipos de información:

- **Errores**, cada uno con lo que lo provocó, para que se entere de un problema antes de que se lo digan las personas que usan su instancia.
- **Mediciones**, recuentos de lo que hace la instancia: cuántas personas iniciaron sesión esta semana, cuántos correos salieron, con qué frecuencia un asistente llamó a una herramienta.
- **Perfiles**, que muestran dónde pasa el tiempo una página lenta o una tarea lenta en segundo plano, función por función.

No necesita nada de esto para gestionar Monica. Úselo cuando quiera saber que su instancia está sana sin leer sus registros, o cuando algo va lento y quiere saber por qué.

## Conecte su instancia

Cree un proyecto en Sentry, de tipo Laravel, y copie la dirección que le da (empieza por `https://` y termina con un número). Después indíquela en la configuración de su instancia:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

A partir de entonces, los errores y las mediciones llegan a Sentry. Deje la dirección vacía y nada sale de su instancia.

## Los ajustes

| Ajuste | Qué hace | Por defecto |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | La dirección de su proyecto de Sentry. No se envía nada mientras esté vacía. | Vacía |
| `SENTRY_ENABLE_METRICS` | Envía las mediciones siguientes. Póngalo en `false` para conservar los errores y detener los recuentos. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | La proporción de solicitudes y tareas que Sentry sigue de principio a fin, de `0` a `1`. | Desactivado |
| `SENTRY_PROFILES_SAMPLE_RATE` | La proporción de esas solicitudes y tareas seguidas que además se perfilan, de `0` a `1`. | Desactivado |

`0.1` significa una de cada diez. `1` significa todas, lo cual es adecuado mientras lo prueba y costoso en una instancia con mucha actividad.

## Qué se mide

Cada medición es un recuento. Sentry muestra cuántas veces ocurrió durante el período que elija y le permite dividir el recuento por sus atributos.

| Medición | Se cuenta cuando | Atributos |
| --- | --- | --- |
| `account.created` | Alguien crea una cuenta | `method`: `password`, `passkey` o `provider` |
| `account.deleted` | Se elimina una cuenta | `requested_by`: `owner` o `administrator` |
| `sign_in` | Una persona inicia sesión o es rechazada | `method`: `password`, `email_link`, `passkey` o `provider`. `outcome`: `accepted` o `refused` |
| `email.sent` | Sale un correo | `type`: el tipo de correo, como `login_failed` o `new_login`, u `other` para un correo que Monica no conserva en el diario de la cuenta |
| `mcp.tool_called` | Un asistente conectado por MCP llama a una herramienta | `tool`: el nombre de la herramienta, o `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` o `error` |
| `data.transferred` | Termina una exportación de cuenta, una importación de cuenta o una exportación de vCard | `kind`: `account_export`, `account_import` o `vcard_export`. `outcome`: `succeeded`, `failed` o `refused` |

Algunos detalles facilitan la lectura de los recuentos:

- Un inicio de sesión con autenticación de dos factores se cuenta una vez, cuando termina el segundo paso.
- Una aplicación o un asistente que usa su clave o su conexión no es un inicio de sesión, así que no se cuenta.
- Exportar un grupo como vCards cuenta uno por cada tarjeta del archivo.
- Algo que se deshizo antes de terminar, a causa de un error, no se cuenta como hecho.

Las solicitudes, las consultas a la base de datos y las tareas no se miden aquí: sus duraciones ya llegan a Sentry cuando fija una proporción de seguimiento.

## Encuentre dónde pasa el tiempo una página lenta

El perfilado necesita dos cosas.

Primero, el seguimiento tiene que estar activado, porque Monica solo perfila una solicitud o una tarea que Sentry ya está siguiendo. Fije ambas proporciones:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Con estos valores, Sentry sigue una solicitud de cada diez y perfila todas las que sigue. Una proporción de perfilado sin una proporción de seguimiento no perfila nada.

Segundo, PHP necesita la extensión Excimer, que registra lo que hace el código mientras se ejecuta. La imagen de Docker de Monica ya la incluye. Si instala Monica en su propio servidor, instálela con `pecl install excimer` y actívela, y después reinicie PHP. Sin ella, todas las páginas siguen funcionando y Sentry simplemente no recibe ningún perfil.

En Sentry, abra una solicitud lenta en **Seguimientos**. Su perfil está adjunto y muestra qué funciones tardaron el tiempo.

:::note
La comprobación de estado en `/up` nunca se sigue ni se perfila, de modo que un servicio de monitorización que la consulte cada minuto no llena su proyecto de Sentry.
:::

## Qué sale de su instancia

Monica nunca envía a Sentry el contenido de una libreta de direcciones. Una medición lleva solo los valores enumerados arriba, todos elegidos de una lista fija: nunca una cuenta, una persona, una bóveda, una dirección de correo ni nada que alguien haya escrito. Monica también mantiene desactivada la recopilación de información personal de Sentry, como las direcciones de las personas que hacen solicitudes.

Un informe de error sí incluye el lugar del código donde ocurrió, y un perfil incluye los nombres de las funciones que se ejecutaron.

## Pasos siguientes

- Consulte las cifras con las que trabaja Monica en @doc(reference.limits).
- Vea qué correos envía su instancia en @doc(reference.emails).
