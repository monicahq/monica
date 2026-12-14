---
id: admin.flags
title: Įjunkite ir išjunkite vėliavėles
description: Sužinokite, kas yra vėliavėlė, ir įjunkite ar išjunkite ją visoms paskyroms arba vienai paskyrai iš administravimo erdvės ar komandinės eilutės.
slug: veliaveles
section: paleiskite-savo-egzemplioriu
last_updated: 2026-12-05
---

# Įjunkite ir išjunkite vėliavėles

Vėliavėlė slepia dar kuriamą galimybę, kol ją įjungiate. Šis puslapis paaiškina, kas yra vėliavėlės ir kaip vieną perjungti visiems arba vienai paskyrai.

*Egzemplioriaus administratoriams.*

## Kas yra vėliavėlė

Kai kurios Monica dalys išleidžiamos dar nebaigtos. Kiekviena jų yra už vėliavėlės, o vėliavėlė išjungta, kol administratorius jos neįjungia. Galimybę galite pirmiausia išbandyti savo paskyroje, o kai ja pasitikėsite, duoti visiems.

:::note
Naujame egzemplioriuje kiekviena vėliavėlė, išskyrus `mcp-server`, išjungta kiekvienai paskyrai. Galimybių už kitų vėliavėlių jūsų egzemplioriuje nėra niekam, kol jų neįjungiate.
:::

Vėliavėlė susijusi tik su pasirengimu ir niekuo daugiau. Ji niekada nepriklauso nuo plano ir savarankiškai talpinamame egzemplioriuje veikia taip pat kaip bet kur kitur.

Vėliavėlės laikinos. Kai galimybė baigta, nauja Monica versija ją duoda visiems ir jos vėliavėlė išnyksta. Todėl sąrašas keičiasi nuo vienos versijos prie kitos ir gali būti tuščias. Rašant tai jame yra tokie pavadinimai kaip `groups`, `carddav` ir `vcard-export`. Laikykite juos tik pavyzdžiais.

## Ką žmonės mato, kai vėliavėlė išjungta

Žmogus, kuriam vėliavėlė išjungta, nemato nieko iš tos galimybės: nei meniu įrašo, nei mygtuko, nei puslapio. Monica jos nerodo net išblukintos.

Vėliavėlės išjungimas nieko neištrina. Viskas, ką žmonės su ta galimybe sukūrė, išsaugoma ir sugrįžta, kai vėliavėlė vėl įjungiama.

## Atidarykite ekraną Funkcijų vėliavėlės

Viršutinėje juostoje pasirinkite **Administravimo erdvė**, tada šoninėje juostoje, skiltyje **Sistema**, pasirinkite **Funkcijų vėliavėlės**.

Ekrane kiekviena vėliavėlė išvardyta pagal pavadinimą. Po pavadinimu eilutė, pavyzdžiui, „Įjungta 3 iš 12 paskyrų“, sako, kiek paskyrų ją turi. Ženklelis sako **Įjungta visoms paskyroms** arba **Išjungta visoms paskyroms**. Jei ekrane parašyta **Nedeklaruota nė viena vėliavėlė**, kiekviena jūsų egzemplioriaus galimybė jau prieinama visiems.

## Perjunkite vėliavėlę visoms paskyroms

::::steps
:::step title="Pasirinkite vėliavėlę"
Šalia vėliavėlės pasirinkite **Įjungti visoms paskyroms**.
:::

:::step title="Perskaitykite, ką tai daro"
Kortelė sako, kas netrukus nutiks. Pasirinkite **Įjungti ją**.
:::

:::step title="Patvirtinkite, kad tai jūs"
Įveskite slaptažodį, naudokite prieigos raktą, jei jį turite, arba pasirinkite **Atsiųsti man patvirtinimo nuorodą**. Kurį laiką jūsų daugiau neklausia.
:::
::::

Galimybė kiekvienai paskyrai atsiranda nuo kito puslapio, kurį kiekvienas žmogus atidaro. Vėliau sukurtos paskyros ją taip pat turi.

