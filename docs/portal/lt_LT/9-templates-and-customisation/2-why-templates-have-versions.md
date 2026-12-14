---
id: templates.versions
title: Kodėl šablonai turi versijas
description: Sužinokite, kodėl paskelbus naują šablono versiją jūsų kontaktai lieka tokie, kokie buvo, ir kaip jie pasivejami, kai nusprendžiate.
slug: kodel-sablonai-turi-versijas
section: sablonai-ir-pritaikymas
last_updated: 2026-09-29
---

# Kodėl šablonai turi versijas

Kodėl šablono pakeitimas nepakeičia jūsų kontaktų ir kaip jie atnaujinami, kai to norite.

## Šablonas skelbiamas versijomis

Šablonas yra kontakto puslapio forma: jo skirtukai, kiekvieno skirtuko skyriai ir kiekvieno skyriaus laukai. Šią idėją paaiškina @doc(concepts.model).

Šablono niekada nekeičiate vietoje. Dirbate su **juodraščiu**, kurio nenaudoja jokie kontaktai, o kai jis paruoštas, jį **paskelbiate**. Paskelbus ta versija užfiksuojama tiksliai tokia, kokia yra. Kitas pakeitimas pradeda naują juodraštį šalia jos, kuris paskelbtas tampa kita versija.

Šablonas vienu metu turi daugiausiai vieną juodraštį. Jo **Versijų istorija** išvardija kiekvieną versiją, kada ji paskelbta, ką joje yra ir kas pasikeitė nuo ankstesnės.

## Kontaktai lieka savo versijoje

Kiekvienas kontaktas rodo į vieną vieno šablono versiją. Kai paskelbiate 2 versiją, kontaktai, esantys 1 versijoje, joje ir lieka. Jų puslapiai atrodo lygiai taip pat, kaip anksčiau, ir niekas, ką parašėte, nejuda.

Naujas kontaktas pradedamas nuo versijos, kurią jo seifas nurodo kaip numatytąją, ir ji nepasikeičia paskelbus naujesnę. Kad nauji kontaktai pradėtų nuo 2 versijos, pasirinkite ją seifo nustatymuose, kaip parodyta skyriuje @doc(vaults.settings). Jau sukurti kontaktai atnaujinami tik tada, kai juos perkeliate po vieną, naudodami **Taikyti 2 versiją** jų puslapyje. Kaip tai padaryti, parodo @doc(templates.apply-new-version).

Tarkime, paskelbiate savo draugų šablono 2 versiją su nauju skyriumi **Kaip susipažinome**. Rachel, įrašyta pernai, vis dar rodo 1 versiją, kol jai netaikote 2 versijos. Kai seifo nustatymuose pasirenkate 2 versiją, nuo tada pridedami žmonės pradedami nuo jos.

## Kodėl taip veikia

Manome, kad niekas neturi keistis jums nė nepastebėjus. Šabloną dalijasi daug kontaktų, ir jo pakeitimas kitaip vienu metu perstatytų visus jų puslapius, galbūt paslėpdamas tai, kuo pasikliovėte. Versijos paverčia kiekvieną pakeitimą apgalvotu ir leidžia pamatyti jo poveikį vienam žmogui, prieš perkeliant kitus.

## Niekas, ką parašėte, neprarandama

Perkėlimas į kitą versiją niekada neištrina atsakymo:

- **Prieš perkeliant** Monica padaro kontakto momentinę kopiją, todėl kontakto **Versijų istorijoje** galima pamatyti, kokias versijas jis naudojo, ir grąžinti jį į ankstesnę.
- **Atsakymas į lauką, kurio nauja versija nebeturi,** padedamas į šalį, o ne ištrinamas. Jis laukia skiltyje **Atsakymai į klausimus, kurių nebeklausiama** ir pats sugrįžta, jei laukas sugrįžta. Kur rasti šiuos atsakymus, parodo @doc(contacts.edit).

## Kiti žingsniai

- @doc(templates.build-your-own, "Susikurkite savo kontaktų šabloną").
- @doc(templates.apply-new-version, "Perkelkite kontaktą į naują versiją").
