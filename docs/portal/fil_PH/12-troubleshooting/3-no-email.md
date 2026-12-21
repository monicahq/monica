---
id: troubleshoot.no-email
title: Hindi ako nakakatanggap ng mga email
description: Tingnan ang spam folder, ang address mo at ang log na Mga email na naipadala para malaman kung bakit hindi dumating ang email ng sign in, password o paalala.
slug: hindi-ako-nakakatanggap-ng-mga-email
section: paglutas-ng-problema
last_updated: 2026-12-20
---

# Hindi ako nakakatanggap ng mga email

Hindi dumating ang email na inaasahan mo mula sa Monica: sign in link, password link, kumpirmasyon, o paalala.

## Tingnan sa panig mo

1. **Maghintay ng isang minuto.** Maaaring matagalan nang kaunti ang mga email.
2. **Tingnan ang spam folder mo**, at sa anumang ibang folder na pinaglalagyan ng mail program mo ng mga mensahe.
3. **Tingnan ang address.** Buksan ang mga setting mo at piliin ang **Profile**. Ang address na nakalagay doon lang ang sinusulatan ng Monica.
4. **Humingi ulit.** Pinapalitan ng bagong link ang luma, kaya buksan ang pinakabagong email.

## Tingnan kung ipinadala ng Monica

Kung makakapag-sign in ka, buksan ang mga setting mo, piliin ang **Mga log**, at tingnan ang **Mga email na naipadala**. Ipinapaliwanag ito ng @doc(account.logs).

- **Nakalista ang email bilang Naipadala.** Tinanggap ito ng mail provider mo. Tingnan muli ang spam, o tanungin ang mail provider mo.
- **Nakalista ito bilang Bumalik.** Hindi ito naihatid. Tingnan ang address sa profile mo.
- **Nakalista ito bilang Nasa daan.** Ipinadala ito ng Monica. May mga instance na hindi na nalalaman ang sumunod na nangyari, kaya maaaring manatili ito nang ganito kahit sa email na dumating.
- **Hindi ito nakalista.** Hindi ito kailanman naipadala. Ang susunod na seksyon ay para sa nagpapatakbo ng Monica mo.

## Para sa nagpapatakbo ng instance

Kapag walang email na lumalabas, suriin ang mga ito, ayon sa pagkakasunod-sunod:

1. **May tumatakbong queue worker, at pinaglilingkuran nito ang mga queue na `high` at `low`.** Bawat email na ipinapadala ng Monica ay naghihintay sa queue na `high`, maliban sa test message ng notification channel, na agad lumalabas, at sa pang-araw-araw na buod at sa email ng Manatiling magkausap, na lumalabas mula sa queue na `low`. Kung walang worker na nagpoproseso ng mga queue na iyon, walang maipapadala.
2. **May naka-configure na mail service.** Tingnan ang mga mail setting ng instance, sa environment o sa screen ng configuration ng administrator.
3. **Hindi sumusulat sa log ang mailer.** Sa mailer na `log`, isinusulat ang mga email sa application log sa halip na ipadala. Kapaki-pakinabang iyon sa development machine, at hindi kailanman ang gusto mo sa aktwal na paggamit.

Kailangan din ng email ng paalala na tumakbo ang scheduler kada minuto, gaya ng ipinapaliwanag ng @doc(troubleshoot.reminder-not-received).

Sa monicahq.com, makipag-ugnayan sa amin kung patuloy na hindi dumarating ang email na inaasahan mo.
