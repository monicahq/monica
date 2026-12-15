---
id: export.markdown
title: Exporta un contacte com a Markdown
description: Descarrega o copia tot el que has registrat sobre un contacte com a document de text, per conservar-lo o lliurar-lo a un assistent d’IA.
slug: exporta-un-contacte-com-a-markdown
section: comparticio-exportacio-i-sincronitzacio
last_updated: 2026-11-20
---

# Exporta un contacte com a Markdown

Markdown és text pla amb unes quantes marques per als encapçalaments i les llistes, de manera que es llegeix bé tal com és i qualsevol assistent d’IA l’entén. Exporta un contacte d’aquesta manera quan vulguis preguntar a un assistent sobre algú, com ara què regalar a Jim pel seu aniversari, o conservar una còpia llegible de tot el que has escrit sobre la persona.

## Descarregar o copiar un contacte

::::steps
:::step title="Obre el contacte"
Obre la pàgina de la persona que vols exportar, com Pam Beesly.
:::

:::step title="Descarrega el fitxer"
Obre el menú al costat d’**Edita el contacte** i tria **Exporta com a Markdown**. El navegador descarrega un fitxer amb el nom del contacte, com `pam-beesly.md`.

::screenshot{label="La part superior de la pàgina de Phoebe Buffay, amb el botó Edita el contacte i el botó de menú al costat" src="1-contacts.show.webp"}
:::

:::step title="O copia el text"
Tria **Copia com a Markdown** en lloc d’això. El mateix text es posa al porta-retalls, a punt per enganxar-lo en una conversa amb un assistent. La pàgina diu **Copiat** quan ja hi és.
:::
::::

## Què conté el document

El document conté tot el que mostra la pàgina del contacte, en el mateix ordre:

- el nom, el sobrenom i les altres maneres d’escriure el nom;
- cada camp que té un valor, sota la pàgina i la secció a la qual pertany;
- les relacions, per categoria;
- les activitats, de la més recent a la més antiga, amb qui més hi era;
- els grups, els recordatoris actius i els préstecs.

Una part sense res es deixa fora. Els encapçalaments s’escriuen en el teu idioma, i el que has escrit es manté exactament com ho vas escriure. El document es fa quan el demanes i no es desa mai.

:::warning
El document inclou els camps que has marcat com a sensibles. Qualsevol persona o cosa a qui el donis el pot llegir, també l’empresa que hi ha darrere d’un assistent. Treu el que no vulguis compartir abans d’enganxar-lo.
:::

## Des d’un programa o un assistent

El mateix document està disponible a través de l’API i del servidor MCP, de manera que un assistent que has connectat pot llegir un contacte sencer en un sol pas. Amb l’API i amb MCP, els valors sensibles només s’inclouen quan la clau té l’abast dels camps sensibles. Consulta la [referència de l’API](/docs/api) i el [servidor MCP](/docs/mcp).

Cada exportació, ja sigui descarregada, copiada o obtinguda, s’escriu al registre del teu compte.

## Passos següents

- @doc(export.vcard, "Exporta el contacte com a vCard") per posar-lo en una llibreta d’adreces en lloc d’això.
- @doc(integrations.overview, "Connecta Monica amb altres eines") perquè un assistent llegeixi directament les teves caixes fortes.
