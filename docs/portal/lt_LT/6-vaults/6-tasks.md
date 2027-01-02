---
id: tasks.overview
title: Sekite, ką turite padaryti
description: Laikykite užduotis šalia žmonių ir dalykų, su kuriais jos susijusios, tvarkykite jas per asistentą arba API ir leiskite priminimams jas sukurti už jus.
slug: sekite-ka-turite-padaryti
section: seifai
last_updated: 2027-01-01
---

# Sekite, ką turite padaryti

Užduotis yra vienas dalykas, kurį ketinate padaryti: rezervuoti staliuką Monica gimtadieniui, grąžinti Ross jo knygą, paskambinti veterinarui dėl Marcel. Ji laikoma seife, šalia žmonių ir dalykų, su kuriais susijusi.

:::note
Užduotys dar neturi savo ekrano. Jas sukuriate ir atliekate per prie Monica prijungtą asistentą arba per [API](/docs/api). Puslapyje **Seifai** skaičiuojamos kiekvieno seifo dar neatliktos užduotys, o priminimai apie užduotį rodomi kartu su kitais jūsų priminimais.
:::

## Ką turi užduotis

- **Pavadinimą** ir, jei norite, ilgesnį aprašymą.
- **Dieną**, iki kurios ją reikia atlikti, arba jokios. Paros laiko ji neturi.
- **Su kuo ji susijusi**: su to paties seifo žmonėmis, profiliais, grupėmis, veiklomis, turtu, pastabomis ar sąrašais. Viena užduotis gali būti susijusi su keliais iš jų.
- **Kas ją atlieka.** Tai jūs, nebent paprašote užduoties, kuri niekam nepriskirta.
- **Kitas užduotis.** Užduotis gali eiti prieš kitą arba tiesiog būti su ja susijusi ryšiu. Monica pasako, kai užduotis laukia kitos, ir vis tiek leidžia ją atlikti.

## Paprašykite asistento

Kai asistentas prijungtas, kaip parodo @doc(integrations.overview), paprastais žodžiais pasakykite jam, ko norite:

- „Pridėk užduotį: iki penktadienio rezervuoti staliuką Monica gimtadieniui, ji susijusi su Monica.“
- „Ką turiu padaryti šią savaitę savo seife Draugai?“
- „Staliuką rezervavau. Pažymėk užduotį kaip atliktą.“

## Atlikite, atšaukite arba ištrinkite

**Atlikite** užduotį, kai ji padaryta. **Atšaukite** ją, jei jos atsisakėte ir norite, kad liktų jos pėdsakas. Abiem atvejais užduotį galima atidaryti iš naujo.

:::warning
Ištrinta užduotis nepatenka į šiukšlinę. Ji dingsta visam laikui kartu su savo priminimais. Tai, su kuo ji buvo susijusi, lieka.
:::

## Priminimai apie užduotį

Užduotis gali turėti tiek priminimų, kiek norite, kiekvieną savo dieną. Jie pasiekia jus įprastais kanalais, kaip paaiškina @doc(reminders.how-they-work). Atlikus ar atšaukus užduotį, jie nutyla. Atidarius ją iš naujo, sugrįžta dar laukiančios datos.

## Leiskite priminimui sukurti užduotį

Kai kurie priminimai kaskart prašo ką nors padaryti. Tarkime, Chandler nuomos mokestį reikia sumokėti kiekvieno mėnesio pirmą dieną: paprašykite asistento, kad priminimas sukurtų užduotį, ir kiekvieną mėnesį rasite naują, pavadintą kaip priminimas, su terminu tą dieną ir susijusią su Chandler.

Užduotį sukuria tik dar būsimos datos, ir tai pačiai dienai niekada nesukuriamos dvi. Pakeitus ar ištrynus priminimą, jau sukurtos užduotys lieka, kokios buvo.

Priminimo data ir jos užduotis uždaromos atskirai. Atlikus užduotį, į datą neatsakoma, o @doc(reminders.answer, "atsakymas į datą") neatlieka užduoties.

Priminimas, skaitantis lauką, pažymėtą kaip jautrus, sukuria užduotis, kurios pasako tiek pat, kiek ir tas laukas. Asistentas jų niekada nemato, o scenarijus mato tik su API raktu, kuriam leista skaityti jautrius laukus.

## Užduotys eksporte

Kai eksportuojate paskyrą, kartu eksportuojamos ir jos užduotys: jų būsena, istorija, su kuo jos susijusios, jų eiliškumas ir priminimai. Importavus failą jos sugrįžta, su keliomis išimtimis, kurias importas jums išvardija:

- Sąsajos su turtu, pastabomis ir sąrašais praleidžiamos, nes eksportas jų dar neperkelia.
- Kitas žmogus, kuriam buvo priskirta užduotis, praleidžiamas. Tai, kas buvo priskirta jums, lieka jūsų.
- Vienai dienai nustatytas priminimas, kurio diena jau praėjo, praleidžiamas.

## Kiti žingsniai

- @doc(integrations.overview, "Prijunkite asistentą arba scenarijų").
- @doc(reminders.create) apie žmogų.
