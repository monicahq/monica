---
id: security.api-keys
title: Gumawa ng API key
description: Gumawa ng key na magpapahintulot sa isang script, AI assistant o address book ng telepono mo na kumilos bilang ikaw, at alamin kung bakit minsan lang itong ipinapakita ng Monica.
slug: gumawa-ng-api-key
section: ang-iyong-account-at-seguridad
last_updated: 2026-11-20
---

# Gumawa ng API key

Hinahayaan ng API key ang isang script, AI assistant o ang contacts app sa telepono mo na kumilos bilang ikaw, nang eksakto sa akseso na mayroon ka. Ipinaliliwanag ng @doc(integrations.overview) kung alin sa mga ito ang kailangan mo.

## Gumawa ng key

::::steps
:::step title="Buksan ang mga setting ng seguridad mo"
Buksan ang mga setting mo, piliin ang **Seguridad at akseso**, buksan ang **Mga API key** sa ilalim ng **Ang kumikilos bilang ikaw**, at piliin ang **Gumawa ng key**.

::screenshot{label="Ang seksyong Mga API key ng mga setting ng seguridad, na may button na Gumawa ng key at wala pang key" src="1-settings.security.index.webp"}
:::

:::step title="Pangalanan ito"
Sa **Pangalan**, mag-type ng makikilala mo pagkalipas ng isang taon, gaya ng `Address book sa telepono` o ang pangalan ng script.
:::

:::step title="Sabihin kung ano ang gagamit nito"
Sa **Ano ang gagamit ng key na ito**, piliin ang **Personal na script** o **AI assistant**. Ginagamit lang ito para mapagkaiba ang mga key mo sa listahan at sa mga log mo. Wala itong binabago sa naaabot ng key.
:::

:::step title="Magpasya tungkol sa mga sensitibong field"
Iwanang naka-off ang **Payagan ang key na ito na basahin ang halaga ng mga field na markado bilang sensitibo** maliban kung kailangan ng isang device ang mga ito. Mababasa ng ibang application sa telepono ang address book nito.
:::

:::step title="Likhain ito"
Piliin ang **Gumawa ng key**. Hihilingin muna ng Monica na kumpirmahin mong ikaw ito.
:::
::::

:::warning
Kopyahin na ang key ngayon, gamit ang **Kopyahin sa clipboard**. Ito lang ang pagkakataon na maipapakita ito ng Monica: ang naitatabi lang nito ay isang ginulong bersyon. Kung mawala mo ito, bawiin ito at gumawa ng isa pa.
:::

Hindi nag-e-expire nang kusa ang key. Ipinapakita ng listahan kung kailan ginawa at huling ginamit ang bawat key.

## Gamitin ito sa telepono mo

Buksan ang **Mga contacts at calendar app**, pagkatapos ng **Mga API key**, para makita ang address. Sa contacts app ng telepono o computer mo, gamitin ang address na iyon, ang email address mo, at isang API key bilang password. Hindi gumagana roon ang password ng account mo. Ipinapakita ng [CardDAV at CalDAV](/docs/carddav) ang bawat device.

Para sa mga script, ipinaliliwanag ng [sanggunian ng API](/docs/api) kung paano ipadala ang key.

## Bawiin ang key

Piliin ang **Bawiin** sa key, pagkatapos ay kumpirmahin. Titigil agad sa paggana ang anumang gumagamit pa nito, at hindi na mababawi ang key.
