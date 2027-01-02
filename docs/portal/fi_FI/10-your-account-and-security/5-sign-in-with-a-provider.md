---
id: signin.provider
title: Kirjaudu GitHubilla, Googlella, Applella, Microsoftilla tai Facebookilla
description: Käytä GitHub-, Google-, Apple-, Microsoft- tai Facebook-tiliä kirjautumiseen ja yhdistä sellainen tiliin, joka sinulla jo on.
slug: kirjaudu-ulkoisella-palvelulla
section: tilisi-ja-turvallisuus
last_updated: 2026-12-20
---

# Kirjaudu GitHubilla, Googlella, Applella, Microsoftilla tai Facebookilla

Käytä muualla jo olevaa tiliä kirjautuaksesi Monicaan. Vain Monicasi tarjoamat palvelut näkyvät, esimerkiksi **Jatka palvelulla GitHub**, **Jatka palvelulla Google** ja niin edelleen. Jos et näe yhtään, Monicasi ei tarjoa yhtään.

Monica voi tarjota myös Keycloakia, Auth0:aa, Oktaa tai organisaation tunnistuspalvelua, joka näkyy sillä nimellä, jonka Monicasi pitäjä sille antoi.

## Kirjaudu

Valitse kirjautumisnäkymässä **Jatka palvelulla**, jonka perään tulee palvelun nimi. Kirjaudu siellä, jos sitä pyydetään, ja salli Monican nähdä nimesi ja sähköpostiosoitteesi. Palaat Monicaan kirjautuneena. Jos otit kaksivaiheisen tunnistuksen käyttöön, Monica pyytää ensin koodin.

Monica lähettää sinulle sähköpostia joka kerta, aiheena esimerkiksi **Kirjauduit palveluun Monica palvelun Google kautta**.

## Ensimmäinen kerta

Jos kenelläkään ei ole tiliä palvelun antamalla osoitteella, Monica luo sinulle tilin, joka nimetään palvelun jakaman nimen mukaan ja jolla ei ole salasanaa. Jos valitsit Applella sähköpostiosoitteesi piilottamisen, Monican saama osoite on se, jonka Apple välittää sinulle, ja tilisi käyttää sitä osoitetta. Sen jälkeen Monica pyytää vahvistamaan osoitteesi, kuten @doc(start.create-account) kertoo.

Jos jokin tili käyttää jo kyseistä osoitetta, Monica kieltäytyy ja sanoo **Jokin tili käyttää jo tuota sähköpostiosoitetta. Kirjaudu sisään tavalliseen tapaan ja yhdistä sitten Google turvallisuusasetuksistasi.** Tämä estää sitä, että joku pääsisi tilillesi palvelutilin kautta, jolla on sinun osoitteesi.

## Yhdistä palvelu tiliisi

::::steps
:::step title="Avaa turvallisuusasetuksesi"
Avaa asetuksesi ja valitse **Turvallisuus ja pääsy**.
:::

:::step title="Yhdistä"
Avaa **Ulkoiset palveluntarjoajat**, kohdasta **Kirjautuminen**, ja valitse palvelun vierestä **Kytkeä**. Monica pyytää ensin vahvistamaan, että se olet sinä.

::screenshot{label="Turvallisuusasetusten Ulkoiset palveluntarjoajat -osio, jossa Google ja Kytkeä-painike" src="1-settings.security.index.webp"}
:::

:::step title="Salli se"
Kirjaudu palveluun, jos sitä pyydetään, ja salli Monica. Palaat Monicaan, joka sanoo **Google kirjaa sinut nyt sisään.**
:::
::::

Tilisi voi olla yhdistetty useampaan palveluun, kuhunkin kerran. Yhdistäminen lisää kirjautumistavan eikä poista yhtään.

## Irrota palvelu

Valitse kohdassa **Ulkoiset palveluntarjoajat** **Irrota** ja vahvista. Sen jälkeen kirjaudut salasanalla tai avainkoodilla, ja Monica lähettää sinulle sähköpostia aiheella **Google irrotettiin Monica-tilistäsi**.

Palvelun voi irrottaa vain, kun tililläsi on toinen tapa päästä sisään. Jos tilillä ei ole salasanaa eikä avainkoodia, Monica sanoo **Aseta salasana tai lisää avainkoodi ennen kuin irrotat sen.** Katso @doc(security.password) tai @doc(security.passkeys).

## Jos isännöit Monicaa itse

Palvelu tarjotaan, kun kaikki sen tarvitsemat asetukset on annettu, joko ympäristössä tai ylläpitoalueella kohdassa **Kirjautuminen ulkoisen palvelun kautta**. Rekisteröi palvelussa Monicasi osoite `/sso/{name}/callback`, jossa `{name}` on toisen sarakkeen nimi.

| Palvelu | Nimi | Mitä annat |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, tai `APPLE_CLIENT_ID` ja `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, sekä `ENTRA_TENANT`, jos hyväksyt vain yhden organisaation |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, sekä `OKTA_AUTH_SERVER` mukautettua valtuutuspalvelinta varten |
| Mikä tahansa muu OpenID Connect -palveluntarjoaja | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET`, sekä `OIDC_NAME` painikkeen nimeä varten |

Apple tarjotaan vasta, kun sen paketti on asennettu komennolla `composer require socialiteproviders/apple`. Siihen asti ylläpitoalue kertoo, että se puuttuu. `APPLE_PRIVATE_KEY` on Applen antaman `.p8`-avaimen teksti, tarvittaessa yhdellä rivillä, tai tiedoston polku. Monica allekirjoittaa sillä uuden salaisuuden joka kerta, joten mitään ei tarvitse uusia. Jos haluat luoda salaisuuden itse, jätä avain tyhjäksi ja anna salaisuus arvona `APPLE_CLIENT_SECRET`: Apple hyväksyy sellaisen enintään kuudeksi kuukaudeksi, joten sinun on luotava uusi ennen sitä. Kun molemmat on annettu, avainta käytetään. Apple hyväksyy paluuosoitteen vain julkisella verkkotunnuksella, jota tarjotaan https-yhteydellä, joten sitä ei voi kokeilla omalla tietokoneellasi toimivassa Monicassa.

Keycloak, Auth0, Okta, Microsoft ja viimeinen rivi käyttävät OpenID Connectia. Palveluun on päästävä https-yhteydellä, sen on julkaistava löytödokumentti ja sen on jaettava sähköpostiosoite. Microsoft jakaa kirjautumisnimen, jota Monica käyttää sähköpostiosoitteena, kun se on sellaisen muotoinen.
