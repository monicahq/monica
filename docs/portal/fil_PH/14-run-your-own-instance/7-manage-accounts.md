---
id: admin.accounts
title: Pamahalaan ang mga account
description: Maghanap ng account mula sa espasyo ng admin, baguhin ang limitasyon nito sa storage o aksesong panghabambuhay, pigilan ang may-ari na mag-sign in, i-on ang flag para rito, o burahin ito nang tuluyan.
slug: pamahalaan-ang-mga-account
section: patakbuhin-ang-sarili-mong-instance
last_updated: 2026-12-05
---

# Pamahalaan ang mga account

Mula sa espasyo ng admin, makakahanap ka ng anumang account sa instance mo at makakagawa ng aksyon dito. Dadaanan ng pahinang ito ang bawat magagawa mo, at ang binabago nito para sa taong may-ari ng account.

*Para sa mga administrator ng instance.*

Nakikita mo kung ano ang isang account, hindi kailanman ang laman ng mga kaban nito. Ipinapaliwanag ng @doc(admin.overview) ang hangganang iyon. Lahat ng gagawin mo rito ay isinusulat sa log ng administrator, sa pangalan mo.

## Maghanap ng account

Sa espasyo ng admin, piliin ang **Mga account**. Ipinapakita ng listahan ang bawat account, pinakabago ang una, 20 sa isang pahina bilang default. Ibinibigay ng bawat hilera ang pangalan at address ng tao, ang araw na sumali sila, at “napatay” o “nabura” kapag nalalapat.

I-type ang bahagi ng address o pangalan sa **Address o pangalan**, saka piliin ang **Hanapin ito**. Maaari mo pang paliitin ang listahan:

- **Estado**: mga account na nakakapag-sign in, mga na-deactivate, mga account na binura ang tao, o mga account na walang tao.
- **Sumali**: ang huling 7 araw, 30 araw o 12 buwan.
- **Flag**: mga account na naka-on ang isang partikular na flag.
- **Access**: paano hawak ng account ang buong produkto. Wala ang filter na ito sa self hosted na instance, na walang sinisingil.

Ibinabalik ng **Alisin** ang buong listahan. Pumili ng pangalan para buksan ang account.

## Basahin ang pahina ng account

Ipinapakita ng **Ang account** kung kailan ito ginawa, ilang kaban at contact ang hawak nito, at kung saan ito tumatakbo. Ipinapakita ng **Ang tao** ang pangalan nila, ang address nila at kung nakumpirma ito, paano sila nag-sign in, kung naka-on ang two factor authentication, at kailan sila huling nag-sign in.

Sa instance na naniningil ng mga tao, nagdaragdag ang panel na **Pagbabayad** ng binabayaran ng account. Hindi ito ipinapakita ng self hosted na instance.

:::note
Itinuturing na self hosted ang instance kapag naka-on lang ang `MONICA_SELF_HOSTED`, at naka-off ito bilang default. Hangga’t hindi mo ito ino-on, sinusukat ng instance mo ang storage at ipinapakita ang mga screen ng pagbabayad. Tingnan ang @doc(hosting.configuration).
:::

Kapag sarili mong account ito, sinasabi ito ng isang paunawa. Mababago mo ang sarili mong limitasyon sa storage at aksesong panghabambuhay, pero hindi mo maide-deactivate o mabubura ang sarili mo mula rito.

## Baguhin ang limitasyon sa storage

Sa ilalim ng **Mga limitasyon at akses**, ipinapakita ng hilerang **Storage** kung gaano karami ang hawak ng account, at ang limitasyon nito kung mayroon.

::::steps
:::step title="Buksan ang form"
Piliin ang **Baguhin ang limitasyon**.
:::

:::step title="I-type ang limitasyon"
I-type ang bagong limitasyon sa **Limitasyon sa byte**. Iwanang walang laman kung wala talagang limitasyon.
:::

:::step title="I-save"
Piliin ang **I-save ang limitasyon**.
:::
::::

Walang binubura ang limitasyong mas mababa sa hawak na ng account. Tatanggihan nito ang susunod na upload hangga’t hindi bumabalik ang account sa ilalim ng limitasyon. Inililista ng @doc(reference.limits) ang mga limitasyong nasa simula ng isang account.

Sa self hosted na instance, walang account na sinusukat. Nakasulat na “walang limitasyon” ang hilera, at kahit nariyan ang button, hindi ipinapatupad ang numerong sine-save mo.

