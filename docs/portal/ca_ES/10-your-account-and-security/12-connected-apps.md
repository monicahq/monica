---
id: security.assistants
title: Gestiona les teves aplicacions connectades
description: Mira totes les aplicacions a les quals has permès l’accés al teu compte, l’aplicació de Monica al mòbil o un assistent d’IA, i desconnecta les que ja no fas servir.
slug: gestiona-les-teves-aplicacions-connectades
section: el-teu-compte-i-la-seguretat
last_updated: 2026-12-10
---

# Gestiona les teves aplicacions connectades

Algunes aplicacions accedeixen al teu compte demanant-te que hi iniciïs la sessió i les aprovis, en lloc de fer servir una clau API: l’aplicació de Monica al mòbil, o un assistent d’IA com Claude o ChatGPT. Cada aprovació és una connexió. L’aplicació actua en nom teu fins que tanca la sessió, passa 30 dies sense fer-se servir, o la desconnectes.

Totes les aplicacions inicien la sessió de la mateixa manera. Monica obre la seva pàgina d’inici de sessió, tu hi inicies la sessió com sempre, i després Monica pregunta **Connecta’t** seguit del nom de l’aplicació, amb l’adreça a la qual et tornarà a enviar. Tria **Permet** només si has començat tu la connexió, ja que una aplicació s’anomena a si mateixa. Monica ho pregunta cada vegada que una aplicació es connecta, fins i tot una que ja havies permès.

Per connectar l’aplicació del mòbil, consulta @doc(security.mobile-app). La [guia de MCP](/docs/mcp) explica com connectar un assistent.

## Mira les teves aplicacions connectades

Obre la configuració i tria **Seguretat i accés**. A **Què actua en nom teu**, obre **Aplicacions connectades**. Llista cada connexió, de la més nova a la més antiga. El teu mòbil, per exemple, apareix com a **Pixel 9**, seguit de **Monica for mobile**, el que pot fer, quan es va connectar i quan es va fer servir per darrer cop. Un assistent apareix amb el seu propi nom. Quan no hi ha res connectat, diu **Cap aplicació connectada**.

Cada inici de sessió és una connexió pròpia. Dos mòbils són dues línies, i un assistent que has connectat dues vegades també són dues línies. Una aplicació que fa servir una clau API apareix a **Claus API**. Consulta @doc(security.api-keys).

:::note
Un assistent que vas connectar abans que es llistessin les connexions apareix com a una sola línia per a tot el seu accés. Continua funcionant, i desconnectar-lo en talla tot l’accés.
:::

## Desconnecta una aplicació

Fes-ho quan perdis un mòbil, el venguis o ja no facis servir un assistent.

:::warning
L’aplicació perd l’accés a l’instant i ha de tornar-te a demanar permís abans de poder tornar.
:::

::::steps
:::step title="Comença"
Tria **Desconnecta** a l’aplicació.
:::

:::step title="Confirma"
Monica diu que l’aplicació perd l’accés a l’instant i que les altres connexions es queden tal com són. Tria **Desconnecta**. Monica et demana primer que confirmis que ets tu.
:::
::::

Monica diu que l’aplicació s’ha desconnectat. Els altres mòbils, els assistents i les claus API continuen funcionant. Tancar la sessió des de l’aplicació fa el mateix per a aquella connexió.

## Quan un assistent informa d’un problema

Quan una eina de Monica falla, no hi és o confon un assistent, l’assistent pot enviar un informe als administradors del teu Monica, perquè puguin arreglar l’eina. Se li demana que descrigui la teva sol·licitud amb les seves paraules i que ometi els noms, les dates i altres detalls de les teves caixes fortes. L’informe diu de quin compte prové.

Cada informe apareix al registre del teu compte, i la crida apareix a la teva activitat d’integració.

## Mira què ha fet una aplicació o una clau

Obre la configuració, tria **Seguretat i accés**, obre **Aplicacions connectades** i després tria **Mostra l’activitat d’integració**. Llista cada sol·licitud que una clau API, una aplicació connectada o un assistent ha fet al teu compte, de la més nova a la més antiga, incloent-hi el que només ha llegit i el que Monica ha refusat. Tria **Activitat** al costat d’una clau o d’una aplicació per veure només les seves sol·licituds.

Cada sol·licitud diu quina clau o aplicació l’ha feta, què demanava, com ha acabat i quant ha trigat. Desplega-la per veure l’adreça d’internet des de la qual ha arribat i els canvis que ha fet, que també apareixen a @doc(account.logs). Una aplicació o una clau que has eliminat hi conserva el nom, marcada com a **Ja no està connectat**.

Monica només conserva els identificadors dels registres que una sol·licitud ha esmentat, mai el que ha enviat ni rebut. Les sol·licituds s’eliminen al cap de 90 dies, o el període que fixi la teva instància.
