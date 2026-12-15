---
id: security.passkeys
title: Afegeix i treu claus d’accés
description: Afegeix una clau d’accés al teu compte, dona-li un nom que reconeguis i treu-la quan ja no facis servir aquell dispositiu.
slug: afegeix-i-treu-claus-d-acces
section: el-teu-compte-i-la-seguretat
last_updated: 2026-11-01
---

# Afegeix i treu claus d’accés

Una clau d’accés es guarda al mòbil, a l’ordinador o en una clau de seguretat, i es desbloqueja amb l’empremta digital, la cara o el PIN del dispositiu. No hi ha res per escriure, així que no es pot piratejar amb suplantació. Quan n’afegeixes una, pots @doc(signin.passkey, "iniciar-hi la sessió").

Les claus d’accés necessiten una connexió segura, una adreça que comença per `https`. Sense una, la línia **Claus d’accés** de la configuració de seguretat diu **No disponible**, i un cop oberta explica per què i no ofereix res més.

## Afegeix una clau d’accés

::::steps
:::step title="Obre la configuració de seguretat"
Obre la configuració i tria **Seguretat i accés**.
:::

:::step title="Afegeix-la"
Obre **Claus d’accés**, sota **Accés**, i tria **Afegeix una clau d’accés**. Monica et demana primer que confirmis que ets tu.
:::

:::step title="Confirma al dispositiu"
El navegador o el dispositiu et demana que creïs la clau d’accés, amb l’empremta digital, la cara o el bloqueig.
:::
::::

La clau d’accés apareix a la llista amb el nom del dispositiu on viu, i quan es va afegir i es va fer servir per darrer cop. Monica t’envia un correu amb l’assumpte **S’ha afegit una clau d’accés al teu compte de Monica**.

Si tanques la sol·licitud del dispositiu, Monica diu **No s’ha afegit cap clau d’accés. S’ha descartat la sol·licitud.** Si aquest dispositiu ja en té una, diu **Aquest dispositiu ja té una clau d’accés aquí.**

## Canvia el nom d’una clau d’accés

Tria **Canvia el nom** a la clau d’accés, escriu un nom que reconeguis, com `Portàtil de la feina`, i tria **Desar**.

## Treu una clau d’accés

Tria **Treu** a la clau d’accés i després **Treu** una altra vegada per confirmar-ho. Aquell dispositiu ja no t’inicia la sessió. Monica t’envia un correu amb l’assumpte **S’ha eliminat una clau d’accés del teu compte de Monica**.

:::warning
Si és l’última clau d’accés i el teu compte no té contrasenya, un enllaç enviat a la teva adreça de correu passa a ser l’única manera d’iniciar la sessió. Monica t’avisa abans que la treguis. Si vols tenir una altra manera d’entrar, estableix primer una contrasenya, tal com mostra @doc(security.password).
:::

## Inicia la sessió només amb claus d’accés

Amb una clau d’accés en un dispositiu que tens, pots treure del tot la contrasenya, de manera que no quedi res que es pugui piratejar amb suplantació. Consulta @doc(security.password).
