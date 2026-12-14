---
id: export.markdown
title: Eksportuj kontakt jako Markdown
description: Pobierz lub skopiuj wszystko, co zapisano o jednym kontakcie, jako dokument tekstowy, aby go zachować albo przekazać asystentowi AI.
slug: eksportuj-jako-markdown
section: udostepnianie-eksport-i-synchronizacja
last_updated: 2026-11-20
---

# Eksportuj kontakt jako Markdown

Markdown to zwykły tekst z kilkoma znakami oznaczającymi nagłówki i listy, więc czyta się go dobrze w takiej postaci, a każdy asystent AI go rozumie. Wyeksportuj kontakt w ten sposób, gdy chcesz zapytać asystenta o kogoś, na przykład co kupić Jimowi na urodziny, albo zachować czytelną kopię wszystkiego, co o kimś zapisano.

## Pobierz lub skopiuj kontakt

::::steps
:::step title="Otwórz kontakt"
Otwórz stronę osoby, którą chcesz wyeksportować, na przykład Pam Beesly.
:::

:::step title="Pobierz plik"
Otwórz menu obok **Edytuj kontakt** i wybierz **Eksportuj jako Markdown**. Przeglądarka pobierze plik nazwany od kontaktu, na przykład `pam-beesly.md`.

::screenshot{label="Góra strony Phoebe Buffay, z przyciskiem Edytuj kontakt i przyciskiem menu obok niego" src="1-contacts.show.webp"}
:::

:::step title="Albo skopiuj tekst"
Wybierz zamiast tego **Kopiuj jako Markdown**. Ten sam tekst trafia do schowka, gotowy do wklejenia do rozmowy z asystentem. Strona pokazuje **Skopiowano**, gdy tekst już tam jest.
:::
::::

## Co zawiera dokument

Dokument zawiera wszystko, co pokazuje strona kontaktu, w tej samej kolejności:

- imię i nazwisko, pseudonim oraz inne sposoby zapisu imienia i nazwiska;
- każde pole, które ma wartość, pod stroną i sekcją, do której należy;
- relacje, według kategorii;
- aktywności, od najnowszej, wraz z informacją, kto jeszcze tam był;
- grupy, aktywne przypomnienia i wypożyczenia.

Część, w której nic nie ma, jest pomijana. Nagłówki są pisane w twoim języku, a to, co zapisano, pozostaje dokładnie takie, jak zapisano. Dokument powstaje w chwili, gdy o niego prosisz, i nigdy nie jest przechowywany.

:::warning
Dokument zawiera pola oznaczone jako wrażliwe. Może je przeczytać każda osoba i każdy program, którym go przekażesz, w tym firma stojąca za asystentem. Usuń to, czego nie chcesz udostępniać, zanim go wkleisz.
:::

## Z programu lub od asystenta

Ten sam dokument jest dostępny przez API i serwer MCP, więc podłączony asystent może przeczytać cały kontakt w jednym kroku. Przez API i MCP wartości wrażliwe są dołączane tylko wtedy, gdy klucz ma zakres pól wrażliwych. Zobacz [dokumentację API](/docs/api) i [serwer MCP](/docs/mcp).

Każdy eksport, czy pobrany, skopiowany, czy odczytany przez program, jest zapisywany w dzienniku twojego konta.

## Dalsze kroki

- @doc(export.vcard, "Wyeksportuj kontakt jako vCard"), aby zamiast tego dodać go do książki adresowej.
- @doc(integrations.overview, "Połącz Monicę z innymi narzędziami"), aby asystent mógł czytać twoje sejfy bezpośrednio.
