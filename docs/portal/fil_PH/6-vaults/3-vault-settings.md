---
id: vaults.settings
title: Baguhin ang pangalan, kulay, default na template at mga seksyon ng kaban
description: Palitan ang pangalan ng kaban, baguhin ang kulay at paglalarawan nito, piliin ang template na pagsisimulan ng mga bagong contact dito, at piliin kung aling mga seksyon ang ipapakita.
slug: mga-setting-ng-kaban
section: mga-kaban
last_updated: 2026-11-25
---

# Baguhin ang pangalan, kulay, default na template at mga seksyon ng kaban

May sariling mga setting ang bawat kaban: ang pangalan nito, ang kulay, ang template na pagsisimulan ng mga bagong contact dito, at kung aling mga seksyon ang ipapakita.

Nasa tab na **Pangkalahatan** ang mga setting na ito. Ang tab na **Basurahan** sa tabi nito ang may hawak ng mga binura mo mula sa kaban: ipinapaliwanag ito ng @doc(vaults.trash).

Para buksan ang mga ito, pumunta sa kaban at piliin ang **Mga setting ng kaban** sa sidebar nito.

::screenshot{label="Ang screen ng Mga setting ng kaban ng kabang Personal, na may Ang pangalan ng kabang ito, Ang pinagsisimulan ng bagong contact, Ano ang ipinapakita ng kabang ito at Burahin ang kabang ito" src="1-vaults.settings.index.webp"}

## Palitan ang pangalan o kulay nito

::::steps
:::step title="Baguhin ang mga detalye"
Sa **Ang pangalan ng kabang ito**, baguhin ang **Pangalan**, ang **Paglalarawan** o ang **Kulay**.
:::

:::step title="I-save"
Piliin ang **I-save ang mga pagbabago** sa ilalim ng panel na iyon.
:::
::::

Sasabihin ng Monica na **Nasave ang kaban**. Lalabas agad ang bagong pangalan at kulay sa vault switcher at sa **Ang mga kaban mo**. Walang nagbabago sa loob ng kaban.

## Piliin ang pinagsisimulan ng bagong contact

Tinutukoy ng template kung aling mga tab, seksyon at field ang laman ng pahina ng contact. May isang default na template ang bawat kaban para sa mga bagong contact, at ginagamit ito ng **Magdagdag ng tao** maliban kung pipili ka ng iba sa form. Ipinapaliwanag ng @doc(concepts.model) ang mga template.

::::steps
:::step title="Piliin ang template"
Sa **Ang pinagsisimulan ng bagong contact**, buksan ang **Default na template**. Pinagpapangkat ng listahan ang mga nailabas na bersyon ng bawat contact template mo, at minamarkahan ang pinakabago ng **(pinakabago)**.
:::

:::step title="I-save"
Piliin ang **I-save ang mga pagbabago** sa ilalim ng panel na iyon.
:::
::::

Sasabihin ng Monica na **Nasave ang template**. Ang mga contact lang na idaragdag mo mula ngayon ang magsisimula rito: pinapanatili ng mga contact na nasa kaban na ang template na pinagsulatan sa kanila. Para ilipat ang isa sa kanila sa ibang bersyon, tingnan ang @doc(contacts.edit).

Mga nailabas na bersyon lang ang lumalabas sa listahan. Hindi iniaalok ang draft na pinagtatrabahuhan mo pa hanggang ilabas mo ito.

Kung buburahin mo ang template na ginagamit ng kaban bilang default, mawawalan ng default ang kaban. Sasabihin na ng form para sa bagong contact na **Walang template na mapagsisimulan ng mga bagong contact sa kabang ito** hanggang pumili ka ng ibang default dito.

## Piliin kung aling mga seksyon ang ipapakita ng kaban

May tatlong seksyon ang sidebar ng kaban sa ibaba ng **Dashboard**, **Mga paalala** at **Mga setting ng kaban**:

| Seksyon | Ano ang laman nito |
| --- | --- |
| **Mga tao** | Ang mga contact ng kaban, ang mga uri ng record na inimbento mo, at ang mga grupo nito |
| **Mga gamit** | Ang mga ari-arian ng kaban. Lumalabas lang ito kapag may uri ng ari-arian na ang account mo |
| **Kaalaman** | Ang mga tala at listahan ng kaban |

Kung hindi mo ginagamit ang isa sa mga ito sa kabang ito, maaari mo itong itago.

::::steps
:::step title="Pindutin ang mga switch"
Sa **Ano ang ipinapakita ng kabang ito**, i-off ang bawat seksyong hindi mo ginagamit. Sinasabi ng salita sa tabi ng bawat switch kung **Ipinapakita** o **Nakatago**.
:::

:::step title="I-save"
Piliin ang **I-save ang mga pagbabago** sa ilalim ng panel na iyon.
:::
::::

Sasabihin ng Monica na **Nasave ang kaban**. Aalis sa sidebar ng kabang ito ang mga nakatagong seksyon, at aalis din sa paghahanap ang nakatagong seksyong **Mga tao**: hindi mahahanap ang mga tao sa kabang ito mula sa paghahanap nito, ni kapag naghanap ka sa lahat ng kaban. Hindi apektado ang mga sidebar ng iba mo pang mga kaban.

Walang binubura ang pagtatago ng seksyon, at hindi kailanman ito paraan para panatilihing pribado ang anuman:

- Bubukas pa rin mula sa link, paalala o bookmark ang contact, ari-arian o tala.
- Patuloy pa ring binabasa at binabago ng API at ng mga assistant na ikinonekta mo ang lahat sa seksyon.
- Ibabalik ng pag-on ulit ng switch at pag-save ang seksyon gaya ng dati.

## Mga susunod na hakbang

- @doc(vaults.delete, "Burahin ang kabang") hindi mo na kailangan.
- @doc(contacts.add, "Magdagdag ng tao") gamit ang bagong default.
