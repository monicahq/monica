---
id: troubleshoot.limit-reached
title: Osiągnięto limit
description: Znajdź limit, który Monica wymienia, gdy odmawia dodania sejfu, kontaktu lub pliku, i zobacz, co możesz z tym zrobić.
slug: osiagnieto-limit
section: rozwiazywanie-problemow
last_updated: 2026-09-29
---

# Osiągnięto limit

Monica odmawia dodania czegoś i wymienia limit. Większość limitów należy do planu darmowego na monicahq.com. Instancja prowadzona na własnym serwerze nie ma żadnego z nich, poza rozmiarem jednego pliku i tempem zapytań. @doc(reference.limits) wymienia każdą liczbę.

Nic, co już jest na twoim koncie, nie jest usuwane po osiągnięciu limitu. Monica odmawia tylko następnego dodania.

## Plan darmowy obejmuje 1 sejf

Próbowano utworzyć drugi sejf. Plan darmowy na monicahq.com obejmuje jeden. Uzyskaj pełny dostęp w sekcji **Płatności** w ustawieniach albo trzymaj wszystkich w sejfie, który masz. @doc(vaults.introduction) wyjaśnia, kiedy drugi sejf się przydaje.

## Plan darmowy obejmuje 30 kontaktów we wszystkich sejfach

Próbowano dodać kontakt ponad plan darmowy. Kontakty częściowe i kontakt, który reprezentuje ciebie, nie liczą się. Możesz:

- uzyskać pełny dostęp w sekcji **Płatności** w ustawieniach;
- dodać kogoś zamiast tego jako @doc(contacts.add, "kontakt częściowy"), gdy wystarczy imię i nazwisko;
- scalić osoby zapisane dwa razy, jak pokazuje @doc(duplicates.merge).

## This file would take the account past the storage it is allowed.

Zdjęcia i pliki liczą się do miejsca na koncie: 100 MB w planie darmowym i więcej z pełnym dostępem. Usuń zdjęcia lub pliki, których już nie potrzebujesz, albo uzyskaj pełny dostęp.

## Plik jest za duży

Pojedynczy plik może mieć domyślnie do 10 MB, a zdjęcie osoby do 5 MB. Zmniejsz plik, zanim go wgrasz.

## Zbyt Dużo Zapytań

Skrypt, telefon lub asystent wysłał w twoim imieniu więcej niż 60 zapytań w ciągu minuty. API i synchronizacja telefonu dzielą ten limit. Poczekaj minutę, a potem zwolnij skrypt. [Dokumentacja API](/docs/api) wyjaśnia, jak rozłożyć zapytania w czasie.

## Gdy liczby są inne

Osoba, która prowadzi twoją Monicę, może ustawić inne limity. Wtedy komunikat, który widzisz, podaje liczbę, która cię dotyczy.
