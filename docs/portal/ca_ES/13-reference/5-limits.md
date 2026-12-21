---
id: reference.limits
title: Límits i valors predeterminats
description: Consulta tots els números amb què treballa Monica, com la longitud de la contrasenya, la durada dels enllaços i l’emmagatzematge, i qui pot canviar cadascun.
slug: limits-i-valors-predeterminats
section: referencia
last_updated: 2026-12-20
---

# Límits i valors predeterminats

Tots els números amb què treballa Monica. **Qui ho pot canviar** diu si és el mateix a tot arreu, o ho fixa qui gestiona el teu Monica, ja sigui a la pantalla de configuració de l’administrador o a la configuració de la instància. Quan una pantalla o un correu indica un número, aquest és el que s’aplica a tu.

## Inici de sessió

| Què | Valor predeterminat | Qui ho pot canviar |
| --- | --- | --- |
| Contrasenya | Almenys 12 caràcters, amb majúscules i minúscules, un número i un símbol, i que no sigui una contrasenya coneguda per una filtració de dades. Almenys 8 caràcters en una instància que no funciona en producció | Fix |
| Recorda’m | 400 dies | Administrador |
| Enllaç d’inici de sessió | Funciona una vegada, durant 5 minuts | Administrador, que també pot desactivar els enllaços |
| Enllaç per triar una contrasenya nova | Funciona durant 60 minuts, un enllaç nou per minut | Fix |
| Enllaç per confirmar la teva adreça de correu | Funciona durant 60 minuts | Fix |
| Contrasenyes incorrectes abans d’una pausa | 5 per a la mateixa adreça des del mateix lloc | Fix |
| Sol·licituds d’un enllaç, d’una contrasenya nova, d’una confirmació o d’un codi de verificació en dos passos | 6 per minut | Fix |
| Codis de recuperació | 8 codis de 10 caràcters, cadascun una vegada | Fix |
| Confirmar que ets tu, abans d’un canvi sensible | Dura 3 hores | Configuració de la instància |

## El pla gratuït a monicahq.com

| Què | Valor predeterminat | Qui ho pot canviar |
| --- | --- | --- |
| Caixes fortes | 1 | Administrador |
| Contactes, entre totes les caixes fortes | 30, sense comptar els contactes parcials ni el contacte que et representa | Administrador |
| Emmagatzematge | 100 MB | Administrador |
| Emmagatzematge amb accés complet | 10 GB | Administrador |

Una instància que algú executa al seu propi servidor no té cap d’aquests límits.

## Fitxers i fotos

| Què | Valor predeterminat | Qui ho pot canviar |
| --- | --- | --- |
| Un fitxer | Fins a 10 MB | Administrador |
| Una foto d’una persona, o la teva | JPEG, PNG o WebP, fins a 5 MB | Fix |
| Una foto afegida a un camp d’imatge | Es conserva tal com s’ha pujat. Es pot reduir a una mida fixada i desar com a WebP | Configuració de la instància |
| Un fitxer separat del seu registre | Es conserva 30 dies abans d’eliminar-lo | Administrador |

## Recordatoris i notificacions

| Què | Valor predeterminat | Qui ho pot canviar |
| --- | --- | --- |
| Dates planificades per endavant | 90 dies | Administrador |
| Comprovació del que ha de venir | Cada 5 minuts | Fix |
| Intents d’entregar una notificació | 3 | Administrador |
| Errors abans que un canal es desactivi | 5 de seguits | Administrador |
| Codi per demostrar un número de telèfon | 6 dígits, dura 10 minuts, 5 intents, 3 enviaments | Configuració de la instància |
| Notificacions conservades a l’aplicació | 12 mesos | Administrador |
| L’interval d’un recordatori que es repeteix | Fins a 99 setmanes, mesos o anys | Fix |

## Compartició

| Què | Valor predeterminat | Qui ho pot canviar |
| --- | --- | --- |
| Quan un enllaç de compartició deixa de funcionar | D’aquí a 7 dies, a 30 dies, a 3 mesos, o mai | Fix |
| Visites d’un enllaç de compartició | Es conserven per sempre | Configuració de la instància |

## Scripts, mòbils i assistents

| Què | Valor predeterminat | Qui ho pot canviar |
| --- | --- | --- |
| Sol·licituds de l’API i de sincronització del mòbil | 60 per minut per persona, compartides | Fix |
| Sol·licituds de l’assistent d’IA | 60 per minut per a cada clau API o assistent connectat a monicahq.com, cap en una instància gestionada per algú altre | Configuració de la instància |
| Elements per pàgina a l’API | 25, i com a màxim 100 | Administrador |
| Claus API | Mai no caduquen | Fix |

## Llengües

Monica està disponible en 33 llengües. Consulta @doc(account.preferences).
