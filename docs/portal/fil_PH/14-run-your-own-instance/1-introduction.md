---
id: hosting.introduction
title: Patakbuhin ang sarili mong instance
description: Alamin kung saan binubuo ang isang instance ng Monica, ano ang nagbabago kapag ikaw mismo ang nagpapatakbo, at aling pahina ang babasahin para sa bawat gawain.
slug: patakbuhin-ang-sarili-mong-instance
section: patakbuhin-ang-sarili-mong-instance
last_updated: 2026-12-06
---

# Patakbuhin ang sarili mong instance

Open source ang Monica, at puwede kang magpatakbo ng kopya nito sa sarili mong server. Tinatawag na instance ang kopyang iyon. Para sa taong nagpapatakbo nito ang mga pahinang ito.

*Para sa mga operator ng self hosted na instance.*

## Parehong produkto, walang mga limitasyon

Ang instance na pinatatakbo mo ay parehong Monica ng monicahq.com. Walang tampok na itinatabi para sa hosted na bersyon, at nalalapat ang buong gabay na ito sa mga taong gumagamit ng instance mo.

Ang nagbabago ay ang mga limitasyon. Kapag naideklarang self hosted ang isang instance, walang limitasyon ang account dito sa mga kaban, contact o storage, walang inaalok na ibinebenta, at hindi pinapabagal ang mga AI assistant. Nakalista sa @doc(reference.limits) ang bawat numero at sinasabi kung alin ang mababago mo.

:::note
Hindi self hosted ang isang instance hangga’t hindi mo ito sinasabi, sa pamamagitan ng pagtatakda ng `MONICA_SELF_HOSTED` sa `true`. Kung wala ito, ang mga limitasyon ng libreng plano sa monicahq.com ang nalalapat sa bawat account. Tingnan ang @doc(hosting.configuration).
:::

## Dalawang papel

Sa dalawang tao nakatuon ang mga pahinang ito, na madalas ay iisang tao lang.

- **Ang operator** ang nagpapatakbo ng server: nag-i-install ng Monica, nagtatakda ng environment nito, at nagpapanatili ritong tumatakbo at may backup.
- **Ang administrador** ay may account sa instance at may access ng administrador. Nagtatrabaho siya sa admin space, sa loob ng Monica, at hindi kailanman nangangailangan ng shell.

Sinasabi ng bawat pahina sa ilalim ng unang talata kung para kanino sa dalawa ito isinulat.

## Ano ang bumubuo sa isang instance

- **Ang web application.** Ang Monica mismo, nakasulat sa PHP, na sumasagot sa browser, sa API at sa mga telepono na nagsi-synchronise dito.
- **Isang database.** SQLite, MySQL, MariaDB o PostgreSQL. Dito nakalagay ang lahat ng itinatala ng mga tao.
- **Isang queue worker.** Prosesong gumagawa ng trabaho sa background, tulad ng pagpapadala ng email, para walang naghihintay rito sa screen.
- **Isang scheduler.** Prosesong nagsisimula ng trabaho sa takdang oras. Inihahatid nito tuwing limang minuto ang mga notipikasyon na dapat nang ihatid, at naglilinis tuwing gabi.
- **Palabas na email.** Nag-eemail ang Monica ng mga link sa pag-sign in, abiso sa seguridad at paalala. Hangga’t hindi ka nagko-configure ng mail service, isinusulat nito ang bawat email sa log at wala itong ipinapadala.
- **Imbakan ng file.** Ang mga file at larawang inilalagay ng mga tao, sa disk ng server bilang default, o sa bucket na compatible sa S3.
- **Isang search engine.** Opsyonal. Kung wala, ang sarili nitong database ang hinahanapan ng Monica.

## Ang lisensya

Inilathala ang Monica sa ilalim ng GNU Affero General Public License, bersyon 3 o mas bago (`AGPL-3.0-or-later`). Puwede mo itong patakbuhin, pag-aralan at baguhin. Kung hahayaan mong gamitin ng ibang tao ang bersyong binago mo, hinihiling ng lisensya na ialok mo sa kanila ang source ng mga pagbabago mo. Nasa file na `LICENSE.md` ng repository ang buong teksto.

## I-set up ang iyong instance

1. @doc(hosting.configuration). Bawat setting na ibinibigay mo sa Monica sa pamamagitan ng environment nito.
2. @doc(hosting.install). Mag-install ng instance gamit ang Docker Compose o mula sa mga source.

## Pamahalaan ang iyong instance

3. @doc(admin.first-administrator). Walang administrador hangga’t hindi ka nagtatalaga ng isa.
4. @doc(admin.overview). Ano ang magagawa ng administrador, at ano ang hindi niya kailanman magagawa.
5. @doc(admin.configuration). Magpalit ng setting nang hindi hinahawakan ang server.
6. @doc(admin.accounts). Storage, access, pag-deactivate at pagbura.
7. @doc(admin.moderation). Repasuhin ang isinusumite ng mga tao sa marketplace.
8. @doc(admin.flags). Magpasya kung sino ang makakakita ng tampok na binubuo pa lang.
9. @doc(admin.other-areas). Mga hiling ng suporta, ulat ng agent, feedback sa changelog at billing.

:::note
Isinusulat pa lang ang seksyong ito. Hindi pa nito sinasaklaw ang email, imbakan ng file, mga opsyon sa pag-sign in, paghahanap, mga backup, mga upgrade at monitoring.
:::
