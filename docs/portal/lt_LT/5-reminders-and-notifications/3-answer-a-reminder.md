---
id: reminders.answer
title: Atsakykite į priminimą
description: Pasakykite Monica, ar prisiminėte, ar pamiršote, kai ateina priminimo diena, ir raskite, kas pradelsta ar artėja.
slug: atsakykite-i-priminima
section: priminimai-ir-pranesimai
last_updated: 2027-01-01
---

# Atsakykite į priminimą

Kai ateina priminimo diena, pasakykite Monica, ar padarėte tai, apie ką jis buvo. Jūsų atsakymas uždaro tą datą, sustabdo viską, kas dar laukia išsiuntimo dėl jos, ir išsaugomas, kad laikui bėgant matytumėte, su kuo palaikote ryšį.

## Kur laukia priminimai

Kiekviena data, į kurią patenka priminimas, jūsų atsakymo laukia trijose vietose:

- **Kontakto puslapyje.** Skirtuko **Apžvalga** skydelyje **Priminimai** išvardytos jo datos, skiltyse **Visi**, **Pradelsta**, **Šiandien** ir **Artėjantys**.
- **Kontakto priminimų puslapyje.** Pasirinkite **Visi priminimai apie Chandler** to skydelio apačioje. Jis prideda jau atsakytų datų **Istoriją** ir parodo, kiek iš jų per paskutinius 12 mėnesių prisiminėte ir pamiršote.
- **Seife.** Seifo šoninėje juostoje pasirinkite **Priminimai**. **Artimiausi** išvardija kiekvieną seife dar laukiančią datą, pradelstos pirmiausia. Skiltyje **Grupuojama pagal** pasirinkite **Kada išsiunčiama** arba **Kontaktas**.

::screenshot{label="Seifo ekranas Priminimai skirtuke Artimiausi: vienas pradelstas priminimas apie Chandler Bing su Prisiminiau ir Pamiršau, toliau artėjantys priminimai" src="1-reminders.index.webp"}

Seifo **Priminimai** turi ir du kitus skirtukus. **Išsiųsta** išvardija jau pristatytus priminimus ir kokiu kanalu. **Istorija** išvardija jūsų duotus atsakymus.

## Paklauskite asistento, kas artėja

Prie Monica prijungtas asistentas gali iš karto atsakyti į tą patį klausimą kaip ir seifo skydelis: „Ką turiu prisiminti šiandien ir šią savaitę savo seife Draugai?“ Jis išvardija, kas pradelsta, kas patenka į šiandien ir kas ateina per artimiausias septynias dienas, kiekvienam seifo kontaktui ir grupei. Paprašykite ilgesnio laikotarpio, iki metų, ir jis pažiūrės toliau į priekį.

Norėdami paklausti tik apie gimtadienius, taip ir pasakykite: „Kieno šiandien gimtadienis ir kieno artėja?“ Tada asistentas suranda ir gimtadienius, apie kuriuos niekas neprašė priminti, ir pasako, kiek metų kiekvienam sukanka, kai žinomi gimimo metai. Gimtadienis, įrašytas lauke, pažymėtame kaip jautrus, asistentui lieka paslėptas.

Perskaitykite @doc(integrations.overview), kad prijungtumėte asistentą. Scenarijus gali paklausti to paties per [API](/docs/api).

## Atsakykite į datą

Į datą atsakykite vienu iš dviejų atsakymų:

- **Prisiminiau**, jei padarėte tai, apie ką buvo priminimas. Galite jį pasirinkti nuo pačios dienos.
- **Pamiršau**, jei diena praėjo. Galite jį pasirinkti nuo kitos dienos.

Monica parodo **Išsaugota kaip prisiminta.** arba **Išsaugota kaip pamiršta.** ir perkelia datą į istoriją.

Atsakymas yra galutinis. Atsakius į datą, atsakymo pakeisti negalima, o nieko, kas dar laukė išsiuntimo dėl tos datos, neišsiunčiama. Pats priminimas tęsiasi: kasmetinis gimtadienis grįžta kitais metais su nauja data, į kurią reikia atsakyti.

Data, į kurią neatsakote, lieka skiltyje **Pradelsta**. Ji netrukdo ateiti kitoms datoms.

Priminimas taip pat gali sukurti užduotį kaskart, kai ateina jo diena, kaip paaiškina @doc(tasks.overview). Data ir užduotis uždaromos atskirai: atsakius į datą, užduotis neatliekama, o atlikus užduotį, į datą neatsakoma.

## Kai priminimas sustoja

Priminimas gali sustoti pats, ir jo puslapyje parašoma, kodėl:

- **Kol įrašas ištrintas, niekas nesiunčiama.** Kontaktas, apie kurį jis, buvo ištrintas.
- **Šis priminimas neturi sekamos datos.** Jis skaitė datą iš lauko, o data buvo išvalyta. Dar kartą įrašykite datą kontakte su pažymėta **Priminti man apie šią datą**, kad būtų sukurtas naujas priminimas.
- **Šis priminimas neturi skaitomo lauko.** Laukas, kurį jis skaitė, buvo pašalintas iš kontakto šablono. Grąžinkite lauką, ir priminimas vėl pats pradės veikti.
- **Kol užduotis uždaryta, niekas nesiunčiama.** Užduotis atlikta arba atšaukta. Atidarykite užduotį iš naujo, ir dar laukiančios datos sugrįš.

## Kiti žingsniai

- Perskaitykite @doc(reminders.how-they-work), kad tiksliai žinotumėte, kada priminimas jus pasiekia.
- @doc(reminders.create, "Nustatykite kitą priminimą").
