---
id: admin.overview
title: Para saan ang espasyo ng admin
description: Unawain kung ano ang magagawa ng administrator sa espasyo ng admin, ano ang laman ng bawat bahagi, ano ang hindi niya maaabot, at paano naitatala ang bawat aksyon.
slug: espasyo-ng-admin
section: patakbuhin-ang-sarili-mong-instance
last_updated: 2026-12-20
---

# Para saan ang espasyo ng admin

Ang espasyo ng admin ang lugar kung saan mo inaalagaan ang instance sa kabuuan: ang mga account dito, ang isinusumite ng mga tao, ang mga setting nito at ang talaan ng mga pasya. Ipinapaliwanag ng pahinang ito ang ginagawa ng bawat bahagi, at ang hindi kailanman magagawa ng isang administrator.

*Para sa mga administrator ng instance.*

## Ang instance, hindi ang mga kaban

May sariling account ang bawat tao sa Monica, at sa kanila lang ang itinatago nila rito. May dagdag na kakayahan ang administrator bukod sa sarili niyang account: ang pamahalaan ang instance. Ito lang ang nakatataas na kakayahan sa Monica.

Papasok ka gamit ang button na **Espasyo ng admin** sa itaas na bar, at babalik sa sarili mong account gamit ang **Lumabas sa espasyo ng admin**. Habang nasa loob ka, may banner na nagpapaalala: “Tinitingnan mo ang instance, hindi ang sariling account mo. Ang anumang babaguhin mo rito ay umiiral sa bawat account sa instance.”

Para makapasok sa unang pagkakataon, tingnan ang @doc(admin.first-administrator).

## Ang mga bahagi

Bumubukas ang espasyo ng admin sa **Pangkalahatang tanaw**. Binibilang nito ang laman ng instance mula nang ma-install ito (mga account, tao, kaban, contact, storage at naipadalang email), ilang isinumite sa marketplace ang naghihintay ng pasya, ilang tao ang nag-sign in o nag-sign up kamakailan, at ano ang nangyari sa mga email na ipinadala ng instance: naihatid, bumalik, minarkahang spam o patungo pa. Nire-refresh ng **Bilangin muli** ang mga bilang.

Pinagsama-sama ang iba pang bahagi ayon sa ginagawa mo roon.

Ang **Aasikasuhin** ay naglalaman ng naghihintay ng pasya:

- **Pagsusuri ng marketplace**: ang mga template na isinumite ng mga tao sa @doc(marketplace.overview, "marketplace"), na aaprubahan o tatanggihan mo. Tingnan ang @doc(admin.moderation).
- **Mga ulat ng agent**: mga problemang naranasan ng mga AI agent habang nagtatrabaho sa account ng isang tao, bawat isa kasama ang hiniling at ang ayos na iminumungkahi ng agent.
- **Waiting list**: ang mga address na iniwan ng mga bisita para maghintay ng account habang sarado ang pagpaparehistro. Kapag may pinapasok, ie-email sa taong iyon ang link para gawin ang account niya.

Ang **Mga tao** ay naglalaman kung sino ang nasa instance:

- **Mga account**: maghanap ng account, baguhin ang mga limitasyon nito, i-deactivate ito o burahin ito. Tingnan ang @doc(admin.accounts).
- **Mga administrador**: ang lahat ng makakaabot sa espasyo ng admin, at ang lugar para magbigay o bumawi ng akseso na iyon.

Ang **Instance** ay naglalaman kung paano tumatakbo ang instance:

- **Mga setting ng instance**: ang namamahala sa instance, binabago nang hindi ginagalaw ang server. Tingnan ang @doc(admin.configuration).
- **Search engine**: aling search engine ang ginagamit ng instance, kung sumasagot ito, at ano ang laman ng bawat index.
- **Pagbabayad**: kung makakatanggap ng bayad ang instance sa pamamagitan ng Stripe, at ano ang naipasok na ng pagbabayad. Walang tinatanggap na bayad ang self hosted na instance, kaya walang maipapakita roon ang screen.
- **Mga feature flag**: mga kakayahang ginagawa pa, ino-on para sa bawat account o para sa isa. Tingnan ang @doc(admin.flags).
- **Log ng administrator**: ang talaan ng lahat ng ginawa sa espasyo ng admin.

Sinasaklaw ng @doc(admin.other-areas) ang mga bahaging walang sariling pahina.

## Mga bahaging lumalabas lang kapag naka-on

Dalawang bahagi ang wala hangga’t hindi naka-on ang kakayahan sa likod nila. Parehong naka-off bilang default.

