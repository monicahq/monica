---
id: reference.limits
title: Mga limitasyon at default
description: Tingnan ang bawat numerong ginagamit ng Monica, gaya ng haba ng password, tagal ng mga link at storage, at kung sino ang makakapagbago ng bawat isa.
slug: mga-limitasyon-at-default
section: sanggunian
last_updated: 2026-12-20
---

# Mga limitasyon at default

Bawat numerong ginagamit ng Monica. Sinasabi ng **Sino ang makakapagbago nito** kung pareho ito sa lahat ng lugar, o itinakda ng nagpapatakbo ng Monica mo, sa screen ng configuration ng administrador man o sa configuration ng instance. Kapag may screen o email na nagsasaad ng numero, ang numerong iyon ang naaangkop sa iyo.

## Pag-sign in

| Ano | Default | Sino ang makakapagbago nito |
| --- | --- | --- |
| Password | Hindi bababa sa 12 character, na may malalaking at maliliit na titik, isang numero at isang simbolo, at hindi kilala mula sa isang data leak. Hindi bababa sa 8 character sa instance na hindi tumatakbo sa production | Nakapirmi |
| Tandaan ako | 400 araw | Administrador |
| Link sa pag-sign in | Isang beses lang gumagana, sa loob ng 5 minuto | Administrador, na maaari ring magpatay ng mga link |
| Link para pumili ng bagong password | Gumagana sa loob ng 60 minuto, isang bagong link bawat minuto | Nakapirmi |
| Link para kumpirmahin ang email address mo | Gumagana sa loob ng 60 minuto | Nakapirmi |
| Maling password bago ang paghinto | 5 para sa iisang address mula sa iisang lugar | Nakapirmi |
| Mga kahilingan para sa link, bagong password, kumpirmasyon o two-factor code | 6 bawat minuto | Nakapirmi |
| Mga recovery code | 8 code na may tig-10 character, bawat isa ay minsan lang | Nakapirmi |
| Pagkumpirma na ikaw ito, bago ang sensitibong pagbabago | Tumatagal ng 3 oras | Configuration ng instance |

## Ang libreng plano sa monicahq.com

| Ano | Default | Sino ang makakapagbago nito |
| --- | --- | --- |
| Mga kaban | 1 | Administrador |
| Mga contact, sa lahat ng kaban | 30, hindi kasama ang mga di-kumpletong contact at ang contact na kumakatawan sa iyo | Administrador |
| Storage | 100 MB | Administrador |
| Storage na may buong access | 10 GB | Administrador |

Walang alinman sa mga limitasyong ito ang instance na pinapatakbo ng isang tao sa sarili niyang server.

## Mga file at larawan

| Ano | Default | Sino ang makakapagbago nito |
| --- | --- | --- |
| Isang file | Hanggang 10 MB | Administrador |
| Larawan ng isang tao, o ng sarili mo | JPEG, PNG o WebP, hanggang 5 MB | Nakapirmi |
| Larawang idinagdag sa field na imahe | Pinananatili gaya ng na-upload. Maaari itong ipaliit sa itinakdang laki at i-save bilang WebP | Configuration ng instance |
| File na inihiwalay sa record nito | Itinatago sa loob ng 30 araw bago alisin | Administrador |

## Mga paalala at abiso

| Ano | Default | Sino ang makakapagbago nito |
| --- | --- | --- |
| Mga petsang pinaplano nang maaga | 90 araw | Administrador |
| Pagsusuri kung ano ang kailangan nang ipadala | Kada 5 minuto | Nakapirmi |
| Mga pagtatangkang maghatid ng abiso | 3 | Administrador |
| Mga pagkabigo bago i-off ang isang channel | 5 magkakasunod | Administrador |
| Code para patunayan ang numero ng telepono | 6 digit, tumatagal ng 10 minuto, 5 pagsubok, 3 pagpapadala | Configuration ng instance |
| Mga abisong itinatago sa app | 12 buwan | Administrador |
| Agwat ng paulit-ulit na paalala | Hanggang 99 linggo, buwan o taon | Nakapirmi |

## Pagbabahagi

| Ano | Default | Sino ang makakapagbago nito |
| --- | --- | --- |
| Kapag huminto sa paggana ang sharing link | Sa loob ng 7 araw, sa loob ng 30 araw, sa loob ng 3 buwan, o hindi kailanman | Nakapirmi |
| Mga pagbisita sa sharing link | Itinatago nang tuluyan | Configuration ng instance |

## Mga script, telepono at assistant

| Ano | Default | Sino ang makakapagbago nito |
| --- | --- | --- |
| Mga kahilingan sa API at phone sync | 60 bawat minuto bawat tao, pinagsasaluhan | Nakapirmi |
| Mga kahilingan ng AI assistant | 60 bawat minuto para sa bawat API key o nakakonektang assistant sa monicahq.com, wala sa instance na pinapatakbo ng iba | Configuration ng instance |
| Mga item bawat pahina sa API | 25, at hindi hihigit sa 100 | Administrador |
| Mga API key | Hindi kailanman nag-e-expire | Nakapirmi |

## Mga wika

Available ang Monica sa 33 wika. Tingnan ang @doc(account.preferences).
