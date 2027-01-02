---
id: signin.provider
title: Logowanie przez GitHub, Google, Apple, Microsoft lub Facebook
description: Zaloguj się kontem GitHub, Google, Apple, Microsoft lub Facebook i połącz je z kontem, które już masz.
slug: logowanie-przez-github-google-apple-microsoft-lub-facebook
section: twoje-konto-i-bezpieczenstwo
last_updated: 2026-12-20
---

# Logowanie przez GitHub, Google, Apple, Microsoft lub Facebook

Użyj konta, które masz już gdzie indziej, aby zalogować się do Monici. Pojawiają się tylko usługi, które oferuje twoja Monica, jako **Kontynuuj z GitHub**, **Kontynuuj z Google** i tak dalej. Jeśli nie widzisz żadnej, twoja Monica żadnej nie oferuje.

Monica może też oferować Keycloak, Auth0, Okta albo dostawcę tożsamości jakiejś organizacji, który pojawia się pod nazwą nadaną przez osobę prowadzącą twoją Monicę.

## Logowanie

Na ekranie logowania wybierz **Kontynuuj z**, a po tym nazwę usługi. Zaloguj się tam, jeśli o to poprosi, i zezwól Monice na wgląd w twoje imię i adres e-mail. Wracasz do Monici, a logowanie jest zakończone. Jeśli włączono uwierzytelnianie dwuskładnikowe, Monica najpierw poprosi o kod.

Monica wysyła ci e-mail za każdym razem, z tematem w rodzaju **Logowanie do Monica przez Google**.

## Pierwszy raz

Jeśli nikt nie ma konta z adresem, który podaje usługa, Monica tworzy je dla ciebie, nazwane według imienia udostępnionego przez usługę, bez hasła. Jeśli w Apple wybrano ukrycie adresu e-mail, adres, który otrzymuje Monica, to ten, który Apple przekazuje do ciebie, i właśnie ten adres jest używany przez twoje konto. Następnie Monica prosi o potwierdzenie adresu, jak opisuje @doc(start.create-account).

Jeśli konto już używa tego adresu, Monica odmawia i mówi **Konto już używa tego adresu e-mail. Zaloguj się jak zwykle, a potem podłącz dostawcę Google w ustawieniach bezpieczeństwa.** To chroni przed tym, by ktoś dostał się na twoje konto przez konto w usłudze z twoim adresem.

## Połącz usługę ze swoim kontem

::::steps
:::step title="Otwórz ustawienia bezpieczeństwa"
Otwórz swoje ustawienia i wybierz **Bezpieczeństwo i dostęp**.
:::

:::step title="Połącz"
Otwórz **Zewnętrzni dostawcy**, w części **Logowanie**, i wybierz **Połącz** obok usługi. Monica najpierw prosi o potwierdzenie, że to ty.

::screenshot{label="Sekcja Zewnętrzni dostawcy w ustawieniach bezpieczeństwa, z listą zawierającą Google i przyciskiem Połącz" src="1-settings.security.index.webp"}
:::

:::step title="Zezwól"
Zaloguj się w usłudze, jeśli o to poprosi, i zezwól Monice. Wracasz do Monici, która mówi **Dostawca Google teraz Cię loguje.**
:::
::::

Twoje konto może być połączone z kilkoma usługami, z każdą raz. Połączenie kolejnej dodaje sposób logowania i żadnego nie odbiera.

## Odłącz usługę

W części **Zewnętrzni dostawcy** wybierz **Odłącz**, a potem potwierdź. Od tej chwili logujesz się hasłem lub kluczem dostępu, a Monica wysyła ci e-mail z tematem **Dostawca Google został odłączony od Twojego konta Monica**.

Usługę można odłączyć tylko wtedy, gdy konto ma inny sposób logowania. Jeśli nie ma ani hasła, ani klucza dostępu, Monica mówi **Ustaw hasło lub dodaj klucz dostępu, zanim go odłączysz.** Zobacz @doc(security.password) lub @doc(security.passkeys).

## Jeśli sam prowadzisz Monicę

Usługa jest oferowana, gdy podano wszystkie potrzebne jej ustawienia, w środowisku lub w panelu administracyjnym, w części **Logowanie przez zewnętrznego dostawcę**. W usłudze zarejestruj adres `/sso/{name}/callback` swojej Monici, gdzie `{name}` to nazwa z drugiej kolumny.

| Usługa | Nazwa | Co podajesz |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (identyfikator usługi), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY` albo `APPLE_CLIENT_ID` i `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` oraz `ENTRA_TENANT`, aby przyjmować tylko jedną organizację |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` oraz `OKTA_AUTH_SERVER` dla własnego serwera autoryzacji |
| Dowolny inny dostawca OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` oraz `OIDC_NAME` dla nazwy na przycisku |

Apple jest oferowany dopiero po zainstalowaniu jego pakietu poleceniem `composer require socialiteproviders/apple`; do tego czasu panel administracyjny informuje, że go brakuje. `APPLE_PRIVATE_KEY` to tekst klucza `.p8`, który daje Apple, w razie potrzeby w jednym wierszu, albo ścieżka do pliku. Monica podpisuje za jego pomocą nowy sekret za każdym razem, więc nie ma czego odnawiać. Jeśli wolisz sam wygenerować sekret, zostaw klucz pusty i podaj sekret jako `APPLE_CLIENT_SECRET`: Apple akceptuje go najwyżej przez sześć miesięcy, więc przed upływem tego czasu trzeba wygenerować nowy. Gdy podano oba, używany jest klucz. Apple akceptuje adres zwrotny tylko w domenie publicznej obsługiwanej przez https, więc nie można go wypróbować na Monice działającej na własnym komputerze.

Keycloak, Auth0, Okta, Microsoft i ostatni wiersz korzystają z OpenID Connect. Z usługą trzeba się łączyć przez https, musi ona publikować dokument wykrywania i udostępniać adres e-mail. Microsoft udostępnia nazwę logowania, której Monica używa jako adresu e-mail, gdy ma ona jego kształt.
