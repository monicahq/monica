---
id: admin.other-areas
title: Iba pang bahagi ng espasyo ng admin
description: Alamin kung para saan ang mga bahaging suporta, ulat ng agent, feedback sa changelog at pagbabayad, ano ang nag-o-on sa bawat isa, at ano ang magagawa mo roon.
slug: iba-pang-bahagi-ng-espasyo-ng-admin
section: patakbuhin-ang-sarili-mong-instance
last_updated: 2026-12-06
---

# Iba pang bahagi ng espasyo ng admin

Apat na bahagi ng espasyo ng admin ang mahalaga lang sa ilang instance. Para sa bawat isa, sinasabi ng pahinang ito kung para saan ito, ano ang nag-o-on dito at ano ang magagawa mo roon.

*Para sa mga administrator ng instance.*

Ipinapakilala ng @doc(admin.overview) ang espasyo ng admin sa kabuuan. Bawat pagbabagong gagawin mo sa mga bahagi sa ibaba ay isinusulat sa **Log ng administrator**.

## Mga kahilingan sa suporta

**Para sa:** pagbasa at pagsagot sa ipinapadala ng mga tao mula sa **Tulong at suporta**, sa menu sa ilalim ng larawan nila. Kapaki-pakinabang sa anumang instance na hindi nag-iisang gumagamit ang administrator.

**Naka-on sa pamamagitan ng:** `MONICA_SUPPORT_ENABLED=true` sa environment. Naka-off ito bilang default at hindi mababago mula sa **Mga setting ng instance**. Habang naka-off ito, wala ang bahaging ito at ang bawat screen ng suporta, at pinananatili ang mga kahilingang naisulat na. Nakikita lang ng mga tao ang entry kapag may kahit isang aktibong administrator ang instance, para hindi maghintay sa wala ang isang kahilingan.

**Ano ang magagawa mo:**

- **Basahin ang pila.** Ang mga tanaw ay **Aasikasuhin**, **Naghihintay sa user**, **Nalutas** at **Lahat**. Sa **Aasikasuhin** napupunta ang mga bagong kahilingan, at ang mga sagot ng mga taong hinihintay mo. Maaari kang maghanap, at mag-filter ayon sa **Kategorya**, **GitHub** at **Edad**.
- **Sumagot.** Magbukas ng kahilingan at sumulat sa ilalim ng **Sumagot**. Ipinapadala sa email ng tao ang sagot at ipinapakita sa mga kahilingan niya, nilagdaan ng pangalan mo. Pinipili ng **Pagkatapos ay ilipat ito sa** ang status na kukunin ng kahilingan kapag pinili mo ang **Ipadala ang sagot**.
- **Mag-iwan ng panloob na tala.** Piliin ang **Panloob na tala**, sumulat, saka ang **Magdagdag ng tala**. Mga administrator lang ang nakakakita nito, at hindi kailanman sasabihan ang tao na may ganito.
- **Baguhin ang status.** Pumili ng isa sa ilalim ng **Katayuan** at piliin ang **Paglipat**. Itinatago ng **Kasaysayan ng status** kung sino ang naglipat at kailan.
- **Mag-link ng GitHub issue.** Sa ilalim ng **Mga naka-link na GitHub issue**, isulat ang issue bilang `owner/repository#number` o i-paste ang address nito, saka piliin ang **Link**. Hindi nito kailangan ng GitHub account o token: sine-save ng Monica ang reference at hindi kailanman kumokontak sa GitHub. Nakikita ng tao ang mga naka-link na issue sa kahilingan niya. Inaalis ng **I-unlink** ang isa.
- **Basahin ang mga attachment.** Lumalabas ang mga file na ipinadala ng tao sa ilalim ng mensahe niya, at maaari mo itong i-download. Hindi maaaring magdala ng file ang sagot.

Ipinapakita ng **Tungkol sa kahilingang ito** ang account, ang akseso nito, ang wika nito, ang bersyon ng Monica, gaano karami ang hawak ng account at kailan ito nag-sign up, kasama ang **Buksan ang account na ito**.

## Mga ulat ng agent

**Para sa:** pagbasa sa mga problemang naranasan ng AI assistant habang nagtatrabaho sa account ng isang tao. Kapag pumalya, nawawala o hindi maayos ang paglalarawan ng isang tool ng Monica, maaaring magpadala ang assistant ng ulat gamit ang tool na `submit-feedback`.

**Naka-on sa pamamagitan ng:** wala. Laging nariyan ang bahagi, at nananatili itong walang laman hangga’t walang ipinapadalang ulat ang assistant. Nananatili sa instance mo ang mga ulat at wala nang ibang pinagpapadalhan ang mga ito, kaya kapaki-pakinabang ang bahagi saanman nagkokonekta ng assistant ang mga tao.

