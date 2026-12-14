---
id: hosting.monitoring
title: Egzemplioriaus stebėjimas su Sentry
description: Prijunkite savo Monica prie Sentry, kad matytumėte klaidas, skaičiuotumėte, ką ji daro, ir rastumėte, kur lėtas puslapis praleidžia laiką.
slug: stebejimas
section: zinynas
last_updated: 2026-12-04
---

# Egzemplioriaus stebėjimas su Sentry

Šis puslapis skirtas tam, kas valdo savo Monica. Jei Monica naudojatės monicahq.com, čia nieko nereikia nustatyti.

[Sentry](https://sentry.io) yra stebėjimo paslauga. Kai jūsų Monica žino Sentry projekto adresą, ji ten siunčia trijų rūšių informaciją:

- **Klaidos**, kiekviena su tuo, kas prie jos privedė, kad apie problemą sužinotumėte anksčiau, nei jums pasakys jūsų egzempliorių naudojantys žmonės.
- **Matavimai**, skaičiai to, ką egzempliorius daro: kiek žmonių prisijungė šią savaitę, kiek laiškų išėjo, kaip dažnai asistentas iškvietė įrankį.
- **Profiliai**, kurie parodo, kur lėtas puslapis ar lėta foninė užduotis praleidžia laiką, funkcija po funkcijos.

Nieko iš to nereikia, kad Monica veiktų. Naudokite, kai norite žinoti, kad egzempliorius veikia gerai, neskaitydami jo žurnalų, arba kai kas nors lėta ir norite žinoti kodėl.

## Prijunkite savo egzempliorių

Sukurkite Sentry projektą, Laravel rūšies, ir nukopijuokite adresą, kurį Sentry jam duoda (jis prasideda `https://` ir baigiasi skaičiumi). Tada nustatykite jį savo egzemplioriaus konfigūracijoje:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

Nuo tada klaidos ir matavimai pasiekia Sentry. Palikite adresą tuščią, ir iš jūsų egzemplioriaus nieko nepatenka.

## Nustatymai

| Nustatymas | Ką daro | Numatytoji reikšmė |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | Jūsų Sentry projekto adresas. Kol jis tuščias, nieko nesiunčiama. | Tuščias |
| `SENTRY_ENABLE_METRICS` | Siunčia toliau aprašytus matavimus. Nustatykite `false`, kad liktų klaidos, o skaičiavimai sustotų. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | Užklausų ir užduočių dalis, kurią Sentry seka nuo pradžios iki galo, nuo `0` iki `1`. | Išjungta |
| `SENTRY_PROFILES_SAMPLE_RATE` | Tų sekamų užklausų ir užduočių dalis, kuri taip pat profiliuojama, nuo `0` iki `1`. | Išjungta |

`0.1` reiškia vieną iš dešimties. `1` reiškia visas: tai tinka bandant, bet brangu apkrautame egzemplioriuje.

## Kas matuojama

Kiekvienas matavimas yra skaičius. Sentry parodo, kiek kartų tai įvyko jūsų pasirinktu laikotarpiu, ir leidžia skaidyti skaičių pagal jo atributus.

| Matavimas | Skaičiuojamas, kai | Atributai |
| --- | --- | --- |
| `account.created` | Kas nors sukuria paskyrą | `method`: `password`, `passkey` arba `provider` |
| `account.deleted` | Paskyra ištrinama | `requested_by`: `owner` arba `administrator` |
| `sign_in` | Žmogus prisijungia arba jam atsisakoma | `method`: `password`, `email_link`, `passkey` arba `provider`. `outcome`: `accepted` arba `refused` |
| `email.sent` | Išeina laiškas | `type`: laiško rūšis, pavyzdžiui, `login_failed` ar `new_login`, arba `other` laiškui, kurio Monica nelaiko paskyros žurnale |
| `mcp.tool_called` | Per MCP prijungtas asistentas iškviečia įrankį | `tool`: įrankio pavadinimas arba `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` arba `error` |
| `data.transferred` | Baigiamas paskyros eksportas, paskyros importas ar vCard eksportas | `kind`: `account_export`, `account_import` arba `vcard_export`. `outcome`: `succeeded`, `failed` arba `refused` |

Kelios detalės padeda skaičius skaityti lengviau:

- Prisijungimas su dviejų veiksnių tapatybės nustatymu skaičiuojamas vieną kartą, kai baigiasi antrasis žingsnis.
- Programėlė ar asistentas, naudojantis savo raktą ar jungtį, nėra prisijungimas, todėl neskaičiuojamas.
- Grupės eksportas vCard failais skaičiuojamas po vieną kiekvienai failo kortelei.
- Tai, kas buvo atšaukta nepasibaigus dėl klaidos, neskaičiuojama kaip padaryta.

Užklausos, duomenų bazės užklausos ir užduotys čia nematuojamos: jų trukmė Sentry pasiekia, kai nustatote sekimo dalį.

## Raskite, kur lėtas puslapis praleidžia laiką

Profiliavimui reikia dviejų dalykų.

Pirma, turi būti įjungtas sekimas, nes Monica profiliuoja tik tą užklausą ar užduotį, kurią Sentry jau seka. Nustatykite abi dalis:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Su šiomis reikšmėmis Sentry seka vieną užklausą iš dešimties ir profiliuoja kiekvieną sekamą. Profiliavimo dalis be sekimo dalies neprofiliuoja nieko.

Antra, PHP reikia Excimer plėtinio, kuris įrašo, ką kodas daro vykdymo metu. Monica Docker vaizde jis jau yra. Jei Monica diegiate savo serveryje, įdiekite jį komanda `pecl install excimer`, įjunkite ir paleiskite PHP iš naujo. Be jo kiekvienas puslapis vis tiek veikia, o Sentry tiesiog negauna profilio.

Sentry atidarykite lėtą užklausą skiltyje **Sekimai**. Jos profilis pridėtas ir parodo, kurios funkcijos užtruko.

:::note
Sveikatos patikra adresu `/up` niekada nesekama ir neprofiliuojama, todėl stebėjimo paslauga, tikrinanti ją kas minutę, neužpildo jūsų Sentry projekto.
:::

## Kas palieka jūsų egzempliorių

Monica niekada nesiunčia adresų knygos turinio į Sentry. Matavimas turi tik aukščiau išvardytas reikšmes, visas pasirinktas iš nustatyto sąrašo: niekada paskyros, žmogaus, seifo, el. pašto adreso ar kažko, ką kas nors parašė. Monica taip pat laiko išjungtą Sentry asmeninės informacijos rinkimą, pavyzdžiui, užklausas teikiančių žmonių adresus.

Klaidos ataskaitoje yra kodo vieta, kur klaida įvyko, o profilyje yra vykdytų funkcijų pavadinimai.

## Tolesni žingsniai

- Peržiūrėkite skaičius, su kuriais dirba Monica, skyriuje @doc(reference.limits).
- Pamatykite, kokius laiškus siunčia jūsų egzempliorius, skyriuje @doc(reference.emails).
