---
id: import.monica-classic
title: Fluttu úr Monica Classic
description: Fluttu gögnin þín út úr Monica Classic sem JSON-skrá, lestu hana í Monicu, veldu hvelfinguna sem hún fer í og athugaðu hvað kom yfir.
slug: fluttu-ur-monica-classic
section: byrjadu-her
last_updated: 2026-12-11
---

# Fluttu úr Monica Classic

Komdu með fólkið sem þú skráðir í Monica Classic, eldri útgáfu Monicu, yfir í þessa.

Monica Classic kallast líka Monica 4, og það er nafnið sem innflutningsskjáirnir nota. Flutningurinn tekur tvö skref: þú flytur gögnin þín út úr Monica Classic sem eina skrá og flytur síðan þá skrá inn hér. Ekkert er skrifað í Monicu fyrr en þú hefur séð hvað skráin geymir og valið hvert hún fer, svo þú getur lesið skrána fyrst og ákveðið á eftir.

## Áður en þú byrjar

- **Monica-aðgangur.** Ef þú ert ekki með aðgang enn skaltu fylgja @doc(start.create-account) fyrst.
- **Aðgangur að Monica Classic aðgangnum þínum.** Þú þarft að skrá þig inn á hann einu sinni enn, til að biðja um útflutninginn.
- **Hvelfing fyrir gögnin, eða pláss fyrir nýja.** Innflutningurinn skrifar allt í eina @doc(concepts.model, "hvelfingu"), annaðhvort hvelfingu sem þú átt þegar eða nýja sem hann býr til. Ókeypis leiðin takmarkar hversu marga tengiliði og hvelfingar aðgangur geymir, eins og @doc(reference.limits) listar. Ef skráin geymir fleiri tengiliði en leiðin leyfir, eða ný hvelfing færi yfir mörkin, neitar Monica að byrja og segir hvaða takmörk eru fyrir.

## Fluttu gögnin út úr Monica Classic

Monica Classic býður tvo útflutninga. Veldu **Flytja út sem JSON**. SQL-útflutningurinn er ætlaður fólki sem rekur Monica Classic á eigin netþjóni og Monica getur ekki lesið hann.

::::steps
:::step title="Opnaðu útflutningsskjáinn"
Skráðu þig inn í Monica Classic, opnaðu **Stillingar** og veldu síðan **Flytja út gögn**.
:::

:::step title="Biddu um JSON-útflutninginn"
Undir **Flytja út sem JSON**, veldu **Flytja út sem JSON**. Monica Classic segir **Útflutningurinn þinn hefur verið sendur inn** og útflutningurinn birtist undir **Síðustu útflutningar** sem **Sent inn**.

::screenshot{label="Skjárinn Flytja út gögn í Monica Classic, með hnöppunum Flytja út sem SQL og Flytja út sem JSON, og JSON-útflutning á lista sem Sent inn undir Síðustu útflutningar" src="1-classic.settings.export.webp"}
:::

:::step title="Bíddu eftir tölvupóstinum"
Það tekur nokkrar mínútur að útbúa skrána. Monica Classic sendir þér tölvupóst þegar hún er tilbúin.

::screenshot{label="Tölvupósturinn frá Monica Classic sem segir að gagnaútflutningurinn sé tilbúinn til niðurhals, með hnappnum Sækja útflutninginn" src="2-classic.email--export-ready.webp"}
:::

:::step title="Sæktu skrána"
Veldu **Sækja útflutninginn** í tölvupóstinum, eða **Sækja** við hlið útflutningsins á skjánum **Flytja út gögn**. Þú færð skrá sem endar á `.json`. Geymdu hana þar sem þú finnur hana.
:::
::::

:::warning
Skráin er ekki dulrituð. Hún geymir allt í Monica Classic aðgangnum þínum, svo hver sem kemst yfir hana getur lesið allt. Eyddu henni þegar innflutningnum er lokið.
:::

## Lestu skrána í Monicu

Monica les alla skrána fyrst og segir þér hvað hún geymir. Þetta skref skrifar ekkert.

::::steps
:::step title="Opnaðu Flytja inn"
Í Monicu skaltu opna stillingarnar og velja **Flytja inn**.
:::

:::step title="Veldu skrána"
Veldu `.json` skrána sem þú sóttir í **Skráin sem á að flytja inn** og veldu síðan **Lesa þessa skrá**. Monica biður fyrst um lykilorðið þitt eða aðgangslykil, því skráin geymir heilan aðgang. Skráin má vera allt að 512 MB.
:::

:::step title="Athugaðu hvað skráin geymir"
Skjárinn **Innflutningur frá Monica 4** opnast. Undir **Það sem skráin geymir** telur Monica hverja tegund af hlutum í skránni: tengiliði, áminningar, minnispunkta, athafnir, tengsl og svo framvegis. Þar sem eitthvað kemur ekki yfir segir talningin það við hliðina.

