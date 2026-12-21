---
id: reference.limits
title: Ribos ir numatytosios reikšmės
description: Pažiūrėkite kiekvieną skaičių, su kuriuo dirba Monica, pavyzdžiui, slaptažodžio ilgį, nuorodų galiojimą ir saugyklą, ir kas gali kiekvieną pakeisti.
slug: ribos-ir-numatytosios-reiksmes
section: zinynas
last_updated: 2026-12-20
---

# Ribos ir numatytosios reikšmės

Kiekvienas skaičius, su kuriuo dirba Monica. **Kas gali tai pakeisti** nurodo, ar jis visur vienodas, ar jį nustato jūsų Monica prižiūrintis asmuo, administratoriaus konfigūracijos ekrane arba egzemplioriaus konfigūracijoje. Kai ekrane ar laiške nurodomas skaičius, būtent jis jums ir taikomas.

## Prisijungimas

| Kas | Numatytoji reikšmė | Kas gali pakeisti |
| --- | --- | --- |
| Slaptažodis | Bent 12 simbolių, su didžiosiomis ir mažosiomis raidėmis, skaitmeniu ir simboliu, ir ne toks, kuris žinomas iš duomenų nutekėjimų. Bent 8 simboliai egzemplioriuje, kuris neveikia gamybos režimu | Nekeičiama |
| Prisiminti mane | 400 dienų | Administratorius |
| Prisijungimo nuoroda | Veikia vieną kartą, 5 minutes | Administratorius, kuris taip pat gali nuorodas išjungti |
| Nuoroda naujam slaptažodžiui pasirinkti | Veikia 60 minučių, viena nauja nuoroda per minutę | Nekeičiama |
| Nuoroda el. pašto adresui patvirtinti | Veikia 60 minučių | Nekeičiama |
| Neteisingi slaptažodžiai prieš pauzę | 5 tam pačiam adresui iš tos pačios vietos | Nekeičiama |
| Nuorodos, naujo slaptažodžio, patvirtinimo ar dviejų veiksnių kodo užklausos | 6 per minutę | Nekeičiama |
| Atkūrimo kodai | 8 kodai po 10 simbolių, kiekvienas vieną kartą | Nekeičiama |
| Patvirtinimas, kad tai jūs, prieš jautrų pakeitimą | Galioja 3 valandas | Egzemplioriaus konfigūracija |

## Nemokamas planas monicahq.com

| Kas | Numatytoji reikšmė | Kas gali pakeisti |
| --- | --- | --- |
| Seifai | 1 | Administratorius |
| Kontaktai, visuose seifuose | 30, neįskaitant dalinių kontaktų ir kontakto, kuris atstovauja jums | Administratorius |
| Saugykla | 100 MB | Administratorius |
| Saugykla su pilna prieiga | 10 GB | Administratorius |

Egzempliorius, kurį kas nors valdo savo serveryje, šių ribų neturi.

## Failai ir nuotraukos

| Kas | Numatytoji reikšmė | Kas gali pakeisti |
| --- | --- | --- |
| Vienas failas | Iki 10 MB | Administratorius |
| Žmogaus ar jūsų pačių nuotrauka | JPEG, PNG arba WebP, iki 5 MB | Nekeičiama |
| Į vaizdo lauką pridėta nuotrauka | Saugoma taip, kaip įkelta. Ją galima sumažinti iki nustatyto dydžio ir išsaugoti kaip WebP | Egzemplioriaus konfigūracija |
| Nuo įrašo atsietas failas | Saugomas 30 dienų, tada pašalinamas | Administratorius |

## Priminimai ir pranešimai

| Kas | Numatytoji reikšmė | Kas gali pakeisti |
| --- | --- | --- |
| Iš anksto suplanuotos datos | 90 dienų | Administratorius |
| Tikrinimas, kas atėjo laikas | Kas 5 minutes | Nekeičiama |
| Bandymai pateikti pranešimą | 3 | Administratorius |
| Nesėkmės prieš išjungiant kanalą | 5 iš eilės | Administratorius |
| Kodas telefono numeriui įrodyti | 6 skaitmenys, galioja 10 minučių, 5 bandymai, 3 siuntimai | Egzemplioriaus konfigūracija |
| Programoje saugomi pranešimai | 12 mėnesių | Administratorius |
| Pasikartojančio priminimo tarpas | Iki 99 savaičių, mėnesių ar metų | Nekeičiama |

## Bendrinimas

| Kas | Numatytoji reikšmė | Kas gali pakeisti |
| --- | --- | --- |
| Kada bendrinimo nuoroda nustoja veikti | Po 7 dienų, po 30 dienų, po 3 mėnesių arba niekada | Nekeičiama |
| Bendrinimo nuorodos apsilankymai | Saugomi visam laikui | Egzemplioriaus konfigūracija |

## Scenarijai, telefonai ir asistentai

| Kas | Numatytoji reikšmė | Kas gali pakeisti |
| --- | --- | --- |
| API ir telefono sinchronizavimo užklausos | 60 per minutę vienam žmogui, bendrai | Nekeičiama |
| DI asistento užklausos | 60 per minutę kiekvienam API raktui ar prijungtam asistentui monicahq.com, kito žmogaus valdomame egzemplioriuje be ribos | Egzemplioriaus konfigūracija |
| Elementų viename API puslapyje | 25, daugiausia 100 | Administratorius |
| API raktai | Niekada nepasibaigia | Nekeičiama |

## Kalbos

Monica prieinama 33 kalbomis. Žr. @doc(account.preferences).
