---
id: concepts.privacy
title: Ano ang iniimbak ng Monica at sino ang makakakita nito
description: Tingnan kung ano ang iniimbak ng Monica tungkol sa iyo at sa mga contact mo, ano ang nakikita at hindi nakikita ng mga administrador, at ano ang lumalabas sa account mo.
slug: ano-ang-iniimbak-ng-monica-at-sino-ang-makakakita-nito
section: ang-iyong-account-at-seguridad
last_updated: 2026-11-27
---

# Ano ang iniimbak ng Monica at sino ang makakakita nito

Kung ano ang naiimbak tungkol sa iyo at sa mga taong itinatala mo, at kung sino ang makakaabot dito.

## Sa iyo lang ang account mo

Isang tao ang laman ng account. Walang ibang nagsa-sign in dito, at walang sumasali sa mga kaban mo. Ang mga taong sinusulatan mo ay hindi kailanman sinasabihan, at walang akseso sa isinulat mo. Ipinaliliwanag ng @doc(concepts.model) ang ideya.

## Ang nakikita ng administrador ng Monica mo

Bawat instance ng Monica, kasama ang monicahq.com, ay may mga administrador na nag-aalaga rito: ang mga account, storage at mga setting nito. Ipinapakita ng mga screen nila kung ano ang isang account, hindi kailanman kung ano ang nasa loob ng mga kaban nito:

- **Nakikita nila:** ang pangalan at email address mo, kailan ginawa ang account at huling na-sign in, paano ka nagsa-sign in at kung naka-on ang two-factor authentication, ilang kaban at contact ang mayroon ka, at gaano karaming storage ang ginagamit mo.
- **Hindi nila kailanman nakikita sa pamamagitan ng mga screen nila:** ang mga contact mo, ang isinulat mo tungkol sa kanila, ang mga paalala mo o ang mga file mo.

Maaari ring magpadala ang isang assistant na nakakonekta sa account mo ng ulat sa mga administrador tungkol sa isang tool na hindi gumana. Hinihiling dito na huwag isama ang mga detalye ng mga kaban mo, ngunit nasa assistant na kung ano ang isusulat nito. Tingnan ang @doc(security.assistants).

Ang ginagawa ng isang administrador sa isang account, gaya ng pag-off dito, ay naitatala sa ilalim ng pangalan nila. Maaari ring burahin ng isang administrador ang isang account at ang lahat ng nasa loob nito, kadalasan dahil hiniling ito ng may-ari sa support. Ang talaan niyon ay nagtatabi ng numero ng account at wala nang iba pa tungkol sa iyo.

## Ang lumalabas sa account mo, at kapag pinili mo lang

- **Ang sharing link** ay nagpapakita ng isang contact, kasama ang pinili mo, sa sinumang may hawak nito. Inililista ng @doc(sharing.what-a-link-shows) nang eksakto kung ano.
- **Ang vCard file** ay may laman na isang contact, kasama ang mga field na minarkahang sensitibo. Tingnan ang @doc(export.vcard).
- **Ang API key o nakakonektang assistant** ay kumikilos bilang ikaw, taglay ang akseso mo. Tingnan ang @doc(integrations.overview).

## Mga field na minarkahang sensitibo

Ang field na minarkahang sensitibo sa isang template ay nakatago sa screen hangga’t hindi mo ito ipinapakita. Hindi ito isinasama sa mga sharing link maliban kung isasama mo, hindi isinasama sa address book ng telepono mo maliban kung pinapayagan ng key, at hindi isinasama sa mga column ng listahan ng mga tao. Hindi ito kandado: maipapakita ito ng sinumang naka-sign in sa account mo.

## Paano iniingatan ang mga sekreto

- **Ang iyong password** ay nakaimbak nang ginulo, kaya hindi ito mababasa pabalik, kahit ng administrador.
- **Ang pag-pair ng two-factor at mga recovery code mo** ay nakaimbak na naka-encrypt.
- **Ang mga link sa pag-sign in, sharing link at API key** ay nakaimbak nang ginulo. Ito ang dahilan kung bakit minsan lang ipinapakita ng Monica ang bawat key at bawat sharing link.

## Ano ang itinatala ng Monica tungkol sa iyo

Itinatago ng iyong @doc(account.logs, "mga log") ang bawat pagkilos sa account mo, kasama ang oras at internet address nito, at isang kopya ng bawat email na ipinadala sa iyo, nang walang mga link nito. Mababasa mo ang mga ito anumang oras. Binubura ang mga ito kasabay ng account mo.

## Sino ang may pananagutan

Sa monicahq.com, kami ang nagpapatakbo ng serbisyo, at naaangkop ang aming [mga tuntunin](https://monicahq.com/terms) at [patakaran sa privacy](https://monicahq.com/privacy). Sa instance na pinapatakbo ng isang tao sa sarili niyang server, siya ang may hawak ng data mo at nagpapasya kung paano ito iniingatan at ibina-back up.
