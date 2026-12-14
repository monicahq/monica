---
id: customise.possession-insurance
title: Zapisz, jak składnik mienia jest ubezpieczony
description: Zapisz, kto ubezpiecza składnik mienia, na jaką kwotę i do kiedy, po jednym wpisie na okres polisy.
slug: zapisz-jak-skladnik-mienia-jest-ubezpieczony
section: szablony-i-personalizacja
last_updated: 2026-11-20
---

# Zapisz, jak składnik mienia jest ubezpieczony

Wpis ubezpieczenia mówi, kto ubezpiecza jeden z twoich @doc(customise.possessions, "składników mienia"), na jaką kwotę i do kiedy. Każdy wpis obejmuje jeden okres polisy, więc lista wpisów to historia tego, jak składnik mienia był objęty ochroną.

Monica Geller ubezpiecza pierścionek swojej babci w ramach ubezpieczenia domu na 1900 USD, jako pozycja wymieniona osobno w polisie, do 1 stycznia 2027. Gdy polisa jest odnawiana z nową wartością, dodaje nowy wpis i oznacza stary jako wygasły.

Otwórz składnik mienia i wybierz **Ubezpieczenie** na liście jego sekcji, zaraz pod **Transakcje**. Liczba obok mówi, ile wpisów zawiera.

## Dlaczego to ważne

Na górze sekcji widać ochronę:

- **Obecne ubezpieczenie**: suma ubezpieczenia aktywnego wpisu, ubezpieczyciel i informacja, czy składnik mienia jest wymieniony osobno, czy mieści się w ogólnym wyposażeniu domu.
- **Aktualna szacunkowa wartość**: ostatnia @doc(customise.possession-valuations, "wycena") składnika mienia albo jego zadeklarowana wartość, dopóki wyceny nie ma, oraz porównanie z sumą ubezpieczenia.
- **Następne odnowienie**: dzień, w którym aktywny wpis się kończy lub odnawia, i jak daleko jest ten dzień.

Gdy składnik mienia jest ubezpieczony na mniej niż ta wartość, ostrzeżenie mówi, o ile mniej, i sugeruje poproszenie ubezpieczyciela o aktualizację sumy ubezpieczenia przed odnowieniem. Obie wartości są porównywane tylko wtedy, gdy są w tej samej walucie. Nic nie jest przeliczane.

**Przegląd** składnika mienia odczytuje swój wiersz **Ubezpieczony** z tego samego wpisu.

## Dodaj wpis

::::steps
:::step title="Otwórz formularz"
W sekcji **Ubezpieczenie** wybierz **Dodaj wpis ubezpieczenia**.

::screenshot{label="Strona Ubezpieczenie pierścionka zaręczynowego, z przyciskiem Dodaj wpis ubezpieczenia i polisą Chubb na liście" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Podaj ubezpieczyciela i status"
Wpisz nazwę w polu **Ubezpieczyciel** i wybierz **Status**: aktywny, oczekujący, wygasły lub anulowany. Status jest taki, jaki wybierzesz. Nie zmienia się sam po upływie daty końcowej.
:::

:::step title="Wpisz sumę i daty"
Wypełnij pola **Suma ubezpieczenia** i **Waluta** oraz, jeśli jest, **Udział własny**. Dodaj dzień, w którym okres **Zaczyna się**, i dzień, w którym **Kończy się lub odnawia**, albo zostaw koniec pusty dla polisy bez daty końcowej.

::screenshot{label="Formularz wpisu ubezpieczenia, wypełniony polisą Chubb pierścionka zaręczynowego, z sumą ubezpieczenia, walutą, udziałem własnym i datą początku" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Zapisz go"
Zaznacz **Wymieniony osobno w polisie**, gdy polisa wymienia ten składnik mienia z nazwy. Dodaj numer polisy, zakres ochrony, osobę do kontaktu u ubezpieczyciela lub notatkę, jeśli chcesz, a potem wybierz **Dodaj wpis**.
:::
::::

Wymagane są ubezpieczyciel, status oraz suma ubezpieczenia z walutą.

## Przeczytaj listę

Najpierw idą aktywne wpisy, potem oczekujące, wygasłe i anulowane, a w każdej grupie ten z najpóźniejszym początkiem jest pierwszy. Każdy wpis podaje ubezpieczyciela i status, zakres ochrony, sumę ubezpieczenia, numer polisy, okres, udział własny, informację, czy jest wymieniony osobno, osobę do kontaktu, notatkę oraz czas dodania i ostatniej zmiany.

## Popraw lub usuń wpis

Gdy polisa jest odnawiana z nową sumą ubezpieczenia albo zmieniasz ubezpieczyciela, dodaj nowy wpis zamiast edytować stary. Wybierz **Edytuj**, aby poprawić błąd we wpisie, zmień, co trzeba, i wybierz **Zapisz zmiany**. Pozostałe wpisy pozostają bez zmian.

:::warning
Usunięcia wpisu nie można cofnąć, a historia ochrony traci ten okres polisy.
:::

Wybierz **Usuń**, przeczytaj ostrzeżenie, a potem wybierz **Usuń** jeszcze raz albo **Zachowaj**, aby zostawić wszystko bez zmian. Usunięcie składnika mienia usuwa też jego wpisy ubezpieczenia.

## Przez API lub asystenta

Wpisy ubezpieczenia można też wyświetlać, dodawać, zmieniać i usuwać przez [dokumentację API](/docs/api) i przez asystenta podłączonego tak, jak opisuje [przewodnik MCP](/docs/mcp).
