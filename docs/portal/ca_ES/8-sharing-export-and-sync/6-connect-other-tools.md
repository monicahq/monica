---
id: integrations.overview
title: Connecta Monica amb altres eines
description: Tria entre la sincronització amb el telèfon, l’API i un assistent d’IA perquè altres programes arribin als teus registres.
slug: connecta-monica-amb-altres-eines
section: comparticio-exportacio-i-sincronitzacio
last_updated: 2026-12-18
---

# Connecta Monica amb altres eines

Monica ofereix tres maneres perquè altres programes arribin al que has registrat. Es diferencien per qui les fa servir i què poden fer. Les guies enllaçades més avall contenen els detalls; aquesta pàgina t’ajuda a triar.

## El telèfon i l’ordinador: CardDAV i CalDAV

Fes-ho servir per veure els teus contactes de Monica a les aplicacions de contactes i de calendari que ja utilitzes.

- Els **contactes** se sincronitzen en tots dos sentits. Cada caixa forta apareix com una llibreta d’adreces. Una persona que afegeixes al telèfon apareix a Monica, i un canvi a Monica arriba al telèfon.
- Els **calendaris** són de només lectura. Cada caixa forta ofereix un calendari de les seves dates recurrents, com els aniversaris, i una llista dels recordatoris que esperen una resposta, per a les aplicacions que admeten llistes de tasques.

Configura-ho amb [CardDAV i CalDAV](/docs/carddav).

## Els teus propis scripts: l’API

Fes-ho servir quan escrius un programa que llegeix o canvia els teus registres, per exemple per importar persones d’un altre sistema. L’API respon en JSON, i un script inicia la sessió amb una clau API que crees a la configuració. Una clau només arriba als camps marcats com a sensibles si marques **Permet que aquesta clau llegeixi els valors dels camps marcats com a sensibles** quan la crees, com mostra @doc(security.api-keys).

Llegeix la [referència de l’API](/docs/api).

## Un assistent d’IA: MCP

Fes-ho servir perquè un assistent com Claude o ChatGPT busqui persones, n’afegeixi o doni forma a les teves plantilles dins d’una conversa. L’assistent es connecta amb una clau API, o iniciant la sessió a Monica en nom teu. Pots desconnectar un assistent des de la configuració en qualsevol moment.

A monicahq.com, Claude i ChatGPT tenen cadascun un complement oficial de Monica: obre [el complement per a Claude](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) o [el complement per a ChatGPT](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), connecta’l i inicia la sessió al teu compte de Monica. No cal cap clau API. Els complements només arriben a monicahq.com. En una instància que algú gestiona al seu propi servidor, afegeix Monica a l’assistent com a connector personalitzat, tal com mostra la guia de MCP.

Segueix la [guia de MCP](/docs/mcp).

## Què tenen en comú les tres

- **Actuen com tu.** Tot el que fa un telèfon, un script o un assistent es fa en nom teu, amb les mateixes regles que les pantalles que fas servir.
- **Només arriben al teu compte.** Una clau o una connexió no arriba mai als registres de ningú més.
- **Tenen límits de peticions.** L’API i CardDAV junts accepten 60 peticions per minut per persona. A monicahq.com, un assistent té el seu propi límit de 60 peticions per minut. Una instància que algú gestiona al seu propi servidor no fixa cap límit per als assistents.

## Quina triar

| Vols | Fes servir |
| --- | --- |
| Veure els contactes de Monica al telèfon | CardDAV |
| Veure els aniversaris a l’aplicació de calendari | CalDAV |
| Importar persones d’un altre sistema una sola vegada | L’API |
| Fer preguntes sobre els teus contactes amb paraules corrents | MCP |
| Lliurar un contacte a algú | Cap: @doc(export.vcard, "exporta una vCard") o @doc(sharing.create-link, "comparteix un enllaç") |
