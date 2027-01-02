---
id: templates.import-export
title: Deildu sniðmáti sem skrá
description: Fluttu sniðmát eða einn hluta út sem skrá og fluttu hana inn á annan aðgang eða aðra uppsetningu.
slug: deildu-snidmati-sem-skra
section: snidmat-og-sersnid
last_updated: 2026-12-20
---

# Deildu sniðmáti sem skrá

Fluttu sniðmát eða stakan hluta út sem skrá og fluttu hana inn á annan aðgang, á monicahq.com eða á hvaða annarri uppsetningu sem er. Notaðu það til að flytja sniðmát sem þú bjóst til á nýjan aðgang, til að gefa það einni manneskju, eða til að geyma afrit af uppbyggingu sem tók þig tíma að ná réttri.

## Hvað skrá geymir

Skrá geymir aðeins uppbygginguna: hverja síðu, hvern hluta og hvern reit, í þeirri röð sem þú raðaðir þeim, og gildalistana sem reitirnir velja úr. Hún geymir aldrei tengiliði, minnispunkta, áminningar, skrár eða myndir. Reitur sem heitir **Gælunafn** er fluttur út, en gælunöfnin sem þú skrifaðir í hann ekki.

:::note
Merkingar fylgja með. Ef þú nefndir reit eftir einhverjum skaltu endurnefna hann áður en skráin fer frá þér.
:::

## Flyttu sniðmát út

Aðeins er hægt að flytja út sniðmát sem hefur birta útgáfu.

::::steps
:::step title="Opnaðu deilingarskjáinn"
Opnaðu sniðmátið í stillingunum þínum, opnaðu valmyndina við **Búa til nýja útgáfu** og veldu **Deila á markaðstorginu**, sem segir **Flytja sniðmátið út** þegar markaðstorgið er ekki opið á aðganginum þínum. Skjárinn **Deila Vinir**, með nafni sniðmátsins þíns, býður upp á tvær leiðir til að deila.
:::

:::step title="Opnaðu skrána"
Veldu **Skoða hvað er inni** í **Flytja út skrá** til að lesa skrána fyrst, eða **Flytja sniðmátið út** til að fara beint í hana.

::screenshot{label="Deilingarskjár Einfaldur tengiliður, með Flytja út skrá, Birta á markaðstorginu og Hvað fer aldrei, hvort sem er" src="1-settings.templateShare.index.webp"}
:::

:::step title="Geymdu hana"
Veldu **Sækja skrána** til að vista hana, eða **Afrita á klippiborðið**.
:::
::::

Skráin er JSON-skrá sem heitir eftir sniðmátinu og útgáfu þess, svo sem `vinir-v1.json`.

## Flyttu einn hluta út

Birtur hluti getur ferðast einn og sér, til að bæta við sniðmáti sem einhver á nú þegar. Veldu **Deila þessum hluta** við hlutann í smiðnum og fluttu hann út á sama hátt.

## Flyttu sniðmát inn

::::steps
:::step title="Opnaðu innflutningsskjáinn"
Veldu **Flytja inn skrá** í **Sniðmát**.
:::

:::step title="Límdu skrána"
Opnaðu `.json` skrána í textaritli, afritaðu allt úr henni og límdu það í **Skráin**, með ytri slaufusvigunum.

::screenshot{label="Skjárinn til að flytja inn sniðmát, með reitnum til að líma skrána og hnappnum Yfirfara þessa skrá" src="2-settings.templateImport.new.webp"}
:::

:::step title="Yfirfarðu hana"
Veldu **Yfirfara þessa skrá**. Monica les hana án þess að flytja neitt inn og segir annaðhvort **Hægt er að flytja þessa skrá inn**, með nafninu sem hún fær, uppbyggingu hennar og gildalistunum sem hún kemur með, eða **Ekki er hægt að flytja þessa skrá inn**, með ástæðunni.
:::

:::step title="Fluttu hana inn"
Veldu **Flytja það inn sem drög**.
:::
::::

Monica segir **Sniðmátið hefur verið flutt inn.** Það kemur sem drög og ekkert er boðið tengilið fyrr en þú birtir það, eins og @doc(templates.change) sýnir. Innflutningur snertir aldrei tengilið sem þú átt nú þegar.

## Þegar skráin mætir því sem þú átt nú þegar

- **Nafnið** helst eins og það er, jafnvel þótt þú eigir nú þegar sniðmát með því nafni. Auðkennisstrengurinn fær tölu bætt við ef hann er frátekinn, svo sem `vinir-2`.
- **Gildalisti** sem þú átt nú þegar, með sama lykli, er endurnýttur frekar en búinn til tvisvar.
- **Prófílgerð** sem þú átt nú þegar er endurnýtt. Sú sem vantar er búin til.
- **Hlutar** eru alltaf búnir til nýir.

## Flyttu inn einn hluta

Hluti er fluttur inn á síðu í drögum. Opnaðu drögin í smiðnum, farðu á síðuna sem hann á heima á og veldu **Flytja inn hluta**. Restin virkar eins og með sniðmát: líma, yfirfara og síðan **Setja það á þessa síðu**. Hann lendir aftast á síðunni.

## Næstu skref

- Lestu @doc(marketplace.overview) um að deila með öllum.
