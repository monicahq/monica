---
id: troubleshoot.reminder-not-received
title: Priminimas neatėjo
description: Atlikite patikras iš eilės, nuo priminimo datos ir laiko juostos iki jūsų kanalų, kad sužinotumėte, kodėl jis neatėjo.
slug: priminimas-neatejo
section: triktiu-salinimas
last_updated: 2026-09-29
---

# Priminimas neatėjo

Atlikite šias patikras iš eilės. Kiekviena nurodo, kur žiūrėti. @doc(reminders.how-they-work) paaiškina visą kelią nuo priminimo iki jūsų pašto dėžutės.

## 1. Ar priminimas yra ir ar jis aktyvus?

Atidarykite kontakto lapą, tada **Visi priminimai apie …** skydelio **Priminimai** apačioje. Atidarykite priminimą.

- **Jo lape sakoma, kad jis sustabdytas**, pavyzdžiui, **Kol įrašas ištrintas, niekas nesiunčiama** arba **Šis priminimas neturi sekamos datos**. Jo kontaktas buvo ištrintas arba data, kurią jis skaitė, buvo išvalyta ar pašalinta iš šablono. @doc(reminders.answer) išvardija kiekvieną atvejį ir ką daryti.
- **Datos dar nėra sąraše.** Monica kiekvieną naktį suplanuoja ateinančių mėnesių datas. Ką tik pridėto priminimo tolimai dienai data dar gali nebūti rodoma.

## 2. Ar į datą jau buvo atsakyta?

Kai data pažymima **Prisiminiau** arba **Pamiršau**, jai daugiau nieko nesiunčiama. Pažiūrėkite priminimo skiltyje **Istorija**.

## 3. Ar tai buvo teisinga diena ir laikas?

Priminimas ateina savo dieną, savo vietos laiku, savo laiko juostoje ir niekada anksčiau. Priminimas, nustatytas 9:00 Niujorke, ateina 15:00 Paryžiuje. Atidarykite priminimą su **Redaguoti**, kad pamatytumėte jo **Laiko juosta**, kaip paaiškina @doc(reminders.create).

## 4. Ar kanalas įjungtas ir veikia?

Atidarykite nustatymus ir pasirinkite **Pranešimai**.

- **Visi kanalai išjungti.** Monica priminimą užfiksuoja, bet nieko nesiunčia. Įjunkite vieną.
- **Kanalas sako, kad buvo išjungtas.** Per jį kelis kartus iš eilės nieko nepavyko pristatyti, todėl Monica nustojo jį naudoti ir atsiuntė jums el. laišką. Pašalinkite priežastį ir įjunkite jį iš naujo. Žr. @doc(notifications.channels).
- **Pasirinkite Siųsti bandymą** prie kanalo. Jei bandymas atėjo, kanalas veikia.

## 5. Ar jis buvo išsiųstas?

Nustatymuose pasirinkite **Žurnalai**, tada **Išsiųsti el. laiškai**. Priminimo laiškas nurodytas po priminimo formuluote. Jei jis ten yra, problema tarp Monica ir jūsų pašto dėžutės: žr. @doc(troubleshoot.no-email).

Dabar galite ir pasiųsti sau kopiją: seifo skiltyje **Priminimai** prie priminimo pasirinkite **Daugiau**, tada **Siųsti man bandymą**.

## 6. Tylos valandos ir dienos santrauka

Jei per API nustatėte tylos valandas ar dienos santrauką, priminimas gali laukti, kol tylos valandos baigsis, arba ateiti santraukoje jūsų pasirinktą valandą.

## Tam, kas prižiūri egzempliorių

Priminimams reikia dviejų dalykų, veikiančių nuolat:

- **Planuoklis**, kas minutę. Jis kiekvieną naktį suplanuoja datas ir kas penkias minutes išsiunčia tai, ko metas atėjo.
- **Eilės darbuotojas**, aptarnaujantis eiles `high` ir `low`.

Jei planuoklis neveikia, joks priminimas niekada nesiunčiamas, o bandomosios žinutės vis tiek veikia, todėl tai lengva praleisti.
