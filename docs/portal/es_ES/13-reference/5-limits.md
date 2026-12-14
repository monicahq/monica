---
id: reference.limits
title: Límites y valores por defecto
description: Consulte cada cifra con la que trabaja Monica, como la longitud de la contraseña, la duración de los enlaces y el almacenamiento, y quién puede cambiar cada una.
slug: limites
section: referencia
last_updated: 2026-12-05
---

# Límites y valores por defecto

Cada cifra con la que trabaja Monica. **Quién puede cambiarlo** indica si es igual en todas partes o si lo fija quien gestiona su Monica, bien en la pantalla de configuración del administrador, bien en la configuración de la instancia. Cuando una pantalla o un correo indican una cifra, esa cifra es la que se aplica a usted.

## Iniciar sesión

| Qué | Por defecto | Quién puede cambiarlo |
| --- | --- | --- |
| Longitud de la contraseña | Al menos 8 caracteres | Fijo |
| Recordarme | 30 días | Administrador |
| Enlace de inicio de sesión | Funciona una vez, durante 5 minutos | Administrador, que también puede desactivar los enlaces |
| Enlace para elegir una contraseña nueva | Funciona durante 60 minutos, un enlace nuevo por minuto | Fijo |
| Enlace para confirmar su dirección de correo | Funciona durante 60 minutos | Fijo |
| Contraseñas incorrectas antes de una pausa | 5 para la misma dirección desde el mismo lugar | Fijo |
| Solicitudes de un enlace, de una contraseña nueva, de una confirmación o de un código de dos factores | 6 por minuto | Fijo |
| Códigos de recuperación | 8 códigos de 10 caracteres, cada uno una vez | Fijo |
| Confirmar que es usted, antes de un cambio sensible | Dura 3 horas | Configuración de la instancia |

## El plan gratuito en monicahq.com

| Qué | Por defecto | Quién puede cambiarlo |
| --- | --- | --- |
| Bóvedas | 1 | Administrador |
| Contactos, en todas las bóvedas | 30, sin contar los contactos parciales ni el contacto que le representa a usted | Administrador |
| Almacenamiento | 100 MB | Administrador |
| Almacenamiento con acceso completo | 10 GB | Administrador |

Una instancia que alguien gestiona en su propio servidor no tiene ninguno de estos límites.

## Archivos y fotos

| Qué | Por defecto | Quién puede cambiarlo |
| --- | --- | --- |
| Un archivo | Hasta 10 MB | Administrador |
| La foto de una persona, o la suya | JPEG, PNG o WebP, hasta 5 MB | Fijo |
| Una foto añadida a un campo de imagen | Se conserva tal como se subió. Un administrador puede hacer que se reduzca a un tamaño fijo y se guarde como WebP | Administrador |
| Un archivo desvinculado de su registro | Se conserva 30 días antes de eliminarse | Administrador |

## Recordatorios y notificaciones

| Qué | Por defecto | Quién puede cambiarlo |
| --- | --- | --- |
| Fechas planificadas con antelación | 90 días | Administrador |
| Comprobación de lo que vence | Cada 5 minutos | Fijo |
| Intentos de entregar una notificación | 3 | Administrador |
| Fallos antes de desactivar un canal | 5 seguidos | Administrador |
| Código para demostrar un número de teléfono | 6 dígitos, dura 10 minutos, 5 intentos, 3 envíos | Configuración de la instancia |
| Notificaciones conservadas en la aplicación | 12 meses | Administrador |
| El intervalo de un recordatorio repetido | Hasta 99 semanas, meses o años | Fijo |

## Compartir

| Qué | Por defecto | Quién puede cambiarlo |
| --- | --- | --- |
| Cuándo deja de funcionar un enlace para compartir | En 7 días, en 30 días, en 3 meses o nunca | Fijo |
| Visitas de un enlace para compartir | Se conservan para siempre | Administrador |

## Scripts, teléfonos y asistentes

| Qué | Por defecto | Quién puede cambiarlo |
| --- | --- | --- |
| Solicitudes de la API y de sincronización del teléfono | 60 por minuto por persona, compartidas | Fijo |
| Solicitudes del asistente de IA | 60 por minuto por persona en monicahq.com, ninguna en una instancia gestionada por otra persona | Fijo |
| Elementos por página en la API | 25, y como máximo 100 | Administrador |
| Claves de API | Nunca caducan | Fijo |

## Idiomas

Monica está disponible en 31 idiomas. Consulte @doc(account.preferences).
