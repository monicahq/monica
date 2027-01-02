---
id: export.vcard
title: I-export ang contact bilang vCard
description: I-download ang isang contact bilang .vcf file na maaaring i-import ng anumang address book, para maibigay ito nang isang beses.
slug: i-export-ang-contact-bilang-vcard
section: pagbabahagi-pag-export-at-sync
last_updated: 2026-12-20
---

# I-export ang contact bilang vCard

Ang vCard ay maliit na file, nagtatapos sa `.vcf`, na mababasa ng anumang address book: ang contacts app ng telepono, isang email program, o isa pang kopya ng Monica. Mag-export ng isa kapag gusto mong ibigay nang isang beses ang isang contact, o magtago ng kopya ng isang tao bago mo siya burahin.

## Mag-export ng contact

::::steps
:::step title="Buksan ang contact"
Buksan ang pahina ng taong gusto mong i-export, gaya ni Joey Tribbiani.
:::

:::step title="I-export"
Buksan ang menu sa tabi ng **I-edit ang contact** at piliin ang **I-export bilang vCard**. Magda-download ang browser mo ng file na ipinangalan sa contact, gaya ng `joey-tribbiani.vcf`.

::screenshot{label="Ang itaas ng pahina ni Joey Tribbiani, na may buton na I-edit ang contact at ang buton ng menu sa tabi nito" src="1-contacts.show.webp"}
:::

:::step title="Buksan ito sa iba"
Buksan ang file sa device o program na tatanggap ng contact. Karamihan sa mga address book ay agad itong ina-import.
:::
::::

## Ang laman ng file

Ang laman ng file ay ang naiintindihan ng address book: ang pangalan, ang palayaw, ang birthday at ang iba pang taunang petsa, ang mga email address, ang mga numero ng telepono, ang mga postal address, ang website, ang mga kategorya at ang larawan. Nananatili sa Monica ang lahat ng iba pang isinulat mo roon, gaya ng mga tala, relasyon at aktibidad.

:::warning
Kasama sa file ang mga field na minarkahan mong sensitibo. Mababasa ang mga ito ng sinumang makatanggap nito. Para magbahagi lang ng ilang detalye, gamitin na lang ang @doc(sharing.create-link, "sharing link").
:::

## Higit sa isang contact

- **Isang grupo.** Sa pahina ng grupo, buksan ang menu sa tabi ng **Magdagdag ng tao** at piliin ang **I-export bilang vCard**. Ang laman ng file ay ang sariling card ng grupo, kasunod ang card ng bawat tao rito.
- **Isang buong kaban o ang buong account mo.** Ang **I-export** sa mga setting mo, o ang **I-export ang kabang ito** sa mga setting ng kaban, ay naghahanda ng Monica export, isang `.json` file at hindi vCard, na maida-download mo sa loob ng pitong araw.

Para magpasok ng file ng mga contact, sundan ang @doc(import.vcard). Para magpasok ng mga contact mula sa telepono, o panatilihing magkasabay ang telepono at kaban sa lahat ng oras, i-set up ang [CardDAV at CalDAV](/docs/carddav). Gumagana ito sa magkabilang direksyon.

## Mga susunod na hakbang

- @doc(integrations.overview, "Ikonekta ang Monica sa ibang tool") para sa tuloy-tuloy na sync.
