---
id: admin.first-administrator
title: Paskirkite save administratoriumi
description: Paskirkite pirmąjį egzemplioriaus administratorių iš komandinės eilutės, tada suteikite ir atšaukite administratoriaus prieigą iš administravimo erdvės.
slug: paskirkite-save-administratoriumi
section: paleiskite-savo-egzemplioriu
last_updated: 2026-12-05
---

# Paskirkite save administratoriumi

Naujas egzempliorius neturi administratoriaus. Šis puslapis parodo, kaip paskirti pirmąjį iš komandinės eilutės ir kaip vėliau tą pačią prieigą suteikti kam nors kitam arba ją atšaukti.

*Savarankiškai talpinamo egzemplioriaus operatoriams.*

## Kodėl reikia komandos

Niekas netampa administratoriumi užsiregistravęs, net ir pirmasis paskyrą sukūręs žmogus. Kol nepaleisite toliau pateiktos komandos, @doc(admin.overview, "administravimo erdvė") visiems atsako „nerasta“.

Komanda veikia tik su jau esama paskyra, todėl pirmiausia susikuriate savo paskyrą taip pat, kaip ir kiekvienas kitas.

:::note
Vienintelė išimtis yra pavyzdinė paskyra. Užpildžius duomenų bazę pradiniais duomenimis egzemplioriuje, kuris nėra gamybinis, sukuriama Monica Geller ir ji paskiriama administratore.
:::

## Paskirkite pirmąjį administratorių

::::steps
:::step title="Susikurkite paskyrą"
Atidarykite savo egzempliorių naršyklėje ir užsiregistruokite. @doc(start.create-account) tai paaiškina žingsnis po žingsnio.
:::

:::step title="Paleiskite komandą"
Serveryje, iš aplanko, kuriame įdiegta Monica, paleiskite komandą su adresu, kuriuo užsiregistravote:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` yra vienintelė parinktis. Didžiosios adreso raidės nesvarbios.
:::

:::step title="Atidarykite administravimo erdvę"
Iš naujo įkelkite Monica naršyklėje. Viršutinėje juostoje, šalia **Paskyros nustatymai**, atsirado mygtukas **Administravimo erdvė**. Pasirinkite jį.
:::
::::

Kai pavyksta, komanda atsako jūsų vardu:

```
Monica Geller now administers this instance.
```

Ji atsisako dviem atvejais ir abiem nieko nepakeičia:

| Komandos atsakymas | Ką tai reiškia |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Jokia paskyra neturi to adreso. Patikrinkite rašybą arba pirmiausia užsiregistruokite. |
| `Monica Geller already administers this instance.` | Tas žmogus jau yra administratorius. |

## Suteikite administratoriaus prieigą kam nors kitam

Kai esate viduje, komandinės eilutės nebereikia. Žmogus jūsų egzemplioriuje jau turi turėti paskyrą, nes į administravimo erdvę niekas nekviečiamas iš išorės.

::::steps
:::step title="Atidarykite administratorių sąrašą"
Administravimo erdvėje pasirinkite **Administratoriai**.
:::

:::step title="Pradėkite suteikimą"
Skiltyje **Pridėti administratorių** pasirinkite **Suteikti administratoriaus prieigą**.
:::

:::step title="Nurodykite žmogų"
Laukelyje **Jo adresas** įveskite jo paskyros adresą, tada pasirinkite **Suteikti**.
:::
::::

Jie mygtuką **Administravimo erdvė** pamato nuo kito puslapio. Sąraše rodoma, kas prieigą suteikė ir kada. Pirmajam administratoriui parašyta „paskirta iš konsolės“.

Prieš suteikdami žinokite, ką atiduodate. Administratorius gali surasti bet kurią paskyrą, ją išjungti ar ištrinti ir keisti, kaip veikia visas egzempliorius. Jis negali matyti, kas laikoma seife. @doc(admin.overview) aprašo ribas.

Jei adresas nepriklauso nė vienam žmogui, forma atsako „Šioje sistemoje to adreso niekas nenaudoja.“

## Atšaukite administratoriaus prieigą

:::warning
Prieigos atšaukimas įsigalioja iš karto. Žmogus praranda kiekvieną administravimo erdvės ekraną, įskaitant jau atidarytą.
:::

Ekrane **Administratoriai** šalia žmogaus pasirinkite **Atšaukti**, tada **Atšaukti**. Jo paties paskyra ir viskas joje lieka kaip buvo. Prieigą vėliau galite suteikti iš naujo.

Dvi taisyklės neleidžia egzemplioriui prarasti paskutinio administratoriaus:

- Savo paties prieigos atšaukti negalite. Jūsų eilutėje parašyta **Tai jūs** ir mygtuko nėra. Tai turi padaryti kitas administratorius.
- Kol sąraše yra tik vienas administratorius, niekam nerodomas mygtukas **Atšaukti**, o ekrane parašyta: „Šioje sistemoje yra vienas administratorius, todėl prieigos iš nieko atimti negalima. Pirma suteikite ją antram žmogui.“

Jei kada nors prarastumėte prieigą prie vienintelės administratoriaus paskyros, dar kartą paleiskite komandą kitai paskyrai.

## Kai administratorius išjungiamas

Administratorius, kurio paskyra išjungta (žr. @doc(admin.accounts)), negali prisijungti, todėl negali pasiekti administravimo erdvės. Jis lieka sąraše **Administratoriai** su žyma **Negali prisijungti**. Jo prieiga išsaugoma, o ne atšaukiama: ji vėl veikia, kai tik jo paskyra vėl įjungiama.

Savo paskyros išjungti taip pat negalite, dėl tos pačios priežasties.

Toliau perskaitykite @doc(admin.overview), kad pamatytumėte, ką veikia kiekviena sritis, tada peržiūrėkite @doc(admin.configuration, "egzemplioriaus nustatymus").
