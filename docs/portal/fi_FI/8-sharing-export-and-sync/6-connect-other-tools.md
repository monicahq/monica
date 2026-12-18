---
id: integrations.overview
title: Yhdistä Monica muihin työkaluihin
description: Valitse puhelinsynkronoinnin, API:n ja tekoälyavustajan välillä, jotta muut ohjelmat pääsevät tietoihisi.
slug: yhdista-monica-muihin-tyokaluihin
section: jakaminen-vienti-ja-synkronointi
last_updated: 2026-12-18
---

# Yhdistä Monica muihin työkaluihin

Monica tarjoaa kolme tapaa, joilla muut ohjelmat pääsevät tallentamiisi tietoihin. Ne eroavat siinä, kuka niitä käyttää ja mitä ne voivat tehdä. Alla linkitetyt oppaat sisältävät yksityiskohdat, ja tämä sivu auttaa valitsemaan.

## Puhelimesi ja tietokoneesi: CardDAV ja CalDAV

Käytä tätä, kun haluat nähdä Monican yhteystiedot jo käyttämissäsi yhteystieto- ja kalenterisovelluksissa.

- **Yhteystiedot** synkronoidaan molempiin suuntiin. Jokainen holvi näkyy osoitekirjana. Puhelimeesi lisäämäsi henkilö ilmestyy Monicaan, ja Monicassa tehty muutos tavoittaa puhelimesi.
- **Kalenterit** ovat vain luku -tilassa. Jokainen holvi tarjoaa kalenterin toistuvista päivistään, kuten syntymäpäivistä, sekä listan vastausta odottavista muistutuksista tehtävälistoja tukeville sovelluksille.

Ota se käyttöön ohjeella [CardDAV ja CalDAV](/docs/carddav).

## Omat skriptisi: API

Käytä tätä, kun kirjoitat ohjelman, joka lukee tai muuttaa tietojasi, esimerkiksi tuodaksesi ihmisiä toisesta järjestelmästä. API vastaa JSON-muodossa, ja skripti kirjautuu API-avaimella, jonka luot asetuksissasi. Avain yltää arkaluonteisiksi merkittyihin kenttiin vain, jos valitset avainta luodessasi **Anna tämän avaimen lukea arkaluonteisiksi merkittyjen kenttien arvot**, kuten @doc(security.api-keys) näyttää.

Lue [API-viite](/docs/api).

## Tekoälyavustaja: MCP

Käytä tätä, kun haluat avustajan, kuten Clauden tai ChatGPT:n, etsivän ihmisiä, lisäävän heitä tai muokkaavan malleja keskustelussa. Avustaja yhdistää API-avaimella tai kirjautumalla Monicaan puolestasi. Voit katkaista avustajan yhteyden asetuksistasi milloin tahansa.

monicahq.comissa Claudella ja ChatGPT:llä on kummallakin virallinen Monica-lisäosa: avaa [Clauden lisäosa](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) tai [ChatGPT:n lisäosa](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), yhdistä se ja kirjaudu Monica-tilillesi. API-avainta ei tarvita. Lisäosat yltävät vain monicahq.comiin. Instanssissa, jota joku ylläpitää omalla palvelimellaan, lisää Monica avustajaan mukautettuna liittimenä, kuten MCP-opas näyttää.

Seuraa [MCP-opasta](/docs/mcp).

## Mikä kaikilla kolmella on yhteistä

- **Ne toimivat sinuna.** Kaikki, mitä puhelin, skripti tai avustaja tekee, tehdään sinun nimissäsi, samoilla säännöillä kuin käyttämissäsi näytöissä.
- **Ne yltävät vain tiliisi.** Avain tai yhteys ei koskaan yllä kenenkään muun tietoihin.
- **Niillä on pyyntörajat.** API ja CardDAV hyväksyvät yhteensä 60 pyyntöä minuutissa henkilöä kohden. monicahq.comissa avustajalla on oma rajansa, 60 pyyntöä minuutissa. Instanssi, jota joku ylläpitää omalla palvelimellaan, ei aseta avustajille rajaa.

## Mikä kannattaa valita

| Haluat | Käytä |
| --- | --- |
| Nähdä Monican yhteystiedot puhelimessasi | CardDAV |
| Nähdä syntymäpäivät kalenterisovelluksessasi | CalDAV |
| Tuoda ihmisiä toisesta järjestelmästä kerran | API |
| Kysyä yhteystiedoistasi tavallisin sanoin | MCP |
| Antaa yksi yhteystieto jollekulle | Ei kumpaakaan: @doc(export.vcard, "vie vCard") tai @doc(sharing.create-link, "jaa linkki") |
