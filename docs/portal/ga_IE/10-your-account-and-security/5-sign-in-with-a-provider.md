---
id: signin.provider
title: Sínigh isteach le GitHub, Google, Apple, Microsoft nó Facebook
description: Úsáid cuntas GitHub, Google, Apple, Microsoft nó Facebook chun síniú isteach, agus nasc ceann acu le cuntas atá agat cheana.
slug: sinigh-isteach-le-solathrai
section: do-chuntas-agus-slandail
last_updated: 2026-12-20
---

# Sínigh isteach le GitHub, Google, Apple, Microsoft nó Facebook

Úsáid cuntas atá agat in áit eile chun síniú isteach i Monica. Ní thaispeántar ach na seirbhísí a thairgeann do Monica, mar **Lean ar aghaidh le GitHub**, **Lean ar aghaidh le Google**, agus mar sin de. Mura bhfeiceann tú aon cheann, ní thairgeann do Monica aon cheann.

Is féidir le Monica Keycloak, Auth0, Okta, nó soláthraí aitheantais eagraíochta a thairiscint freisin, agus bíonn sé le feiceáil faoin ainm a thug an duine a óstálann do Monica air.

## Sínigh isteach

Ar an scáileán síniú isteach, roghnaigh **Lean ar aghaidh le**, agus an tseirbhís ina dhiaidh. Sínigh isteach ansin má iarrann sé sin, agus lig do Monica d’ainm agus do sheoladh ríomhphoist a fheiceáil. Filleann tú ar Monica, sínithe isteach. Má chas tú ar fhíordheimhniú dhá fhachtóir, iarrann Monica cód ar dtús.

Seolann Monica ríomhphost chugat gach uair, le hábhar mar **Shínigh tú isteach i Monica le Google**.

## An chéad uair

Mura bhfuil cuntas ag aon duine leis an seoladh a thugann an tseirbhís, cruthaíonn Monica ceann duit, ainmnithe de réir an ainm a chomhroinneann an tseirbhís, gan pasfhocal. Má roghnaigh tú do sheoladh ríomhphoist a cheilt ag Apple, is é an seoladh a fhaigheann Monica an ceann a chuireann Apple ar aghaidh chugat, agus is é sin an seoladh a úsáideann do chuntas. Iarrann sí ort ansin do sheoladh a dheimhniú, mar a mhíníonn @doc(start.create-account).

Má úsáideann cuntas an seoladh sin cheana, diúltaíonn Monica agus deir sí **Tá cuntas ann cheana a úsáideann an seoladh ríomhphoist sin. Sínigh isteach mar is gnách, agus ansin nasc Google ó do shocruithe slándála.** Cuireann sé seo cosc ar dhuine teacht ar do chuntas trí chuntas seirbhíse a bhfuil do sheoladh aige.

## Nasc seirbhís le do chuntas

::::steps
:::step title="Oscail do shocruithe slándála"
Oscail do shocruithe agus roghnaigh **Slándáil agus rochtain**.
:::

:::step title="Nasc"
Oscail **Soláthraithe seachtracha**, faoi **Síniú isteach**, agus roghnaigh **Ceangal** in aice leis an tseirbhís. Iarrann Monica ort deimhniú gur tusa atá ann ar dtús.

::screenshot{label="An rannán Soláthraithe seachtracha de na socruithe slándála, le Google liostaithe agus cnaipe Ceangal" src="1-settings.security.index.webp"}
:::

:::step title="Ceadaigh é"
Sínigh isteach sa tseirbhís má iarrann sí sin, agus ceadaigh Monica. Filleann tú ar Monica, a deir **Síníonn Google isteach tú anois.**
:::
::::

Is féidir do chuntas a nascadh le roinnt seirbhísí, gach ceann acu uair amháin. Má nascann tú ceann, cuirtear bealach isteach leis agus ní bhaintear aon cheann.

## Dínasc seirbhís

Faoi **Soláthraithe seachtracha**, roghnaigh **Dínasc**, agus ansin deimhnigh. Síníonn tú isteach le do phasfhocal nó le paseochair as sin amach, agus seolann Monica ríomhphost chugat leis an ábhar **Dínascadh Google ó do chuntas Monica**.

Ní féidir leat seirbhís a dhínascadh ach amháin nuair atá bealach eile isteach ag do chuntas. Mura bhfuil pasfhocal ná paseochair aige, deir Monica **Socraigh pasfhocal nó cuir paseochair leis sula ndínascann tú é.** Féach @doc(security.password) nó @doc(security.passkeys).

## Má óstálann tú Monica

Tairgtear seirbhís nuair a bhíonn gach socrú a theastaíonn uaithi curtha ar fáil, sa timpeallacht nó sa spás riaracháin, faoi **Síniú isteach le soláthraí seachtrach**. Ag an tseirbhís, cláraigh seoladh `/sso/{name}/callback` do Monica, áit arb é `{name}` an t-ainm sa dara colún.

| Seirbhís | Ainm | An méid a chuireann tú ar fáil |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (ID na Seirbhísí), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, nó `APPLE_CLIENT_ID` agus `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, agus `ENTRA_TENANT` chun glacadh le heagraíocht amháin |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, agus `OKTA_AUTH_SERVER` do fhreastalaí údaraithe saincheaptha |
| Aon soláthraí OpenID Connect eile | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET`, agus `OIDC_NAME` don ainm ar an gcnaipe |

Ní thairgtear Apple ach nuair a bhíonn a phacáiste suiteáilte, le `composer require socialiteproviders/apple`; go dtí sin deir an spás riaracháin go bhfuil sé ar iarraidh. Is é `APPLE_PRIVATE_KEY` téacs an eochair `.p8` a thugann Apple duit, ar líne amháin más gá, nó an cosán chuig an gcomhad. Síníonn Monica rún nua leis gach uair, mar sin níl aon rud le hathnuachan. Más fearr leat an rún a ghiniúint tú féin, fág an eochair folamh agus cuir ar fáil é mar `APPLE_CLIENT_SECRET`: glacann Apple le ceann ar feadh sé mhí ar a mhéad, mar sin beidh ort ceann nua a ghiniúint roimh sin. Nuair a chuirtear an dá cheann ar fáil, úsáidtear an eochair. Ní ghlacann Apple le seoladh fillte ach ar fearann poiblí a sheirbheáiltear thar https, mar sin ní féidir é a thriail ar Monica atá ag rith ar do ríomhaire féin.

Úsáideann Keycloak, Auth0, Okta, Microsoft agus an líne dheireanach OpenID Connect. Caithfear an tseirbhís a shroicheadh thar https, doiciméad fionnachtana a fhoilsiú, agus seoladh ríomhphoist a chomhroinnt. Comhroinneann Microsoft an t-ainm síniú isteach, a úsáideann Monica mar sheoladh ríomhphoist nuair a bhíonn cruth seolta air.
