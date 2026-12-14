---
id: security.suspicious-activity
title: Un correu diu que algú ha iniciat la sessió
description: Troba l’assumpte d’un correu de seguretat de Monica, descobreix què vol dir i mira què fer si l’inici de sessió no el vas fer tu.
slug: un-correu-diu-que-algu-ha-iniciat-la-sessio
section: el-teu-compte-i-la-seguretat
last_updated: 2026-10-29
---

# Un correu diu que algú ha iniciat la sessió

Monica t’envia un correu quan passa alguna cosa a la via d’entrada al teu compte. Gairebé sempre has estat tu. Aquesta pàgina t’ajuda a distingir-ho, i diu què fer quan no has estat tu. Troba a continuació l’assumpte del correu que has rebut.

## Intent d’inici de sessió fallit al teu compte de Monica

Algú ha escrit la teva adreça i una contrasenya incorrecta. Si has estat tu, ignora-ho. Si no, algú coneix la teva adreça i està provant d’endevinar: @doc(security.password, "canvia la contrasenya") per una que no facis servir enlloc més, i @doc(security.two-factor, "activa la verificació en dos passos").

## Has iniciat sessió a Monica sense contrasenya

Algú ha fet servir un enllaç d’inici de sessió enviat a la teva adreça. Si no has estat tu, qui ho hagi fet potser té accés a la teva bústia. Protegeix primer el teu compte de correu i després canvia la contrasenya de Monica.

## Has iniciat sessió a Monica amb una clau d’accés

Una clau d’accés ha iniciat la sessió. Si no has estat tu, treu les claus d’accés que no reconeguis, tal com mostra @doc(security.passkeys), i canvia la contrasenya.

## Has iniciat sessió a Monica amb Google

El nom del servei varia: GitHub, Google, Apple, Microsoft, Facebook, o un altre servei que ofereixi el teu Monica. Si no has estat tu, protegeix el teu compte en aquell servei i després desconnecta’l de Monica, tal com mostra @doc(signin.provider).

## Un inici de sessió des d’un lloc nou al teu compte de Monica

S’ha iniciat la sessió al teu compte des d’una adreça d’internet que Monica no havia vist en el teu darrer inici de sessió. Monica només compara aquesta adreça amb l’anterior: no sap res del dispositiu ni del país. Un viatge, una VPN, un mòbil nou o fins i tot que el teu proveïdor d’internet canviï l’adreça poden causar-ho, així que sovint no és res. Si no reconeixes l’hora, canvia la contrasenya.

## S’ha afegit o eliminat una clau d’accés del teu compte de Monica

Si no ho has fet tu, algú altre pot haver accedit al teu compte. Canvia ara la contrasenya i treu qualsevol clau d’accés que no reconeguis.

## S’ha establert, canviat o tret una contrasenya

Els assumptes són **S’ha establert una contrasenya al teu compte de Monica**, **La teva contrasenya de Monica s’ha canviat** i **La teva contrasenya de Monica s’ha eliminat**. Si no ho has fet tu, @doc(signin.forgot-password, "demana un enllaç per triar una contrasenya nova") de seguida, i revisa les claus d’accés i els serveis connectats.

## Google s’ha desconnectat del teu compte de Monica

Un servei ja no t’inicia la sessió. No ha canviat res més. Si no ho has fet tu, torna’l a connectar des de la configuració de seguretat.

## Protegeix el teu compte

Si creus que algú altre ha accedit al teu compte:

1. @doc(security.password, "Canvia la contrasenya") per una que no facis servir enlloc més.
2. A **Seguretat i accés**, obre **Dispositius** sota **On tens la sessió iniciada**, i treu qualsevol dispositiu que no reconeguis. Se li demanarà que torni a iniciar la sessió en la propera sol·licitud. Per acabar totes les sessions excepte la que fas servir, tria **Tanca la sessió a tota la resta** i escriu la contrasenya.
3. Treu qualsevol clau d’accés, clau API o assistent connectat que no reconeguis, al mateix lloc.
4. @doc(security.two-factor, "Activa la verificació en dos passos").
5. Llegeix @doc(account.logs, "el teu registre d’activitat") per veure què s’ha fet.
