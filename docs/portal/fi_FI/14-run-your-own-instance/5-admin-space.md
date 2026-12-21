---
id: admin.overview
title: Mihin ylläpitoaluetta käytetään
description: Ymmärrä, mitä ylläpitäjä voi tehdä ylläpitoalueella, mitä kukin alue sisältää, mikä jää ulottumattomiin ja miten jokainen toimenpide kirjataan.
slug: mihin-yllapitoaluetta-kaytetaan
section: yllapida-omaa-instanssia
last_updated: 2026-12-20
---

# Mihin ylläpitoaluetta käytetään

Ylläpitoalue on paikka, jossa huolehdit instanssista kokonaisuutena: sen tileistä, siitä mitä ihmiset lähettävät, sen asetuksista ja päätöstensä kirjauksesta. Tämä sivu selittää, mitä kukin alue tekee ja mitä ylläpitäjä ei voi koskaan tehdä.

*Instanssin ylläpitäjille.*

## Instanssi, ei holvit

Jokaisella Monican käyttäjällä on oma tilinsä, ja se, mitä he siinä säilyttävät, on vain heidän. Ylläpitäjällä on oman tilinsä lisäksi yksi lisävaltuus: instanssin hallinta. Se on ainoa erityinen valtuus, joka Monicassa on.

Pääset sisään yläpalkin **Ylläpitoalue**-painikkeella ja palaat omalle tilillesi painikkeella **Poistu ylläpitoalueelta**. Kun olet sisällä, banneri muistuttaa: ”Katselet asennusta, et omaa tiliäsi. Kaikki täällä tekemäsi muutokset koskevat jokaista asennuksen tiliä.”

Ensimmäistä kertaa sisään pääsemiseksi katso @doc(admin.first-administrator).

## Alueet

Ylläpitoalue avautuu **Yleiskatsaus**-näkymään. Se laskee, mitä instanssi sisältää perustamisestaan lähtien (tilit, ihmiset, holvit, yhteystiedot, tallennustila ja lähetetyt sähköpostit), kuinka moni markkinapaikan ehdotus odottaa päätöstä, kuinka moni on kirjautunut tai rekisteröitynyt viime aikoina ja mitä instanssin lähettämille sähköposteille tapahtui: toimitettu, palautunut, merkitty roskapostiksi tai vielä matkalla. **Laske uudelleen** päivittää luvut.

Muut alueet on ryhmitelty sen mukaan, mitä niissä tehdään.

**Käsiteltävät** sisältää sen, mikä odottaa päätöstä:

- **Markkinapaikan tarkistus**: mallit, jotka ihmiset ehdottivat @doc(marketplace.overview, "markkinapaikalle") ja jotka sinä hyväksyt tai hylkäät. Katso @doc(admin.moderation).
- **Agenttiraportit**: ongelmat, joita tekoälyagentit kohtasivat työskennellessään jonkun tilillä, kukin tietoineen siitä, mitä pyydettiin, ja korjauksesta, jota agentti ehdottaa.
- **Jonotuslista**: osoitteet, jotka vierailijat ovat jättäneet odottaakseen tiliä, kun rekisteröityminen on suljettu. Kun päästät yhden sisään, hän saa sähköpostin, jossa on linkki tilin luomiseen.

**Ihmiset** sisältää sen, ketä instanssissa on:

- **Tilit**: etsi tili, muuta sen rajoja, poista se käytöstä tai poista se. Katso @doc(admin.accounts).
- **Ylläpitäjät**: kaikki, jotka pääsevät ylläpitoalueelle, ja paikka tuon pääsyn myöntämiseen tai peruuttamiseen.

**Asennus** sisältää sen, miten instanssi toimii:

- **Instanssin asetukset**: se, mikä hallitsee instanssia, muutettuna koskematta palvelimeen. Katso @doc(admin.configuration).
- **Hakukone**: mitä hakukonetta instanssi käyttää, vastaako se ja mitä kukin indeksi sisältää.
- **Laskutus**: voiko instanssi ottaa maksun Stripen kautta ja mitä laskutus on tuonut. Itse isännöity instanssi ei ota maksuja, joten näkymällä ei ole siellä mitään näytettävää.
- **Ominaisuusliput**: ominaisuudet, jotka ovat vielä työn alla, kytkettynä päälle kaikille tileille tai yhdelle. Katso @doc(admin.flags).
- **Ylläpitäjäloki**: kirjaus kaikesta, mitä ylläpitoalueella on tehty.

@doc(admin.other-areas) käsittelee alueet, joilla ei ole omaa sivua.

## Alueet, jotka näkyvät vain kun ne on kytketty päälle

Kaksi aluetta puuttuu, kunnes niiden takana oleva ominaisuus on päällä. Molemmat ovat oletuksena pois päältä.

