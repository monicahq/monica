---
id: security.two-factor
title: I-on ang two-factor authentication
description: Magdagdag ng anim na digit na code mula sa authenticator app sa pag-sign in mo, para hindi mabuksan ang account mo ng ninakaw na password lang.
slug: i-on-ang-two-factor-authentication
section: ang-iyong-account-at-seguridad
last_updated: 2026-12-20
---

# I-on ang two-factor authentication

Ang password ay maaaring mahulaan, magamit muli o manakaw. Kapag naka-on ang two-factor authentication, humihingi rin ang Monica ng anim na digit na code mula sa app sa telepono mo, isang code na nagbabago kada tatlumpung segundo at hindi makukuha mula sa malayo. Hindi pa rin makakapag-sign in ang sinumang nakaalam ng password mo kung wala ang telepono mo.

Kailangan mo ng authenticator app sa telepono mo, at gagana ang anumang app. Ginagawa ng security key ang parehong trabaho nang walang code, gaya ng ipinaliliwanag sa ibaba.

## I-on ito

::::steps
:::step title="Buksan ang mga setting ng seguridad mo"
Buksan ang mga setting mo at piliin ang **Seguridad at akseso**. Sa ilalim ng **Pag-sign in**, buksan ang **Two-factor authentication**, at sa tabi ng **Authenticator app** piliin ang **Buksan ito**. Hihilingin muna ng Monica na kumpirmahin mong ikaw ito.

::screenshot{label="Ang seksyong Two-factor authentication ng mga setting ng seguridad, na may hilera ng Authenticator app at ang button nitong Buksan ito" src="1-settings.security.index.webp"}
:::

:::step title="I-pair ang app mo"
Sa authenticator app mo, magdagdag ng account at ituro ang kamera sa parisukat na ipinapakita ng Monica. Kung walang kamera, i-type ang key na nakasaad sa ilalim ng **Walang kamera? Itipa na lamang ito sa app.**
:::

:::step title="Patunayang gumana ito"
I-type ang anim na digit na ipinapakita ng app mo sa **Anim na digit na code**, pagkatapos ay piliin ang **Buksan ito**.
:::

:::step title="Itabi ang mga recovery code mo"
Nagpapakita ang Monica ng walong recovery code. Itabi ang mga ito ngayon: minsan lang itong ipinapakita. Ipinaliliwanag ang mga ito ng @doc(security.recovery-codes).
:::
::::

Walang magbabago sa account mo hangga’t hindi tinatanggap ang code, kaya hindi mo made-lock ang sarili mo habang ini-set up ito. Kung sinasabi ng Monica na **Mali ang code na iyon.**, tiyaking ipinapakita ng app ang kasalukuyang code, at subukan muli.

## Pag-sign in kapag naka-on ito

Pagkatapos ng password mo, ng link sa pag-sign in o ng panlabas na serbisyo, ipinapakita ng Monica ang **Isa pang hakbang**. I-type ang code na ipinapakita ng app mo sa **Anim na digit na code**, at piliin ang **Patunayan**.

Hindi humihingi ng code ang Monica pagkatapos ng passkey, dahil pinatutunayan na ng passkey na hawak mo ang device at kaya mo itong i-unlock.

Kung nawala mo ang telepono mo, i-type ang isa sa mga recovery code mo sa parehong field. Minsan lang gumagana ang bawat isa.

## Gumamit ng security key sa halip na code

Ang security key ay isang bagay na hinahawakan mo sa halip na code na tina-type: isang maliit na USB o NFC key, o ang fingerprint reader o lock ng screen ng computer o telepono mo. Ito ay pangalawang hakbang pagkatapos ng password mo, tulad lang ng app, at maaari mong gamitin ang isa, ang isa pa, o pareho.

Sa **Seguridad at akseso**, buksan ang **Two-factor authentication**, at sa tabi ng **Mga security key** piliin ang **Magdagdag ng security key**, pagkatapos ay sundin ang hinihingi ng browser mo. Ang unang key na idadagdag mo ay mag-o-on ng two-factor authentication at magbibigay sa iyo ng mga recovery code, gaya ng ginagawa ng app.

Kapag nag-sign in ka, iniaalok ng **Isa pang hakbang** ang **Gumamit ng security key o passkey**. Hawakan ang key mo, o i-unlock ang device mo, kapag hiniling ng browser mo.

Kung aalisin mo ang huli mong key at walang naka-pair na app, mag-o-off ang two-factor authentication at hihinto sa paggana ang mga recovery code mo.

Nagdaragdag lang ng hakbang ang security key pagkatapos ng password mo. Pinapalitan ng passkey ang password at sine-sign in ka nang mag-isa: ipinaliliwanag ito ng @doc(security.passkeys).

## I-off ito

Sa **Seguridad at akseso**, buksan ang **Two-factor authentication**, piliin ang **Patayin ito**, pagkatapos ay kumpirmahin.

:::warning
Kapag pinatay ito, makakalimutan ang pag-pair sa app mo at ang mga recovery code mo. Ang password mo na lang ang magsa-sign in sa iyo muli, maliban kung nagdagdag ka ng security key: patuloy itong hihingi ng key na iyon, at patuloy na gagana ang mga recovery code mo. Para i-on itong muli, ipa-pair mo ulit ang app mo mula sa simula.
:::

Walang ipinapadalang email ang Monica kapag in-on o in-off mo ang two-factor authentication.
