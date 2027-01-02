---
id: reference.limits
title: Rajat ja oletukset
description: Katso jokainen luku, jonka kanssa Monica toimii, esimerkiksi salasanan pituus, linkkien kestot ja tallennustila, ja kuka voi muuttaa kutakin.
slug: rajat-ja-oletukset
section: viite
last_updated: 2026-12-20
---

# Rajat ja oletukset

Jokainen luku, jonka kanssa Monica toimii. **Kuka voi muuttaa sen** kertoo, onko se kaikkialla sama vai asettaako sen Monicasi ylläpitäjä, joko ylläpitäjän asetusnäkymässä tai instanssin ympäristöasetuksissa. Kun näkymä tai sähköposti ilmoittaa luvun, kyseinen luku on se, joka koskee sinua.

## Kirjautuminen

| Mitä | Oletus | Kuka voi muuttaa sen |
| --- | --- | --- |
| Salasana | Vähintään 12 merkkiä, isoja ja pieniä kirjaimia, numero ja symboli, eikä tietovuodosta tuttu. Vähintään 8 merkkiä instanssissa, joka ei ole tuotantokäytössä | Kiinteä |
| Muista minut | 400 päivää | Ylläpitäjä |
| Kirjautumislinkki | Toimii kerran, 5 minuuttia | Ylläpitäjä, joka voi myös poistaa linkit käytöstä |
| Linkki uuden salasanan valitsemiseksi | Toimii 60 minuuttia, yksi uusi linkki minuutissa | Kiinteä |
| Linkki sähköpostiosoitteesi vahvistamiseksi | Toimii 60 minuuttia | Kiinteä |
| Vääriä salasanoja ennen taukoa | 5 samalle osoitteelle samasta paikasta | Kiinteä |
| Pyynnöt linkille, uudelle salasanalle, vahvistukselle tai kaksivaiheisen tunnistuksen koodille | 6 minuutissa | Kiinteä |
| Palautuskoodit | 8 koodia, 10 merkkiä, kukin kerran | Kiinteä |
| Sen vahvistaminen, että se olet sinä, ennen arkaluonteista muutosta | Kestää 3 tuntia | Instanssin ympäristöasetukset |

## Ilmainen paketti palvelussa monicahq.com

| Mitä | Oletus | Kuka voi muuttaa sen |
| --- | --- | --- |
| Holvit | 1 | Ylläpitäjä |
| Yhteystiedot, kaikissa holveissa yhteensä | 30, ilman puutteellisia yhteystietoja ja sinua edustavaa yhteystietoa | Ylläpitäjä |
| Tallennustila | 100 Mt | Ylläpitäjä |
| Tallennustila täydellä käyttöoikeudella | 10 Gt | Ylläpitäjä |

Instanssissa, jota joku ylläpitää omalla palvelimellaan, näitä rajoja ei ole.

## Tiedostot ja kuvat

| Mitä | Oletus | Kuka voi muuttaa sen |
| --- | --- | --- |
| Yksi tiedosto | Enintään 10 Mt | Ylläpitäjä |
| Henkilön tai oma kuvasi | JPEG, PNG tai WebP, enintään 5 Mt | Kiinteä |
| Kuvakenttään lisätty kuva | Säilytetään sellaisena kuin ladattiin. Sen voi pienentää asetettuun kokoon ja tallentaa WebP-muotoon | Instanssin ympäristöasetukset |
| Tietueestaan irrotettu tiedosto | Säilytetään 30 päivää ennen poistamista | Ylläpitäjä |

## Muistutukset ja ilmoitukset

| Mitä | Oletus | Kuka voi muuttaa sen |
| --- | --- | --- |
| Etukäteen suunnitellut päivämäärät | 90 päivää | Ylläpitäjä |
| Erääntyvän tarkistaminen | 5 minuutin välein | Kiinteä |
| Ilmoituksen toimitusyritykset | 3 | Ylläpitäjä |
| Epäonnistumiset ennen kuin kanava kytketään pois päältä | 5 peräkkäin | Ylläpitäjä |
| Koodi puhelinnumeron varmistamiseksi | 6 numeroa, kestää 10 minuuttia, 5 yritystä, 3 lähetystä | Instanssin ympäristöasetukset |
| Sovelluksessa säilytettävät ilmoitukset | 12 kuukautta | Ylläpitäjä |
| Toistuvan muistutuksen väli | Enintään 99 viikkoa, kuukautta tai vuotta | Kiinteä |

## Jakaminen

| Mitä | Oletus | Kuka voi muuttaa sen |
| --- | --- | --- |
| Milloin jakolinkki lakkaa toimimasta | 7 päivän, 30 päivän tai 3 kuukauden kuluttua, tai ei koskaan | Kiinteä |
| Jakolinkin käyntikerrat | Säilytetään pysyvästi | Instanssin ympäristöasetukset |

## Komentosarjat, puhelimet ja avustajat

| Mitä | Oletus | Kuka voi muuttaa sen |
| --- | --- | --- |
| API- ja puhelinsynkronointipyynnöt | 60 minuutissa henkilöä kohden, jaettuna | Kiinteä |
| Tekoälyavustajan pyynnöt | 60 minuutissa jokaista API-avainta tai yhdistettyä avustajaa kohden palvelussa monicahq.com, ei rajaa instanssissa, jota joku muu ylläpitää | Instanssin ympäristöasetukset |
| Kohteita sivulla API:ssa | 25, ja enintään 100 | Ylläpitäjä |
| API-avaimet | Eivät vanhene koskaan | Kiinteä |

## Kielet

Monica on saatavilla 33 kielellä. Katso @doc(account.preferences).
