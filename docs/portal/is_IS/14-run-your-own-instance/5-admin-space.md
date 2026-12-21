---
id: admin.overview
title: Til hvers stjórnendasvæðið er
description: Skildu hvað stjórnandi getur gert á stjórnendasvæðinu, hvað hvert svæði geymir, hvað er utan seilingar og hvernig hver aðgerð er skráð.
slug: til-hvers-stjornendasvaedid-er
section: rekstur-eigin-uppsetningar
last_updated: 2026-12-20
---

# Til hvers stjórnendasvæðið er

Stjórnendasvæðið er þar sem þú hugar að uppsetningunni í heild: aðgöngunum á henni, því sem fólk sendir inn, stillingum hennar og skrá hennar yfir ákvarðanir. Þessi síða útskýrir hvað hvert svæði gerir og hvað stjórnandi getur aldrei gert.

*Fyrir stjórnendur uppsetningar.*

## Uppsetningin, ekki hvelfingarnar

Allir á Monicu hafa sinn eigin aðgang og það sem þeir geyma í honum tilheyrir þeim einum. Stjórnandi hefur eitt hlutverk til viðbótar við eigin aðgang: að stjórna uppsetningunni. Það er eina aukna hlutverkið sem Monica hefur.

Þú ferð inn með hnappnum **Stjórnendasvæði** í efri stikunni og aftur í þinn eigin aðgang með **Yfirgefa stjórnendasvæðið**. Á meðan þú ert inni minnir borði þig á: „Þú ert að skoða uppsetninguna, ekki þinn eigin aðgang. Allt sem þú breytir hér gildir um alla aðganga í uppsetningunni.“

Til að komast inn í fyrsta sinn, sjá @doc(admin.first-administrator).

## Svæðin

Stjórnendasvæðið opnast á **Yfirlit**. Það telur það sem uppsetningin geymir frá því hún var sett upp (aðganga, fólk, hvelfingar, tengiliði, geymslu og sendan tölvupóst), hversu margar innsendingar á markaðstorgið bíða ákvörðunar, hversu margir skráðu sig inn eða stofnuðu aðgang nýlega, og hvað varð um tölvupóstinn sem uppsetningin sendi: afhentur, skilaði sér ekki, merktur sem ruslpóstur eða enn á leiðinni. **Telja aftur** endurnýjar tölurnar.

Hin svæðin eru flokkuð eftir því sem þú gerir þar.

**Til afgreiðslu** geymir það sem bíður ákvörðunar:

- **Yfirferð markaðstorgs**: sniðmátin sem fólk sendi á @doc(marketplace.overview, "markaðstorgið") og þú samþykkir eða hafnar. Sjá @doc(admin.moderation).
- **Skýrslur frá aðstoðarmönnum**: vandamál sem gervigreindaraðstoðarmenn rákust á við vinnu í aðgangi einhvers, hvert með því sem var beðið um og lagfæringunni sem aðstoðarmaðurinn leggur til.
- **Biðlisti**: netföngin sem gestir skildu eftir til að bíða eftir aðgangi meðan skráning er lokuð. Þegar einhver er tekinn inn fær viðkomandi tölvupóst með tengli til að búa til aðganginn sinn.

**Fólk** geymir hverjir eru á uppsetningunni:

- **Aðgangar**: flettu upp aðgangi, breyttu mörkum hans, gerðu hann óvirkan eða eyddu honum. Sjá @doc(admin.accounts).
- **Stjórnendur**: allir sem ná til stjórnendasvæðisins, og staðurinn til að veita eða draga til baka þann aðgang.

**Uppsetning** geymir hvernig uppsetningin keyrir:

- **Stillingar þjónustunnar**: það sem stýrir uppsetningunni, breytt án þess að snerta netþjóninn. Sjá @doc(admin.configuration).
- **Leitarvél**: hvaða leitarvél uppsetningin notar, hvort hún svarar og hvað hver vísir geymir.
- **Greiðslur**: hvort uppsetningin getur tekið við greiðslu í gegnum Stripe og hvað innheimta hefur skilað. Uppsetning sem er rekin á eigin netþjóni tekur ekki við greiðslum, svo skjárinn hefur ekkert að sýna þar.
- **Eiginleikarofar**: eiginleikar sem eru enn í smíðum, kveikt á fyrir alla aðganga eða fyrir einn. Sjá @doc(admin.flags).
- **Stjórnendaannáll**: skráin yfir allt sem er gert á stjórnendasvæðinu.

@doc(admin.other-areas) fjallar um svæðin sem hafa enga eigin síðu.

## Svæði sem birtast aðeins þegar kveikt er á þeim

Tvö svæði eru fjarverandi þar til eiginleikinn á bak við þau er virkur. Slökkt er á báðum sjálfgefið.

