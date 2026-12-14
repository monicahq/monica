---
id: security.assistants
title: Pamahalaan ang mga nakakonektang app mo
description: Tingnan ang bawat app na pinayagan mong makaabot sa account mo, ang Monica app sa telepono o isang AI assistant, at i-disconnect ang mga hindi mo na ginagamit.
slug: pamahalaan-ang-mga-nakakonektang-app-mo
section: ang-iyong-account-at-seguridad
last_updated: 2026-12-10
---

# Pamahalaan ang mga nakakonektang app mo

May mga app na umaabot sa account mo sa pamamagitan ng paghiling na mag-sign in ka at aprubahan sila, sa halip na gumamit ng API key: ang Monica app sa telepono mo, o isang AI assistant tulad ng Claude o ChatGPT. Ang bawat pag-apruba ay isang koneksyon. Kumikilos ang app bilang ikaw hanggang sa mag-sign out ito, hindi magamit sa loob ng 30 araw, o i-disconnect mo ito.

Pareho ang paraan ng pag-sign in ng bawat app. Binubuksan ng Monica ang pahina ng pag-sign in nito, nagsa-sign in ka gaya ng dati, pagkatapos ay itinatanong ng Monica ang **Kumonekta** na sinusundan ng pangalan ng app, kasama ang address kung saan ka nito ibabalik. Piliin lang ang **Payagan** kung ikaw mismo ang nagsimula ng koneksyon, dahil ang app ang nagpapangalan sa sarili nito. Itinatanong ito ng Monica sa bawat pagkonekta ng isang app, kahit ang pinayagan mo na noon.

Para ikonekta ang app sa telepono mo, tingnan ang @doc(security.mobile-app). Ipinaliliwanag ng [gabay sa MCP](/docs/mcp) kung paano ikonekta ang isang assistant.

## Tingnan ang mga nakakonektang app mo

Buksan ang mga setting mo at piliin ang **Seguridad at akseso**. Sa ilalim ng **Ang kumikilos bilang ikaw**, buksan ang **Mga nakakonektang app**. Inililista nito ang bawat koneksyon, pinakabago muna. Ang telepono mo, halimbawa, ay lalabas bilang **Pixel 9**, na sinusundan ng **Monica for mobile**, kung ano ang maaari nitong gawin, kung kailan ito kumonekta at kung kailan ito huling ginamit. Lalabas ang isang assistant sa sarili nitong pangalan. Kapag walang nakakonekta, sinasabi nitong **Walang nakakonektang app**.

Sariling koneksyon ang bawat pag-sign in. Dalawang linya ang dalawang telepono, at dalawang linya rin ang assistant na dalawang beses mong ikinonekta. Ang app na gumagamit ng API key sa halip ay nakalista sa ilalim ng **Mga API key**. Tingnan ang @doc(security.api-keys).

:::note
Ang assistant na ikinonekta mo bago nilista ang mga koneksyon ay lalabas bilang isang linya para sa lahat ng akseso nito. Patuloy itong gagana, at ang pag-disconnect dito ay puputol sa lahat ng iyon.
:::

## Mag-disconnect ng app

Gawin ito kapag nawala mo ang telepono, ibinenta mo ito, o hindi mo na ginagamit ang isang assistant.

:::warning
Mawawalan agad ng akseso ang app at kailangan ka nitong tanungin muli bago ito makabalik.
:::

::::steps
:::step title="Magsimula"
Piliin ang **I-disconnect** sa app.
:::

:::step title="Kumpirmahin"
Sinasabi ng Monica na mawawalan agad ng akseso ang app at mananatili ang iba mong koneksyon. Piliin ang **I-disconnect**. Hihilingin muna ng Monica na kumpirmahin mong ikaw ito.
:::
::::

Sinasabi ng Monica na na-disconnect ang app. Patuloy na gagana ang iba mong telepono, assistant at API key. Ang pag-log out mula sa app ay may parehong epekto sa koneksyong iyon lang.

## Kapag may iniulat na problema ang isang assistant

Kapag pumalya, nawawala o nanlilinlang sa isang assistant ang isang tool ng Monica, maaaring magpadala ang assistant ng ulat sa mga administrador ng Monica mo, para maayos nila ang tool. Hinihiling dito na ilarawan ang kahilingan mo sa sarili nitong salita at huwag isama ang mga pangalan, petsa at iba pang detalye mula sa mga kaban mo. Sinasabi ng ulat kung aling account ito nanggaling.

Lumalabas ang bawat ulat sa log ng account mo, at lumalabas ang tawag sa aktibidad ng integrasyon mo.

## Tingnan ang ginawa ng isang app o key

Buksan ang mga setting mo, piliin ang **Seguridad at akseso**, buksan ang **Mga nakakonektang app**, pagkatapos ay piliin ang **Tingnan ang aktibidad ng integrasyon**. Inililista nito ang bawat kahilingang ginawa ng isang API key, nakakonektang app o assistant sa account mo, pinakabago muna, kasama ang mga binasa lang nito at ang mga tinanggihan ng Monica. Piliin ang **Aktibidad** sa tabi ng isang key o app para makita ang mga kahilingan lang nito.

Sinasabi ng bawat kahilingan kung aling key o app ang gumawa nito, ano ang hiniling nito, paano ito natapos at gaano ito katagal. Buksan ito para makita ang internet address na pinagmulan nito at ang mga pagbabagong ginawa nito, na lumalabas din sa @doc(account.logs). Ang app o key na inalis mo ay nananatili ang pangalan dito, na may marka na **Hindi na nakakonekta**.

Ang mga identifier lang ng mga record na pinangalanan ng kahilingan ang itinatabi ng Monica, hindi kailanman ang ipinadala o natanggap nito. Inaalis ang mga kahilingan pagkalipas ng 90 araw, o ng panahong itinakda ng instance mo.
