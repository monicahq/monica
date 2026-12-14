---
id: admin.accounts
title: Tvarkykite paskyras
description: Suraskite paskyrą administravimo erdvėje, pakeiskite jos saugyklos ribą ar neterminuotą prieigą, neleiskite savininkui prisijungti, perjunkite jai vėliavėlę arba ištrinkite ją visam laikui.
slug: tvarkykite-paskyras
section: paleiskite-savo-egzemplioriu
last_updated: 2026-12-05
---

# Tvarkykite paskyras

Iš administravimo erdvės galite surasti bet kurią savo egzemplioriaus paskyrą ir ją tvarkyti. Šis puslapis aprašo kiekvieną dalyką, kurį galite daryti, ir ką jis pakeičia žmogui, kuriam paskyra priklauso.

*Egzemplioriaus administratoriams.*

Matote, kas yra paskyra, bet niekada nematote, kas jos seifuose. @doc(admin.overview) paaiškina tą ribą. Viskas, ką čia darote, įrašoma į administratorių žurnalą jūsų vardu.

## Suraskite paskyrą

Administravimo erdvėje pasirinkite **Paskyros**. Sąraše rodoma kiekviena paskyra, naujausios pirmiau, pagal numatytąją reikšmę po 20 viename puslapyje. Kiekvienoje eilutėje yra žmogaus vardas ir adresas, prisijungimo diena ir „išjungta“ ar „ištrinta“, kai tai taikoma.

Laukelyje **Adresas arba vardas** įveskite adreso ar vardo dalį, tada pasirinkite **Ieškoti**. Sąrašą galite susiaurinti dar labiau:

- **Būsena**: paskyros, kurios gali prisijungti, išjungtos paskyros, tos, kurių žmogus ištrintas, arba tos, kuriose nieko nėra.
- **Prisijungė**: paskutinės 7 dienos, 30 dienų ar 12 mėnesių.
- **Vėliavėlė**: paskyros, kuriose įjungta tam tikra vėliavėlė.
- **Prieiga**: kaip paskyra turi visą produktą. Šio filtro nėra savarankiškai talpinamame egzemplioriuje, kuris niekam neskaito mokesčio.

**Išvalyti** grąžina visą sąrašą. Pasirinkite vardą, kad atidarytumėte paskyrą.

## Perskaitykite paskyros puslapį

**Paskyra** rodo, kada ji sukurta, kiek seifų ir kontaktų ji turi ir kur veikia. **Žmogus** rodo jo vardą, adresą ir ar jis patvirtintas, kaip jis prisijungia, ar įjungtas dviejų veiksnių tapatybės nustatymas ir kada jis paskutinį kartą prisijungė.

Egzemplioriuje, kuris skaičiuoja mokesčius, skydelis **Atsiskaitymai** prideda tai, už ką paskyra moka. Savarankiškai talpinamas egzempliorius jo nerodo.

:::note
Egzempliorius laikomas savarankiškai talpinamu tik tada, kai `MONICA_SELF_HOSTED` įjungtas, o numatytoji reikšmė yra išjungta. Kol jo neįjungsite, jūsų egzempliorius skaičiuoja saugyklą ir rodo atsiskaitymo ekranus. Žr. @doc(hosting.configuration).
:::

Kai paskyra yra jūsų pačių, pranešimas tai nurodo. Savo saugyklos ribą ir neterminuotą prieigą keisti galite, bet iš čia negalite savęs išjungti ar ištrinti.

## Pakeiskite saugyklos ribą

Skiltyje **Ribos ir prieiga** eilutė **Saugojimas** rodo, kiek paskyroje laikoma, ir jos ribą, jei ji yra.

::::steps
:::step title="Atidarykite formą"
Pasirinkite **Pakeisti ribą**.
:::

:::step title="Įveskite ribą"
Naują ribą įveskite laukelyje **Riba baitais**. Palikite jį tuščią, jei ribos nenorite visai.
:::

:::step title="Išsaugokite"
Pasirinkite **Išsaugoti ribą**.
:::
::::

Riba, mažesnė už tai, kas paskyroje jau laikoma, nieko neištrina. Ji atmeta kitą įkėlimą, kol paskyra vėl neatsiduria po riba. @doc(reference.limits) išvardija ribas, su kuriomis paskyra prasideda.

Savarankiškai talpinamame egzemplioriuje jokia paskyra neskaičiuojama. Eilutėje parašyta „be ribos“, ir nors mygtukas yra, išsaugotas skaičius netaikomas.

## Suteikite arba atšaukite neterminuotą prieigą

