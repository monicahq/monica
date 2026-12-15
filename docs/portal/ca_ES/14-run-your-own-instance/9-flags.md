---
id: admin.flags
title: Activa i desactiva indicadors
description: Aprèn què és un indicador, i activa’n o desactiva’n un per a tots els comptes o per a un de sol, des de l’espai d’administració o des de la línia d’ordres.
slug: indicadors
section: executa-la-teva-propia-instancia
last_updated: 2026-12-05
---

# Activa i desactiva indicadors

Un indicador manté fora de la vista una funcionalitat que encara s’està construint fins que l’actives. Aquesta pàgina explica què són els indicadors, i com activar-ne un per a tothom o per a un sol compte.

*Per als administradors d’una instància.*

## Què és un indicador

Algunes parts de Monica surten abans d’estar acabades. Cadascuna està darrere d’un indicador, i un indicador està desactivat fins que un administrador l’activa. Pots provar una funcionalitat primer al teu propi compte, i després donar-la a tothom quan hi confies.

:::note
En una instància nova tots els indicadors menys `mcp-server` estan desactivats per a tots els comptes. Les funcionalitats que hi ha darrere dels altres no existeixen per a ningú de la teva instància fins que les activis.
:::

Un indicador tracta només de si la funcionalitat és a punt. Mai no depèn d’un pla, i funciona igual en una instància allotjada per un mateix que en qualsevol altra.

Els indicadors són temporals. Quan una funcionalitat s’acaba, una versió nova de Monica la dona a tothom i el seu indicador desapareix. Per tant la llista canvia d’una versió a l’altra, i pot estar buida. En el moment d’escriure això conté noms com `groups`, `carddav` i `vcard-export`. Pren-los només com a exemples.

## Què veu la gent quan un indicador està desactivat

Qui té l’indicador desactivat no veu res de la funcionalitat: cap entrada de menú, cap botó, cap pàgina. Monica no la mostra en gris.

Desactivar un indicador no esborra res. Tot el que la gent ha fet amb la funcionalitat es conserva, i torna quan l’indicador s’activa de nou.

## Obre la pantalla Indicadors de funcionalitat

Tria **Espai d’administració** a la barra superior, i després **Indicadors de funcionalitat**, sota **Instància** a la barra lateral.

La pantalla llista cada indicador pel seu nom. Sota el nom, una línia com «Activat per a 3 de 12 comptes» diu quants comptes el tenen. Una insígnia diu **Activat per a tots els comptes** o **Desactivat per a tots els comptes**. Si la pantalla diu **No hi ha cap indicador declarat**, totes les funcionalitats de la teva instància ja estan disponibles per a tothom.

## Activa un indicador per a tots els comptes

::::steps
:::step title="Tria l’indicador"
Al costat de l’indicador, tria **Activa per a tots els comptes**.
:::

:::step title="Llegeix què fa"
Una targeta diu què està a punt de passar. Tria **Activa’l**.
:::

:::step title="Confirma que ets tu"
Dona la contrasenya, fes servir una clau d’accés si en tens una, o tria **Envia’m un enllaç per confirmar**. Durant una estona no se’t torna a demanar.
:::
::::

La funcionalitat apareix per a tots els comptes a partir de la pàgina següent que obri cada persona. Els comptes creats més tard també la tenen.

Per desfer-ho, tria **Desactiva per a tots els comptes**, i després **Desactiva’l**.

:::warning
Desactivar un indicador per a tots els comptes elimina la funcionalitat per a tothom alhora, a partir de la pàgina següent que obrin. Es conserven les seves dades, però no hi poden accedir fins que l’indicador torni a estar activat.
:::

## Activa un indicador per a un compte

Imagina que Rachel Green ha demanat provar una funcionalitat abans que tots els altres.

Obre **Comptes** a la barra lateral i tria el seu compte (mira @doc(admin.accounts)). A la secció **Indicadors de funcionalitat**, cada indicador mostra **Activat** o **Desactivat** per a aquest compte. Tria **Activa** o **Desactiva**. El canvi és immediat, i aquest no demana cap contrasenya.

L’enllaç **Indicadors de tots els comptes** d’aquesta secció et porta de nou a la pantalla principal.

## L’últim canvi preval

Un indicador activat per a un compte s’aplica només a aquest compte, fins que algú l’activa per a tots els comptes. Activar-lo per a tots els comptes substitueix totes les opcions fetes per a un sol compte, en qualsevol sentit.

Per exemple, actives `groups` per a Rachel, i després el desactives per a tots els comptes. Rachel també el perd. Activa’l de nou per a ella i només ella el té.

## Des de la línia d’ordres

Dues ordres fan el mateix des d’un terminal al servidor. No demanen cap contrasenya.

`monica:list-flags` mostra cada indicador, si està activat per a tots els comptes, i quants comptes el tenen:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Una instància real llista més indicadors que aquest exemple abreujat. Sense cap indicador, l’ordre respon `No flag is declared.`

`monica:switch-flag` pren el nom de l’indicador, després `on` o `off`, i després exactament una de dues opcions: `--email=` amb l’adreça de la persona el compte de la qual vols dir, o `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

L’ordre rebutja un indicador que no existeix, una adreça que ningú fa servir a la instància, un estat que no sigui `on` o `off`, i una crida amb totes dues opcions o sense cap. L’adreça es compara sense tenir en compte les majúscules.

## L’interruptor del servidor MCP

Un indicador és diferent: `mcp-server`. No espera a ser acabat. Està activat des del principi i es queda per sempre a la llista. És la teva manera de retirar el servidor MCP, que deixa que els assistents d’IA arribin a un compte (mira @doc(security.assistants)), d’un compte o de tothom.

Quan està desactivat per a un compte, els assistents ja no poden arribar-hi, no es pot connectar cap assistent nou, i les pàgines sobre el servidor MCP desapareixen. Els assistents ja connectats es conserven, i la persona llegeix a la seva configuració de seguretat que el servidor MCP no està disponible per ara.

## Què es registra

Cada canvi s’escriu al **Registre d’administració**, amb el nom de l’indicador i, per a un sol compte, el nom de la persona. Un canvi fet des de la línia d’ordres també s’hi escriu.

## Passos següents

- @doc(admin.accounts) per obrir un compte i veure’n els indicadors.
- @doc(admin.configuration) per als paràmetres que no són indicadors.
- @doc(admin.overview) per a la resta de l’espai d’administració.
