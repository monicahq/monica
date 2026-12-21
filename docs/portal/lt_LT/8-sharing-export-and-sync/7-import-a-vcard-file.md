---
id: import.vcard
title: Importuokite vCard failą
description: Įkelkite .vcf failo kontaktus į seifą, pirmiausia pažiūrėkite, ką failas turi, ir pasirinkite, kas nutinka žmonėms, kuriuos seifas jau turi.
slug: importuokite-vcard-faila
section: bendrinimas-eksportas-ir-sinchronizavimas
last_updated: 2026-12-20
---

# Importuokite vCard failą

vCard failas su plėtiniu `.vcf` yra tai, ką eksportuoja telefonas, pašto paslaugų teikėjas ar kita kontaktų programa. Jame yra vienas arba daug kontaktų. Monica jį perskaito, parodo, ką jis turi, ir, kai patvirtinate, prideda kontaktus į seifą.

Importą galite pradėti dviejose vietose:

- **Iš seifo lapo Žmonės.** Kontaktai patenka į tą seifą, ir niekas nepaklausia, kur.
- **Iš jūsų nustatymų ekrano Importuoti.** Seifą pasirenkate arba naują pavadinate, kai failas perskaitytas.

## Prieš pradedant

- **Būdas patvirtinti, kad tai jūs.** Pasirinkus **Perskaityti šį failą**, Monica paprašo patvirtinti, kad tai jūs, slaptažodžiu, prieigos raktu arba į el. paštą atsiųsta nuoroda.
- **Seifas kontaktams arba vieta naujam.** Nemokamas planas riboja, kiek kontaktų ir seifų gali turėti paskyra, kaip išvardija @doc(reference.limits). Jei failas peržengtų ribą, Monica atsisako pradėti ir pasako, kurią.

## Importuokite failą į seifą

::::steps
:::step title="Atidarykite importą iš seifo"
Atidarykite seifą, tada **Žmonės**. Meniu šalia **Pridėti žmogų** pasirinkite **Importuoti vCard failą**. Ekrane nurodytas seifas, į kurį pateks kontaktai.
:::

:::step title="Pasirinkite failą"
Pasirinkite savo `.vcf` failą ir spustelėkite **Perskaityti šį failą**. Kol kas nieko neįrašoma. Monica parodo, kiek kontaktų turi failas ir kiek el. pašto adresų, telefono numerių, adresų ir nuotraukų jie turi.
:::

:::step title="Pradėkite importavimą"
Seifas parodytas ir jo keisti negalima. Spustelėkite **Pradėti importavimą**. Kai jis baigiasi, gaunate el. laišką, o ekrane parodoma, kiek kontaktų perkelta ir kurios kortelės praleistos.
:::
::::

Šiuo būdu priimamas tik vCard failas. Monica eksportas, išsiųstas iš seifo, perskaitytas atmetamas, o priežastis nukreipia jus į nustatymų ekraną Importuoti.

## Importuokite failą iš nustatymų

::::steps
:::step title="Atidarykite importo ekraną"
Atidarykite **Nustatymai**, tada **Importuoti**. Ekrane išvardytas kiekvienas failo tipas, kurį jis priima: Monica 4 eksportas ir Monica eksportas, abu su plėtiniu `.json`, ir vCard failas su plėtiniu `.vcf`.
:::

:::step title="Pasirinkite failą"
Pasirinkite savo `.vcf` failą ir spustelėkite **Perskaityti šį failą**. Kol kas nieko neįrašoma, o Monica išvardija, ką failas turi.
:::

:::step title="Pasirinkite seifą"
Pasirinkite esamą seifą arba pavadinkite naują. vCard failas niekada neklausia, kuris kontaktas esate jūs, nes jame niekas nenurodytas.
:::

:::step title="Pradėkite importavimą"
Spustelėkite **Pradėti importavimą**. Kai jis baigiasi, gaunate el. laišką, o ekrane parodoma, kiek kontaktų perkelta ir kurios kortelės praleistos.
:::
::::

## Kai žmonės jau yra seife

Kiekvienas importuotas kontaktas prisimena kortelės, iš kurios atėjo, identifikatorių. Kai seife jau yra kontaktų, sukurtų iš šio failo kortelių, Monica pasako, kiek jų, ir vieną kartą paklausia dėl jų visų:

- **Praleisti juos.** Tai jau pasirinktas variantas.
- **Pridėti juos iš naujo kaip naujus kontaktus.** Tada kiekviena pora atsiranda ekrane Dublikatai, kur galite juos sujungti.

Importas tik prideda kontaktus. Jis niekada nekeičia, nesujungia ir nepakeičia kontakto, kurį seifas jau turi.

## Kas perkeliama

Perkeliamas kiekvienas vardas, el. pašto adresas, telefono numeris, pašto adresas, gimtadienis ir įterpta nuotrauka. Tai, kam kontakto šablonas neturi lauko, lieka kontakto kortelėje, o ataskaita tai suskaičiuoja. Nuotrauka, nurodyta kaip svetainės adresas, neatsisiunčiama, o ataskaita ją suskaičiuoja kaip neperkeltą.

Kai kurios kortelės praleidžiamos, o ataskaita išvardija kiekvieną su jos vieta faile ir joje nurodytu vardu:

- kortelė, kuri sugadinta arba nutraukta;
- kortelė be vardo, organizacijos, slapyvardžio, el. pašto adreso ar telefono numerio;
- grupės kortelė, kurioje kitos kortelės išvardytos kaip nariai.

Kiekviena failo kortelė arba importuojama, arba išvardijama, todėl nė viena neišnyksta tyliai.

## Atšaukite importą

Kol importas rašo, pasirinkite **Sustabdyti importavimą**, tada **Sustabdyti ir anuliuoti**, kad pašalintumėte viską, ką jis įrašė. Jūsų paskyra paliekama tokia, kokia buvo prieš jam prasidedant.

## Kiti žingsniai

- @doc(export.vcard), kad kontaktą išneštumėte kaip failą.
- @doc(import.monica-classic), kad persikeltumėte iš Monica Classic.
