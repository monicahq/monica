---
id: signin.provider
title: Entrar com GitHub, Google, Apple, Microsoft ou Facebook
description: Use uma conta do GitHub, Google, Apple, Microsoft ou Facebook para entrar e conecte uma a uma conta que você já tem.
slug: entrar-com-um-provedor
section: sua-conta-e-seguranca
last_updated: 2026-12-20
---

# Entrar com GitHub, Google, Apple, Microsoft ou Facebook

Use uma conta que você já tem em outro lugar para entrar no Monica. Só aparecem os serviços que o seu Monica oferece, como **Continuar com GitHub**, **Continuar com Google** e assim por diante. Se você não vê nenhum, o seu Monica não oferece nenhum.

Um Monica também pode oferecer Keycloak, Auth0, Okta ou o provedor de identidade de uma organização, que aparece com o nome que quem hospeda o seu Monica lhe deu.

## Entre

Na tela de entrada, escolha **Continuar com** seguido do serviço. Entre lá, se ele pedir, e permita que o Monica veja seu nome e seu endereço de e-mail. Você volta ao Monica, já conectado. Se ativou a autenticação em dois passos, o Monica pede um código antes.

O Monica envia um e-mail a cada vez, com um assunto como **Você entrou no Monica com Google**.

## A primeira vez

Se ninguém tem uma conta com o endereço que o serviço informa, o Monica cria uma para você, com o nome que o serviço compartilha e sem senha. Se você escolheu ocultar seu endereço de e-mail na Apple, o endereço que o Monica recebe é o que a Apple encaminha a você, e é esse o endereço que a sua conta usa. O Monica então pede que você confirme seu endereço, como explica @doc(start.create-account).

Se uma conta já usa esse endereço, o Monica recusa e diz **Uma conta já usa esse endereço de e-mail. Faça login como de costume e depois conecte o Google nas suas configurações de segurança.** Isso impede que alguém chegue à sua conta por meio de uma conta de serviço com o seu endereço.

## Conecte um serviço à sua conta

::::steps
:::step title="Abra suas configurações de segurança"
Abra suas configurações e escolha **Segurança e acessos**.
:::

:::step title="Conecte"
Abra **Provedores externos**, em **Acesso**, e escolha **Conectar** ao lado do serviço. O Monica pede primeiro que você confirme que é você.

::screenshot{label="A seção Provedores externos das configurações de segurança, listando o Google com um botão Conectar" src="1-settings.security.index.webp"}
:::

:::step title="Permita"
Entre no serviço, se ele pedir, e permita o Monica. Você volta ao Monica, que diz **O Google agora faz seu login.**
:::
::::

Sua conta pode estar conectada a vários serviços, cada um uma única vez. Conectar um acrescenta uma forma de entrar e não tira nenhuma.

## Desconecte um serviço

Em **Provedores externos**, escolha **Desconectar** e confirme. A partir daí você entra com sua senha ou com uma chave de acesso, e o Monica envia um e-mail com o assunto **O Google foi desconectado da sua conta Monica**.

Você só pode desconectar um serviço quando a sua conta tem outra forma de entrada. Se ela não tem nem senha nem chave de acesso, o Monica diz **Defina uma senha ou adicione uma chave de acesso antes de desconectá-lo.** Veja @doc(security.password) ou @doc(security.passkeys).

## Se você hospeda o Monica

Um serviço é oferecido quando todos os ajustes de que ele precisa são fornecidos, no ambiente ou no espaço de administração, em **Acesso por meio de um provedor externo**. No serviço, registre o endereço `/sso/{name}/callback` do seu Monica, em que `{name}` é o nome da segunda coluna.

| Serviço | Nome | O que fornecer |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (o Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, ou `APPLE_CLIENT_ID` e `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` e `ENTRA_TENANT` para aceitar uma única organização |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` e `OKTA_AUTH_SERVER` para um servidor de autorização personalizado |
| Qualquer outro provedor OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` e `OIDC_NAME` para o nome no botão |

A Apple só é oferecida depois que o pacote dela é instalado, com `composer require socialiteproviders/apple`; até lá, o espaço de administração informa que ele está faltando. `APPLE_PRIVATE_KEY` é o texto da chave `.p8` que a Apple fornece, em uma única linha se for preciso, ou o caminho do arquivo. O Monica assina um novo segredo com ela a cada vez, então não há nada a renovar. Se você prefere gerar o segredo por conta própria, deixe a chave vazia e informe-o como `APPLE_CLIENT_SECRET`: a Apple aceita um por no máximo seis meses, então será preciso gerar um novo antes disso. Quando os dois são informados, a chave é a usada. A Apple só aceita um endereço de retorno em um domínio público servido por https, então não é possível testá-la com um Monica rodando no seu próprio computador.

Keycloak, Auth0, Okta, Microsoft e a última linha usam OpenID Connect. O serviço precisa ser acessado por https, publicar um documento de descoberta e compartilhar um endereço de e-mail. A Microsoft compartilha o nome de entrada, que o Monica usa como endereço de e-mail quando ele tem o formato de um.
