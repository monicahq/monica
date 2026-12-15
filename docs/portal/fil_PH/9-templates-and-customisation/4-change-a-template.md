---
id: templates.change
title: Baguhin ang isang template
description: Magdagdag, maglipat, magpalit ng pangalan o mag-alis ng mga pahina, seksyon at field sa isang draft, pagkatapos ilabas ang resulta bilang bagong bersyon.
slug: baguhin-ang-isang-template
section: mga-template-at-pag-personalize
last_updated: 2026-11-25
---

# Baguhin ang isang template

Magdagdag, maglipat, magpalit ng pangalan o mag-alis ng mga pahina, seksyon at field ng isang template, pagkatapos ilabas ang resulta bilang bagong bersyon. Ang mga contact na nasa template na ay nananatili sa ipinapakita nila hanggang ilipat mo sila, gaya ng ipinapaliwanag ng @doc(templates.versions).

Buksan ang mga setting mo, piliin ang **Mga template**, pagkatapos **Bukas** sa template, o **Ipagpatuloy ang draft** kung may draft na ginagawa na.

## Magsimula ng draft

Hindi na mababago ang isang nailabas na bersyon. Sinasabi ng tagabuo na **Nailabas na ang bersyong ito, kaya hindi na ito mababago**, at hindi magagamit ang mga kontrol nito.

::screenshot{label="Ang tagabuo ng Payak na contact, nailabas bilang v1, na may paalalang hindi na ito mababago at ang buton na Gumawa ng bagong bersyon" src="1-settings.templateBuilder.index.webp"}

Piliin ang **Gumawa ng bagong bersyon**. Sasabihin ng Monica na **Nasimulan na ang isang draft** at kokopyahin ang nailabas na bersyon dito. Hindi nagbabago ang nailabas na bersyon, at gumagana gaya ng dati ang bawat contact na nasa kanya. Ang isang template ay may isang draft lang: kung mayroon na, bubuksan ito ng **Ipagpatuloy ang draft**.

Para talikuran ang isang draft, piliin ang **Burahin ang draft**, pagkatapos **Burahin ito**. Hindi nagbabago ang nailabas na.

## Mga pahina

Ang pahina ay isang tab sa pahina ng contact.

- **Magdagdag ng pahina** at bigyan ito ng pangalang isa o dalawang salita, gaya ng `Trabaho`.
- Sa **Ang pahinang ito**, piliin ang **Palitan ang pangalan**, **Muling isunod-sunod** para ilipat ang mga tab pakaliwa at pakanan, o **Alisin**.

Maaalis lang ang isang pahina kapag wala itong seksyon, at laging may natitirang kahit isang pahina ang template.

## Mga seksyon

- Ang **Magdagdag ng seksyon sa Pangkalahatan**, na may pangalan ng tab na kinaroroonan mo, ay nagdaragdag ng seksyon. Pumili ng marka nito, bigyan ng pangalan, at piliin ang **Idagdag ito**.
- Binabago ng **Palitan ang pangalan** ang pamagat nito sa template na ito.
- Inilalagay ito ng **Ilipat sa** sa ibang pahina.
- I-drag ito sa hawakan nito para baguhin ang puwesto nito sa pahina.
- Inaalis ito ng **Alisin** sa template na ito. Hindi nagagalaw ang mismong seksyon, at hindi nagbabago ang bawat ibang template na may taglay nito.

Ang isang seksyon ay maaaring taglayin ng higit sa isang template. Kapag binago mo ang isang field sa seksyong pinagsasaluhan o nailabas na, bibigyan ng Monica ng bagong bersyon ang seksyon, at mananatiling eksakto sa dati ang ibang template.

## Mga field

- Ang **Magdagdag ng field** ay nagbubukas ng pahinang nagtatanong ng **Ano ang pangalan nito?** at **At anong uri ng bagay ito?** Mag-type ng **Label**, pumili ng uri, at piliin ang **Idagdag ang field**. Ang uring may mga pagpipilian ay nagtatanong din kung saang listahan ng halaga nagmumula ang mga pagpipilian, gaya ng ipinapaliwanag ng @doc(customise.value-lists).
- Pumili ng field para buksan ang mga setting nito: ang **Label**, **Tekstong pantulong** at **Panandang teksto** nito, at kung ito ay **Kailangan**, **Sensitibo** o **Naka-highlight**. Piliin ang **I-save ang field**.
- I-drag ang field sa hawakan nito para ilipat ito sa loob ng seksyon nito.
- Para burahin ang isang field, buksan ito at piliin ang **Burahin ang field**, pagkatapos kumpirmahin. Sa draft lang ito inaalis. Pinananatili ito ng nailabas na bersyon.

Nakapirmi na ang uri ng field kapag naidagdag na. Para baguhin ito, alisin ang field at idagdag ang gusto mo.

