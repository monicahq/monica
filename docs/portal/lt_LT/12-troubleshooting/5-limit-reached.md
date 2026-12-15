---
id: troubleshoot.limit-reached
title: Pasiekiau ribą
description: Raskite ribą, kurią Monica įvardija atsisakydama pridėti seifą, kontaktą ar failą, ir pažiūrėkite, ką galite daryti.
slug: pasiekiau-riba
section: triktiu-salinimas
last_updated: 2026-09-29
---

# Pasiekiau ribą

Monica atsisako ką nors pridėti ir įvardija ribą. Dauguma ribų priklauso nemokamam planui monicahq.com. Egzemplioriuje, kurį kas nors paleidžia savo serveryje, jų nėra, išskyrus vieno failo dydį ir užklausų tempą. @doc(reference.limits) išvardija kiekvieną skaičių.

Pasiekus ribą niekas, kas jau yra jūsų paskyroje, nepašalinama. Monica tik atsisako kito pridėjimo.

## Nemokamas planas turi 1 seifą

Bandėte sukurti antrą seifą. Nemokamas planas monicahq.com leidžia vieną. Gaukite pilną prieigą skiltyje **Atsiskaitymai** nustatymuose arba laikykite visus turimame seife. @doc(vaults.introduction) paaiškina, kada antras seifas padeda.

## Nemokamas planas turi 30 kontaktų visuose seifuose

Bandėte pridėti kontaktą virš nemokamo plano ribos. Daliniai kontaktai ir kontaktas, reiškiantis jus, neskaičiuojami. Galite:

- gauti pilną prieigą skiltyje **Atsiskaitymai** nustatymuose;
- vietoj to pridėti žmogų kaip @doc(contacts.add, "dalinį kontaktą"), kai užtenka vardo;
- sujungti du kartus įrašytus žmones, kaip parodo @doc(duplicates.merge).

## Šis failas viršytų paskyrai leidžiamą saugyklą.

Nuotraukos ir failai skaičiuojami į jūsų paskyros saugyklą: 100 MB nemokamame plane ir daugiau su pilna prieiga. Pašalinkite nuotraukas ar failus, kurių nebereikia, arba gaukite pilną prieigą.

## Failas per didelis

Vienas failas pagal nutylėjimą gali būti iki 10 MB, o žmogaus nuotrauka iki 5 MB. Prieš įkeldami sumažinkite failą.

## Per daug užklausų

Scenarijus, telefonas ar asistentas jūsų vardu išsiuntė daugiau nei 60 užklausų per minutę. API ir telefono sinchronizavimas dalijasi šia riba. Palaukite minutę, tada sulėtinkite scenarijų. [API žinynas](/docs/api) paaiškina, kaip riboti užklausų tempą.

## Kai skaičiai kitokie

Tas, kas prižiūri jūsų Monica, gali nustatyti kitas ribas. Tada matoma žinutė nurodo jums taikomą skaičių.
