---
id: reference.field-types
title: Laukų tipai
description: Pamatykite kiekvieną šablono lauko rūšį, nuo trumpo teksto iki el. pašto adresų ir telefono numerių, ir ką kiekviena saugo.
slug: lauku-tipai
section: zinynas
last_updated: 2026-12-05
---

# Laukų tipai

Kiekviena lauko rūšis, kurią galite pridėti prie šablono, tokiu pavadinimu, kokį rodo kūrėjas. @doc(templates.change) paaiškina, kaip pridėti.

## Laukai, kuriuose laikomas atsakymas

| Tipas | Ką saugo | Pastabos |
| --- | --- | --- |
| **Trumpas tekstas** | Viena teksto eilutė iki jūsų nustatyto ilgio | |
| **Ilgas tekstas** | Kelios eilutės, kai reikia pastraipos | |
| **Skaičius** | Skaičius su savo mažiausia, didžiausia reikšme ir dešimtainėmis dalimis | |
| **Trukmė** | Laiko tarpas, įrašomas minutėmis, o rodomas savaitėmis, dienomis, valandomis ir minutėmis | Nuo vienos minutės iki vienerių metų. Tai, kas kartojasi, pavyzdžiui, vizitas kas tris mėnesius, yra priminimas |
| **Taip arba ne** | Vienas žymimasis langelis | |
| **URL** | Interneto adresas | Patikrinamas prieš išsaugant |
| **El. paštas** | El. pašto adresas ir kam jis skirtas, pavyzdžiui, **Namai** ar **Darbas** | Patikrinamas prieš išsaugant. Gali identifikuoti žmogų, kad būtų pastebėti pasikartojimai |
| **Telefonas** | Telefono numeris, saugomas taip, kaip parašytas, ir kam jis skirtas | Gali identifikuoti žmogų, kad būtų pastebėti pasikartojimai |
| **Adresas** | Gatvė, miestas, pašto kodas ir šalis viename bloke bei kam jis skirtas | |
| **Išskleidžiamasis sąrašas** | Vienas pasirinkimas iš verčių sąrašo, uždarame meniu | Reikia verčių sąrašo |
| **Pasirinkimo mygtukai** | Vienas pasirinkimas iš verčių sąrašo, visi matomi iš karto | Reikia verčių sąrašo. Geriausia, kai pasirinkimų mažiau nei penki |
| **Keli pasirinkimai** | Keli pasirinkimai iš to paties verčių sąrašo | Reikia verčių sąrašo |
| **Data** | Tiksli diena | Gali sukelti priminimą |
| **Pasikartojanti data** | Diena, kuri grįžta kasmet, pavyzdžiui, gimtadienis | Metai gali būti nežinomi. Gali sukelti priminimą |
| **Įrašo ryšys** | Rodyklė į kitą įrašą, pavyzdžiui, augintinio globėją | Pasirenkate, kokios rūšies įrašą ji gali rodyti |
| **Failas** | Bet koks įkėlimas, ribojamas jūsų priimamų failų tipų | Įskaičiuojamas į saugyklą |
| **Vaizdas** | Įkėlimas, rodomas kaip vaizdas įraše. Jis saugomas taip, kaip įkeltas, nebent jūsų Monica prižiūrintis asmuo yra nustatęs dydį: tada už jį didesnė JPEG, PNG ar WebP nuotrauka sumažinama iki jo ir išsaugoma kaip WebP, be EXIF duomenų | Įskaičiuojamas į saugyklą |
| **Profilio fotografija** | Viena nuotrauka, rodoma įrašo viršuje | Įskaičiuojama į saugyklą |

## Laukai, kurie grupuoja ar išdėsto

| Tipas | Ką daro |
| --- | --- |
| **Pasikartojanti grupė** | Laukų grupė, pildoma vėl ir vėl, pavyzdžiui, keli el. paštai ar keli globėjai. Pasikartojanti grupė negali būti kitos pasikartojančios grupės viduje |
| **Antraštė** | Pavadinimas skyriaus viduje |
| **Skiriamoji linija** | Linija tarp dviejų laukų grupių |
| **Pagalbos tekstas** | Pastaba tam, kas pildo skyrių |

## Parinktys, kurias turi kiekvienas laukas

- **Būtina**: be jo skyriaus išsaugoti negalima.
- **Jautru**: paslėpta ekrane, kol neatskleidžiama, ir neįtraukiama į bendrinimo nuorodas, nebent įtraukiama. Žr. @doc(concepts.privacy).
- **Paryškinta**: rodoma įrašo antraštėje, taip pat savo skyriuje.
- **Pagalbos tekstas** ir **Pavyzdinis tekstas**: nurodymai tam, kas jį pildo.

Lauko tipas pridėjus nebekeičiamas. Norėdami jį pakeisti, pašalinkite lauką ir pridėkite kitą.

## Dar neprieinama

Kūrėjas taip pat išvardija tipus, pažymėtus **Vėliau**, kurių dar negalima pasirinkti: **Laisvos žymos**, **Patikslintas ryšys**, **Pinigai**, **Visas vardas**, **Įvertinimas**, **Formatuotas tekstas**, **Spalva**, **Geografinė vieta** ir **Apskaičiuota vertė**.
