---
id: reference.field-types
title: Mga uri ng field
description: Tingnan ang bawat uri ng field na maaaring taglayin ng isang template, mula sa maikling teksto hanggang sa mga email at numero ng telepono, at kung ano ang iniimbak ng bawat isa.
slug: mga-uri-ng-field
section: sanggunian
last_updated: 2026-12-05
---

# Mga uri ng field

Bawat uri ng field na maaari mong idagdag sa isang template, ayon sa pangalang ipinapakita ng builder. Ipinaliliwanag ng @doc(templates.change) kung paano magdagdag ng isa.

## Mga field na may hawak na sagot

| Uri | Ano ang hawak nito | Mga tala |
| --- | --- | --- |
| **Maikling teksto** | Isang linya ng teksto, hanggang sa habang itinakda mo | |
| **Mahabang teksto** | Ilang linya, para sa anumang nangangailangan ng talata | |
| **Numero** | Isang numero, na may sarili nitong minimum, maximum at decimal | |
| **Tagal** | Haba ng panahon, tina-type sa minuto at ipinapakita sa linggo, araw, oras at minuto | Mula isang minuto hanggang isang taon. Ang bagay na bumabalik, gaya ng pagbisita kada tatlong buwan, ay paalala |
| **Oo o hindi** | Isang checkbox | |
| **URL** | Isang web address | Sinusuri bago i-save |
| **Email** | Isang email address, at kung para saan ito, gaya ng **Tahanan** o **Trabaho** | Sinusuri bago i-save. Maaaring tumukoy ng isang tao, para matuklasan ang mga duplicate |
| **Telepono** | Isang numero ng telepono, iniimbak gaya ng pagkakasulat, at kung para saan ito | Maaaring tumukoy ng isang tao, para matuklasan ang mga duplicate |
| **Address** | Kalye, lungsod, postcode at bansa sa isang block, at kung para saan ito | |
| **Dropdown** | Isang opsyon mula sa isang listahan ng halaga, sa saradong menu | Nangangailangan ng listahan ng halaga |
| **Mga radio button** | Isang opsyon mula sa isang listahan ng halaga, nakikita lahat nang sabay | Nangangailangan ng listahan ng halaga. Pinakamainam sa wala pang limang opsyon |
| **Maramihang pagpipilian** | Ilang opsyon mula sa iisang listahan ng halaga | Nangangailangan ng listahan ng halaga |
| **Petsa** | Isang eksaktong araw | Maaaring magpatakbo ng paalala |
| **Paulit-ulit na petsa** | Araw na bumabalik taon-taon, gaya ng kaarawan | Maaaring hindi alam ang taon. Maaaring magpatakbo ng paalala |
| **Relasyon sa record** | Isang pagturo sa ibang record, gaya ng tagapag-alaga ng alagang hayop | Ikaw ang pipili kung anong uri ng record ang maaari nitong ituro |
| **File** | Anumang upload, limitado sa mga uri ng file na tinatanggap mo | Binibilang sa storage |
| **Imahe** | Upload na ipinapakita bilang imahe sa record. Pinananatili ito gaya ng na-upload, maliban kung nagtakda ng laki ang nagpapatakbo ng Monica mo: ang larawang JPEG, PNG o WebP na mas malaki roon ay ibababa sa laki na iyon at ise-save bilang WebP, nang wala ang EXIF data nito | Binibilang sa storage |
| **Larawan sa profile** | Ang nag-iisang larawang ipinapakita sa itaas ng record | Binibilang sa storage |

## Mga field na nagpapangkat o nag-aayos

| Uri | Ano ang ginagawa nito |
| --- | --- |
| **Repeater** | Pangkat ng mga field na pinupunan nang paulit-ulit, gaya ng ilang email o ilang tagapag-alaga. Hindi maaaring mapasok ang repeater sa loob ng isa pang repeater |
| **Pamuhatan** | Isang pamagat sa loob ng seksyon |
| **Pantawid** | Isang linya sa pagitan ng dalawang pangkat ng mga field |
| **Tekstong pantulong** | Isang paalala para sa sinumang pupuno sa seksyon |

## Mga opsyong mayroon ang bawat field

- **Kailangan**: hindi mase-save ang seksyon kung wala ito.
- **Sensitibo**: nakatago sa screen hangga’t hindi ipinapakita, at hindi isinasama sa mga sharing link maliban kung isasama. Tingnan ang @doc(concepts.privacy).
- **Naka-highlight**: ipinapakita sa header ng record, pati na sa seksyon nito.
- **Tekstong pantulong** at **Panandang teksto**: gabay na ipinapakita sa sinumang pupuno nito.

Nakapirmi ang uri ng field kapag naidagdag na. Para baguhin ito, alisin ang field at magdagdag ng iba.

## Hindi pa available

Inililista rin ng builder ang mga uring minarkahang **Mamaya**, na hindi pa mapipili: **Malayang tag**, **Relasyong may tinukoy na papel**, **Pera**, **Buong pangalan**, **Marka**, **Mayamang teksto**, **Kulay**, **Lokasyong heograpiko** at **Kinalkulang halaga**.
