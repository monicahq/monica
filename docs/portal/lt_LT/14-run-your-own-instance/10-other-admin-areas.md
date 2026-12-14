---
id: admin.other-areas
title: Kitos administravimo erdvės sritys
description: Sužinokite, kam skirtos palaikymo, agentų ataskaitų, pakeitimų žurnalo atsiliepimų ir atsiskaitymų sritys, kas jas įjungia ir ką ten galite daryti.
slug: kitos-administravimo-erdves-sritys
section: paleiskite-savo-egzemplioriu
last_updated: 2026-12-06
---

# Kitos administravimo erdvės sritys

Keturios administravimo erdvės sritys svarbios tik kai kuriuose egzemplioriuose. Apie kiekvieną šis puslapis sako, kam ji skirta, kas ją įjungia ir ką ten galite daryti.

*Egzemplioriaus administratoriams.*

@doc(admin.overview) pristato administravimo erdvę kaip visumą. Kiekvienas pakeitimas, kurį atliekate toliau aprašytose srityse, įrašomas į **Administratorių žurnalas**.

## Palaikymo užklausos

**Kam skirta:** skaityti ir atsakyti į tai, ką žmonės siunčia iš **Pagalba ir palaikymas**, meniu po jų nuotrauka. Naudinga bet kuriame egzemplioriuje, kuriuo naudojasi ne tik administratorius.

**Kas įjungia:** `MONICA_SUPPORT_ENABLED=true` aplinkoje. Pagal numatytąją reikšmę išjungta ir jos negalima keisti ekrane **Egzemplioriaus nustatymai**. Kol išjungta, šios srities ir visų palaikymo ekranų nėra, o jau parašytos užklausos išsaugomos. Žmonės įrašą mato tik tada, kai egzempliorius turi bent vieną aktyvų administratorių, kad užklausa niekada nelauktų nieko.

**Ką galite daryti:**

- **Skaityti eilę.** Rodiniai yra **Tvarkytinos**, **Laukia naudotojo**, **Išspręsta** ir **Visi**. Naujos užklausos ir atsakymai iš žmonių, kurių laukėte, patenka į **Tvarkytinos**. Galite ieškoti ir filtruoti pagal **Kategorija**, **GitHub** ir **Amžius**.
- **Atsakyti.** Atidarykite užklausą ir rašykite po **Atsakyti**. Atsakymas išsiunčiamas žmogui el. paštu ir rodomas jo užklausose, pasirašytas jūsų vardu. **Tada perkelkite ją į būseną** parenka būseną, kurią užklausa gauna, kai pasirenkate **Siųsti atsakymą**.
- **Palikti vidinę pastabą.** Pasirinkite **Vidinė pastaba**, rašykite, tada **Pridėti pastabą**. Ją mato tik administratoriai, o žmogui niekada nesakoma, kad ji yra.
- **Keisti būseną.** Pasirinkite vieną po **Būsena** ir pasirinkite **Kraustymasis**. **Būsenų istorija** išsaugo, kas ją perkėlė ir kada.
- **Susieti GitHub issue.** Po **Susieti GitHub issue** užrašykite issue kaip `owner/repository#number` arba įklijuokite jo adresą, tada pasirinkite **Nuoroda**. Tam nereikia nei GitHub paskyros, nei atpažinimo ženklo: Monica išsaugo nuorodą ir su GitHub niekada nesusisiekia. Žmogus susietus issue mato savo užklausoje. **Panaikinti susiejimą** vieną nuima.
- **Skaityti priedus.** Žmogaus atsiųsti failai rodomi po jo žinute, ir juos galite parsisiųsti. Prie atsakymo failo prisegti negalima.

**Apie šią užklausą** rodo paskyrą, jos prieigą, kalbą, Monica versiją, kiek paskyra laiko ir kada užsiregistravo, su **Atidaryti šią paskyrą**.

## Agentų ataskaitos

**Kam skirta:** skaityti problemas, su kuriomis DI asistentas susidūrė dirbdamas kieno nors paskyroje. Kai Monica įrankis nepavyksta, jo trūksta ar jis blogai aprašytas, asistentas gali atsiųsti ataskaitą įrankiu `submit-feedback`.

**Kas įjungia:** niekas. Sritis visada yra ir lieka tuščia, kol asistentas atsiunčia ataskaitą. Ataskaitos lieka jūsų egzemplioriuje ir niekur kitur nesiunčiamos, todėl sritis naudinga visur, kur žmonės prijungia asistentą.

