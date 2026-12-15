---
id: reference.field-types
title: Tipus de camp
description: Consulta cada mena de camp que pot tenir una plantilla, del text curt als correus i als números de telèfon, i què emmagatzema cadascun.
slug: tipus-de-camp
section: referencia
last_updated: 2026-12-05
---

# Tipus de camp

Totes les menes de camp que pots afegir a una plantilla, amb el nom que mostra el constructor. @doc(templates.change) explica com afegir-ne un.

## Camps que contenen una resposta

| Tipus | Què conté | Notes |
| --- | --- | --- |
| **Text curt** | Una línia de text, fins a una longitud que defineixes | |
| **Text llarg** | Diverses línies, per a tot el que necessita un paràgraf | |
| **Número** | Un número, amb el seu mínim, màxim i decimals | |
| **Durada** | Un període de temps, escrit en minuts i mostrat en setmanes, dies, hores i minuts | D’un minut a un any. Una cosa que torna, com una visita cada tres mesos, és un recordatori |
| **Sí o no** | Una sola casella de verificació | |
| **URL** | Una adreça web | Es comprova abans de desar-la |
| **Correu** | Una adreça de correu, i per a què serveix, com ara **Casa** o **Feina** | Es comprova abans de desar-la. Pot identificar algú, per detectar duplicats |
| **Telèfon** | Un número de telèfon, desat tal com s’escriu, i per a què serveix | Pot identificar algú, per detectar duplicats |
| **Adreça** | Carrer, ciutat, codi postal i país en un sol bloc, i per a què serveix | |
| **Llista desplegable** | Una opció d’una llista de valors, en un menú tancat | Necessita una llista de valors |
| **Botons d’opció** | Una opció d’una llista de valors, totes visibles alhora | Necessita una llista de valors. El millor és amb menys de cinc opcions |
| **Opció múltiple** | Diverses opcions de la mateixa llista de valors | Necessita una llista de valors |
| **Data** | Un dia precís | Pot activar un recordatori |
| **Data recurrent** | Un dia que torna cada any, com un aniversari | L’any pot ser desconegut. Pot activar un recordatori |
| **Relació de registre** | Un enllaç a un altre registre, com la persona que cuida un animal de companyia | Tries a quina mena de registre pot apuntar |
| **Fitxer** | Qualsevol pujada, limitada als tipus de fitxer que acceptes | Compta per a l’emmagatzematge |
| **Imatge** | Una pujada que es mostra com a imatge al registre. Es conserva tal com s’ha pujat, tret que qui gestiona el teu Monica hagi definit una mida: una foto JPEG, PNG o WebP més gran que aquesta es redueix llavors fins a aquesta mida i es desa com a WebP, sense les dades EXIF | Compta per a l’emmagatzematge |
| **Foto de perfil** | L’única foto que es mostra a la part superior del registre | Compta per a l’emmagatzematge |

## Camps que agrupen o ordenen

| Tipus | Què fa |
| --- | --- |
| **Grup repetible** | Un grup de camps que s’omple una vegada i una altra, com diversos correus o diverses persones que en tenen cura. Un grup repetible no pot ser dins d’un altre grup repetible |
| **Encapçalament** | Un títol dins d’una secció |
| **Separador** | Una línia entre dos grups de camps |
| **Text d’ajuda** | Una nota per a qui omple la secció |

## Opcions que tots els camps tenen

- **Obligatori**: la secció no es pot desar sense aquest camp.
- **Sensible**: amagat a la pantalla fins que es revela, i deixat fora dels enllaços de compartició tret que s’hi inclogui. Consulta @doc(concepts.privacy).
- **Destacat**: es mostra a la capçalera del registre, a més de a la seva secció.
- **Text d’ajuda** i **Text de mostra**: orientació que es mostra a qui l’omple.

El tipus d’un camp es fixa un cop afegit. Per canviar-lo, treu el camp i afegeix-ne un altre.

## Encara no disponibles

El constructor també llista tipus marcats com a **Més tard**, que encara no es poden triar: **Etiquetes lliures**, **Relació qualificada**, **Diners**, **Nom complet**, **Puntuació**, **Text enriquit**, **Color**, **Ubicació geogràfica** i **Valor calculat**.
