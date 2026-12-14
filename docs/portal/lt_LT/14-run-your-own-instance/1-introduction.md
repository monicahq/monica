---
id: hosting.introduction
title: Paleiskite savo egzempliorių
description: Sužinokite, iš ko sudarytas Monica egzempliorius, kas pasikeičia paleidus savo ir kurį puslapį skaityti kiekvienam darbui.
slug: paleiskite-savo-egzemplioriu
section: paleiskite-savo-egzemplioriu
last_updated: 2026-12-06
---

# Paleiskite savo egzempliorių

Monica yra atvirojo kodo, ir jos kopiją galite paleisti savo serveryje. Ta kopija vadinama egzemplioriumi. Šie puslapiai skirti tam, kas jį valdo.

*Savarankiškai talpinamo egzemplioriaus operatoriams.*

## Tas pats produktas be apribojimų

Jūsų paleistas egzempliorius yra ta pati Monica kaip monicahq.com. Jokia funkcija nepalikta tik talpinamai versijai, ir visas šis vadovas taikomas jūsų egzemplioriumi besinaudojantiems žmonėms.

Keičiasi apribojimai. Kai egzempliorius paskelbiamas savarankiškai talpinamu, jo paskyra neturi apribojimų seifams, kontaktams ar saugyklai, niekas nėra siūloma pirkti, o DI asistentai nėra lėtinami. @doc(reference.limits) išvardija kiekvieną skaičių ir nurodo, kuriuos galite keisti.

:::note
Egzempliorius nėra savarankiškai talpinamas, kol to nenurodote, nustatydami `MONICA_SELF_HOSTED` į `true`. Kitaip kiekvienai paskyrai galioja nemokamo plano apribojimai monicahq.com. Žr. @doc(hosting.configuration).
:::

## Du vaidmenys

Šie puslapiai kreipiasi į du žmones, kurie dažnai yra tas pats žmogus.

- **Operatorius** valdo serverį: įdiegia Monica, nustato jos aplinką, užtikrina, kad ji veiktų ir būtų sukurtos atsarginės kopijos.
- **Administratorius** turi paskyrą egzemplioriuje ir administratoriaus prieigą. Jis dirba administravimo erdvėje, pačioje Monica, ir jam niekada nereikia komandinės eilutės.

Kiekvienas puslapis po pirmos pastraipos nurodo, kuriam iš jų parašytas.

## Iš ko sudarytas egzempliorius

- **Žiniatinklio programa.** Pati Monica, parašyta PHP, atsakanti naršyklei, API ir su ja besinchronizuojantiems telefonams.
- **Duomenų bazė.** SQLite, MySQL, MariaDB arba PostgreSQL. Joje yra viskas, ką žmonės įrašo.
- **Eilės vykdytojas.** Procesas, atliekantis darbą fone, pavyzdžiui, siunčiantis laišką, kad niekam nereikėtų jo laukti ekrane.
- **Planuoklis.** Procesas, paleidžiantis darbus nustatytu laiku. Jis kas penkias minutes pristato pranešimus, kuriems atėjo laikas, ir kiekvieną naktį sutvarko, kas susikaupė.
- **Išeinantis paštas.** Monica siunčia prisijungimo nuorodas, saugumo pranešimus ir priminimus. Kol nesukonfigūruojate pašto paslaugos, ji kiekvieną laišką įrašo į žurnalą ir nieko nesiunčia.
- **Failų saugykla.** Failai ir nuotraukos, kuriuos žmonės prideda, pagal numatytuosius nustatymus serverio diske arba S3 suderinamame kibire.
- **Paieškos variklis.** Neprivalomas. Be jo Monica ieško savo duomenų bazėje.

## Licencija

Monica skelbiama pagal GNU Affero General Public License, 3 versiją ar naujesnę (`AGPL-3.0-or-later`). Galite ją paleisti, tyrinėti ir keisti. Jei leidžiate kitiems naudotis jūsų pakeista versija, licencija reikalauja pasiūlyti jiems jūsų pakeitimų šaltinio kodą. Visas tekstas yra saugyklos faile `LICENSE.md`.

## Nustatykite savo egzempliorių

1. @doc(hosting.configuration). Kiekvienas nustatymas, kurį Monica pateikiate per aplinką.
2. @doc(hosting.install). Įdiekite egzempliorių naudodami Docker Compose arba iš šaltinio kodo.

## Administruokite savo egzempliorių

3. @doc(admin.first-administrator). Niekas nėra administratorius, kol jo nepaskiriate.
4. @doc(admin.overview). Ką administratorius gali ir ko niekada negali.
5. @doc(admin.configuration). Pakeiskite nustatymą nelietę serverio.
6. @doc(admin.accounts). Saugykla, prieiga, išjungimas ir ištrynimas.
7. @doc(admin.moderation). Peržiūrėkite, ką žmonės pateikia prekyvietei.
8. @doc(admin.flags). Nuspręskite, kas mato dar kuriamą galimybę.
9. @doc(admin.other-areas). Pagalbos užklausos, agentų ataskaitos, naujienų atsiliepimai ir atsiskaitymai.

:::note
Šis skyrius vis dar rašomas. Jame dar neaprašyti el. paštas, failų saugykla, prisijungimo parinktys, paieška, atsarginės kopijos, naujinimai ir stebėsena.
:::