**Ano ang laman ng ulat:** isang uri (**Bug**, **Nawawalang tool**, **Hindi malinaw na paglalarawan** o **Pagpapahusay**), isang tindi (**Humaharang sa gawain**, **Kailangan ng workaround** o **Maliit**), **Ang hiniling ng tao** (isinalin sa sariling salita ng assistant, nang walang pangalan o detalye mula sa kaban), **Ang sinubukan ng agent**, **Ang nagkamali** at isang **Iminumungkahing ayos** na wala pang nagsusuri. Nakikita ng taong pinagsilbihan ng assistant ang isang linya tungkol dito sa sarili niyang log.

**Ano ang magagawa mo:** mag-filter ayon sa status, **Uri** at **Tindi**. Ang **Bago** na ulat ay maililipat gamit ang **Tanggapin** o **Isantabi**, ang tinanggap na ulat gamit ang **Markahan bilang naayos** o **Isantabi**, at ang naayos o isinantabi gamit ang **Buksan muli**. Nag-iiwan ang **Magdagdag ng tala** ng tala para sa ibang mga administrator. Kinokopya ng **Kopyahin bilang Markdown** ang buong ulat, halimbawa para i-paste sa isang issue.

## Feedback sa changelog

**Para sa:** pagbasa sa mga komento at botong iniiwan ng mga tao sa Ano ang Bago, ang listahan ng mga pagbabagong ginawa sa Monica.

**Naka-on sa pamamagitan ng:** `MONICA_CHANGELOG_ENABLED=true`, naka-off bilang default, o ang parehong setting sa ilalim ng **Ano ang Bago** sa **Mga setting ng instance** (tingnan ang @doc(admin.configuration)). Habang naka-off ito, wala ang Ano ang Bago, ang link nito at ang bahaging ito. Pinananatili ang mga komento at boto. Nananatili ang mga ito sa instance mo, kaya may saysay lang na i-on ito kung gusto mong marinig ang mga taong gumagamit nito.

**Ano ang magagawa mo:**

- **Suriin.** Naghihintay ang mga bagong komento sa ilalim ng **Susuriin** hangga’t hindi mo pinipili ang **Markahan bilang nasuri na**. Ang iba pang tanaw ay **Pribado**, **Nakatago** at **Lahat ng komento**.
- **Sumagot.** Ang sagot sa pampublikong komento ay ipinapakita sa ilalim nito para sa lahat, nilagdaan ng pangalan mo at ng badge na **Administrador**. Ang sagot sa pribadong komento ay ipinapadala sa email ng may-akda nito, at walang ibang nakakakita. Minamarkahan ding nasuri na ang komento kapag sumagot.
- **Tago.** Inaalis ng **Itago sa Ano ang Bago** ang pampublikong komento sa pahina para sa lahat maliban sa may-akda nito. Ibinabalik ito ng **Ipakitang muli**. Minamarkahan ding nasuri na ang komento kapag itinago ito. Hindi maitatago ang pribadong komento, dahil walang ibang nakakakita nito.
- **Basahin ang mga boto.** Inililista ng **Mga boto** ang mga pagbabagong inilathala sa huling 30 araw kasama kung ilang tao ang nagustuhan o hindi nagustuhan ang bawat isa.

## Pagbabayad

**Para sa:** pagtiyak na makakatanggap ng bayad sa pamamagitan ng Stripe ang instance na nagbebenta ng akseso. May saysay ito sa monicahq.com at sa walang ordinaryong self hosted na instance.

**Naka-on sa pamamagitan ng:** laging ipinapakita ang bahagi. Kapag true ang `MONICA_SELF_HOSTED`, na itinatakda ng halimbawang environment file, ang sinasabi lang ng screen ay **Hindi tumatanggap ng bayad ang instance na ito, kaya walang ipapakita tungkol sa Stripe.** Itinatakda sa environment ang halagang iyon at read only ito sa **Mga setting ng instance**. Kung walang variable, kumikilos ang Monica bilang instance na nagbebenta ng akseso.

**Ano ang ipinapakita nito kung hindi:**

- **Ano ang ibinebenta.** Ang bawat alok at ang halaga nito sa bawat currency, binasa mula sa Stripe. Binabasa muli ng instance ang katalogong ito isang beses kada oras. Binabasa ito agad ng **Basahin muli ang katalogo**, kaya umaabot sa bawat screen ng presyo ang presyong binago sa Stripe nang hindi naghihintay.
- **Mga kumpirmasyon mula sa Stripe.** Kung may enabled na endpoint ang Stripe para sa instance na ito, aling mga kumpirmasyon ang hindi nito ipinapadala, at ilan ang dumating sa huling 7 at 30 araw.
- **Ano ang naipapasok ng billing.** Ilang account ang may buong akseso at sa pamamagitan ng ano, ang estado ng mga subscription, refund at dispute sa huling 30 araw, at ang mga bayad kada buwan.

Pinapatakbo muli ng **Suriin muli** ang buong pagsusuri.

## Mga susunod na hakbang

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
