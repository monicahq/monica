---
id: hosting.introduction
title: Rekstur eigin uppsetningar
description: Lærðu úr hverju uppsetning á Monicu er gerð, hvað breytist þegar þú keyrir þína eigin og hvaða síðu á að lesa fyrir hvert verk.
slug: rekstur-eigin-uppsetningar
section: rekstur-eigin-uppsetningar
last_updated: 2026-12-06
---

# Rekstur eigin uppsetningar

Monica er opinn hugbúnaður og þú getur keyrt afrit af henni á þínum eigin netþjóni. Það afrit kallast uppsetning. Þessar síður eru fyrir þann sem rekur eina slíka.

*Fyrir rekstraraðila uppsetningar sem er rekin á eigin netþjóni.*

## Sama varan, án takmarkana

Uppsetning sem þú keyrir er sama Monica og monicahq.com. Enginn eiginleiki er geymdur fyrir hýstu útgáfuna og öll þessi handbók gildir um fólkið sem notar uppsetninguna þína.

Það sem breytist eru takmörkin. Þegar uppsetning hefur verið lýst sem rekin á eigin netþjóni hefur aðgangur á henni engin takmörk á hvelfingar, tengiliði eða geymslupláss, ekkert er boðið til sölu og gervigreindaraðstoðarmenn eru ekki hægðir á. @doc(reference.limits) telur upp hverja tölu og segir hverjum þeirra þú getur breytt.

:::note
Uppsetning er ekki rekin á eigin netþjóni fyrr en þú segir það með því að stilla `MONICA_SELF_HOSTED` á `true`. Án þess gilda takmörk fríu leiðarinnar á monicahq.com um alla aðganga. Sjá @doc(hosting.configuration).
:::

## Tvö hlutverk

Þessar síður tala til tveggja manneskja sem eru oft sú sama.

- **Rekstraraðilinn** rekur netþjóninn: setur Monicu upp, stillir umhverfi hennar, heldur henni gangandi og tekur afrit.
- **Stjórnandinn** er með aðgang á uppsetningunni og hefur stjórnandaaðgang. Hann vinnur í stjórnunarsvæðinu, inni í Monicu, og þarf aldrei skel.

Hver síða segir undir fyrstu málsgrein fyrir hvort þeirra hún er skrifuð.

## Úr hverju uppsetning er gerð

- **Vefforritið.** Monica sjálf, skrifuð í PHP, sem svarar í vafranum, API og símunum sem samstillast við hana.
- **Gagnagrunnur.** SQLite, MySQL, MariaDB eða PostgreSQL. Hann geymir allt sem fólk skráir.
- **Biðraðarvinnsla.** Ferli sem vinnur verk í bakgrunni, svo sem að senda tölvupóst, svo enginn bíði eftir því á skjá.
- **Tímasetjari.** Ferli sem ræsir verk á ákveðnum tímum. Hann skilar tilkynningum sem eru á gjalddaga á fimm mínútna fresti og tekur til á hverri nóttu.
- **Útsendur tölvupóstur.** Monica sendir innskráningartengla, öryggistilkynningar og áminningar í tölvupósti. Þar til þú stillir póstþjónustu skrifar hún hvern tölvupóst í annálinn sinn og sendir ekkert.
- **Skráageymsla.** Skrárnar og myndirnar sem fólk hengir við, á diski netþjónsins sjálfgefið, eða í geymslu sem er samhæfð við S3.
- **Leitarvél.** Valfrjáls. Án hennar leitar Monica í eigin gagnagrunni.

## Leyfið

Monica er gefin út undir GNU Affero General Public License, útgáfu 3 eða nýrri (`AGPL-3.0-or-later`). Þú mátt keyra hana, kynna þér hana og breyta henni. Ef þú leyfir öðrum að nota útgáfu sem þú breyttir fer leyfið fram á að þú bjóðir þeim frumkóða breytinganna. Allur textinn er í skránni `LICENSE.md` í hugbúnaðarsafninu.

## Settu upp þína uppsetningu

1. @doc(hosting.configuration). Allar stillingar sem þú gefur Monicu í gegnum umhverfið.
2. @doc(hosting.install). Settu upp með Docker Compose eða úr frumkóða.

## Stjórnaðu uppsetningunni

3. @doc(admin.first-administrator). Enginn er stjórnandi fyrr en þú nefnir einn.
4. @doc(admin.overview). Hvað stjórnandi getur gert og hvað hann getur aldrei.
5. @doc(admin.configuration). Breyttu stillingu án þess að snerta netþjóninn.
6. @doc(admin.accounts). Geymslupláss, aðgangur, óvirkjun og eyðing.
7. @doc(admin.moderation). Yfirfarðu það sem fólk sendir inn á markaðstorgið.
8. @doc(admin.flags). Ákveddu hverjir sjá eiginleika sem enn er í smíðum.
9. @doc(admin.other-areas). Beiðnir um aðstoð, skýrslur frá aðstoðarmönnum, endurgjöf um breytingaskrá og innheimta.

:::note
Þessi hluti er enn í smíðum. Hann nær ekki enn yfir tölvupóst, skráageymslu, innskráningarleiðir, leit, afrit, uppfærslur og vöktun.
:::
