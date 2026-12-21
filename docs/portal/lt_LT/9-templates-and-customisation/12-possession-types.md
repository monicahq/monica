---
id: customise.possession-types
title: Apibūdinkite tai, ką turite
description: Nustatykite daiktų, kuriuos turite, rūšis ir kiekvienos rūšies detales, bendras visiems jūsų paskyros seifams.
slug: apibudinkite-tai-ka-turite
section: sablonai-ir-pritaikymas
last_updated: 2026-12-20
---

# Apibūdinkite tai, ką turite

Turto tipas yra daikto, kurį turite, rūšis, pavyzdžiui, **Knygos**, **Automobiliai** ar **Muzikos instrumentai**. Jis nurodo, kokių detalių turi tos rūšies daiktas: autorių, registracijos numerį, derinimą. Tipai priklauso jūsų paskyrai, todėl visi seifai mato tuos pačius.

Atidarykite nustatymus ir skiltyje **Turtas** pasirinkite **Turto tipai**.

## Tipai, su kuriais pradedate

Jūsų paskyra ateina su 25 jau parašytais tipais, kiekvienas su jam tinkančiais laukais ir savo rūšies piktograma: **Knygos**, **Komiksai**, **Vinilo plokštelės**, **Monetos**, **Vynas**, **Automobiliai**, **Dviračiai**, **Buitinė technika**, **Elektronika ir kompiuteriai**, **Baldai**, **Papuošalai**, **Muzikos instrumentai**, **Būstai** ir kiti. **Kita** neturi jokio lauko, skirta viskam, kas niekur kitur netinka.

Jie parašyti kalba, kurią pasirinkote registruodamiesi. Jie jūsų kaip ir bet kuris jūsų sukurtas tipas: pervardykite juos, keiskite jų laukus ar ištrinkite nereikalingus. Ištrintas tipas negrįžta.

Tipas apibūdina daikto rūšį. Kur daiktai laikomi, yra atskiras @doc(customise.locations, "vietų") sąrašas, o patys daiktai yra jūsų @doc(customise.possessions, "turto objektai").

## Tipo pridėjimas

::::steps
:::step title="Sukurkite"
Pasirinkite **Naujas tipas**. Atsidaro tipas, vadinamas **Tipas be pavadinimo**.
:::

:::step title="Pavadinkite"
Lauke **Pavadinimas** įrašykite `Biuro įranga`, tada palikite lauką. Skiltyje **Spalva** pasirinkite spalvą, o skiltyje **Piktograma** piktogramą. Tipas be piktogramos rodo tuščią lapą.
:::

:::step title="Pridėkite jo laukus"
Pasirinkite **Pridėti lauką**. Atsiranda teksto laukas; pavadinkite jį `Serijos numeris`. Dar kartą pasirinkite **Pridėti lauką** laukui `Būklė`, jo **Rūšis** nustatykite į **Pasirinkimas iš sąrašo** ir pridėkite pasirinkimus `Naujas`, `Naudotas` ir `Sugedęs`.

::screenshot{label="Turto tipas Elektronika ir kompiuteriai, rodantis jo pavadinimą, spalvą ir piktogramą bei laukų grupes su jų laukais ir rūšimis" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Kiekvienas pakeitimas išsaugomas, vos palikus lauką. Nėra mygtuko, kurį reikėtų spausti.

## Laukų grupavimas

Kai tipas turi daug laukų, sukelkite juos po pavadinimu. Pasirinkite **Pridėti grupę**, pavadinkite ją `Pirkinys`, tada grupės pliuso mygtuku pridėkite jos viduje `Kaina` ir `Parduotuvė`.

Grupę ar lauką perkelkite jo mygtukais aukštyn ir žemyn. Laukas juda tarp savo grupės laukų arba tarp pavienių laukų.

Grupės pašalinimas išsaugo jos laukus. Jie tampa pavieniais laukais, po jau esančių.

## Laukų rūšys

| Rūšis | Laiko |
| --- | --- |
| Tekstas | Kelis žodžius, pavyzdžiui, serijos numerį |
| Skaičius | Kiekį, pavyzdžiui, galią |
| Metai | Metai, pavyzdžiui, pagaminimo metai |
| Data | Dieną, pavyzdžiui, garantijos pabaigą |
| Taip arba ne | Vieną iš dviejų atsakymų |
| Pasirinkimas iš sąrašo | Vieną jūsų parašytą pasirinkimą |
| Įvertinimas nuo vieno iki penkių | Balą |

## Tipo bendrinimas ar atsarginė kopija

Prie tipo pasirinkite **Eksportuoti kaip JSON**, kad pamatytumėte jo failą. Nukopijuokite jį arba atsisiųskite. Faile yra pavadinimas, spalva, piktograma, grupės ir laukai, ir nieko, ką parašėte apie turimą daiktą.

Norėdami įkelti failą, tipų sąraše pasirinkite **Importuoti JSON**, įklijuokite failą ir pasirinkite **Patikrinti šį failą**. Monica išvardija kiekvieną rastą problemą, prieš ką nors sukurdama. Failas, kurį galima importuoti, atkeliauja kaip naujas tipas, o jau turimi tipai lieka nepakitę.

## Tipo ištrynimas

Tipo apačioje pasirinkite **Ištrinti šį tipą**. Kartu išnyksta jo grupės ir laukai, taip pat kiekvienas to tipo turto objektas su jame laikytomis detalėmis. To atšaukti negalima.
