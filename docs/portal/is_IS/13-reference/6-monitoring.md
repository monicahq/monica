---
id: hosting.monitoring
title: Fylgstu með uppsetningunni þinni með Sentry
description: Tengdu þína eigin Monica við Sentry til að sjá villur hennar, telja hvað hún gerir og finna hvar hæg síða eyðir tímanum.
slug: fylgstu-med-uppsetningunni-thinni-med-sentry
section: uppflettiefni
last_updated: 2026-12-04
---

# Fylgstu með uppsetningunni þinni með Sentry

Þessi síða er fyrir þann sem rekur sína eigin Monicu. Ef þú notar Monicu á monicahq.com er ekkert hér sem þú þarft að setja upp.

[Sentry](https://sentry.io) er eftirlitsþjónusta. Þegar Monica þekkir vistfang Sentry-verkefnis sendir hún þrenns konar upplýsingar þangað:

- **Villur**, hverja með því sem leiddi til hennar, svo þú heyrir af vandamáli áður en fólkið sem notar uppsetninguna þína segir þér frá því.
- **Mælingar**, talningar á því sem uppsetningin gerir: hve margir skráðu sig inn í þessari viku, hve margir tölvupóstar fóru út, hve oft aðstoðarmaður kallaði á verkfæri.
- **Prófílar**, sem sýna hvar hæg síða eða hægt bakgrunnsverk eyðir tímanum, fall fyrir fall.

Þú þarft ekkert af þessu til að reka Monicu. Notaðu það þegar þú vilt vita að uppsetningin þín sé heilbrigð án þess að lesa annála hennar, eða þegar eitthvað er hægt og þú vilt vita hvers vegna.

## Tengja uppsetninguna

Búðu til verkefni í Sentry, af gerðinni Laravel, og afritaðu vistfangið sem Sentry gefur því (það byrjar á `https://` og endar á tölu). Stilltu það síðan í stillingum uppsetningarinnar:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

Frá því augnabliki berast villur og mælingar til Sentry. Hafðu vistfangið autt og ekkert fer út úr uppsetningunni þinni.

## Stillingarnar

| Stilling | Hvað hún gerir | Sjálfgefið |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | Vistfang Sentry-verkefnisins þíns. Ekkert er sent á meðan það er autt. | Autt |
| `SENTRY_ENABLE_METRICS` | Sendir mælingarnar hér að neðan. Stilltu það á `false` til að halda villunum og stöðva talningarnar. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | Hlutfall beiðna og verka sem Sentry fylgir frá upphafi til enda, frá `0` til `1`. | Slökkt |
| `SENTRY_PROFILES_SAMPLE_RATE` | Hlutfall þeirra beiðna og verka sem fylgt er sem er einnig sett í prófíl, frá `0` til `1`. | Slökkt |

`0.1` þýðir ein af hverjum tíu. `1` þýðir allar, sem er rétt á meðan þú prófar en kostnaðarsamt í annasamri uppsetningu.

## Hvað er mælt

Hver mæling er talning. Sentry sýnir hve oft hún gerðist á tímabilinu sem þú velur og leyfir þér að skipta talningunni eftir eigindum hennar.

| Mæling | Talin þegar | Eigindi |
| --- | --- | --- |
| `account.created` | Einhver býr til aðgang | `method`: `password`, `passkey` eða `provider` |
| `account.deleted` | Aðgangi er eytt | `requested_by`: `owner` eða `administrator` |
| `sign_in` | Manneskja skráir sig inn, eða er hafnað | `method`: `password`, `email_link`, `passkey` eða `provider`. `outcome`: `accepted` eða `refused` |
| `email.sent` | Tölvupóstur fer út | `type`: tegund tölvupóstsins, til dæmis `login_failed` eða `new_login`, eða `other` fyrir tölvupóst sem Monica geymir ekki í dagbók aðgangsins |
| `mcp.tool_called` | Aðstoðarmaður tengdur yfir MCP kallar á verkfæri | `tool`: heiti verkfærisins, eða `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` eða `error` |
| `data.transferred` | Útflutningi aðgangs, innflutningi aðgangs eða vCard-útflutningi lýkur | `kind`: `account_export`, `account_import` eða `vcard_export`. `outcome`: `succeeded`, `failed` eða `refused` |

Nokkur atriði gera talningarnar auðveldari að lesa:

- Innskráning með tveggja þátta auðkenningu telst einu sinni, þegar öðru skrefinu lýkur.
- Forrit eða aðstoðarmaður sem notar lykil sinn eða tengingu er ekki innskráning, svo hún er ekki talin.
- Útflutningur hóps sem vCard telur eitt fyrir hvert kort í skránni.
- Eitthvað sem var afturkallað áður en því lauk, vegna villu, telst ekki gert.

Beiðnir, gagnagrunnsfyrirspurnir og verk eru ekki mæld hér: tímalengd þeirra berst nú þegar til Sentry þegar þú stillir hlutfall rakningar.

## Finna hvar hæg síða eyðir tímanum

Til að taka prófíl þarf tvennt.

Fyrst þarf rakning að vera á, því Monica setur aðeins í prófíl beiðni eða verk sem Sentry fylgir nú þegar. Stilltu bæði hlutföllin:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Með þessum gildum fylgir Sentry einni beiðni af hverjum tíu og setur hverja sem það fylgir í prófíl. Hlutfall prófíla án hlutfalls rakningar setur ekkert í prófíl.

Í öðru lagi þarf PHP Excimer-viðbótina, sem skráir hvað kóðinn er að gera á meðan hann keyrir. Docker-mynd Monicu inniheldur hana nú þegar. Ef þú setur Monicu upp á þínum eigin netþjóni skaltu setja hana upp með `pecl install excimer` og virkja hana, og endurræsa svo PHP. Án hennar virkar hver síða samt og Sentry fær einfaldlega engan prófíl.

Í Sentry, opnaðu hæga beiðni undir **Traces**. Prófíllinn er festur við hana og sýnir hvaða föll tóku tímann.

:::note
Heilsuathuguninni á `/up` er aldrei fylgt og hún er aldrei sett í prófíl, svo eftirlitsþjónusta sem athugar hana á hverri mínútu fyllir ekki Sentry-verkefnið þitt.
:::

## Hvað fer út úr uppsetningunni

Monica sendir aldrei innihald tengiliðaskrár til Sentry. Mæling ber aðeins gildin sem talin eru upp hér að ofan, öll valin af föstum lista: aldrei aðgang, manneskju, hvelfingu, netfang eða neitt sem einhver skrifaði. Monica hefur líka slökkt á söfnun Sentry á persónuupplýsingum, til dæmis vistföngum þeirra sem senda beiðnir.

Villuskýrsla inniheldur staðinn í kóðanum þar sem hún átti sér stað og prófíll inniheldur heiti fallanna sem keyrðu.

## Næstu skref

- Skoðaðu tölurnar sem Monica vinnur með í @doc(reference.limits).
- Sjáðu hvaða tölvupósta uppsetningin þín sendir í @doc(reference.emails).
