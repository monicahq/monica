---
id: admin.flags
title: I-on at i-off ang mga flag
description: Alamin kung ano ang flag, at i-on o i-off ang isa para sa bawat account o para sa isang account, mula sa espasyo ng admin o sa command line.
slug: mga-flag
section: patakbuhin-ang-sarili-mong-instance
last_updated: 2026-12-05
---

# I-on at i-off ang mga flag

Pinananatiling nakatago ng flag ang kakayahang ginagawa pa hanggang i-on mo ito. Ipinapaliwanag ng pahinang ito kung ano ang mga flag, at kung paano mag-on o mag-off ng isa para sa lahat o para sa isang account.

*Para sa mga administrator ng instance.*

## Ano ang flag

May mga bahagi ng Monica na inilalabas bago pa matapos. Bawat isa ay nasa likod ng flag, at naka-off ang flag hangga’t hindi ito ini-on ng administrator. Maaari mong subukan muna ang kakayahan sa sarili mong account, saka ibigay sa lahat kapag nagtitiwala ka na rito.

:::note
Sa bagong instance, naka-off para sa bawat account ang bawat flag maliban sa `mcp-server`. Wala sa sinuman sa instance mo ang mga kakayahang nasa likod ng iba hangga’t hindi mo ini-on ang mga ito.
:::

Tungkol sa kahandaan lang ang flag at wala nang iba. Hindi ito kailanman nakadepende sa plano, at pareho ang paggana nito sa self hosted na instance gaya saanman.

Pansamantala ang mga flag. Kapag tapos na ang isang kakayahan, ibibigay ito ng bagong bersyon ng Monica sa lahat at mawawala ang flag nito. Kaya nagbabago ang listahan sa bawat bersyon, at maaari itong walang laman. Sa oras ng pagsulat, may mga pangalan itong gaya ng `groups`, `carddav` at `vcard-export`. Ituring lang ang mga ito bilang halimbawa.

## Ano ang nakikita ng mga tao kapag naka-off ang flag

Ang taong naka-off ang flag ay walang nakikita sa kakayahan: walang entry sa menu, walang button, walang pahina. Hindi ito ipinapakitang kulay-abo ng Monica.

Walang binubura ang pag-off ng flag. Pinananatili ang anumang ginawa ng mga tao gamit ang kakayahan, at bumabalik ito kapag muling ini-on ang flag.

## Buksan ang screen ng Mga feature flag

Piliin ang **Espasyo ng admin** sa itaas na bar, saka ang **Mga feature flag**, sa ilalim ng **Instance** sa sidebar.

Inililista ng screen ang bawat flag ayon sa pangalan nito. Sa ilalim ng pangalan, sinasabi ng linyang gaya ng “Naka-on para sa 3 sa 12 account” kung ilang account ang mayroon nito. Sinasabi ng badge na **Bukas para sa lahat ng account** o **Patay para sa lahat ng account**. Kung sinasabi ng screen na **Walang idineklarang flag**, available na sa lahat ang bawat kakayahan ng instance mo.

## I-on ang flag para sa bawat account

::::steps
:::step title="Piliin ang flag"
Sa tabi ng flag, piliin ang **I-activate para sa lahat ng account**.
:::

:::step title="Basahin ang gagawin nito"
Sinasabi ng isang card kung ano ang malapit nang mangyari. Piliin ang **I-activate ito**.
:::

:::step title="Kumpirmahin na ikaw ito"
Ibigay ang password mo, gumamit ng passkey kung mayroon ka, o piliin ang **Padalhan ako ng link para kumpirmahin**. Hindi ka na muling tatanungin sa loob ng ilang sandali.
:::
::::

Lumalabas ang kakayahan sa bawat account mula sa susunod na pahinang bubuksan ng bawat tao. Mayroon din nito ang mga account na gagawin pagkatapos.

Para bawiin ito, piliin ang **I-deactivate para sa lahat ng account**, saka ang **I-deactivate ito**.

:::warning
Ang pag-deactivate ng flag para sa bawat account ay nag-aalis ng kakayahan para sa lahat nang sabay, mula sa susunod nilang bubuksang pahina. Pinananatili ang data nila, pero hindi nila ito maaabot hangga’t hindi muling naka-on ang flag.
:::

## I-on ang flag para sa isang account

Sabihin nating humiling si Rachel Green na subukan ang isang kakayahan bago ang iba.

Buksan ang **Mga account** sa sidebar at piliin ang account niya (tingnan ang @doc(admin.accounts)). Sa seksyong **Mga feature flag**, ipinapakita ng bawat flag ang **Bukas** o **Patay** para sa account na ito. Piliin ang **I-on** o **I-off**. Agad ang pagbabago, at hindi humihingi ng password ang isang ito.

Ibinabalik ka ng link na **Mga flag para sa bawat account** sa seksyong iyon sa pangunahing screen.

## Ang huling pag-switch ang nananaig

Ang flag na ini-switch para sa isang account ay para sa account na iyon lang, hanggang may mag-switch ng flag para sa bawat account. Pinapalitan ng pag-switch para sa bawat account ang bawat pagpiling ginawa para sa iisang account, sa alinmang direksyon.

Halimbawa, ini-on mo ang `groups` para kay Rachel, saka ini-off para sa bawat account. Nawawala rin ito kay Rachel. I-on itong muli para sa kanya at siya lang ang mayroon nito.

## Mula sa command line

Dalawang command ang gumagawa ng pareho mula sa terminal sa server. Hindi sila humihingi ng password.

Ipinapakita ng `monica:list-flags` ang bawat flag, kung naka-on ito para sa bawat account, at ilang account ang mayroon nito:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Mas maraming flag ang nakalista sa totoong instance kaysa sa pinaikling halimbawang ito. Kapag walang flag, sumasagot ang command ng `No flag is declared.`

Tinatanggap ng `monica:switch-flag` ang pangalan ng flag, saka `on` o `off`, saka eksaktong isa sa dalawang opsyon: `--email=` na may address ng taong ang account ang tinutukoy mo, o `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

Tinatanggihan ng command ang flag na hindi umiiral, address na walang gumagamit sa instance, estadong hindi `on` o `off`, at tawag na may parehong opsyon o wala ni isa. Itinutugma ang address anuman ang malalaking titik nito.

## Ang switch ng MCP server

May isang flag na naiiba: ang `mcp-server`. Hindi ito naghihintay na matapos. Naka-on ito mula sa simula at nananatili ito sa listahan magpakailanman. Ito ang paraan mo para bawiin ang MCP server, na nagpapahintulot sa mga AI assistant na maabot ang isang account (tingnan ang @doc(security.assistants)), mula sa isang account o mula sa lahat.

Kapag naka-off ito para sa isang account, hindi na maaabot ng mga assistant ang account na iyon, walang bagong assistant na maikokonekta, at mawawala ang mga pahina tungkol sa MCP server. Pinananatili ang mga assistant na nakakonekta na, at mababasa ng tao sa mga setting niya ng seguridad na hindi muna available ang MCP server.

## Ano ang itinatala

Bawat switch ay isinusulat sa **Log ng administrator**, kasama ang pangalan ng flag at, para sa iisang account, ang pangalan ng tao. Isinusulat din doon ang switch na ginawa mula sa command line.

## Mga susunod na hakbang

- @doc(admin.accounts) para magbukas ng account at makita ang mga flag nito.
- @doc(admin.configuration) para sa mga setting na hindi mga flag.
- @doc(admin.overview) para sa iba pang bahagi ng espasyo ng admin.
