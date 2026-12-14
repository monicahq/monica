---
id: vaults.settings
title: Pakeiskite seifo pavadinimą, spalvą, numatytąjį šabloną ir skyrius
description: Pervardykite seifą, pakeiskite jo spalvą ir aprašymą, pasirinkite šabloną, nuo kurio prasideda jame esantys nauji kontaktai, ir pasirinkite, kuriuos skyrius jis rodo.
slug: seifo-nustatymai
section: seifai
last_updated: 2026-11-25
---

# Pakeiskite seifo pavadinimą, spalvą, numatytąjį šabloną ir skyrius

Kiekvienas seifas turi savo nustatymus: kaip jis vadinasi, kokia jo spalva, koks šablonas, nuo kurio prasideda jame esantys nauji kontaktai, ir kuriuos skyrius jis rodo.

Šie nustatymai yra skirtuke **Bendra**. Šalia esantis skirtukas **Šiukšlinė** laiko tai, ką ištrynėte iš seifo: @doc(vaults.trash) tai paaiškina.

Norėdami juos atidaryti, eikite į seifą ir jo šoninėje juostoje pasirinkite **Seifo nustatymai**.

::screenshot{label="Seifo Asmeninis ekranas Seifo nustatymai su Kaip vadinasi šis seifas, Nuo ko pradedamas naujas kontaktas, Ką rodo šis seifas ir Ištrinti šį seifą" src="1-vaults.settings.index.webp"}

## Pervardykite jį arba pakeiskite spalvą

::::steps
:::step title="Pakeiskite informaciją"
Skiltyje **Kaip vadinasi šis seifas** pakeiskite **Pavadinimas**, **Aprašymas** arba **Spalva**.
:::

:::step title="Išsaugokite"
Po šiuo skydeliu pasirinkite **Išsaugoti pakeitimus**.
:::
::::

Monica parodo **Seifas išsaugotas.** Naujas pavadinimas ir spalva iš karto atsiranda seifų perjungiklyje ir skiltyje **Jūsų seifai**. Seife nieko nepasikeičia.

## Pasirinkite, nuo ko prasideda naujas kontaktas

Šablonas nusprendžia, kokius skirtukus, skyrius ir laukus turi kontakto puslapis. Kiekvienas seifas turi vieną numatytąjį naujų kontaktų šabloną, o **Pridėti žmogų** jį naudoja, nebent formoje pasirinksite kitą. @doc(concepts.model) paaiškina šablonus.

::::steps
:::step title="Pasirinkite šabloną"
Skiltyje **Nuo ko pradedamas naujas kontaktas** atidarykite **Numatytasis šablonas**. Sąraše sugrupuotos kiekvieno jūsų kontaktų šablono paskelbtos versijos, o naujausia pažymėta **(naujausia)**.
:::

:::step title="Išsaugokite"
Po šiuo skydeliu pasirinkite **Išsaugoti pakeitimus**.
:::
::::

Monica parodo **Šablonas išsaugotas.** Iš jo nuo šiol prasideda tik jūsų pridedami kontaktai: seife jau esantys kontaktai pasilieka šabloną, pagal kurį buvo užrašyti. Norėdami vieną iš jų perkelti į kitą versiją, žr. @doc(contacts.edit).

Sąraše rodomos tik paskelbtos versijos. Juodraštis, prie kurio dar dirbate, nesiūlomas, kol jo nepaskelbsite.

Jei ištrinate šabloną, kurį seifas naudoja kaip numatytąjį, seifas lieka be jo. Tada naujo kontakto forma rodo **Šiam seifui nenustatytas šablonas, nuo kurio pradedami nauji kontaktai**, kol čia nepasirinksite kito numatytojo.

## Pasirinkite, kuriuos skyrius seifas rodo

Seifo šoninėje juostoje po **Suvestinė**, **Priminimai** ir **Seifo nustatymai** yra trys skyriai:

| Skyrius | Ką jis laiko |
| --- | --- |
| **Žmonės** | Seifo kontaktai, jūsų sukurtos įrašų rūšys ir jo grupės |
| **Daiktai** | Seifo turtas. Jis rodomas tik tada, kai jūsų paskyroje yra turto tipas |
| **Žinios** | Seifo pastabos ir sąrašai |

Jei kurio nors iš jų šiame seife niekada nenaudojate, galite jį paslėpti.

::::steps
:::step title="Perjunkite jungiklius"
Skiltyje **Ką rodo šis seifas** išjunkite kiekvieną skyrių, kurio nenaudojate. Šalia kiekvieno jungiklio parašyta **Rodoma** arba **Paslėpta**.
:::

:::step title="Išsaugokite"
Po šiuo skydeliu pasirinkite **Išsaugoti pakeitimus**.
:::
::::

Monica parodo **Seifas išsaugotas.** Paslėpti skyriai dingsta iš šio seifo šoninės juostos, o paslėptas skyrius **Žmonės** dingsta ir iš paieškos: šio seifo žmonės nerandami nei iš jo paieškos, nei ieškant visuose seifuose. Kitų jūsų seifų šoninės juostos nepaveikiamos.

Skyriaus paslėpimas nieko neištrina ir niekada nėra būdas ką nors laikyti privačiu:

- Kontaktas, turtas ar pastaba vis tiek atsidaro iš nuorodos, priminimo ar žymės.
- API ir jūsų prijungti asistentai vis tiek skaito ir keičia viską skyriuje.
- Vėl įjungus jungiklį ir išsaugojus, skyrius sugrįžta toks, koks buvo.

## Kiti žingsniai

- @doc(vaults.delete, "Ištrinkite seifą"), kurio nebereikia.
- @doc(contacts.add, "Pridėkite žmogų") su nauju numatytuoju šablonu.
