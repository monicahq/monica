---
id: concepts.privacy
title: Qué guarda Monica y quién puede verlo
description: Vea qué almacena Monica sobre usted y sus contactos, qué pueden y qué no pueden ver los administradores, y qué sale de su cuenta.
slug: privacidad
section: su-cuenta-y-su-seguridad
last_updated: 2026-11-27
---

# Qué guarda Monica y quién puede verlo

Qué se almacena sobre usted y sobre las personas que registra, y quién puede acceder a ello.

## Su cuenta es solo suya

Una cuenta pertenece a una sola persona. Nadie más inicia sesión en ella y nadie se une a sus bóvedas. Las personas sobre las que escribe nunca son informadas y no tienen acceso a lo que escribió. @doc(concepts.model) explica la idea.

## Qué ve el administrador de su Monica

Cada instancia de Monica, monicahq.com incluida, tiene administradores que se ocupan de ella: sus cuentas, su almacenamiento y sus ajustes. Sus pantallas muestran lo que es una cuenta, nunca lo que hay dentro de sus bóvedas:

- **Ven:** su nombre y su dirección de correo, cuándo se creó la cuenta y cuándo se inició sesión por última vez, cómo inicia sesión y si la autenticación de dos factores está activada, cuántas bóvedas y contactos tiene y cuánto almacenamiento usa.
- **Nunca ven a través de sus pantallas:** sus contactos, lo que escribió sobre ellos, sus recordatorios o sus archivos.

Un asistente conectado a su cuenta también puede enviar a los administradores un informe sobre una herramienta que no funcionó. Se le pide que omita los detalles de sus bóvedas, pero lo que escribe depende del asistente. Consulte @doc(security.assistants).

Lo que un administrador hace en una cuenta, como desactivarla, queda registrado con su nombre. Un administrador también puede eliminar una cuenta y todo lo que contiene, normalmente porque su titular se lo pidió a soporte. El registro de ello conserva el número de la cuenta y nada más sobre usted.

## Qué sale de su cuenta, y solo cuando lo decide

- **Un enlace para compartir** muestra un contacto, con lo que eligió, a quien lo tenga. @doc(sharing.what-a-link-shows) enumera exactamente qué.
- **Un archivo vCard** contiene un contacto, incluidos los campos marcados como sensibles. Consulte @doc(export.vcard).
- **Una clave de API o un asistente conectado** actúa en su nombre, con su acceso. Consulte @doc(integrations.overview).

## Campos marcados como sensibles

Un campo marcado como sensible en una plantilla está oculto en pantalla hasta que lo revela. Se deja fuera de los enlaces para compartir salvo que lo incluya, fuera de la libreta de direcciones de su teléfono salvo que la clave lo permita y fuera de las columnas de la lista de personas. No es un candado: cualquiera que haya iniciado sesión en su cuenta puede revelarlo.

## Cómo se guardan los secretos

- **Su contraseña** se almacena cifrada de forma irreversible, así que no se puede leer, ni siquiera un administrador.
- **Su vinculación de dos factores y sus códigos de recuperación** se almacenan cifrados.
- **Los enlaces de inicio de sesión, los enlaces para compartir y las claves de API** se almacenan cifrados de forma irreversible. Por eso Monica muestra cada clave y cada enlace para compartir una sola vez.

## Qué registra Monica sobre usted

Sus @doc(account.logs, "registros") guardan cada acción en su cuenta, con su hora y su dirección de internet, y una copia de cada correo que se le envía, sin sus enlaces. Puede leerlos en cualquier momento. Se eliminan con su cuenta.

## Quién es responsable

En monicahq.com, nosotros gestionamos el servicio, y se aplican nuestros [términos](https://monicahq.com/terms) y nuestra [política de privacidad](https://monicahq.com/privacy). En una instancia que alguien gestiona en su propio servidor, esa persona guarda sus datos y decide cómo se conservan y se copian.
