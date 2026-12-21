---
id: signin.provider
title: Mit GitHub, Google, Apple, Microsoft oder Facebook anmelden
description: Melden Sie sich mit einem GitHub-, Google-, Apple-, Microsoft- oder Facebook-Konto an und verbinden Sie eines mit einem Konto, das Sie bereits haben.
slug: mit-einem-anbieter-anmelden
section: ihr-konto-und-die-sicherheit
last_updated: 2026-12-20
---

# Mit GitHub, Google, Apple, Microsoft oder Facebook anmelden

Nutzen Sie ein Konto, das Sie schon anderswo haben, um sich bei Monica anzumelden. Es erscheinen nur die Dienste, die Ihr Monica anbietet, etwa als **Weiter mit GitHub** oder **Weiter mit Google**. Wenn Sie keinen sehen, bietet Ihr Monica keinen an.

Ein Monica kann auch Keycloak, Auth0, Okta oder den Identitätsanbieter einer Organisation anbieten, der unter dem Namen erscheint, den die Person gegeben hat, die Ihr Monica betreibt.

## Anmelden

Wählen Sie auf dem Anmeldebildschirm **Weiter mit**, gefolgt vom Dienst. Melden Sie sich dort an, falls danach gefragt wird, und erlauben Sie Monica, Ihren Namen und Ihre E-Mail-Adresse zu sehen. Sie kehren angemeldet zu Monica zurück. Wenn Sie die Zwei-Faktor-Authentifizierung eingeschaltet haben, fragt Monica zuerst nach einem Code.

Monica schickt Ihnen jedes Mal eine E-Mail, mit einem Betreff wie **Sie haben sich mit Google bei Monica angemeldet**.

## Beim ersten Mal

Wenn niemand ein Konto mit der Adresse hat, die der Dienst liefert, erstellt Monica eines für Sie, benannt nach dem Namen, den der Dienst weitergibt, und ohne Passwort. Wenn Sie bei Apple gewählt haben, Ihre E-Mail-Adresse zu verbergen, ist die Adresse, die Monica erhält, diejenige, die Apple an Sie weiterleitet, und diese Adresse verwendet Ihr Konto. Monica bittet Sie dann, Ihre Adresse zu bestätigen, wie @doc(start.create-account) erklärt.

Wenn ein Konto diese Adresse bereits verwendet, lehnt Monica ab und sagt **Ein Konto verwendet diese E-Mail-Adresse bereits. Melden Sie sich wie gewohnt an und verbinden Sie Google dann in Ihren Sicherheitseinstellungen.** Das verhindert, dass jemand über ein Dienstkonto mit Ihrer Adresse auf Ihr Konto zugreift.

## Einen Dienst mit Ihrem Konto verbinden

::::steps
:::step title="Ihre Sicherheitseinstellungen öffnen"
Öffnen Sie Ihre Einstellungen und wählen Sie **Sicherheit und Zugriff**.
:::

:::step title="Verbinden"
Öffnen Sie **Externe Anbieter** unter **Anmeldung** und wählen Sie neben dem Dienst **Verbinden**. Monica bittet Sie zuerst zu bestätigen, dass Sie es sind.

::screenshot{label="Der Abschnitt Externe Anbieter der Sicherheitseinstellungen mit Google und einer Schaltfläche Verbinden" src="1-settings.security.index.webp"}
:::

:::step title="Zulassen"
Melden Sie sich beim Dienst an, falls danach gefragt wird, und erlauben Sie Monica den Zugriff. Sie kehren zu Monica zurück, und Monica sagt **Google meldet Sie jetzt an.**
:::
::::

Ihr Konto kann mit mehreren Diensten verbunden sein, mit jedem einmal. Einen Dienst zu verbinden fügt einen Weg zur Anmeldung hinzu und nimmt keinen davon weg.

## Einen Dienst trennen

Wählen Sie unter **Externe Anbieter** die Option **Trennen** und bestätigen Sie dann. Von da an melden Sie sich mit Ihrem Passwort oder einem Passkey an, und Monica schickt Ihnen eine E-Mail mit dem Betreff **Google wurde von Ihrem Monica-Konto getrennt**.

Sie können einen Dienst nur trennen, wenn Ihr Konto eine andere Möglichkeit zur Anmeldung hat. Wenn es weder ein Passwort noch einen Passkey hat, sagt Monica **Legen Sie ein Passwort fest oder fügen Sie einen Passkey hinzu, bevor Sie die Verbindung trennen.** Lesen Sie @doc(security.password) oder @doc(security.passkeys).

## Wenn Sie Monica selbst betreiben

Ein Dienst wird angeboten, sobald alle Einstellungen vorliegen, die er braucht, entweder in der Umgebung oder im Verwaltungsbereich unter **Anmeldung über einen externen Anbieter**. Registrieren Sie beim Dienst die Adresse `/sso/{name}/callback` Ihres Monica, wobei `{name}` der Name in der zweiten Spalte ist.

| Dienst | Name | Was Sie angeben |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (die Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, oder `APPLE_CLIENT_ID` und `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` und `ENTRA_TENANT`, um nur eine Organisation zuzulassen |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` und `OKTA_AUTH_SERVER` für einen benutzerdefinierten Autorisierungsserver |
| Jeder andere OpenID-Connect-Anbieter | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` und `OIDC_NAME` für den Namen auf der Schaltfläche |

Apple wird erst angeboten, wenn sein Paket installiert ist, mit `composer require socialiteproviders/apple`; bis dahin sagt der Verwaltungsbereich, dass es fehlt. `APPLE_PRIVATE_KEY` ist der Text des `.p8`-Schlüssels, den Apple Ihnen gibt, bei Bedarf in einer Zeile, oder der Pfad zur Datei. Monica signiert damit jedes Mal ein neues Secret, sodass nichts zu erneuern ist. Wenn Sie das Secret lieber selbst erzeugen, lassen Sie den Schlüssel leer und geben es als `APPLE_CLIENT_SECRET` an: Apple akzeptiert eines höchstens sechs Monate lang, Sie müssen also vorher ein neues erzeugen. Wenn beides angegeben ist, wird der Schlüssel verwendet. Apple akzeptiert eine Rückkehradresse nur auf einer öffentlichen Domain, die über https bereitgestellt wird, sodass es sich nicht mit einem Monica ausprobieren lässt, das auf Ihrem eigenen Computer läuft.

Keycloak, Auth0, Okta, Microsoft und die letzte Zeile verwenden OpenID Connect. Der Dienst muss über https erreichbar sein, ein Discovery-Dokument veröffentlichen und eine E-Mail-Adresse weitergeben. Microsoft gibt den Anmeldenamen weiter, den Monica als E-Mail-Adresse verwendet, wenn er die Form einer solchen hat.