Neterminuota prieiga suteikia paskyrai visą produktą be mokėjimo ir be sąskaitos, tarsi vienkartinis pirkimas būtų padarytas.

Eilutėje **Neterminuota prieiga** pasirinkite **Suteikti neterminuotą prieigą**, tada **Suteikti**. Ji įsigalioja iš karto.

Norėdami ją atimti, pasirinkite **Atšaukti neterminuotą prieigą**, tada **Atšaukti**. Paskyra grįžta į nemokamą planą. Jei prieiga buvo nupirkta, užsakymas lieka įraše, pažymėtas kaip grąžintas. Niekas neištrinama.

Savarankiškai talpinamame egzemplioriuje nemokamo plano ribos netaikomos nė vienam, todėl mygtukai yra, bet suteikimas žmogui nieko nekeičia.

## Išjunkite paskyrą

Išjungimas neleidžia žmogui naudotis Monica, nieko neištrindamas. Naudokite jį, kai reikia ką nors neįleisti ir galbūt vėliau vėl įleisti.

:::warning
Išjungimas iškart užkerta žmogui kelią, kiekviename įrenginyje ir per kiekvieną raktą. Niekas neištrinama, o jį bet kada galite atšaukti.
:::

Skiltyje **Išjungti šią paskyrą** pasirinkite **Išjungti paskyrą**, tada **Išjungti šį žmogų**. Nuo tos akimirkos:

- Jis negali prisijungti nei su slaptažodžiu, nei per el. paštu atsiųstą nuorodą, nei su prieigos raktu, nei per tokį tiekėją kaip Google.
- Jo atidaryta sesija nutrūksta kitu paspaudimu ir nukreipia į prisijungimo puslapį.
- Jo @doc(security.api-keys, "API raktai") atmetami. Tai apima ir įrenginius, sinchronizuojančius kontaktus per CardDAV, nes jie naudoja API raktą.
- Jo @doc(security.assistants, "prijungti asistentai") ir @doc(security.mobile-app, "mobilioji programėlė") atmetami.

Jo seifai, kontaktai, API raktai ir jungtys lieka savo vietoje. Nė vienas neatšaukiamas.

Norėdami tai atšaukti, atidarykite paskyrą, pasirinkite **Vėl įjungti paskyrą**, tada **Vėl įjungti šį žmogų**. Jis vėl gali prisijungti, o jo raktai ir jungtys veikia kaip anksčiau.

## Perjunkite vėliavėlę vienai paskyrai

Paskyros puslapio skiltyje **Funkcijų vėliavėlės** išvardyta kiekviena vėliavėlė su **Įjungti** arba **Išjungti**. Čia perjungta vėliavėlė galioja tik šiai paskyrai, kol kas nors jos neperjungia visoms paskyroms. @doc(admin.flags) paaiškina, kam skirtos vėliavėlės.

## Ištrinkite paskyrą

Ištrynimas pašalina paskyrą ir viską joje: kiekvieną seifą, kontaktą, joje laikytą failą, API raktą ir sesiją. Egzemplioriuje, kuris skaičiuoja mokesčius, veikianti prenumerata pirmiausia sustabdoma, o jau apmokėtos dienos negrąžinamos.

Galite ištrinti bet kurią paskyrą, išskyrus savo. Norėdami ištrinti savo, žr. @doc(account.delete).

:::warning
Paskyros ištrynimo atšaukti negalima. Po to nieko atkurti negali nei jūs, nei žmogus. Jei tik reikia ką nors neįleisti, verčiau išjunkite paskyrą.
:::

::::steps
:::step title="Atidarykite patvirtinimą"
Paskyros puslapio apačioje, po **Ištrinti šią paskyrą**, pasirinkite **Ištrinti paskyrą**.
:::

:::step title="Įveskite adresą"
Laukelyje **El. pašto adresas** įveskite paskyros adresą tiksliai taip, kaip rodo dialogas, pavyzdžiui, `rachel.green@fortunata.example`. Didžiosios raidės nesvarbios. Kai paskyroje nieko nėra, dialogas vietoj to prašo lauko **Paskyros numeris**.
:::

:::step title="Patvirtinkite"
Pasirinkite **Ištrinti paskyrą**. Monica grąžina jus į sąrašą su pranešimu „Paskyra ištrinta.“
:::
::::

Administratorių žurnale lieka paskyros numeris ir daugiau nieko apie tai, kam ji priklausė. Jei kas nors nepavyksta, pavyzdžiui, Stripe nepasiekiamas prenumeratai sustabdyti, nieko neištrinama, o dialogas liepia bandyti dar kartą.
