---
id: import.monica-classic
title: Persikelkite iš Monica Classic
description: Eksportuokite duomenis iš Monica Classic kaip JSON failą, perskaitykite jį Monica, pasirinkite seifą ir patikrinkite, kas buvo perkelta.
slug: persikelkite-is-monica-classic
section: pradekite-cia
last_updated: 2026-12-11
---

# Persikelkite iš Monica Classic

Perkelkite į šią Monica žmones, kuriuos įrašėte Monica Classic, ankstesnėje Monica versijoje.

Monica Classic dar vadinama Monica 4, ir būtent tokį pavadinimą naudoja importavimo ekranai. Perkėlimas vyksta dviem žingsniais: duomenis iš Monica Classic eksportuojate kaip vieną failą, o tada importuojate jį čia. Niekas nėra įrašoma į Monica, kol nepamatote, kas yra faile, ir nepasirenkate, kur jis keliauja, todėl failą galite perskaityti pirmiausia, o spręsti vėliau.

## Prieš pradedant

- **Monica paskyra.** Jei jos dar neturite, pirmiausia perskaitykite @doc(start.create-account).
- **Prieiga prie Monica Classic paskyros.** Dar kartą turite prisijungti prie jos, kad paprašytumėte eksporto.
- **Seifas duomenims arba vietos naujam.** Importavimas viską įrašo į vieną @doc(concepts.model, "seifą"), arba jau turimą, arba naujai sukurtą. Nemokamas planas riboja, kiek kontaktų ir seifų gali turėti paskyra, kaip išvardija @doc(reference.limits). Jei faile daugiau kontaktų, nei leidžia planas, arba naujas seifas viršytų limitą, Monica atsisako pradėti ir nurodo, kuris limitas trukdo.

## Eksportuokite duomenis iš Monica Classic

Monica Classic siūlo du eksportus. Pasirinkite **Eksportuoti į JSON**. SQL eksportas skirtas tiems, kurie Monica Classic paleidžia savo serveryje, ir Monica jo perskaityti negali.

::::steps
:::step title="Atidarykite eksporto ekraną"
Prisijunkite prie Monica Classic, atidarykite **Nustatymai**, tada pasirinkite **Eksportuoti duomenis**.
:::

:::step title="Paprašykite JSON eksporto"
Dalyje **Eksportuoti į JSON** pasirinkite **Eksportuoti į JSON**. Monica Classic parodo **Jūsų eksportas pateiktas**, o eksportas atsiranda sąraše **Paskutiniai eksportai** su būsena **Pateikta**.

::screenshot{label="Monica Classic ekranas Eksportuoti duomenis su mygtukais Eksportuoti į SQL ir Eksportuoti į JSON bei JSON eksportu, pažymėtu kaip Pateikta, sąraše Paskutiniai eksportai" src="1-classic.settings.export.webp"}
:::

:::step title="Palaukite el. laiško"
Failo paruošimas trunka kelias minutes. Kai jis bus paruoštas, Monica Classic atsiųs jums el. laišką.

::screenshot{label="Monica Classic el. laiškas, kuriame sakoma, kad duomenų eksportą galima atsisiųsti, su mygtuku Atsisiųsti eksportą" src="2-classic.email--export-ready.webp"}
:::

:::step title="Atsisiųskite failą"
El. laiške pasirinkite **Atsisiųsti eksportą** arba ekrane **Eksportuoti duomenis** šalia eksporto pasirinkite **Atsisiųsti**. Gausite failą, kurio pavadinimas baigiasi `.json`. Laikykite jį ten, kur jį rasite.
:::
::::

:::warning
Failas nėra užšifruotas. Jame yra viskas, kas yra jūsų Monica Classic paskyroje, todėl bet kas, kas jį gaus, galės perskaityti viską. Ištrinkite jį, kai importavimas bus baigtas.
:::

## Perskaitykite failą Monica

Monica pirmiausia perskaito visą failą ir pasako, kas jame yra. Šis žingsnis nieko neįrašo.

::::steps
:::step title="Atidarykite Importuoti"
Savo Monica atidarykite nustatymus ir pasirinkite **Importuoti**.
:::

:::step title="Pasirinkite failą"
Laukelyje **Importuojamas failas** pasirinkite atsisiųstą `.json` failą, tada pasirinkite **Perskaityti šį failą**. Monica pirmiausia paprašo slaptažodžio arba prieigos rakto, nes faile yra visa paskyra. Failas gali būti iki 512 MB.
:::

:::step title="Patikrinkite, kas yra faile"
Atsidaro ekranas **Importavimas iš Monica 4**. Dalyje **Kas yra faile** Monica suskaičiuoja kiekvieną faile esančių dalykų rūšį: kontaktus, priminimus, pastabas, veiklas, ryšius ir pan. Kai kas nebus perkelta, skaičius šalia to sako.

