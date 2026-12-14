---
id: hosting.monitoring
title: Subaybayan ang instance mo gamit ang Sentry
description: Ikonekta ang sarili mong Monica sa Sentry para makita ang mga error nito, bilangin ang ginagawa nito at hanapin kung saan nauubos ang oras ng mabagal na pahina.
slug: subaybayan-ang-instance-mo-gamit-ang-sentry
section: sanggunian
last_updated: 2026-12-04
---

# Subaybayan ang instance mo gamit ang Sentry

Para ang pahinang ito sa nagpapatakbo ng sarili niyang Monica. Kung ginagamit mo ang Monica sa monicahq.com, wala kang kailangang i-set up dito.

Ang [Sentry](https://sentry.io) ay isang serbisyo ng pagsubaybay. Kapag alam na ng Monica mo ang address ng isang proyekto sa Sentry, tatlong uri ng impormasyon ang ipinapadala nito roon:

- **Mga error**, bawat isa ay kasama ang naging sanhi nito, para malaman mo ang problema bago ka sabihan ng mga gumagamit ng instance mo.
- **Mga sukat**, mga bilang ng ginagawa ng instance: ilang tao ang nag-sign in ngayong linggo, ilang email ang lumabas, gaano kadalas tumawag ng tool ang isang assistant.
- **Mga profile**, na nagpapakita kung saan nauubos ang oras ng mabagal na pahina o mabagal na background job, bawat function.

Wala sa mga ito ang kailangan para patakbuhin ang Monica. Gamitin ito kapag gusto mong malaman na maayos ang takbo ng instance mo nang hindi binabasa ang mga log nito, o kapag may mabagal at gusto mong malaman kung bakit.

## Ikonekta ang instance mo

Gumawa ng proyekto sa Sentry, ng uring Laravel, at kopyahin ang address na ibinibigay ng Sentry rito (nagsisimula ito sa `https://` at nagtatapos sa numero). Pagkatapos ay itakda ito sa configuration ng instance mo:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

Mula noon, aabot sa Sentry ang mga error at sukat. Iwanang walang laman ang address at walang aalis sa instance mo.

## Ang mga setting

| Setting | Ano ang ginagawa nito | Default |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | Ang address ng proyekto mo sa Sentry. Walang ipinapadala habang walang laman ito. | Walang laman |
| `SENTRY_ENABLE_METRICS` | Nagpapadala ng mga sukat sa ibaba. Itakda ito sa `false` para panatilihin ang mga error at itigil ang mga bilang. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | Ang bahagi ng mga kahilingan at job na sinusundan ng Sentry mula simula hanggang dulo, mula `0` hanggang `1`. | Naka-off |
| `SENTRY_PROFILES_SAMPLE_RATE` | Ang bahagi ng mga sinusundang kahilingan at job na pino-profile rin, mula `0` hanggang `1`. | Naka-off |

Ang `0.1` ay isa sa bawat sampu. Ang `1` ay lahat ng mga ito, na tama habang sinusubukan mo ito at magastos sa abalang instance.

## Ano ang sinusukat

Ang bawat sukat ay isang bilang. Ipinapakita ng Sentry kung ilang beses itong nangyari sa panahong pipiliin mo, at hinahayaan kang hatiin ang bilang ayon sa mga attribute nito.

| Sukat | Binibilang kapag | Mga attribute |
| --- | --- | --- |
| `account.created` | May gumawa ng account | `method`: `password`, `passkey` o `provider` |
| `account.deleted` | May binurang account | `requested_by`: `owner` o `administrator` |
| `sign_in` | May nag-sign in, o tinanggihan | `method`: `password`, `email_link`, `passkey` o `provider`. `outcome`: `accepted` o `refused` |
| `email.sent` | May lumabas na email | `type`: ang uri ng email, gaya ng `login_failed` o `new_login`, o `other` para sa email na hindi itinatago ng Monica sa journal ng account |
| `mcp.tool_called` | May assistant na nakakonekta sa MCP na tumawag ng tool | `tool`: ang pangalan ng tool, o `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` o `error` |
| `data.transferred` | Natapos ang export ng account, import ng account o export ng vCard | `kind`: `account_export`, `account_import` o `vcard_export`. `outcome`: `succeeded`, `failed` o `refused` |

May ilang detalyeng nagpapadali sa pagbasa ng mga bilang:

- Ang pag-sign in na may two-factor authentication ay binibilang nang isang beses, kapag natapos ang ikalawang hakbang.
- Ang app o assistant na gumagamit ng key o koneksyon nito ay hindi pag-sign in, kaya hindi ito binibilang.
- Ang pag-export ng grupo bilang mga vCard ay binibilang nang isa para sa bawat card sa file.
- Ang bagay na na-undo bago matapos, dahil sa error, ay hindi binibilang bilang natapos.

Hindi sinusukat dito ang mga kahilingan, database query at job: aabot na sa Sentry ang tagal ng mga ito kapag nagtakda ka ng bahagi ng tracing.

## Hanapin kung saan nauubos ang oras ng mabagal na pahina

Dalawang bagay ang kailangan ng profiling.

Una, dapat naka-on ang tracing, dahil nagpo-profile lang ang Monica ng kahilingan o job na sinusundan na ng Sentry. Itakda ang dalawang bahagi:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Sa mga halagang ito, sinusundan ng Sentry ang isa sa bawat sampung kahilingan, at pino-profile ang bawat sinusundan nito. Ang bahagi ng profiling na walang bahagi ng tracing ay walang pino-profile.

Ikalawa, kailangan ng PHP ang extension na Excimer, na nagtatala ng ginagawa ng code habang tumatakbo. Kasama na ito sa Docker image ng Monica. Kung ini-install mo ang Monica sa sarili mong server, i-install ito gamit ang `pecl install excimer` at i-enable ito, pagkatapos ay i-restart ang PHP. Kung wala ito, gumagana pa rin ang bawat pahina, at wala lang natatanggap na profile ang Sentry.

Sa Sentry, buksan ang mabagal na kahilingan sa ilalim ng **Traces**. Nakakabit dito ang profile nito, at ipinapakita kung aling mga function ang gumugol ng oras.

:::note
Ang health check sa `/up` ay hindi kailanman sinusundan o pino-profile, kaya hindi pupunuin ng serbisyong sumusuri rito kada minuto ang proyekto mo sa Sentry.
:::

## Ang lumalabas sa instance mo

Hindi kailanman nagpapadala ang Monica ng nilalaman ng address book sa Sentry. Ang sukat ay may dalang mga halagang nakalista lang sa itaas, na pawang pinili mula sa nakapirming listahan: hindi kailanman account, tao, kaban, email address, o anumang isinulat ng sinuman. Pinananatili ring naka-off ng Monica ang pangongolekta ng personal na impormasyon ng Sentry, gaya ng mga address ng mga gumagawa ng kahilingan.

Kasama sa ulat ng error ang lugar sa code kung saan ito nangyari, at kasama sa profile ang mga pangalan ng mga function na tumakbo.

## Mga susunod na hakbang

- Suriin ang mga numerong ginagamit ng Monica sa @doc(reference.limits).
- Tingnan kung aling mga email ang ipinapadala ng instance mo sa @doc(reference.emails).
