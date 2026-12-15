---
id: reference.field-types
title: Gerðir reita
description: Sjáðu hverja tegund reits sem sniðmát getur geymt, frá stuttum texta til tölvupósts og símanúmera, og hvað hver þeirra geymir.
slug: gerdir-reita
section: uppflettiefni
last_updated: 2026-12-05
---

# Gerðir reita

Sérhver tegund reits sem þú getur bætt við sniðmát, undir því heiti sem smiðurinn sýnir. @doc(templates.change) útskýrir hvernig einum er bætt við.

## Reitir sem geyma svar

| Gerð | Hvað hún geymir | Athugasemdir |
| --- | --- | --- |
| **Stuttur texti** | Ein textalína, allt að lengd sem þú ákveður | |
| **Langur texti** | Nokkrar línur, fyrir allt sem þarf málsgrein | |
| **Tala** | Tala, með eigin lágmarki, hámarki og aukastöfum | |
| **Lengd** | Tímalengd, skrifuð í mínútum og sýnd í vikum, dögum, klukkustundum og mínútum | Frá einni mínútu upp í eitt ár. Eitthvað sem kemur aftur, eins og heimsókn á þriggja mánaða fresti, er áminning |
| **Já eða nei** | Einn gátreitur | |
| **Vefslóð** | Vefvistfang | Athugað áður en það er vistað |
| **Tölvupóstur** | Netfang og til hvers það er, til dæmis **Heima** eða **Vinna** | Athugað áður en það er vistað. Getur auðkennt einhvern, til að finna tvítekningar |
| **Sími** | Símanúmer, geymt eins og það er skrifað, og til hvers það er | Getur auðkennt einhvern, til að finna tvítekningar |
| **Heimilisfang** | Gata, borg, póstnúmer og land í einni blokk, og til hvers það er | |
| **Fellilisti** | Einn valkostur úr gildalista, í lokaðri valmynd | Þarf gildalista |
| **Valhnappar** | Einn valkostur úr gildalista, allir sýnilegir í einu | Þarf gildalista. Best undir fimm valkostum |
| **Fjölval** | Nokkrir valkostir úr sama gildalista | Þarf gildalista |
| **Dagsetning** | Nákvæmur dagur | Getur knúið áminningu |
| **Endurtekin dagsetning** | Dagur sem kemur aftur á hverju ári, til dæmis afmælisdagur | Árið má vera óþekkt. Getur knúið áminningu |
| **Færslutengsl** | Bending á aðra færslu, til dæmis umsjónarmann gæludýrs | Þú velur hvers konar færslu hún má benda á |
| **Skrá** | Hvaða innhlaðning sem er, takmörkuð við skráargerðirnar sem þú samþykkir | Telur með í geymslu |
| **Mynd** | Innhlaðning sem birtist sem mynd á færslunni. Hún er geymd eins og hún var hlaðin upp, nema sá sem rekur þína Monicu hafi sett stærð: JPEG-, PNG- eða WebP-mynd sem er stærri en það er þá minnkuð niður í hana og vistuð sem WebP, án EXIF-gagna sinna | Telur með í geymslu |
| **Prófílmynd** | Eina myndin sem birtist efst á færslunni | Telur með í geymslu |

## Reitir sem hópa eða skipuleggja

| Gerð | Hvað hún gerir |
| --- | --- |
| **Endurtekning** | Hópur reita sem er fylltur út aftur og aftur, til dæmis nokkur netföng eða nokkrir umsjónarmenn. Endurtekning getur ekki verið inni í annarri endurtekningu |
| **Fyrirsögn** | Titill inni í hluta |
| **Skil** | Lína milli tveggja hópa reita |
| **Hjálpartexti** | Athugasemd til þess sem fyllir út hlutann |

## Valkostir sem allir reitir hafa

- **Skylda**: ekki er hægt að vista hlutann án hans.
- **Viðkvæmt**: falið á skjánum þar til það er sýnt og haft utan við deilitengla nema það sé tekið með. Sjá @doc(concepts.privacy).
- **Áberandi**: sýnt í haus færslunnar, auk hluta hennar.
- **Hjálpartexti** og **Ábendingatexti**: leiðbeiningar fyrir þann sem fyllir hann út.

Gerð reits er föst þegar honum hefur verið bætt við. Til að breyta henni skaltu fjarlægja reitinn og bæta við öðrum.

## Ekki í boði enn

Smiðurinn sýnir líka gerðir merktar **Síðar**, sem ekki er hægt að velja enn: **Frjáls merki**, **Nánar skilgreind tengsl**, **Peningar**, **Fullt nafn**, **Einkunn**, **Sniðinn texti**, **Litur**, **Landfræðileg staðsetning** og **Reiknað gildi**.
