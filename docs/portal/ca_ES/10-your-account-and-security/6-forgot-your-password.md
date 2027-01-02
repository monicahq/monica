---
id: signin.forgot-password
title: Tria una contrasenya nova quan l’has oblidada
description: Demana un enllaç per correu que et permeti triar una contrasenya nova, i descobreix quant dura l’enllaç i què fa Monica després.
slug: tria-una-contrasenya-nova-quan-l-has-oblidada
section: el-teu-compte-i-la-seguretat
last_updated: 2026-12-20
---

# Tria una contrasenya nova quan l’has oblidada

Demana a Monica un enllaç per correu i fes-lo servir per triar una contrasenya nova.

Si només vols entrar, un enllaç que t’inicia la sessió és més ràpid: consulta @doc(signin.magic-link).

::::steps
:::step title="Demana un enllaç"
A la pantalla d’inici de sessió, tria **Has oblidat la contrasenya?** Escriu la teva **Adreça de correu** i després tria **Envia’m un enllaç per correu**.

::screenshot{label="El formulari Has oblidat la contrasenya, amb un camp d’adreça de correu i el botó Envia’m un enllaç per correu" src="1-auth.password.new.webp"}
:::

:::step title="Obre el correu"
Monica diu que hi ha un enllaç en camí si l’adreça té un compte. Obre el correu amb l’assumpte **Tria una contrasenya nova per a Monica** i tria **Tria una contrasenya nova**. L’enllaç funciona durant una hora.
:::

:::step title="Tria la contrasenya nova"
Escriu-la a **Contrasenya nova** i un altre cop a **Confirma la contrasenya**. Ha de tenir almenys 12 caràcters, amb majúscules i minúscules, un número i un símbol, i no pot ser una contrasenya coneguda per una filtració de dades. Tria **Canvia la meva contrasenya**.
:::

:::step title="Inicia la sessió"
Monica diu **S’ha canviat la teva contrasenya. Ja hi pots iniciar sessió.** Inicia la sessió amb la contrasenya nova.
:::
::::

Monica t’envia llavors un correu amb l’assumpte **La teva contrasenya de Monica s’ha canviat**, perquè t’adonis si ho ha fet algú altre.

## Què cal saber

- **El missatge és el mateix per a tothom.** Monica confirma que hi ha un enllaç en camí tant si l’adreça té un compte com si no, de manera que ningú pot fer servir aquesta pantalla per esbrinar qui està registrat.
- **Un enllaç per minut.** Si ho tornes a demanar tot seguit, no s’envia res de nou. Espera un minut.
- **Un enllaç antic deixa de funcionar.** Quan ha passat l’hora o ja l’has fet servir, Monica el rebutja. Demana’n un altre.
- **Se’t tanca la sessió als altres llocs.** Canviar la contrasenya et tanca la sessió a tots els altres navegadors on la tenies iniciada. Les aplicacions connectades i les claus API continuen funcionant.

Si no arriba cap correu, mira a la carpeta de correu brossa i torna-ho a demanar.
