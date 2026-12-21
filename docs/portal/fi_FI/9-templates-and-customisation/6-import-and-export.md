---
id: templates.import-export
title: Jaa malli tiedostona
description: Vie malli tai yksi osio tiedostona ja tuo se toiselle tilille tai toiseen instanssiin.
slug: jaa-malli-tiedostona
section: mallit-ja-mukauttaminen
last_updated: 2026-12-20
---

# Jaa malli tiedostona

Vie malli tai yksittäinen osio tiedostona ja tuo se toiselle tilille, monicahq.comissa tai millä tahansa muulla instanssilla. Käytä sitä siirtääksesi tekemäsi mallin uudelle tilille, antaaksesi sen yhdelle ihmiselle tai säilyttääksesi kopion rakenteesta, jonka saaminen kohdalleen vei aikaa.

## Mitä tiedostossa on

Tiedostossa on vain rakenne: jokainen sivu, osio ja kenttä siinä järjestyksessä, jonka olet asettanut, sekä arvolistat, joista kentät valitsevat. Siinä ei koskaan ole yhteystietoja, muistiinpanoja, muistutuksia, tiedostoja tai kuvia. Kenttä nimeltä **Lempinimi** viedään, mutta siihen kirjoittamiasi lempinimiä ei.

:::note
Nimikkeet kulkevat mukana. Jos nimesit kentän jonkun mukaan, nimeä se uudelleen ennen kuin tiedosto lähtee.
:::

## Vie malli

Voit viedä vain mallin, jolla on julkaistu versio.

::::steps
:::step title="Avaa jakonäyttö"
Avaa malli asetuksissasi, avaa kohdan **Luo uusi versio** valikko ja valitse **Jaa markkinapaikalla**, jonka nimi on **Vie malli**, kun markkinapaikka ei ole avoinna tililläsi. Näyttö **Jaa Ystävät**, jossa on mallisi nimi, tarjoaa kaksi tapaa jakaa.
:::

:::step title="Avaa tiedosto"
Valitse kohdassa **Vie tiedosto** **Katso mitä sisällä on** lukeaksesi tiedoston ensin tai **Vie malli** mennäksesi suoraan siihen.

::screenshot{label="Perusyhteystiedon Jaa-näyttö, jossa Vie tiedosto, Julkaise markkinapaikalle ja Mikä ei koskaan lähde, kummassakin tapauksessa" src="1-settings.templateShare.index.webp"}
:::

:::step title="Säilytä se"
Valitse **Lataa tiedosto** tallentaaksesi sen tai **Kopioi leikepöydälle**.
:::
::::

Tiedosto on JSON-tiedosto, joka on nimetty mallin ja sen version mukaan, kuten `ystavat-v1.json`.

## Vie yksi osio

Julkaistu osio voi kulkea yksinään lisättäväksi malliin, joka jollakulla jo on. Valitse rakentimessa osion kohdalla **Jaa tämä osio** ja vie se samalla tavalla.

## Tuo malli

::::steps
:::step title="Avaa tuontinäyttö"
Valitse kohdassa **Mallit** **Tuo tiedosto**.
:::

:::step title="Liitä tiedosto"
Avaa `.json`-tiedosto tekstieditorissa, kopioi se kokonaan ja liitä se kohtaan **Tiedosto** uloimmat aaltosulkeet mukaan lukien.

::screenshot{label="Tuo malli -näyttö, jossa on laatikko tiedoston liittämistä varten ja painike Tarkista tämä tiedosto" src="2-settings.templateImport.new.webp"}
:::

:::step title="Tarkista se"
Valitse **Tarkista tämä tiedosto**. Monica lukee sen tuomatta mitään ja sanoo joko **Tämän tiedoston voi tuoda**, ja näyttää nimen, jonka se saa, sen rakenteen ja arvolistat, jotka se tuo mukanaan, tai **Tätä tiedostoa ei voi tuoda**, ja syyn.
:::

:::step title="Tuo se"
Valitse **Tuo se luonnoksena**.
:::
::::

Monica sanoo **Malli on tuotu.** Se saapuu luonnoksena, eikä yhteystiedoille tarjota mitään, ennen kuin julkaiset sen, kuten sivu @doc(templates.change) näyttää. Tuominen ei koskaan koske yhteystietoon, joka sinulla jo on.

## Kun tiedosto kohtaa sen, mitä sinulla jo on

- **Nimi** säilyy sellaisenaan, vaikka sinulla olisi jo samanniminen malli. Tunnisteeseen lisätään numero, jos se on varattu, kuten `ystavat-2`.
- **Arvolista**, joka sinulla jo on samalla avaimella, käytetään uudelleen sen sijaan, että se luotaisiin kahdesti.
- **Profiilityyppi**, joka sinulla jo on, käytetään uudelleen. Puuttuva luodaan.
- **Osiot** luodaan aina uusina.

## Tuo yksi osio

Osio tuodaan luonnoksen sivulle. Avaa luonnos rakentimessa, siirry sivulle, jolle osio kuuluu, ja valitse **Tuo osio**. Loppu toimii kuten mallin kohdalla: liitä, tarkista ja valitse sitten **Laita se tälle sivulle**. Se päätyy sivun loppuun.

## Seuraavat vaiheet

- Lue @doc(marketplace.overview) jakamisesta kaikkien kanssa.
