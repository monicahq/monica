---
id: admin.configuration
title: Baguhin ang mga setting ng instance mula sa espasyo ng admin
description: Baguhin ang setting ng instance mo mula sa espasyo ng admin, ibalik ito sa halaga ng deployment, basahin ang mga babala, at irehistro ang Telegram bot.
slug: baguhin-ang-mga-setting-ng-instance
section: patakbuhin-ang-sarili-mong-instance
last_updated: 2026-12-20
---

# Baguhin ang mga setting ng instance mula sa espasyo ng admin

Hinahayaan ka ng screen na **Mga setting ng instance** na baguhin kung paano kumikilos ang instance mo nang walang terminal at walang restart. Ipinapakita ng pahinang ito kung paano magbago ng setting, kung paano ito ibalik, at ano ang sinasabi ng screen habang ginagawa mo ito.

*Para sa mga administrator ng instance.*

May environment variable din ang bawat setting sa screen na ito. Inililista ng @doc(hosting.configuration) ang lahat ng ito, kasama ang mga default nila. Gamitin ang screen kapag gusto mo ng pagbabago ngayon, at ang environment kapag gusto mong nakasulat ito kasama ng iba pa sa deployment mo.

## Buksan ang screen

Piliin ang **Espasyo ng admin** sa itaas na bar, saka ang **Mga setting ng instance**, sa ilalim ng **Instance** sa sidebar. Kung hindi mo nakikita ang **Espasyo ng admin**, hindi ka pa administrator: tingnan ang @doc(admin.first-administrator).

Inayos sa mga grupo ang mga setting: **Ang instance na ito**, **Mga account**, **Pag-sign in**, **Pag-sign in gamit ang panlabas na tagapagbigay**, **Mga paalala at abiso**, **Mga file**, **API**, **Ano ang Bago** at **Mga papalabas na serbisyo**. Kasunod ng mga ito ang panel na **Telegram bot** at, kapag may laman, ang **Hindi na ginagamit**.

## Ano ang ipinapakita ng bawat setting

Isang linya ang bawat setting, na may pangungusap na nagsasabi kung ano ang pinagpapasyahan nito at field na may halagang sinusunod ng instance mo ngayon. Sa tabi ng mga ito:

