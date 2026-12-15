---
id: reminders.how-they-work
title: Paano ka naaabot ng mga paalala
description: Alamin kung kailan ipinapadala ang paalala, bakit may sarili itong time zone, at kung ano ang maaaring makapigil dito.
slug: paano-ka-naaabot-ng-mga-paalala
section: mga-paalala-at-notipikasyon
last_updated: 2026-09-29
---

# Paano ka naaabot ng mga paalala

Kung kailan eksaktong sinasabihan ka, sa anong channel, at kung ano ang maaaring makapigil sa paalala.

## Ang paalala at ang mga petsa nito

Ang paalala ay tuntunin: “Kaarawan ni Chandler, taon-taon tuwing 8 Abril, 9:00 oras ng New York”. Sariling petsa ang bawat araw na pinapatakan ng tuntunin, na sinasagot mo nang hiwalay. Maraming petsa ang paalalang umuulit, at isang petsa lang ang paalalang minsan lang nangyayari.

Hindi iniingatan ng Monica ang lahat ng petsa sa hinaharap nang sabay-sabay. Tuwing gabi, pinaplano nito ang mga petsang papatak sa mga susunod na buwan, 90 araw bilang default, at nagdaragdag pa habang lumilipas ang panahon. Kaya ang **Mga paalala** ng kaban ay nagpapakita ng susunod na ilang buwan sa halip na susunod na sampung taon.

Kapag binago mo ang iskedyul ng paalala, kinakansela ng Monica ang mga petsang pinlano nito at nagpaplano ng bago mula sa bagong tuntunin. Nananatiling gaya ng dati ang mga petsang nasagot mo na.

## Sa mismong araw

Takda ang petsa sa lokal na oras nito, sa sariling time zone ng paalala. Tuwing ilang minuto, ipinapadala ng Monica ang anumang takda na, isang beses sa bawat channel na in-on mo. Kaya ang paalala para sa 9:00 ay darating nang 9:00, o ilang minuto pagkatapos.

Walang ipinapadala nang mas maaga sa araw. Hindi ka kailanman binabalaan ng Monica isang linggo bago ang kaarawan: kung gusto mo ng oras para bumili ng regalo, magdagdag ng pangalawang paalala isang linggo nang mas maaga.

## Bakit may sariling time zone ang paalala

Nakatakda ang bawat paalala sa time zone na pinili mo noong idinagdag mo ito, at pinapanatili iyon. Kung lumipat ka mula New York papuntang London, darating pa rin nang 9:00 oras ng New York ang paalala ng kaarawan ni Chandler, na 14:00 sa London. Ginagawa ito ng Monica para hindi maanod ang petsang nakatali sa isang lugar dahil bumiyahe ka o nagpalit ng setting. I-edit ang paalala para bigyan ito ng ibang zone.

## Kapag pumalya ang channel

Kung hindi tinanggap ng channel ang notipikasyon, susubukan ulit ng Monica, hanggang tatlong pagtatangka sa kabuuan bilang default. Kung walang makalusot sa channel na iyon nang ilang magkakasunod na beses, lima bilang default, ino-off ng Monica ang channel at ie-email ka na may paksang **Na-off ang Telegram**, o ang pangalan ng alinmang channel na pumalya, at sasabihin kung ano ang ibinalik na tugon. Walang nawawala: ayusin ang mga setting, i-on ulit ang channel, at magdadala ito ulit ng mga notipikasyon. Ipinapakita ng @doc(notifications.channels) kung nasaan.

Mga default ang mga bilang sa pahinang ito. Maaari silang baguhin ng nagpapatakbo ng Monica na ginagamit mo.

## Tahimik na oras at pang-araw-araw na buod

Maaaring pigilan ng Monica ang mga notipikasyon sa mga tahimik na oras, tulad ng gabi, at ipadala ang mga ito kapag natapos ang mga oras na iyon. Maaari rin nitong pagsamahin ang mga notipikasyon ng isang araw sa isang buod, ipinapadala sa oras na pipiliin mo, sa halip na isang mensahe bawat isa.

Parehong itinatakda sa pamamagitan ng [API](/docs/api) sa ngayon. Wala pang screen sa app na nagbabago ng mga ito.

## Ano ang humihinto sa paalala

- **Sinagot mo ang petsa.** Ibabasura ang anumang naghihintay pang ipadala para sa petsang iyon. Ipinapaliwanag ng @doc(reminders.answer) ang mga sagot.
- **Binura mo ang paalala.** Wala nang ipapadala pa.
- **Nabura ang contact.** Humihinto kasama niya ang mga paalala niya.
- **Nawala ang petsang binabasa nito.** Humihinto ang paalala ng kaarawan kapag na-clear ang kaarawan, at maaaring gumawa ng bago kapag isinulat mo ulit ang petsa. Humihinto rin ito kapag umalis ang field sa template ng contact, at kusang magsisimula ulit kapag bumalik ang field.
- **Walang channel na naka-on.** Patuloy na itatala ng Monica ang mga paalala mo, at makikita mo lang ang mga ito kapag binuksan mo ang app.

## Mga susunod na hakbang

- @doc(notifications.channels, "Piliin kung paano ka masasabihan").
- @doc(reminders.create, "Magtakda ng paalala").
