---
id: concepts.privacy
title: Ką Monica saugo ir kas tai mato
description: Pažiūrėkite, ką Monica saugo apie jus ir jūsų kontaktus, ką administratoriai gali ir ko negali matyti ir kas palieka jūsų paskyrą.
slug: privatumas
section: jusu-paskyra-ir-sauga
last_updated: 2026-11-27
---

# Ką Monica saugo ir kas tai mato

Kas saugoma apie jus ir jūsų įrašomus žmones ir kas tai gali pasiekti.

## Jūsų paskyra priklauso tik jums

Paskyroje yra vienas žmogus. Niekas kitas į ją neprisijungia ir niekas neprisijungia prie jūsų seifų. Apie žmones, apie kuriuos rašote, niekada nepranešama, ir jie neturi prieigos prie to, ką parašėte. @doc(concepts.model) paaiškina šią mintį.

## Ką mato jūsų Monica administratorius

Kiekvienas Monica egzempliorius, įskaitant monicahq.com, turi administratorius, kurie ja rūpinasi: jos paskyromis, saugykla ir nustatymais. Jų ekranuose rodoma, kas yra paskyra, bet niekada tai, kas yra jos seifų viduje:

- **Jie mato:** jūsų vardą ir el. pašto adresą, kada paskyra sukurta ir kada į ją paskutinį kartą prisijungta, kaip prisijungiate ir ar įjungtas dviejų veiksnių tapatybės nustatymas, kiek turite seifų ir kontaktų ir kiek saugyklos naudojate.
- **Per savo ekranus niekada nemato:** jūsų kontaktų, to, ką apie juos rašėte, jūsų priminimų ar failų.

Prie jūsų paskyros prijungtas asistentas taip pat gali nusiųsti administratoriams pranešimą apie įrankį, kuris neveikė. Jo prašoma praleisti jūsų seifų detales, bet ką jis parašo, lemia pats asistentas. Žr. @doc(security.assistants).

Tai, ką administratorius padaro paskyrai, pavyzdžiui, ją išjungia, įrašoma prie jo vardo. Administratorius taip pat gali ištrinti paskyrą ir viską, kas joje yra, dažniausiai todėl, kad jos savininkas to paprašė palaikymo. To įraše lieka paskyros numeris ir nieko daugiau apie jus.

## Kas palieka jūsų paskyrą, ir tik jums pasirinkus

- **Bendrinimo nuoroda** parodo vieną kontaktą, su tuo, ką pasirinkote, kiekvienam, kas ją turi. @doc(sharing.what-a-link-shows) išvardija tiksliai ką.
- **vCard faile** yra vienas kontaktas, įskaitant laukus, pažymėtus jautriais. Žr. @doc(export.vcard).
- **API raktas ar prijungtas asistentas** veikia jūsų vardu, su jūsų prieiga. Žr. @doc(integrations.overview).

## Laukai, pažymėti jautriais

Šablone jautriu pažymėtas laukas ekrane paslėptas, kol jo neatskleidžiate. Į bendrinimo nuorodas jis neįtraukiamas, nebent jį įtraukiate, telefono adresų knygoje nerodomas, nebent raktas leidžia, ir praleidžiamas žmonių sąrašo stulpeliuose. Tai ne užraktas: bet kas, prisijungęs prie jūsų paskyros, gali jį atskleisti.

## Kaip saugomos paslaptys

- **Jūsų slaptažodis** saugomas negrįžtamai užkoduotas, todėl jo negalima nuskaityti, net administratoriui.
- **Jūsų dviejų veiksnių susiejimas ir atkūrimo kodai** saugomi užšifruoti.
- **Prisijungimo nuorodos, bendrinimo nuorodos ir API raktai** saugomi negrįžtamai užkoduoti. Todėl Monica kiekvieną raktą ir kiekvieną bendrinimo nuorodą parodo tik vieną kartą.

## Ką Monica įrašo apie jus

Jūsų @doc(account.logs, "žurnalai") saugo kiekvieną veiksmą jūsų paskyroje su jo laiku ir interneto adresu bei kiekvieno jums išsiųsto laiško kopiją, be jo nuorodų. Juos galite skaityti bet kada. Jie ištrinami kartu su paskyra.

## Kas atsakingas

Paslaugą monicahq.com valdome mes, ir galioja mūsų [sąlygos](https://monicahq.com/terms) ir [privatumo politika](https://monicahq.com/privacy). Egzemplioriuje, kurį kas nors valdo savo serveryje, jūsų duomenis turi tas žmogus ir jis sprendžia, kaip jie saugomi ir atsarginiu būdu kopijuojami.