Norėdami tai atšaukti, pasirinkite **Išjungti visoms paskyroms**, tada **Išjungti ją**.

:::warning
Vėliavėlės išjungimas visoms paskyroms pašalina galimybę visiems iš karto, nuo kito jų atidaromo puslapio. Jų duomenys išsaugomi, bet jie jų nepasieks, kol vėliavėlė vėl neįjungta.
:::

## Perjunkite vėliavėlę vienai paskyrai

Tarkime, Rachel Green paprašė išbandyti galimybę anksčiau už visus.

Šoninėje juostoje atidarykite **Paskyros** ir pasirinkite jos paskyrą (žr. @doc(admin.accounts)). Skiltyje **Funkcijų vėliavėlės** kiekviena vėliavėlė šiai paskyrai rodo **Įjungta** arba **Išjungta**. Pasirinkite **Įjungti** arba **Išjungti**. Pakeitimas įsigalioja iš karto, ir šis neprašo slaptažodžio.

Nuoroda **Vėliavėlės visoms paskyroms** toje skiltyje grąžina į pagrindinį ekraną.

## Paskutinis perjungimas laimi

Vienai paskyrai perjungta vėliavėlė galioja tik tai paskyrai, kol kas nors vėliavėlės neperjungia visoms paskyroms. Perjungimas visoms paskyroms pakeičia kiekvieną vienai paskyrai padarytą pasirinkimą, bet kuria kryptimi.

Pavyzdžiui, įjungiate `groups` Rachel, tada išjungiate visoms paskyroms. Rachel ją taip pat praranda. Vėl ją įjungus Rachel, ją turi tik ji viena.

## Iš komandinės eilutės

Dvi komandos tą patį daro iš serverio terminalo. Jos neprašo slaptažodžio.

`monica:list-flags` parodo kiekvieną vėliavėlę, ar ji įjungta visoms paskyroms ir kiek paskyrų ją turi:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Tikrame egzemplioriuje vėliavėlių išvardyta daugiau nei šiame sutrumpintame pavyzdyje. Kai vėliavėlių nėra visai, komanda atsako `No flag is declared.`

`monica:switch-flag` priima vėliavėlės pavadinimą, tada `on` arba `off`, tada lygiai vieną iš dviejų parinkčių: `--email=` su žmogaus, kurio paskyrą turite omenyje, adresu arba `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

Komanda atsisako vėliavėlės, kurios nėra, adreso, kurio egzemplioriuje niekas nenaudoja, kitokios būsenos nei `on` ar `off` ir iškvietimo su abiem parinktimis arba be jų. Adresas lyginamas nepaisant didžiųjų raidžių.

## MCP serverio jungiklis

Viena vėliavėlė kitokia: `mcp-server`. Ji nelaukia, kol bus baigta. Ji įjungta nuo pat pradžių ir sąraše lieka visam laikui. Tai jūsų būdas atšaukti MCP serverį, per kurį DI asistentai pasiekia paskyrą (žr. @doc(security.assistants)), vienai paskyrai ar visiems.

Kai ji paskyrai išjungta, asistentai tos paskyros nebegali pasiekti, naujo asistento prijungti negalima, o puslapių apie MCP serverį nelieka. Jau prijungti asistentai išsaugomi, o žmogus savo saugumo nustatymuose mato, kad MCP serveris kol kas nepasiekiamas.

## Kas įrašoma

Kiekvienas perjungimas įrašomas į **Administratorių žurnalas** su vėliavėlės pavadinimu, o vienai paskyrai ir su žmogaus vardu. Perjungimas, atliktas iš komandinės eilutės, ten taip pat įrašomas.

## Kiti žingsniai

- @doc(admin.accounts), kad atidarytumėte paskyrą ir pamatytumėte jos vėliavėles.
- @doc(admin.configuration) nustatymams, kurie nėra vėliavėlės.
- @doc(admin.overview), kad sužinotumėte apie likusią administravimo erdvę.
