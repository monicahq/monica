---
id: troubleshoot.reminder-not-received
title: Hindi dumating ang paalala
description: Sundan ang mga pagsusuri ayon sa pagkakasunod-sunod, mula sa petsa at time zone ng paalala hanggang sa mga channel mo, para malaman kung bakit hindi ito dumating.
slug: hindi-dumating-ang-paalala
section: paglutas-ng-problema
last_updated: 2026-09-29
---

# Hindi dumating ang paalala

Daanan ang mga pagsusuring ito ayon sa pagkakasunod-sunod. Sinasabi ng bawat isa kung saan titingin. Ipinapaliwanag ng @doc(reminders.how-they-work) ang buong daan mula sa paalala hanggang sa inbox mo.

## 1. Nandoon ba ang paalala, at aktibo?

Buksan ang pahina ng contact, saka ang **Lahat ng paalala tungkol kay …** sa ibaba ng panel na **Mga paalala**. Buksan ang paalala.

- **Sinasabi ng pahina nito na nakahinto ito**, halimbawa **Walang ipinapadala habang burado ang record** o **Walang petsang susundan ang paalalang ito**. Nabura ang contact nito, o nabura ang petsang binabasa nito o inalis sa template. Inililista ng @doc(reminders.answer) ang bawat kaso at kung ano ang gagawin.
- **Hindi pa nakalista ang petsa.** Pinaplano ng Monica gabi-gabi ang mga petsa ng mga susunod na buwan. Ang paalalang kakadagdag mo lang para sa araw na malayo pa ay maaaring hindi pa nagpapakita ng petsa.

## 2. Nasagot na ba ang petsa?

Kapag minarkahan ang isang petsa bilang **Naalala ko** o **Nakalimutan ko**, wala nang ipapadala para dito. Tingnan ang **Kasaysayan** ng paalala.

## 3. Tama ba ang araw at oras?

Dumarating ang paalala sa araw nito, sa lokal na oras nito, sa sarili nitong time zone, at hindi kailanman nang mas maaga. Ang paalalang itinakda sa 9:00 sa New York ay darating nang 15:00 sa Paris. Buksan ang paalala gamit ang **I-edit** para makita ang **Time zone** nito, gaya ng ipinapaliwanag ng @doc(reminders.create).

## 4. Nakabukas at gumagana ba ang channel?

Buksan ang mga setting mo at piliin ang **Mga notipikasyon**.

- **Nakapatay ang bawat channel.** Nire-record ng Monica ang paalala pero walang ipinapadala. Buksan ang isa.
- **Sinasabi ng isang channel na napatay ito.** Maraming beses nang magkakasunod na walang nakalusot dito, kaya itinigil ito ng Monica at nag-email sa iyo. Ayusin ang sanhi at buksan itong muli. Tingnan ang @doc(notifications.channels).
- **Piliin ang Magpadala ng pagsubok** sa isang channel. Kung dumating ang pagsubok, gumagana ang channel.

## 5. Naipadala ba ito?

Sa mga setting mo, piliin ang **Mga log**, saka ang **Mga email na naipadala**. Nakalista ang email ng paalala sa ilalim ng pananalita ng paalala. Kung nandoon ito, nasa pagitan ng Monica at inbox mo ang problema: tingnan ang @doc(troubleshoot.no-email).

Maaari ka ring magpadala sa sarili ng kopya ngayon: sa **Mga paalala** ng kaban, piliin ang **Higit pa** sa paalala, saka ang **Padalhan ako ng pagsubok**.

## 6. Mga tahimik na oras at pang-araw-araw na buod

Kung nagtakda ka ng mga tahimik na oras o pang-araw-araw na buod sa pamamagitan ng API, maaaring maghintay ang paalala hanggang matapos ang mga tahimik na oras, o dumating sa loob ng buod sa oras na pinili mo.

## Para sa nagpapatakbo ng instance

Dalawang bagay ang kailangang tumatakbo sa lahat ng oras ng mga paalala:

- **Ang scheduler**, kada minuto. Pinaplano nito ang mga petsa gabi-gabi, at ipinapadala ang nararapat kada limang minuto.
- **Isang queue worker** na naglilingkod sa mga queue na `high` at `low`.

Kung hindi tumatakbo ang scheduler, walang paalalang kailanman maipapadala, at gumagana pa rin ang mga test message, kaya madali itong makaligtaan.
