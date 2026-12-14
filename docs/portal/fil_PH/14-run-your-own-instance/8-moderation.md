---
id: admin.moderation
title: I-moderate ang mga isinumite sa marketplace
description: Basahin ang ipinadala ng isang tao sa marketplace, papasukin ito sa katalogo o tanggihan nang may dahilan, at alamin kung ano ang sinasabi sa may-akda.
slug: i-moderate-ang-mga-isinumite-sa-marketplace
section: patakbuhin-ang-sarili-mong-instance
last_updated: 2026-12-05
---

# I-moderate ang mga isinumite sa marketplace

Walang umaabot sa marketplace ng instance mo bago ito mabasa ng administrator. Ipinapakita ng pahinang ito kung saan naghihintay ang mga isinumite, paano tanggapin o tanggihan ang isa, at ano ang natatanggap ng may-akda.

*Para sa mga administrator ng instance.*

Ang @doc(marketplace.overview, "marketplace") ay ang pampublikong katalogo ng mga template at seksyon na ginawa ng mga tao at inaalok sa lahat ng iba pa sa instance.

## Walang laman ang pila sa ngayon

Wala pang maisusumite ang mga tao. Sinasabi ng screen kung saan nagbabahagi ang isang tao ng template na **Hindi pa bukas ang pagsulat ng listing**, at walang setting ng instance na magbubukas nito nang mas maaga. Hangga’t hindi pa nabubuo ang pag-publish, ipinapakita ng **Pagsusuri ng marketplace** ang **Walang naghihintay**, at inilalarawan ng lahat ng nasa ibaba ang gagawin mo kapag dumating na ang mga isinumite.

Ang katalogo mismo ay pinipigilan ng flag na `marketplace`. Ipinapaliwanag ng @doc(admin.flags) kung paano i-on ang isang flag.

## Saan naghihintay ang mga isinumite

Sa espasyo ng admin, piliin ang **Pagsusuri ng marketplace**, sa ilalim ng **Aasikasuhin**. Sinasabi rin ng **Pangkalahatang tanaw** kung ilang isinumite ang naghihintay, may link na pinangalanang **Buksan ang moderasyon**.

Laman ng listahan ang bawat bersyong naghihintay ng pasya, pinakamatanda ang una. Nagpapadala ang bawat may-akda ng bersyon ng isang listing, kaya bumabalik dito ang listing na nasa katalogo na tuwing magpapadala ang may-akda nito ng bagong bersyon. Sinasabi ng isang linya ang pangalan ng listing, ang may-akda nito, ang kategorya nito, ang numero ng bersyon, ang araw na ipinadala ito at gaano na ito katagal naghihintay.

## Basahin ang isinumite

::::steps
:::step title="Buksan ang isinumite"
Piliin ang **Basahin ito** sa linya nito. Inuulit sa itaas ng screen ang may-akda, ang kategorya, ang bersyon at ang araw na isinumite ito.
:::

:::step title="Basahin ang sinasabi ng may-akda"
Naglalaman ang **Ang sinasabi ng may-akda** ng **Buod** at ng **Paglalarawan** na babasahin ng mga tao sa katalogo. Kapag nagpaliwanag ang may-akda ng isang update, ipinapakita ito ng **Ang nagbago sa bersyong ito**.
:::

:::step title="Basahin ang ii-install ng mga tao"
Ipinapakita ng **Ang ii-install ng mga tao** ang istrukturang kokopyahin ng bersyong ito sa isang account, eksakto gaya ng pagkakasumite nito. Ipinapakita ito bilang structured text (JSON), hindi bilang preview ng template. Tiyaking tumutugma ito sa paglalarawan at walang field na may laman na hindi dapat maging pampubliko.
:::

:::step title="Magpasya"
Naglalaman ang **Ang pasya mo** ng dalawang pagpipiliang inilalarawan sa ibaba.
:::
::::

:::warning
Pinal ang pasya. Kapag tinanggap o tinanggihan ang isang bersyon, sinasabi na lang ng screen kung sino ang nagpasya, at walang paraan ang espasyo ng admin para baligtarin ito.
:::

## Papasukin ito sa katalogo

Piliin ang **Papasukin ito sa katalogo**. Kinukumpirma ito ng Monica gamit ang **Nasa katalogo na ito.**

- Mula sa sandaling iyon, ito na ang bersyong ii-install ng mga tao mula sa katalogo.
- Walang inililipat na may hawak ng naunang bersyon. Nananatiling eksakto sa dati ang kopyang na-install na ng isang tao.
- Tumatanggap ang may-akda ng email na may pamagat na pangalan ng listing na sinusundan ng **Nasa marketplace na**. Pinangangalanan nito ang bersyong naaprubahan at may button na **Tingnan ito sa marketplace**.

## Tanggihan ito

Isulat ang dahilan sa **Bakit ito tinatanggihan**, saka piliin ang **Tanggihan ang bersyong ito**. Kailangan ang dahilan, at binabasa ito ng may-akda nang eksakto kung paano mo ito isinulat, kaya isulat kung ano ang kailangan nilang ayusin.

Halimbawa, nagsumite si Ross Geller ng bersyon 2 ng template na may pangalang Mga kasamahan sa museo, at may isang field na humihingi ng personal na address na hindi binabanggit ng paglalarawan. Maaari mong isulat: “Hindi binabanggit sa paglalarawan ang field na Personal na address. Alisin ito o ipaliwanag kung para saan ito, saka magpadala ng bagong bersyon.”

- Nananatili sa labas ng katalogo ang bersyon.
- Kapag nasa katalogo na ang naunang bersyon ng parehong listing, mananatili roon ang naunang bersyon at patuloy itong ii-install ng mga tao.
- Tumatanggap ang may-akda ng email na nagsasabing hindi tinanggap ang bersyon at ipinapakita ang dahilan mo. Sinasabi rin nito na walang nagalaw sa ginawa nila at walang naalis sa account nila.

Sinasagot ng may-akda ang pagtanggi sa pamamagitan ng pagsusumite ng bagong bersyon, na babalik sa pilang ito.

## Ano ang itinatago

Parehong isinusulat ang dalawang pasya sa **Log ng administrator**, kasama ang pangalan mo, ang numero ng bersyon at ang pangalan ng listing. Itinatago rin ng listing ang pangalan ng administrator na nagpasya, na siyang nakikita ng ibang administrator kapag binuksan nila ang bersyong napagpasyahan na.

## Mga susunod na hakbang

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