::screenshot{label="Skjárinn Innflutningur frá Monica 4, sem segir að skráin sé lesin, með Það sem skráin geymir sem listar fjölda tengiliða, áminninga, símtala, athafna, heimilisfanga, minnispunkta og annarra tegunda" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Ef Monica getur ekki lesið skrána segir hún hvers vegna og ekkert er skrifað. Algengasta ástæðan er skrá sem er ekki JSON-útflutningur úr Monica Classic, eins og SQL-útflutningurinn. Fluttu hana aftur út sem JSON og hladdu nýju skránni upp.

## Hvers vegna sumt kemur ekki yfir

Undir **Hvers vegna sumt kemur ekki yfir** gefur Monica ástæðuna og fjölda þeirra hluta sem hver ástæða nær yfir. Þær tvær sem þú sérð oftast eru þessar:

- **Sömu tengslin, séð frá hinni hliðinni, komu yfir einu sinni.** Monica Classic skráði hver tengsl tvisvar, einu sinni frá hvorri manneskju. Ross er foreldri Emmu og Emma er barn Ross: Monica skráir það einu sinni og það birtist á báðum síðum.
- **Ekkert af þessu tagi er geymt í hvelfingu.** Sumt tilheyrði Monica Classic aðgangnum fremur en fólkinu í honum, eins og aðrir notendur hans, breytingasaga hans og áminningarreglur hans. Monica hefur engan stað fyrir það í hvelfingu.

Lestu þennan lista áður en þú byrjar. Ef eitthvað sem þú lætur þig varða er á honum geturðu samt haldið skránni og ákveðið síðar.

## Veldu hvert hún fer

::::steps
:::step title="Veldu hvelfingu"
Undir **Hvert skráin fer**, í **Hvelfing**, láttu **Ný hvelfing** halda sér til að setja allt í hvelfingu út af fyrir sig og gefðu henni nafn í **Heiti nýju hvelfingarinnar**. Eða veldu hvelfingu sem þú átt þegar til að bæta fólkinu við hana.

::screenshot{label="Spjaldið Hvert skráin fer, með Ný hvelfing valda, nafnið Monica 4 fyrir nýju hvelfinguna, Enginn þeirra er ég valið undir Hver þessara tengiliða ert þú, geymslurýmið sem eftir er og hnappinn Hefja innflutninginn" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Segðu hver tengiliðanna er þú"
Í **Hver þessara tengiliða ert þú**, veldu tengiliðinn sem stendur fyrir þig í Monica Classic, ef hann er til. Sá tengiliður sameinast þér í hvelfingunni og ekkert sem þú hefur þegar skráð um þig er skrifað yfir. Annars skaltu velja **Enginn þeirra er ég**.
:::

:::step title="Byrjaðu innflutninginn"
Veldu **Hefja innflutninginn**. Monica sýnir framvinduna og skrifar skrána í hvelfinguna. Þú getur yfirgefið skjáinn: Monica sendir þér tölvupóst þegar því er lokið.
:::
::::

Þegar leiðin þín leyfir aðra hvelfingu er ný hvelfing öruggara val í fyrsta skipti. Allt úr Monica Classic helst saman og ef útkoman er ekki sú sem þú vildir geturðu eytt þeirri hvelfingu án þess að snerta nokkuð annað, eins og @doc(vaults.delete) útskýrir.

Ef þú vilt ekki halda áfram skaltu velja **Henda þessum innflutningi** neðst á skjánum. Skránni sem var hlaðið upp er eytt og ekkert var skrifað í neina hvelfingu. Skrá sem þú hvorki flytur inn né hendir er hent eftir sjö daga.

:::note
Ef þú flytur sömu skrána inn tvisvar varar Monica þig við því að hún hafi verið flutt inn áður. Að flytja hana inn aftur bætir við öðru eintaki af öllu sem hún geymir.
:::

## Athugaðu hvað kom yfir

Þegar innflutningnum er lokið segir skjárinn **Innflutningnum er lokið** og sýnir **Það sem kom yfir**, tegund fyrir tegund, með því sem kom yfir og því sem var sleppt.

::screenshot{label="Skjárinn Innflutningur frá Monica 4 þegar honum er lokið, með töflunni Það sem kom yfir sem listar fyrir hverja tegund hve margt kom yfir og hve mörgu var sleppt" src="5-settings.accountImports.show--finished.webp"}

Undir **Sleppt, og hvers vegna** listar Monica það sem kom ekki yfir, hvert með sinni ástæðu. Til dæmis er áminningu fyrir stakan dag sem er þegar liðinn sleppt, og eins myndum og skjölum þegar þessi Monica geymir ekki skrár.

Veldu **Opna hvelfinguna** til að sjá fólkið þitt. Þú finnur innflutninginn aftur hvenær sem er undir **Fyrri innflutningar**, á skjánum **Flytja inn**.

Ef þú stöðvar innflutning á meðan hann er í gangi, með **Stöðva innflutninginn**, fjarlægir Monica allt sem hún hafði skrifað til þess tíma og aðgangurinn þinn er eins og hann var áður en innflutningurinn hófst.

## Hvað á að gera næst

- Skoðaðu fólkið þitt í hvelfingunni, eins og @doc(contacts.list) sýnir.
- Ef sama manneskjan var þegar í Monicu finnur @doc(duplicates.review) hana fyrir þig.
- Lestu @doc(concepts.model) til að sjá hvernig fólkið sem þú komst með er skipulagt.
