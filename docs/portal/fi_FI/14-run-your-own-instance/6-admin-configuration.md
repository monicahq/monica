---
id: admin.configuration
title: Muuta instanssin asetuksia ylläpitoalueella
description: Muuta instanssisi asetusta ylläpitoalueella, palauta se käyttöönoton arvoon, lue varoitukset ja rekisteröi Telegram-botti.
slug: muuta-instanssin-asetuksia-yllapitoalueella
section: yllapida-omaa-instanssia
last_updated: 2026-12-20
---

# Muuta instanssin asetuksia ylläpitoalueella

**Instanssin asetukset** -näkymässä voit muuttaa instanssisi toimintaa ilman päätettä ja ilman uudelleenkäynnistystä. Tämä sivu näyttää, miten asetusta muutetaan, miten se palautetaan ja mitä näkymä kertoo matkan varrella.

*Instanssin ylläpitäjille.*

Jokaisella tämän näkymän asetuksella on myös ympäristömuuttuja. @doc(hosting.configuration) listaa ne kaikki oletuksineen. Käytä näkymää, kun haluat muutoksen heti, ja ympäristöä, kun haluat sen kirjattuna muun käyttöönottosi kanssa.

## Avaa näkymä

Valitse yläpalkista **Ylläpitoalue** ja sitten sivupalkin **Asennus**-ryhmästä **Instanssin asetukset**. Jos et näe **Ylläpitoalue**-painiketta, et ole vielä ylläpitäjä: katso @doc(admin.first-administrator).

Asetukset on lajiteltu ryhmiin: **Tämä palvelin**, **Tilit**, **Kirjautuminen**, **Kirjautuminen ulkoisen palvelun kautta**, **Muistutukset ja ilmoitukset**, **Tiedostot**, **API**, **Uutta** ja **Lähtevät palvelut**. Niiden alla ovat **Telegram-botti**-paneeli ja, kun siinä on jotain, **Ei enää käytössä**.

## Mitä kukin asetus näyttää

Jokainen asetus on yksi rivi, jossa on lause, joka kertoo, mitä se ratkaisee, ja kenttä, joka sisältää arvon, jota instanssisi nyt noudattaa. Niiden vieressä:

