---
id: troubleshoot.limit-reached
title: Umabot ako sa limitasyon
description: Hanapin ang limitasyong pinangalanan ng Monica kapag tumanggi itong magdagdag ng kaban, contact o file, at tingnan kung ano ang magagawa mo.
slug: umabot-ako-sa-limitasyon
section: paglutas-ng-problema
last_updated: 2026-09-29
---

# Umabot ako sa limitasyon

Tumatangging magdagdag ang Monica ng isang bagay, at pinangalanan ang isang limitasyon. Karamihan sa mga limitasyon ay sa libreng plano sa monicahq.com. Ang instance na pinapatakbo ng iba sa sarili nilang server ay walang alinman dito, maliban sa laki ng isang file at bilis ng mga request. Inililista ng @doc(reference.limits) ang bawat numero.

Walang aalisin sa account mo kapag naabot mo ang limitasyon. Tatanggihan lang ng Monica ang susunod na dagdag.

## Kasya sa libreng plano ang 1 kaban

Sinubukan mong gumawa ng pangalawang kaban. Isa ang kasya sa libreng plano sa monicahq.com. Kumuha ng buong access mula sa **Pagbabayad** sa mga setting mo, o ilagay ang lahat sa kabang mayroon ka. Ipinapaliwanag ng @doc(vaults.introduction) kung kailan nakakatulong ang pangalawang kaban.

## Kasya sa libreng plano ang 30 contact sa lahat ng kaban

Sinubukan mong magdagdag ng contact na lampas sa libreng plano. Hindi binibilang ang mga di-kumpletong contact at ang contact na kumakatawan sa iyo. Maaari mong:

- kumuha ng buong access mula sa **Pagbabayad** sa mga setting mo;
- magdagdag ng tao bilang @doc(contacts.add, "di-kumpletong contact") na lang, kung pangalan lang ang kailangan mo;
- pagsamahin ang mga taong dalawang beses mo nang na-record, gaya ng ipinapakita ng @doc(duplicates.merge).

## This file would take the account past the storage it is allowed.

Binibilang sa imbakan ng account mo ang mga larawan at file: 100 MB sa libreng plano, at mas marami sa buong access. Alisin ang mga larawan o file na hindi mo na kailangan, o kumuha ng buong access.

## Masyadong malaki ang file

Hanggang 10 MB ang isang file bilang default, at hanggang 5 MB ang larawan ng isang tao. Paliitin ang file bago mo ito i-upload.

## Napakaraming Kahilingan

Nagpadala ang script, telepono o assistant ng higit sa 60 request sa isang minuto sa ngalan mo. Magkasamang gumagamit ng allowance na ito ang API at phone sync. Maghintay ng isang minuto, saka pabagalin ang script. Ipinapaliwanag ng [sanggunian ng API](/docs/api) kung paano pabagalin ang mga request.

## Kapag iba ang mga numero

Ang nagpapatakbo ng Monica mo ay maaaring magtakda ng ibang mga limitasyon. Kapag ginawa nila, sinasabi ng mensaheng nakikita mo ang numerong naaangkop sa iyo.
