---
id: signin.provider
title: Bejelentkezés GitHubbal, Google-lel, Apple-lel, Microsofttal vagy Facebookkal
description: Használj GitHub-, Google-, Apple-, Microsoft- vagy Facebook-fiókot a bejelentkezéshez, és csatlakoztass egyet a már meglévő fiókodhoz.
slug: bejelentkezes-kulso-szolgaltatoval
section: fiok-es-biztonsag
last_updated: 2026-12-20
---

# Bejelentkezés GitHubbal, Google-lel, Apple-lel, Microsofttal vagy Facebookkal

Egy máshol már meglévő fiókkal is bejelentkezhetsz a Monicába. Csak azok a szolgáltatások jelennek meg, amelyeket a Monicád kínál, például **Folytatás ezzel: GitHub**, **Folytatás ezzel: Google** és így tovább. Ha egyet sem látsz, a Monicád egyet sem kínál.

A Monica kínálhat Keycloakot, Auth0-t, Oktát vagy egy szervezet identitásszolgáltatóját is, amely azon a néven jelenik meg, amelyet a Monicád üzemeltetője adott neki.

## Bejelentkezés

A bejelentkezési képernyőn válaszd a **Folytatás ezzel:** lehetőséget, majd a szolgáltatást. Ha kéri, jelentkezz be ott, és engedélyezd, hogy a Monica lássa a nevedet és az e-mail-címedet. Visszatérsz a Monicába, bejelentkezve. Ha bekapcsoltad a kétlépcsős azonosítást, a Monica előbb kódot kér.

A Monica minden alkalommal e-mailt küld neked, például ezzel a tárggyal: **Google segítségével jelentkeztél be ide: Monica**.

## Az első alkalom

Ha senkinek nincs fiókja azzal a címmel, amelyet a szolgáltatás megad, a Monica létrehoz neked egyet, a szolgáltatás által megosztott név alatt, jelszó nélkül. Ha az Applenél elrejtetted az e-mail-címedet, a Monica az Apple által továbbított címet kapja, és a fiókod ezt a címet használja. Ezután megkéri, hogy erősítsd meg a címedet, ahogy a @doc(start.create-account) leírja.

Ha már van fiók ezzel a címmel, a Monica elutasítja a kérést, és ezt mondja: **Egy fiók már használja ezt az e-mail-címet. Jelentkezzen be a szokásos módon, majd csatlakoztassa a(z) Google szolgáltatást a biztonsági beállításaiban.** Ez megakadályozza, hogy valaki a címeddel létrehozott szolgáltatásfiókon át hozzáférjen a fiókodhoz.

## Szolgáltatás csatlakoztatása a fiókodhoz

::::steps
:::step title="Nyisd meg a biztonsági beállításokat"
Nyisd meg a beállításaidat, és válaszd a **Biztonság és hozzáférés** pontot.
:::

:::step title="Csatlakoztasd"
Nyisd meg a **Külső szolgáltatók** részt a **Bejelentkezés** alatt, és válaszd a **Csatlakozás** gombot a szolgáltatás mellett. A Monica előbb megkéri, hogy erősítsd meg, te vagy az.

::screenshot{label="A biztonsági beállítások Külső szolgáltatók szakasza, a Google-t Csatlakozás gombbal listázva" src="1-settings.security.index.webp"}
:::

:::step title="Engedélyezd"
Ha kéri, jelentkezz be a szolgáltatásnál, és engedélyezd a Monicát. Visszatérsz a Monicába, amely ezt mondja: **A(z) Google mostantól bejelentkezteti.**
:::
::::

A fiókod több szolgáltatáshoz is csatlakoztatható, mindegyikhez egyszer. Egy újabb csatlakoztatása új bejelentkezési módot ad hozzá, és egyet sem vesz el.

## Szolgáltatás leválasztása

A **Külső szolgáltatók** alatt válaszd a **Leválasztás** gombot, majd erősítsd meg. Ettől kezdve a jelszavaddal vagy egy azonosítókulccsal jelentkezel be, és a Monica e-mailt küld neked, amelynek tárgya **A(z) Google leválasztva a(z) Monica fiókjáról**.

Szolgáltatást csak akkor választhatsz le, ha a fiókodnak van másik belépési módja. Ha sem jelszava, sem azonosítókulcsa nincs, a Monica ezt mondja: **Állítson be jelszót vagy adjon hozzá azonosítókulcsot, mielőtt leválasztja.** Lásd a @doc(security.password) vagy a @doc(security.passkeys) oldalt.

## Ha te üzemelteted a Monicát

Egy szolgáltatás akkor jelenik meg, ha minden szükséges beállítása meg van adva, akár a környezetben, akár a rendszergazdai területen, a **Bejelentkezés külső szolgáltatóval** alatt. A szolgáltatásnál regisztráld a Monicád `/sso/{name}/callback` címét, ahol a `{name}` a második oszlopban szereplő név.

| Szolgáltatás | Név | Amit meg kell adnod |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (a Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, vagy `APPLE_CLIENT_ID` és `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, és `ENTRA_TENANT`, ha csak egy szervezetet fogadsz el |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, és `OKTA_AUTH_SERVER` egyéni hitelesítési szerverhez |
| Bármely más OpenID Connect-szolgáltató | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET`, és `OIDC_NAME` a gombon megjelenő névhez |

Az Apple csak akkor jelenik meg, ha a csomagja telepítve van a `composer require socialiteproviders/apple` paranccsal; addig a rendszergazdai terület jelzi, hogy hiányzik. Az `APPLE_PRIVATE_KEY` az Apple által adott `.p8` kulcs szövege, szükség esetén egy sorban, vagy a fájl elérési útja. A Monica minden alkalommal ezzel ír alá egy új titkot, így nincs mit megújítani. Ha inkább magad generálnád a titkot, hagyd üresen a kulcsot, és add meg `APPLE_CLIENT_SECRET` néven: az Apple legfeljebb hat hónapra fogad el egyet, ezért addig újat kell generálnod. Ha mindkettő meg van adva, a kulcs számít. Az Apple visszatérési címet csak https-en kiszolgált nyilvános tartományon fogad el, ezért a saját számítógépeden futó Monicán nem próbálható ki.

A Keycloak, az Auth0, az Okta, a Microsoft és az utolsó sor OpenID Connectet használ. A szolgáltatásnak https-en kell elérhetőnek lennie, közzé kell tennie egy felderítési dokumentumot, és meg kell osztania egy e-mail-címet. A Microsoft a bejelentkezési nevet osztja meg, amelyet a Monica e-mail-címként használ, ha olyan alakú.
