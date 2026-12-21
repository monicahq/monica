---
id: templates.import-export
title: Bendrinkite šabloną kaip failą
description: Eksportuokite šabloną ar vieną skyrių kaip failą ir importuokite jį į kitą paskyrą ar egzempliorių.
slug: bendrinkite-sablona-kaip-faila
section: sablonai-ir-pritaikymas
last_updated: 2026-12-20
---

# Bendrinkite šabloną kaip failą

Eksportuokite šabloną ar atskirą skyrių kaip failą ir importuokite jį į kitą paskyrą, monicahq.com ar bet kuriame kitame egzemplioriuje. Naudokite tai, norėdami perkelti sukurtą šabloną į naują paskyrą, atiduoti jį vienam žmogui arba išsaugoti struktūros, kurią tvarkėte ilgai, kopiją.

## Ką turi failas

Failas turi tik struktūrą: kiekvieną lapą, skyrių ir lauką jūsų nustatyta tvarka bei verčių sąrašus, iš kurių laukai renkasi. Jame niekada nėra kontaktų, pastabų, priminimų, failų ar nuotraukų. Laukas **Pravardė** eksportuojamas, o jame užrašytos pravardės ne.

:::note
Etiketės keliauja. Jei lauką pavadinote kieno nors vardu, pervardykite jį, prieš failui išvykstant.
:::

## Šablono eksportavimas

Eksportuoti galima tik šabloną, turintį paskelbtą versiją.

::::steps
:::step title="Atidarykite bendrinimo ekraną"
Nustatymuose atidarykite šabloną, tada atidarykite **Sukurti naują versiją** meniu ir pasirinkite **Bendrinti prekyvietėje**, kuris rodomas kaip **Eksportuoti šabloną**, kai prekyvietė jūsų paskyroje neatidaryta. Ekranas **Bendrinti Draugai**, su jūsų šablono pavadinimu, siūlo du bendrinimo būdus.
:::

:::step title="Atidarykite failą"
Skiltyje **Eksportuoti failą** pasirinkite **Pamatyti, kas yra vidury**, kad pirma perskaitytumėte failą, arba **Eksportuoti šabloną**, kad iškart prie jo pereitumėte.

::screenshot{label="Paprasto kontakto bendrinimo ekranas su skiltimis Eksportuoti failą, Paskelbti prekyvietėje ir Kas niekada nepalieka, bet kuriuo atveju" src="1-settings.templateShare.index.webp"}
:::

:::step title="Išsaugokite"
Pasirinkite **Atsisiųsti failą**, kad jį išsaugotumėte, arba **Kopijuoti į iškarpinę**.
:::
::::

Failas yra JSON failas, pavadintas pagal šabloną ir jo versiją, pavyzdžiui, `draugai-v1.json`.

## Vieno skyriaus eksportavimas

Paskelbtas skyrius gali keliauti pats, kad būtų pridėtas prie kieno nors jau turimo šablono. Kūrėjuje prie skyriaus pasirinkite **Bendrinti šį skyrių**, tada eksportuokite jį taip pat.

## Šablono importavimas

::::steps
:::step title="Atidarykite importavimo ekraną"
Skiltyje **Šablonai** pasirinkite **Importuoti failą**.
:::

:::step title="Įklijuokite failą"
Atidarykite `.json` failą teksto redaktoriuje, nukopijuokite visą jį ir įklijuokite į **Failas**, įskaitant išorinius riestinius skliaustus.

::screenshot{label="Ekranas Importuoti šabloną su langeliu failui įklijuoti ir mygtuku Patikrinti šį failą" src="2-settings.templateImport.new.webp"}
:::

:::step title="Patikrinkite"
Pasirinkite **Patikrinti šį failą**. Monica perskaito jį nieko neimportuodama ir parašo arba **Šį failą galima importuoti**, nurodydama pavadinimą, kurį jis gaus, savo struktūrą ir verčių sąrašus, kuriuos atsineša, arba **Šio failo importuoti negalima**, nurodydama priežastį.
:::

:::step title="Importuokite"
Pasirinkite **Importuoti kaip juodraštį**.
:::
::::

Monica parašo **Šablonas importuotas.** Jis atkeliauja kaip juodraštis, ir nieko kontaktui nesiūloma, kol jo nepaskelbiate, kaip parodo @doc(templates.change). Importavimas niekada neliečia jau turimo kontakto.

## Kai failas susiduria su tuo, ką jau turite

- **Pavadinimas** paliekamas toks, koks yra, net jei jau turite šabloną tokiu pavadinimu. Trumpasis pavadinimas gauna pridėtą skaičių, jei jis užimtas, pavyzdžiui, `draugai-2`.
- **Verčių sąrašas**, kurį jau turite, su tuo pačiu raktu, naudojamas pakartotinai, užuot sukūrus du kartus.
- **Profilio rūšis**, kurią jau turite, naudojama pakartotinai. Trūkstama sukuriama.
- **Skyriai** visada sukuriami nauji.

## Vieno skyriaus importavimas

Skyrius importuojamas į juodraščio lapą. Atidarykite juodraštį kūrėjuje, eikite į lapą, kuriam jis priklauso, ir pasirinkite **Importuoti skyrių**. Likusi dalis veikia kaip šablono: įklijuokite, patikrinkite, tada **Įdėti į šį lapą**. Jis atsiduria lapo gale.

## Kiti žingsniai

- Apie bendrinimą su visais skaitykite @doc(marketplace.overview).
