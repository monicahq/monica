---
id: signin.provider
title: Iniciar sessão com GitHub, Google, Apple, Microsoft ou Facebook
description: Use uma conta do GitHub, Google, Apple, Microsoft ou Facebook para iniciar sessão e associe uma a uma conta que já tem.
slug: iniciar-sessao-com-um-fornecedor
section: a-sua-conta-e-a-seguranca
last_updated: 2026-12-20
---

# Iniciar sessão com GitHub, Google, Apple, Microsoft ou Facebook

Use uma conta que já tem noutro serviço para iniciar sessão no Monica. Só aparecem os serviços que o seu Monica oferece, como **Continuar com GitHub**, **Continuar com Google**, e assim por diante. Se não vir nenhum, o seu Monica não oferece nenhum.

Um Monica também pode oferecer Keycloak, Auth0, Okta ou o fornecedor de identidade de uma organização, que aparece com o nome que quem aloja o seu Monica lhe deu.

## Iniciar sessão

No ecrã de início de sessão, escolha **Continuar com**, seguido do serviço. Inicie sessão nesse serviço, se lho pedir, e permita que o Monica veja o seu nome e o seu endereço de e-mail. Volta ao Monica, com a sessão iniciada. Se ativou a autenticação em dois passos, o Monica pede primeiro um código.

O Monica envia-lhe um e-mail de cada vez, com um assunto como **Iniciou sessão no Monica com Google**.

## Da primeira vez

Se ninguém tem uma conta com o endereço que o serviço fornece, o Monica cria uma para si, com o nome que o serviço partilha e sem palavra-passe. Se escolheu ocultar o seu endereço de e-mail na Apple, o endereço que o Monica recebe é o que a Apple lhe reencaminha, e é esse o endereço que a sua conta utiliza. O Monica pede-lhe então que confirme o seu endereço, como explica @doc(start.create-account).

Se já existe uma conta com esse endereço, o Monica recusa e diz **Já existe uma conta com esse endereço de e-mail. Inicie sessão como habitualmente e depois ligue o Google nas suas definições de segurança.** Isto impede que alguém aceda à sua conta através da conta de um serviço com o seu endereço.

## Associar um serviço à sua conta

::::steps
:::step title="Abrir as definições de segurança"
Abra as suas definições e escolha **Segurança e acessos**.
:::

:::step title="Conectar"
Abra **Fornecedores externos**, em **Acesso**, e escolha **Conectar** junto ao serviço. O Monica pede-lhe primeiro que confirme que é você.

::screenshot{label="A secção Fornecedores externos das definições de segurança, com o Google listado e um botão Conectar" src="1-settings.security.index.webp"}
:::

:::step title="Permitir"
Inicie sessão no serviço, se lho pedir, e permita o Monica. Volta ao Monica, que diz **O Google passa agora a iniciar a sua sessão.**
:::
::::

A sua conta pode estar associada a vários serviços, cada um uma só vez. Associar um acrescenta uma forma de iniciar sessão e não tira nenhuma.

## Desligar um serviço

Em **Fornecedores externos**, escolha **Desligar** e confirme. A partir daí, inicia sessão com a sua palavra-passe ou com uma chave de acesso, e o Monica envia-lhe um e-mail com o assunto **O Google foi desligado da sua conta Monica**.

Só pode desligar um serviço quando a sua conta tem outra forma de entrar. Se não tiver nem palavra-passe nem chave de acesso, o Monica diz **Defina uma palavra-passe ou adicione uma chave de acesso antes de o desligar.** Consulte @doc(security.password) ou @doc(security.passkeys).

## Se aloja o Monica

Um serviço é oferecido quando todas as definições de que precisa estão indicadas, no ambiente ou no espaço de administração, em **Acesso através de um fornecedor externo**. No serviço, registe o endereço `/sso/{name}/callback` do seu Monica, em que `{name}` é o nome indicado na segunda coluna.

| Serviço | Nome | O que tem de indicar |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (o Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, ou `APPLE_CLIENT_ID` e `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` e `ENTRA_TENANT` para aceitar apenas uma organização |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` e `OKTA_AUTH_SERVER` para um servidor de autorização personalizado |
| Qualquer outro fornecedor OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` e `OIDC_NAME` para o nome no botão |

A Apple só é oferecida depois de o seu pacote estar instalado, com `composer require socialiteproviders/apple`; até lá, o espaço de administração diz que está em falta. `APPLE_PRIVATE_KEY` é o texto da chave `.p8` que a Apple lhe dá, numa só linha se for preciso, ou o caminho para o ficheiro. O Monica assina um novo segredo com ela de cada vez, pelo que não há nada a renovar. Se preferir gerar o segredo você mesmo, deixe a chave vazia e indique-o em `APPLE_CLIENT_SECRET`: a Apple aceita um durante seis meses, no máximo, por isso terá de gerar um novo antes disso. Quando ambos estão indicados, é usada a chave. A Apple só aceita um endereço de retorno num domínio público servido por https, pelo que não pode ser experimentada num Monica a funcionar no seu próprio computador.

Keycloak, Auth0, Okta, Microsoft e a última linha usam OpenID Connect. O serviço tem de ser acedido por https, publicar um documento de descoberta e partilhar um endereço de e-mail. A Microsoft partilha o nome de início de sessão, que o Monica usa como endereço de e-mail quando tem a forma de um.
