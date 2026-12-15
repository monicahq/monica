---
id: customise.possession-provenance
title: Zapisz, skąd pochodzi składnik mienia
description: Zapisz, gdzie składnik mienia powstał, kto go miał lub przechowywał i co to potwierdza, w kolejności, w jakiej to się działo.
slug: zapisz-skad-pochodzi-skladnik-mienia
section: szablony-i-personalizacja
last_updated: 2026-11-20
---

# Zapisz, skąd pochodzi składnik mienia

Pochodzenie jednego z twoich @doc(customise.possessions, "składników mienia") to jego historia: gdzie powstał, kto go miał, kto go przez jakiś czas przechowywał i co to potwierdza. Każdy moment tej historii jest zdarzeniem, a zdarzenia czyta się w kolejności, w jakiej się odbyły.

Monica Geller zachowuje pierścionek swojej babci. Wykonano go w Nowym Jorku około 1940 roku, babcia zapisała go jej matce w 1985, a matka podarowała go jej na ślub w 2001. Jubiler poświadczył go w 2026. To cztery zdarzenia: powstanie, spadek, prezent i uwierzytelnienie.

Otwórz składnik mienia i wybierz **Pochodzenie** na liście jego sekcji. Liczba obok mówi, ile zdarzeń zawiera.

## Co tu należy, a co nie

Pochodzenie zapisuje, kto miał składnik mienia i skąd to wiadomo. Nie zawiera pieniędzy. Gdy jakiś moment kosztował, na przykład zakup, zapisz cenę jako @doc(customise.possession-transactions, "transakcję") i powiąż z nią zdarzenie. Zdarzenie pokaże wtedy sumę transakcji, a cena nigdy nie jest wpisywana dwa razy.

Użyj zdarzenia dla wszystkiego, co opowiada historię: powstania, zakupu, prezentu, spadku, sprzedaży, pobytu u kogoś innego, zgubienia i odzyskania, certyfikatu, wystawy, wzmianki w katalogu.

## Przeczytaj historię

Góra sekcji podsumowuje zdarzenia:

- **Pochodzenie**: gdzie powstał składnik mienia, odczytane z jego zdarzenia powstania, z datą i informacją, czy jest zweryfikowane.
- **Łańcuch własności**: ilu właścicieli jest znanych, wymienionych po kolei. Pochodzą z pola **Do** zdarzeń własności.
- **Zweryfikowane**: ile zdarzeń ma potwierdzenie w dokumentach, a ile opiera się tylko na pamięci.

Dalej idą zdarzenia, najstarsze jako pierwsze. Zdarzenie o nieznanej dacie jest na końcu. Każde podaje swoją datę, typ, informację, czy jest zweryfikowane, tytuł, od kogo do kogo przeszło i gdzie, a także opis, numer referencyjny i link do źródła, gdy są. Zdarzenie powiązane pokazuje też swoją transakcję i jej koszt. Wybierz ją, aby otworzyć **Transakcje**.

Wybierz **Wszystkie zdarzenia**, **Własność**, **Przechowywanie** lub **Autentyczność** nad listą, aby zobaczyć jeden rodzaj naraz.

## Dodaj zdarzenie

::::steps
:::step title="Otwórz formularz"
W **Pochodzenie** wybierz **Dodaj zdarzenie**.

::screenshot{label="Strona Pochodzenie pierścionka zaręczynowego, z przyciskiem Dodaj zdarzenie i trzema zdarzeniami na liście" src="1-possessions.provenance.index.webp"}
:::

:::step title="Powiedz, co się stało"
Wybierz **Typ**, a potem w razie potrzeby nadaj mu **Tytuł**. Zostawiony pusty, zdarzenie przyjmuje nazwę swojego typu.
:::

:::step title="Powiedz, kiedy, tak dokładnie, jak wiesz"
Wybierz **Dokładność daty**: dokładna data, miesiąc i rok, rok, około roku lub nieznana. Pole daty zmienia się odpowiednio, a zdarzenie z datą „około roku” czyta się jako „Około 1940”.

::screenshot{label="Formularz zdarzenia pochodzenia, wypełniony powstaniem pierścionka zaręczynowego, wykonanego ręcznie w Nowym Jorku około roku 2000" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Powiedz, kto i gdzie"
Wypełnij **Od**, **Do** i **Lokalizacja**, opis tego, co się stało i skąd to wiadomo, numer referencyjny i link do źródła.
:::

:::step title="Powiąż je i zapisz"
Wybierz **Powiązana transakcja**, gdy moment kosztował, zaznacz **To zdarzenie zostało zweryfikowane**, gdy potwierdza je dokument, zapis lub ekspert, a potem wybierz **Dodaj zdarzenie**.
:::
::::

Wymagane są tylko typ i dokładność daty. Sama pamięć rodzinna pozostaje niezweryfikowana: zaznacz pole, gdy potwierdzi ją jakiś zapis.

## Zmień lub usuń zdarzenie

Wybierz **Edytuj** przy zdarzeniu, aby je poprawić. Gdy zmieni się jego data, przechodzi na nowe miejsce na liście.

Wybierz **Usuń**, aby usunąć zdarzenie zapisane przez pomyłkę. Transakcja, z którą jest powiązane, zostaje w **Transakcje**.

:::warning
Usunięcia zdarzenia nie można cofnąć.
:::

Wybierz **Usuń** jeszcze raz, aby potwierdzić, albo **Zachowaj**, aby zostawić wszystko bez zmian. Usunięcie transakcji zachowuje powiązane z nią zdarzenia, bez powiązania. Usunięcie składnika mienia usuwa jego zdarzenia.

## Przez API lub asystenta

Zdarzenia można też wyświetlać, zapisywać, zmieniać i usuwać przez [dokumentację API](/docs/api) i przez asystenta podłączonego tak, jak opisuje [przewodnik MCP](/docs/mcp).