::screenshot{label="Ekranas Importavimas iš Monica 4, sakantis, kad failas perskaitytas, su dalimi Kas yra faile, kurioje išvardyta kontaktų, priminimų, skambučių, veiklų, adresų, pastabų ir kitų rūšių skaičiai" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Jei Monica negali perskaityti failo, ji pasako kodėl, ir niekas neįrašoma. Dažniausia priežastis yra failas, kuris nėra Monica Classic JSON eksportas, pavyzdžiui, SQL eksportas. Eksportuokite dar kartą kaip JSON ir įkelkite naują failą.

## Kodėl kai kas nebus perkelta

Dalyje **Kodėl kai kas nebus perkelta** Monica nurodo priežastį ir kiek dalykų ji apima. Dažniausiai pamatysite šias dvi:

- **Tas pats ryšys, matomas iš kitos pusės, perkeltas vieną kartą.** Monica Classic įrašydavo kiekvieną ryšį du kartus, po vieną iš kiekvieno žmogaus pusės. Ross yra Emma tėvas, o Emma yra Ross vaikas: Monica tai įrašo vieną kartą, ir tai matyti abiejuose puslapiuose.
- **Nieko tokio seife nesaugoma.** Kai kurie dalykai priklausė Monica Classic paskyrai, o ne joje esantiems žmonėms, pavyzdžiui, kiti jos naudotojai, pakeitimų istorija ir priminimų taisyklės. Monica neturi vietos jiems seife.

Perskaitykite šį sąrašą prieš pradėdami. Jei jame yra tai, kas jums svarbu, failą vis tiek galite pasilikti ir nuspręsti vėliau.

## Pasirinkite, kur jis keliauja

::::steps
:::step title="Pasirinkite seifą"
Dalyje **Kur dėti failą**, lauke **Seifas**, palikite **Naujas seifas**, kad viskas atsidurtų atskirame seife, ir suteikite jam pavadinimą lauke **Naujo seifo pavadinimas**. Arba pasirinkite jau turimą seifą ir pridėkite žmones į jį.

::screenshot{label="Skydelis Kur dėti failą su pasirinktu Naujas seifas, naujo seifo pavadinimu Monica 4, pasirinkta Nė vienas iš jų nesu aš dalyje Kuris iš šių kontaktų esate jūs, likusia saugykla ir mygtuku Pradėti importavimą" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Pasakykite, kuris kontaktas esate jūs"
Lauke **Kuris iš šių kontaktų esate jūs** pasirinkite kontaktą, kuris Monica Classic atstovauja jums, jei toks yra. Šis kontaktas prisijungia prie jūsų seife, ir niekas, ką jau įrašėte apie save, nėra perrašoma. Kitu atveju pasirinkite **Nė vienas iš jų nesu aš**.
:::

:::step title="Pradėkite importavimą"
Pasirinkite **Pradėti importavimą**. Monica rodo eigą ir įrašo failą į seifą. Ekraną galite palikti: baigusi Monica atsiųs jums el. laišką.
:::
::::

Kai planas leidžia dar vieną seifą, pirmą kartą saugesnis pasirinkimas yra naujas seifas. Viskas iš Monica Classic lieka kartu, ir jei rezultatas nėra toks, kokio norėjote, tą seifą galite ištrinti nieko kito neliesdami, kaip paaiškina @doc(vaults.delete).

Jei nenorite tęsti, ekrano apačioje pasirinkite **Atmesti šį importavimą**. Įkeltas failas ištrinamas, ir nieko neįrašyta į jokį seifą. Failas, kurio nei pradedate, nei atmetate, atmetamas po septynių dienų.

:::note
Jei tą patį failą importuojate du kartus, Monica įspėja, kad jis jau buvo importuotas. Importavus dar kartą pridedama antra visko, kas yra faile, kopija.
:::

## Patikrinkite, kas buvo perkelta

Kai importavimas baigtas, ekrane rašoma **Importavimas baigtas.** ir rodoma **Kas perkelta**, pagal rūšis: kas perkelta ir kas praleista.

::screenshot{label="Baigto importavimo ekranas Importavimas iš Monica 4 su lentele Kas perkelta, kurioje kiekvienai rūšiai nurodyta, kiek perkelta ir kiek praleista" src="5-settings.accountImports.show--finished.webp"}

Dalyje **Kas praleista ir kodėl** Monica išvardija, kas nebuvo perkelta, kiekvieną su priežastimi. Pavyzdžiui, vienkartinės datos priminimas, kuris jau praėjo, praleidžiamas, taip pat praleidžiamos nuotraukos ir dokumentai, kai ši Monica nesaugo failų.

Pasirinkite **Atidaryti seifą**, kad pamatytumėte savo žmones. Importavimą visada galite rasti dalyje **Ankstesni importavimai**, ekrane **Importuoti**.

Jei importavimą sustabdote jam vykstant, pasirinkdami **Sustabdyti importavimą**, Monica pašalina viską, ką iki tol buvo įrašiusi, ir jūsų paskyra tokia, kokia buvo prieš pradedant.

## Ką daryti toliau

- Peržiūrėkite savo žmones seife, kaip parodo @doc(contacts.list).
- Jei tas pats žmogus jau buvo įrašytas Monica, @doc(duplicates.review) jį suranda už jus.
- Perskaitykite @doc(concepts.model), kad pamatytumėte, kaip sutvarkyti perkelti žmonės.
