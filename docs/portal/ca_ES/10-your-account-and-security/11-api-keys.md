---
id: security.api-keys
title: Crea una clau API
description: Crea una clau que permet que un script, un assistent d’IA o la llibreta d’adreces del mòbil actuïn en nom teu, i descobreix per què Monica només la mostra una vegada.
slug: crea-una-clau-api
section: el-teu-compte-i-la-seguretat
last_updated: 2026-11-20
---

# Crea una clau API

Una clau API permet que un script, un assistent d’IA o l’aplicació de contactes del mòbil actuïn en nom teu, exactament amb l’accés que tens tu. @doc(integrations.overview) explica quina necessites.

## Crea una clau

::::steps
:::step title="Obre la configuració de seguretat"
Obre la configuració, tria **Seguretat i accés**, obre **Claus API** sota **Què actua en nom teu** i tria **Crea la clau**.

::screenshot{label="La secció Claus API de la configuració de seguretat, amb un botó Crea la clau i cap clau encara" src="1-settings.security.index.webp"}
:::

:::step title="Posa-li nom"
A **Nom**, escriu alguna cosa que reconeguis d’aquí a un any, com `Llibreta d’adreces del mòbil` o el nom de l’script.
:::

:::step title="Digues què la farà servir"
A **Què farà servir aquesta clau**, tria **Script personal** o **Assistent d’IA**. Això només serveix per distingir les claus a la llista i als registres. No canvia res del que la clau pot assolir.
:::

:::step title="Decideix què fer amb els camps sensibles"
Deixa **Permet que aquesta clau llegeixi els valors dels camps marcats com a sensibles** desactivat tret que un dispositiu els necessiti. Una llibreta d’adreces d’un mòbil la poden llegir les altres aplicacions que hi ha.
:::

:::step title="Crea-la"
Tria **Crea la clau**. Monica et demana primer que confirmis que ets tu.
:::
::::

:::warning
Copia la clau ara, amb **Copia al porta-retalls**. Aquesta és l’única vegada que Monica la pot mostrar: només en conserva una versió codificada. Si la perds, revoca-la i crea’n una altra.
:::

Una clau mai no caduca per si sola. La llista mostra quan es va crear cada clau i quan es va fer servir per darrer cop.

## Fes-la servir al mòbil

Obre **Aplicacions de contactes i de calendari**, després de **Claus API**, per veure l’adreça. A l’aplicació de contactes del mòbil o de l’ordinador, fes servir aquesta adreça, la teva adreça de correu i una clau API com a contrasenya. La contrasenya del teu compte no hi funciona. [CardDAV i CalDAV](/docs/carddav) expliquen cada dispositiu pas a pas.

Per als scripts, la [referència de l’API](/docs/api) explica com enviar la clau.

## Revoca una clau

Tria **Revoca** a la clau i després confirma-ho. Tot el que encara la faci servir deixa de funcionar a l’instant, i la clau no es pot recuperar.
