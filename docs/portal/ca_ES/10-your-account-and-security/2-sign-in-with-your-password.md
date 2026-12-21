---
id: signin.password
title: Inicia la sessió amb la contrasenya
description: Inicia la sessió amb la teva adreça de correu i la contrasenya, tria si vols mantenir la sessió oberta i entén què diu Monica quan refusa l’accés.
slug: inicia-la-sessio-amb-la-contrasenya
section: el-teu-compte-i-la-seguretat
last_updated: 2026-12-20
---

# Inicia la sessió amb la contrasenya

Inicia la sessió amb l’adreça de correu i la contrasenya que vas triar en crear el teu compte.

::::steps
:::step title="Obre la pantalla d’inici de sessió"
Ves al teu Monica, per exemple monicahq.com. S’obre la pantalla **Benvingut de nou**.

::screenshot{label="El formulari d’inici de sessió, amb Adreça de correu, Contrasenya, Recorda’m durant 30 dies, Has oblidat la contrasenya? i Continua" src="1-auth.login.new.webp"}
:::

:::step title="Introdueix les teves dades"
Escriu la teva **Adreça de correu** i la teva **Contrasenya**.
:::

:::step title="Tria si vols mantenir la sessió oberta"
**Recorda’m durant … dies** ja ve marcat. Mostra el nombre de dies que el teu Monica manté la sessió oberta, 400 tret que qui el gestiona hagi triat un altre nombre. Deixa’l marcat en un ordinador que només facis servir tu, i desmarca’l en un ordinador compartit o públic.
:::

:::step title="Continua"
Tria **Continua**. Si has activat la verificació en dos passos, Monica et demana un codi a continuació, tal com explica @doc(security.two-factor).
:::
::::

## Quan Monica refusa l’accés

Monica diu **Aquestes credencials no coincideixen amb els nostres registres.** Diu el mateix tant si l’adreça és desconeguda, com si la contrasenya és incorrecta o el compte no es pot fer servir. És deliberat: un missatge diferent diria a un desconegut quines adreces tenen un compte.

Cada vegada que algú s’equivoca de contrasenya en un compte existent, Monica envia un correu al seu propietari amb l’assumpte **Intent d’inici de sessió fallit al teu compte de Monica**. Si has estat tu, pots ignorar-lo. Si no, consulta @doc(security.suspicious-activity).

Després de cinc intents fallits des del mateix lloc per a la mateixa adreça, Monica deixa d’acceptar intents durant un moment i diu **Massa intents d’inici de sessió. Torna-ho a provar en … segons.** Espera i torna-ho a provar.

## Altres maneres d’entrar

- @doc(signin.magic-link) si prefereixes no escriure una contrasenya.
- @doc(signin.passkey) si n’has afegit una.
- @doc(signin.forgot-password) si ja no te’n recordes.
