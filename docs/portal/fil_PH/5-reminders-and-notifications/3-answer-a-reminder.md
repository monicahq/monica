---
id: reminders.answer
title: Sagutin ang paalala
description: Sabihin sa Monica kung naalala mo o nakalimutan mo kapag dumating ang araw ng paalala, at hanapin kung ano ang lampas na sa takda o paparating.
slug: sagutin-ang-paalala
section: mga-paalala-at-notipikasyon
last_updated: 2027-01-01
---

# Sagutin ang paalala

Kapag dumating ang araw ng paalala, sabihin sa Monica kung ginawa mo ang tungkol dito. Isinasara ng sagot mo ang petsang iyon, humihinto ang anumang naghihintay pang ipadala para rito, at iniingatan ito para makita mo sa paglipas ng panahon kung sino ang nananatili mong nakakausap.

## Saan naghihintay ang mga paalala

Naghihintay ng sagot mo sa tatlong lugar ang bawat petsa ng paalala:

- **Sa pahina ng contact.** Inililista ng panel na **Mga paalala** ng tab na **Pangkalahatang tanaw** ang mga petsa nila, sa ilalim ng **Lahat**, **Lampas na sa takda**, **Ngayong araw** at **Paparating**.
- **Sa pahina ng mga paalala ng contact.** Piliin ang **Lahat ng paalala ni Chandler** sa ibaba ng panel na iyon. Nagdaragdag ito ng **Kasaysayan** ng mga petsang nasagot na, at ipinapakita kung ilan sa mga ito ang naalala at nakalimutan mo sa nakalipas na 12 buwan.
- **Sa kaban.** Sa sidebar ng kaban, piliin ang **Mga paalala**. Inililista ng **Malapit nang dumating** ang bawat petsang darating pa sa kaban, mga lampas na sa takda muna. Sa ilalim ng **Pinagpangkat ayon sa**, piliin ang **Kailan ito ipinapadala** o **Contact**.

::screenshot{label="Ang screen ng Mga paalala ng kaban sa tab na Malapit nang dumating, na may isang paalalang lampas na sa takda tungkol kay Chandler Bing na nagpapakita ng Naalala ko at Nakalimutan ko, saka ang mga paparating na paalala" src="1-reminders.index.webp"}

May dalawa pang tab ang **Mga paalala** ng kaban. Inililista ng **Naipadala** ang mga paalalang naipadala na, at sa anong channel. Inililista ng **Kasaysayan** ang mga sagot na ibinigay mo.

## Itanong sa assistant kung ano ang paparating

Masasagot ng assistant na nakakonekta sa Monica nang minsanan ang parehong tanong ng dashboard ng kaban: “Ano ang kailangan kong tandaan ngayon at ngayong linggo sa kaban kong Mga kaibigan?” Inililista nito ang lampas na sa takda, ang pumapatak ngayon at ang darating sa susunod na pitong araw, para sa bawat contact at grupo ng kaban. Humiling ng mas mahabang panahon, hanggang isang taon, at titingnan nito nang mas malayo.

Para sa mga kaarawan lang ang itatanong, sabihin iyon: “Kaninong kaarawan ngayon, at kaninong paparating?” Hahanapin din ng assistant ang mga kaarawang walang humiling na paalalahanan, at sasabihin sa iyo ang edad na papatak sa bawat tao kapag alam ang taon ng kapanganakan. Nananatiling nakatago sa assistant ang kaarawang nakasulat sa field na minarkahang sensitibo.

Basahin ang @doc(integrations.overview) para magkonekta ng assistant. Maaaring itanong ng script ang pareho sa pamamagitan ng [API](/docs/api).

## Sagutin ang petsa

Sa araw na iyon, piliin ang isa sa dalawang sagot:

- **Naalala ko**, kung ginawa mo ang tungkol sa paalala. Maaari mo itong piliin mula sa mismong araw.
- **Nakalimutan ko**, kung lumipas ang araw. Maaari mo itong piliin mula sa kinabukasan.

Sasabihin ng Monica na **Itinala bilang naalala** o **Itinala bilang nakalimutan**, at ililipat ang petsa sa kasaysayan.

Pinal ang sagot. Kapag nasagot mo na ang petsa, hindi mo na mababago ang sagot, at walang lalabas na anumang naghihintay pang ipadala para sa petsang iyon. Nagpapatuloy ang paalala mismo: babalik sa susunod na taon ang taunang kaarawan, na may bagong petsang sasagutin.

Mananatili sa ilalim ng **Lampas na sa takda** ang petsang hindi mo sinagot. Hindi nito pinipigilan ang pagdating ng mga susunod na petsa.

Maaari ring gumawa ang paalala ng gawain sa tuwing darating ito, gaya ng ipinapaliwanag ng @doc(tasks.overview). Magkahiwalay na isinasara ang petsa at ang gawain: hindi natatapos ang gawain kapag sinagot ang petsa, at hindi nasasagot ang petsa kapag tinapos ang gawain.

## Kapag humihinto ang paalala

Maaaring kusang huminto ang paalala, at sasabihin ng pahina nito kung bakit:

- **Walang ipinapadala habang burado ang record.** Nabura ang contact na pinatutungkulan nito.
- **Walang petsang susundan ang paalalang ito.** Nagbasa ito ng petsa mula sa isang field, at na-clear ang petsa. Isulat ulit ang petsa sa contact, na may tsek ang **Paalalahanan ako tungkol sa petsang ito**, para gumawa ng bagong paalala.
- **Walang field na babasahin ang paalalang ito.** Inalis sa template ng contact ang field na binabasa nito. Ibalik ang field, at kusang magsisimula ulit ang paalala.
- **Walang ipinapadala habang sarado ang gawain.** Buksan muli ang gawain, at babalik ang mga petsang darating pa.

## Mga susunod na hakbang

- Basahin ang @doc(reminders.how-they-work) para malaman nang eksakto kung kailan ka maaabot ng paalala.
- @doc(reminders.create, "Magtakda ng isa pang paalala").