- **Tukipyynnöt** näkyy kohdassa **Käsiteltävät**, kun ihmiset voivat kirjoittaa ylläpitäjille Monican sisältä. Luet siellä jokaisen pyynnön ja vastaat siihen. Se kytketään päälle asetuksella `MONICA_SUPPORT_ENABLED`.
- **Muutoslokin palaute** näkyy, kun instanssi näyttää Uutta-sivun. Se sisältää kommentit ja äänet, jotka ihmiset jättivät sinne. Se kytketään päälle asetuksella `MONICA_CHANGELOG_ENABLED` tai näkymästä **Instanssin asetukset**.

Kun jompikumpi on pois päältä, sen näkymät vastaavat ”Ei Löytynyt”, vaikka ylläpitäjälle. @doc(hosting.configuration) listaa molemmat asetukset.

## Mitä ylläpitäjä ei voi koskaan tehdä

Monica lupaa ihmisille, että se, mitä he kirjaavat elämästään, pysyy heidän omanaan. Ylläpitoalue on rakennettu tuon lupauksen ympärille.

- Lukea sitä, mitä holvin sisällä on. Näet, mikä tili on: ketä siinä on, miten he kirjautuvat, kuinka monta holvia ja yhteystietoa se sisältää ja kuinka paljon tallennustilaa se käyttää. Et koskaan näe holviin tallennettua yhteystietoa, muistiinpanoa, kenttää tai tiedostoa, eikä mikään näkymä linkitä sellaiseen. Se, mikä sinulle päätyy, on se, minkä henkilö päätti lähettää: tukipyynnön teksti ja tiedostot sekä agenttiraportti, jonka agentti sanoittaa ilman holvin nimiä tai tietoja.
- Kirjautua sisään jonkun toisen nimissä. Ylläpitoalueella ei ole tapaa toimia toisena henkilönä tai avata hänen tiliään.
- Antaa itselleen pääsyä tai ottaa sitä itseltään. Pääsy tulee toiselta ylläpitäjältä tai komentoriviltä, ja vain toinen ylläpitäjä voi peruuttaa sen.
- Poistaa omaa tiliään käytöstä tai poistaa sitä täältä. Tämä estää ylläpitäjää lukitsemasta itseään ulos vahingossa.
- Muuttaa kirjausta. Mitään ylläpitäjälokissa ei voi muokata tai poistaa.

@doc(concepts.privacy) selittää saman rajan instanssiasi käyttävien ihmisten näkökulmasta.

## Kuka pääsee sinne

Vain ylläpitäjä, joka voi kirjautua sisään. Kaikille muille jokainen ylläpitoalueen osoite vastaa ”Ei Löytynyt”, ikään kuin sitä ei olisi: vierailijalle, tavallisen tilin haltijalle ja ylläpitäjälle, jonka tili poistettiin käytöstä.

Jotkin muutokset pyytävät sinua ensin vahvistamaan, että se olet sinä, salasanalla, avainkoodilla tai sähköpostilla lähetetyllä linkillä, koska ne koskevat jokaista tiliä: instanssin asetuksen muuttaminen, ominaisuuslipun kytkeminen kaikille tileille ja hakuindeksin uudelleenrakentaminen.

## Ylläpitäjäloki

Jokainen ylläpitoalueella tehty toimenpide kirjataan näkymään **Ylläpitäjäloki**, uusin ensin, ja mukana on, kuka sen teki ja milloin. Merkinnät on ryhmitelty päivän mukaan. Voit rajata kirjauksen yhteen ylläpitäjään, ja tilin sivulla on painike **Katso tämän tilin loki**, joka rajaa sen kyseiseen tiliin.

Loki kirjaa:

- markkinapaikan ehdotuksen hyväksymisen tai hylkäämisen;
- tilin käytöstä poistamisen, takaisin käyttöön ottamisen tai poistamisen sekä sen tallennustilarajan tai elinikäisen käyttöoikeuden muuttamisen;
- ylläpito-oikeuden myöntämisen tai peruuttamisen, myös komentoriviltä;
- instanssin asetuksen muuttamisen tai sen palauttamisen sekä Telegram-botin rekisteröinnin;
- ominaisuuslipun kytkemisen, yhdelle tilille tai kaikille tileille;
- hakuindeksin uudelleenrakentamisen aloittamisen ja Stripen luettelon uudelleen lukemisen;
- tukipyyntöön vastaamisen, sen tilan muuttamisen tai muistiinpanon jättämisen siihen;
- Uutta-sivun kommentin tarkistamisen, piilottamisen tai siihen vastaamisen;
- agenttiraportin tilan muuttamisen tai muistiinpanon jättämisen siihen.

Kun tili poistetaan, loki säilyttää sen tilinumeron eikä mitään muuta siitä, kenen tili se oli.

:::note
Jonotyöntekijä kirjoittaa merkinnät taustalla. Jos uusi toimenpide ei näy lokissa, tarkista, että työntekijä on käynnissä.
:::
