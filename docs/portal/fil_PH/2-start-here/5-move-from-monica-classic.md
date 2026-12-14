---
id: import.monica-classic
title: Lumipat mula sa Monica Classic
description: I-export ang data mo mula sa Monica Classic bilang JSON file, basahin ito sa Monica, piliin ang kabang pupuntahan nito, at suriin ang nailipat.
slug: lumipat-mula-sa-monica-classic
section: simulan-dito
last_updated: 2026-12-11
---

# Lumipat mula sa Monica Classic

Dalhin dito ang mga taong itinala mo sa Monica Classic, ang naunang bersyon ng Monica.

Tinatawag ding Monica 4 ang Monica Classic, at iyon ang pangalang ginagamit ng mga screen ng import. Dalawang hakbang ang paglipat: ie-export mo ang data mo mula sa Monica Classic bilang isang file, saka mo ito aangkatin dito. Walang isinusulat sa Monica hangga’t hindi mo nakikita kung ano ang laman ng file at hindi mo napipili kung saan ito pupunta, kaya mababasa mo muna ang file at magpapasya pagkatapos.

## Bago ka magsimula

- **Isang Monica account.** Kung wala ka pa, sundan muna ang @doc(start.create-account).
- **Akses sa Monica Classic account mo.** Kailangan mong mag-sign in muli roon nang isang beses, para humiling ng export.
- **Kaban para sa data, o puwang para sa bago.** Isinusulat ng import ang lahat sa iisang @doc(concepts.model, "kaban"), alinman sa kabang mayroon ka na o sa bagong gagawin nito. Nililimitahan ng libreng plano kung ilang contact at kaban ang kayang hawakan ng account, gaya ng inililista ng @doc(reference.limits). Kung mas maraming contact ang laman ng file kaysa sa pinapayagan ng plano, o lalampas dito ang bagong kaban, tatangging magsimula ang Monica at sasabihin kung aling limitasyon ang humahadlang.

## I-export ang data mo mula sa Monica Classic

Dalawang export ang iniaalok ng Monica Classic. Piliin ang **I-export sa Json**. Ang SQL export ay para sa mga taong nagpapatakbo ng Monica Classic sa sarili nilang server, at hindi ito mababasa ng Monica.

::::steps
:::step title="Buksan ang screen ng export"
Mag-sign in sa Monica Classic, buksan ang **Mga setting**, saka piliin ang **I-export ang data**.
:::

:::step title="Humiling ng JSON export"
Sa ilalim ng **I-export sa Json**, piliin ang **I-export sa Json**. Sasabihin ng Monica Classic na **Naisumite na ang export mo**, at lalabas ang export sa ilalim ng **Mga huling export** bilang **Isinumite**.

::screenshot{label="Ang screen na I-export ang data ng Monica Classic, na may mga button na I-export sa SQL at I-export sa Json, at isang JSON export na nakalista bilang Isinumite sa ilalim ng Mga huling export" src="1-classic.settings.export.webp"}
:::

:::step title="Hintayin ang email"
Ilang minuto ang paghahanda ng file. Magpapadala sa iyo ng email ang Monica Classic kapag handa na ito.

::screenshot{label="Ang email mula sa Monica Classic na nagsasabing handa nang i-download ang export ng data, na may button na I-download ang export" src="2-classic.email--export-ready.webp"}
:::

:::step title="I-download ang file"
Piliin ang **I-download ang export** sa email, o ang **I-download** sa tabi ng export sa screen na **I-export ang data**. Makakakuha ka ng file na nagtatapos sa `.json`. Itago ito sa lugar na madali mong mahahanap.
:::
::::

:::warning
Hindi naka-encrypt ang file. Laman nito ang lahat ng nasa Monica Classic account mo, kaya mababasa ang lahat ng ito ng sinumang makakuha nito. Burahin ito kapag tapos na ang import.
:::

## Basahin ang file sa Monica

Binabasa muna ng Monica ang buong file at sinasabi sa iyo kung ano ang laman nito. Walang isinusulat ang hakbang na ito.

::::steps
:::step title="Buksan ang Angkat"
Sa Monica, buksan ang mga setting mo at piliin ang **Angkat**.
:::

:::step title="Piliin ang file"
Piliin ang `.json` file na na-download mo sa **Ang file na aangkatin**, saka piliin ang **Basahin ang file na ito**. Hihingin muna ng Monica ang password o passkey mo, dahil laman ng file ang isang buong account. Hanggang 512 MB ang laki ng file.
:::

:::step title="Suriin kung ano ang laman ng file"
Magbubukas ang screen na **Angkat mula sa Monica 4**. Sa ilalim ng **Ang laman ng file**, binibilang ng Monica ang bawat uri ng bagay sa file: mga contact, paalala, tala, aktibidad, relasyon at iba pa. Kapag may bagay na hindi malilipat, sinasabi iyon ng bilang sa tabi nito.