- Lumalabas ang **Mga kahilingan sa suporta** sa ilalim ng **Aasikasuhin** kapag maaaring sumulat ang mga tao sa mga administrador mula sa loob ng Monica. Doon mo binabasa at sinasagot ang bawat kahilingan. Ino-on ito ng `MONICA_SUPPORT_ENABLED`.
- Lumalabas ang **Feedback sa changelog** kapag ipinapakita ng instance ang Ano ang Bago. Naglalaman ito ng mga komento at botong iniwan ng mga tao roon. Ino-on ito ng `MONICA_CHANGELOG_ENABLED`, o mula sa **Mga setting ng instance**.

Habang naka-off ang isa sa kanila, “Hindi mahanap” ang sagot ng mga screen nito, kahit sa administrator. Inililista ng @doc(hosting.configuration) ang parehong setting.

## Ang hindi kailanman magagawa ng administrator

Pinangangako ng Monica sa mga tao na mananatiling kanila ang itinatala nila tungkol sa buhay nila. Ang espasyo ng admin ay binuo sa paligid ng pangakong iyon.

- Basahin ang laman ng isang kaban. Nakikita mo kung ano ang isang account: sino ang nasa loob, paano sila nag-sign in, ilang kaban at contact ang hawak nito, gaano karaming storage ang ginagamit nito. Hindi mo kailanman makikita ang contact, tala, field o file na nasa kaban, at walang screen na may link sa mga iyon. Ang umaabot lang sa iyo ay ang pinili ng tao na ipadala: ang teksto at mga file ng kahilingan sa suporta, at ang ulat ng agent, na isinusulat ng agent nang walang pangalan o detalye mula sa kaban.
- Mag-sign in bilang ibang tao. Walang paraan ang espasyo ng admin para kumilos bilang ibang tao o buksan ang account niya.
- Bigyan ang sarili ng akseso, o bawiin ito sa sarili. Nanggagaling ang akseso sa ibang administrator o sa command line, at ibang administrator lang ang makakabawi nito.
- I-deactivate o burahin ang sarili mong account mula rito. Pinipigilan nito ang administrator na aksidenteng makulong sa labas.
- Baguhin ang talaan. Walang entry sa log ng administrator ang maaaring i-edit o alisin.

Ipinapaliwanag ng @doc(concepts.privacy) ang parehong hangganan mula sa panig ng mga taong gumagamit ng instance mo.

## Sino ang makakaabot dito

Administrator lang na nakakapag-sign in. Para sa lahat ng iba, “Hindi mahanap” ang sagot ng bawat address ng espasyo ng admin, na parang wala ito: ang bisita, ang taong may ordinaryong account, at ang administrator na na-deactivate ang account.

May mga pagbabagong hihingi muna ng kumpirmasyon na ikaw nga ito, gamit ang password mo, passkey o link na ipinadala sa email, dahil umaabot ang mga ito sa bawat account: ang pagbabago ng setting ng instance, ang pag-on ng flag para sa bawat account, at ang muling pagbuo ng search index.

## Ang log ng administrator

Bawat aksyong ginawa sa espasyo ng admin ay isinusulat sa **Log ng administrator**, pinakabago ang una, kasama kung sino ang gumawa at kailan. Pinagsasama-sama ang mga entry ayon sa araw. Maaari mong paliitin ang talaan sa isang administrator, at may button ang pahina ng account, **Tingnan ang tala para sa account na ito**, na naglilimita nito sa account na iyon.

Itinatala ng log ang:

- pag-apruba o pagtanggi sa isinumite sa marketplace;
- pag-deactivate, pag-reactivate o pagbura ng account, at pagbabago ng limitasyon nito sa storage o aksesong panghabambuhay;
- pagbibigay o pagbawi ng akseso ng administrator, kasama ang mula sa command line;
- pagbabago ng setting ng instance o pagbabalik nito, at pagrerehistro ng Telegram bot;
- pag-on o pag-off ng flag, para sa isang account o para sa bawat account;
- pagsisimula ng muling pagbuo ng search index, at muling pagbasa ng katalogo ng Stripe;
- pagsagot sa kahilingan sa suporta, pagbabago ng status nito, o pag-iwan ng tala rito;
- pagsusuri, pagtatago o pagsagot sa komento sa Ano ang Bago;
- pagbabago ng status ng ulat ng agent, o pag-iwan ng tala rito.

Kapag nabura ang isang account, ang numero lang ng account ang itinatago ng log at wala nang iba tungkol sa kung kanino ito.

:::note
Isinusulat ang mga entry sa background, ng queue worker. Kung hindi lumalabas sa log ang bagong aksyon, tiyaking tumatakbo ang worker.
:::
