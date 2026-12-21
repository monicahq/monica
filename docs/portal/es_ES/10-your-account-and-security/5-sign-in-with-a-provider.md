---
id: signin.provider
title: Iniciar sesión con GitHub, Google, Apple, Microsoft o Facebook
description: Use una cuenta de GitHub, Google, Apple, Microsoft o Facebook para iniciar sesión, y conecte una a una cuenta que ya tiene.
slug: iniciar-sesion-con-un-proveedor
section: su-cuenta-y-su-seguridad
last_updated: 2026-12-20
---

# Iniciar sesión con GitHub, Google, Apple, Microsoft o Facebook

Use una cuenta que ya tiene en otro sitio para iniciar sesión en Monica. Solo aparecen los servicios que ofrece su Monica, como **Continuar con GitHub**, **Continuar con Google**, etcétera. Si no ve ninguno, su Monica no ofrece ninguno.

Una Monica también puede ofrecer Keycloak, Auth0, Okta o el proveedor de identidad de una organización, que aparece con el nombre que le dio quien aloja su Monica.

## Inicie sesión

En la pantalla de inicio de sesión, elija **Continuar con**, seguido del servicio. Inicie sesión allí si se lo pide y permita que Monica vea su nombre y su dirección de correo. Volverá a Monica con la sesión iniciada. Si activó la autenticación de dos factores, Monica le pide antes un código.

Monica le envía un correo cada vez, con un asunto como **Ha iniciado sesión en Monica con Google**.

## La primera vez

Si nadie tiene una cuenta con la dirección que da el servicio, Monica crea una para usted, con el nombre que comparte el servicio y sin contraseña. Si eligió ocultar su dirección de correo en Apple, la dirección que recibe Monica es la que Apple le reenvía, y esa es la dirección que usa su cuenta. A continuación le pide que confirme su dirección, como explica @doc(start.create-account).

Si una cuenta ya usa esa dirección, Monica la rechaza y dice **Una cuenta ya usa esa dirección de correo electrónico. Inicie sesión como de costumbre y luego conecte Google desde sus ajustes de seguridad.** Así se evita que alguien llegue a su cuenta a través de una cuenta de un servicio con su dirección.

## Conecte un servicio a su cuenta

::::steps
:::step title="Abra sus ajustes de seguridad"
Abra sus ajustes y elija **Seguridad y acceso**.
:::

:::step title="Conecte"
Abra **Proveedores externos**, bajo **Acceso**, y elija **Conectar** junto al servicio. Monica le pide antes que confirme que es usted.

::screenshot{label="La sección Proveedores externos de los ajustes de seguridad, con Google y un botón Conectar" src="1-settings.security.index.webp"}
:::

:::step title="Permítalo"
Inicie sesión en el servicio si se lo pide y permita Monica. Volverá a Monica, que dice **Google ahora inicia su sesión.**
:::
::::

Su cuenta puede estar conectada a varios servicios, cada uno una sola vez. Conectar uno añade una forma de entrar y no quita ninguna.

## Desconecte un servicio

Bajo **Proveedores externos**, elija **Desconectar** y confirme. A partir de entonces inicia sesión con su contraseña o con una clave de acceso, y Monica le envía un correo con el asunto **Google se desconectó de su cuenta de Monica**.

Solo puede desconectar un servicio cuando su cuenta tiene otra forma de entrar. Si no tiene ni contraseña ni clave de acceso, Monica dice **Establezca una contraseña o añada una clave de acceso antes de desconectarlo.** Consulte @doc(security.password) o @doc(security.passkeys).

## Si usted aloja Monica

Un servicio se ofrece cuando están definidos todos los ajustes que necesita, ya sea en el entorno o en el espacio de administración, bajo **Acceso con un proveedor externo**. En el servicio, registre la dirección `/sso/{name}/callback` de su Monica, donde `{name}` es el nombre de la segunda columna.

| Servicio | Nombre | Qué debe indicar |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (el Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, o `APPLE_CLIENT_ID` y `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` y `ENTRA_TENANT` para aceptar solo una organización |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` y `OKTA_AUTH_SERVER` para un servidor de autorización personalizado |
| Cualquier otro proveedor de OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` y `OIDC_NAME` para el nombre del botón |

Apple se ofrece solo cuando su paquete está instalado, con `composer require socialiteproviders/apple`; hasta entonces el espacio de administración indica que falta. `APPLE_PRIVATE_KEY` es el texto de la clave `.p8` que le da Apple, en una sola línea si hace falta, o la ruta al archivo. Monica firma con ella un secreto nuevo cada vez, así que no hay nada que renovar. Si prefiere generar el secreto usted mismo, deje la clave vacía e indíquelo como `APPLE_CLIENT_SECRET`: Apple acepta uno durante seis meses como máximo, así que tendrá que generar uno nuevo antes de que pasen. Cuando se indican ambos, se usa la clave. Apple solo acepta una dirección de retorno en un dominio público servido por https, de modo que no se puede probar en una Monica que se ejecuta en su propio ordenador.

Keycloak, Auth0, Okta, Microsoft y la última línea usan OpenID Connect. Hay que poder llegar al servicio por https, debe publicar un documento de descubrimiento y compartir una dirección de correo. Microsoft comparte el nombre de inicio de sesión, que Monica usa como dirección de correo cuando tiene la forma de una.
