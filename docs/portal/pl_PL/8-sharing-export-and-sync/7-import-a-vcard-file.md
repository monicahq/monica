---
id: import.vcard
title: Importuj plik vCard
description: Wprowadź kontakty z pliku .vcf do sejfu, najpierw zobacz, co plik zawiera, i wybierz, co ma się stać z osobami, które sejf już ma.
slug: importuj-plik-vcard
section: udostepnianie-eksport-i-synchronizacja
last_updated: 2026-12-20
---

# Importuj plik vCard

Plik vCard z rozszerzeniem `.vcf` to format, w którym kontakty eksportuje telefon, dostawca poczty albo inna aplikacja do kontaktów. Zawiera jeden kontakt lub wiele. Monica go odczytuje, pokazuje, co zawiera, i po potwierdzeniu dodaje kontakty do sejfu.

Import można rozpocząć w dwóch miejscach:

- **Ze strony Osoby w sejfie.** Kontakty trafiają do tego sejfu i nic nie pyta, dokąd.
- **Z ekranu Importuj w twoich ustawieniach.** Sejf wybierasz albo nazywasz nowy dopiero po odczytaniu pliku.

## Zanim zaczniesz

- **Sposób potwierdzenia, że to ty.** Gdy wybierzesz **Odczytaj ten plik**, Monica prosi o potwierdzenie, że to ty, hasłem, kluczem dostępu albo linkiem wysłanym na twój adres e-mail.
- **Sejf na kontakty albo miejsce na nowy.** Plan darmowy ogranicza liczbę kontaktów i sejfów na koncie, jak wymienia @doc(reference.limits). Jeśli plik przekroczyłby limit, Monica odmawia rozpoczęcia i mówi, który.

## Zaimportuj plik do sejfu

::::steps
:::step title="Otwórz import z sejfu"
Otwórz sejf, a potem **Osoby**. W menu obok **Dodaj kogoś** wybierz **Importuj plik vCard**. Ekran podaje nazwę sejfu, do którego trafią kontakty.
:::

:::step title="Wybierz plik"
Wskaż swój plik `.vcf` i wybierz **Odczytaj ten plik**. Nic jeszcze nie jest zapisywane. Monica podaje, ile kontaktów zawiera plik oraz ile e-maili, numerów telefonu, adresów i zdjęć mają.
:::

:::step title="Rozpocznij import"
Sejf jest pokazany i nie można go zmienić. Wybierz **Rozpocznij import**. Gdy się zakończy, dostajesz e-mail, a ekran pokazuje, ile kontaktów przeszło i które karty pominięto.
:::
::::

Ta droga przyjmuje tylko plik vCard. Eksport Monici wysłany z sejfu jest po odczytaniu odrzucany, a powód odsyła do ekranu Importuj w twoich ustawieniach.

## Zaimportuj plik z ustawień

::::steps
:::step title="Otwórz ekran importu"
Otwórz **Ustawienia**, a potem **Importuj**. Ekran wymienia każdy rodzaj akceptowanego pliku: eksport Monici 4 i eksport Monici, oba z rozszerzeniem `.json`, oraz plik vCard z rozszerzeniem `.vcf`.
:::

:::step title="Wybierz plik"
Wskaż swój plik `.vcf` i wybierz **Odczytaj ten plik**. Nic jeszcze nie jest zapisywane, a Monica podaje, co plik zawiera.
:::

:::step title="Wybierz sejf"
Wybierz istniejący sejf albo nazwij nowy. Plik vCard nigdy nie pyta, który kontakt to ty, ponieważ nikogo takiego nie wskazuje.
:::

:::step title="Rozpocznij import"
Wybierz **Rozpocznij import**. Gdy się zakończy, dostajesz e-mail, a ekran pokazuje, ile kontaktów przeszło i które karty pominięto.
:::
::::

## Gdy osoby już są w sejfie

Każdy zaimportowany kontakt zapamiętuje identyfikator karty, z której pochodzi. Gdy sejf zawiera już kontakty utworzone z kart tego pliku, Monica podaje, ile ich jest, i pyta raz o wszystkie:

- **Pomiń ich.** To wybór zaznaczony na początku.
- **Dodaj ich ponownie jako nowe kontakty**. Każda para pojawia się wtedy na ekranie Duplikaty, gdzie możesz je scalić.

Import tylko dodaje kontakty. Nigdy nie zmienia kontaktu, który sejf już zawiera, nie scala z nim niczego ani go nie zastępuje.

## Co przechodzi

Przechodzi każde imię i nazwisko, adres e-mail, numer telefonu, adres pocztowy, data urodzin i osadzone zdjęcie. To, na co szablon kontaktu nie ma pola, zostaje na karcie kontaktu, a raport to podlicza. Zdjęcie podane jako adres internetowy nie jest pobierane, a raport podlicza je jako nieprzeniesione.

Niektóre karty są pomijane, a raport wymienia każdą z jej pozycją w pliku i nazwą, którą nosiła:

- karta uszkodzona lub ucięta;
- karta bez imienia i nazwiska, organizacji, pseudonimu, adresu e-mail ani numeru telefonu;
- karta grupy, która wymienia inne karty jako członków.

Każda karta z pliku jest albo zaimportowana, albo wymieniona, więc żadna nie znika po cichu.

## Cofnij import

Gdy import zapisuje dane, wybierz **Zatrzymaj import**, a potem **Zatrzymaj i cofnij**, aby usunąć wszystko, co zapisał. Twoje konto zostaje takie, jakie było przed jego rozpoczęciem.

## Dalsze kroki

- @doc(export.vcard), aby wyjąć kontakt jako plik.
- @doc(import.monica-classic), aby przejść z Monica Classic.
