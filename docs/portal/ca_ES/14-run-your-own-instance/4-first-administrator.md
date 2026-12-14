---
id: admin.first-administrator
title: Fes-te administrador
description: Designa el primer administrador de la teva instància des de la línia d’ordres, i després concedeix i retira l’accés d’administrador des de l’espai d’administració.
slug: fes-te-administrador
section: executa-la-teva-propia-instancia
last_updated: 2026-12-05
---

# Fes-te administrador

Una instància nova no té cap administrador. Aquesta pàgina et mostra com designar-ne el primer des de la línia d’ordres, i com donar el mateix accés a una altra persona, o retirar-lo, més endavant.

*Per a qui gestiona una instància pròpia.*

## Per què cal una ordre

Ningú no esdevé administrador registrant-se, ni tan sols la primera persona que crea un compte. Mentre no executis l’ordre següent, l’@doc(admin.overview, "espai d’administració") respon «no trobat» a tothom.

L’ordre només funciona en un compte que ja existeix, així que primer crees el teu, igual que qualsevol altra persona.

:::note
L’única excepció és el compte d’exemple. Omplir la base de dades d’una instància que no és en producció crea Monica Geller, i la fa administradora.
:::

## Designa el primer administrador

::::steps
:::step title="Crea el teu compte"
Obre la teva instància en un navegador i registra’t. @doc(start.create-account) t’hi guia.
:::

:::step title="Executa l’ordre"
Al servidor, des de la carpeta on Monica és instal·lada, executa l’ordre amb l’adreça amb què t’has registrat:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` és l’única opció. Les majúscules de l’adreça no importen.
:::

:::step title="Obre l’espai d’administració"
Recarrega Monica al navegador. Ara hi ha un botó **Espai d’administració** a la barra superior, al costat de **Configuració del compte**. Tria’l.
:::
::::

Quan ha funcionat, l’ordre respon amb el teu nom:

```
Monica Geller now administers this instance.
```

Falla en dos casos, i no canvia res en cap dels dos:

| L’ordre respon | Què vol dir |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Cap compte té aquesta adreça. Revisa l’ortografia, o registra’t primer. |
| `Monica Geller already administers this instance.` | Aquesta persona ja és administradora. |

## Dona accés d’administrador a una altra persona

Un cop dins, ja no necessites la línia d’ordres. La persona ha de tenir ja un compte a la teva instància, perquè ningú no és convidat des de fora a l’espai d’administració.

::::steps
:::step title="Obre la llista d’administradors"
A l’espai d’administració, tria **Administradors**.
:::

:::step title="Inicia la concessió"
Sota **Afegeix un administrador**, tria **Concedeix accés d’administrador**.
:::

:::step title="Anomena la persona"
Escriu l’adreça del seu compte a **La seva adreça**, i després tria **Concedeix-ho**.
:::
::::

Veu el botó **Espai d’administració** a partir de la pàgina següent. La llista mostra qui ha concedit l’accés i quan. Per al primer administrador, es llegeix «designat des de la consola».

Abans de concedir-lo, sàpigues què dones. Un administrador pot cercar qualsevol compte, desactivar-lo o esborrar-lo, i canviar com es comporta tota la instància. No pot veure el que hi ha dins d’una caixa forta. @doc(admin.overview) descriu els límits.

Si l’adreça no és de ningú, el formulari respon «Ningú d’aquesta instància fa servir aquesta adreça.»

## Retira l’accés d’administrador

:::warning
Retirar l’accés té efecte a l’instant. La persona perd totes les pantalles de l’espai d’administració, també la que ja tingui oberta.
:::

A la pantalla **Administradors**, tria **Retira** al costat de la persona, i després **Retira-ho**. El seu compte i tot el que conté queda tal com era. Pots tornar a concedir-li l’accés més endavant.

Dues regles eviten que una instància es quedi sense l’últim administrador:

- No pots retirar el teu propi accés. La teva fila diu **Aquest ets tu** i no porta cap botó. Ho ha de fer un altre administrador.
- Mentre només hi ha un administrador a la llista, ningú no mostra el botó **Retira**, i la pantalla diu: «En aquesta instància hi ha un sol administrador, així que no es pot retirar l’accés a ningú. Concedeix-lo primer a una segona persona.»

Si mai perds l’accés a l’únic compte d’administrador, torna a executar l’ordre per a un altre compte.

## Quan un administrador està desactivat

Un administrador el compte del qual s’ha desactivat (mira @doc(admin.accounts)) no pot iniciar la sessió, així que no pot arribar a l’espai d’administració. Continua a la llista **Administradors**, marcat com **No pot iniciar sessió**. Se li conserva l’accés, no se li retira: torna a funcionar tan bon punt es reactiva el compte.

Tampoc no pots desactivar el teu propi compte, pel mateix motiu.

A continuació, llegeix @doc(admin.overview) per veure què fa cada àrea, i després revisa @doc(admin.configuration, "la configuració de la instància").
