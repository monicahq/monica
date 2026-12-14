---
id: export.vcard
title: Exporta un contacte com a vCard
description: Descarrega un contacte com a fitxer .vcf que qualsevol llibreta d’adreces pot importar, per lliurar-lo una sola vegada.
slug: exporta-un-contacte-com-a-vcard
section: comparticio-exportacio-i-sincronitzacio
last_updated: 2026-11-20
---

# Exporta un contacte com a vCard

Una vCard és un fitxer petit, que acaba en `.vcf`, que qualsevol llibreta d’adreces pot llegir: l’aplicació de contactes d’un telèfon, un programa de correu o una altra còpia de Monica. Exporta’n una quan vulguis lliurar un contacte una sola vegada, o conservar una còpia d’algú abans d’esborrar-lo.

## Exportar un contacte

::::steps
:::step title="Obre el contacte"
Obre la pàgina de la persona que vols exportar, com Joey Tribbiani.
:::

:::step title="Exporta"
Obre el menú al costat d’**Edita el contacte** i tria **Exporta com a vCard**. El navegador descarrega un fitxer amb el nom del contacte, com `joey-tribbiani.vcf`.

::screenshot{label="La part superior de la pàgina de Joey Tribbiani, amb el botó Edita el contacte i el botó de menú al costat" src="1-contacts.show.webp"}
:::

:::step title="Obre’l en un altre lloc"
Obre el fitxer al dispositiu o al programa que ha de rebre el contacte. La majoria de llibretes d’adreces l’importen de seguida.
:::
::::

## Què conté el fitxer

El fitxer conté el que entén una llibreta d’adreces: el nom, el sobrenom, l’aniversari, les adreces de correu electrònic, els números de telèfon, les adreces postals, el lloc web i la foto. Tota la resta que has escrit a Monica, com les notes, les relacions i les activitats, es queda a Monica.

:::warning
El fitxer inclou els camps que has marcat com a sensibles. Qualsevol persona que el rebi els pot llegir. Per compartir només algunes dades, fes servir en canvi @doc(sharing.create-link, "un enllaç per compartir").
:::

## Què no està disponible

- **Un contacte cada vegada.** Encara no hi ha cap manera d’exportar una caixa forta sencera ni tot el compte des del web.

Per importar un fitxer de contactes, segueix @doc(import.vcard). Per importar contactes des d’un telèfon, o mantenir un telèfon i una caixa forta sincronitzats tot el temps, configura [CardDAV i CalDAV](/docs/carddav). Funciona en tots dos sentits.

## Passos següents

- @doc(integrations.overview, "Connecta Monica amb altres eines") per a una sincronització contínua.
