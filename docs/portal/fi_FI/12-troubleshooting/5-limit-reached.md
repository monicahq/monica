---
id: troubleshoot.limit-reached
title: Törmäsin rajaan
description: Etsi raja, jonka Monica nimeää kieltäytyessään lisäämästä holvia, yhteystietoa tai tiedostoa, ja katso, mitä voit tehdä.
slug: tormasin-rajaan
section: vianmaaritys
last_updated: 2026-09-29
---

# Törmäsin rajaan

Monica kieltäytyy lisäämästä jotakin ja nimeää rajan. Useimmat rajat kuuluvat monicahq.comin ilmaiseen pakettiin. Instanssilla, jota joku ylläpitää omalla palvelimellaan, ei ole niistä yhtäkään, paitsi yhden tiedoston koko ja pyyntöjen tahti. @doc(reference.limits) listaa jokaisen luvun.

Mitään tililläsi jo olevaa ei poisteta, kun saavutat rajan. Monica vain kieltäytyy seuraavasta lisäyksestä.

## Ilmainen paketti kattaa 1 holvin

Yritit luoda toisen holvin. Monicahq.comin ilmainen paketti kattaa yhden. Hanki täysi käyttöoikeus asetustesi kohdasta **Laskutus** tai pidä kaikki nykyisessä holvissasi. @doc(vaults.introduction) selittää, milloin toisesta holvista on apua.

## Ilmainen paketti kattaa 30 yhteystietoa kaikissa holveissa yhteensä

Yritit lisätä yhteystiedon ilmaisen paketin yli. Puutteellisia yhteystietoja ja sinua esittävää yhteystietoa ei lasketa. Voit:

- hankkia täyden käyttöoikeuden asetustesi kohdasta **Laskutus**;
- lisätä jonkun sen sijaan @doc(contacts.add, "puutteellisena yhteystietona"), kun nimi riittää;
- yhdistää kahdesti tallennetut ihmiset, kuten @doc(duplicates.merge) näyttää.

## Tämä tiedosto ylittäisi tilille sallitun tallennustilan.

Valokuvat ja tiedostot lasketaan tilisi tallennustilaan: ilmaisessa paketissa 100 Mt ja täydellä käyttöoikeudella enemmän. Poista valokuvat tai tiedostot, joita et enää tarvitse, tai hanki täysi käyttöoikeus.

## Tiedosto on liian suuri

Yksittäinen tiedosto voi olla oletuksena enintään 10 Mt ja ihmisen valokuva enintään 5 Mt. Pienennä tiedostoa ennen sen lataamista.

## Liikaa Pyyntöjä

Skripti, puhelin tai avustaja lähetti puolestasi yli 60 pyyntöä minuutissa. API ja puhelinsynkronointi jakavat tämän sallitun määrän. Odota minuutti ja hidasta sitten skriptiä. [API-viite](/docs/api) selittää, miten pyynnöt tahdistetaan.

## Kun luvut ovat erilaiset

Monicaasi ylläpitävä voi asettaa muita rajoja. Kun hän tekee niin, näkemäsi viesti kertoo sinuun sovellettavan luvun.