- **Environment variable**: ang pangalan ng variable na nagbibigay ng halaga kapag walang nagbago rito, gaya ng `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Ibalik**: nariyan lang ang button na ito kapag nabago ang halaga sa screen na ito. Ang setting na wala nito ay sumusunod pa rin sa halaga ng deployment.
- Pangungusap gaya ng “Na-deploy ang instance na ito gamit ang 5. Hindi na iyon ang halagang sinusunod.”, kapag iba ang halagang naka-save rito sa nasa environment.

## Magbago ng setting

Sabihin nating masyadong mabilis mag-expire ang mga sign in link para sa mga tao sa instance mo. Bilang default, gumagana ang link nang 5 minuto, at gusto mo ng 15.

::::steps
:::step title="Hanapin ang setting"
Sa ilalim ng **Pag-sign in**, hanapin ang “Gaano katagal nananatiling magagamit ang sign in link.”
:::

:::step title="I-type ang bagong halaga"
Palitan ang halaga ng `15`, saka piliin ang **I-save**. Ang setting na naka-on o naka-off ay nag-aalok ng **Oo** at **Hindi** sa halip na field.
:::

:::step title="Kumpirmahin na ikaw ito"
Hihingin ng card na may pangalang **Kumpirmahin na ikaw nga ito** ang password mo. Maaari ka ring gumamit ng passkey kung mayroon ka, o piliin ang **Padalhan ako ng link para kumpirmahin** para makatanggap ng link sa email. Kapag nakumpirma mo na, sine-save ng Monica ang setting. Hindi ka na muling tatanungin sa loob ng ilang sandali.
:::
::::

Naaapektuhan ng pagbabago ang bawat account. Nagiging mabisa ito mula sa susunod na pahinang bubuksan ng sinuman, at kinukuha ito ng trabaho sa background sa loob ng halos isang minuto. Tinatapos sa lumang halaga ang trabahong tumatakbo na.

Tinatanggihan ng Monica ang halagang walang saysay, at sinasabi nito kung bakit sa ilalim ng field. Dapat buong numero ang isang numero, at hindi bababa sa 1. Hindi maaaring mas mataas sa pinakamalaking pahina nito ang default na laki ng pahina ng API, at hindi maaaring mas mataas sa bayad ang libreng limitasyon sa storage.

## Ibalik ang isang setting

Nananaig sa environment variable ang halagang naka-save rito habang naka-save ito. Walang epekto sa setting na iyon ang pag-edit ng environment hangga’t hindi mo inaalis ang naka-save na halaga.

Para alisin ito, piliin ang **Ibalik**, saka ang **Ibalik**, at kumpirmahin na ikaw ito. Babalik ang instance sa halagang ibinibigay ng deployment nito, at mawawala ang button na **Ibalik**.

## Mga sekreto

Ang sekreto, gaya ng password ng mail server mo, ay hindi kailanman ipinapakita muli. Nananatiling walang laman ang field, at ang sinasabi lang ng screen ay “May nakatakdang sekreto. Hindi na ito ipinapakita muli.” o “Walang nakatakdang sekreto.”

Para palitan ang sekreto, i-type ang bago, gaya ng `your-new-secret`, at i-save. Ang pag-save ng walang laman na field ay nagpapanatili sa sekreto kung ano ito. Para tanggalin ang sekretong naka-save rito, piliin ang **Alisin**, saka ang **Burahin**. Kung may ibinibigay na sekreto ang environment, ginagamit muli ng instance ang isang iyon.

## Mga setting na hindi mo mababago rito

Nananatili sa screen ang setting na hindi mo mababago, na may dahilan sa ilalim nito:

- “Itinatakda ng deployment ng instance na ito.” Inilalarawan ng setting ang deployment mismo. Ang pagiging self hosted ng instance ang tanging setting na ganito, at environment lang ang nagpapasya nito.
- “Hindi magagamit sa server na ito dahil hindi naka-install ang package nito.” Kabilang ang setting sa isang bagay na nangangailangan ng opsyonal na package: Telegram, mga text message, o isa sa mga panlabas na provider ng pag-sign in. I-install muna ang package.

## Mga babala bago ang mapanganib na pagbabago

May ilang pagbabagong nag-aalis ng isang bagay. Para sa mga iyon, nagpapakita ng babala ang unang pindot sa **I-save**, at pipiliin mo muli ang **I-save** para ituloy.

| Pagbabago | Ano ang mangyayari |
| --- | --- |
| Pag-off ng mga sign in link | Titigil sa paggana ang mga link na naipadala na sa email, at kakailanganin ng may hawak ng isa ang ibang paraan para makapasok. |
| Pagbubukas ng pagpaparehistro | Makakagawa ng account ang sinumang makakaabot sa instance hangga’t hindi mo ito muling isinasara. |
| Pag-off ng mga testimonial | Wala nang makapagbabahagi o makapag-e-edit ng testimonial. |
| Pagtatago ng mga abiso nang mas kaunting buwan | Aalisin nang tuluyan ang mas lumang mga abiso sa susunod na paglilinis. |
| Pagtatago ng mga hindi nakakabit na file nang mas kaunting araw | Maaaring alisin ang mga file na matagal nang nakalas, at hindi na ibabalik ang mga ito ng pagbawi ng isang record. |
| Pagpalit ng token o sekreto ng Telegram bot | Hindi na maaabot ng Telegram ang instance hangga’t hindi mo muling nirerehistro ang bot. |

Lumalabas lang ang babala tungkol sa Telegram habang nakarehistro at napapanahon ang bot.

## Ang panel ng Telegram bot

Kumokonekta ang mga tao sa Telegram sa pamamagitan ng pakikipag-usap sa isang bot, at ipinapasa lang ng Telegram ang sinasabi nila kapag alam na nito ang address ng instance mo. Sinasabi ng panel na **Telegram bot** sa Telegram ang address na iyon.

Ipinapakita ng panel kung nakarehistro ang bot at mula kailan, at ang **Address na ibinigay sa Telegram**. Kung may nagbago mula nang magrehistro (ang address ng instance, ang token ng bot o ang sekreto), sinasabi nitong luma na ang pagpaparehistro at hinihiling na magrehistro kang muli.

:::note
Kailangan ng Telegram ang package na `laravel-notification-channels/telegram`, na wala sa Docker image. Kung wala ito, read only ang tatlong setting ng Telegram at walang ginagawa ang mga button ng panel.
:::

1. Sa ilalim ng **Mga papalabas na serbisyo**, i-save ang token ng bot mo.
2. Piliin ang **Gumawa ng sekreto**. Nagse-save ang Monica ng bagong random na sekreto, na ginagamit ng Telegram para patunayan ang mga tawag nito. Hindi mo ito makikita kailanman. Kung may pagpaparehistrong umaasa sa kasalukuyang sekreto, hihilingin ng babala na piliin mo ang **Gumawa ng sekreto** sa pangalawang pagkakataon.
3. Piliin ang **Irehistro sa Telegram** at kumpirmahin na ikaw ito.

Kapag hindi magagamit ang **Irehistro sa Telegram**, sinasabi ng panel kung ano ang kulang: “Itakda muna ang bot token.”, “Itakda muna ang sekreto.”, o na tumatawag lang ang Telegram sa HTTPS address na maaabot nito mula sa internet. Kung walang laman ang address ng bot, pinupunan ito ng pagpaparehistro mula sa iniuulat ng Telegram.

Walang binabago ang **Suriin sa Telegram** at token lang ang kailangan nito. Sinasabi nito kung saan ipinapadala ng Telegram ang mga mensahe ngayon (sa instance na ito, sa ibang lugar, o saanman) at kung pumalya ang huling paghahatid. Hindi nito makukumpirma ang sekreto, dahil hindi sinasabi ng Telegram kung alin ang hawak nito.

## Mga halagang hindi na ginagamit

Kapag tinanggal ng mas bagong bersyon ng Monica ang isang setting, nananatiling naka-save ang halagang na-save mo para rito, at wala nang nagbabasa nito. Itinatago ito ng Monica at inililista sa ilalim ng **Hindi na ginagamit** ayon sa pangalan nito, para hindi kailanman tahimik na mawala ang isa sa mga pasya mo dahil sa isang upgrade.

Para ayusin ang screen, piliin ang **Alisin**, saka ang **Alisin ito**, at kumpirmahin na ikaw ito. Walang binabago ito sa pagkilos ng instance.

## Ano ang itinatala

Bawat pagbabago, bawat halagang ibinalik, bawat halagang inalis at bawat pagpaparehistro ng bot ay isinusulat sa **Log ng administrator**. Para sa sekreto, sinasabi ng log na nagbago ito at hindi kailanman kung ano ang laman nito.

## Mga susunod na hakbang

- @doc(hosting.configuration) para sa bawat setting at default nito.
- @doc(admin.flags) para ilabas ang kakayahang ginagawa pa.
- @doc(admin.overview) para sa iba pang bahagi ng espasyo ng admin.