## Magbigay o bumawi ng aksesong panghabambuhay

Ibinibigay ng aksesong panghabambuhay sa account ang buong produkto, nang walang bayad at walang invoice, na parang naisagawa na ang isahang pagbili.

Sa hilerang **Aksesong panghabambuhay**, piliin ang **Ipagkaloob ang aksesong panghabambuhay**, saka ang **Ipagkaloob ito**. Agad itong may bisa.

Para bawiin ito, piliin ang **Bawiin ang aksesong panghabambuhay**, saka ang **Bawiin ito**. Babalik ang account sa libreng plano. Kung binili ang akseso, mananatili ang order sa talaan, may markang naibalik ang bayad. Walang binubura.

Sa self hosted na instance, walang nilalapatan ang mga limitasyon ng libreng plano, kaya nariyan ang mga button pero walang binabago ang pagbibigay para sa tao.

## I-deactivate ang account

Pinipigilan ng pag-deactivate ang isang tao na gumamit ng Monica nang walang binubura. Gamitin ito kapag kailangan mong ibukod ang isang tao at baka gusto mo siyang papasukin muli.

:::warning
Agad na isinasara ng pag-deactivate ang tao, sa bawat device at sa bawat key. Walang binubura, at maaari mo itong bawiin anumang oras.
:::

Sa ilalim ng **I-deactivate ang account na ito**, piliin ang **I-deactivate ang account**, saka ang **I-deactivate siya**. Mula sa sandaling iyon:

- Hindi siya makakapag-sign in, gamit man ang password, link na ipinadala sa email, passkey o provider gaya ng Google.
- Titigil ang session na bukas niya sa susunod niyang pag-click, at dadalhin siya sa pahina ng pag-sign in.
- Tinatanggihan ang kanyang @doc(security.api-keys, "mga API key"). Kasama rito ang mga device na nagsi-synchronise ng mga contact sa CardDAV, dahil gumagamit sila ng API key.
- Tinatanggihan ang kanyang @doc(security.assistants, "mga nakakonektang assistant") at ang @doc(security.mobile-app, "mobile app").

Nananatili kung nasaan ang mga kaban, contact, API key at koneksyon niya. Walang binawi sa mga ito.

Para bawiin ito, buksan ang account, piliin ang **I-reactivate ang account**, saka ang **I-reactivate siya**. Makakapag-sign in siyang muli, at gagana ang mga key at koneksyon niya gaya ng dati.

## I-on ang flag para sa isang account

Inililista ng seksyong **Mga feature flag** ng pahina ng account ang bawat flag na may **I-on** o **I-off**. Ang flag na ini-on dito ay para sa account na ito lang, hanggang may mag-on nito para sa bawat account. Ipinapaliwanag ng @doc(admin.flags) kung para saan ang mga flag.

## Burahin ang account

Inaalis ng pagbura ang account at lahat ng nasa loob nito: bawat kaban, bawat contact, bawat file na itinabi nito, bawat API key at bawat session. Sa instance na naniningil ng mga tao, tinitigil muna ang tumatakbong subscription, at hindi ibinabalik ang mga araw na bayad na.

Mabubura mo ang anumang account maliban sa sarili mo. Para burahin ang sa iyo, tingnan ang @doc(account.delete).

:::warning
Hindi na mababawi ang pagbura ng account. Wala nang mababawi pagkatapos, ikaw man o ang tao. Kung kailangan mo lang ibukod ang isang tao, i-deactivate na lang ang account.
:::

::::steps
:::step title="Buksan ang kumpirmasyon"
Sa ibaba ng pahina ng account, sa ilalim ng **Burahin ang account na ito**, piliin ang **Burahin ang account**.
:::

:::step title="I-type ang address"
Sa **Email address**, i-type ang address ng account nang eksakto gaya ng ipinapakita ng dialog, halimbawa `rachel.green@fortunata.example`. Hindi mahalaga ang malalaking titik. Kapag walang tao sa account, hihingin ng dialog ang **Account number** sa halip.
:::

:::step title="Kumpirmahin"
Piliin ang **Burahin ang account**. Ibabalik ka sa listahan, kasama ang mensaheng “Nabura na ang account.”
:::
::::

Ang numero lang ng account ang itinatago ng log ng administrator at wala nang iba tungkol sa kung kanino ito. Kung may magkamali, halimbawa hindi maabot ang Stripe para itigil ang subscription, walang mabubura at sasabihin ng dialog na subukan muli.
