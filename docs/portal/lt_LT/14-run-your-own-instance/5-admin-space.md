---
id: admin.overview
title: Kam skirta administravimo erdvė
description: Sužinokite, ką administratorius gali daryti administravimo erdvėje, ką laiko kiekviena sritis, kas lieka nepasiekiama ir kaip įrašomas kiekvienas veiksmas.
slug: administravimo-erdve
section: paleiskite-savo-egzemplioriu
last_updated: 2026-12-20
---

# Kam skirta administravimo erdvė

Administravimo erdvėje prižiūrite visą egzempliorių: jame esančias paskyras, tai, ką žmonės pateikia, jo nustatymus ir sprendimų įrašą. Šis puslapis paaiškina, ką veikia kiekviena sritis ir ko administratorius negali niekada.

*Egzemplioriaus administratoriams.*

## Egzempliorius, o ne seifai

Kiekvienas Monica naudotojas turi savo paskyrą, o tai, ką jis joje laiko, priklauso tik jam. Administratorius prie savo paskyros turi dar vieną galią: valdyti egzempliorių. Tai vienintelė išplėstinė galia, kurią turi Monica.

Įeinate mygtuku **Administravimo erdvė** viršutinėje juostoje, o atgal į savo paskyrą grįžtate per **Išeiti iš administravimo erdvės**. Kol esate viduje, juosta primena: „Jūs žiūrite į sistemą, o ne į savo paskyrą. Viskas, ką čia pakeisite, galioja kiekvienai sistemos paskyrai.“

Kaip įeiti pirmą kartą, žr. @doc(admin.first-administrator).

## Sritys

Administravimo erdvė atsidaro ties **Apžvalga**. Ji suskaičiuoja, kas egzemplioriuje yra nuo įdiegimo (paskyras, žmones, seifus, kontaktus, saugyklą ir išsiųstus laiškus), kiek prekyvietės pateikimų laukia sprendimo, kiek žmonių neseniai prisijungė ar užsiregistravo ir kas nutiko egzemplioriaus išsiųstiems laiškams: pristatyti, grąžinti, pažymėti kaip šlamštas ar dar kelyje. **Skaičiuoti iš naujo** atnaujina skaičius.

Kitos sritys sugrupuotos pagal tai, ką jose darote.

Skiltyje **Tvarkytinos** yra tai, kas laukia sprendimo:

- **Prekyvietės peržiūra**: šablonai, kuriuos žmonės pateikė @doc(marketplace.overview, "prekyvietei") ir kuriuos jūs patvirtinate arba atmetate. Žr. @doc(admin.moderation).
- **Agentų ataskaitos**: problemos, su kuriomis DI agentai susidūrė dirbdami kieno nors paskyroje, kiekviena su tuo, kas buvo prašyta, ir agento siūlomu sprendimu.
- **Laukiančiųjų sąrašas**: adresai, kuriuos lankytojai paliko, kad lauktų paskyros, kol registracija uždaryta. Įleidus vieną, tam žmogui išsiunčiamas laiškas su nuoroda paskyrai susikurti.

Skiltyje **Žmonės** yra tai, kas yra egzemplioriuje:

- **Paskyros**: suraskite paskyrą, pakeiskite jos ribas, ją išjunkite ar ištrinkite. Žr. @doc(admin.accounts).
- **Administratoriai**: visi, kas gali pasiekti administravimo erdvę, ir vieta tą prieigą suteikti ar atšaukti.

Skiltyje **Sistema** yra tai, kaip egzempliorius veikia:

- **Egzemplioriaus nustatymai**: tai, kas valdo egzempliorių, keičiama neliečiant serverio. Žr. @doc(admin.configuration).
- **Paieškos variklis**: kurį paieškos variklį egzempliorius naudoja, ar jis atsako ir kas yra kiekviename indekse.
- **Atsiskaitymai**: ar egzempliorius gali priimti mokėjimą per Stripe ir ką atsiskaitymai atnešė. Savarankiškai talpinamas egzempliorius mokėjimų nepriima, todėl čia ekranas neturi ką rodyti.
- **Funkcijų vėliavėlės**: galimybės, kurios dar kuriamos, įjungtos visoms paskyroms arba vienai. Žr. @doc(admin.flags).
- **Administratorių žurnalas**: viso to, kas padaryta administravimo erdvėje, įrašas.

@doc(admin.other-areas) aprašo sritis, neturinčias savo puslapio.

## Sritys, kurios atsiranda tik jas įjungus

Dviejų sričių nėra, kol neįjungta galimybė, esanti už jų. Abi pagal numatytąją reikšmę išjungtos.

