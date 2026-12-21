---
id: signin.provider
title: Mag-sign in gamit ang GitHub, Google, Apple, Microsoft o Facebook
description: Gumamit ng GitHub, Google, Apple, Microsoft o Facebook account para mag-sign in, at ikonekta ang isa sa account na mayroon ka na.
slug: mag-sign-in-gamit-ang-github-google-apple-microsoft-o-facebook
section: ang-iyong-account-at-seguridad
last_updated: 2026-12-20
---

# Mag-sign in gamit ang GitHub, Google, Apple, Microsoft o Facebook

Gumamit ng account na mayroon ka na sa ibang lugar para mag-sign in sa Monica. Ang mga serbisyo lang na iniaalok ng Monica mo ang lalabas, bilang **Magpatuloy gamit ang GitHub**, **Magpatuloy gamit ang Google**, at iba pa. Kung wala kang makita, walang iniaalok ang Monica mo.

Maaari ring mag-alok ang isang Monica ng Keycloak, Auth0, Okta, o ng identity provider ng isang organisasyon, na lalabas sa ilalim ng pangalang ibinigay dito ng nagho-host ng Monica mo.

## Mag-sign in

Sa screen ng pag-sign in, piliin ang **Magpatuloy gamit ang**, na sinusundan ng serbisyo. Mag-sign in doon kung hihilingin, at payagan ang Monica na makita ang pangalan at email address mo. Babalik ka sa Monica, naka-sign in na. Kung in-on mo ang two-factor authentication, hihingi muna ng code ang Monica.

Ini-email ka ng Monica sa bawat pagkakataon, na may paksang gaya ng **Nag-sign in ka sa Monica gamit ang Google**.

## Sa unang pagkakataon

Kung walang may account na gumagamit ng address na ibinigay ng serbisyo, gagawa ang Monica ng isa para sa iyo, na ipinangalan sa pangalang ibinahagi ng serbisyo, nang walang password. Kung pinili mong itago ang email address mo sa Apple, ang address na natatanggap ng Monica ay ang ipinapasa sa iyo ng Apple, at iyon ang address na ginagamit ng account mo. Pagkatapos ay hihilingin nitong kumpirmahin mo ang address mo, gaya ng ipinaliliwanag ng @doc(start.create-account).

Kung may account nang gumagamit ng address na iyon, tatanggi ang Monica at sasabihing **May account nang gumagamit ng email address na iyon. Mag-sign in gaya ng dati, pagkatapos ay i-connect ang Google mula sa iyong security settings.** Pinipigilan nito ang sinuman na makapasok sa account mo sa pamamagitan ng account sa isang serbisyo na may address mo.

## Magkonekta ng serbisyo sa account mo

::::steps
:::step title="Buksan ang mga setting ng seguridad mo"
Buksan ang mga setting mo at piliin ang **Seguridad at akseso**.
:::

:::step title="Kumonekta"
Buksan ang **Mga panlabas na provider**, sa ilalim ng **Pag-sign in**, at piliin ang **Kumonekta** sa tabi ng serbisyo. Hihilingin muna ng Monica na kumpirmahin mong ikaw ito.

::screenshot{label="Ang seksyong Mga panlabas na provider ng mga setting ng seguridad, na naglilista ng Google na may button na Kumonekta" src="1-settings.security.index.webp"}
:::

:::step title="Payagan ito"
Mag-sign in sa serbisyo kung hihilingin, at payagan ang Monica. Babalik ka sa Monica, na magsasabing **Sina-sign in ka na ngayon ng Google.**
:::
::::

Maikokonekta ang account mo sa ilang serbisyo, tig-isang beses ang bawat isa. Ang pagkonekta ng isa ay nagdaragdag ng paraan ng pagpasok at walang inaalis.

## Mag-disconnect ng serbisyo

Sa ilalim ng **Mga panlabas na provider**, piliin ang **I-disconnect**, pagkatapos ay kumpirmahin. Sa password o passkey mo ka na magsa-sign in mula noon, at ini-email ka ng Monica na may paksang **Na-disconnect ang Google sa iyong Monica account**.

Maaari mo lang i-disconnect ang isang serbisyo kapag may iba pang paraan ng pagpasok ang account mo. Kung wala itong password o passkey, sinasabi ng Monica na **Maglagay ng password o magdagdag ng passkey bago mo ito i-disconnect.** Tingnan ang @doc(security.password) o ang @doc(security.passkeys).

## Kung ikaw ang nagho-host ng Monica

Iniaalok ang isang serbisyo kapag naibigay na ang bawat setting na kailangan nito, sa environment man o sa espasyo ng admin, sa ilalim ng **Pag-sign in gamit ang panlabas na tagapagbigay**. Sa serbisyo, iparehistro ang address na `/sso/{name}/callback` ng Monica mo, kung saan ang `{name}` ay ang pangalan sa ikalawang column.

| Serbisyo | Pangalan | Ano ang ibibigay mo |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (ang Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, o `APPLE_CLIENT_ID` at `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, at `ENTRA_TENANT` para tumanggap ng isang organisasyon lang |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, at `OKTA_AUTH_SERVER` para sa custom na authorization server |
| Anumang ibang OpenID Connect provider | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET`, at `OIDC_NAME` para sa pangalan sa button |

Iniaalok lang ang Apple kapag naka-install na ang package nito, gamit ang `composer require socialiteproviders/apple`; hanggang noon, sinasabi ng espasyo ng admin na nawawala ito. Ang `APPLE_PRIVATE_KEY` ay ang teksto ng `.p8` key na ibinibigay sa iyo ng Apple, sa iisang linya kung kailangan, o ang path papunta sa file. Gumagawa ang Monica ng bagong secret gamit ito sa bawat pagkakataon, kaya walang kailangang i-renew. Kung mas gusto mong ikaw mismo ang gumawa ng secret, iwanang walang laman ang key at ibigay ito bilang `APPLE_CLIENT_SECRET`: tumatanggap ang Apple ng isa na hanggang anim na buwan lang, kaya kailangan mong gumawa ng bago bago iyon matapos. Kapag pareho ang naibigay, ang key ang gagamitin. Tumatanggap lang ang Apple ng return address sa pampublikong domain na pinaglilingkuran sa https, kaya hindi ito masusubukan sa Monica na tumatakbo sa sarili mong computer.

Gumagamit ng OpenID Connect ang Keycloak, Auth0, Okta, Microsoft at ang huling linya. Dapat maabot ang serbisyo sa https, mag-publish ng discovery document, at magbahagi ng email address. Ibinabahagi ng Microsoft ang pangalan ng pag-sign in, na ginagamit ng Monica bilang email address kapag may hugis ito ng isa.
