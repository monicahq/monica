---
id: templates.import-export
title: Ibahagi ang template bilang file
description: Mag-export ng template o isang seksyon bilang file at i-import ito sa ibang account o instance.
slug: ibahagi-ang-template-bilang-file
section: mga-template-at-pag-personalize
last_updated: 2026-12-20
---

# Ibahagi ang template bilang file

Mag-export ng template o isang seksyon bilang file, at i-import ito sa ibang account, sa monicahq.com o sa alinmang ibang instance. Gamitin ito para ilipat ang template na ginawa mo sa bagong account, para ibigay ito sa isang tao, o para magtabi ng kopya ng istrukturang natagalan kang ayusin nang tama.

## Ano ang laman ng file

Istruktura lang ang laman ng file: bawat pahina, seksyon at field, sa pagkakasunod na inayos mo, at ang mga listahan ng halaga na pinipilian ng mga field. Hindi ito kailanman may laman na contact, tala, paalala, file o larawan. Ang field na tinatawag na **Palayaw** ay ine-export; ang mga palayaw na isinulat mo rito ay hindi.

:::note
Naglalakbay ang mga label. Kung pinangalanan mo ang isang field ayon sa isang tao, palitan ang pangalan nito bago lumabas ang file.
:::

## Mag-export ng template

Ang template lang na may nailabas na bersyon ang maaaring i-export.

::::steps
:::step title="Buksan ang screen ng pagbabahagi"
Buksan ang template sa mga setting mo, buksan ang menu ng **Gumawa ng bagong bersyon**, at piliin ang **Ibahagi sa marketplace**, na nagiging **I-export ang template** kapag hindi bukas ang marketplace sa account mo. Ang screen na **Ibahagi ang Mga kaibigan**, na may pangalan ng template mo, ay nag-aalok ng dalawang paraan ng pagbabahagi.
:::

:::step title="Buksan ang file"
Sa **Mag-export ng file**, piliin ang **Tingnan ang nasa loob** para basahin muna ang file, o **I-export ang template** para dumiretso.

::screenshot{label="Ang screen ng Pagbabahagi ng Payak na contact, na may Mag-export ng file, Ilathala sa marketplace at Ang hindi kailanman lumalabas, sa alinmang paraan" src="1-settings.templateShare.index.webp"}
:::

:::step title="Itago ito"
Piliin ang **I-download ang file** para i-save ito, o **Kopyahin sa clipboard**.
:::
::::

Ang file ay JSON file na ipinangalan sa template at sa bersyon nito, gaya ng `mga-kaibigan-v1.json`.

## Mag-export ng isang seksyon

Ang nailabas na seksyon ay puwedeng maglakbay nang mag-isa, para idagdag sa template na mayroon na ang iba. Sa seksyon sa tagabuo, piliin ang **Ibahagi ang seksyong ito**, pagkatapos i-export ito sa parehong paraan.

## Mag-import ng template

::::steps
:::step title="Buksan ang screen ng pag-import"
Sa **Mga template**, piliin ang **Mag-import ng file**.
:::

:::step title="I-paste ang file"
Buksan ang `.json` file sa text editor, kopyahin ang lahat ng laman nito, at i-paste sa **Ang file**, kasama ang mga panlabas na brace.

::screenshot{label="Ang screen ng Pag-import ng template, na may kahon para i-paste ang file at ang buton na Suriin ang file na ito" src="2-settings.templateImport.new.webp"}
:::

:::step title="Suriin ito"
Piliin ang **Suriin ang file na ito**. Binabasa ito ng Monica nang walang ini-import, at sinasabi alinman sa **Mai-import ang file na ito**, kasama ang pangalang kukunin nito, ang istruktura nito at ang mga listahan ng halagang dala nito, o **Hindi mai-import ang file na ito**, kasama ang dahilan.
:::

:::step title="I-import ito"
Piliin ang **I-import ito bilang draft**.
:::
::::

Sasabihin ng Monica na **Na-import ang template**. Dumarating ito bilang draft, at walang iniaalok sa anumang contact hanggang ilabas mo ito, gaya ng ipinapakita ng @doc(templates.change). Hindi kailanman ginagalaw ng pag-import ang contact na mayroon ka na.

## Kapag nagtagpo ang file at ang mayroon ka na

- **Ang pangalan** ay pinananatili kung ano ito, kahit may template ka nang may ganoong pangalan. Nadadagdagan ng numero ang slug kung kinuha na ito, gaya ng `mga-kaibigan-2`.
- **Ang listahan ng halaga** na mayroon ka na, sa ilalim ng parehong key, ay ginagamit muli sa halip na gawin nang dalawang beses.
- **Ang uri ng profile** na mayroon ka na ay ginagamit muli. Ang wala ay ginagawa.
- **Mga seksyon** ay laging ginagawang bago.

## Mag-import ng isang seksyon

Ang seksyon ay ini-import sa pahina ng isang draft. Buksan ang draft sa tagabuo, pumunta sa pahinang kinabibilangan nito, at piliin ang **Mag-import ng seksyon**. Kapareho ito ng template: i-paste, suriin, pagkatapos **Ilagay ito sa pahinang ito**. Mapupunta ito sa dulo ng pahina.

## Mga susunod na hakbang

- Basahin ang @doc(marketplace.overview) tungkol sa pagbabahagi sa lahat.