### Mga field sa loob ng paulit-ulit na block

Ang **Repeater** ay may mga field na itinatanong muli sa bawat entry, gaya ng tao at tungkulin ng bawat tagapag-alaga ng isang alagang hayop. Buksan ang repeater at piliin ang **Magdagdag ng field sa loob**. Hindi puwedeng nasa loob ng isa pang repeater ang isang repeater.

### Mga sensitibo at naka-highlight na field

- Itinatago ng **Sensitibo** ang halaga sa screen hanggang ipakita mo ito, at hindi ito isinasama sa link ng pagbabahagi maliban kung isasama mo ang mga sensitibong field. Hindi ito kandado: sinumang naka-sign in sa account mo ay maaaring magpakita nito.
- Ipinapakita ng **Naka-highlight** ang halaga sa header ng pahina ng contact, bukod pa sa seksyon nito.

Gumagamit din ang Monica ng ilang field para humanap ng mga duplicate, gaya ng mga field ng email at telepono ng **Payak na contact**. Hindi pa mababago ang setting na ito mula sa tagabuo sa ngayon.

## Ilabas ang draft

Piliin ang **Ilabas ang bersyong ito**. Sasabihin ng Monica na nailabas na ang bersyon, at hindi na ito mababago mula noon.

:::note
Kapag maraming pahina ang isang template, kailangang may hawak na kahit isang seksyon ang bawat pahina bago mo ilabas. Alisin muna ang walang lamang pahina, o magdagdag dito ng seksyon.
:::

Walang binabago ang paglalabas sa anumang contact. Para ilipat ang mga contact sa bagong bersyon, tingnan ang @doc(templates.apply-new-version). Para magsimula rito ang mga bagong contact, piliin ito bilang default na template sa @doc(vaults.settings, "mga setting ng kaban").

## Ang inilalarawan ng isang template

Kapag gumawa ka ng template, sinasabi ng **Ang inilalarawan nito** kung para ito sa mga contact o sa isang uri ng record na ginawa mo, gaya ng **Mga hayop**. Ito ang nagpapasya kung saan iaalok ang template: ang template para sa mga contact ay lumalabas lang kapag may nagdaragdag ng contact, at ang template para sa mga hayop ay kapag may nagdaragdag ng hayop.

Hindi na mababago ang pagpiling ito, dahil ang bawat record na ginawa gamit ang template ay magpapakita ng mga field na para sa ibang bagay. Kung mali ang napili mo, gumawa ng isa pang template, at burahin ang isang ito habang walang gumagamit.

## Palitan ang pangalan ng template o burahin ito

Sa template, piliin ang **I-edit** para baguhin ang **Pangalan** at **Paglalarawan** nito. Ang slug nito, ang maikling pangalan sa address nito, ay hindi nagbabago, kaya patuloy na gumagana ang mga lumang link.

Para burahin ang isang template, piliin ang **Burahin ang template** sa parehong screen, pagkatapos kumpirmahin. Tatanggi ang Monica habang may contact na gumagamit pa ng isa sa mga bersyon nito, at sasabihing **Iginuguhit pa rin ng template ang mga record at nananatili ito.** Ilipat muna ang mga contact na iyon sa ibang template, isa-isa gaya ng ipinapaliwanag ng @doc(contacts.change-template), o sabay-sabay mula sa mga estadistika ng listahan, gaya ng ipinapaliwanag ng @doc(templates.change-many). Nananatiling nakareserba ang slug ng binurang template, kaya hindi kailanman mapupunta ang lumang link sa ibang bagay.

Hindi mabubura ang huli mong template para sa mga contact, dahil doon nagsisimula ang sarili mong contact sa isang bagong kaban. Sinasabi ito ng screen sa halip na buton. Kapag binura mo ang template na pinagsisimulan ng bagong record ng isang kaban, lilipat ang kabang iyon sa **Payak na contact**, o sa susunod na template na ibinigay ng Monica kapag wala na ang Payak na contact, pagkatapos sa isa sa sarili mong mga template.

Binabanggit ng mga screen ang pag-off ng template sa halip na pagbura nito. Wala pang kontrol para doon sa web.

## Mga template na ibinibigay

Ang mga template na ibinibigay ng Monica, gaya ng **Payak na contact**, **Payak na hayop** at **Hayop**, ay nakalista sa ilalim ng **Kasama ng Monica**. Gumagana ang mga ito nang ganoon, at iminumungkahi ng listahan na kopyahin ang isa bago mo ito baguhin. Sundin ang @doc(templates.build-your-own) para gumawa ng sarili mong kopya.

## Mga susunod na hakbang

- @doc(templates.apply-new-version, "Ilipat ang mga contact sa bagong bersyon").
- @doc(templates.import-export, "Ibahagi ang template bilang file").
