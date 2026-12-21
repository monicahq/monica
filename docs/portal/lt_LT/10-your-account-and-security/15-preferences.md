---
id: account.preferences
title: Kalbos, formatų ir laiko juostos pasirinkimas
description: Nustatykite kalbą, laiko ir datos formatus, skaičių skyriklius, laiko juostą ir seifų sąrašą, kuriuos Monica naudoja jums visuose įrenginiuose.
slug: nustatymai
section: jusu-paskyra-ir-sauga
last_updated: 2026-12-20
---

# Kalbos, formatų ir laiko juostos pasirinkimas

Atidarykite nustatymus ir pasirinkite **Nustatymai**. Kiekviena parinktis išsaugoma vos ją pasirinkus ir galioja kiekviename įrenginyje, iš kurio prisijungiate.

::screenshot{label="Ekranas Nustatymai su Kalba, Laiko formatu, Datos formatu, Skaičių formatu, Nuorodomis ir laiko juostos pasirinkimo lauku" src="1-settings.preferences.index.webp"}

## Kalba ir formatai

- **Kalba** yra kalba, kuria Monica jums rodoma. Monica kalba 33 kalbomis. Jūsų kontaktų vardai taip pat rikiuojami taip, kaip rikiuoja ta kalba.
- **Laiko formatas** yra **24 valandų**, kaip 14:00, arba **12 valandų**, kaip 2:00 PM.
- **Datos formatas** nulemia dienos, mėnesio ir metų eiliškumą. Sąraše kiekvienas pasirinkimas parodytas kaip pavyzdinė data, pavyzdžiui, 21/09/2026. Pirmasis atitinka įprastą jūsų kalbos tvarką.
- **Skaičių formatas** nulemia skaičiaus skyriklius. Sąraše kiekvienas pasirinkimas parodytas kaip pavyzdys, pavyzdžiui, 1,234.56. Pirmasis atitinka jūsų kalbą.
- **Nuorodos** nulemia, kuo parašomas seifo ar žmogaus adresas: **Skaitomi vardai**, pavyzdžiui, `/vaults/personal/contacts/rachel-green`, arba **Identifikatoriai**, raidžių ir skaitmenų eilutė, kuri niekada nesikeičia keičiantis vardui. Jau išsaugoti adresai veikia abiem atvejais.

Eilutė skilties apačioje rodo laiką ir datą taip, kaip juos rašys Monica.

## Gravatar

Gravatar, adresu gravatar.com, yra nemokama paslauga, kurioje žmonės prie savo el. pašto adreso prisega paveikslėlį. Daug svetainių ją naudoja, kad šalia vardo parodytų veidą. Jei Rachel Green turi Gravatar paveikslėlį adresui `rachel@friends.example`, bet kuri svetainė, žinanti šį adresą, gali parodyti jos paveikslėlį.

Įjunkite **Naudoti Gravatar kontaktams be fotografijos**, kad Monica darytų tą patį. Tada žmogus, kuriam nepridėjote fotografijos, visur, kur Monica jį rodo, vietoj savo inicialų rodomas su paveikslėliu, kurį jis pasirinko Gravatar: sąrašuose, jo puslapyje, paieškoje ir suvestinėje. Monica bando jo el. pašto adresus ta tvarka, kuria jie rodomi jo puslapyje, ir naudoja pirmąjį, turintį paveikslėlį. Žmogus be Gravatar paveikslėlio išlaiko savo inicialus.

Nustatymas išjungtas, kol jo neįjungsite. Jūsų įkelta fotografija visada turi pirmenybę, todėl įjungus nustatymą jūsų pasirinktas paveikslėlis niekada nepakeičiamas.

### Ką sužino Gravatar

Monica kreipiasi į Gravatar jūsų vardu iš savo serverio, niekada iš jūsų naršyklės. Gravatar gauna užšifruotą el. pašto adreso formą, kurios negali paversti atgal adresu. Jis niekada negauna paties adreso, žmogaus vardo, jūsų vardo ar jūsų IP adreso ir niekada nesužino, kad užklausa atėjo iš jūsų.

Monica gautą paveikslėlį laiko iki savaitės, todėl į Gravatar kreipiamasi retai. Paveikslėlis tik rodomas: jis neišsaugomas kaip žmogaus fotografija ir nėra nei eksporto, nei to, ką sinchronizuoja jūsų telefonas, dalis.

:::note
Jautriu pažymėtas el. pašto adresas niekada nesiunčiamas į Gravatar.
:::

## Laiko juosta

Ieškokite miesto, kuriame esate, ar jo šalies ir pasirinkite jį iš sąrašo. Taip pat galite spustelėti žemėlapį arba pasirinkti **Naudoti mano įrenginį**, kad būtų paimta jūsų naršyklės pranešama laiko juosta.

Jūsų laiko juosta nulemia, kaip jums rašomos datos ir laikai. Ji nepakeičia jau nustatytų priminimų: kiekvienas išlaiko laiko juostą, su kuria buvo sukurtas, kaip paaiškina @doc(reminders.how-they-work).

## Seifų sąrašas

Kai prisijungiate, Monica parodo **Jūsų seifai**, su viena kortele kiekvienam jūsų seifui. Jei viską laikote viename seife, tame sąraše yra viena kortelė, kurią atidarote kaskart.

Skiltyje **Seifai** išjunkite **Rodyti seifų sąrašą**, kad jį praleistumėte. Prisijungimas, spustelėjimas ant logotipo ir išėjimas iš nustatymų tada nukreipia tiesiai į jūsų numatytąjį seifą. Norėdami atidaryti kitą seifą, naudokite seifų perjungiklį ekrano viršuje, kuris taip pat siūlo **Naujas seifas**.

Kol sąrašas išjungtas, jūsų numatytojo seifo ištrinti negalima, nes būtent ten Monica jus nukreipia. Jo mygtukas **Ištrinti šį seifą** pilkas ir parašo kodėl. Norėdami jį ištrinti, pirmiausia vėl įjunkite **Rodyti seifų sąrašą**. Kitus seifus vis dar galima ištrinti. @doc(vaults.delete) paaiškina, ką pašalina seifo ištrynimas.

Jei neturite jokio seifo, Monica vis tiek rodo **Jūsų seifai**, kad galėtumėte sukurti pirmąjį.

## Kalba prisijungimo ekrane

Kalba, kurią pasirenkate prisijungimo ekrane, taikoma tam ekranui ir likusiai to apsilankymo daliai, net jei čia išsaugota kita. Norėdami pakeisti visam laikui, pakeiskite ją čia.