- **Ympäristömuuttuja**: sen muuttujan nimi, joka antaa arvon, kun kukaan ei ole muuttanut sitä täällä, kuten `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Palauta**: tämä painike on olemassa vain, kun arvoa on muutettu tässä näkymässä. Asetus ilman sitä toimii yhä käyttöönoton arvolla.
- Lause kuten ”Tämä palvelin otettiin käyttöön arvolla 5. Se arvo ei ole enää voimassa.”, kun täällä tallennettu arvo eroaa ympäristön arvosta.

## Muuta asetusta

Sanotaan, että kirjautumislinkit vanhenevat liian nopeasti instanssisi ihmisille. Oletuksena linkki toimii 5 minuuttia, ja sinä haluat 15.

::::steps
:::step title="Etsi asetus"
Etsi kohdasta **Kirjautuminen** ”Kuinka kauan kirjautumislinkki pysyy käyttökelpoisena.”
:::

:::step title="Kirjoita uusi arvo"
Korvaa arvo luvulla `15` ja valitse sitten **Tallenna**. Asetus, joka on päällä tai pois, tarjoaa kentän sijaan valinnat **Kyllä** ja **Ei**.
:::

:::step title="Vahvista, että se olet sinä"
Kortti nimeltä **Vahvista, että se olet sinä** pyytää salasanaasi. Voit käyttää myös avainkoodia, jos sinulla on sellainen, tai valita **Lähetä minulle vahvistuslinkki**, jolloin saat linkin sähköpostilla. Kun olet vahvistanut, Monica tallentaa asetuksen. Sinulta ei kysytä uudelleen vähään aikaan.
:::
::::

Muutos koskee jokaista tiliä. Se on voimassa seuraavasta sivusta alkaen, jonka kuka tahansa avaa, ja taustatyö ottaa sen käyttöön noin minuutissa. Jo käynnissä oleva työ päättyy vanhalla arvolla.

Monica hylkää arvon, jolla ei ole järkeä, ja kertoo syyn kentän alla. Luvun on oltava kokonaisluku, vähintään 1. API:n oletussivukoko ei voi olla suurempi kuin sen suurin sivu, eikä ilmaisen tallennustilan raja voi olla suurempi kuin maksetun.

## Palauta asetus

Täällä tallennettu arvo voittaa ympäristömuuttujan niin kauan kuin se on tallennettuna. Ympäristön muokkaaminen ei vaikuta kyseiseen asetukseen, ennen kuin poistat tallennetun arvon.

Poista se valitsemalla **Palauta**, sitten **Palauta se** ja vahvistamalla, että se olet sinä. Instanssi palaa arvoon, jonka sen käyttöönotto antaa, ja **Palauta**-painike katoaa.

## Salaisuudet

Salaisuutta, kuten sähköpostipalvelimesi salasanaa, ei koskaan näytetä takaisin. Kenttä pysyy tyhjänä, ja näkymä kertoo vain: ”Salaisuus on asetettu. Sitä ei näytetä enää koskaan.” tai ”Salaisuutta ei ole asetettu.”

Vaihda salaisuus kirjoittamalla uusi, kuten `your-new-secret`, ja tallentamalla. Tyhjän kentän tallentaminen jättää salaisuuden ennalleen. Jos haluat poistaa täällä tallennetun salaisuuden, valitse **Tyhjennä** ja sitten **Tyhjennä**. Jos ympäristö antaa salaisuuden, instanssi käyttää taas sitä.

## Asetukset, joita et voi muuttaa täällä

Asetus, jota et voi muuttaa, pysyy näkymässä, ja syy on sen alla:

- ”Tämän palvelimen käyttöönotto määrää sen.” Asetus kuvaa itse käyttöönottoa. Se, onko instanssi itse isännöity, on ainoa tämän lajin asetus, ja vain ympäristö ratkaisee sen.
- ”Ei käytettävissä tällä palvelimella, koska sen pakettia ei ole asennettu.” Asetus kuuluu johonkin, joka tarvitsee valinnaisen paketin: Telegram, tekstiviestit tai jokin ulkoisista kirjautumispalveluista. Asenna paketti ensin.

## Varoitukset ennen riskialtista muutosta

Jotkin muutokset vievät jotain pois. Niille ensimmäinen **Tallenna**-napsautus näyttää varoituksen, ja valitset **Tallenna** uudelleen jatkaaksesi.

| Muutos | Mitä tapahtuu |
| --- | --- |
| Kirjautumislinkkien kytkeminen pois | Jo sähköpostilla lähetetyt linkit lakkaavat toimimasta, ja jokainen, jolla sellainen on, tarvitsee toisen tavan päästä sisään. |
| Rekisteröitymisen avaaminen | Kuka tahansa, joka tavoittaa instanssin, voi luoda tilin, kunnes suljet sen uudelleen. |
| Suositusten poistaminen käytöstä | Kukaan ei voi enää jakaa tai muokata suositusta. |
| Ilmoitusten säilyttäminen vähemmän kuukausia | Vanhemmat ilmoitukset poistetaan seuraavassa siivouksessa pysyvästi. |
| Irrotettujen tiedostojen säilyttäminen vähemmän päiviä | Aiemmin irrotetut tiedostot voidaan poistaa, eikä tietueen palauttaminen enää tuo niitä takaisin. |
| Telegram-botin tunnisteen tai salaisuuden vaihtaminen | Telegram ei tavoita instanssia, ennen kuin rekisteröit botin uudelleen. |

Telegram-varoitus näkyy vain, kun botti on rekisteröity ja ajan tasalla.

## Telegram-botti-paneeli

Ihmiset yhdistävät Telegramin puhumalla botille, ja Telegram välittää heidän sanomansa vasta, kun se tietää instanssisi osoitteen. **Telegram-botti**-paneeli kertoo Telegramille tuon osoitteen.

Paneeli näyttää, onko botti rekisteröity ja mistä lähtien, sekä kentän **Telegramille annettu osoite**. Jos jokin on muuttunut rekisteröinnin jälkeen (instanssin osoite, botin tunniste tai salaisuus), se sanoo rekisteröinnin olevan vanhentunut ja pyytää rekisteröimään uudelleen.

:::note
Telegram tarvitsee `laravel-notification-channels/telegram`-paketin, jota Docker-kuva ei sisällä. Ilman sitä kolme Telegram-asetusta ovat vain luettavia, eivätkä paneelin painikkeet tee mitään.
:::

1. Tallenna kohdassa **Lähtevät palvelut** botisi tunniste.
2. Valitse **Luo salaisuus**. Monica tallentaa uuden satunnaisen salaisuuden, jolla Telegram todistaa kutsunsa. Et koskaan näe sitä. Jos rekisteröinti nojaa nykyiseen salaisuuteen, varoitus pyytää valitsemaan **Luo salaisuus** toisen kerran.
3. Valitse **Rekisteröi Telegramiin** ja vahvista, että se olet sinä.

Kun **Rekisteröi Telegramiin** ei ole käytettävissä, paneeli kertoo, mikä puuttuu: ”Aseta ensin botin tunniste.”, ”Aseta ensin salaisuus.” tai että Telegram kutsuu vain HTTPS-osoitetta, johon se pääsee internetistä. Jos botin osoite on tyhjä, rekisteröinti täyttää sen sillä, mitä Telegram ilmoittaa.

**Tarkista Telegramista** ei muuta mitään ja tarvitsee vain tunnisteen. Se kertoo, minne Telegram lähettää viestit nyt (tähän instanssiin, jonnekin muualle vai ei minnekään) ja epäonnistuiko viimeisin toimitus. Se ei voi vahvistaa salaisuutta, koska Telegram ei kerro, mikä salaisuus sillä on.

## Arvot, joita ei enää käytetä

Kun Monican uudempi versio luopuu asetuksesta, sille tallentamasi arvo pysyy tallessa, eikä mikään lue sitä enää. Monica säilyttää sen ja listaa sen kohdassa **Ei enää käytössä** nimellä, joten päivitys ei koskaan poista päätöstäsi huomaamatta.

Voit siistiä näkymän valitsemalla **Poista**, sitten **Poista se** ja vahvistamalla, että se olet sinä. Tämä ei muuta mitään instanssin toiminnassa.

## Mitä kirjataan

Jokainen muutos, jokainen palautettu arvo, jokainen poistettu arvo ja jokainen botin rekisteröinti kirjataan näkymään **Ylläpitäjäloki**. Salaisuuden kohdalla loki kertoo, että se muuttui, eikä koskaan sitä, mitä se sisältää.

## Seuraavat vaiheet

- @doc(hosting.configuration) jokaiselle asetukselle ja sen oletukselle.
- @doc(admin.flags) julkaistaksesi ominaisuuden, joka on vielä työn alla.
- @doc(admin.overview) ylläpitoalueen muuhun sisältöön.
