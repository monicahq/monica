---
id: import.vcard
title: Mag-angkat ng vCard file
description: Ipasok ang mga contact ng isang .vcf file sa isang kaban, tingnan muna ang laman ng file, at piliin kung ano ang mangyayari sa mga taong nasa kaban na.
slug: mag-angkat-ng-vcard-file
section: pagbabahagi-pag-export-at-sync
last_updated: 2026-12-20
---

# Mag-angkat ng vCard file

Ang vCard file, nagtatapos sa `.vcf`, ay ine-export ng telepono, mail provider o ibang contacts application. Isa o maraming contact ang laman nito. Binabasa ito ng Monica, ipinapakita ang laman, at idinaragdag ang mga contact sa isang kaban kapag nagkumpirma ka.

Maaari mong simulan ang import sa dalawang lugar:

- **Mula sa pahinang Mga tao ng isang kaban.** Pupunta ang mga contact sa kabang iyon, at walang magtatanong kung saan.
- **Mula sa screen na Angkat ng mga setting mo.** Pipili ka ng kaban, o magpapangalan ng bago, kapag nabasa na ang file.

## Bago magsimula

- **Paraan para kumpirmahing ikaw ito.** Kapag pinili mo ang **Basahin ang file na ito**, hihilingin ng Monica na kumpirmahin mong ikaw ito, gamit ang password mo, isang passkey o link na ipinadala sa email address mo.
- **Kaban para sa mga contact, o lugar para sa bago.** Nililimitahan ng libreng plano kung ilang contact at kaban ang hawak ng account, gaya ng inililista ng @doc(reference.limits). Kung lalampas sa limitasyon ang file, tatangging magsimula ang Monica at sasabihin kung alin.

## Ipasok ang file sa isang kaban

::::steps
:::step title="Buksan ang import mula sa kaban"
Buksan ang kaban, saka ang **Mga tao**. Sa menu sa tabi ng **Magdagdag ng tao**, piliin ang **Mag-angkat ng vCard file**. Pinangangalanan ng screen ang kabang paglalagyan ng mga contact.
:::

:::step title="Piliin ang file"
Piliin ang `.vcf` file mo at i-select ang **Basahin ang file na ito**. Wala pang isinusulat. Inililista ng Monica kung ilang contact ang laman ng file at kung ilang email, numero ng telepono, address at larawan ang dala ng mga ito.
:::

:::step title="Simulan ang import"
Ipinapakita ang kaban, at hindi ito mapapalitan. I-select ang **Simulan ang import**. Pagkatapos nito, makakatanggap ka ng email at ipapakita ng screen kung ilang contact ang dumating at aling mga card ang naiwan.
:::
::::

Ang vCard file lang ang tinatanggap ng paraang ito. Ang export ng Monica na ipinadala mula sa isang kaban ay tatanggihan kapag nabasa na, at ang dahilan ay magtuturo sa iyo sa screen na Angkat ng mga setting mo.

## Ipasok ang file mula sa mga setting

::::steps
:::step title="Buksan ang import screen"
Buksan ang **Mga setting**, saka ang **Angkat**. Inililista ng screen ang bawat uri ng file na tinatanggap nito: export ng Monica 4 at export ng Monica, parehong nagtatapos sa `.json`, at vCard file, nagtatapos sa `.vcf`.
:::

:::step title="Piliin ang file"
Piliin ang `.vcf` file mo at i-select ang **Basahin ang file na ito**. Wala pang isinusulat, at inililista ng Monica ang laman ng file.
:::

:::step title="Piliin ang kaban"
Pumili ng kasalukuyang kaban, o magpangalan ng bago. Hindi kailanman itatanong ng vCard file kung aling contact ang ikaw, dahil wala itong pinangalanan.
:::

:::step title="Simulan ang import"
I-select ang **Simulan ang import**. Pagkatapos nito, makakatanggap ka ng email at ipapakita ng screen kung ilang contact ang dumating at aling mga card ang naiwan.
:::
::::

## Kapag nasa kaban na ang mga tao

Naaalala ng bawat na-import na contact ang identifier ng card na pinanggalingan nito. Kapag may hawak nang mga contact ang kaban na ginawa mula sa mga card ng file na ito, sasabihin ng Monica kung ilan at magtatanong nang isang beses para sa lahat:

- **Huwag isama.** Ito ang nakapili na.
- **Idagdag muli bilang mga bagong contact.** Lalabas ang bawat pares sa screen ng mga Duplicate, kung saan maaari mo silang pagsamahin.

Nagdaragdag lang ng mga contact ang import. Hindi nito kailanman binabago, ginagawang bahagi ng iba, o pinapalitan ang contact na hawak na ng kaban.

## Ang dumarating

Dumarating ang bawat pangalan, email address, numero ng telepono, postal address, birthday at naka-embed na larawan. Ang walang field sa template ng contact ay nananatili sa card ng contact, at binibilang ito ng ulat. Hindi dina-download ang larawang ibinigay bilang web address, at binibilang ito ng ulat bilang hindi dinala.

May mga card na naiiwan, at inililista ng ulat ang bawat isa kasama ang posisyon nito sa file at ang pangalang dala nito:

- card na sira o putol;
- card na walang pangalan, organisasyon, palayaw, email address o numero ng telepono;
- group card, na naglilista ng ibang card bilang mga miyembro.

Ang bawat card ng file ay naipapasok o nakalista, kaya walang nawawalang hindi napapansin.

## Ibalik ang import

Habang sumusulat ang import, i-select ang **Itigil ang import**, pagkatapos ang **Itigil at bawiin ito**, para alisin ang lahat ng naisulat nito. Maiiwan ang account mo sa kalagayan nito bago nagsimula.

## Mga susunod na hakbang

- @doc(export.vcard) para maglabas ng contact bilang file.
- @doc(import.monica-classic) para lumipat mula sa Monica Classic.