- **Beiðnir um aðstoð** birtist undir **Til afgreiðslu** þegar fólk má skrifa til stjórnenda innan úr Monicu. Þú lest hverja beiðni þar og svarar henni. Kveikt er á því með `MONICA_SUPPORT_ENABLED`.
- **Endurgjöf um breytingaskrá** birtist þegar uppsetningin sýnir Nýjungar. Það geymir athugasemdirnar og atkvæðin sem fólk skildi þar eftir. Kveikt er á því með `MONICA_CHANGELOG_ENABLED`, eða af **Stillingar þjónustunnar**.

Á meðan slökkt er á öðru þeirra svara skjáir þess „fannst ekki“, jafnvel stjórnanda. @doc(hosting.configuration) telur upp báðar stillingarnar.

## Hvað stjórnandi getur aldrei gert

Monica lofar fólki að það sem það skráir um líf sitt haldist þeirra. Stjórnendasvæðið er byggt í kringum það loforð.

- Lesið það sem er inni í hvelfingu. Þú sérð hvað aðgangur er: hverjir eru á honum, hvernig þeir skrá sig inn, hversu margar hvelfingar og tengiliði hann geymir, hversu mikið geymslupláss hann notar. Þú sérð aldrei tengilið, minnispunkt, reit eða skrá sem er geymd í hvelfingu og enginn skjár vísar á slíkt. Það sem nær til þín er það sem manneskja valdi að senda: texti og skrár í beiðni um aðstoð, og skýrsla frá aðstoðarmanni, sem aðstoðarmaðurinn orðar án nafna eða smáatriða úr hvelfingunni.
- Skráð þig inn sem einhver annar. Stjórnendasvæðið hefur enga leið til að koma fram sem önnur manneskja eða opna aðgang hennar.
- Veitt sjálfum þér aðgang eða tekið hann af sjálfum þér. Aðgangur kemur frá öðrum stjórnanda eða úr skipanalínunni og aðeins annar stjórnandi getur dregið hann til baka.
- Gert þinn eigin aðgang óvirkan eða eytt honum héðan. Það kemur í veg fyrir að stjórnandi læsi sig óvart úti.
- Breytt skránni. Engri færslu í stjórnendaannálnum er hægt að breyta eða eyða.

@doc(concepts.privacy) útskýrir sömu mörk frá sjónarhorni fólksins sem notar uppsetninguna þína.

## Hver kemst þangað

Aðeins stjórnandi sem getur skráð sig inn. Fyrir alla aðra svarar hvert vistfang stjórnendasvæðisins „fannst ekki“, rétt eins og það væri ekki til: gestur, manneskja með venjulegan aðgang og stjórnandi þar sem aðgangur var gerður óvirkur.

Sumar breytingar biðja þig um að staðfesta að þetta sért þú fyrst, með lykilorði, aðgangslykli eða tengli sem er sendur í tölvupósti, því þær ná til allra aðganga: að breyta stillingu uppsetningar, að kveikja á rofa fyrir alla aðganga og að endurbyggja leitarvísi.

## Stjórnendaannállinn

Sérhver aðgerð sem er gerð á stjórnendasvæðinu er skráð í **Stjórnendaannáll**, nýjast fyrst, með því hver gerði hana og hvenær. Færslurnar eru flokkaðar eftir dögum. Þú getur þrengt skrána að einum stjórnanda og síða aðgangs hefur hnapp, **Skoða annálinn fyrir þennan aðgang**, sem þrengir hana að þeim aðgangi.

Annállinn skráir:

- að samþykkja eða hafna innsendingu á markaðstorgið;
- að gera aðgang óvirkan, virkja hann aftur eða eyða honum, og að breyta geymslumörkum hans eða ævilöngum aðgangi;
- að veita eða draga til baka stjórnendaaðgang, einnig úr skipanalínunni;
- að breyta stillingu uppsetningar eða setja hana til baka, og að skrá Telegram-vélmennið;
- að skipta um stöðu rofa, fyrir einn aðgang eða alla aðganga;
- að hefja endurbyggingu leitarvísis og að lesa Stripe-vörulistann aftur;
- að svara beiðni um aðstoð, breyta stöðu hennar eða skilja eftir minnispunkt á henni;
- að yfirfara, fela eða svara athugasemd við Nýjungar;
- að breyta stöðu skýrslu frá aðstoðarmanni eða skilja eftir minnispunkt á henni.

Þegar aðgangi er eytt geymir annállinn aðgangsnúmer hans og ekkert annað um hver átti hann.

:::note
Færslurnar eru skrifaðar í bakgrunni, af biðraðarvinnslunni. Ef ný aðgerð birtist ekki í annálnum skaltu athuga hvort vinnslan keyrir.
:::
