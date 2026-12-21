---
id: signin.provider
title: Prisijungimas per GitHub, Google, Apple, Microsoft ar Facebook
description: Prisijunkite su GitHub, Google, Apple, Microsoft ar Facebook paskyra ir prijunkite ją prie jau turimos paskyros.
slug: prisijungimas-per-islini-tiekeja
section: jusu-paskyra-ir-sauga
last_updated: 2026-12-20
---

# Prisijungimas per GitHub, Google, Apple, Microsoft ar Facebook

Prisijunkite prie Monica su paskyra, kurią jau turite kitur. Rodomos tik jūsų Monica siūlomos paslaugos, pavyzdžiui, **Tęsti su GitHub**, **Tęsti su Google** ir taip toliau. Jei nematote nė vienos, jūsų Monica nesiūlo jokios.

Monica taip pat gali siūlyti Keycloak, Auth0, Okta arba organizacijos tapatybės tiekėją, kuris rodomas tokiu pavadinimu, kokį jam suteikė jūsų Monica prižiūrintis asmuo.

## Prisijunkite

Prisijungimo ekrane pasirinkite **Tęsti su** ir paslaugą. Jei prašoma, prisijunkite ten ir leiskite Monica matyti savo vardą ir el. pašto adresą. Grįžtate į Monica jau prisijungę. Jei įjungėte dviejų veiksnių tapatybės nustatymą, Monica pirmiausia paprašo kodo.

Monica kaskart atsiunčia laišką su tema, pavyzdžiui, **Prisijungėte prie Monica per Google**.

## Pirmą kartą

Jei niekas neturi paskyros su paslaugos pateiktu adresu, Monica sukuria jums paskyrą be slaptažodžio, pavadintą pagal paslaugos pateiktą vardą. Jei Apple pasirinkote slėpti el. pašto adresą, Monica gauna adresą, kurį Apple persiunčia jums, ir būtent jį naudoja jūsų paskyra. Tada Monica paprašo patvirtinti adresą, kaip aiškina @doc(start.create-account).

Jei paskyra jau naudoja tą adresą, Monica atsisako ir parašo **Paskyra jau naudoja šį el. pašto adresą. Prisijunkite kaip įprasta, tada prijunkite Google savo saugumo nustatymuose.** Taip niekas negali patekti į jūsų paskyrą per paslaugos paskyrą su jūsų adresu.

## Prijunkite paslaugą prie savo paskyros

::::steps
:::step title="Atidarykite saugumo nustatymus"
Atidarykite nustatymus ir pasirinkite **Saugumas ir prieiga**.
:::

:::step title="Prijunkite"
Skiltyje **Prisijungimas** atidarykite **Išoriniai tiekėjai** ir šalia paslaugos pasirinkite **Prisijungti**. Monica pirmiausia paprašo patvirtinti, kad tai jūs.

::screenshot{label="Saugumo nustatymų skiltis Išoriniai tiekėjai, kurioje išvardytas Google su mygtuku Prisijungti" src="1-settings.security.index.webp"}
:::

:::step title="Leiskite"
Jei prašoma, prisijunkite prie paslaugos ir leiskite Monica. Grįžtate į Monica, kuri parašo **Dabar prisijungiate per Google.**
:::
::::

Jūsų paskyra gali būti prijungta prie kelių paslaugų, kiekvienos po vieną kartą. Prijungus paslaugą atsiranda dar vienas prisijungimo būdas, ir nė vienas nedingsta.

## Atjunkite paslaugą

Skiltyje **Išoriniai tiekėjai** pasirinkite **Atjungti**, tada patvirtinkite. Nuo to laiko prisijungiate slaptažodžiu arba prieigos raktu, o Monica atsiunčia laišką su tema **Google atjungta nuo jūsų Monica paskyros**.

Paslaugą galite atjungti tik tada, kai paskyra turi kitą būdą prisijungti. Jei neturi nei slaptažodžio, nei prieigos rakto, Monica parašo **Nustatykite slaptažodį arba pridėkite prieigos raktą prieš jį atjungdami.** Žr. @doc(security.password) arba @doc(security.passkeys).

## Jei patys prižiūrite Monica

Paslauga siūloma, kai pateikti visi jai reikalingi nustatymai, aplinkoje arba administravimo erdvėje, skiltyje **Prisijungimas per išorinį tiekėją**. Paslaugoje užregistruokite savo Monica adresą `/sso/{name}/callback`, kur `{name}` yra pavadinimas iš antrojo stulpelio.

| Paslauga | Pavadinimas | Ką pateikti |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, arba `APPLE_CLIENT_ID` ir `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` ir `ENTRA_TENANT`, jei norite priimti tik vieną organizaciją |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` ir `OKTA_AUTH_SERVER` pasirinktiniam autorizacijos serveriui |
| Bet kuris kitas OpenID Connect tiekėjas | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` ir `OIDC_NAME` mygtuko pavadinimui |

Apple siūloma tik įdiegus jos paketą komanda `composer require socialiteproviders/apple`; kol to nepadaryta, administravimo erdvė praneša, kad jo trūksta. `APPLE_PRIVATE_KEY` yra `.p8` rakto, kurį duoda Apple, tekstas, prireikus vienoje eilutėje, arba kelias iki failo. Monica kaskart pasirašo juo naują paslaptį, todėl nieko atnaujinti nereikia. Jei norite paslaptį sugeneruoti patys, palikite raktą tuščią ir pateikite ją kaip `APPLE_CLIENT_SECRET`: Apple priima ją daugiausia šešiems mėnesiams, todėl anksčiau turėsite sugeneruoti naują. Kai pateikta abu, naudojamas raktas. Apple grįžimo adresą priima tik viešame domene, aptarnaujamame per https, todėl šio būdo negalima išbandyti Monica, veikiančioje jūsų kompiuteryje.

Keycloak, Auth0, Okta, Microsoft ir paskutinė eilutė naudoja OpenID Connect. Paslauga turi būti pasiekiama per https, skelbti aptikimo dokumentą ir dalytis el. pašto adresu. Microsoft dalijasi prisijungimo vardu, kurį Monica naudoja kaip el. pašto adresą, kai jis turi tokią formą.
