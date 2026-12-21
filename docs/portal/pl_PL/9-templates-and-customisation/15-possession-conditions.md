---
id: customise.possession-conditions
title: Określ stan swoich rzeczy
description: Ustaw stany, w jakich może być składnik mienia, od najlepszego do najgorszego, każdy z własnym kolorem.
slug: okresl-stan-swoich-rzeczy
section: szablony-i-personalizacja
last_updated: 2026-12-20
---

# Określ stan swoich rzeczy

Stan mienia mówi, w jakim stanie jest dana rzecz: **Nowe**, **Używane**, **Zepsute**. @doc(customise.possession-types, "Typ") mówi, czym jest rzecz, @doc(customise.locations, "lokalizacja") mówi, gdzie się znajduje, @doc(customise.possession-tags, "tag") mówi, co chcesz o niej zapamiętać, a stan mówi, jak sobie radzi z upływem czasu. Stany należą do twojego konta, więc wszystkie sejfy korzystają z tej samej listy.

Otwórz ustawienia i w sekcji **Mienie** wybierz **Stany mienia**.

Twoje konto zaczyna od sześciu, od najlepszego do najgorszego: **Nowe**, **Jak nowe**, **Używane**, **Zużyte**, **Uszkodzone** i **Zepsute**. Są zapisane w języku, którego użyto przy tworzeniu konta, a każdy z nich można zmienić, przenieść lub usunąć.

Składnik mienia nie ma jeszcze własnego stanu. Lista jest oferowana, gdy zapisujesz stan przed i po @doc(customise.possession-maintenance, "czynności konserwacji") oraz stan, w jakim przedmiot wyszedł na @doc(customise.possession-loans, "wypożyczenie") i w jakim wrócił.

## Dodaj stan

::::steps
:::step title="Nadaj mu nazwę"
W sekcji **Dodaj stan** wpisz `Idealne` w polu **Nazwa**. Stan może mieć do 50 znaków.

::screenshot{label="Ekran Stany mienia z formularzem Dodaj stan nad listą stanów od Nowe do Zepsute" src="1-settings.possessionConditions.index.webp"}
:::

:::step title="Wybierz ikonę i kolor"
Wybierz **Ikona**, aby wskazać symbol, albo **Brak ikony**, aby z niego zrezygnować. Wybierz **Kolor**, aby wskazać jeden z ośmiu kolorów. Podgląd poniżej pokazuje, jak stan będzie wyglądać.
:::

:::step title="Dodaj go"
Wybierz **Dodaj stan** albo naciśnij Enter. Stan trafia na koniec listy w sekcji **Twoje stany**.
:::
::::

Dwa stany nie mogą mieć tej samej nazwy, nawet jeśli różnią się wielkością liter: gdy na liście jest **Używane**, nazwa `używane` zostanie odrzucona.

## Ułóż je w kolejności

Lista idzie od najlepszego do najgorszego, a kolejność należy do ciebie. Przeciągnij stan za uchwyt w inne miejsce albo użyj przycisków **Przenieś w górę** i **Przenieś w dół**, które działają także z klawiatury. Po przeniesieniu fokus zostaje na przeniesionym stanie.

## Zmień lub usuń stan

Wybierz **Edytuj** przy stanie, aby zmienić jego nazwę, ikonę lub kolor, a potem **Zapisz zmiany**. **Anuluj** lub klawisz Escape zostawia stan bez zmian. Stan zachowuje swoje miejsce na liście.

Wybierz **Usuń** przy stanie i potwierdź. Usunięcia nie można cofnąć, a stany znajdujące się niżej przesuwają się w górę, aby zapełnić lukę. Jeśli usuniesz wszystkie sześć, nie zostaną dodane z powrotem.

## Przez API lub asystenta

Wszystko, co jest na tym ekranie, można też zrobić przez [dokumentację API](/docs/api) i przez asystenta podłączonego tak, jak opisuje [przewodnik MCP](/docs/mcp).