- **Palaikymo užklausos** atsiranda skiltyje **Tvarkytinos**, kai žmonės gali rašyti administratoriams iš Monica vidaus. Ten perskaitote kiekvieną užklausą ir į ją atsakote. Įjungiama per `MONICA_SUPPORT_ENABLED`.
- **Pakeitimų žurnalo atsiliepimai** atsiranda, kai egzempliorius rodo skiltį „Naujienos“. Juose yra žmonių ten palikti komentarai ir balsai. Įjungiama per `MONICA_CHANGELOG_ENABLED` arba ekrane **Egzemplioriaus nustatymai**.

Kol viena iš jų išjungta, jos ekranai atsako „nerasta“, net administratoriui. @doc(hosting.configuration) išvardija abu nustatymus.

## Ko administratorius negali daryti niekada

Monica žmonėms žada, kad tai, ką jie įrašo apie savo gyvenimą, lieka jų. Administravimo erdvė sukurta aplink tą pažadą.

- Skaityti, kas yra seife. Matote, kas yra paskyra: kas joje, kaip jie prisijungia, kiek seifų ir kontaktų ji turi, kiek saugyklos naudoja. Niekada nematote seife laikomo kontakto, pastabos, lauko ar failo, ir jokiame ekrane nėra nuorodos į jį. Pasiekia jus tik tai, ką žmogus pats pasirinko atsiųsti: palaikymo užklausos tekstas ir failai bei agento ataskaita, kurią agentas suformuluoja be vardų ar seifo duomenų.
- Prisijungti kaip kas nors kitas. Administravimo erdvėje nėra būdo veikti kito asmens vardu ar atidaryti jo paskyros.
- Suteikti prieigą sau arba atimti ją iš savęs. Prieiga ateina iš kito administratoriaus arba iš komandinės eilutės, o atšaukti ją gali tik kitas administratorius.
- Iš čia išjungti ar ištrinti savo paskyrą. Tai apsaugo administratorių nuo atsitiktinio užsirakinimo.
- Keisti įrašą. Nieko iš administratorių žurnalo negalima redaguoti ar pašalinti.

@doc(concepts.privacy) tą pačią ribą paaiškina iš jūsų egzemplioriumi besinaudojančių žmonių pusės.

## Kas gali ją pasiekti

Tik administratorius, galintis prisijungti. Visiems kitiems kiekvienas administravimo erdvės adresas atsako „nerasta“, tarsi jo nebūtų: lankytojui, žmogui su įprasta paskyra ir administratoriui, kurio paskyra išjungta.

Kai kurie pakeitimai pirmiausia prašo patvirtinti, kad tai jūs, slaptažodžiu, prieigos raktu ar el. paštu atsiųsta nuoroda, nes jie paveikia kiekvieną paskyrą: egzemplioriaus nustatymo keitimas, vėliavėlės įjungimas visoms paskyroms ir paieškos indekso perkūrimas.

## Administratorių žurnalas

Kiekvienas administravimo erdvėje atliktas veiksmas įrašomas į skiltį **Administratorių žurnalas**, naujausi pirmiau, nurodant, kas jį atliko ir kada. Įrašai sugrupuoti pagal dieną. Įrašą galite susiaurinti iki vieno administratoriaus, o paskyros puslapyje yra mygtukas **Pamatyti šios paskyros įrašus**, kuris jį susiaurina iki tos paskyros.

Žurnale įrašoma:

- prekyvietės pateikimo patvirtinimas ar atmetimas;
- paskyros išjungimas, vėl įjungimas ar ištrynimas ir jos saugyklos ribos ar neterminuotos prieigos keitimas;
- administratoriaus prieigos suteikimas ar atšaukimas, įskaitant iš komandinės eilutės;
- egzemplioriaus nustatymo keitimas ar grąžinimas ir Telegram boto užregistravimas;
- vėliavėlės perjungimas vienai paskyrai ar visoms paskyroms;
- paieškos indekso perkūrimo pradžia ir Stripe katalogo perskaitymas iš naujo;
- atsakymas į palaikymo užklausą, jos būsenos keitimas ar pastabos prie jos palikimas;
- komentaro skiltyje „Naujienos“ peržiūra, paslėpimas ar atsakymas į jį;
- agento ataskaitos būsenos keitimas ar pastabos prie jos palikimas.

Kai paskyra ištrinama, žurnale lieka jos numeris ir daugiau nieko apie tai, kam ji priklausė.

:::note
Įrašus fone rašo eilės vykdytojas. Jei naujas veiksmas žurnale nepasirodo, patikrinkite, ar vykdytojas veikia.
:::