::screenshot{label="Ang screen na Angkat mula sa Monica 4, na nagsasabing nabasa na ang file, kung saan inilalista ng Ang laman ng file ang bilang ng mga contact, paalala, tawag, aktibidad, address, tala at iba pang uri" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Kung hindi mabasa ng Monica ang file, sasabihin nito kung bakit, at walang isusulat. Ang pinakakaraniwang dahilan ay file na hindi JSON export ng Monica Classic, tulad ng SQL export. I-export itong muli bilang JSON at i-upload ang bagong file.

## Kung bakit hindi maililipat ang ilang bagay

Sa ilalim ng **Kung bakit hindi maililipat ang ilang bagay**, ibinibigay ng Monica ang dahilan at ang bilang ng mga bagay na saklaw ng bawat dahilan. Ang dalawang pinakamadalas mong makikita ay ang mga ito:

- **Ang parehong relasyon, na nakikita mula sa kabilang panig, ay isang beses lang nailipat.** Dalawang beses itinatala ng Monica Classic ang bawat relasyon, isang beses mula sa bawat tao. Magulang ni Emma si Ross, at anak ni Ross si Emma: isang beses itong itinatala ng Monica, at lumalabas ito sa dalawang pahina.
- **Walang ganitong uri ng bagay na itinatago sa isang kaban.** May mga bagay na pag-aari ng Monica Classic account at hindi ng mga taong nasa loob nito, tulad ng iba pa nitong mga user, ang kasaysayan ng mga pagbabago nito at ang mga tuntunin nito sa paalala. Walang lugar ang Monica para sa mga ito sa loob ng kaban.

Basahin ang listahang ito bago ka magsimula. Kung may nakalista roon na mahalaga sa iyo, maitatago mo pa rin ang file at makapagpapasya ka mamaya.

## Piliin kung saan ito pupunta

::::steps
:::step title="Pumili ng kaban"
Sa ilalim ng **Saan pupunta ang file**, sa **Kaban**, iwan ang **Isang bagong kaban** para ilagay ang lahat sa sarili nitong kaban, at bigyan ito ng pangalan sa **Pangalan ng bagong kaban**. O pumili ng kabang mayroon ka na para idagdag doon ang mga tao.

::screenshot{label="Ang panel na Saan pupunta ang file, na napili ang Isang bagong kaban, ang pangalang Monica 4 para sa bagong kaban, napili ang Wala sa kanila ang ako sa ilalim ng Alin sa mga contact na ito ang ikaw, ang natitirang storage, at ang button na Simulan ang import" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Sabihin kung aling contact ang ikaw"
Sa **Alin sa mga contact na ito ang ikaw**, piliin ang contact na kumakatawan sa iyo sa Monica Classic, kung mayroon. Sasama sa iyo sa kaban ang contact na iyon, at walang mapapalitan sa naitala mo na tungkol sa sarili mo. Piliin ang **Wala sa kanila ang ako** kung wala.
:::

:::step title="Simulan ang import"
Piliin ang **Simulan ang import**. Ipapakita ng Monica ang progreso at isusulat ang file sa kaban. Maaari mong iwan ang screen: magpapadala ang Monica ng email kapag tapos na ito.
:::
::::

Kapag pinapayagan ng plano mo ang isa pang kaban, mas ligtas ang bago sa unang beses. Magkakasama ang lahat mula sa Monica Classic, at kung hindi ito ang inaasahan mo, mabubura mo ang kabang iyon nang walang ibang nagagalaw, gaya ng ipinapaliwanag ng @doc(vaults.delete).

Kung ayaw mo nang ituloy, piliin ang **Itapon ang import na ito** sa ibaba ng screen. Mabubura ang na-upload na file, at walang naisulat sa alinmang kaban. Itinatapon pagkalipas ng pitong araw ang file na hindi mo sinimulan o itinapon.

:::note
Kung aangkatin mo ang parehong file nang dalawang beses, bibigyan ka ng babala ng Monica na naangkat na ito noon. Ang pag-angkat dito muli ay magdaragdag ng pangalawang kopya ng lahat ng laman nito.
:::

## Suriin ang nailipat

Kapag tapos na ang import, sasabihin ng screen na **Tapos na ang import** at ipapakita ang **Ang nailipat**, bawat uri, kasama ang nailipat at ang hindi isinama.

::screenshot{label="Ang natapos na screen na Angkat mula sa Monica 4, na may talahanayang Ang nailipat na naglilista, para sa bawat uri, kung ilan ang nailipat at kung ilan ang hindi isinama" src="5-settings.accountImports.show--finished.webp"}

Sa ilalim ng **Hindi isinama, at kung bakit**, inililista ng Monica ang mga bagay na hindi nailipat, bawat isa kasama ang dahilan nito. Halimbawa, hindi isinasama ang paalala para sa iisang petsang lumipas na, at ganoon din ang mga larawan at dokumento kapag hindi nag-iimbak ng mga file ang Monica na ito.

Piliin ang **Buksan ang kaban** para makita ang mga tao mo. Mahahanap mo muli ang import anumang oras sa ilalim ng **Mga naunang import**, sa screen na **Angkat**.

Kung ititigil mo ang import habang tumatakbo ito, gamit ang **Itigil ang import**, aalisin ng Monica ang lahat ng naisulat na nito, at babalik ang account mo sa dati bago ito nagsimula.

## Ano ang susunod na gagawin

- Tingnan ang mga tao mo sa kaban, gaya ng ipinapakita ng @doc(contacts.list).
- Kung nasa Monica na ang parehong tao, hahanapin sila para sa iyo ng @doc(duplicates.review).
- Basahin ang @doc(concepts.model) para makita kung paano nakaayos ang mga taong dinala mo.
