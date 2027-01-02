---
id: security.password
title: Canvia, estableix o treu la contrasenya
description: Canvia la contrasenya quan la saps, estableix-ne una si el compte no en té, o treu-la i fes servir altres maneres d’iniciar la sessió.
slug: canvia-estableix-o-treu-la-contrasenya
section: el-teu-compte-i-la-seguretat
last_updated: 2026-12-20
---

# Canvia, estableix o treu la contrasenya

Obre la configuració i tria **Seguretat i accés**. A **Accés**, obre **Contrasenya**. Mostra el que correspon al teu compte: un formulari per canviar-la, un formulari per establir-ne una, o una manera de treure-la. Cada canvi et demana que confirmis que ets tu, amb la contrasenya, una clau d’accés o un enllaç que Monica t’envia per correu, i després Monica no t’ho torna a demanar durant tres hores per defecte.

Tria’n una que no facis servir enlloc més. Una contrasenya llarga és millor que una de complicada.

## Canvia la contrasenya

::::steps
:::step title="Introdueix l’actual"
Escriu-la a **Contrasenya actual**.

::screenshot{label="La secció Contrasenya de la configuració de seguretat, amb els camps de la contrasenya actual, la nova i la confirmada i un botó Desar" src="1-settings.security.index.webp"}
:::

:::step title="Introdueix la nova"
Escriu-la a **Contrasenya nova** i un altre cop a **Confirma la contrasenya nova**. Ha de tenir almenys 12 caràcters, amb majúscules i minúscules, un número i un símbol, i no pot ser una contrasenya coneguda per una filtració de dades.
:::

:::step title="Desa"
Tria **Desar**.
:::
::::

Monica diu **S’ha canviat la teva contrasenya.** Continues amb la sessió iniciada, i la propera vegada escriuràs la contrasenya nova. Monica t’envia un correu amb l’assumpte **La teva contrasenya de Monica s’ha canviat**. **Darrer canvi** sota el formulari diu quan la vas canviar per darrer cop.

Canviar la contrasenya et tanca la sessió a tots els altres navegadors on la tenies iniciada. Les aplicacions connectades i les claus API continuen funcionant.

Si has oblidat la contrasenya actual, segueix @doc(signin.forgot-password).

## Estableix una contrasenya

Un compte creat amb un servei extern o amb una clau d’accés no té contrasenya. La línia **Contrasenya** diu llavors **No definida**, i un cop oberta, **Aquest compte no té contrasenya.** Per afegir-ne una, escriu-la a **Contrasenya nova** i **Confirma la contrasenya nova**, seguint les mateixes regles, i tria **Estableix una contrasenya**.

Monica diu **S’ha establert la teva contrasenya.** i t’envia un correu amb l’assumpte **S’ha establert una contrasenya al teu compte de Monica**.

## Treu la contrasenya

La contrasenya és l’única cosa que algú et pot arrabassar amb suplantació. Si inicies la sessió amb una clau d’accés o amb un servei extern, te’n pots estalviar.

::::steps
:::step title="Comença"
Tria **Suprimeix la contrasenya**.
:::

:::step title="Confirma"
Llegeix l’avís i després tria **Suprimeix la contrasenya** una altra vegada. Per aturar-ho, tria **Conserva la meva contrasenya**.
:::
::::

Monica diu **S’ha tret la teva contrasenya.** i t’envia un correu amb l’assumpte **La teva contrasenya de Monica s’ha eliminat**. Les teves claus d’accés, un servei connectat i un enllaç enviat a la teva adreça de correu continuen iniciant-te la sessió. Pots tornar a establir una contrasenya en qualsevol moment.

L’opció només apareix quan el teu compte té una altra manera d’entrar. En cas contrari Monica ho refusa, per exemple: **Afegeix primer una clau d’accés. Treure la contrasenya sense cap no deixaria res més que un enllaç enviat per correu.**
