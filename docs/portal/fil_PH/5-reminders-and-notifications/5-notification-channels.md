---
id: notifications.channels
title: Piliin kung paano ka masasabihan
description: I-on o i-off ang mga channel na sa app, email, Telegram at text message, at magpadala ng pagsubok para makita kung ano ang darating.
slug: mga-channel-ng-notipikasyon
section: mga-paalala-at-notipikasyon
last_updated: 2026-10-29
---

# Piliin kung paano ka masasabihan

Ang channel ay paraan para maabot ka ng Monica. Ang bawat paalalang takda na ay ipinapadala nang isang beses sa bawat channel na in-on mo, kaya isang beses mo lang pipiliin ang mga channel mo, hindi para sa bawat paalala.

Para makita ang mga ito, buksan ang mga setting mo at piliin ang **Mga notipikasyon**.

::screenshot{label="Ang screen ng mga setting ng Mga notipikasyon, na naka-on ang Sa app at Email, bawat isa ay may button na Magpadala ng pagsubok at preview ng darating" src="1-settings.notifications.index.webp"}

## Ang mga channel

- **Sa app.** May card na lilitaw sa kanang ibaba ng anumang pahinang kinaroroonan mo, at mananatili hanggang isara mo. Naaabot ka lang nito habang ginagamit mo ang Monica. Naka-on ito mula sa simula.
- **Email.** Isang email bawat notipikasyon, ipinapadala sa address na ginagamit mo sa pag-sign in. Naka-on ito mula sa simula.
- **Telegram.** Mensahe sa usapan kasama ang bot ng Monica.
- **Text message.** Maikling text message sa numero ng telepono na ibibigay mo.

Lumalabas lang ang Telegram at mga text message kapag na-set up ito ng nagpapatakbo ng Monica mo. Kung hindi mo makita ang mga ito, hindi iniaalok ng instance mo.

Dinadala ng bawat channel ang mga paalalang takda na, at ang pang-araw-araw na buod kung hiniling mo ito.

## I-on o i-off ang channel

Gamitin ang switch sa tabi ng pangalan ng channel. Sine-save agad ng Monica ang pagbabago.

Kapag isang channel na lang ang gumagana, may paunawa sa ilalim nito, dahil ang pag-off nito ay nangangahulugang walang aabot sa iyo. Maaari mo pa rin itong i-off: patuloy na itatala ng Monica ang mga paalala mo, at makikita mo ang mga ito kapag binuksan mo ang app.

## Ang hindi napipigilan ng pag-off ng email

Mga paalala at pang-araw-araw na buod lang ang dinadala ng channel na Email. Palaging napupunta sa address na ginagamit mo sa pag-sign in ang mga email tungkol sa account mo, anuman ang sabihin ng screen na ito: mga link sa pag-sign in, pagpapalit ng password, babala sa seguridad, at ang email na nagsasabing in-off ng Monica ang isang channel.

## Tiyaking gumagana ang channel

Piliin ang **Magpadala ng pagsubok** sa channel. Sasabihin ng Monica na **May pagsubok na mensahe na paparating**, at magpapadala ng isa sa channel na iyon lang. Kung tinanggihan ito ng channel, ipapakita ng Monica ang ibinalik na tugon.

## Ikonekta ang Telegram

::::steps
:::step title="Simulan ang koneksyon"
Sa **Telegram**, piliin ang **Ikonekta ang Telegram**. Magbubukas ang Telegram ng usapan kasama ang bot ng Monica.
:::

:::step title="Simulan ang usapan"
Sa Telegram, simulan ang usapan kasama ang bot. Sinasabi ng bot sa Monica kung saan magpapadala, kaya walang kailangang i-type.
:::

:::step title="Tingnan ang koneksyon"
Pagbalik sa **Mga notipikasyon**, sasabihin ng Telegram na **Nakakonekta** at naka-on na ito para sa iyo. Piliin ang **Magpadala ng pagsubok**.
:::
::::

Para magpadala sa ibang usapan sa Telegram mamaya, piliin ang **Magkonekta ng ibang usapan**.

## Ikonekta ang telepono para sa mga text message

Tumatanggap ang provider ng text message ng anumang numero, kahit mali, kaya hinihiling ng Monica na patunayan mong sa iyo ang numero bago magpadala ng anuman.

::::steps
:::step title="Ilagay ang numero"
Sa **Text message**, i-type ang numero mo sa **Numero ng telepono**, kasama ang country code, tulad ng `+1 212 555 0120`.
:::

:::step title="Humingi ng code"
Piliin ang **Padalhan mo ako ng code**. Magte-text ang Monica ng anim na digit na code sa numero.
:::

:::step title="I-type pabalik ang code"
Sa **Ang code**, i-type ang code, saka piliin ang **Kumpirmahin**. Bilang default, 10 minuto ang bisa ng code, at may limang pagsubok ka. Kung nag-expire ito o naubos mo ang mga pagsubok, piliin ang **Magpadala ng isa pang code**: papalitan ng bagong code ang luma. Maaari kang humingi isang beses bawat minuto, at tatlong code sa kabuuan para sa isang numero.
:::

:::step title="I-on ito"
I-on ang channel, saka piliin ang **Magpadala ng pagsubok**.
:::
::::

:::warning
Gumamit ng numerong sa iyo lang. Mababasa ng sinumang makakabasa ng mga mensahe roon ang lahat ng sinasabi sa iyo ng Monica.
:::

## Alisin ang numero o ang usapan sa Telegram

Kapag nagpalit ka ng telepono, o tumigil sa paggamit ng Telegram, piliin ang **Alisin ang setup** sa ilalim ng channel. Hihingi ang Monica ng kumpirmasyon, saka buburahin ang numero o kakalimutan ang usapan at i-o-off ang channel. Wala nang ipapadala roon, kahit ang notipikasyong naghihintay. Para magamit ulit ang channel, i-set up ito mula sa simula.

Kung hindi na iniaalok ang mga text message sa account mo, ang paunawang nagsasabing iniingatan ang numero mo ay nag-aalok ng **Alisin ang numero**.

## Kapag ino-off ng Monica ang channel

Kung walang makalusot sa isang channel nang ilang magkakasunod na beses, ino-off ito ng Monica at ie-email ka para sabihin iyon. Sasabihin na ng channel ang **Na-off matapos tumigil sa paggana**, kasama ang ibinalik na tugon. Ayusin ang sanhi, tulad ng numero ng telepono na nagbago, saka i-on ulit. Ipinapaliwanag ng @doc(reminders.how-they-work) ang mga pagsubok ulit.

## Tahimik na oras at pang-araw-araw na buod

Ang pagpigil sa mga notipikasyon sa gabi, o pagsasama ng mga notipikasyon ng isang araw sa isang buod, ay itinatakda sa pamamagitan ng [API](/docs/api) sa ngayon. Hindi pa ito binabago ng screen na ito.

## Mga susunod na hakbang

- @doc(notifications.inbox, "Basahin ang mga notipikasyon sa app").
- @doc(reminders.create, "Magtakda ng paalala") para subukan ang mga channel mo.
