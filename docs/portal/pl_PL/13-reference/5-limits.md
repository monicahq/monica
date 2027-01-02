---
id: reference.limits
title: Limity i wartości domyślne
description: Sprawdź każdą liczbę, z którą pracuje Monica, taką jak długość hasła, czas życia linków i miejsce na dane, oraz kto może każdą z nich zmienić.
slug: limity-i-wartosci-domyslne
section: informacje-referencyjne
last_updated: 2026-12-20
---

# Limity i wartości domyślne

Każda liczba, z którą pracuje Monica. **Kto może to zmienić** mówi, czy jest taka sama wszędzie, czy ustawia ją osoba prowadząca twoją Monicę, na ekranie konfiguracji administratora albo w konfiguracji instancji. Gdy ekran lub e-mail podaje liczbę, to właśnie ta liczba obowiązuje ciebie.

## Logowanie

| Co | Domyślnie | Kto może to zmienić |
| --- | --- | --- |
| Hasło | Co najmniej 12 znaków, w tym wielkie i małe litery, cyfra i symbol, i nie takie, które jest znane z wycieku danych. Co najmniej 8 znaków na instancji, która nie działa produkcyjnie | Stałe |
| Pamiętaj mnie | 400 dni | Administrator |
| Link do logowania | Działa raz, przez 5 minut | Administrator, który może też wyłączyć linki |
| Link do wybrania nowego hasła | Działa 60 minut, jeden nowy link na minutę | Stałe |
| Link do potwierdzenia adresu e-mail | Działa 60 minut | Stałe |
| Błędne hasła przed przerwą | 5 dla tego samego adresu z tego samego miejsca | Stałe |
| Prośby o link, nowe hasło, potwierdzenie lub kod dwuskładnikowy | 6 na minutę | Stałe |
| Kody odzyskiwania | 8 kodów po 10 znaków, każdy raz | Stałe |
| Potwierdzenie, że to ty, przed wrażliwą zmianą | Trwa 3 godziny | Konfiguracja instancji |

## Plan darmowy na monicahq.com

| Co | Domyślnie | Kto może to zmienić |
| --- | --- | --- |
| Sejfy | 1 | Administrator |
| Kontakty, we wszystkich sejfach | 30, bez liczenia kontaktów częściowych i kontaktu, który reprezentuje ciebie | Administrator |
| Miejsce na dane | 100 MB | Administrator |
| Miejsce na dane z pełnym dostępem | 10 GB | Administrator |

Instancja, którą ktoś prowadzi na własnym serwerze, nie ma żadnego z tych limitów.

## Pliki i zdjęcia

| Co | Domyślnie | Kto może to zmienić |
| --- | --- | --- |
| Jeden plik | Do 10 MB | Administrator |
| Zdjęcie osoby lub twoje własne | JPEG, PNG lub WebP, do 5 MB | Stałe |
| Zdjęcie dodane do pola obrazu | Zachowywane tak, jak przesłano. Może być zmniejszone do ustawionego rozmiaru i zapisane jako WebP | Konfiguracja instancji |
| Plik odłączony od swojego rekordu | Przechowywany 30 dni, zanim zostanie usunięty | Administrator |

## Przypomnienia i powiadomienia

| Co | Domyślnie | Kto może to zmienić |
| --- | --- | --- |
| Daty planowane z wyprzedzeniem | 90 dni | Administrator |
| Sprawdzanie, co jest wymagalne | Co 5 minut | Stałe |
| Próby dostarczenia powiadomienia | 3 | Administrator |
| Niepowodzenia, zanim kanał zostanie wyłączony | 5 z rzędu | Administrator |
| Kod potwierdzający numer telefonu | 6 cyfr, ważny 10 minut, 5 prób, 3 wysłania | Konfiguracja instancji |
| Powiadomienia przechowywane w aplikacji | 12 miesięcy | Administrator |
| Odstęp powtarzającego się przypomnienia | Do 99 tygodni, miesięcy lub lat | Stałe |

## Udostępnianie

| Co | Domyślnie | Kto może to zmienić |
| --- | --- | --- |
| Kiedy link do udostępniania przestaje działać | Po 7 dniach, po 30 dniach, po 3 miesiącach albo nigdy | Stałe |
| Otwarcia linku do udostępniania | Przechowywane na stałe | Konfiguracja instancji |

## Skrypty, telefony i asystenci

| Co | Domyślnie | Kto może to zmienić |
| --- | --- | --- |
| Żądania API i synchronizacji telefonu | 60 na minutę na osobę, wspólnie | Stałe |
| Żądania asystenta AI | 60 na minutę na każdy klucz API lub połączonego asystenta na monicahq.com, brak na instancji prowadzonej przez kogoś innego | Konfiguracja instancji |
| Elementy na stronie w API | 25, najwyżej 100 | Administrator |
| Klucze API | Nigdy nie wygasają | Stałe |

## Języki

Monica jest dostępna w 33 językach. Zobacz @doc(account.preferences).
