---
id: customise.possession-types
title: Descriu les coses que tens
description: Prepara els tipus de coses que tens i els detalls que porta cada tipus, compartits per totes les caixes fortes del teu compte.
slug: descriu-les-coses-que-tens
section: plantilles-i-personalitzacio
last_updated: 2026-12-20
---

# Descriu les coses que tens

Un tipus de bé és una mena de cosa que tens, com ara **Llibres**, **Cotxes** o **Instruments musicals**. Diu quins detalls porta una cosa d’aquella mena: un autor, un número de matrícula, una afinació. Els tipus pertanyen al teu compte, així que totes les caixes fortes veuen els mateixos.

Obre la configuració i, a **Béns**, tria **Tipus de bé**.

## Els tipus amb què comences

El teu compte ve amb 25 tipus ja escrits, cadascun amb camps que li escauen i una icona de la seva mena: **Llibres**, **Còmics**, **Discos de vinil**, **Monedes**, **Vi**, **Cotxes**, **Bicicletes**, **Electrodomèstics**, **Electrònica i informàtica**, **Mobles**, **Joies**, **Instruments musicals**, **Habitatges** i més. **Altre** no té cap camp, per al que no encaixa enlloc més.

Estan escrits en l’idioma que vas triar en registrar-te. Són teus com qualsevol tipus que creïs: canvia’ls el nom, canvia’n els camps o esborra els que no necessitis. Un tipus que esborres no torna.

Un tipus descriu una mena de cosa. On es guarden les coses és la llista a part d’@doc(customise.locations, "ubicacions"), i les coses mateixes són els teus @doc(customise.possessions, "béns").

## Afegeix un tipus

::::steps
:::step title="Crea’l"
Tria **Nou tipus**. S’obre un tipus anomenat **Tipus sense nom**.
:::

:::step title="Posa-li nom"
A **Nom**, escriu `Material d’oficina`, i després surt del camp. Escull un color a **Color** i una icona a **Icona**. Un tipus sense icona mostra una pàgina en blanc.
:::

:::step title="Afegeix-ne els camps"
Tria **Afegeix un camp**. Apareix un camp de text; posa-li `Número de sèrie`. Torna a triar **Afegeix un camp** per a `Estat`, canvia’n el **Tipus** a **Opció d’una llista**, i afegeix-hi les opcions `Nou`, `Usat` i `Espatllat`.

::screenshot{label="El tipus de bé Electrònica i informàtica, amb el seu nom, color i icona, i els seus grups de camps amb els camps i els seus tipus" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Cada canvi es desa tan bon punt surts d’un camp. No hi ha cap botó per prémer.

## Agrupa camps

Quan un tipus té molts camps, reuneix-los sota un nom. Tria **Afegeix un grup**, posa-li `Compra` i fes servir el botó amb el signe més del grup per afegir-hi `Preu` i `Botiga`.

Mou un grup o un camp amb els seus botons de pujar i baixar. Un camp es mou entre els camps del seu propi grup, o entre els camps solts.

Treure un grup en conserva els camps. Passen a ser camps solts, després dels que ja hi eren.

## Tipus de camp

| Tipus | Conté |
| --- | --- |
| Text | Unes quantes paraules, com un número de sèrie |
| Número | Una quantitat, com una potència |
| Any | Un any, com una anyada |
| Data | Un dia, com el final d’una garantia |
| Sí o no | Una de dues respostes |
| Opció d’una llista | Una de les opcions que has escrit |
| Valoració d’un a cinc | Una puntuació |

## Comparteix o desa una còpia d’un tipus

Tria **Exporta com a JSON** en un tipus per veure’n el fitxer. Copia’l o baixa’l. El fitxer conté el nom, el color, la icona, els grups i els camps, i res del que hagis escrit sobre una cosa que tens.

Per importar un fitxer, tria **Importa JSON** a la llista de tipus, enganxa el fitxer i tria **Comprova aquest fitxer**. Monica enumera cada problema que troba abans de crear res. Un fitxer que es pot importar arriba com a tipus nou, i els tipus que ja tens es queden com són.

## Esborra un tipus

Al final d’un tipus, tria **Esborra aquest tipus**. Se’n van els seus grups i camps, i també cada bé d’aquell tipus, amb els detalls que tenia. Això no es pot desfer.
