---
id: customise.possession-types
title: Opisz rzeczy, które posiadasz
description: Skonfiguruj rodzaje rzeczy, które posiadasz, i szczegóły, jakie niesie każdy rodzaj, wspólne dla każdego sejfu twojego konta.
slug: typy-mienia
section: szablony-i-personalizacja
last_updated: 2026-12-20
---

# Opisz rzeczy, które posiadasz

Typ mienia to rodzaj rzeczy, którą posiadasz, taki jak **Książki**, **Samochody** lub **Instrumenty muzyczne**. Mówi, jakie szczegóły niesie rzecz tego rodzaju: autora, numer rejestracyjny, strój. Typy należą do twojego konta, więc każdy sejf widzi te same.

Otwórz ustawienia, a w części **Mienie** wybierz **Typy mienia**.

## Typy, od których zaczynasz

Twoje konto ma już 25 gotowych typów, każdy z polami, które do niego pasują, i ikoną swojego rodzaju: **Książki**, **Komiksy**, **Płyty winylowe**, **Monety**, **Wino**, **Samochody**, **Rowery**, **Sprzęt AGD**, **Elektronika i komputery**, **Meble**, **Biżuteria**, **Instrumenty muzyczne**, **Nieruchomości** i inne. **Inne** nie ma żadnego pola, dla wszystkiego, co nie pasuje nigdzie indziej.

Są napisane w języku, który wybrano przy rejestracji. Są twoje jak każdy typ, który tworzysz: zmieniaj ich nazwy, zmieniaj ich pola albo usuwaj te, których nie potrzebujesz. Usunięty typ nie wraca.

Typ opisuje rodzaj rzeczy. To, gdzie rzeczy są przechowywane, to osobna lista @doc(customise.locations, "lokalizacji"), a same rzeczy to twoje @doc(customise.possessions, "składniki mienia").

## Dodaj typ

::::steps
:::step title="Utwórz go"
Wybierz **Nowy typ**. Otwiera się typ o nazwie **Typ bez tytułu**.
:::

:::step title="Nazwij go"
W polu **Nazwa** wpisz `Sprzęt biurowy`, a potem opuść pole. Wybierz kolor w części **Kolor** i ikonę w części **Ikona**. Typ bez ikony pokazuje pustą stronę.
:::

:::step title="Dodaj jego pola"
Wybierz **Dodaj pole**. Pojawia się pole tekstowe, nadaj mu nazwę `Numer seryjny`. Wybierz ponownie **Dodaj pole** dla `Stan`, ustaw jego **Rodzaj** na **Wybór z listy** i dodaj wybory `Nowe`, `Używane` i `Zepsute`.

::screenshot{label="Typ mienia Elektronika i komputery, z nazwą, kolorem i ikoną oraz grupami pól wraz z ich polami i rodzajami" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Każda zmiana jest zapisywana, gdy tylko opuścisz pole. Nie ma przycisku do naciśnięcia.

## Grupuj pola

Gdy typ ma wiele pól, zbierz je pod nazwą. Wybierz **Dodaj grupę**, nazwij ją `Zakup`, a potem użyj przycisku plus przy grupie, aby dodać w niej `Cena` i `Sklep`.

Przesuwaj grupę lub pole przyciskami w górę i w dół. Pole przesuwa się wśród pól swojej grupy albo wśród pól samodzielnych.

Usunięcie grupy zachowuje jej pola. Stają się polami samodzielnymi, po tych, które już tam były.

## Rodzaje pól

| Rodzaj | Zawiera |
| --- | --- |
| Tekst | Kilka słów, takich jak numer seryjny |
| Liczba | Ilość, taką jak moc znamionowa |
| Rok | Rok, taki jak rocznik |
| Data | Dzień, taki jak koniec gwarancji |
| Tak lub nie | Jedną z dwóch odpowiedzi |
| Wybór z listy | Jeden z wpisanych przez ciebie wyborów |
| Ocena od jednego do pięciu | Wynik |

## Udostępnij lub zachowaj kopię typu

Wybierz **Eksportuj jako JSON** przy typie, aby zobaczyć jego plik. Skopiuj go albo pobierz. Plik zawiera nazwę, kolor, ikonę, grupy i pola, a nic z tego, co zapisano o rzeczy, którą posiadasz.

Aby wczytać plik, wybierz **Importuj JSON** na liście typów, wklej plik i wybierz **Sprawdź ten plik**. Monica wymienia każdy znaleziony problem, zanim cokolwiek zostanie utworzone. Plik, który można zaimportować, pojawia się jako nowy typ, a typy, które już masz, zostają bez zmian.

## Usuń typ

Na dole typu wybierz **Usuń ten typ**. Jego grupy i pola odchodzą razem z nim, tak samo jak każdy składnik mienia tego typu, ze szczegółami, które zawierał. Tego nie można cofnąć.
