---
id: admin.accounts
title: Gestiona els comptes
description: Troba un compte des de l’espai d’administració, canvia’n el límit d’emmagatzematge o l’accés per sempre, impedeix que la seva persona iniciï sessió, activa-hi un indicador o esborra’l definitivament.
slug: gestiona-els-comptes
section: executa-la-teva-propia-instancia
last_updated: 2026-12-05
---

# Gestiona els comptes

Des de l’espai d’administració pots trobar qualsevol compte de la teva instància i actuar-hi. Aquesta pàgina repassa tot el que pots fer, i què canvia per a la persona a qui pertany el compte.

*Per als administradors d’una instància.*

Veus què és un compte, mai què hi ha dins de les seves caixes fortes. @doc(admin.overview) explica aquest límit. Tot el que fas aquí s’escriu al registre d’administració, amb el teu nom.

## Troba un compte

A l’espai d’administració, tria **Comptes**. La llista mostra tots els comptes, de més nou a més antic, 20 per pàgina per defecte. Cada fila dona el nom i l’adreça de la persona, el dia que es va incorporar, i «desactivat» o «esborrat» quan escau.

Escriu part d’una adreça o d’un nom a **Adreça o nom**, i després tria **Cerca-ho**. Pots reduir encara més la llista:

- **Estat**: comptes que poden iniciar la sessió, desactivats, aquells la persona dels quals s’ha esborrat, o aquells sense ningú.
- **Alta**: els últims 7 dies, 30 dies o 12 mesos.
- **Indicador**: comptes per als quals un indicador determinat està activat.
- **Accés**: com té el compte el producte complet. Aquest filtre no hi és en una instància allotjada per un mateix, que no cobra a ningú.

**Neteja** recupera la llista sencera. Tria un nom per obrir el compte.

## Llegeix la pàgina del compte

**El compte** mostra quan es va crear, quantes caixes fortes i contactes conté, i on s’executa. **La persona** mostra el seu nom, la seva adreça i si està confirmada, com inicia la sessió, si l’autenticació en dos passos està activada, i quan va iniciar la sessió per darrera vegada.

En una instància que cobra a la gent, un tauler **Facturació** hi afegeix el que paga el compte. Una instància allotjada per un mateix no el mostra.

:::note
Una instància només es considera allotjada per un mateix quan `MONICA_SELF_HOSTED` està activat, i per defecte està desactivat. Mentre no l’activis, la teva instància mesura l’emmagatzematge i mostra les pantalles de facturació. Mira @doc(hosting.configuration).
:::

Quan el compte és el teu, un avís ho diu. Pots canviar el teu propi límit d’emmagatzematge i l’accés per sempre, però no et pots desactivar ni esborrar des d’aquí.

## Canvia el límit d’emmagatzematge

Sota **Límits i accés**, la fila **Emmagatzematge** mostra quant conté el compte, i el límit si en té.

::::steps
:::step title="Obre el formulari"
Tria **Canvia el límit**.
:::

:::step title="Escriu el límit"
Escriu el límit nou a **Límit en bytes**. Deixa-ho buit per no tenir cap límit.
:::

:::step title="Desa"
Tria **Desa el límit**.
:::
::::

Un límit per sota del que el compte ja conté no esborra res. Rebutja la pujada següent fins que el compte torni a estar per sota del límit. @doc(reference.limits) llista els límits amb què comença un compte.

En una instància allotjada per un mateix cap compte no es mesura. La fila diu «sense límit», i encara que el botó hi és, una xifra que desis no s’aplica.

## Concedeix o retira l’accés per sempre

L’accés per sempre dona a un compte el producte complet, sense pagament ni factura, com si s’hagués fet la compra única.

A la fila **Accés per sempre**, tria **Concedeix accés per sempre**, i després **Concedeix-ho**. Té efecte a l’instant.

Per treure-ho, tria **Retira l’accés per sempre**, i després **Retira-ho**. El compte torna al pla gratuït. Si l’accés s’havia comprat, la comanda es queda al registre, marcada com a reemborsada. No s’esborra res.

En una instància allotjada per un mateix els límits del pla gratuït no s’apliquen a ningú, així que els botons hi són però concedir-lo no canvia res per a la persona.

## Desactiva un compte

Desactivar impedeix que una persona faci servir Monica sense esborrar res. Fes-ho servir quan necessitis deixar algú fora i potser vulguis tornar-lo a deixar entrar.

:::warning
Desactivar deixa la persona fora a l’instant, en tots els dispositius i amb totes les claus. No s’esborra res, i ho pots desfer en qualsevol moment.
:::

Sota **Desactiva aquest compte**, tria **Desactiva el compte**, i després **Desactiva aquesta persona**. A partir d’aquell moment:

- No pot iniciar sessió, ni amb contrasenya, ni amb un enllaç enviat per correu, ni amb una clau d’accés, ni amb un proveïdor com Google.
- Una sessió que tingui oberta s’atura al clic següent, i l’envia a la pàgina d’inici de sessió.
- Les seves @doc(security.api-keys, "claus API") es rebutgen. Això inclou els dispositius que sincronitzen contactes per CardDAV, perquè fan servir una clau API.
- Els seus @doc(security.assistants, "assistents connectats") i @doc(security.mobile-app, "l’aplicació mòbil") es rebutgen.

Les seves caixes fortes, contactes, claus API i connexions es queden on són. Cap no es revoca.

Per desfer-ho, obre el compte, tria **Reactiva el compte**, i després **Reactiva aquesta persona**. Pot tornar a iniciar la sessió, i les seves claus i connexions funcionen com abans.

## Activa un indicador per a un compte

La secció **Indicadors de funcionalitat** de la pàgina del compte llista cada indicador amb **Activa** o **Desactiva**. Un indicador activat aquí s’aplica només a aquest compte, fins que algú l’activa per a tots els comptes. @doc(admin.flags) explica per a què serveixen els indicadors.

## Esborra un compte

Esborrar elimina el compte i tot el que conté: cada caixa forta, cada contacte, cada fitxer que ha desat, cada clau API i cada sessió. En una instància que cobra a la gent, una subscripció en curs s’atura primer, i els dies ja pagats no es reemborsen.

Pots esborrar qualsevol compte menys el teu. Per esborrar el teu, mira @doc(account.delete).

:::warning
Esborrar un compte no es pot desfer. Després no es pot recuperar res, ni tu ni la persona. Si només necessites deixar algú fora, desactiva el compte.
:::

::::steps
:::step title="Obre la confirmació"
Al peu de la pàgina del compte, sota **Esborra aquest compte**, tria **Esborra el compte**.
:::

:::step title="Escriu l’adreça"
A **Adreça de correu**, escriu l’adreça del compte exactament com la mostra el diàleg, per exemple `rachel.green@fortunata.example`. Les majúscules no importen. Quan ningú és al compte, el diàleg demana el **Número de compte**.
:::

:::step title="Confirma"
Tria **Esborra el compte**. Tornes a la llista, amb el missatge «El compte s’ha esborrat.»
:::
::::

El registre d’administració en conserva el número de compte i res més sobre de qui era. Si alguna cosa va malament, per exemple si no es pot arribar a Stripe per aturar la subscripció, no s’esborra res i el diàleg et diu que ho tornis a provar.