**Ką turi ataskaita:** rūšį (**Klaida**, **Trūkstamas įrankis**, **Neaiškus aprašymas** arba **Patobulinimas**), svarbą (**Blokuoja užduotį**, **Reikia apėjimo būdo** arba **Nedidelė**), **Ko paprašė asmuo** (asistento perfrazuota, be vardų ar seifo duomenų), **Ką agentas bandė**, **Kas nepavyko** ir **Siūlomas sprendimas**, kurio niekas netikrino. Žmogus, kuriam asistentas dirbo, savo žurnale mato vieną eilutę apie tai.

**Ką galite daryti:** filtruoti pagal būseną, **Rūšis** ir **Svarba**. **Naujas** ataskaitą galima perkelti per **Priimti** arba **Atmesti**, priimtą per **Pažymėti kaip ištaisytą** arba **Atmesti**, o ištaisytą ar atmestą per **Atidaryti iš naujo**. **Pridėti pastabą** palieka pastabą kitiems administratoriams. **Kopijuoti kaip Markdown** nukopijuoja visą ataskaitą, pavyzdžiui, kad ją būtų galima įklijuoti į issue.

## Pakeitimų žurnalo atsiliepimai

**Kam skirta:** skaityti komentarus ir balsus, kuriuos žmonės palieka skiltyje „Naujienos“, Monica atliktų pakeitimų sąraše.

**Kas įjungia:** `MONICA_CHANGELOG_ENABLED=true`, pagal numatytąją reikšmę išjungta, arba tas pats nustatymas skiltyje **Naujienos** ekrane **Egzemplioriaus nustatymai** (žr. @doc(admin.configuration)). Kol išjungta, skilties „Naujienos“, jos nuorodos ir šios srities nėra. Komentarai ir balsai išsaugomi. Jie lieka jūsų egzemplioriuje, todėl įjungti prasminga tik tada, kai norite išgirsti jį naudojančius žmones.

**Ką galite daryti:**

- **Peržiūrėti.** Nauji komentarai laukia skiltyje **Peržiūrėti**, kol pasirinksite **Pažymėti kaip peržiūrėtą**. Kiti rodiniai yra **Privatus**, **Paslėpta** ir **Visi komentarai**.
- **Atsakyti.** Atsakymas į viešą komentarą rodomas po juo visiems, pasirašytas jūsų vardu ir su ženklu **Administratorius**. Atsakymas į privatų komentarą išsiunčiamas jo autoriui el. paštu, ir daugiau jo niekas nemato. Atsakius komentaras taip pat pažymimas kaip peržiūrėtas.
- **Slėpti.** **Slėpti skiltyje „Naujienos“** nuima viešą komentarą nuo puslapio visiems, išskyrus jo autorių. **Rodyti vėl** jį grąžina. Paslėpus komentarą jis taip pat pažymimas kaip peržiūrėtas. Privataus komentaro slėpti negalima, nes jo niekas kitas nemato.
- **Skaityti balsus.** **Balsai** išvardija per pastarąsias 30 dienų paskelbtus pakeitimus ir kiek žmonių kiekvieną mėgsta ar nemėgsta.

## Atsiskaitymai

**Kam skirta:** patikrinti, ar egzempliorius, parduodantis prieigą, gali priimti mokėjimą per Stripe. Tai prasminga monicahq.com, o ne įprastame savarankiškai talpinamame egzemplioriuje.

**Kas įjungia:** sritis rodoma visada. Kai `MONICA_SELF_HOSTED` yra true, o tai nustato pavyzdinis aplinkos failas, ekrane tik parašyta **Šis egzempliorius nepriima mokėjimų, todėl apie Stripe nėra ką rodyti.** Ta reikšmė nustatoma aplinkoje ir ekrane **Egzemplioriaus nustatymai** ji tik skaitoma. Be to kintamojo Monica elgiasi kaip egzempliorius, parduodantis prieigą.

**Ką rodo kitu atveju:**

- **Kas parduodama.** Kiekvienas pasiūlymas ir jo suma kiekviena valiuta, perskaityti iš Stripe. Egzempliorius šį katalogą iš naujo perskaito kartą per valandą. **Dar kartą perskaityti katalogą** perskaito jį iš karto, todėl Stripe pakeista kaina pasiekia kiekvieną kainų ekraną nelaukiant.
- **Patvirtinimai iš Stripe.** Ar Stripe turi įjungtą šio egzemplioriaus galinį tašką, kurių patvirtinimų jis nesiunčia ir kiek jų atkeliavo per pastarąsias 7 ir 30 dienų.
- **Ką atneša atsiskaitymai.** Kiek paskyrų turi visą prieigą ir per ką, prenumeratų, grąžinimų ir ginčų būsena per pastarąsias 30 dienų ir mokėjimai pagal mėnesį.

**Tikrinti dar kartą** dar kartą paleidžia visą patikrą.

## Kiti žingsniai

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
