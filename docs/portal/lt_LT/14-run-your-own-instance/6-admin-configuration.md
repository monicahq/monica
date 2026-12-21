---
id: admin.configuration
title: Keiskite egzemplioriaus nustatymus iš administravimo erdvės
description: Pakeiskite egzemplioriaus nustatymą administravimo erdvėje, grąžinkite jį į diegimo reikšmę, perskaitykite įspėjimus ir užregistruokite Telegram botą.
slug: keiskite-egzemplioriaus-nustatymus
section: paleiskite-savo-egzemplioriu
last_updated: 2026-12-20
---

# Keiskite egzemplioriaus nustatymus iš administravimo erdvės

Ekranas **Egzemplioriaus nustatymai** leidžia keisti egzemplioriaus elgseną be terminalo ir be perkrovimo. Šis puslapis parodo, kaip pakeisti nustatymą, kaip jį grąžinti ir ką ekranas sako pakeliui.

*Egzemplioriaus administratoriams.*

Kiekvienas šio ekrano nustatymas turi ir aplinkos kintamąjį. @doc(hosting.configuration) išvardija juos visus su numatytosiomis reikšmėmis. Ekraną naudokite, kai norite pakeitimo dabar, o aplinką, kai norite, kad jis būtų užrašytas kartu su likusiu diegimu.

## Atidarykite ekraną

Viršutinėje juostoje pasirinkite **Administravimo erdvė**, tada šoninėje juostoje, skiltyje **Sistema**, pasirinkite **Egzemplioriaus nustatymai**. Jei nematote mygtuko **Administravimo erdvė**, dar nesate administratorius: žr. @doc(admin.first-administrator).

Nustatymai surūšiuoti grupėmis: **Šis egzempliorius**, **Paskyros**, **Prisijungimas**, **Prisijungimas per išorinį tiekėją**, **Priminimai ir pranešimai**, **Failai**, **API**, **Naujienos** ir **Išsiunčiamos paslaugos**. Po jomis yra skydelis **Telegram botas** ir, kai jame kas nors yra, **Nebenaudojama**.

## Ką rodo kiekvienas nustatymas

Kiekvienas nustatymas yra viena eilutė su sakiniu, kas juo nusprendžiama, ir laukeliu su reikšme, kurios egzempliorius dabar laikosi. Šalia jų:

