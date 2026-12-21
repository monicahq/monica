---
id: security.two-factor
title: Activa la verificació en dos passos
description: Afegeix al teu inici de sessió un codi de sis dígits d’una aplicació d’autenticació, de manera que una contrasenya robada no n’hi hagi prou per obrir el teu compte.
slug: activa-la-verificacio-en-dos-passos
section: el-teu-compte-i-la-seguretat
last_updated: 2026-12-20
---

# Activa la verificació en dos passos

Una contrasenya es pot endevinar, reutilitzar o robar. Amb la verificació en dos passos activada, Monica també et demana un codi de sis dígits d’una aplicació del mòbil, un codi que canvia cada trenta segons i que no es pot robar a distància. Qui descobreixi la teva contrasenya tampoc no podrà iniciar la sessió sense el teu mòbil.

Necessites una aplicació d’autenticació al mòbil, i qualsevol serveix. Una clau de seguretat fa la mateixa feina sense codi, tal com s’explica més avall.

## Activa-la

::::steps
:::step title="Obre la configuració de seguretat"
Obre la configuració i tria **Seguretat i accés**. A **Accés**, obre **Verificació en dos passos** i, al costat d’**Aplicació d’autenticació**, tria **Activa-ho**. Monica et demana primer que confirmis que ets tu.

::screenshot{label="La secció Verificació en dos passos de la configuració de seguretat, amb una fila Aplicació d’autenticació i el seu botó Activa-ho" src="1-settings.security.index.webp"}
:::

:::step title="Vincula l’aplicació"
A l’aplicació d’autenticació, afegeix un compte i apunta la càmera al quadrat que mostra Monica. Sense càmera, escriu la clau que apareix sota **No tens càmera? Escriu això a l’aplicació.**
:::

:::step title="Comprova que funciona"
Escriu els sis dígits que mostra l’aplicació a **Codi de sis dígits** i després tria **Activa-ho**.
:::

:::step title="Desa els codis de recuperació"
Monica mostra vuit codis de recuperació. Desa’ls ara: només es mostren una vegada. @doc(security.recovery-codes) els explica.
:::
::::

No canvia res al teu compte fins que s’accepta el codi, de manera que no et pots quedar fora mentre ho configures. Si Monica diu **Aquest codi no és correcte.**, comprova que l’aplicació mostri el codi actual i torna-ho a provar.

## Iniciar la sessió amb la verificació activada

Després de la contrasenya, d’un enllaç d’inici de sessió o d’un servei extern, Monica mostra **Un pas més**. Escriu el codi que mostra l’aplicació a **Codi de sis dígits** i tria **Verifica**.

Monica no demana cap codi després d’una clau d’accés, perquè una clau d’accés ja demostra que tens el dispositiu i que el pots desbloquejar.

Si has perdut el mòbil, escriu un dels teus codis de recuperació al mateix camp. Cadascun funciona una sola vegada.

## Fes servir una clau de seguretat en lloc d’un codi

Una clau de seguretat és alguna cosa que toques en lloc d’un codi que escrius: una petita clau USB o NFC, o el lector d’empremtes o el bloqueig de pantalla de l’ordinador o del mòbil. És un segon pas després de la contrasenya, exactament com l’aplicació, i en pots fer servir una, l’altra, o totes dues.

A **Seguretat i accés**, obre **Verificació en dos passos** i, al costat de **Claus de seguretat**, tria **Afegeix una clau de seguretat**, i segueix el que et demani el navegador. La primera clau que afegeixes activa la verificació en dos passos i et dona codis de recuperació, igual que l’aplicació.

Quan inicies la sessió, **Un pas més** ofereix **Fes servir una clau de seguretat o una clau d’accés**. Toca la clau, o desbloqueja el dispositiu, quan el navegador t’ho demani.

Si treus l’última clau i no hi ha cap aplicació vinculada, la verificació en dos passos es desactiva i els teus codis de recuperació deixen de funcionar.

Una clau de seguretat només afegeix un pas després de la contrasenya. Una clau d’accés substitueix la contrasenya i t’inicia la sessió per si sola: @doc(security.passkeys) ho explica.

## Desactiva-la

A **Seguretat i accés**, obre **Verificació en dos passos**, tria **Desactiva-ho** i confirma-ho.

:::warning
Desactivar-la oblida el vincle amb l’aplicació i els codis de recuperació. Només amb la contrasenya tornes a poder iniciar la sessió, tret que hagis afegit una clau de seguretat: Monica continua demanant aquesta clau, i els codis de recuperació continuen funcionant. Per tornar-la a activar, has de vincular l’aplicació de nou des del principi.
:::

Monica no envia cap correu quan actives o desactives la verificació en dos passos.
