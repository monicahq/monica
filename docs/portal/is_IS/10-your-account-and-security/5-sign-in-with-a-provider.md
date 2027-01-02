---
id: signin.provider
title: Skráðu þig inn með GitHub, Google, Apple, Microsoft eða Facebook
description: Notaðu GitHub-, Google-, Apple-, Microsoft- eða Facebook-aðgang til að skrá þig inn og tengdu einn við aðgang sem þú átt nú þegar.
slug: skradu-thig-inn-med-github-google-apple-microsoft-eda-facebook
section: adgangurinn-thinn-og-oryggi
last_updated: 2026-12-20
---

# Skráðu þig inn með GitHub, Google, Apple, Microsoft eða Facebook

Notaðu aðgang sem þú átt nú þegar annars staðar til að skrá þig inn í Monicu. Aðeins þjónusturnar sem þín Monica býður birtast, sem **Halda áfram með GitHub**, **Halda áfram með Google** og svo framvegis. Ef þú sérð enga býður þín Monica enga.

Monica getur líka boðið Keycloak, Auth0, Okta eða auðkennisveitu stofnunar, sem birtist undir því heiti sem sá sem hýsir þína Monicu gaf henni.

## Skrá inn

Á innskráningarskjánum, veldu **Halda áfram með** og svo þjónustuna. Skráðu þig inn þar ef það er beðið um það og leyfðu Monicu að sjá nafnið þitt og netfangið. Þú kemur aftur til Monicu, innskráð. Ef þú kveiktir á tveggja þátta auðkenningu biður Monica fyrst um kóða.

Monica sendir þér tölvupóst í hvert skipti, með efni á borð við **Þú skráðir þig inn í Monica með Google**.

## Í fyrsta skipti

Ef enginn á aðgang með netfanginu sem þjónustan gefur upp býr Monica til aðgang fyrir þig, nefndan eftir nafninu sem þjónustan deilir, án lykilorðs. Ef þú valdir að fela netfangið þitt hjá Apple er netfangið sem Monica fær það sem Apple áframsendir til þín, og það er netfangið sem aðgangurinn þinn notar. Hún biður þig síðan um að staðfesta netfangið, eins og @doc(start.create-account) útskýrir.

Ef aðgangur notar nú þegar það netfang hafnar Monica og segir **Aðgangur notar þetta netfang nú þegar. Skráðu þig inn eins og venjulega og tengdu svo Google í öryggisstillingunum þínum.** Þetta kemur í veg fyrir að einhver komist inn á aðganginn þinn gegnum þjónustuaðgang með netfanginu þínu.

## Tengja þjónustu við aðganginn

::::steps
:::step title="Opnaðu öryggisstillingarnar"
Opnaðu stillingarnar þínar og veldu **Öryggi og aðgangur**.
:::

:::step title="Tengdu"
Opnaðu **Utanaðkomandi þjónustur**, undir **Innskráning**, og veldu **Tengdu** við hliðina á þjónustunni. Monica biður þig fyrst um að staðfesta að þetta sért þú.

::screenshot{label="Hlutinn Utanaðkomandi þjónustur í öryggisstillingunum, með Google og hnappnum Tengdu" src="1-settings.security.index.webp"}
:::

:::step title="Leyfðu það"
Skráðu þig inn hjá þjónustunni ef það er beðið um það og leyfðu Monicu. Þú kemur aftur til Monicu, sem segir **Google skráir þig nú inn.**
:::
::::

Aðgangurinn þinn getur verið tengdur nokkrum þjónustum, hverri einu sinni. Þegar þú tengir þjónustu bætist við leið inn og engin er tekin í burtu.

## Aftengja þjónustu

Undir **Utanaðkomandi þjónustur**, veldu **Aftengja** og staðfestu svo. Þú skráir þig inn með lykilorðinu eða aðgangslykli eftir það og Monica sendir þér tölvupóst með efninu **Google var aftengdur Monica-aðgangi þínum**.

Þú getur aðeins aftengt þjónustu þegar aðgangurinn á aðra leið inn. Ef hann hefur hvorki lykilorð né aðgangslykil segir Monica **Veldu lykilorð eða bættu við aðgangslykli áður en þú aftengir hann.** Sjá @doc(security.password) eða @doc(security.passkeys).

## Ef þú hýsir Monicu

Þjónusta er í boði þegar allar stillingar sem hún þarfnast hafa verið gefnar upp, annaðhvort í umhverfinu eða í stjórnendasvæðinu, undir **Innskráning gegnum utanaðkomandi þjónustu**. Skráðu hjá þjónustunni vistfangið `/sso/{name}/callback` á þinni Monicu, þar sem `{name}` er heitið í öðrum dálki.

| Þjónusta | Heiti | Hvað þú gefur upp |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, eða `APPLE_CLIENT_ID` og `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, og `ENTRA_TENANT` til að taka aðeins við einni stofnun |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, og `OKTA_AUTH_SERVER` fyrir sérsniðinn auðkenningarþjón |
| Hvaða önnur OpenID Connect-veita sem er | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET`, og `OIDC_NAME` fyrir heitið á hnappnum |

Apple er í boði aðeins þegar pakki þess hefur verið settur upp, með `composer require socialiteproviders/apple`. Þangað til segir stjórnendasvæðið að hann vanti. `APPLE_PRIVATE_KEY` er texti `.p8` lykilsins sem Apple gefur þér, ef þarf á einni línu, eða slóðin að skránni. Monica undirritar nýtt leyndarmál með honum í hvert skipti, svo ekkert þarf að endurnýja. Ef þú vilt frekar búa leyndarmálið til með eigin hendi skaltu hafa lykilinn auðan og gefa það upp sem `APPLE_CLIENT_SECRET`: Apple tekur við slíku í sex mánuði í mesta lagi, svo þú þarft að búa til nýtt áður en sá tími er liðinn. Þegar hvort tveggja er gefið upp er lykillinn notaður. Apple tekur aðeins við endurkomuvistfangi á opnu léni sem er þjónað yfir https, svo ekki er hægt að prófa það á Monicu sem keyrir á þinni eigin tölvu.

Keycloak, Auth0, Okta, Microsoft og síðasta línan nota OpenID Connect. Þjónustan verður að vera aðgengileg yfir https, birta uppgötvunarskjal og deila netfangi. Microsoft deilir innskráningarnafninu, sem Monica notar sem netfang þegar það hefur lögun netfangs.