- **Aplinkos kintamasis**: kintamojo, kuris pateikia reikšmę, kai čia niekas jos nepakeitė, pavadinimas, pavyzdžiui, `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Grąžinti**: šis mygtukas yra tik tada, kai reikšmė buvo pakeista šiame ekrane. Nustatymas be jo vis dar veikia pagal diegimo reikšmę.
- Sakinys, pavyzdžiui, „Šis egzempliorius įdiegtas su 5. Ta reikšmė nebegalioja.“, kai čia išsaugota reikšmė skiriasi nuo aplinkoje esančios.

## Pakeiskite nustatymą

Tarkime, prisijungimo nuorodos jūsų egzemplioriaus žmonėms nustoja galioti per greitai. Pagal numatytąją reikšmę nuoroda veikia 5 minutes, o jūs norite 15.

::::steps
:::step title="Suraskite nustatymą"
Skiltyje **Prisijungimas** suraskite „Kiek laiko prisijungimo nuoroda lieka tinkama naudoti.“
:::

:::step title="Įveskite naują reikšmę"
Pakeiskite reikšmę į `15`, tada pasirinkite **Išsaugoti**. Nustatymas, kuris yra įjungtas arba išjungtas, vietoj laukelio siūlo **Teigiamas** ir **Nėra**.
:::

:::step title="Patvirtinkite, kad tai jūs"
Kortelė **Patvirtinkite, kad tai jūs** prašo jūsų slaptažodžio. Galite naudoti ir prieigos raktą, jei jį turite, arba pasirinkti **Atsiųsti man patvirtinimo nuorodą**, kad el. paštu gautumėte nuorodą. Kai patvirtinsite, Monica išsaugo nustatymą. Kurį laiką jūsų daugiau neklausia.
:::
::::

Pakeitimas taikomas kiekvienai paskyrai. Jis galioja nuo kito puslapio, kurį kas nors atidaro, o darbas fone jį perima maždaug per minutę. Jau vykstantis darbas baigiamas pagal seną reikšmę.

Monica atmeta reikšmę, kuri neturi prasmės, ir po laukeliu pasako kodėl. Skaičius turi būti sveikasis ir ne mažesnis nei 1. Numatytasis API puslapio dydis negali būti didesnis už didžiausią puslapį, o nemokamos saugyklos riba negali būti didesnė už mokamą.

## Grąžinkite nustatymą

Čia išsaugota reikšmė svarbesnė už aplinkos kintamąjį tol, kol ji saugoma. Aplinkos keitimas to nustatymo neveikia, kol nepašalinate išsaugotos reikšmės.

Norėdami ją pašalinti, pasirinkite **Grąžinti**, tada **Grąžinti** ir patvirtinkite, kad tai jūs. Egzempliorius grįžta prie reikšmės, kurią pateikia jo diegimas, o mygtukas **Grąžinti** dingsta.

## Paslaptys

Paslaptis, pavyzdžiui, jūsų pašto serverio slaptažodis, niekada nerodoma atgal. Laukelis lieka tuščias, o ekranas tik sako „Paslaptis nustatyta. Ji niekada neberodoma.“ arba „Jokia paslaptis nenustatyta.“

Norėdami pakeisti paslaptį, įveskite naująją, pavyzdžiui, `your-new-secret`, ir išsaugokite. Išsaugojus tuščią laukelį paslaptis lieka tokia, kokia buvo. Norėdami atsisakyti čia saugomos paslapties, pasirinkite **Išvalyti**, tada **Išvalyti**. Jei paslaptį pateikia aplinka, egzempliorius vėl naudoja ją.

## Nustatymai, kurių čia pakeisti negalima

Nustatymas, kurio pakeisti negalima, lieka ekrane su priežastimi po juo:

- „Nustato šio egzemplioriaus diegimas.“ Nustatymas aprašo patį diegimą. Ar egzempliorius savarankiškai talpinamas, yra vienintelis tokio pobūdžio nustatymas, ir tai lemia tik aplinka.
- „Neprieinama šiame serveryje, nes jo paketas neįdiegtas.“ Nustatymas priklauso kažkam, kam reikia pasirinktinio paketo: Telegram, tekstinėms žinutėms arba vienam iš išorinių prisijungimo tiekėjų. Pirmiausia įdiekite paketą.

## Įspėjimai prieš rizikingą pakeitimą

Kai kurie pakeitimai ką nors atima. Tokiais atvejais pirmas paspaudimas ties **Išsaugoti** parodo įspėjimą, o norėdami tęsti, dar kartą pasirenkate **Išsaugoti**.

| Pakeitimas | Kas nutinka |
| --- | --- |
| Prisijungimo nuorodų išjungimas | Jau išsiųstos nuorodos nustoja veikti, o kas jas turi, reikia kito būdo prisijungti. |
| Registracijos atvėrimas | Kiekvienas, kas pasiekia egzempliorių, gali susikurti paskyrą, kol vėl jos neuždarote. |
| Atsiliepimų išjungimas | Niekas nebegali dalytis atsiliepimu ar jį redaguoti. |
| Pranešimų laikymas mažiau mėnesių | Senesni pranešimai per kitą valymą pašalinami visam laikui. |
| Neprisegtų failų laikymas mažiau dienų | Seniau atsegti failai gali būti pašalinti, o įrašo atkūrimas jų nebegrąžina. |
| Telegram boto atpažinimo ženklo ar paslapties pakeitimas | Telegram nustoja pasiekti egzempliorių, kol vėl neužregistruojate boto. |

Telegram įspėjimas rodomas tik tada, kai botas užregistruotas ir atnaujintas.

## Telegram boto skydelis

Žmonės prijungia Telegram kalbėdami su botu, o Telegram perduoda jų žodžius tik tada, kai žino jūsų egzemplioriaus adresą. Skydelis **Telegram botas** pasako Telegram tą adresą.

Skydelis rodo, ar botas užregistruotas ir nuo kada, ir **Telegram nurodytas adresas**. Jei po registracijos kas nors pasikeitė (egzemplioriaus adresas, boto atpažinimo ženklas ar paslaptis), jis sako, kad registracija pasenusi, ir prašo užregistruoti iš naujo.

:::note
Telegram reikia paketo `laravel-notification-channels/telegram`, kurio Docker vaizdas neturi. Be jo trys Telegram nustatymai yra tik skaitomi, o skydelio mygtukai nieko nedaro.
:::

1. Skiltyje **Išsiunčiamos paslaugos** išsaugokite savo boto atpažinimo ženklą.
2. Pasirinkite **Sugeneruoti paslaptį**. Monica išsaugo naują atsitiktinę paslaptį, kuria Telegram įrodo savo skambučius. Jos niekada nematote. Jei registracija remiasi dabartine paslaptimi, įspėjimas prašo antrą kartą pasirinkti **Sugeneruoti paslaptį**.
3. Pasirinkite **Užregistruoti Telegram** ir patvirtinkite, kad tai jūs.

Kai **Užregistruoti Telegram** nepasiekiama, skydelis pasako, ko trūksta: „Pirmiausia nustatykite boto atpažinimo ženklą.“, „Pirmiausia nustatykite paslaptį.“ arba kad Telegram kviečia tik HTTPS adresą, kurį gali pasiekti iš interneto. Jei boto adresas tuščias, registracija jį užpildo tuo, ką praneša Telegram.

**Patikrinti per Telegram** nieko nekeičia ir reikalauja tik atpažinimo ženklo. Ji pasako, kur Telegram dabar siunčia žinutes (į šį egzempliorių, kitur ar niekur) ir ar paskutinis pristatymas nepavyko. Paslapties patvirtinti ji negali, nes Telegram nesako, kurią turi.

## Nebenaudojamos reikšmės

Kai naujesnė Monica versija atsisako nustatymo, jam išsaugota reikšmė lieka saugoma, ir jos niekas nebeskaito. Monica ją pasilieka ir išvardija skiltyje **Nebenaudojama** pagal pavadinimą, todėl atnaujinimas niekada tyliai nepašalina jūsų sprendimo.

Norėdami sutvarkyti ekraną, pasirinkite **Pašalinti**, tada **Pašalinti** ir patvirtinkite, kad tai jūs. Tai nekeičia egzemplioriaus elgsenos.

## Kas įrašoma

Kiekvienas pakeitimas, kiekviena grąžinta reikšmė, kiekviena pašalinta reikšmė ir kiekviena boto registracija įrašoma į **Administratorių žurnalas**. Apie paslaptį žurnalas sako, kad ji pasikeitė, bet niekada nesako, kas joje yra.

## Kiti žingsniai

- @doc(hosting.configuration), kad pamatytumėte kiekvieną nustatymą ir jo numatytąją reikšmę.
- @doc(admin.flags), kad išleistumėte galimybę, kuri dar kuriama.
- @doc(admin.overview), kad sužinotumėte apie likusią administravimo erdvę.
