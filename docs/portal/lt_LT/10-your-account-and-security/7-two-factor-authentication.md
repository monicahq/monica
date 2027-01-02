---
id: security.two-factor
title: Dviejų veiksnių tapatybės nustatymo įjungimas
description: Prie prisijungimo pridėkite šešių skaitmenų kodą iš tapatybės nustatymo programos, kad pavogtas slaptažodis vienas negalėtų atidaryti jūsų paskyros.
slug: dvieju-veiksniu-tapatybes-nustatymas
section: jusu-paskyra-ir-sauga
last_updated: 2026-12-20
---

# Dviejų veiksnių tapatybės nustatymo įjungimas

Slaptažodį galima atspėti, pakartotinai naudoti ar pavogti. Kai įjungtas dviejų veiksnių tapatybės nustatymas, Monica papildomai prašo šešių skaitmenų kodo iš telefono programos. Šis kodas keičiasi kas trisdešimt sekundžių ir negali būti paimtas iš tolo. Kas sužinotų jūsų slaptažodį, vis tiek negalėtų prisijungti be jūsų telefono.

Jums reikia tapatybės nustatymo programos telefone, tinka bet kuri programa. Saugos raktas atlieka tą patį darbą be kodo, kaip paaiškinta toliau.

## Įjunkite

::::steps
:::step title="Atidarykite saugumo nustatymus"
Atidarykite nustatymus ir pasirinkite **Saugumas ir prieiga**. Skiltyje **Prisijungimas** atidarykite **Dviejų veiksnių tapatybės nustatymas**, o šalia **Tapatybės nustatymo programa** pasirinkite **Įjungti**. Monica pirmiausia paprašo patvirtinti, kad tai jūs.

::screenshot{label="Saugumo nustatymų skiltis Dviejų veiksnių tapatybės nustatymas su eilute Tapatybės nustatymo programa ir mygtuku Įjungti" src="1-settings.security.index.webp"}
:::

:::step title="Susiekite programą"
Tapatybės nustatymo programoje pridėkite paskyrą ir nukreipkite kamerą į Monica rodomą kvadratą. Jei kameros neturite, įrašykite raktą, parodytą po užrašu **Neturite kameros? Tada įrašykite tai programoje.**
:::

:::step title="Įrodykite, kad pavyko"
Lauke **Šešių skaitmenų kodas** įrašykite šešis programos rodomus skaitmenis, tada pasirinkite **Įjungti**.
:::

:::step title="Išsaugokite atkūrimo kodus"
Monica parodo aštuonis atkūrimo kodus. Išsaugokite juos dabar: jie rodomi tik vieną kartą. @doc(security.recovery-codes) juos paaiškina.
:::
::::

Jūsų paskyroje nieko nepasikeičia, kol kodas nepriimtas, todėl nustatydami negalite savęs užrakinti. Jei Monica parašo **Šis kodas netinkamas.**, patikrinkite, ar programa rodo dabartinį kodą, ir bandykite dar kartą.

## Prisijungimas, kai tai įjungta

Po slaptažodžio, prisijungimo nuorodos ar išorinės paslaugos Monica parodo **Dar vienas žingsnis**. Lauke **Šešių skaitmenų kodas** įrašykite programos rodomą kodą ir pasirinkite **Patikrinti**.

Po prieigos rakto Monica kodo neprašo, nes prieigos raktas jau įrodo ir tai, kad turite įrenginį, ir tai, kad galite jį atrakinti.

Jei praradote telefoną, tame pačiame lauke įrašykite vieną iš atkūrimo kodų. Kiekvienas veikia vieną kartą.

## Saugos raktas vietoj kodo

Saugos raktą liečiate, o ne renkate kodą: tai mažas USB ar NFC raktas arba jūsų kompiuterio ar telefono pirštų atspaudų skaitytuvas ar ekrano užraktas. Tai antras žingsnis po slaptažodžio, lygiai kaip programa, ir galite naudoti vieną, kitą arba abu.

Skiltyje **Saugumas ir prieiga** atidarykite **Dviejų veiksnių tapatybės nustatymas**, šalia **Saugos raktai** pasirinkite **Pridėti saugos raktą** ir atlikite tai, ko prašo naršyklė. Pirmasis pridėtas raktas įjungia dviejų veiksnių tapatybės nustatymą ir suteikia atkūrimo kodus, kaip ir programa.

Prisijungiant **Dar vienas žingsnis** siūlo **Naudoti saugos raktą arba prieigos raktą**. Kai naršyklė paprašo, palieskite raktą arba atrakinkite įrenginį.

Jei pašalinate paskutinį raktą ir nėra susietos programos, dviejų veiksnių tapatybės nustatymas išsijungia, o atkūrimo kodai nustoja veikti.

Saugos raktas tik prideda žingsnį po slaptažodžio. Prieigos raktas pakeičia slaptažodį ir leidžia prisijungti vienas: @doc(security.passkeys) tai paaiškina.

## Išjunkite

Skiltyje **Saugumas ir prieiga** atidarykite **Dviejų veiksnių tapatybės nustatymas**, pasirinkite **Išjungti**, tada patvirtinkite.

:::warning
Išjungus pamirštamas susiejimas su jūsų programa ir atkūrimo kodai. Vėl prisijungiate vien slaptažodžiu, nebent pridėjote saugos raktą: jo vis tiek prašoma, o atkūrimo kodai toliau veikia. Norėdami įjungti iš naujo, programą susiejate nuo pradžių.
:::

Monica nesiunčia laiško, kai dviejų veiksnių tapatybės nustatymą įjungiate ar išjungiate.
