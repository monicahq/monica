---
id: admin.first-administrator
title: Gawing administrator ang sarili
description: Italaga ang unang administrator ng instance mo mula sa command line, saka magbigay at bumawi ng akseso ng administrator mula sa espasyo ng admin.
slug: gawing-administrator-ang-sarili
section: patakbuhin-ang-sarili-mong-instance
last_updated: 2026-12-05
---

# Gawing administrator ang sarili

Walang administrator ang bagong instance. Ipinapakita ng pahinang ito kung paano italaga ang una mula sa command line, at kung paano ibigay ang parehong akseso sa iba, o bawiin ito, pagkatapos.

*Para sa mga operator ng self hosted na instance.*

## Bakit kailangan ng command

Walang nagiging administrator sa pamamagitan ng pag-sign up, kahit ang unang taong gumawa ng account. Hangga’t hindi mo pinapatakbo ang command sa ibaba, “Hindi mahanap” ang sagot ng @doc(admin.overview, "espasyo ng admin") sa lahat.

Gumagana lang ang command sa account na umiiral na, kaya gagawin mo muna ang sa iyo, sa parehong paraan ng sinuman.

:::note
Ang tanging eksepsyon ay ang halimbawang account. Kapag nag-seed ng database sa instance na wala sa production, nililikha nito si Monica Geller, at ginagawa siyang administrator.
:::

## Italaga ang unang administrator

::::steps
:::step title="Gawin ang account mo"
Buksan ang instance mo sa browser at mag-sign up. Ginagabayan ka ng @doc(start.create-account) dito.
:::

:::step title="Patakbuhin ang command"
Sa server, mula sa folder kung saan naka-install ang Monica, patakbuhin ang command gamit ang address na ginamit mo sa pag-sign up:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

Ang `--email` lang ang opsyon. Hindi mahalaga ang malalaking titik sa address.
:::

:::step title="Buksan ang espasyo ng admin"
I-reload ang Monica sa browser mo. May button nang **Espasyo ng admin** sa itaas na bar, sa tabi ng **Mga setting ng account**. Piliin ito.
:::
::::

Kapag gumana ito, sasagot ang command gamit ang pangalan mo:

```
Monica Geller now administers this instance.
```

Tumatanggi ito sa dalawang kaso, at wala itong binabago sa alinman:

| Sagot ng command | Ano ang ibig sabihin |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Walang account na may address na iyon. Suriin ang baybay, o mag-sign up muna. |
| `Monica Geller already administers this instance.` | Administrator na ang taong iyon. |

## Magbigay ng akseso ng administrator sa iba

Kapag nasa loob ka na, hindi mo na kailangan ang command line. Kailangang may account na ang tao sa instance mo, dahil walang inaanyayahan sa espasyo ng admin mula sa labas.

::::steps
:::step title="Buksan ang listahan ng mga administrator"
Sa espasyo ng admin, piliin ang **Mga administrador**.
:::

:::step title="Simulan ang pagbibigay"
Sa ilalim ng **Magdagdag ng administrador**, piliin ang **Ipagkaloob ang akseso ng administrador**.
:::

:::step title="Pangalanan ang tao"
I-type ang address ng account niya sa **Ang address niya**, saka piliin ang **Ipagkaloob ito**.
:::
::::

Makikita na niya ang button na **Espasyo ng admin** mula sa susunod niyang pahina. Ipinapakita ng listahan kung sino ang nagbigay ng akseso at kailan. Para sa unang administrator, nakasulat ang “itinalaga mula sa console”.

Bago ito ibigay, alamin kung ano ang ibinibigay mo. Makakahanap ang administrator ng anumang account, makakapag-deactivate nito o makakapagbura nito, at makakapagbago kung paano kumikilos ang buong instance. Hindi niya nakikita ang laman ng isang kaban. Inilalarawan ng @doc(admin.overview) ang mga hangganan.

Kung walang may-ari ang address, sasagot ang form ng “Walang tao sa instance na ito ang gumagamit ng address na iyon.”

## Bawiin ang akseso ng administrator

:::warning
Agad na may bisa ang pagbawi ng akseso. Nawawala sa tao ang bawat screen ng espasyo ng admin, kasama ang bukas na niya.
:::

Sa screen na **Mga administrador**, piliin ang **Bawiin** sa tabi ng tao, saka ang **Bawiin ito**. Nananatili ang sarili niyang account at lahat ng nasa loob nito. Maaari mong ibigay muli ang akseso mamaya.

Dalawang tuntunin ang pumipigil sa instance na mawalan ng huling administrator:

- Hindi mo mababawi ang sarili mong akseso. Nakasulat na **Ikaw ito** ang hilera mo at walang button. Ibang administrator ang dapat gumawa nito.
- Habang isang administrator lang ang nakalista, walang nagpapakita ng button na **Bawiin**, at sinasabi ng screen: “Isa ang administrador sa instance na ito, kaya walang mababawian ng akseso. Ibigay muna ito sa pangalawang tao.”

Kung mawalan ka ng akseso sa nag-iisang administrator account, patakbuhin muli ang command para sa ibang account.

## Kapag na-deactivate ang isang administrator

Ang administrator na na-deactivate ang account (tingnan ang @doc(admin.accounts)) ay hindi makakapag-sign in, kaya hindi niya maaabot ang espasyo ng admin. Nananatili siya sa listahan ng **Mga administrador**, may markang **Hindi nakakapag-sign in**. Pinananatili ang akseso niya, hindi binawi: gagana itong muli sa sandaling ma-reactivate ang account niya.

Hindi mo rin maide-deactivate ang sarili mong account, sa parehong dahilan.

Susunod, basahin ang @doc(admin.overview) para makita ang ginagawa ng bawat bahagi, saka suriin ang @doc(admin.configuration, "mga setting ng instance").
