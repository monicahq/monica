---
id: troubleshoot.limit-reached
title: He alcanzado un límite
description: Encuentre el límite que nombra Monica cuando se niega a añadir una bóveda, un contacto o un archivo, y vea qué puede hacer.
slug: he-alcanzado-un-limite
section: resolucion-de-problemas
last_updated: 2026-09-29
---

# He alcanzado un límite

Monica se niega a añadir algo y nombra un límite. La mayoría de los límites pertenecen al plan gratuito de monicahq.com. Una instancia que alguien ejecuta en su propio servidor no tiene ninguno, salvo el tamaño de un archivo y el ritmo de las peticiones. @doc(reference.limits) enumera todas las cifras.

No se elimina nada de lo que ya hay en su cuenta cuando alcanza un límite. Monica solo rechaza la siguiente adición.

## El plan gratuito admite 1 bóveda

Intentó crear una segunda bóveda. El plan gratuito de monicahq.com admite una. Obtenga acceso completo desde **Facturación** en sus ajustes, o mantenga a todos en la bóveda que tiene. @doc(vaults.introduction) explica cuándo ayuda una segunda bóveda.

## El plan gratuito admite 30 contactos entre todas las bóvedas

Intentó añadir un contacto más allá del plan gratuito. Los contactos parciales y el contacto que le representa a usted no cuentan. Puede:

- obtener acceso completo desde **Facturación** en sus ajustes;
- añadir a alguien como @doc(contacts.add, "contacto parcial") en su lugar, cuando basta con un nombre;
- fusionar a las personas registradas dos veces, como muestra @doc(duplicates.merge).

## Este archivo haría que la cuenta superara el almacenamiento permitido.

Las fotos y los archivos cuentan para el almacenamiento de su cuenta: 100 MB en el plan gratuito, y más con acceso completo. Elimine las fotos o los archivos que ya no necesite, u obtenga acceso completo.

## Un archivo es demasiado grande

Un solo archivo puede tener hasta 10 MB por defecto, y la foto de una persona hasta 5 MB. Reduzca el tamaño del archivo antes de subirlo.

## Demasiadas peticiones

Un script, un teléfono o un asistente envió en su nombre más de 60 peticiones en un minuto. La API y la sincronización del teléfono comparten este margen. Espere un minuto y luego reduzca el ritmo del script. La [referencia de la API](/docs/api) explica cómo espaciar las peticiones.

## Cuando las cifras son distintas

Quien administra su Monica puede fijar otros límites. Cuando lo hace, el mensaje que ve indica la cifra que se aplica a usted.
