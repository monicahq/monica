---
id: export.markdown
title: I-export ang contact bilang Markdown
description: I-download o kopyahin ang lahat ng na-record mo tungkol sa isang contact bilang text document, para itago ito o ibigay sa AI assistant.
slug: i-export-ang-contact-bilang-markdown
section: pagbabahagi-pag-export-at-sync
last_updated: 2026-11-20
---

# I-export ang contact bilang Markdown

Ang Markdown ay payak na text na may ilang marka para sa mga heading at listahan, kaya madali itong basahin nang ganoon lang at naiintindihan ito ng anumang AI assistant. I-export ang contact sa ganitong paraan kapag gusto mong magtanong sa assistant tungkol sa isang tao, gaya ng ireregalo kay Jim sa birthday niya, o para magtago ng nababasang kopya ng lahat ng isinulat mo tungkol sa kanya.

## I-download o kopyahin ang contact

::::steps
:::step title="Buksan ang contact"
Buksan ang pahina ng taong gusto mong i-export, gaya ni Pam Beesly.
:::

:::step title="I-download ang file"
Buksan ang menu sa tabi ng **I-edit ang contact** at piliin ang **I-export bilang Markdown**. Magda-download ang browser mo ng file na ipinangalan sa contact, gaya ng `pam-beesly.md`.

::screenshot{label="Ang itaas ng pahina ni Phoebe Buffay, na may buton na I-edit ang contact at ang buton ng menu sa tabi nito" src="1-contacts.show.webp"}
:::

:::step title="O kopyahin ang text"
Piliin na lang ang **Kopyahin bilang Markdown**. Mailalagay sa clipboard mo ang parehong text, handang i-paste sa usapan kasama ang assistant. Sasabihin ng pahina na **Nakopya** kapag nandoon na ito.
:::
::::

## Ang laman ng document

Ang laman ng document ay ang lahat ng ipinapakita ng pahina ng contact, sa parehong pagkakasunod-sunod:

- ang pangalan, ang palayaw at ang iba pang paraan ng pagsulat ng pangalan;
- bawat field na may laman, sa ilalim ng pahina at seksyong kinabibilangan nito;
- ang mga relasyon, ayon sa kategorya;
- ang mga aktibidad, pinakabago muna, kasama kung sino pa ang naroon;
- ang mga grupo, ang mga aktibong paalala at ang mga pautang.

Hindi isinasama ang bahaging walang laman. Nakasulat sa wika mo ang mga heading, at nananatili nang eksakto ang isinulat mo. Ginagawa ang document kapag hiniling mo at hindi ito kailanman iniimbak.

:::warning
Kasama sa document ang mga field na minarkahan mong sensitibo. Mababasa ang mga ito ng sinuman o anumang pagbibigyan mo nito, kasama ang kumpanya sa likod ng assistant. Alisin ang ayaw mong ibahagi bago mo ito i-paste.
:::

## Mula sa program o assistant

Available ang parehong document sa pamamagitan ng API at ng MCP server, kaya mababasa ng ikinonekta mong assistant ang buong contact sa isang hakbang. Sa API at MCP, kasama lang ang mga sensitibong halaga kapag dala ng key ang scope ng mga sensitibong field. Tingnan ang [sanggunian ng API](/docs/api) at ang [MCP server](/docs/mcp).

Bawat export, i-download man, kopyahin o kunin, ay nakasulat sa journal ng account mo.

## Mga susunod na hakbang

- @doc(export.vcard, "I-export ang contact bilang vCard") para ilagay ito sa address book.
- @doc(integrations.overview, "Ikonekta ang Monica sa ibang tool") para mabasa ng assistant ang mga kaban mo nang direkta.
