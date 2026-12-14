---
id: vaults.trash
title: Przywróć to, co usunięto
description: Znajdź w koszu sejfu to, co usunięto, przywróć to razem ze wszystkim, co zniknęło wraz z tym, albo usuń na stałe, zanim minie 30 dni.
slug: przywroc-to-co-usunieto
section: sejfy
last_updated: 2026-11-25
---

# Przywróć to, co usunięto

Gdy usuwasz coś z sejfu, nie znika to od razu. Czeka 30 dni w koszu sejfu, na wypadek zmiany zdania, a potem zostaje usunięte na stałe.

## Co trafia do kosza

Osoby, zwierzęta i inne rekordy, które przechowujesz, grupy, relacje, aktywności, przypomnienia, członkostwa w grupach, notatki o grupie i pliki przechowywane z grupą.

Usunięcie niektórych rzeczy zabiera ze sobą inne:

- **Usunięcie osoby** wysyła do kosza także jej relacje, członkostwa w grupach, przypomnienia oraz aktywności, w których nikt inny nie uczestniczył.
- **Usunięcie grupy** wysyła do kosza także jej członkostwa, notatki, pliki i przypomnienia. Osoby z grupy zostają.

To, co zniknęło razem z czymś, wraca razem z tym.

## Otwórz kosz

::::steps
:::step title="Otwórz ustawienia sejfu"
W pasku bocznym sejfu wybierz **Ustawienia sejfu**.
:::

:::step title="Wybierz kartę Kosz"
Karta mówi, ile rzeczy tam czeka.
:::
::::

Najnowsze usunięcie jest pierwsze. Każdy wiersz mówi, co usunięto, do czego należało, kiedy zostało usunięte i ile dni jeszcze czeka. Najedź na liczbę dni lub przejdź do niej klawiaturą, aby zobaczyć datę, w której zostanie usunięte na stałe. Liczba jest oznaczona jako ostrzeżenie, gdy zostały trzy dni lub mniej.

**Pokaż** pozwala oglądać jeden rodzaj rzeczy naraz. Pod **Wszystko** aktywność usunięta razem z osobą nie jest wymieniona osobno, bo wraca razem z tą osobą. Wybierz **Aktywności**, aby ją zobaczyć.

## Przywróć coś

Wybierz **Przywróć** w jej wierszu. Wraca tam, gdzie była, a Monica mówi, co wróciło razem z nią. Osoba, którą przywracasz, odzyskuje przypomnienia, które zatrzymało jej usunięcie. Link do udostępniania, który został unieważniony po jej usunięciu, pozostaje unieważniony.

### Gdy przycisk Przywróć jest wyszarzony

Niektóre rzeczy czekają, aż wróci coś innego, a wiersz mówi co:

- Aktywność lub przypomnienie usunięte razem z osobą czeka na tę osobę. Przywróć zamiast tego osobę.
- Relacja czeka, aż obie osoby wrócą.
- Członkostwo, notatka lub plik czeka, aż wróci jego grupa.
- Rekord, którego typ usunięto w ustawieniach konta, nie może wrócić.

## Usuń coś na stałe

Wybierz **Usuń na stałe** w jego wierszu, a potem potwierdź. Wszystko, co zostało usunięte razem z tym, też znika. Tego nie można cofnąć.

Aby wyczyścić wszystko naraz, wybierz **Opróżnij kosz**. Potwierdzenie podaje, ile zostanie usunięte.

:::warning
Czegoś, co usunięto na stałe, nie można przywrócić, ani ty, ani my. Plik usunięty na stałe jest usuwany z twojego miejsca na dane, gdy nic innego go nie używa.
:::

## Przez API lub asystenta

Wszystko, co robi karta Kosz, można zrobić przez API i przez asystenta połączonego z Monicą: wyświetlić zawartość kosza, coś przywrócić, usunąć na stałe i opróżnić kosz.

## Dalsze kroki

- @doc(vaults.settings, "Zmień ustawienia sejfu").
- @doc(vaults.delete), aby usunąć cały sejf, który nie trafia do kosza.
