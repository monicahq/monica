---
id: integrations.overview
title: Ikonekta ang Monica sa ibang tool
description: Pumili sa pagitan ng phone sync, ng API at ng AI assistant para mapayagan ang ibang software na makarating sa mga record mo.
slug: ikonekta-ang-monica-sa-ibang-tool
section: pagbabahagi-pag-export-at-sync
last_updated: 2026-12-18
---

# Ikonekta ang Monica sa ibang tool

May tatlong paraan ang Monica para makarating ang ibang software sa mga na-record mo. Magkakaiba sila sa kung sino ang gumagamit at kung ano ang magagawa nila. Nasa mga gabay na naka-link sa ibaba ang mga detalye; tinutulungan ka ng pahinang ito na pumili.

## Ang telepono at computer mo: CardDAV at CalDAV

Gamitin ito para makita ang mga contact mo sa Monica sa mga contacts at calendar app na gamit mo na.

- Nagsi-sync sa magkabilang direksyon ang **Mga contact**. Lumalabas ang bawat kaban bilang address book. Lumalabas sa Monica ang taong idinagdag mo sa telepono, at umaabot sa telepono mo ang pagbabago sa Monica.
- Read only ang **Mga kalendaryo**. Nag-aalok ang bawat kaban ng kalendaryo ng mga paulit-ulit nitong petsa, gaya ng mga birthday, at ng listahan ng mga paalalang naghihintay ng sagot, para sa mga app na sumusuporta sa mga task list.

I-set up ito gamit ang [CardDAV at CalDAV](/docs/carddav).

## Ang sarili mong mga script: ang API

Gamitin ito kapag nagsusulat ka ng program na bumabasa o nagbabago ng mga record mo, halimbawa para mag-import ng mga tao mula sa ibang sistema. Sumasagot ang API sa JSON, at nagsa-sign in ang script gamit ang API key na ginagawa mo sa mga setting mo. Aabot lang ang key sa mga field na minarkahang sensitibo kung lalagyan mo ng tsek ang **Payagan ang key na ito na basahin ang halaga ng mga field na markado bilang sensitibo** kapag ginawa mo ito, gaya ng ipinapakita ng @doc(security.api-keys).

Basahin ang [sanggunian ng API](/docs/api).

## Isang AI assistant: MCP

Gamitin ito para mapayagan ang assistant gaya ng Claude o ChatGPT na maghanap ng mga tao, magdagdag sa kanila, o hubugin ang mga template mo sa isang usapan. Kumokonekta ang assistant gamit ang API key, o sa pag-sign in sa Monica para sa iyo. Maaari mong idiskonekta ang assistant mula sa mga setting mo anumang oras.

Sa monicahq.com, may opisyal na plugin ng Monica ang Claude at ChatGPT: buksan ang [plugin para sa Claude](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) o ang [plugin para sa ChatGPT](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), ikonekta ito, at mag-sign in sa Monica account mo. Hindi kailangan ng API key. Sa monicahq.com lang nakakaabot ang mga plugin. Sa instance na pinapatakbo ng iba sa sarili nilang server, idagdag ang Monica sa assistant bilang custom connector, ayon sa ipinapakita ng gabay sa MCP.

Sundan ang [gabay sa MCP](/docs/mcp).

## Ang pagkakapareho ng tatlo

- **Kumikilos sila bilang ikaw.** Anumang gawin ng telepono, script o assistant ay ginagawa sa pangalan mo, sa parehong mga patakaran ng mga screen na ginagamit mo.
- **Ang account mo lang ang naaabot nila.** Hindi kailanman aabot sa mga record ng iba ang key o koneksyon.
- **May mga limitasyon sila sa request.** Magkasamang tumatanggap ang API at CardDAV ng 60 request kada minuto bawat tao. Sa monicahq.com, may sarili ring limitasyong 60 request kada minuto ang assistant. Walang itinatakdang limitasyon para sa mga assistant ang instance na pinapatakbo ng iba sa sarili nilang server.

## Alin ang pipiliin

| Gusto mong | Gamitin |
| --- | --- |
| Makita ang mga contact ng Monica sa telepono | CardDAV |
| Makita ang mga birthday sa calendar app | CalDAV |
| Mag-import nang isang beses ng mga tao mula sa ibang sistema | Ang API |
| Magtanong tungkol sa mga contact mo sa simpleng salita | MCP |
| Ibigay ang isang contact sa iba | Wala sa mga ito: @doc(export.vcard, "mag-export ng vCard") o @doc(sharing.create-link, "magbahagi ng link") |
